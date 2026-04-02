<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WithdrawalNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $grossAmount;
    public $adminFee;
    public $netPayable;
    public $statusType;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $grossAmount, $adminFee, $netPayable, $statusType)
    {
        $this->user = $user;
        $this->grossAmount = $grossAmount;
        $this->adminFee = $adminFee;
        $this->netPayable = $netPayable;
        $this->statusType = $statusType; // 'generated', 'approved', or 'rejected'
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = 'Withdrawal Update: ' . ucfirst($this->statusType);

        if ($this->statusType === 'pending') {
            $subject = 'Payout Initiated: Your Funds are Pending';
        } elseif ($this->statusType === 'approved') {
            $subject = 'Payout Approved: Your Bank Transfer is Processing';
        } elseif ($this->statusType === 'reject') {
            $subject = 'Payout Rejected: Funds Refunded to Wallet';
        }

        return $this->subject($subject)
        ->view('emails.withdrawal_notification');
    }
}