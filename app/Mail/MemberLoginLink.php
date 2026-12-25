<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Lien de connexion d'un membre, à usage unique.
 * Chiffré dans la file d'attente : le jeton n'est en clair que dans l'e-mail.
 */
class MemberLoginLink extends Mailable implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(private string $token, private ?string $toolSlug, private string $siteName) {}

    public function url(): string
    {
        return route('members.enter', array_filter(['token' => $this->token, 'outil' => $this->toolSlug]));
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Ton lien de connexion à {$this->siteName}");
    }

    public function content(): Content
    {
        return new Content(text: 'mail.member-login-link', with: [
            'siteName' => $this->siteName,
            'url' => $this->url(),
            'minutes' => config('members.login_link_minutes'),
        ]);
    }
}
