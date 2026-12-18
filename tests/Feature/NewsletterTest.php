<?php

use App\Mail\ConfirmSubscription;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\SiteSettings;
use Illuminate\Support\Facades\Mail;

beforeEach(fn () => Mail::fake());

test('une inscription crée un abonné non confirmé et envoie l\'e-mail de confirmation', function () {
    $this->post(route('newsletter.store'), ['email' => 'Lecteur@Example.com', 'consent' => '1', 'source' => 'article'])
        ->assertRedirect(route('newsletter.pending'));

    $subscriber = Subscriber::query()->sole();

    expect($subscriber->email)->toBe('lecteur@example.com')
        ->and($subscriber->source)->toBe('article')
        ->and($subscriber->confirmed_at)->toBeNull()
        ->and($subscriber->consented_at)->not->toBeNull();

    Mail::assertQueued(ConfirmSubscription::class, fn ($mail) => $mail->hasTo('lecteur@example.com'));
});

test('sans la case de consentement cochée, rien n\'est enregistré', function () {
    $this->post(route('newsletter.store'), ['email' => 'lecteur@example.com', 'source' => 'home'])
        ->assertSessionHasErrors('consent');

    $this->post(route('newsletter.store'), ['email' => 'lecteur@example.com', 'consent' => '1', 'website' => 'spam'])
        ->assertRedirect(route('newsletter.pending'));

    expect(Subscriber::query()->count())->toBe(0);
    Mail::assertNothingQueued();
});

test('le lien de confirmation confirme l\'abonné et mène à la page merci', function () {
    $subscriber = Subscriber::factory()->create();

    $this->get(route('newsletter.confirm', $subscriber->token))->assertRedirect(route('newsletter.thanks'));
    $this->get(route('newsletter.thanks'))->assertOk()->assertSee('<meta name="robots" content="noindex', false);

    expect($subscriber->fresh()->confirmed_at)->not->toBeNull();
    $this->get(route('newsletter.confirm', 'jeton-inconnu'))->assertNotFound();
});

test('la désinscription se fait en un clic depuis le lien de l\'e-mail', function () {
    $subscriber = Subscriber::factory()->confirmed()->create();

    $this->get(route('newsletter.unsubscribe', $subscriber->token))->assertOk()->assertSee('Me désinscrire');
    $this->post(route('newsletter.unsubscribe.store', $subscriber->token))->assertOk()->assertSee('désinscrit');

    expect($subscriber->fresh()->unsubscribed_at)->not->toBeNull();
});

test('une adresse déjà confirmée ne crée pas de doublon et ne révèle rien', function () {
    Subscriber::factory()->confirmed()->create(['email' => 'deja@example.com']);

    $this->post(route('newsletter.store'), ['email' => 'deja@example.com', 'consent' => '1'])
        ->assertRedirect(route('newsletter.pending'));

    expect(Subscriber::query()->count())->toBe(1);
    Mail::assertNothingQueued();
});

test('l\'administrateur exporte les abonnés confirmés en CSV, le rédacteur n\'y a pas accès', function () {
    Subscriber::factory()->confirmed()->create(['email' => 'a@example.com']);
    Subscriber::factory()->create(['email' => 'non-confirme@example.com']);
    Subscriber::factory()->confirmed()->create(['email' => 'parti@example.com', 'unsubscribed_at' => now()]);

    $response = $this->actingAs(User::factory()->admin()->create())->get(route('admin.subscribers.export'));
    $response->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    $csv = $response->streamedContent();

    expect($csv)->toContain('a@example.com')
        ->not->toContain('non-confirme@example.com')
        ->not->toContain('parti@example.com');

    $this->actingAs(User::factory()->create())->get(route('admin.subscribers.export'))->assertForbidden();
});

test('les inscriptions jamais confirmées sont effacées après 30 jours', function () {
    Subscriber::factory()->create(['created_at' => now()->subDays(31)]);
    Subscriber::factory()->create(['created_at' => now()->subDays(5)]);
    Subscriber::factory()->confirmed()->create(['created_at' => now()->subDays(400)]);

    $this->artisan('model:prune', ['--model' => [Subscriber::class]])->assertSuccessful();

    expect(Subscriber::query()->count())->toBe(2);
});

test('la page de désinscription ne transmet pas son lien à la mesure d\'audience', function () {
    app(SiteSettings::class)->save(['umami_script_url' => 'https://stats.example.com/script.js', 'umami_website_id' => 'abc']);
    $subscriber = Subscriber::factory()->confirmed()->create();

    $this->get(route('newsletter.unsubscribe', $subscriber->token))->assertOk()->assertDontSee('data-website-id', false);
});

test('une adresse qui ressemble à une formule est neutralisée dans l\'export CSV', function () {
    Subscriber::factory()->confirmed()->create(['email' => '=hyperlink(1)@example.com']);

    $csv = $this->actingAs(User::factory()->admin()->create())->get(route('admin.subscribers.export'))->streamedContent();

    expect($csv)->toContain("'=hyperlink(1)@example.com");
});
