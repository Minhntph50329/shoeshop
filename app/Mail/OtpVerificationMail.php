<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $purpose;
    public string $recipientName;
    public int $ttlSeconds;

    public function __construct(string $otp, string $purpose = 'register', string $recipientName = 'Quý khách', int $ttlSeconds = 60)
    {
        $this->otp = $otp;
        $this->purpose = $purpose;
        $this->recipientName = $recipientName;
        $this->ttlSeconds = $ttlSeconds;
    }

    public function envelope(): Envelope
    {
        $subject = $this->purpose === 'change_email'
            ? '[Veloce] Mã OTP xác nhận đổi Email mới'
            : '[Veloce] Mã OTP xác nhận đăng ký tài khoản';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp-verification',
        );
    }
}
