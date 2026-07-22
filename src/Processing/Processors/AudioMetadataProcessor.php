<?php

declare(strict_types=1);

namespace Varsite\Media\Processing\Processors;

use getID3;
use Illuminate\Support\Facades\Storage;
use Varsite\Media\Contracts\MediaProcessor;
use Varsite\Media\Enums\MediaType;
use Varsite\Media\Models\Media;

/**
 * Odczyt podstawowych metadanych audio (duration). Host-agnostyczny:
 * pobiera plik do temp (działa dla local i S3/R2). Waveform → Faza 2 (osobny procesor).
 */
final class AudioMetadataProcessor implements MediaProcessor
{
    public function supports(Media $media): bool
    {
        return $media->type() === MediaType::Audio;
    }

    public function process(Media $media): void
    {
        $tmp = tempnam(sys_get_temp_dir(), 'media_');
        if ($tmp === false) {
            return;
        }

        try {
            file_put_contents($tmp, Storage::disk($media->disk)->get($media->path));
            $info = (new getID3)->analyze($tmp);
            $duration = isset($info['playtime_seconds']) ? (float) $info['playtime_seconds'] : null;

            if ($duration !== null) {
                $media->update(['duration' => round($duration, 3)]);
            }
        } finally {
            @unlink($tmp);
        }
    }
}
