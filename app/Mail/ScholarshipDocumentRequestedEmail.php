<?php

namespace App\Mail;

use App\Models\ScholarshipApplication;
use App\Models\ScholarshipDocumentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScholarshipDocumentRequestedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ScholarshipApplication $application,
        public ScholarshipDocumentRequest $documentRequest
    ) {
    }

    public function envelope(): Envelope
    {
        $actionLabel = $this->documentRequest->request_type === 'rejection'
            ? 'Document Rejected — Re-upload Required'
            : 'Document Request';

        return new Envelope(
            subject: "{$actionLabel}: {$this->documentRequest->document_label} — {$this->application->application_no}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.scholarship.document_requested',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

