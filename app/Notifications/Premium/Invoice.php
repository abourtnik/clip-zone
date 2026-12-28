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
        return (new MailMessage)
            ->subject(__('Your :app invoice is available', [
                'app' => config('app.name'),
            ]))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('Please see attached invoice for your Premium subscription on :app account for **:from to :to**.', [
                    'app' => config('app.name'),
                    'from' => $this->transaction->date->translatedFormat('d F Y'),
                    'to' => $this->transaction->subscription->next_payment->translatedFormat('d F Y'),
                ]),
                __('Your next debit will be on :date', [
                    'date' => $this->transaction->subscription->next_payment->translatedFormat('d F Y'),
                ]),
            ])
            ->salutation(__('Regards :app,', ['app' => config('app.name')]))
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
            'message' => __('Your :app invoice is available', [
                'app' => config('app.name'),
            ]),
            'url' => route('profile.invoices.show', $this->transaction),
            'created_at' => now(),
            'read_at' => false,
        ];
    }
}
