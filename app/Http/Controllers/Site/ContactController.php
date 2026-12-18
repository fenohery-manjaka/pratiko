<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreContactMessageRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Services\SiteSettings;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('site.contact', [
            'seo' => new Seo(
                title: 'Contact',
                description: 'Une question, une erreur repérée dans un calcul ou une idée d\'outil ? Écris-nous, on répond sous quelques jours.',
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => 'Contact', 'url' => route('contact.create')],
                ],
            ),
        ]);
    }

    public function store(StoreContactMessageRequest $request, SiteSettings $settings): RedirectResponse
    {
        if ($request->isSpam()) {
            return to_route('contact.thanks');
        }

        $message = ContactMessage::query()->create($request->safe()->only(['name', 'email', 'message']));

        Mail::to($settings->get('contact_email'))->queue(new ContactMessageReceived($message));

        return to_route('contact.thanks');
    }

    public function thanks(): View
    {
        return view('site.contact-thanks', [
            'seo' => new Seo(
                title: 'Message envoyé',
                description: 'Ton message est bien parti.',
                noindex: true,
            ),
        ]);
    }
}
