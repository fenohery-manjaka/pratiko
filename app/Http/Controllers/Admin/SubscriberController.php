<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/subscribers/Index', [
            'subscribers' => Subscriber::query()->latest()->paginate(50)
                ->through(fn (Subscriber $subscriber): array => [
                    'id' => $subscriber->id,
                    'email' => $subscriber->email,
                    'source' => $subscriber->source,
                    'createdAt' => $subscriber->created_at?->toIso8601String(),
                    'status' => match (true) {
                        $subscriber->unsubscribed_at !== null => 'Désinscrit',
                        $subscriber->confirmed_at !== null => 'Confirmé',
                        default => 'En attente',
                    },
                ]),
            'counts' => [
                'active' => Subscriber::query()->whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->count(),
                'pending' => Subscriber::query()->whereNull('confirmed_at')->count(),
                'unsubscribed' => Subscriber::query()->whereNotNull('unsubscribed_at')->count(),
            ],
            'retentionDays' => Subscriber::UNCONFIRMED_RETENTION_DAYS,
        ]);
    }

    /**
     * Abonnés confirmés et toujours inscrits, pour l'outil d'envoi (Brevo…).
     */
    public function export(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new RuntimeException('Impossible d\'écrire l\'export CSV.');
            }

            fputcsv($output, ['email', 'source', 'confirmed_at'], escape: '');

            Subscriber::query()->whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->orderBy('id')
                ->lazyById(500)
                ->each(fn (Subscriber $subscriber) => fputcsv($output, [
                    self::spreadsheetSafe($subscriber->email),
                    self::spreadsheetSafe($subscriber->source),
                    $subscriber->confirmed_at?->toIso8601String(),
                ], escape: ''));

            fclose($output);
        }, 'abonnes-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Une cellule qui commence par = + - @ serait lue comme une formule par Excel.
     */
    private static function spreadsheetSafe(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }

    /**
     * Suppression définitive (demande d'effacement RGPD).
     */
    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        Toast::success('Abonné supprimé.');

        return back();
    }
}
