<?php

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('une image envoyée est convertie en WebP avec sa variante, texte alternatif obligatoire', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->image('escalier.jpg', 2400, 1600),
        'alt' => '',
    ])->assertSessionHasErrors('alt');

    $this->actingAs($admin)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->image('escalier.jpg', 2400, 1600),
        'alt' => 'Escalier droit en chêne',
    ])->assertRedirect();

    $media = Media::query()->sole();

    expect($media->mime)->toBe('image/webp')
        ->and($media->width)->toBe(1600)
        ->and($media->height)->toBe(1067)
        ->and($media->variants['card']['width'])->toBe(640);

    Storage::disk('public')->assertExists($media->path);
    Storage::disk('public')->assertExists($media->variants['card']['path']);
});

test('un fichier qui n\'est pas une image est refusé', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->create('script.php', 10, 'text/x-php'),
        'alt' => 'Texte',
    ])->assertSessionHasErrors('file');

    expect(Media::query()->count())->toBe(0);
});

test('supprimer une image efface ses fichiers', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->image('a.png', 800, 600),
        'alt' => 'Une image',
    ]);
    $media = Media::query()->sole();

    $this->actingAs($admin)->delete(route('admin.media.destroy', $media))->assertRedirect();

    Storage::disk('public')->assertMissing($media->path);
    expect(Media::query()->count())->toBe(0);
});

test('une image de plus de 6000 pixels de large est refusée avec un message clair', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.media.store'), ['file' => UploadedFile::fake()->image('immense.jpg', 6001, 10), 'alt' => 'Une image'])
        ->assertSessionHasErrors('file');
});
