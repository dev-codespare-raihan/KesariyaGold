<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $booking;
    public $type; // 'submitted', 'approved', 'admin_created', 'upgraded'

    public function __construct(User $user, Booking $booking, $type)
    {
        $this->user = $user;
        $this->booking = $booking;
        $this->type = $type;
    }

    public function envelope(): Envelope
    {
        $subjects = [
            'reject' => 'Booking Rejected and Removed - Try to Create Another Booking.',
            'pending' => 'Success! Your Kesariya Booking Submited, Status : Pending',
            'active' => 'Your Kesariya Position has been Activated , Status : Active',
            'upgraded' => 'Congratulations! Your Position is Upgraded to Investment',
            'expired' => 'Oops! Your Position is Expired We Are Blocking Your Position.',
        ];

        return new Envelope(
            subject: $subjects[$this->type] ?? 'Kesariya Gold Update',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_notification',
        );
    }
}