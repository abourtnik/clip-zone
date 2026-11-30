<?php

namespace App\Notifications\Premium;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Unpaid extends Notification
{
    /**
     * The invoice transaction.
     */
    protected int $amount;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(int $amount)
    {
        $this->amount = $amount;
    }

    /**
     * Get the notification's channels.
     */
    public function via(User $notifiable): array|string
    {
        return ['mail'];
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
            ->subject(__('Your last payment of :amount to :app was unsuccessful.', [
                'amount' => $this->amount,
                'app' => config('app.name'),
            ]))
            ->markdown('mails.premium.unpaid', [
                'notifiable' => $notifiable,
                'url' => $notifiable->billingPortalUrl(route('user.edit')),
                'amount' => $this->amount,
            ]);
    }
}
