<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tool;
use App\Services\HtmlSanitizer;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Vite;
use Illuminate\Support\HtmlString;

/**
 * Remplace Vite par un double qui note les polices demandées par la page.
 *
 * @return object{aliases: list<mixed>}
 */
function recordFontAliases(): object
{
    $vite = new class extends Vite
    {
        /** @var list<mixed> */
        public array $aliases = [];

        public function __invoke($entrypoints, $buildDirectory = null): HtmlString
        {
            return new HtmlString('');
        }

        public function fonts($aliases = null): HtmlString
        {
            $this->aliases[] = $aliases;

            return new HtmlString('');
        }
    };

    app()->instance(Vite::class, $vite);

    return $vite;
}

/**
 * Déclare un outil pour chaque clé donnée, avec sa phrase « Je veux… » et son domaine.
 *
 * @param  array<string, string>  $goals
 */
function configureToolGoals(array $goals, string $domain = 'argent-et-travail'): void
{
    config()->set('pratiko.tool_components', collect($goals)
        ->map(fn (string $goal): array => ['label' => $goal, 'entry' => null, 'goal' => $goal, 'domain' => $domain])
        ->all());
}

test('une page publique charge seulement la police du site, jamais celle de l\'admin', function () {
    $vite = recordFontAliases();

    $this->get(route('home'))->assertOk();

    expect($vite->aliases)->toBe(['figtree']);
});

test('l\'administration charge seulement sa propre police', function () {
    $vite = recordFontAliases();

    $this->get(route('login'))->assertOk();

    expect($vite->aliases)->toBe(['instrument-sans']);
});

test('l\'accueil présente tout pratiko, puis les domaines, les guides et l\'inscription', function () {
    Post::factory()->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder([
            'Règle un problème concret en quelques minutes.',
            'bientôt des formations',
            'data-home-domain',
            'id="articles-titre"',
            'id="inscription-home"',
        ], false)
        ->assertSee('href="'.route('blog.index').'"', false)
        ->assertSee('href="'.route('tools.index').'"', false);
});

test('avec moins de trois outils publiés, l\'accueil ne met aucun outil en avant', function () {
    configureToolGoals(['escalier' => 'Prévoir un escalier', 'prix' => 'Fixer mon prix', 'tarif' => 'Trouver mon tarif']);
    Tool::factory()->create(['component_key' => 'escalier']);
    Tool::factory()->create(['component_key' => 'prix']);
    Tool::factory()->draft()->create(['component_key' => 'tarif']);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('data-home-goal', false)
        ->assertDontSeeText('Je veux…');
});

test('à partir de trois outils publiés, chaque ligne « Je veux… » mène à son outil et à son guide publié', function () {
    configureToolGoals(['escalier' => 'Prévoir un escalier', 'prix' => 'Fixer mon prix', 'tarif' => 'Trouver mon tarif']);
    $stairs = Tool::factory()->create(['component_key' => 'escalier']);
    $price = Tool::factory()->create(['component_key' => 'prix']);
    $rate = Tool::factory()->create(['component_key' => 'tarif']);
    $priceGuide = Post::factory()->create(['tool_id' => $price->id]);
    $rateDraft = Post::factory()->draft()->create(['tool_id' => $rate->id]);

    $response = $this->get(route('home'))->assertOk()->assertSeeText('Je veux…');

    preg_match('/<section data-home-goals.*?<\/section>/s', $response->getContent(), $goals);
    expect($goals[0])
        ->toContain('Prévoir un escalier', 'Fixer mon prix', 'Trouver mon tarif')
        ->toContain('href="'.route('tools.show', $stairs).'"')
        ->toContain('href="'.route('tools.show', $price).'"')
        ->toContain('href="'.route('tools.show', $rate).'"')
        ->toContain('href="'.$priceGuide->url().'"')
        ->not->toContain($rateDraft->slug);
});

