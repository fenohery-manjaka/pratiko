<?php

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Mail::fake();
});

/**
 * @return array{name: string, email: string, message: string, website: string}
 */
function validContactInput(): array
{
    return [
        'name' => 'Rado',
        'email' => 'rado@example.com',
        'message' => 'Bonjour, une question sur la hauteur de marche.',
        'website' => '',
    ];
}

test('un message de contact valide est enregistré et prévient l\'éditeur', function () {
    $response = $this->post(route('contact.store'), validContactInput());

    $response->assertRedirect(route('contact.thanks'));
    expect(ContactMessage::query()->sole())
        ->name->toBe('Rado')
        ->email->toBe('rado@example.com');
    Mail::assertQueued(ContactMessageReceived::class);
});

test('un robot qui remplit le champ piège n\'enregistre rien', function () {
    $response = $this->post(route('contact.store'), [...validContactInput(), 'website' => 'http://spam.example']);

    $response->assertRedirect(route('contact.thanks'));
    expect(ContactMessage::query()->count())->toBe(0);
    Mail::assertNothingQueued();
});

test('un message incomplet est refusé', function (string $field, mixed $value) {
    $response = $this->post(route('contact.store'), [...validContactInput(), $field => $value]);

    $response->assertSessionHasErrors($field);
    expect(ContactMessage::query()->count())->toBe(0);
})->with([
    'nom vide' => ['name', ''],
    'e-mail invalide' => ['email', 'pas-un-email'],
    'message vide' => ['message', ''],
    'message trop long' => ['message', str_repeat('a', 5001)],
]);

test('les envois en rafale sont bloqués', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('contact.store'), validContactInput())->assertRedirect();
    }

    $this->post(route('contact.store'), validContactInput())->assertTooManyRequests();
});

test('un message de plus de 12 mois est effacé', function () {
    $old = ContactMessage::factory()->create(['created_at' => now()->subDays(366)]);
    $recent = ContactMessage::factory()->create(['created_at' => now()->subDays(300)]);

    $this->artisan('model:prune', ['--model' => [ContactMessage::class]])->assertSuccessful();

    expect(ContactMessage::query()->pluck('id')->all())->toBe([$recent->id])
        ->and(ContactMessage::query()->find($old->id))->toBeNull();
});
