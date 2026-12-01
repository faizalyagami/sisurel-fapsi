<?php

namespace App\Mail;

use App\Models\Disposition;
use App\Models\Letter;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DispositionCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $disposition;
    public $letter;
    public $data;

    public function __construct(Disposition $disposition, Letter $letter)
    {
        $this->disposition = $disposition;
        $this->letter = $letter;
        $this->data = $letter;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Disposisi Surat Baru: ' . $this->letter->reference_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.disposition-created',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
