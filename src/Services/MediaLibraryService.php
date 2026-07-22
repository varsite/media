<?php

declare(strict_types=1);

namespace Varsite\Media\Services;

use Varsite\Media\Models\Media;
use Varsite\Platform\Contracts\MediaLibrary;
use Varsite\Platform\Support\MediaReference;

/** Implementacja kontraktu Core: mapuje model Media → MediaReference (DTO). */
final class MediaLibraryService implements MediaLibrary
{
    public function find(int $id): ?MediaReference
    {
        $media = Media::find($id);

        if ($media === null) {
            return null;
        }

        return new MediaReference(
            id: $media->id,
            url: $media->url(),
            mimeType: $media->mime_type,
            duration: $media->duration,
        );
    }
}