test('l\'accueil liste seulement les domaines qui ont un guide ou un outil publié', function () {
    configureToolGoals(['escalier' => 'Prévoir un escalier'], domain: 'maison');
    $withGuide = Category::factory()->create(['name' => 'Argent et travail', 'slug' => 'argent-et-travail']);
    $withTool = Category::factory()->create(['name' => 'Maison', 'slug' => 'maison']);
    $empty = Category::factory()->create(['name' => 'Numérique', 'slug' => 'numerique']);
    $guide = Post::factory()->for($withGuide)->create();
    Post::factory()->draft()->for($empty)->create();
    $tool = Tool::factory()->create(['component_key' => 'escalier']);

    $response = $this->get(route('home'))->assertOk();

    preg_match('/<section data-home-domains.*?<\/section>/s', $response->getContent(), $domains);
    expect(substr_count($domains[0], 'data-home-domain '))->toBe(2)
        ->and($domains[0])
        ->toContain('href="'.$withGuide->url().'"', 'href="'.$guide->url().'"', 'href="'.route('tools.show', $tool).'"')
        // Un domaine sans guide n'a pas encore de page utile : son titre n'est pas un lien.
        ->not->toContain('href="'.$withTool->url().'"')
        ->not->toContain('Numérique');
});

test('l\'accueil ne montre jamais un guide en brouillon ou programmé', function () {
    configureToolGoals(['escalier' => 'Prévoir un escalier', 'prix' => 'Fixer mon prix', 'tarif' => 'Trouver mon tarif']);
    $category = Category::factory()->create(['slug' => 'argent-et-travail']);
    $tools = collect(['escalier', 'prix', 'tarif'])->map(fn (string $key) => Tool::factory()->create(['component_key' => $key]));
    $published = Post::factory()->for($category)->create(['title' => 'Guide en ligne', 'tool_id' => $tools[0]->id]);
    Post::factory()->for($category)->draft()->create(['title' => 'Guide en brouillon', 'tool_id' => $tools[1]->id]);
    Post::factory()->for($category)->scheduled()->create(['title' => 'Guide programmé', 'tool_id' => $tools[0]->id]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($published->url(), false)
        ->assertDontSee('Guide en brouillon')
        ->assertDontSee('Guide programmé');
});

test('la présentation d\'un domaine s\'affiche en texte lisible et court', function () {
    $category = Category::factory()->create([
        'intro_html' => app(HtmlSanitizer::class)->clean('<p>Gérer l\'argent & le travail.</p><p>Suite '.str_repeat('longue ', 60).'</p>'),
    ]);
    Post::factory()->for($category)->create();

    $response = $this->get(route('home'))->assertOk()->assertSeeText('Gérer l\'argent & le travail. Suite');

    preg_match('/data-home-domain .*?<p[^>]*>(.*?)<\/p>/s', $response->getContent(), $intro);
    expect(mb_strlen(html_entity_decode($intro[1], ENT_QUOTES)))->toBeLessThanOrEqual(170);
});

test('un outil dont le domaine n\'existe pas encore reste visible sur l\'accueil', function () {
    configureToolGoals(['escalier' => 'Prévoir un escalier'], domain: 'pas-encore-cree');
    $tool = Tool::factory()->create(['component_key' => 'escalier']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('Autres outils')
        ->assertSee('href="'.route('tools.show', $tool).'"', false);
});

test('sans outil ni guide, l\'accueil s\'affiche sans bloc vide', function () {
    Category::factory()->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('Règle un problème concret en quelques minutes.')
        ->assertDontSee('data-home-goals', false)
        ->assertDontSee('data-home-domains', false)
        ->assertDontSee('id="articles-titre"', false)
        ->assertSee('id="inscription-home"', false);
});

test('aucune page publique ne parle de chantier', function () {
    $this->seed(PageSeeder::class);
    $tool = Tool::factory()->create();
    $post = Post::factory()->create(['tool_id' => $tool->id]);

    $urls = [
        route('home'), route('blog.index'), $post->category->url(), $post->url(),
        route('tools.index'), route('tools.show', $tool), route('contact.create'),
        route('pages.about'), route('pages.legal'), route('pages.privacy'),
        route('newsletter.pending'), route('newsletter.thanks'), route('contact.thanks'),
    ];

    foreach ($urls as $url) {
        expect(mb_strtolower($this->get($url)->assertOk()->getContent()))->not->toContain('chantier');
    }

    expect(mb_strtolower($this->get('/page-inconnue')->assertNotFound()->getContent()))->not->toContain('chantier');
});
