<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\SubscribeRequest;
use App\Models\Subscriber;
use App\Services\NewsletterSubscriptions;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(SubscribeRequest $request, NewsletterSubscriptions $subscriptions): RedirectResponse
    {
        if (! $request->isSpam()) {
            $subscriptions->subscribe($request->validated('email'), $request->validated('source'));
        }

        return to_route('newsletter.pending');
    }

    public function pending(): View
    {
        return $this->page('site.newsletter.pending', 'Vérifie ta boîte mail');
    }

    public function confirm(string $token, NewsletterSubscriptions $subscriptions): RedirectResponse
    {
        $subscriptions->confirm($this->find($token));

        return to_route('newsletter.thanks');
    }

    public function thanks(): View
    {
        return $this->page('site.newsletter.thanks', 'Inscription confirmée');
    }

    public function unsubscribe(string $token): View
    {
        return $this->page('site.newsletter.unsubscribe', 'Se désinscrire', ['subscriber' => $this->find($token), 'done' => false]);
    }

    public function destroy(string $token, NewsletterSubscriptions $subscriptions): View
    {
        $subscriber = $this->find($token);
        $subscriptions->unsubscribe($subscriber);

        return $this->page('site.newsletter.unsubscribe', 'Désinscription confirmée', ['subscriber' => $subscriber, 'done' => true]);
    }

    private function find(string $token): Subscriber
    {
        return Subscriber::query()->where('token', $token)->firstOrFail();
    }

    /**
     * @param  view-string  $view
     * @param  array<string, mixed>  $data
     */
    private function page(string $view, string $title, array $data = []): View
    {
        return view($view, [...$data, 'seo' => new Seo(title: $title, description: $title, noindex: true, analytics: false)]);
    }
}
