<?php

use App\Mail\MemberLoginLink;
use App\Models\Member;
use App\Models\Subscriber;
use App\Models\Tool;
use App\Models\User;
use App\Services\MemberLogin;
use Illuminate\Support\Facades\Mail;

beforeEach(fn () => Mail::fake());

/** Adresse de connexion reçue par e-mail. */
function lienDeConnexion(string $email, ?string $tool = null): string
{
    app(MemberLogin::class)->sendLink($email, $tool);

    return Mail::queued(MemberLoginLink::class)->last()->url();
}

test('un e-mail suffit pour créer un compte et se connecter', function () {
    $this->post(route('members.login.store'), ['email' => 'Joueur@Example.com'])->assertRedirect(route('members.pending'));

    $member = Member::query()->sole();
    expect($member->email)->toBe('joueur@example.com')->and($member->confirmed_at)->toBeNull();

    $url = Mail::queued(MemberLoginLink::class)->sole()->url();

    // Ouvrir le lien ne connecte pas encore : un antivirus de messagerie l'ouvre aussi.
    $this->get($url)->assertOk()->assertSee('joueur@example.com');
    $this->assertGuest('members');

    $this->post($url)->assertRedirect(route('members.space'));
    $this->assertAuthenticatedAs($member, 'members');
    expect($member->fresh()->confirmed_at)->not->toBeNull();
});

test('un lien ne sert qu\'une fois et expire', function () {
    $url = lienDeConnexion('joueur@example.com');
    $this->post($url)->assertRedirect(route('members.space'));
    auth('members')->logout();

    $this->post($url)->assertStatus(410);
    $this->assertGuest('members');

    $late = lienDeConnexion('joueur@example.com');
    $this->travel(config('members.login_link_minutes') + 1)->minutes();
    $this->get($late)->assertStatus(410);
    $this->post($late)->assertStatus(410);
    $this->assertGuest('members');
});

test('le jeton n\'est jamais gardé en clair', function () {
    $url = lienDeConnexion('joueur@example.com');
    $token = basename((string) parse_url($url, PHP_URL_PATH));

    expect(Member::query()->sole()->login_token_hash)->not->toBe($token)->toBe(hash('sha256', $token));
});

test('après la connexion, le joueur revient à son outil, jamais à une adresse extérieure', function () {
    $tool = Tool::factory()->create();

    $this->post(lienDeConnexion('a@example.com', $tool->slug))->assertRedirect(route('tools.show', $tool));
    auth('members')->logout();
    $this->post(lienDeConnexion('a@example.com', 'https://pirate.example'))->assertRedirect(route('members.space'));
});

test('la newsletter n\'est demandée que si la case est cochée', function () {
    $this->post(route('members.login.store'), ['email' => 'a@example.com']);
    expect(Subscriber::query()->count())->toBe(0);

    $this->post(route('members.login.store'), ['email' => 'b@example.com', 'newsletter' => '1']);
    expect(Subscriber::query()->sole()->email)->toBe('b@example.com');
});

test('un robot qui remplit le champ piège ne crée rien', function () {
    $this->post(route('members.login.store'), ['email' => 'a@example.com', 'website' => 'spam'])->assertRedirect(route('members.pending'));

    expect(Member::query()->count())->toBe(0);
    Mail::assertNothingQueued();
});

test('un membre n\'entre jamais dans l\'administration, et un compte du CMS n\'est pas un membre', function () {
    $this->actingAs(Member::factory()->create(), 'members');
    auth()->shouldUse('web');

    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->get('/settings/profile')->assertRedirect(route('login'));

    auth('members')->logout();
    $this->actingAs(User::factory()->admin()->create())->get(route('members.space'))->assertRedirect(route('members.login'));
});

test('la progression est sauvegardée par membre et par outil, sans fuite', function () {
    $tool = Tool::factory()->create();
    [$alice, $bob] = Member::factory()->count(2)->create();

    $this->actingAs($alice, 'members')
        ->putJson(route('members.data.update', $tool), ['revision' => 0, 'donnees' => ['score' => 3], 'resume' => '3 défis joués'])
        ->assertOk()->assertJsonPath('revision', 1);
    $this->getJson(route('members.data.show', $tool))->assertJsonPath('donnees.score', 3)->assertJsonPath('connecte', true);

    $this->actingAs($bob, 'members')
        ->getJson(route('members.data.show', $tool))->assertJsonPath('donnees', null)->assertJsonPath('revision', 0);
});

