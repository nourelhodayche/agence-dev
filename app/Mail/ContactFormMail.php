<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $source;

    /**
     * Create a new message instance.
     */
    public function __construct($data, $source = 'contact')
    {
        $this->data = $data;
        $this->source = $source;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->source === 'contact' 
            ? 'Nouveau message depuis la page Contact' 
            : 'Nouveau message depuis la page d\'accueil';

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        $subject = $this->source === 'contact' 
            ? 'Nouveau message depuis la page Contact' 
            : 'Nouveau message depuis la page d\'accueil';

        return $this->subject($subject)
                    ->view('emails.contact-form');
    }
}
