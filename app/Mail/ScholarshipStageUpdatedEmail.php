<?php

namespace App\Mail;

use App\Models\ScholarshipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScholarshipStageUpdatedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ScholarshipApplication $application,
        public int $oldStage,
        public int $newStage
    ) {
    }

    public function envelope(): Envelope
    {
        $stageInfo = ScholarshipApplication::STAGES[$this->newStage] ?? null;
        $title = $stageInfo['title'] ?? 'Journey Update';

        return new Envelope(
            subject: 'Application Journey Update: Stage ' . sprintf('%02d', $this->newStage) . ' (' . $title . ') — ' . $this->application->application_no,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.scholarship.stage_updated',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