test('un deuxième appareil en retard ne remplace pas la progression : il reçoit la plus récente', function () {
    $tool = Tool::factory()->create();
    $this->actingAs(Member::factory()->create(), 'members');
    $this->putJson(route('members.data.update', $tool), ['revision' => 0, 'donnees' => ['score' => 3]])->assertOk();

    $this->putJson(route('members.data.update', $tool), ['revision' => 0, 'donnees' => ['score' => 1]])
        ->assertStatus(409)->assertJsonPath('revision', 1)->assertJsonPath('donnees.score', 3);
    $this->putJson(route('members.data.update', $tool), ['revision' => 1, 'donnees' => ['score' => 4]])->assertOk()->assertJsonPath('revision', 2);
});

test('sans compte, la lecture dit « non connecté » et l\'écriture est refusée', function () {
    $tool = Tool::factory()->create();

    $this->getJson(route('members.data.show', $tool))->assertOk()->assertExactJson(['connecte' => false]);
    $this->putJson(route('members.data.update', $tool), ['revision' => 0, 'donnees' => ['score' => 1]])->assertUnauthorized();
});

test('une sauvegarde trop lourde est refusée', function () {
    $this->actingAs(Member::factory()->create(), 'members')
        ->putJson(route('members.data.update', Tool::factory()->create()), ['revision' => 0, 'donnees' => ['x' => str_repeat('a', config('members.tool_data_max_kilobytes') * 1024)]])
        ->assertUnprocessable();
});

test('Mon espace montre seulement les outils utilisés', function () {
    $used = Tool::factory()->create(['name' => 'Outil utilisé']);
    Tool::factory()->create(['name' => 'Outil jamais ouvert']);
    $this->actingAs(Member::factory()->create(), 'members')
        ->putJson(route('members.data.update', $used), ['revision' => 0, 'donnees' => ['a' => 1], 'resume' => '12 défis joués']);

    $this->get(route('members.space'))->assertOk()
        ->assertSee('Outil utilisé')->assertSee('12 défis joués')->assertDontSee('Outil jamais ouvert')
        ->assertSee('<meta name="robots" content="noindex', false);
});

test('un membre télécharge ses données puis supprime son compte', function () {
    $tool = Tool::factory()->create();
    $member = Member::factory()->create();
    $this->actingAs($member, 'members')->putJson(route('members.data.update', $tool), ['revision' => 0, 'donnees' => ['score' => 3]]);

    $export = $this->get(route('members.export'))->assertOk()->assertDownload()->streamedContent();
    expect(json_decode($export, true))->toHaveKey('email', $member->email)->and($export)->toContain('"score"')->not->toContain('token');

    $this->delete(route('members.destroy'))->assertSessionHasErrors('confirmation');
    $this->delete(route('members.destroy'), ['confirmation' => '1'])->assertRedirect(route('members.login'));

    $this->assertGuest('members');
    $this->assertDatabaseCount('members', 0);
    $this->assertDatabaseCount('member_tool_data', 0);
});

test('les comptes jamais confirmés ou oubliés sont effacés', function () {
    $kept = Member::factory()->create();
    Member::factory()->create(['confirmed_at' => null, 'created_at' => now()->subDays(config('members.unconfirmed_retention_days') + 1)]);
    Member::factory()->create(['last_seen_at' => now()->subDays(config('members.inactive_retention_days') + 1)]);

    $this->artisan('model:prune', ['--model' => [Member::class]]);

    expect(Member::query()->pluck('id')->all())->toBe([$kept->id]);
});

test('la suppression efface aussi l\'inscription aux e-mails, sauf si le membre la garde', function (bool $efface) {
    $member = Member::factory()->create(['email' => 'a@example.com']);
    Subscriber::factory()->create(['email' => 'a@example.com']);
    $this->actingAs($member, 'members');

    $this->get(route('members.space'))->assertSee('name="newsletter"', false);
    expect(json_decode($this->get(route('members.export'))->streamedContent(), true)['liste_emails'])->toHaveKey('inscrit_le');

    $this->delete(route('members.destroy'), ['confirmation' => '1', ...($efface ? ['newsletter' => '1'] : [])])
        ->assertHeader('Clear-Site-Data', '"storage"');

    expect(Subscriber::query()->count())->toBe($efface ? 0 : 1)->and(Member::query()->count())->toBe(0);
})->with([true, false]);

test('une ancienne adresse jamais confirmée n\'est pas effacée tant que son nouveau lien marche', function () {
    $member = Member::factory()->create(['confirmed_at' => null, 'last_seen_at' => null, 'created_at' => now()->subDays(30)]);
    app(MemberLogin::class)->sendLink($member->email);

    $this->artisan('model:prune', ['--model' => Member::class]);
    expect(Member::query()->count())->toBe(1);

    $this->travel(1)->days();
    $this->artisan('model:prune', ['--model' => Member::class]);
    expect(Member::query()->count())->toBe(0);
});
