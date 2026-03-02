<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectLine;
    public string $content;
    protected $attachment;

    /**
     * Create a new message instance.
     */
    public function __construct(string $subjectLine, string $content, $attachment = null)
    {
        $this->subjectLine = $subjectLine;
        $this->content = $content;
        $this->attachment = $attachment;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $email = $this->view('emails.newsletter')
            ->subject($this->subjectLine)
            ->with([
                'subjectLine' => $this->subjectLine,
                'content' => $this->content,
            ]);

        if ($this->attachment) {
            $email->attach($this->attachment->getRealPath(), [
                'as' => $this->attachment->getClientOriginalName(),
                'mime' => $this->attachment->getClientMimeType(),
            ]);
        }

        return $email;
    }
}
