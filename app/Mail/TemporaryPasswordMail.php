<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TemporaryPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $userName;
    public string $userEmail;
    public string $password;
    public bool $isGoogleUser;

    /**
     * Create a new message instance.
     */
    public function __construct(string $userName, string $userEmail, string $password, bool $isGoogleUser = false)
    {
        $this->userName = $userName;
        $this->userEmail = $userEmail;
        $this->password = $password;
        $this->isGoogleUser = $isGoogleUser;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->isGoogleUser 
            ? config('app.name') . ' - Account Created with Backup Password'
            : config('app.name') . ' - Temporary Password';

        return new Envelope(
            to: $this->userEmail,
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.temporary-password',
            with: [
                'userName' => $this->userName,
                'userEmail' => $this->userEmail,
                'password' => $this->password,
                'isGoogleUser' => $this->isGoogleUser,
            ],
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
}
