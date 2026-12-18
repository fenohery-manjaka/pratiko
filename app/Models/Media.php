<?php

namespace App\Models;

use App\Models\Concerns\FlushesPageCache;
use Carbon\CarbonImmutable;
use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Image de la médiathèque, stockée en WebP avec ses variantes.
 *
 * @property int $id
 * @property string $disk
 * @property string $path
 * @property string $alt
 * @property int $width
 * @property int $height
 * @property string $mime
 * @property int $size
 * @property array<string, array{path: string, width: int, height: int}>|null $variants
 * @property int|null $uploaded_by
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['disk', 'path', 'alt', 'width', 'height', 'mime', 'size', 'variants', 'uploaded_by'])]
class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use FlushesPageCache, HasFactory;

    protected $table = 'media';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['variants' => 'array'];
    }

    public function url(?string $variant = null): string
    {
        $path = $this->variants[$variant]['path'] ?? $this->path;

        return Storage::disk($this->disk)->url($path);
    }

    public function variantWidth(?string $variant = null): int
    {
        return $this->variants[$variant]['width'] ?? $this->width;
    }

    public function variantHeight(?string $variant = null): int
    {
        return $this->variants[$variant]['height'] ?? $this->height;
    }

    /**
     * Tous les fichiers de l'image (original et variantes), pour la suppression.
     *
     * @return list<string>
     */
    public function allPaths(): array
    {
        return array_values(array_unique([$this->path, ...array_column($this->variants ?? [], 'path')]));
    }
}
