<?php

namespace App\Mail;

use App\Models\ScholarshipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScholarshipApplicationReceivedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ScholarshipApplication $application)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Received — China Scholarship Programme [' . $this->application->application_no . ']',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.scholarship.received',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

