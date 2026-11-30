<?php

namespace App\Notifications\Premium;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Mail\Attachment;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Invoice extends Notification
{
    /**
     * The invoice transaction.
     */
    protected Transaction $transaction;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Get the notification's channels.
     */
    public function via(User $notifiable): array|string
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(User $notifiable): MailMessage
    {
        return $this->buildMailMessage($notifiable);
    }

    /**
     * Get the reset email notification mail message for the given URL.
     */
    protected function buildMailMessage(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Your :app invoice', [
                'app' => config('app.name'),
            ]))
            ->markdown('mails.premium.invoice', [
                'notifiable' => $notifiable,
                'transaction' => $this->transaction,
            ])
            ->attach(Attachment::fromStorage($this->transaction->invoice_url), [
                'as' => $this->transaction->invoice_name,
                'mime' => 'application/pdf',
            ]);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(User $notifiable): array
    {
        return [
            'message' => __('Your :app invoice is available.', [
                'app' => config('app.name'),
            ]),
            'url' => route('user.invoices.show', $this->transaction),
            'created_at' => now(),
            'read_at' => false,
        ];
    }
}
