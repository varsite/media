<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Varsite\Media\Models\MediaConversion;

/** @mixin MediaConversion */
final class MediaConversionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'url' => $this->url(),
            'mime' => $this->mime,
            'size' => $this->size,
            'meta' => $this->meta,
        ];
    }
}
