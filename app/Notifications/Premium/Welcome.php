<?php

namespace App\Notifications\Premium;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Number;

class Welcome extends Notification
{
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
            ->subject(__('Welcome to :app Premium!', [
                'app' => config('app.name'),
            ]))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('Thank you for subscribing to **:app Premium**!', [
                    'app' => config('app.name'),
                ]),
                __('Your :days-day trial begins immediately and will end on **:date**.', [
                    'days' => config('plans.trial_period.period'),
                    'date' => $notifiable->premium_subscription->trial_ends_at->isoFormat('LL'),
                ]),
                __('Your payment method will be charged **:price :frequency beginning :date**.', [
                    'price' => Number::currency((int) $notifiable->premium_subscription->plan->price, 'EUR', $notifiable->preferredLocale()),
                    'frequency' => $notifiable->premium_subscription->plan->billing_frequency,
                    'date' => $notifiable->premium_subscription->trial_ends_at->isoFormat('LL'),
                ]),
                new HtmlString(
                    __('You can manage and cancel your subscription at any time by going to your <a href=":account_url" class="text-decoration-none">:app Account</a>.', [
                        'app' => config('app.name'),
                        'account_url' => route('profile.edit'),
                    ])
                ),
                __('If you cancel your subscription, you retain access to :app Premium until the end of the billing period. No partial refund will be given.', [
                    'app' => config('app.name'),
                ]),
            ])
            ->success()
            ->action(
                __('Access to :app Premium', ['app' => config('app.name')]),
                route('pages.home', ['premium' => true])
            )
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }
}
