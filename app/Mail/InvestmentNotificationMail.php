<?php

namespace App\Mail;

use App\Models\Investment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvestmentNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $investment;
    public $type;

    public function __construct(User $user, Investment $investment, $type)
    {
        $this->user = $user;
        $this->investment = $investment;
        $this->type = $type;
    }

    public function envelope(): Envelope
    {
        $subjects = [
            'active'    => 'Success! Your 30-Month Gold ROI Contract is Now Active',
            'completed' => 'Congratulations! Your 30-Month Investment Contract is Complete',
            'stop' => 'Notice: Your Investment Contract has been Stoppped',
            'pending' => 'Success! Investment pending for Admin Approval',
            'reject' => 'Oops! Your Investment rejected from Admin'
        ];

        return new Envelope(
            subject: $subjects[$this->type] ?? 'Kesariya Gold Investment Update',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.investment_notification',
        );
    }
}
