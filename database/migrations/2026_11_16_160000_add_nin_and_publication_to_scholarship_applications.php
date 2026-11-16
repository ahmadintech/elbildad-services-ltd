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
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->string('passport_status')->default('available')->after('residential_address');
            $table->string('nin_number')->nullable()->after('passport_expiry_date');
            $table->string('nin_slip_path')->nullable()->after('passport_data_page_path');
            $table->string('academic_publication_link', 1000)->nullable()->after('gpa_or_grade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->dropColumn([
                'passport_status',
                'nin_number',
                'nin_slip_path',
                'academic_publication_link',
            ]);
        });
    }
};

