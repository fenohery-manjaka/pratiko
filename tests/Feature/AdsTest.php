<?php

use App\Models\Page;
use App\Models\Post;
use App\Models\Tool;
use App\Services\SiteSettings;

function enableAds(): void
{
    app(SiteSettings::class)->save([
        'adsense_client' => 'ca-pub-1234567890123456',
        'adsense_slots' => ['post_intro' => '111111', 'post_middle' => '222222', 'post_end' => '333333', 'tool_below' => '444444', 'tool_text' => '555555'],
    ]);
}

test('sans identifiant AdSense, aucune annonce ni script publicitaire', function () {
    $post = Post::factory()->create();

    $this->get($post->path())->assertOk()->assertDontSee('adsbygoogle', false);
});

test('avec AdSense, l\'article a trois emplacements à hauteur réservée et le script', function () {
    enableAds();
    $post = Post::factory()->create();

    $html = $this->get($post->path())->assertOk()->getContent();

    expect(substr_count($html, 'class="adsbygoogle'))->toBe(3)
        ->and(substr_count($html, 'pagead2.googlesyndication.com/pagead/js/adsbygoogle.js'))->toBe(1)
        ->and($html)->toContain('data-ad-slot="111111"')
        ->and($html)->toContain('min-h-[280px]');
});

test('avec AdSense, la page d\'outil a deux emplacements', function () {
    enableAds();
    $tool = Tool::factory()->create();

    $html = $this->get(route('tools.show', $tool))->getContent();

    expect(substr_count($html, 'class="adsbygoogle'))->toBe(2);
});

test('aucune annonce sur Contact, Confidentialité et Mentions légales', function () {
    enableAds();
    Page::factory()->create(['slug' => Page::SLUG_PRIVACY]);
    Page::factory()->create(['slug' => Page::SLUG_LEGAL]);

    foreach ([route('contact.create'), route('pages.privacy'), route('pages.legal')] as $url) {
        $this->get($url)->assertOk()->assertDontSee('adsbygoogle', false);
    }
});

test('ads.txt sert la ligne réglée dans le CMS, sinon 404', function () {
    $this->get('/ads.txt')->assertNotFound();

    app(SiteSettings::class)->save(['ads_txt' => 'google.com, pub-1234567890123456, DIRECT, f08c47fec0942fa0']);

    $this->get('/ads.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('google.com, pub-1234567890123456, DIRECT, f08c47fec0942fa0', false);
});

test('la mesure d\'audience Umami est chargée seulement si elle est réglée', function () {
    $this->get(route('home'))->assertDontSee('data-website-id', false);

    app(SiteSettings::class)->save([
        'umami_script_url' => 'https://stats.example.com/script.js',
        'umami_website_id' => '6d9f1a1e-3c5b-4a7e-9b1f-2a3c4d5e6f70',
    ]);

    $this->get(route('home'))
        ->assertSee('src="https://stats.example.com/script.js"', false)
        ->assertSee('data-website-id="6d9f1a1e-3c5b-4a7e-9b1f-2a3c4d5e6f70"', false);
});
