<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberToolData;
use App\Models\Subscriber;
use App\Models\ToolSuggestion;
use App\Services\ToolSuggestions;
use App\Support\Seo;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * « Mon espace » : reprendre, voir ses outils, une suggestion, et ses données.
 */
class SpaceController extends Controller
{
    public function show(#[CurrentUser('members')] Member $member, ToolSuggestions $suggestions): View
    {
        $member->markSeen();

        $used = $member->toolData()
            ->whereHas('tool', fn ($query) => $query->published())
            ->with('tool')
            ->latest('last_used_at')
            ->get();

        return view('site.members.space', [
            'member' => $member,
            'used' => $used,
            'onMailingList' => Subscriber::query()->where('email', $member->email)->exists(),
            'suggestion' => $suggestions->forMember($member, array_values($used->pluck('tool_id')->all())),
            'seo' => new Seo(title: 'Mon espace', description: 'Mon espace', noindex: true, analytics: false),
        ]);
    }

    public function hideSuggestion(Request $request, #[CurrentUser('members')] Member $member, ToolSuggestion $suggestion, ToolSuggestions $suggestions): RedirectResponse|Response
    {
        $suggestions->dismiss($member, $suggestion);

        return $request->expectsJson() ? response()->noContent() : to_route('members.space');
    }

    /**
     * Toutes les données gardées sur le membre, dans un fichier lisible (RGPD).
     */
    public function export(#[CurrentUser('members')] Member $member): StreamedResponse
    {
        $subscriber = Subscriber::query()->firstWhere('email', $member->email);

        $data = [
            'email' => $member->email,
            'inscrit_le' => $member->created_at?->toIso8601String(),
            'vu_le' => $member->last_seen_at?->toIso8601String(),
            'liste_emails' => $subscriber === null ? null : [
                'inscrit_le' => $subscriber->consented_at?->toIso8601String(),
                'confirme_le' => $subscriber->confirmed_at?->toIso8601String(),
                'desinscrit_le' => $subscriber->unsubscribed_at?->toIso8601String(),
            ],
            'suggestions_masquees' => $member->dismissed_suggestions ?? [],
            'outils' => $member->toolData()->with('tool')->get()->map(fn (MemberToolData $row): array => [
                'outil' => $row->tool->name,
                'utilise_le' => $row->last_used_at->toIso8601String(),
                'donnees' => $row->data,
            ])->all(),
        ];

        return response()->streamDownload(
            fn () => print (json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)),
            'mes-donnees-'.now()->format('Y-m-d').'.json',
            ['Content-Type' => 'application/json; charset=UTF-8'],
        );
    }

    public function destroy(Request $request, #[CurrentUser('members')] Member $member): RedirectResponse
    {
        $request->validate(['confirmation' => ['accepted']], ['confirmation.accepted' => 'Coche la case pour confirmer la suppression.']);

        Auth::guard('members')->logout();

        DB::transaction(function () use ($request, $member): void {
            if ($request->boolean('newsletter')) {
                Subscriber::query()->where('email', $member->email)->delete();
            }

            $member->delete();
        });

        $request->session()->regenerate();

        // La copie gardée par les outils dans ce navigateur part avec le compte.
        return to_route('members.login')
            ->with('status', 'Ton compte et tes données sont effacés.')
            ->header('Clear-Site-Data', '"storage"');
    }
}
