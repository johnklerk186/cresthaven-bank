<?php

namespace App\Mail;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BalanceChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User $user,
        public Transaction $transaction,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $action = $this->transaction->isDeposit() ? 'Deposit Confirmed' : 'Withdrawal Processed';

        return new Envelope(
            subject: $action.' — Cresthaven Bank',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.balance-changed',
        );
    }
}
