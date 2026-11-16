<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScholarshipApplication;
use App\Models\User;
use App\Mail\ScholarshipStageUpdatedEmail;
use App\Mail\ScholarshipPaymentConfirmedEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ScholarshipAdminController extends Controller
{
    /**
     * Display a listing of scholarship applications.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $isScholarAgentOnly = $user->hasRole('scholar_agent') && !$user->hasRole(['admin', 'owner', 'super_admin']);

        $query = ScholarshipApplication::with(['assignedAgent:id,name,email', 'transactions' => function ($q) {
            $q->latest();
        }]);

        // If filtering by assignment or specific tab
        if ($request->filled('assigned_to_me') && $request->boolean('assigned_to_me')) {
            $query->where('assigned_agent_id', $user->id);
        }

        if ($request->filled('stage')) {
            $query->where('stage', (int) $request->stage);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('application_no', 'like', "%{$search}%")
                  ->orWhere('desired_field_of_study', 'like', "%{$search}%");
            });
        }

        $applications = $query->orderBy('created_at', 'desc')->get();

        // Calculate KPI Stats
        $allApps = ScholarshipApplication::all();
        $stats = [
            ['title' => 'Total Applications', 'value' => $allApps->count(), 'color' => 'blue', 'icon' => 'total'],
            ['title' => 'Screening & Pending', 'value' => $allApps->whereIn('stage', [1, 2, 3])->count(), 'color' => 'orange', 'icon' => 'pending'],
            ['title' => 'University Review', 'value' => $allApps->whereIn('stage', [4, 5, 6, 7])->count(), 'color' => 'purple', 'icon' => 'progress'],
            ['title' => 'Interview Phase', 'value' => $allApps->whereIn('stage', [8, 9])->count(), 'color' => 'blue', 'icon' => 'interview'],
            ['title' => 'Admitted & Visa Ready', 'value' => $allApps->whereIn('stage', [10, 11, 12])->count(), 'color' => 'green', 'icon' => 'completed'],
        ];

        $agents = User::role(['scholar_agent', 'admin', 'owner', 'super_admin'])->get(['id', 'name', 'email']);
        $stages = ScholarshipApplication::STAGES;

        return Inertia::render('Admin/Scholarships/Index', [
            'applications' => $applications,
            'stats' => $stats,
            'agents' => $agents,
            'stages' => $stages,
            'currentUser' => [
                'id' => $user->id,
                'name' => $user->name,
                'isScholarAgent' => $isScholarAgentOnly,
            ],
            'filters' => [
                'stage' => $request->stage,
                'search' => $request->search,
                'assigned_to_me' => $request->boolean('assigned_to_me'),
            ],
        ]);
    }

    /**
     * Update application stage (1 to 12) & status.
     */
    public function updateStatus(Request $request, ScholarshipApplication $application)
    {
        $validated = $request->validate([
            'stage' => 'required|integer|min:1|max:12',
            'status' => 'nullable|string|max:100',
            'agent_notes_to_student' => 'nullable|string',
            'internal_notes' => 'nullable|string',
        ]);

        $stageNum = (int) $validated['stage'];
        $stageInfo = ScholarshipApplication::STAGES[$stageNum] ?? null;

        $updateData = [
            'stage' => $stageNum,
            'status' => $validated['status'] ?? ($stageInfo['key'] ?? 'processing'),
        ];

        if (array_key_exists('agent_notes_to_student', $validated)) {
            $updateData['agent_notes_to_student'] = $validated['agent_notes_to_student'];
        }

        if (array_key_exists('internal_notes', $validated)) {
            $updateData['internal_notes'] = $validated['internal_notes'];
        }

        $oldStage = (int) $application->stage;
        $application->update($updateData);

        // Notify applicant of journey milestone update via email
        try {
            Mail::to($application->email)->send(new ScholarshipStageUpdatedEmail($application, $oldStage, $stageNum));
        } catch (\Exception $e) {
            Log::error('Failed to send scholarship stage update email', ['error' => $e->getMessage()]);
        }

        return back()->with('success', "Application updated to Stage {$stageNum}: " . ($stageInfo['title'] ?? ''));
    }

    /**
     * Update payment milestone statuses ($200 initial, $250 deposit, $850 final)
     */
    public function updatePaymentMilestone(Request $request, ScholarshipApplication $application)
    {
        $validated = $request->validate([
            'milestone' => 'required|string|in:initial_fee,commitment_deposit,final_fee',
            'status' => 'required|string|in:paid,unpaid,pending,waived',
        ]);

        $milestone = $validated['milestone'];
        $status = $validated['status'];

        $updateData = [];
        $fieldStatus = "{$milestone}_status";
        $fieldDate = "{$milestone}_paid_at";

        $updateData[$fieldStatus] = $status;
        if ($status === 'paid') {
            $updateData[$fieldDate] = now();
        }

        $application->update($updateData);

        // If marked paid manually, send payment confirmation receipt
        if ($status === 'paid') {
            try {
                $tx = \App\Models\Transaction::where('scholarship_application_id', $application->id)
                    ->whereJsonContains('metadata->milestone', $milestone)
                    ->latest()
                    ->first();

                if (!$tx) {
                    $amountUsd = $milestone === 'initial_fee' ? 200.00 : ($milestone === 'commitment_deposit' ? 250.00 : 850.00);
                    $rate = (float) config('services.scholarship.usd_to_ngn_rate', 1600);
                    $tx = \App\Models\Transaction::create([
                        'user_id' => $application->user_id ?? auth()->id(),
                        'scholarship_application_id' => $application->id,
                        'reference' => 'SCH_MANUAL_' . strtoupper(Str::random(8)),
                        'amount' => $amountUsd * $rate,
                        'currency' => 'NGN',
                        'status' => 'successful',
                        'gateway' => 'manual',
                        'metadata' => [
                            'milestone' => $milestone,
                            'amount_usd' => $amountUsd,
                            'exchange_rate' => $rate,
                            'marked_by' => auth()->user()?->name ?? 'Staff',
                        ],
                    ]);
                }

                $milestoneTitle = match($milestone) {
                    'commitment_deposit' => 'Commitment Deposit',
                    'final_fee' => 'Final Agency Service Fee',
                    default => 'Initial Application Payment',
                };

                Mail::to($application->email)->send(new ScholarshipPaymentConfirmedEmail($application, $tx, $milestoneTitle));
            } catch (\Exception $e) {
                Log::error('Failed to send payment confirmation email on manual milestone update', ['error' => $e->getMessage()]);
            }
        }

        return back()->with('success', 'Payment milestone status updated successfully.');
    }

    /**
     * Assign or reassign a scholar agent to the application.
     */
    public function assignAgent(Request $request, ScholarshipApplication $application)
    {
        $validated = $request->validate([
            'assigned_agent_id' => 'nullable|exists:users,id',
        ]);

        $application->update(['assigned_agent_id' => $validated['assigned_agent_id']]);

        return back()->with('success', 'Scholar Agent assigned successfully.');
    }

    /**
     * Save identified 3-5 Chinese universities for applicant.
     */
    public function updateUniversities(Request $request, ScholarshipApplication $application)
    {
        $validated = $request->validate([
            'selected_universities' => 'nullable|array',
            'selected_universities.*' => 'string|max:255',
        ]);

        $application->update(['selected_universities' => $validated['selected_universities'] ?? []]);

        return back()->with('success', 'Selected universities updated successfully.');
    }

    /**
     * Upload official admission letter or JW202 form.
     */
    public function uploadDecisionDocument(Request $request, ScholarshipApplication $application)
    {
        $request->validate([
            'admission_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'jw202_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('admission_document')) {
            $path = $request->file('admission_document')->store('scholarships/decisions', 'public');
            $application->update(['admission_document_path' => $path]);
        }

        if ($request->hasFile('jw202_document')) {
            $path = $request->file('jw202_document')->store('scholarships/decisions', 'public');
            $application->update(['jw202_document_path' => $path]);
        }

        return back()->with('success', 'Official decision document uploaded successfully.');
    }

    /**
     * Soft delete application.
     */
    public function destroy(ScholarshipApplication $application)
    {
        $application->delete();

        return back()->with('success', 'Application deleted successfully.');
    }
}

