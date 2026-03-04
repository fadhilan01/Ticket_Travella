<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pemesanan;

    public function __construct($pemesanan)
    {
        $this->pemesanan = $pemesanan;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Pemesanan Tiket Travella',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_confirmed',
            with: [
                'pemesanan' => $this->pemesanan,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}