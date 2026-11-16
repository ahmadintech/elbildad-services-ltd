<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scholarship_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('application_no')->unique(); // e.g. SCH-2026-0001
            $table->string('tracking_token')->unique(); // UUID for public URL tracking & checkout
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();

            // Section 1: Personal Information
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('whatsapp')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender')->nullable(); // Male, Female, Other
            $table->string('nationality')->default('Nigerian');
            $table->text('residential_address')->nullable();
            $table->string('passport_number')->nullable();
            $table->date('passport_expiry_date')->nullable();

            // Section 2: Academic Profile & Preferences
            $table->string('academic_level'); // undergraduate, postgraduate_masters, postgraduate_phd, chinese_language, other
            $table->string('desired_field_of_study'); // e.g. Computer Science, Medicine, Engineering
            $table->string('preferred_language')->default('English'); // English, Chinese, Bilingual
            $table->string('previous_institution')->nullable();
            $table->string('previous_course')->nullable();
            $table->string('graduation_year')->nullable();
            $table->string('gpa_or_grade')->nullable(); // e.g. First Class, 2:1, WASSCE A/B
            $table->string('scholarship_category_interest')->nullable(); // Full CSC, Presidential, Provincial, Partial
            $table->text('preferred_universities')->nullable(); // Applicant notes
            $table->text('preferred_cities')->nullable();

            // Section 3: Uploaded Documents (Basic Requirements)
            $table->string('passport_data_page_path')->nullable(); // 1. International passport
            $table->string('academic_certificate_path')->nullable(); // 2. Academic certificate (Secondary / Degree)
            $table->string('academic_transcript_path')->nullable(); // 3. Academic transcripts
            $table->string('cv_path')->nullable(); // 4. Updated CV
            $table->string('study_plan_path')->nullable(); // 5. Study plan or personal statement
            $table->text('study_plan_text')->nullable(); // Alternative or supplementary personal statement text
            $table->string('passport_photo_path')->nullable(); // 6. Passport photograph
            $table->json('recommendation_letters_paths')->nullable(); // 7. Recommendation letters
            $table->string('physical_exam_path')->nullable(); // 8. Physical examination report
            $table->string('intro_video_path')->nullable(); // 9. Introduction video file (optional)
            $table->string('intro_video_url')->nullable(); // 9. Introduction video URL (YouTube, Drive, etc.)

            // Section 4: 12-Stage Journey Tracking
            $table->unsignedTinyInteger('stage')->default(1); // 1 to 12
            $table->string('status')->default('online_registration');
            // Valid stages:
            // 1: online_registration
            // 2: initial_fee_pending / initial_fee_paid
            // 3: document_screening
            // 4: commitment_deposit_pending / commitment_deposit_paid
            // 5: university_selection
            // 6: application_submitted
            // 7: under_review
            // 8: interview_preparation
            // 9: interview_completed
            // 10: final_fee_pending / final_fee_paid
            // 11: admission_result
            // 12: visa_and_departure
            // terminal: completed, rejected, cancelled

            // Section 5: Payment Milestones (Breakdown from PDF)
            // Stage 02: Initial application & processing fee ($200)
            $table->string('initial_fee_status')->default('unpaid'); // unpaid, pending, paid, waived
            $table->decimal('initial_fee_amount', 10, 2)->default(200.00);
            $table->timestamp('initial_fee_paid_at')->nullable();

            // Stage 04: Commitment deposit ($250 refundable)
            $table->string('commitment_deposit_status')->default('unpaid'); // unpaid, pending, paid, waived
            $table->decimal('commitment_deposit_amount', 10, 2)->default(250.00);
            $table->timestamp('commitment_deposit_paid_at')->nullable();

            // Stage 10: Final payment after interview ($850)
            $table->string('final_fee_status')->default('unpaid'); // unpaid, pending, paid, waived
            $table->decimal('final_fee_amount', 10, 2)->default(850.00);
            $table->timestamp('final_fee_paid_at')->nullable();

            // Section 6: Staff & Agency Management
            $table->foreignUuid('assigned_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('selected_universities')->nullable(); // 3-5 universities identified by agency
            $table->string('admission_document_path')->nullable(); // Offer letter / admission notice
            $table->string('jw202_document_path')->nullable(); // JW202 form
            $table->text('internal_notes')->nullable();
            $table->text('agent_notes_to_student')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('stage');
            $table->index('status');
            $table->index('assigned_agent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_applications');
    }
};

