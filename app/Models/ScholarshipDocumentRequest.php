<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipDocumentRequest extends AbstractModel
{
    protected $fillable = [
        'scholarship_application_id',
        'requested_by',
        'document_key',
        'document_label',
        'request_type',
        'status',
        'agent_note',
        'file_path',
        'student_note',
        'uploaded_at',
        'reviewed_at',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(ScholarshipApplication::class, 'scholarship_application_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}

