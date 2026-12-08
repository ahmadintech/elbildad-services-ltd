<?php

use App\Models\ScholarshipApplication;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        ScholarshipApplication::withTrashed()
            ->where(function ($q) {
                $q->where('agent_notes_to_student', 'like', '%$200%')
                    ->orWhere('internal_notes', 'like', '%$200%');
            })
            ->each(function (ScholarshipApplication $application) {
                $updated = false;

                if (is_string($application->agent_notes_to_student) && str_contains($application->agent_notes_to_student, '$200')) {
                    $application->agent_notes_to_student = str_replace('$200', '₦100,000', $application->agent_notes_to_student);
                    $updated = true;
                }

                if (is_string($application->internal_notes) && str_contains($application->internal_notes, '$200')) {
                    $application->internal_notes = str_replace('$200', '₦100,000', $application->internal_notes);
                    $updated = true;
                }

                if ($updated) {
                    $application->save();
                }
            });

        DB::table('scholarship_applications')
            ->where('initial_fee_status', '!=', 'paid')
            ->where('initial_fee_amount', 200.00)
            ->update(['initial_fee_amount' => 100000.00]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data normalization migration; no destructive rollback required.
    }
};

