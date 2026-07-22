<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Varsite\Media\Models\Media;

/** @mixin Media */
final class MediaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type()->value,
            'url' => $this->url(),
            'filename' => $this->filename,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'width' => $this->width,
            'height' => $this->height,
            'duration' => $this->duration,
            'alt' => $this->alt,
            'description' => $this->description,
            'slug' => $this->slug,
            'tags' => $this->tags,
            'conversions' => MediaConversionResource::collection($this->whenLoaded('conversions')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
