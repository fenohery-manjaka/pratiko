<?php

namespace App\Http\Resources\Admin;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Media
 */
class MediaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url(),
            'thumbUrl' => $this->url('card'),
            'alt' => $this->alt,
            'width' => $this->width,
            'height' => $this->height,
            'size' => $this->size,
            'createdAt' => $this->created_at?->toIso8601String(),
            'canEdit' => $request->user()?->can('update', $this->resource) ?? false,
        ];
    }
}
