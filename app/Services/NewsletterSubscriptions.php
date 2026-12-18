<?php

namespace App\Services;

use App\Mail\ConfirmSubscription;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Mail;

/**
 * Double opt-in : inscription, confirmation, désinscription.
 * La réponse au visiteur est toujours la même, que l'adresse existe ou non.
 */
class NewsletterSubscriptions
{
    public function __construct(private SiteSettings $settings) {}

    public function subscribe(string $email, string $source): void
    {
        $subscriber = Subscriber::query()->firstOrNew(['email' => $email]);

        if ($subscriber->exists && $subscriber->isActive()) {
            return;
        }

        if (! $subscriber->exists || $subscriber->unsubscribed_at !== null) {
            $subscriber->source = $source;
        }

        $subscriber->forceFill([
            'token' => Subscriber::newToken(),
            'consented_at' => now(),
            'confirmed_at' => null,
            'unsubscribed_at' => null,
        ])->save();

        Mail::to($subscriber->email)->queue(new ConfirmSubscription($subscriber, (string) $this->settings->get('site_name')));
    }

    public function confirm(Subscriber $subscriber): void
    {
        if ($subscriber->confirmed_at === null) {
            $subscriber->forceFill(['confirmed_at' => now(), 'unsubscribed_at' => null])->save();
        }
    }

    public function unsubscribe(Subscriber $subscriber): void
    {
        if ($subscriber->unsubscribed_at === null) {
            $subscriber->forceFill(['unsubscribed_at' => now()])->save();
        }
    }
}
