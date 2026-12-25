<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChallengeImportRequest;
use App\Http\Requests\Admin\ChallengePublishRequest;
use App\Http\Requests\Admin\ChallengeRequest;
use App\Models\Challenge;
use App\Models\ChallengeReport;
use App\Services\ChallengeCatalog;
use App\Services\ChallengeEditor;
use App\Services\ChallengeImporter;
use App\Services\ChallengeTemplate;
use App\Support\Challenges\InvalidChallengeSheet;
use App\Support\Options;
use App\Support\Seo;
use App\Support\Toast;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ChallengeController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'max:60'],
            'technology' => ['nullable', 'string', 'max:60'],
            'mechanism' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', 'in:draft,published,reported'],
        ]);
        $openReports = fn ($query) => $query->whereNull('handled_at');

        $challenges = Challenge::query()
            ->select(['id', 'slug', 'title', 'type', 'technology', 'mechanism', 'level', 'is_published'])
            ->withSum('results as passed', 'passed')
            ->withSum('results as failed', 'failed')
            ->withCount(['reports as open_reports' => $openReports])
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query->whereLike('title', '%'.addcslashes($search, '%_\\').'%'))
            ->when($filters['type'] ?? null, fn ($query, string $type) => $query->where('type', $type))
            ->when($filters['technology'] ?? null, fn ($query, string $technology) => $query->where('technology', $technology))
            ->when($filters['mechanism'] ?? null, fn ($query, string $mechanism) => $query->where('mechanism', $mechanism))
            ->when(($filters['status'] ?? null) === 'draft', fn ($query) => $query->where('is_published', false))
            ->when(($filters['status'] ?? null) === 'published', fn ($query) => $query->where('is_published', true))
            ->when(($filters['status'] ?? null) === 'reported', fn ($query) => $query->whereHas('reports', $openReports))
            ->orderByDesc('open_reports')
            ->orderBy('id')
            ->paginate(50)
            ->withQueryString()
            ->through($this->row(...));

        return Inertia::render('admin/challenges/Index', [
            'challenges' => $challenges,
            'filters' => $filters,
            'types' => $this->typeOptions(),
            'technologies' => Options::challengeValues('technology'),
            'mechanisms' => Options::challengeValues('mechanism'),
            'importMaxFiles' => config('challenges.import_max_files'),
        ]);
    }

    public function create(ChallengeTemplate $template): Response
    {
        return Inertia::render('admin/challenges/Form', [
            'challenge' => null,
            'templates' => $template->all(),
            'types' => $this->typeOptions(),
        ]);
    }

    public function store(ChallengeRequest $request, ChallengeEditor $editor): RedirectResponse
    {
        $challenge = $this->readSheet(fn (): Challenge => $editor->create($request->validated('source')));

        Toast::success('Défi créé en brouillon.');

        return to_route('admin.challenges.edit', $challenge);
    }

    public function edit(Challenge $challenge): Response
    {
        return Inertia::render('admin/challenges/Form', [
            'challenge' => [
                ...$this->row($challenge->loadSum('results as passed', 'passed')->loadSum('results as failed', 'failed')),
                'source' => $challenge->source,
                'reports' => $challenge->reports()->latest()->limit(50)->get()->map(fn (ChallengeReport $report): array => [
                    'id' => $report->id,
                    'reason' => config('challenges.report_reasons')[$report->reason] ?? $report->reason,
                    'message' => $report->message,
                    'createdAt' => $report->created_at?->toIso8601String(),
                    'handled' => $report->handled_at !== null,
                ]),
            ],
            'templates' => [],
            'types' => $this->typeOptions(),
        ]);
    }

    public function update(ChallengeRequest $request, Challenge $challenge, ChallengeEditor $editor): RedirectResponse
    {
        $this->readSheet(fn (): Challenge => $editor->update($challenge, $request->validated('source')));

        Toast::success('Défi enregistré.');

        return back();
    }

    public function destroy(Challenge $challenge): RedirectResponse
    {
        if ($challenge->is_published) {
            Toast::error('Dépublie le défi avant de le supprimer.');

            return back();
        }

        $challenge->delete();

        Toast::success('Défi supprimé.');

        return to_route('admin.challenges.index');
    }

    public function import(ChallengeImportRequest $request, ChallengeImporter $importer): RedirectResponse
    {
        $report = $importer->import($request->sheets());
        $messages = array_map(fn (string $file, string $message): string => "{$file} : {$message}", array_keys($report->errors), $report->errors);

        $messages === [] ? Toast::success($report->summary()) : Toast::warning($report->summary());

        return $messages === [] ? back() : back()->withErrors(['sheets' => implode("\n", $messages)]);
    }

    public function publish(ChallengePublishRequest $request): RedirectResponse
    {
        $challenges = Challenge::query()->whereKey($request->validated('ids'))->get();
        $publish = $request->boolean('publish');

        DB::transaction(fn () => $challenges->each(fn (Challenge $challenge) => $publish ? $challenge->publish() : $challenge->unpublish()));

        Toast::success($challenges->count().($publish ? ' défi(s) publié(s).' : ' défi(s) repassé(s) en brouillon.'));

        return back();
    }

    public function handleReport(ChallengeReport $report): RedirectResponse
    {
        $report->forceFill(['handled_at' => $report->handled_at === null ? now() : null])->save();

        return back();
    }

    /**
     * Joue le défi comme sur le site, même en brouillon ; rien n'est compté.
     */
    public function preview(Challenge $challenge, ChallengeCatalog $catalog): View
    {
        return view('site.tools.challenge-preview', [
            'challenge' => $challenge,
            'data' => ['regles' => $catalog->rules(), 'defi' => $challenge->toGame()],
            'seo' => new Seo(title: 'Aperçu : '.$challenge->title, description: 'Aperçu', noindex: true, analytics: false),
        ]);
    }

    /**
     * @param  Closure(): Challenge  $action
     */
    private function readSheet(Closure $action): Challenge
    {
        try {
            return $action();
        } catch (InvalidChallengeSheet $exception) {
            throw ValidationException::withMessages(['source' => $exception->getMessage()]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function row(Challenge $challenge): array
    {
        $passed = (int) $challenge->getAttribute('passed');
        $played = $passed + (int) $challenge->getAttribute('failed');

        return [
            'id' => $challenge->id,
            'title' => $challenge->title,
            'slug' => $challenge->slug,
            'type' => config("challenges.types.{$challenge->type}.label") ?? $challenge->type,
            'technology' => $challenge->technology,
            'mechanism' => $challenge->mechanism,
            'level' => config("challenges.levels.{$challenge->level}") ?? $challenge->level,
            'isPublished' => $challenge->is_published,
            'played' => $played,
            'successRate' => $played === 0 ? null : (int) round(100 * $passed / $played),
            'openReports' => (int) $challenge->getAttribute('open_reports'),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function typeOptions(): array
    {
        /** @var array<string, array{label: string}> $types */
        $types = config('challenges.types');

        return array_map(fn (string $key, array $type): array => ['value' => $key, 'label' => $type['label']], array_keys($types), $types);
    }
}
