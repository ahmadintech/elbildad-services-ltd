<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Rfq;
use App\Jobs\ProcessRfqWithAI;
use App\Enums\RfqStatusEnum;
use App\Mail\PaymentConfirmedEmail;
use App\Services\Zainpay\ZainpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ZainpayWebhookController extends Controller
{
    /**
     * Handle Zainpay Webhook (DVA Deposit / Card / Repush)
     */
    public function handle(Request $request, ?ZainpayService $zainpay = null)
    {
        $zainpay = $zainpay ?? app(ZainpayService::class);
        $payload = $request->getContent();
        $signature = $request->header('Zainpay-Signature') ?? $request->header('X-Zainpay-Signature');
        $secretKey = config('services.zainpay.secret_key');

        Log::info('Zainpay Webhook: Incoming request', [
            'body' => $payload,
            'has_signature' => !empty($signature),
        ]);

        // Verify HMAC signature if provided
        if ($signature && $secretKey) {
            $expectedSignature = hash_hmac('sha256', $payload, $secretKey);
            if (!hash_equals($expectedSignature, $signature)) {
                Log::warning('Zainpay Webhook: Invalid signature', [
                    'expected' => $expectedSignature,
                    'received' => $signature,
                ]);
                return response()->json(['error' => 'Invalid signature'], 401);
            }
        }

        $data = json_decode($payload, true);

        if (!is_array($data)) {
            Log::error('Zainpay Webhook: Could not parse JSON payload', ['raw' => $payload]);
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        $inner = (isset($data['data']) && is_array($data['data'])) ? $data['data'] : $data;
        $txnRef = $inner['txnRef'] ?? $inner['transactionReference'] ?? $inner['transactionRef'] ?? $data['txnRef'] ?? $data['transactionReference'] ?? null;
        $event = strtolower((string) ($data['event'] ?? ''));
        $status = strtolower((string) ($inner['status'] ?? $data['status'] ?? ''));
        $txnStatus = strtolower((string) ($inner['txnStatus'] ?? ''));
        $code = (string) ($inner['code'] ?? $data['code'] ?? '');

        if (!$txnRef) {
            Log::warning('Zainpay Webhook: No txnRef found in payload');
            return response()->json(['status' => 'ok', 'note' => 'No txnRef']);
        }

        $transaction = Transaction::where('reference', $txnRef)->first();

        if (!$transaction) {
            Log::warning('Zainpay Webhook: Transaction not found', ['txnRef' => $txnRef]);
            return response()->json(['status' => 'ok', 'note' => 'Transaction not found']);
        }

        $isSuccess = ($event === 'deposit.success')
            || ($code === '00')
            || in_array($status, ['success', 'successful', 'completed', 'paid'], true)
            || in_array($txnStatus, ['success', 'successful', 'completed', 'paid'], true);

        // If signature is missing in non-local environments while secretKey is configured,
        // never trust the raw payload alone — confirm directly via Zainpay's Verification API.
        if ($isSuccess && !$signature && $secretKey && !app()->isLocal()) {
            $verified = $zainpay->verifyOrReconcilePayment($txnRef, (float) $transaction->amount);
            if (!($verified['success'] ?? false)) {
                Log::warning('Zainpay Webhook: Unsigned webhook could not be verified via Zainpay API', [
                    'txnRef' => $txnRef,
                    'verification' => $verified,
                ]);
                return response()->json(['status' => 'unverified'], 202);
            }
        }

        // Verify depositedAmount (Zainpay sends amount in kobo; divide by 100 for Naira)
        if ($isSuccess && isset($inner['depositedAmount'])) {
            $paidNaira = ((float) $inner['depositedAmount']) / 100;
            if ($paidNaira < ((float) $transaction->amount - 1)) {
                Log::critical('Zainpay Webhook: Underpayment rejected', [
                    'txnRef' => $txnRef,
                    'expected_ngn' => $transaction->amount,
                    'paid_ngn' => $paidNaira,
                ]);
                return response()->json(['error' => 'Amount mismatch'], 422);
            }
        }

        if ($isSuccess && $transaction->status !== 'successful') {
            $transaction->update([
                'status'   => 'successful',
                'metadata' => array_merge($transaction->metadata ?? [], ['webhook_data' => $data]),
            ]);

            Log::info('Zainpay Webhook: Transaction marked successful', ['txnRef' => $txnRef]);

            // Trigger RFQ processing if this is an RFQ commitment fee payment
            if ($transaction->rfq_id) {
                $rfq = Rfq::find($transaction->rfq_id);
                if ($rfq && $rfq->status === RfqStatusEnum::COMMITMENT_FEE_PENDING) {
                    $rfq->update(['status' => RfqStatusEnum::PENDING->value]);
                    ProcessRfqWithAI::dispatch($rfq);

                    if ($rfq->customer && $rfq->customer->email) {
                        try {
                            Mail::to($rfq->customer->email)
                                ->send(new PaymentConfirmedEmail($rfq->load('customer'), $transaction));
                        } catch (\Exception $e) {
                            Log::error('Zainpay Webhook: Failed to send RFQ email', ['error' => $e->getMessage()]);
                        }
                    }
                }
            }

            // Trigger Scholarship processing if this is a scholarship milestone payment (idempotent per milestone)
            $scholarshipId = $transaction->scholarship_application_id ?? ($transaction->metadata['scholarship_application_id'] ?? null);
            if ($scholarshipId) {
                $scholarship = \App\Models\ScholarshipApplication::find($scholarshipId);
                if ($scholarship) {
                    $milestone = $transaction->metadata['milestone'] ?? 'initial_fee';
                    $milestoneTitle = null;
                    $alreadyPaid = false;

                    if ($milestone === 'commitment_deposit' || $scholarship->stage === 4) {
                        $alreadyPaid = $scholarship->commitment_deposit_status === 'paid';
                        if (!$alreadyPaid) {
                            $scholarship->commitment_deposit_status = 'paid';
                            $scholarship->commitment_deposit_paid_at = now();
                            $scholarship->stage = 5;
                            $scholarship->status = 'university_selection';
                            $milestoneTitle = 'Commitment Deposit ($250)';
                        }
                    } elseif ($milestone === 'final_fee' || $scholarship->stage === 10) {
                        $alreadyPaid = $scholarship->final_fee_status === 'paid';
                        if (!$alreadyPaid) {
                            $scholarship->final_fee_status = 'paid';
                            $scholarship->final_fee_paid_at = now();
                            $scholarship->stage = 11;
                            $scholarship->status = 'admission_result';
                            $milestoneTitle = 'Final Service Fee Payment ($850)';
                        }
                    } else {
                        $alreadyPaid = $scholarship->initial_fee_status === 'paid';
                        if (!$alreadyPaid) {
                            $scholarship->initial_fee_status = 'paid';
                            $scholarship->initial_fee_paid_at = now();
                            $scholarship->stage = 3;
                            $scholarship->status = 'document_screening';
                            $milestoneTitle = 'Initial Application Payment (₦100,000)';
                        }
                    }

                    if (!$alreadyPaid && $milestoneTitle) {
                        $scholarship->save();
                        Log::info('Zainpay Webhook: Scholarship updated after payment', [
                            'scholarship_id' => $scholarship->id,
                            'stage' => $scholarship->stage,
                            'milestone' => $milestone,
                        ]);

                        if ($scholarship->email) {
                            try {
                                Mail::to($scholarship->email)
                                    ->send(new \App\Mail\ScholarshipPaymentConfirmedEmail($scholarship, $transaction, $milestoneTitle));
                            } catch (\Exception $e) {
                                Log::error('Zainpay Webhook: Failed to send scholarship email', ['error' => $e->getMessage()]);
                            }
                        }
                    }
                }
            }
        } elseif (in_array($status, ['failed', 'cancelled', 'expired'], true) && $transaction->status !== 'successful') {
            $transaction->update([
                'status'   => 'failed',
                'metadata' => array_merge($transaction->metadata ?? [], ['webhook_data' => $data]),
            ]);
            Log::warning('Zainpay Webhook: Transaction marked failed', ['txnRef' => $txnRef, 'status' => $status]);
        }

        return response()->json(['status' => 'success']);
    }
}
