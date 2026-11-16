<?php

namespace App\Http\Controllers;

use App\Mail\ScholarshipApplicationReceivedEmail;
use App\Mail\ScholarshipPaymentConfirmedEmail;
use App\Models\ScholarshipApplication;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Zainpay\ZainpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ScholarshipController extends Controller
{
    /**
     * Display the comprehensive details and breakdown page for China Scholarship Programme.
     */
    public function details()
    {
        $stages = ScholarshipApplication::STAGES;
        $exchangeRate = (float) config('services.scholarship.usd_to_ngn_rate', 1600);

        return view('scholarship.details', compact('stages', 'exchangeRate'));
    }

    /**
     * Display the online application registration form.
     */
    public function apply()
    {
        return view('scholarship.apply');
    }

    /**
     * Download the official Foreigner Physical Examination Record template (PDF)
     */
    public function downloadPhysicalExamTemplate()
    {
        $path = public_path('downloads/Foreigner_Physical_Examination_Form.pdf');
        if (!file_exists($path)) {
            abort(404, 'Physical examination template not found.');
        }

        return response()->download($path, 'Foreigner_Physical_Examination_Record_for_China.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Store new scholarship application and redirect to initial payment checkout.
     */
    public function store(Request $request)
    {
        $isPassportUnavailable = $request->input('passport_status') === 'in_progress_or_unavailable';

        $validated = $request->validate([
            // Personal Information
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string|in:Male,Female,Other',
            'nationality' => 'nullable|string|max:100',
            'residential_address' => 'nullable|string|max:500',
            'passport_status' => 'required|string|in:available,in_progress_or_unavailable',
            'passport_number' => 'nullable|string|max:100',
            'passport_expiry_date' => 'nullable|date',
            'nin_number' => $isPassportUnavailable ? 'required|string|max:50' : 'nullable|string|max:50',

            // Academic Profile
            'academic_level' => 'required|string|in:undergraduate,postgraduate_masters,postgraduate_phd,chinese_language,other',
            'desired_field_of_study' => 'required|string|max:255',
            'preferred_language' => 'nullable|string|in:English,Chinese,Bilingual',
            'previous_institution' => 'nullable|string|max:255',
            'previous_course' => 'nullable|string|max:255',
            'graduation_year' => 'nullable|string|max:20',
            'gpa_or_grade' => 'nullable|string|max:50',
            'academic_publication_link' => 'nullable|url|max:1000',
            'scholarship_category_interest' => 'nullable|string|max:255',
            'preferred_universities' => 'nullable|string|max:1000',
            'preferred_cities' => 'nullable|string|max:500',
            'intro_video_url' => 'nullable|url|max:1000',

            // Document Uploads (9 Requirements)
            'passport_data_page' => $isPassportUnavailable ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120' : 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'nin_slip' => $isPassportUnavailable ? 'required|file|mimes:jpg,jpeg,png,pdf|max:5120' : 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'academic_certificate' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'academic_transcript' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'cv' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'study_plan_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'passport_photo' => 'required|file|mimes:jpg,jpeg,png|max:3072',
            'recommendation_letters' => 'nullable|array',
            'recommendation_letters.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            'physical_exam' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'intro_video_file' => 'nullable|file|mimes:mp4,mov,avi,webm|max:25600', // 25MB max
            'terms_accepted' => 'required|accepted',
        ]);

        $data = $validated;
        unset(
            $data['terms_accepted'],
            $data['passport_data_page'],
            $data['nin_slip'],
            $data['academic_certificate'],
            $data['academic_transcript'],
            $data['cv'],
            $data['study_plan_file'],
            $data['passport_photo'],
            $data['recommendation_letters'],
            $data['physical_exam'],
            $data['intro_video_file']
        );

        // Store Uploaded Files
        if ($request->hasFile('passport_data_page')) {
            $data['passport_data_page_path'] = $request->file('passport_data_page')->store('scholarships/passports', 'public');
        }
        if ($request->hasFile('nin_slip')) {
            $data['nin_slip_path'] = $request->file('nin_slip')->store('scholarships/nin_slips', 'public');
        }
        if ($request->hasFile('academic_certificate')) {
            $data['academic_certificate_path'] = $request->file('academic_certificate')->store('scholarships/certificates', 'public');
        }
        if ($request->hasFile('academic_transcript')) {
            $data['academic_transcript_path'] = $request->file('academic_transcript')->store('scholarships/transcripts', 'public');
        }
        if ($request->hasFile('cv')) {
            $data['cv_path'] = $request->file('cv')->store('scholarships/cv', 'public');
        }
        if ($request->hasFile('study_plan_file')) {
            $data['study_plan_path'] = $request->file('study_plan_file')->store('scholarships/study_plans', 'public');
        }
        if ($request->hasFile('passport_photo')) {
            $data['passport_photo_path'] = $request->file('passport_photo')->store('scholarships/photos', 'public');
        }
        if ($request->hasFile('physical_exam')) {
            $data['physical_exam_path'] = $request->file('physical_exam')->store('scholarships/medical', 'public');
        }
        if ($request->hasFile('intro_video_file')) {
            $data['intro_video_path'] = $request->file('intro_video_file')->store('scholarships/videos', 'public');
        }

        $recPaths = [];
        if ($request->hasFile('recommendation_letters')) {
            foreach ($request->file('recommendation_letters') as $recFile) {
                $recPaths[] = $recFile->store('scholarships/recommendations', 'public');
            }
        }
        $data['recommendation_letters_paths'] = $recPaths;

        // Generate unique numbers
        $data['application_no'] = 'SCH-' . date('Y') . '-' . strtoupper(Str::random(6));
        $data['tracking_token'] = Str::uuid()->toString();
        $data['stage'] = 1; // Online Registration completed, proceeding to Stage 2 payment
        $data['status'] = 'initial_fee_pending';

        // Link with logged in user or associate/create customer account for applicant
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        } else {
            $user = User::where('email', $data['email'])->first();
            if ($user) {
                $data['user_id'] = $user->id;
            } else {
                $user = User::create([
                    'name' => $data['full_name'],
                    'email' => $data['email'],
                    'password' => bcrypt(Str::random(16)),
                ]);
                $user->assignRole('customer');
                $data['user_id'] = $user->id;
            }
        }

        $application = ScholarshipApplication::create($data);

        // Send Email confirmation
        try {
            Mail::to($application->email)->send(new ScholarshipApplicationReceivedEmail($application));
        } catch (\Exception $e) {
            Log::error('Failed to send scholarship application received email', ['error' => $e->getMessage()]);
        }

        return redirect()->route('scholarship.checkout', $application->tracking_token)
            ->with('success', 'Application submitted successfully! Please complete your Initial Application Payment to initiate screening.');
    }

    /**
     * Show payment checkout page (handles Card payment via Zainpay and optional DVA bank transfer)
     */
    public function checkout(string $token, ZainpayService $zainpay)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();

        // Determine which milestone fee is currently due
        $exchangeRate = (float) config('services.scholarship.usd_to_ngn_rate', 1600);
        $milestone = 'initial_fee';
        $amountUsd = 200.00;
        $milestoneTitle = 'Initial Application Payment';
        $milestoneDesc = 'Non-refundable application & processing fee to initiate qualification review and university matching.';

        if ($application->initial_fee_status !== 'paid') {
            $milestone = 'initial_fee';
            $amountUsd = (float) $application->initial_fee_amount ?: 200.00;
            $milestoneTitle = 'Initial Application Payment';
            $milestoneDesc = 'Stage 02: Non-refundable application & processing fee to initiate qualification screening.';
        } elseif ($application->stage == 4 && $application->commitment_deposit_status !== 'paid') {
            $milestone = 'commitment_deposit';
            $amountUsd = (float) $application->commitment_deposit_amount ?: 250.00;
            $milestoneTitle = 'Commitment Deposit';
            $milestoneDesc = 'Stage 04: Refundable student commitment deposit before formal university applications begin.';
        } elseif ($application->stage >= 9 && $application->final_fee_status !== 'paid') {
            $milestone = 'final_fee';
            $amountUsd = (float) $application->final_fee_amount ?: 850.00;
            $milestoneTitle = 'Final Agency Service Payment';
            $milestoneDesc = 'Stage 10: Complete the remaining agency service fee after university interview/screening.';
        } else {
            // Already paid for current stage, redirect to tracking portal
            return redirect()->route('scholarship.status', $token)
                ->with('info', 'No pending payment required at this stage. You can track your application journey below.');
        }

        $amountNgn = round($amountUsd * $exchangeRate, 2);

        // Find or create pending Transaction for this application and milestone
        $transaction = Transaction::where('scholarship_application_id', $application->id)
            ->where('status', 'pending')
            ->whereJsonContains('metadata->milestone', $milestone)
            ->latest()
            ->first();

        // Ensure user exists for transaction relation
        $userId = $application->user_id ?? auth()->id();
        if (!$userId) {
            $systemUser = \App\Models\User::first();
            $userId = $systemUser ? $systemUser->id : null;
        }

        if (!$transaction) {
            $transaction = Transaction::create([
                'user_id' => $userId,
                'scholarship_application_id' => $application->id,
                'reference' => 'SCH_' . strtoupper(Str::random(10)),
                'amount' => $amountNgn,
                'currency' => 'NGN',
                'status' => 'pending',
                'gateway' => 'zainpay',
                'metadata' => [
                    'milestone' => $milestone,
                    'amount_usd' => $amountUsd,
                    'exchange_rate' => $exchangeRate,
                    'application_no' => $application->application_no,
                    'student_name' => $application->full_name,
                ],
            ]);
        }

        $metadata = $transaction->metadata ?? [];
        $zainboxCode = config('services.zainpay.scholarship_zainbox_code') ?: config('services.zainpay.zainbox_code');
        $inlineKey = config('services.zainpay.inline_key');

        // Optional: Attempt to generate DVA for bank transfer if not already created
        if (!isset($metadata['virtual_account_number']) && $zainboxCode) {
            $amountInKobo = (int) ($transaction->amount * 100);
            $dvaPayload = [
                'bankType' => 'gtBank',
                'email' => $application->email,
                'amount' => (string) $amountInKobo,
                'zainboxCode' => $zainboxCode,
                'txnRef' => $transaction->reference,
                'duration' => 60,
                'accountName' => 'Elbildad ' . substr($application->application_no, -8),
                'callBackUrl' => route('webhooks.zainpay'),
            ];

            $response = $zainpay->createDynamicVirtualAccount($dvaPayload);
            if ($response['success'] && isset($response['data']['data']['accountNumber'])) {
                $metadata['virtual_account_number'] = $response['data']['data']['accountNumber'];
                $metadata['bank_name'] = $response['data']['data']['bankName'] ?? $response['data']['data']['bank'] ?? 'Guaranty Trust Bank';
                $transaction->metadata = $metadata;
                $transaction->save();
            }
        }

        return view('scholarship.checkout', compact(
            'application',
            'transaction',
            'amountUsd',
            'amountNgn',
            'milestone',
            'milestoneTitle',
            'milestoneDesc',
            'zainboxCode',
            'inlineKey'
        ));
    }

    /**
     * Verify card payment via Zainpay API
     */
    public function verifyCardPayment(string $token, Request $request, ZainpayService $zainpay)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();
        $txnRef = $request->input('reference') ?? $request->input('txnRef');

        $transaction = null;
        if ($txnRef) {
            $transaction = Transaction::where('reference', $txnRef)->first();
        }

        if (!$transaction) {
            $transaction = Transaction::where('scholarship_application_id', $application->id)
                ->where('status', 'pending')
                ->latest()
                ->first();
        }

        if (!$transaction) {
            return redirect()->route('scholarship.status', $token)
                ->with('info', 'Payment record not found or already processed.');
        }

        // Verify with Zainpay Card verification endpoint
        $verification = $zainpay->verifyTransaction($transaction->reference);

        Log::info('Scholarship Card Verification response', [
            'application' => $application->application_no,
            'txnRef' => $transaction->reference,
            'verification' => $verification,
        ]);

        $isSuccess = false;
        if ($verification['success'] ?? false) {
            $data = $verification['data'] ?? [];
            $code = $data['code'] ?? $data['data']['code'] ?? '';
            $status = strtolower($data['status'] ?? $data['data']['status'] ?? '');
            if ($code === '00' || in_array($status, ['success', 'successful', 'completed', 'paid'])) {
                $isSuccess = true;
            }
        }

        if ($isSuccess) {
            $this->markMilestoneSuccessful($application, $transaction, $verification['data'] ?? []);

            return redirect()->route('scholarship.status', $token)
                ->with('success', 'Payment verified successfully! Your application has progressed to the next stage.');
        }

        return redirect()->route('scholarship.checkout', $token)
            ->with('error', 'We could not verify your card payment. If your account was debited, please wait a moment or contact support.');
    }

    /**
     * Verify DVA bank transfer payment
     */
    public function verifyDvaPayment(string $token, Request $request, ZainpayService $zainpay)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();
        $transaction = Transaction::where('scholarship_application_id', $application->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$transaction) {
            return redirect()->route('scholarship.status', $token)
                ->with('info', 'No pending transaction found.');
        }

        $verification = $zainpay->verifyDeposit($transaction->reference);

        if ($verification['success'] ?? false) {
            $this->markMilestoneSuccessful($application, $transaction, $verification['data'] ?? []);

            return redirect()->route('scholarship.status', $token)
                ->with('success', 'Bank transfer confirmed! Your application has advanced to the next stage.');
        }

        return redirect()->route('scholarship.checkout', $token)
            ->with('info', 'We have not yet received your bank transfer. Please allow a few minutes for bank settlement and try again.');
    }

    /**
     * JSON status check for checkout auto-polling
     */
    public function paymentStatus(string $token)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();
        $transaction = Transaction::where('scholarship_application_id', $application->id)
            ->latest()
            ->first();

        $isPaid = $transaction && $transaction->status === 'successful';

        return response()->json([
            'paid' => $isPaid,
            'status' => $application->status,
            'stage' => $application->stage,
            'status_url' => route('scholarship.status', $token),
        ]);
    }

    /**
     * Public Student Journey & Status Tracking Portal
     */
    public function status(string $token)
    {
        $application = ScholarshipApplication::with(['assignedAgent', 'transactions'])
            ->where('tracking_token', $token)
            ->firstOrFail();

        $stages = ScholarshipApplication::STAGES;

        return view('scholarship.status', compact('application', 'stages'));
    }

    /**
     * Search lookup by application number or email
     */
    public function track(Request $request)
    {
        $query = $request->input('q');
        if ($query) {
            $application = ScholarshipApplication::where('application_no', trim($query))
                ->orWhere('tracking_token', trim($query))
                ->orWhere('email', trim($query))
                ->first();

            if ($application) {
                return redirect()->route('scholarship.status', $application->tracking_token);
            }

            return back()->with('error', 'No application found with the provided Application Number or Email.');
        }

        return view('scholarship.track');
    }

    /**
     * Helper to mark transaction & milestone successful
     */
    protected function markMilestoneSuccessful(ScholarshipApplication $application, Transaction $transaction, array $rawData): void
    {
        $transaction->update([
            'status' => 'successful',
            'metadata' => array_merge($transaction->metadata ?? [], ['verification_data' => $rawData]),
        ]);

        $milestone = $transaction->metadata['milestone'] ?? 'initial_fee';
        $milestoneTitle = 'Initial Application Payment';

        if ($milestone === 'commitment_deposit' || $application->stage === 4) {
            $application->commitment_deposit_status = 'paid';
            $application->commitment_deposit_paid_at = now();
            $application->stage = 5; // University Selection
            $application->status = 'university_selection';
            $milestoneTitle = 'Commitment Deposit ($250)';
        } elseif ($milestone === 'final_fee' || $application->stage === 10) {
            $application->final_fee_status = 'paid';
            $application->final_fee_paid_at = now();
            $application->stage = 11; // Admission Result and Collection
            $application->status = 'admission_result';
            $milestoneTitle = 'Final Payment ($850)';
        } else {
            $application->initial_fee_status = 'paid';
            $application->initial_fee_paid_at = now();
            $application->stage = 3; // Document Screening
            $application->status = 'document_screening';
            $milestoneTitle = 'Initial Application Payment ($200)';
        }

        $application->save();

        if ($application->email) {
            try {
                Mail::to($application->email)
                    ->send(new ScholarshipPaymentConfirmedEmail($application, $transaction, $milestoneTitle));
            } catch (\Exception $e) {
                Log::error('Failed to send scholarship payment confirmed email', ['error' => $e->getMessage()]);
            }
        }
    }
}

