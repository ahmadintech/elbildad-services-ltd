<?php

namespace App\Services\Zainpay;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZainpayService
{
    protected string $baseUrl;
    protected string $privateKey;

    public function __construct()
    {
        $this->baseUrl = config('services.zainpay.base_url', 'https://api.zainpay.ng');
        $this->privateKey = config('services.zainpay.private_key');
    }

    /**
     * Verify a card/inline transaction using Zainpay's official Payment Status endpoint
     * (GET /virtual-account/wallet/deposit/verify/v2/{txnRef}), including kobo->Naira amount & Zainbox checks.
     */
    public function verifyTransaction(string $txnRef, ?float $expectedAmountNgn = null, ?string $expectedZainbox = null): array
    {
        try {
            $response = Http::withToken($this->privateKey)
                ->get("{$this->baseUrl}/virtual-account/wallet/deposit/verify/v2/{$txnRef}");

            $data = $response->json() ?? [];

            Log::info('Zainpay payment status response', [
                'txnRef' => $txnRef,
                'status' => $response->status(),
                'data' => $data,
            ]);

            if ($response->successful()) {
                $inner = (isset($data['data']) && is_array($data['data'])) ? $data['data'] : $data;
                $code = (string) ($data['code'] ?? $inner['code'] ?? '');
                $status = strtolower((string) ($inner['status'] ?? $data['status'] ?? $inner['txnStatus'] ?? ''));
                $txnType = strtolower((string) ($inner['txnType'] ?? ''));
                $depositedKobo = isset($inner['depositedAmount']) ? (float) $inner['depositedAmount'] : null;

                $isConfirmed = ($txnType === 'deposit' && (!empty($inner['paymentRef']) || !empty($inner['txnRef'])) && ($depositedKobo === null || $depositedKobo > 0))
                    || ($code === '00')
                    || in_array($status, ['success', 'successful', 'completed', 'paid'], true);

                if ($isConfirmed) {
                    if ($expectedAmountNgn !== null && $depositedKobo !== null) {
                        $paidNaira = $depositedKobo / 100;
                        if ($paidNaira < ($expectedAmountNgn - 1)) {
                            Log::critical('Zainpay underpayment detected during verification', [
                                'txnRef' => $txnRef,
                                'expected_ngn' => $expectedAmountNgn,
                                'paid_ngn' => $paidNaira,
                            ]);
                            return [
                                'success' => false,
                                'security_mismatch' => true,
                                'message' => 'Paid amount is less than expected transaction amount.',
                                'data' => $data,
                            ];
                        }
                    }

                    $returnedZainbox = $inner['zainboxCode'] ?? null;
                    if ($expectedZainbox && $returnedZainbox && $returnedZainbox !== $expectedZainbox) {
                        Log::critical('Zainpay Zainbox mismatch detected during verification', [
                            'txnRef' => $txnRef,
                            'expected_zainbox' => $expectedZainbox,
                            'returned_zainbox' => $returnedZainbox,
                        ]);
                        return [
                            'success' => false,
                            'security_mismatch' => true,
                            'message' => 'Transaction Zainbox mismatch.',
                            'data' => $data,
                        ];
                    }

                    return [
                        'success' => true,
                        'data' => $data,
                    ];
                }
            }

            return [
                'success' => false,
                'message' => $data['description'] ?? $data['message'] ?? 'Transaction not confirmed yet',
                'data' => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Zainpay verification error', [
                'txnRef' => $txnRef,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Reconcile a hanging card payment via Zainpay's official Reconciliation endpoint
     * (GET /virtual-account/wallet/transaction/reconcile/card-payment?txnRef={txnRef}).
     */
    public function reconcileCardPayment(string $txnRef): array
    {
        try {
            $response = Http::withToken($this->privateKey)
                ->get("{$this->baseUrl}/virtual-account/wallet/transaction/reconcile/card-payment", [
                    'txnRef' => $txnRef,
                ]);

            $data = $response->json() ?? [];

            Log::info('Zainpay card reconciliation response', [
                'txnRef' => $txnRef,
                'status' => $response->status(),
                'data' => $data,
            ]);

            if ($response->successful()) {
                $code = (string) ($data['code'] ?? '');
                $txnStatus = strtolower((string) ($data['data']['txnStatus'] ?? $data['txnStatus'] ?? ''));
                if ($code === '00' && in_array($txnStatus, ['success', 'successful', 'completed', 'paid'], true)) {
                    return [
                        'success' => true,
                        'data' => $data,
                    ];
                }
            }

            return [
                'success' => false,
                'message' => $data['description'] ?? $data['message'] ?? 'Transaction reconciliation did not confirm payment.',
                'data' => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Zainpay reconciliation error', [
                'txnRef' => $txnRef,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify a payment using Status API first, then Reconcile API as fallback.
     */
    public function verifyOrReconcilePayment(string $txnRef, ?float $expectedAmountNgn = null, ?string $expectedZainbox = null): array
    {
        $verification = $this->verifyTransaction($txnRef, $expectedAmountNgn, $expectedZainbox);

        if ($verification['success'] ?? false) {
            return $verification;
        }

        if ($verification['security_mismatch'] ?? false) {
            return $verification;
        }

        $reconcile = $this->reconcileCardPayment($txnRef);
        if ($reconcile['success'] ?? false) {
            $reverified = $this->verifyTransaction($txnRef, $expectedAmountNgn, $expectedZainbox);
            if ($reverified['success'] ?? false) {
                return $reverified;
            }
            if ($reverified['security_mismatch'] ?? false) {
                return $reverified;
            }
            return $reconcile;
        }

        return $verification;
    }

    /**
     * Verify a virtual account deposit/transfer using the transaction reference.
     */
    public function verifyDeposit(string $txnRef): array
    {
        try {
            // Try v2 deposit verification first
            $response = Http::withToken($this->privateKey)
                ->get("{$this->baseUrl}/virtual-account/wallet/deposit/verify/v2/{$txnRef}");

            // Fallback to non-v2 on 404/405
            if ($response->status() === 404 || $response->status() === 405) {
                $response = Http::withToken($this->privateKey)
                    ->get("{$this->baseUrl}/virtual-account/wallet/deposit/verify/{$txnRef}");
            }

            $body = $response->body();
            $data = $response->json() ?? [];

            // Log the full raw response so we can debug what Zainpay returns
            Log::info('Zainpay Deposit verification raw response', [
                'txnRef'  => $txnRef,
                'status'  => $response->status(),
                'headers' => $response->headers(),
                'body'    => $body,
            ]);

            if ($response->successful()) {
                // Zainpay commonly returns code "00" for success
                $code          = $data['code'] ?? $data['data']['code'] ?? '';
                $paymentStatus = strtolower($data['status'] ?? $data['data']['status'] ?? '');

                $isSuccess = ($code === '00')
                    || in_array($paymentStatus, ['success', 'successful', 'completed']);

                return [
                    'success' => $isSuccess,
                    'data'    => $data,
                ];
            }

            Log::error('Zainpay Deposit verification failed', [
                'txnRef' => $txnRef,
                'status' => $response->status(),
                'body'   => $body,
            ]);

            // Try to extract a clean message from Zainpay JSON error
            $message = 'Deposit verification request failed.';
            if (isset($data['description'])) {
                $message .= ' Reason: ' . $data['description'];
            } elseif (isset($data['message'])) {
                $message .= ' Reason: ' . $data['message'];
            } elseif (isset($data['error'])) {
                $message .= ' Reason: ' . $data['error'];
            } else {
                $message .= ' (Status: ' . $response->status() . ')';
            }

            return [
                'success' => false,
                'message' => $message,
            ];
        } catch (\Exception $e) {
            Log::error('Zainpay Deposit verification error', [
                'txnRef' => $txnRef,
                'error'  => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'System error during verification.'
            ];
        }
    }

    /**
     * Create a Dynamic Virtual Account for checkout
     */
    public function createDynamicVirtualAccount(array $payload): array
    {
        try {
            // Using the endpoint from Zainpay Docs
            $response = Http::withToken($this->privateKey)
                ->post("{$this->baseUrl}/virtual-account/dynamic/create/request", $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            Log::error('Zainpay DVA creation failed', [
                'payload' => $payload,
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'message' => 'Virtual account creation failed: ' . $response->body()
            ];
        } catch (\Exception $e) {
            Log::error('Zainpay DVA creation error', [
                'payload' => $payload,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Create a new Zainbox via Zainpay API
     */
    public function createZainbox(array $payload): array
    {
        try {
            $response = Http::withToken($this->privateKey)
                ->post("{$this->baseUrl}/zainbox/create/request", $payload);

            $data = $response->json() ?? [];

            Log::info('Zainpay create zainbox response', [
                'status' => $response->status(),
                'data' => $data,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => $data['description'] ?? $data['message'] ?? 'Failed to create Zainbox',
                'data' => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Zainpay Zainbox creation error', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * List all Zainboxes created on the account
     */
    public function getZainboxes(): array
    {
        try {
            $response = Http::withToken($this->privateKey)
                ->get("{$this->baseUrl}/zainbox/list");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch zainboxes',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
