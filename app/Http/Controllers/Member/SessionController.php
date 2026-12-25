<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\LoginLinkRequest;
use App\Models\Tool;
use App\Services\MemberLogin;
use App\Services\NewsletterSubscriptions;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

/**
 * Connexion et déconnexion d'un membre, par lien reçu par e-mail.
 */
class SessionController extends Controller
{
    public function create(Request $request): Response|RedirectResponse
    {
        if (Auth::guard('members')->check()) {
            return to_route('members.space');
        }

        return $this->page('site.members.login', 'Mon espace', ['tool' => $this->tool($request)]);
    }

    public function store(LoginLinkRequest $request, MemberLogin $login, NewsletterSubscriptions $newsletter): RedirectResponse
    {
        if (! $request->isSpam()) {
            $email = $request->validated('email');
            $login->sendLink($email, $this->tool($request)?->slug);

            if ($request->boolean('newsletter')) {
                $newsletter->subscribe($email, 'compte');
            }
        }

        return to_route('members.pending');
    }

    public function pending(): Response
    {
        return $this->page('site.members.pending', 'Vérifie ta boîte mail');
    }

    /**
     * Affiche un bouton sans connecter : certains antivirus ouvrent les liens des e-mails.
     */
    public function confirm(Request $request, string $token, MemberLogin $login): Response
    {
        $member = $login->find($token);

        return $member === null
            ? $this->expired()
            : $this->page('site.members.confirm', 'Se connecter', ['member' => $member, 'action' => $request->fullUrl()]);
    }

    public function enter(Request $request, string $token, MemberLogin $login): RedirectResponse|Response
    {
        if (! $login->enter($token)) {
            return $this->expired();
        }

        $request->session()->regenerate();
        $tool = $this->tool($request);

        return $tool === null ? to_route('members.space') : to_route('tools.show', $tool);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('members')->logout();
        $request->session()->regenerate();

        return to_route('members.login');
    }

    /**
     * Outil d'où vient le visiteur. Seul un outil publié est accepté, jamais une adresse libre.
     */
    private function tool(Request $request): ?Tool
    {
        $slug = $request->input('outil');

        return is_string($slug) ? Tool::query()->published()->where('slug', $slug)->first() : null;
    }

    private function expired(): Response
    {
        return $this->page('site.members.expired', 'Lien expiré')->setStatusCode(410);
    }

    /**
     * @param  view-string  $view
     * @param  array<string, mixed>  $data
     */
    private function page(string $view, string $title, array $data = []): Response
    {
        return response()->view($view, [...$data, 'seo' => new Seo(title: $title, description: $title, noindex: true, analytics: false)]);
    }
}
