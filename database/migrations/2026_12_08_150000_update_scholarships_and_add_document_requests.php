<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('scholarship_applications', 'police_character_certificate_path')) {
                $table->string('police_character_certificate_path')->nullable()->after('physical_exam_path');
            }
            $table->decimal('initial_fee_amount', 10, 2)->default(100000.00)->change();
        });

        // Update existing unpaid applications from old $200 default to ₦100,000
        DB::table('scholarship_applications')
            ->where('initial_fee_status', '!=', 'paid')
            ->where('initial_fee_amount', 200.00)
            ->update(['initial_fee_amount' => 100000.00]);

        Schema::create('scholarship_document_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('scholarship_application_id')->constrained('scholarship_applications')->cascadeOnDelete();
            $table->foreignUuid('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('document_key')->nullable();
            $table->string('document_label');
            $table->string('request_type')->default('request'); // rejection | request
            $table->string('status')->default('pending'); // pending | uploaded | approved | rejected
            $table->text('agent_note')->nullable();
            $table->string('file_path')->nullable();
            $table->text('student_note')->nullable();
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['scholarship_application_id', 'status'], 'sch_doc_req_app_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_document_requests');

        DB::table('scholarship_applications')
            ->where('initial_fee_status', '!=', 'paid')
            ->where('initial_fee_amount', 100000.00)
            ->update(['initial_fee_amount' => 200.00]);

        Schema::table('scholarship_applications', function (Blueprint $table) {
            if (Schema::hasColumn('scholarship_applications', 'police_character_certificate_path')) {
                $table->dropColumn('police_character_certificate_path');
            }
            $table->decimal('initial_fee_amount', 10, 2)->default(200.00)->change();
        });
    }
};

