<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnrollmentOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $code;
    public string $appName;

    /**
     * Create a new message instance.
     */
    public function __construct(string $code, string $appName)
    {
        $this->code = $code;
        $this->appName = $appName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "{$this->appName} Registration OTP",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.enrollment-otp',
        );
    }
}
