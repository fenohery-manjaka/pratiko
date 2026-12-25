<?php

namespace App\Services;

use App\Mail\MemberLoginLink;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Connexion des membres par lien : demander, reconnaître, utiliser une seule fois.
 * La réponse au visiteur est la même, que l'adresse ait déjà un compte ou non.
 */
class MemberLogin
{
    public function __construct(private SiteSettings $settings) {}

    public function sendLink(string $email, ?string $toolSlug = null): void
    {
        $token = Str::random(64);

        Member::query()->firstOrCreate(['email' => $email])->forceFill([
            'login_token_hash' => self::hash($token),
            'login_token_expires_at' => now()->addMinutes(config('members.login_link_minutes')),
        ])->save();

        Mail::to($email)->queue(new MemberLoginLink($token, $toolSlug, (string) $this->settings->get('site_name')));
    }

    /**
     * Membre à qui appartient un lien encore valable.
     */
    public function find(string $token): ?Member
    {
        return Member::query()
            ->where('login_token_hash', self::hash($token))
            ->where('login_token_expires_at', '>', now())
            ->first();
    }

    /**
     * Connecte le membre et rend le lien inutilisable, même si deux clics arrivent ensemble.
     */
    public function enter(string $token): bool
    {
        $member = $this->find($token);

        if ($member === null) {
            return false;
        }

        $used = Member::query()->whereKey($member->id)
            ->where('login_token_hash', self::hash($token))
            ->update(['login_token_hash' => null, 'login_token_expires_at' => null]);

        if ($used !== 1) {
            return false;
        }

        $member->refresh();
        $member->forceFill(['confirmed_at' => $member->confirmed_at ?? now(), 'last_seen_at' => now()])->save();

        Auth::guard('members')->login($member, remember: true);

        return true;
    }

    private static function hash(string $token): string
    {
        return hash('sha256', $token);
    }
}
