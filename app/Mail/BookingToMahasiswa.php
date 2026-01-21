<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class BookingToMahasiswa extends Mailable
{
    public function __construct(
        public $booking
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Booking Bimbingan',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-mahasiswa',
            with: [
                'booking' => $this->booking, // 🔥 INI KUNCI
            ],
        );
    }
}
