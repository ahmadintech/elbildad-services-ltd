<?php

namespace App\Mail;

use App\Models\ScholarshipApplication;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScholarshipPaymentConfirmedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ScholarshipApplication $application,
        public Transaction $transaction,
        public string $milestoneTitle = 'Initial Application Payment'
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Confirmed (' . $this->milestoneTitle . ') — ' . $this->application->application_no,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.scholarship.payment_confirmed',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

