<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class BookingToDosen extends Mailable
{
    public function __construct(
        public $booking
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Booking Bimbingan Baru',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-dosen',
            with: [
                'booking' => $this->booking, // 🔥 INI KUNCI
            ],
        );
    }
}
