<?php

namespace App\Services;

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Laravel\Facades\Image;

/**
 * Médiathèque : toute image envoyée est convertie en WebP, avec ses variantes.
 */
class MediaLibrary
{
    public const string DISK = 'public';

    public const int MAX_WIDTH = 1600;

    public const int QUALITY = 82;

    /**
     * Variantes produites pour chaque image (largeur maximale).
     *
     * @var array<string, int>
     */
    public const array VARIANTS = ['card' => 640];

    public function store(UploadedFile $file, string $alt, ?User $uploader): Media
    {
        $base = 'media/'.now()->format('Y/m').'/'.Str::uuid();
        // Décodée une seule fois : une photo de 6000 px occupe déjà ~100 Mo en mémoire.
        $image = Image::decode($file->getRealPath())->scaleDown(width: self::MAX_WIDTH);
        $original = $this->encode($image, "{$base}.webp");
        $variants = [];

        foreach (self::VARIANTS as $name => $width) {
            $variants[$name] = $this->encode((clone $image)->scaleDown(width: $width), "{$base}-{$name}.webp");
        }

        return Media::query()->create([
            'disk' => self::DISK,
            'path' => $original['path'],
            'alt' => $alt,
            'width' => $original['width'],
            'height' => $original['height'],
            'mime' => 'image/webp',
            'size' => $original['size'],
            'variants' => array_map(fn (array $variant): array => array_diff_key($variant, ['size' => true]), $variants),
            'uploaded_by' => $uploader?->id,
        ]);
    }

    public function delete(Media $media): void
    {
        Storage::disk($media->disk)->delete($media->allPaths());
        $media->delete();
    }

    /**
     * @return array{path: string, width: int, height: int, size: int}
     */
    private function encode(ImageInterface $image, string $path): array
    {
        $encoded = (string) $image->encode(new WebpEncoder(quality: self::QUALITY));

        Storage::disk(self::DISK)->put($path, $encoded);

        return ['path' => $path, 'width' => $image->width(), 'height' => $image->height(), 'size' => strlen($encoded)];
    }
}
