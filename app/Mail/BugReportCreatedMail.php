<?php

namespace App\Mail;

use App\Models\BugReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BugReportCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public BugReport $bugReport)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【新規バグ報告】' . $this->bugReport->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.bug-report-created',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}