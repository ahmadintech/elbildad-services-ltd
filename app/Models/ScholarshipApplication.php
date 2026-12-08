<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScholarshipApplication extends AbstractModel
{
    use SoftDeletes;

    protected $fillable = [
        'application_no',
        'tracking_token',
        'user_id',
        'full_name',
        'email',
        'phone',
        'whatsapp',
        'dob',
        'gender',
        'nationality',
        'residential_address',
        'passport_status',
        'passport_number',
        'passport_expiry_date',
        'nin_number',
        'academic_level',
        'desired_field_of_study',
        'preferred_language',
        'previous_institution',
        'previous_course',
        'graduation_year',
        'gpa_or_grade',
        'academic_publication_link',
        'scholarship_category_interest',
        'preferred_universities',
        'preferred_cities',
        'passport_data_page_path',
        'nin_slip_path',
        'academic_certificate_path',
        'academic_transcript_path',
        'cv_path',
        'study_plan_path',
        'study_plan_text',
        'passport_photo_path',
        'recommendation_letters_paths',
        'physical_exam_path',
        'police_character_certificate_path',
        'intro_video_path',
        'intro_video_url',
        'stage',
        'status',
        'initial_fee_status',
        'initial_fee_amount',
        'initial_fee_paid_at',
        'commitment_deposit_status',
        'commitment_deposit_amount',
        'commitment_deposit_paid_at',
        'final_fee_status',
        'final_fee_amount',
        'final_fee_paid_at',
        'assigned_agent_id',
        'selected_universities',
        'admission_document_path',
        'jw202_document_path',
        'internal_notes',
        'agent_notes_to_student',
    ];

    protected $casts = [
        'dob' => 'date',
        'passport_expiry_date' => 'date',
        'recommendation_letters_paths' => 'array',
        'selected_universities' => 'array',
        'stage' => 'integer',
        'initial_fee_amount' => 'decimal:2',
        'commitment_deposit_amount' => 'decimal:2',
        'final_fee_amount' => 'decimal:2',
        'initial_fee_paid_at' => 'datetime',
        'commitment_deposit_paid_at' => 'datetime',
        'final_fee_paid_at' => 'datetime',
    ];

    /**
     * The 12 Stages of Student Application Journey (as specified in China Scholarship Programme)
     */
    public const STAGES = [
        1 => [
            'key' => 'online_registration',
            'title' => 'Online Registration',
            'description' => 'Complete the application form and upload all required academic and personal documents.',
        ],
        2 => [
            'key' => 'initial_application_payment',
            'title' => 'Initial Application Payment – ₦100,000',
            'description' => 'Pay the non-refundable application and processing fee of ₦100,000 to initiate your application.',
            'amount_ngn' => 100000,
        ],
        3 => [
            'key' => 'document_screening',
            'title' => 'Document Screening',
            'description' => 'Our team reviews your academic qualifications, documents and eligibility for available scholarship opportunities.',
        ],
        4 => [
            'key' => 'commitment_deposit',
            'title' => 'Commitment Deposit – $250',
            'description' => 'Pay the refundable student commitment deposit before formal university applications begin.',
            'amount_usd' => 250,
        ],
        5 => [
            'key' => 'university_selection',
            'title' => 'University Selection',
            'description' => 'We identify 3–5 suitable Chinese universities based on your academic background and qualifications.',
        ],
        6 => [
            'key' => 'application_submission',
            'title' => 'Application Submission',
            'description' => 'Your applications are submitted to the selected universities.',
        ],
        7 => [
            'key' => 'application_under_review',
            'title' => 'Application Under Review',
            'description' => 'Universities evaluate your applications and may request additional documents.',
        ],
        8 => [
            'key' => 'interview_preparation',
            'title' => 'Interview Preparation and Interview',
            'description' => 'Prepare for and attend the university interview where required.',
        ],
        9 => [
            'key' => 'interview_completed',
            'title' => 'Interview Completed',
            'description' => 'After completing the university interview, proceed to the final payment stage.',
        ],
        10 => [
            'key' => 'final_payment',
            'title' => 'Final Payment – $850',
            'description' => 'Complete the remaining agency service fee of $850.',
            'amount_usd' => 850,
        ],
        11 => [
            'key' => 'admission_result',
            'title' => 'Admission Result and Collection',
            'description' => 'Receive your admission and scholarship decision. Successful applicants proceed to collect their admission documents.',
        ],
        12 => [
            'key' => 'visa_and_departure',
            'title' => 'JW202, Visa and Departure',
            'description' => 'Proceed with JW202 processing, visa preparation, travel arrangements and arrival in China.',
        ],
    ];

    public const DOCUMENT_TYPES = [
        'passport_data_page' => [
            'label' => 'International Passport Data Page',
            'folder' => 'scholarships/passports',
            'column' => 'passport_data_page_path',
        ],
        'academic_certificate' => [
            'label' => 'Academic Certificate',
            'folder' => 'scholarships/certificates',
            'column' => 'academic_certificate_path',
        ],
        'academic_transcript' => [
            'label' => 'Academic Transcript',
            'folder' => 'scholarships/transcripts',
            'column' => 'academic_transcript_path',
        ],
        'cv' => [
            'label' => 'Updated CV / Resume',
            'folder' => 'scholarships/cv',
            'column' => 'cv_path',
        ],
        'study_plan_file' => [
            'label' => 'Study Plan / Personal Statement',
            'folder' => 'scholarships/study_plans',
            'column' => 'study_plan_path',
        ],
        'passport_photo' => [
            'label' => 'Passport Photograph',
            'folder' => 'scholarships/photos',
            'column' => 'passport_photo_path',
        ],
        'recommendation_letters' => [
            'label' => 'Recommendation Letters',
            'folder' => 'scholarships/recommendations',
            'column' => 'recommendation_letters_paths',
        ],
        'physical_exam' => [
            'label' => 'Physical Examination Report',
            'folder' => 'scholarships/medical',
            'column' => 'physical_exam_path',
        ],
        'police_character_certificate' => [
            'label' => 'Police Character Certificate',
            'folder' => 'scholarships/police_certificates',
            'column' => 'police_character_certificate_path',
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'scholarship_application_id');
    }

    public function documentRequests(): HasMany
    {
        return $this->hasMany(ScholarshipDocumentRequest::class, 'scholarship_application_id')->latest();
    }

    /**
     * Get Stage Information array
     */
    public function getStageInfoAttribute(): array
    {
        if ($this->status === 'rejected') {
            return [
                'key' => 'rejected',
                'title' => 'Application Rejected',
                'description' => 'Your scholarship application was not approved at this time. Please review the comment from your Scholar Agent for details.',
            ];
        }

        return self::STAGES[$this->stage] ?? [
            'key' => $this->status,
            'title' => ucwords(str_replace('_', ' ', $this->status)),
            'description' => '',
        ];
    }
}

