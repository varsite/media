<?php

declare(strict_types=1);

namespace Varsite\Media\Actions;

use Illuminate\Support\Facades\Storage;
use Varsite\Media\Events\MediaDeleted;
use Varsite\Media\Models\Media;

/** Usuwa pliki (oryginał + warianty) i soft-deletuje rekord (tombstone audytu). */
final class DeleteMediaAction
{
    public function execute(Media $media): void
    {
        foreach ($media->conversions as $conversion) {
            Storage::disk($conversion->disk)->delete($conversion->path);
        }

        Storage::disk($media->disk)->delete($media->path);

        $mediaId = $media->id;
        $media->conversions()->delete();
        $media->delete();

        MediaDeleted::dispatch($mediaId);
    }
}
