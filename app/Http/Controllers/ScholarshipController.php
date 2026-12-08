<?php

namespace App\Http\Controllers;

use App\Mail\ScholarshipApplicationReceivedEmail;
use App\Mail\ScholarshipPaymentConfirmedEmail;
use App\Mail\WelcomeUserEmail;
use App\Models\ScholarshipApplication;
use App\Models\ScholarshipDocumentRequest;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Zainpay\ZainpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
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
     * Upload an individual document temporarily before final form submission.
     */
    public function tempUpload(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:4096|mimes:jpg,jpeg,png,pdf,doc,docx',
            'field_name' => 'nullable|string|max:100',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = 'tmp_' . time() . '_' . Str::random(16) . '.' . $ext;

        $path = $file->storeAs('scholarships/temp', $filename, 'public');

        return response()->json([
            'success' => true,
            'temp_key' => $path,
            'original_name' => $file->getClientOriginalName(),
            'size_formatted' => round($file->getSize() / 1024) . ' KB',
            'field_name' => $validated['field_name'] ?? null,
        ]);
    }

    /**
     * Store new scholarship application and redirect to initial payment checkout.
     */
    public function store(Request $request)
    {
        // Check if files exist via temporary background upload tokens
        $hasPassport = $request->hasFile('passport_data_page') ||
            ($request->filled('temp_passport_data_page') && Str::startsWith($request->input('temp_passport_data_page'), 'scholarships/temp/') && Storage::disk('public')->exists($request->input('temp_passport_data_page')));

        $hasCert = $request->hasFile('academic_certificate') ||
            ($request->filled('temp_academic_certificate') && Str::startsWith($request->input('temp_academic_certificate'), 'scholarships/temp/') && Storage::disk('public')->exists($request->input('temp_academic_certificate')));

        $hasCv = $request->hasFile('cv') ||
            ($request->filled('temp_cv') && Str::startsWith($request->input('temp_cv'), 'scholarships/temp/') && Storage::disk('public')->exists($request->input('temp_cv')));

        $hasPhoto = $request->hasFile('passport_photo') ||
            ($request->filled('temp_passport_photo') && Str::startsWith($request->input('temp_passport_photo'), 'scholarships/temp/') && Storage::disk('public')->exists($request->input('temp_passport_photo')));

        $validated = $request->validate([
            // Personal Information
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'whatsapp' => 'required|string|max:50',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string|in:Male,Female,Other',
            'nationality' => 'nullable|string|max:100',
            'residential_address' => 'nullable|string|max:500',
            'passport_number' => 'required|string|max:100',
            'passport_expiry_date' => 'nullable|date',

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

            // Document Uploads (Max 4MB per document)
            'passport_data_page' => $hasPassport ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096' : 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'academic_certificate' => $hasCert ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096' : 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'academic_transcript' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'cv' => $hasCv ? 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:4096' : 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:4096',
            'study_plan_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:4096',
            'passport_photo' => $hasPhoto ? 'nullable|file|mimes:jpg,jpeg,png|max:4096' : 'required|file|mimes:jpg,jpeg,png|max:4096',
            'recommendation_letters' => 'nullable|array',
            'recommendation_letters.*' => 'file|mimes:jpg,jpeg,png,pdf|max:4096',
            'physical_exam' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'police_character_certificate' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'terms_accepted' => 'required|accepted',
        ]);

        $data = $validated;
        unset(
            $data['terms_accepted'],
            $data['passport_data_page'],
            $data['academic_certificate'],
            $data['academic_transcript'],
            $data['cv'],
            $data['study_plan_file'],
            $data['passport_photo'],
            $data['recommendation_letters'],
            $data['physical_exam'],
            $data['police_character_certificate']
        );

        // Store or move uploaded files (supports direct form upload and temporary upload tokens)
        $fileFields = [
            'passport_data_page'           => ['folder' => 'scholarships/passports', 'column' => 'passport_data_page_path'],
            'academic_certificate'         => ['folder' => 'scholarships/certificates', 'column' => 'academic_certificate_path'],
            'academic_transcript'          => ['folder' => 'scholarships/transcripts', 'column' => 'academic_transcript_path'],
            'cv'                           => ['folder' => 'scholarships/cv', 'column' => 'cv_path'],
            'study_plan_file'              => ['folder' => 'scholarships/study_plans', 'column' => 'study_plan_path'],
            'passport_photo'               => ['folder' => 'scholarships/photos', 'column' => 'passport_photo_path'],
            'physical_exam'                => ['folder' => 'scholarships/medical', 'column' => 'physical_exam_path'],
            'police_character_certificate' => ['folder' => 'scholarships/police_certificates', 'column' => 'police_character_certificate_path'],
        ];

        foreach ($fileFields as $field => $config) {
            $tempInput = $request->input("temp_{$field}");

            if ($request->hasFile($field)) {
                $data[$config['column']] = $request->file($field)->store($config['folder'], 'public');
            } elseif ($tempInput && Str::startsWith($tempInput, 'scholarships/temp/') && Storage::disk('public')->exists($tempInput)) {
                $newPath = $config['folder'] . '/' . basename($tempInput);
                Storage::disk('public')->move($tempInput, $newPath);
                $data[$config['column']] = $newPath;
            }
        }

        // Recommendation letters
        $recPaths = [];
        if ($request->hasFile('recommendation_letters')) {
            foreach ($request->file('recommendation_letters') as $recFile) {
                $recPaths[] = $recFile->store('scholarships/recommendations', 'public');
            }
        }
        $tempRecs = $request->input('temp_recommendation_letters');
        if ($tempRecs) {
            $tempRecList = is_array($tempRecs) ? $tempRecs : json_decode($tempRecs, true);
            if (is_array($tempRecList)) {
                foreach ($tempRecList as $tPath) {
                    if (is_string($tPath) && Str::startsWith($tPath, 'scholarships/temp/') && Storage::disk('public')->exists($tPath)) {
                        $newPath = 'scholarships/recommendations/' . basename($tPath);
                        Storage::disk('public')->move($tPath, $newPath);
                        $recPaths[] = $newPath;
                    }
                }
            }
        }
        $data['recommendation_letters_paths'] = $recPaths;

        // Generate unique numbers & defaults
        $data['application_no'] = 'SCH-' . date('Y') . '-' . strtoupper(Str::random(6));
        $data['tracking_token'] = Str::uuid()->toString();
        $data['passport_status'] = 'available';
        $data['initial_fee_amount'] = (float) config('services.scholarship.initial_fee_ngn', 100000);
        $data['stage'] = 1; // Online Registration completed, proceeding to Stage 2 payment
        $data['status'] = 'initial_fee_pending';

        // Link with logged in customer or associate/create customer account for applicant
        $authUser = auth()->user();
        if ($authUser && $authUser->hasRole('customer')) {
            $data['user_id'] = $authUser->id;
        } else {
            $user = User::withTrashed()->where('email', $data['email'])->first();
            if ($user && $user->trashed()) {
                $user->restore();
            }

            if ($user) {
                $data['user_id'] = $user->id;
            } else {
                $randomPassword = Str::random(10);
                $whatsappTaken = !empty($data['whatsapp']) && User::withTrashed()->where('whatsapp_number', $data['whatsapp'])->exists();

                $user = User::create([
                    'name' => $data['full_name'],
                    'email' => $data['email'],
                    'whatsapp_number' => $whatsappTaken ? null : ($data['whatsapp'] ?? null),
                    'password' => bcrypt($randomPassword),
                ]);
                $user->assignRole('customer');
                $data['user_id'] = $user->id;

                try {
                    Mail::to($user->email)->send(new WelcomeUserEmail($user, $randomPassword));
                } catch (\Exception $e) {
                    Log::error('Failed to send welcome login email to scholarship student', ['error' => $e->getMessage()]);
                }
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
     * Resolve the currently due payment milestone for an application.
     */
    protected function resolvePendingMilestone(ScholarshipApplication $application): ?array
    {
        $exchangeRate = (float) config('services.scholarship.usd_to_ngn_rate', 1600);

        if ($application->initial_fee_status !== 'paid') {
            $storedInitial = (float) $application->initial_fee_amount;
            $amountNgn = $storedInitial >= 1000
                ? $storedInitial
                : (float) config('services.scholarship.initial_fee_ngn', 100000);

            return [
                'milestone' => 'initial_fee',
                'amountUsd' => null,
                'amountNgn' => $amountNgn,
                'isNgnFixed' => true,
                'exchangeRate' => $exchangeRate,
                'milestoneTitle' => 'Initial Application Payment',
                'milestoneDesc' => 'Stage 02: Non-refundable application & processing fee (₦100,000) to initiate qualification screening.',
            ];
        }

        if ($application->stage == 4 && $application->commitment_deposit_status !== 'paid') {
            $amountUsd = (float) $application->commitment_deposit_amount ?: 250.00;
            return [
                'milestone' => 'commitment_deposit',
                'amountUsd' => $amountUsd,
                'amountNgn' => round($amountUsd * $exchangeRate, 2),
                'isNgnFixed' => false,
                'exchangeRate' => $exchangeRate,
                'milestoneTitle' => 'Commitment Deposit',
                'milestoneDesc' => 'Stage 04: Refundable student commitment deposit before formal university applications begin.',
            ];
        }

        if ($application->stage >= 9 && $application->final_fee_status !== 'paid') {
            $amountUsd = (float) $application->final_fee_amount ?: 850.00;
            return [
                'milestone' => 'final_fee',
                'amountUsd' => $amountUsd,
                'amountNgn' => round($amountUsd * $exchangeRate, 2),
                'isNgnFixed' => false,
                'exchangeRate' => $exchangeRate,
                'milestoneTitle' => 'Final Agency Service Payment',
                'milestoneDesc' => 'Stage 10: Complete the remaining agency service fee after university interview/screening.',
            ];
        }

        return null;
    }

    /**
     * Create a new pending transaction record for a milestone payment attempt.
     */
    protected function createPendingMilestoneTransaction(ScholarshipApplication $application, array $due): Transaction
    {
        $userId = $application->user_id ?? auth()->id();
        if (!$userId) {
            $systemUser = \App\Models\User::first();
            $userId = $systemUser ? $systemUser->id : null;
        }

        return Transaction::create([
            'user_id' => $userId,
            'scholarship_application_id' => $application->id,
            'reference' => 'SCH_' . strtoupper(Str::random(12)),
            'amount' => $due['amountNgn'],
            'currency' => 'NGN',
            'status' => 'pending',
            'gateway' => 'zainpay',
            'metadata' => [
                'milestone' => $due['milestone'],
                'amount_usd' => $due['amountUsd'],
                'amount_ngn' => $due['amountNgn'],
                'exchange_rate' => $due['isNgnFixed'] ? null : $due['exchangeRate'],
                'application_no' => $application->application_no,
                'student_name' => $application->full_name,
            ],
        ]);
    }

    /**
     * Show payment checkout page (handles Card & Bank Transfer via Zainpay InlineJS)
     */
    public function checkout(string $token, ZainpayService $zainpay)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();

        if ($application->status === 'rejected') {
            return redirect()->route('scholarship.status', $token)
                ->with('error', 'This scholarship application has been rejected and is no longer accepting payments.');
        }

        $due = $this->resolvePendingMilestone($application);
        if (!$due) {
            return redirect()->route('scholarship.status', $token)
                ->with('info', 'No pending payment required at this stage. You can track your application journey below.');
        }

        $milestone = $due['milestone'];
        $amountUsd = $due['amountUsd'];
        $amountNgn = $due['amountNgn'];
        $isNgnFixed = $due['isNgnFixed'];
        $milestoneTitle = $due['milestoneTitle'];
        $milestoneDesc = $due['milestoneDesc'];

        // Find latest pending Transaction matching current milestone and amount for display
        $transaction = Transaction::where('scholarship_application_id', $application->id)
            ->where('status', 'pending')
            ->whereJsonContains('metadata->milestone', $milestone)
            ->where('amount', $amountNgn)
            ->latest()
            ->first();

        if (!$transaction) {
            $transaction = $this->createPendingMilestoneTransaction($application, $due);
        }

        $zainboxCode = config('services.zainpay.scholarship_zainbox_code') ?: config('services.zainpay.zainbox_code');
        $inlineKey = config('services.zainpay.inline_key');
        $zainpayMode = config('services.zainpay.mode', 'live');

        return view('scholarship.checkout', compact(
            'application',
            'transaction',
            'amountUsd',
            'amountNgn',
            'isNgnFixed',
            'milestone',
            'milestoneTitle',
            'milestoneDesc',
            'zainboxCode',
            'inlineKey',
            'zainpayMode'
        ));
    }

    /**
     * Issue a fresh unique txnRef every time the student opens the Zainpay modal
     * so Zainpay never rejects duplicate references or drops Bank Transfer sessions.
     */
    public function createPaymentSession(string $token)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();

        if ($application->status === 'rejected') {
            return response()->json([
                'success' => false,
                'message' => 'This scholarship application has been rejected and is no longer accepting payments.',
            ], 422);
        }

        $due = $this->resolvePendingMilestone($application);
        if (!$due) {
            return response()->json([
                'success' => false,
                'message' => 'No pending payment is required for this stage.',
            ], 422);
        }

        $transaction = $this->createPendingMilestoneTransaction($application, $due);
        $zainboxCode = config('services.zainpay.scholarship_zainbox_code') ?: config('services.zainpay.zainbox_code');

        return response()->json([
            'success' => true,
            'txnRef' => $transaction->reference,
            'amount' => number_format($transaction->amount, 2, '.', ''),
            'formatted_amount' => number_format($transaction->amount, 2),
            'zainboxCode' => $zainboxCode,
            'callBackUrl' => route('scholarship.verify-card', $application->tracking_token),
        ]);
    }

    /**
     * Verify card / inline bank transfer payment via Zainpay Status + Reconciliation APIs
     */
    public function verifyCardPayment(string $token, Request $request, ZainpayService $zainpay)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();
        $txnRef = $request->input('reference') ?? $request->input('txnRef');

        $transaction = null;
        if ($txnRef) {
            $transaction = Transaction::where('scholarship_application_id', $application->id)
                ->where('reference', $txnRef)
                ->first();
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

        if ($transaction->status === 'successful') {
            return redirect()->route('scholarship.status', $token)
                ->with('success', 'Payment already verified! Your application is up to date.');
        }

        $expectedZainbox = config('services.zainpay.scholarship_zainbox_code') ?: config('services.zainpay.zainbox_code');
        $verification = $zainpay->verifyOrReconcilePayment(
            $transaction->reference,
            (float) $transaction->amount,
            $expectedZainbox
        );

        Log::info('Scholarship Payment Verification response', [
            'application' => $application->application_no,
            'txnRef' => $transaction->reference,
            'verification' => $verification,
        ]);

        if ($verification['success'] ?? false) {
            $this->markMilestoneSuccessful($application, $transaction, $verification['data'] ?? []);

            return redirect()->route('scholarship.status', $token)
                ->with('success', 'Payment verified successfully! Your application has progressed to the next stage.');
        }

        return redirect()->route('scholarship.checkout', $token)
            ->with('error', 'We could not confirm your payment yet. If your account was debited, wait a moment and click "Verify Payment" or contact us on WhatsApp.');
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
        $due = $this->resolvePendingMilestone($application);

        // If resolvePendingMilestone returns null (and app isn't rejected), the current milestone is already paid
        $isPaid = ($application->status !== 'rejected') && ($due === null);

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
        $application = ScholarshipApplication::with(['assignedAgent', 'transactions', 'documentRequests.requestedBy:id,name'])
            ->where('tracking_token', $token)
            ->firstOrFail();

        $stages = ScholarshipApplication::STAGES;

        return view('scholarship.status', compact('application', 'stages'));
    }

    /**
     * Handle student upload for an agent-requested or rejected document.
     */
    public function uploadRequestedDocument(Request $request, string $token, ScholarshipDocumentRequest $documentRequest)
    {
        $application = ScholarshipApplication::where('tracking_token', $token)->firstOrFail();

        if ($documentRequest->scholarship_application_id !== $application->id) {
            abort(404);
        }

        $validated = $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:4096',
            'student_note' => 'nullable|string|max:500',
        ]);

        $docConfig = ScholarshipApplication::DOCUMENT_TYPES[$documentRequest->document_key] ?? null;
        $folder = $docConfig['folder'] ?? 'scholarships/requested_documents';
        $path = $request->file('file')->store($folder, 'public');

        $documentRequest->update([
            'file_path' => $path,
            'student_note' => $validated['student_note'] ?? null,
            'status' => 'uploaded',
            'uploaded_at' => now(),
        ]);

        // Also sync onto the application record when the request targets a standard document field
        if ($docConfig && !empty($docConfig['column'])) {
            $column = $docConfig['column'];
            if ($column === 'recommendation_letters_paths') {
                $existing = is_array($application->recommendation_letters_paths) ? $application->recommendation_letters_paths : [];
                $existing[] = $path;
                $application->recommendation_letters_paths = $existing;
            } else {
                $application->{$column} = $path;
            }
            $application->save();
        }

        return back()->with('success', "Document \"{$documentRequest->document_label}\" uploaded successfully! Your Scholar Agent will review it shortly.");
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
     * Helper to mark transaction & milestone successful (idempotent)
     */
    protected function markMilestoneSuccessful(ScholarshipApplication $application, Transaction $transaction, array $rawData): void
    {
        if ($transaction->status !== 'successful') {
            $transaction->update([
                'status' => 'successful',
                'metadata' => array_merge($transaction->metadata ?? [], ['verification_data' => $rawData]),
            ]);
        }

        $milestone = $transaction->metadata['milestone'] ?? 'initial_fee';
        $milestoneTitle = null;
        $alreadyPaid = false;

        if ($milestone === 'commitment_deposit' || $application->stage === 4) {
            $alreadyPaid = $application->commitment_deposit_status === 'paid';
            if (!$alreadyPaid) {
                $application->commitment_deposit_status = 'paid';
                $application->commitment_deposit_paid_at = now();
                $application->stage = 5; // University Selection
                $application->status = 'university_selection';
                $milestoneTitle = 'Commitment Deposit ($250)';
            }
        } elseif ($milestone === 'final_fee' || $application->stage === 10) {
            $alreadyPaid = $application->final_fee_status === 'paid';
            if (!$alreadyPaid) {
                $application->final_fee_status = 'paid';
                $application->final_fee_paid_at = now();
                $application->stage = 11; // Admission Result and Collection
                $application->status = 'admission_result';
                $milestoneTitle = 'Final Payment ($850)';
            }
        } else {
            $alreadyPaid = $application->initial_fee_status === 'paid';
            if (!$alreadyPaid) {
                $application->initial_fee_status = 'paid';
                $application->initial_fee_paid_at = now();
                $application->stage = 3; // Document Screening
                $application->status = 'document_screening';
                $milestoneTitle = 'Initial Application Payment (₦100,000)';
            }
        }

        if ($alreadyPaid || !$milestoneTitle) {
            return;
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

