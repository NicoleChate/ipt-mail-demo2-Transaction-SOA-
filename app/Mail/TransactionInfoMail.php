<?php

namespace App\Mail;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; 
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TransactionInfoMail extends Mailable implements ShouldQueue 
{
    use Queueable, SerializesModels;

    public Transaction $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction->load('account.customer');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Transaction Information'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.transaction',
            with: [
                'transaction' => $this->transaction
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
