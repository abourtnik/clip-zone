<?php

namespace App\Console\Commands\Premium;

use App\Models\Subscription;
use App\Notifications\Premium\TrialEnd;
use Illuminate\Console\Command;
use Stripe\Subscription as StripeSubscription;

class SendTrialsEnd extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'premium:trial_end';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send an email to active trial subscriptions which finished in 7 days';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $subscriptions = Subscription::query()
            ->whereNull('ends_at')
            ->where('stripe_status', StripeSubscription::STATUS_TRIALING)
            ->whereDate('trial_ends_at', '=', now()->addDays(config('plans.trial_period.email_reminder')))
            ->get();

        foreach ($subscriptions as $subscription) {
            $subscription->user->notify(new TrialEnd);
            $this->info(now()->format('Y-m-d H:i:s').' - Notify '.$subscription->user->username.'('.$subscription->user->id.') trials end.');
        }

        return self::SUCCESS;
    }
}
