<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SimpleContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $data)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: 'n.yche@devcreativ.com',
            subject: 'Nouvelle demande de contact - DevCreativ'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.simple-contact',
            with: [
                'data' => $this->data
            ]
        );
    }
} 