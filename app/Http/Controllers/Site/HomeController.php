<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tool;
use App\Services\SiteSettings;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class HomeController extends Controller
{
    public function __invoke(SiteSettings $settings): View
    {
        $tools = Tool::query()->published()->with('latestGuide.category')->orderBy('position')->orderBy('name')->get();
        $toolsWithGoal = $tools->filter(fn (Tool $tool): bool => $tool->goal() !== null)->values();
        $domains = $this->domains($tools);

        return view('site.home', [
            'goals' => $toolsWithGoal->count() >= config('pratiko.home_goals_min_tools') ? $toolsWithGoal : collect(),
            'hasTools' => $tools->isNotEmpty(),
            'domains' => $domains,
            'toolsByDomain' => $tools->groupBy(fn (Tool $tool): string => (string) $tool->domainSlug()),
            // Outil sans domaine, ou dont la catégorie n'existe pas encore : il reste visible.
            'otherTools' => $tools->reject(fn (Tool $tool): bool => $domains->contains('slug', $tool->domainSlug()))->values(),
            'latestPosts' => Post::query()->published()->with(['category', 'cover'])->latest('published_at')->limit(5)->get(),
            'seo' => new Seo(
                title: $settings->get('site_name'),
                description: $settings->get('site_description'),
            ),
        ]);
    }

    /**
     * Domaines qui ont au moins un guide ou un outil publié, avec leurs derniers guides.
     *
     * @param  Collection<int, Tool>  $tools
     * @return Collection<int, Category>
     */
    private function domains(Collection $tools): Collection
    {
        $toolDomains = $tools->map(fn (Tool $tool): ?string => $tool->domainSlug())->filter()->unique()->values();

        return Category::query()
            ->where(fn (Builder $query) => $query
                ->whereHas('posts', fn (Builder $posts) => $posts->published())
                ->orWhereIn('slug', $toolDomains))
            ->with(['posts' => fn ($posts) => $posts->published()->latest('published_at')->limit(config('pratiko.home_domain_links'))->with('category')])
            ->orderBy('position')
            ->orderBy('name')
            ->get();
    }
}
