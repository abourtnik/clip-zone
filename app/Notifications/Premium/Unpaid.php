<?php

namespace App\Notifications\Premium;

use App\Enums\ProfileSection;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Number;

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
        return (new MailMessage)
            ->subject(__('Your last payment to :app was unsuccessful.', [
                'app' => config('app.name'),
            ]))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('Your last payment of **:amount euros** for :app Premium was unsuccessful.', [
                    'amount' => Number::currency($this->getAmount(), 'EUR', $notifiable->preferredLocale()),
                    'app' => config('app.name'),
                ]),
                __('Premium access is suspended until the invoice is paid.'),
                __('Please update your payment method to continue enjoying Premium features.'),
            ])
            ->action(__('Update payment information'), $notifiable->billingPortalUrl(route('profile.edit', ['section' => ProfileSection::SUBSCRIPTION])))
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }

    private function getAmount(): int
    {
        return $this->amount / 100;
    }
}
