<?php

declare(strict_types=1);

namespace Varsite\Media\Processing\Processors;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Varsite\Media\Contracts\MediaProcessor;
use Varsite\Media\Enums\MediaType;
use Varsite\Media\Events\MediaConversionCompleted;
use Varsite\Media\Models\Media;

/** Optymalizacja do nowoczesnego formatu (WebP), pełny rozmiar. Strip EXIF przez re-enkodowanie. */
final class ImageOptimizeProcessor implements MediaProcessor
{
    public function supports(Media $media): bool
    {
        return $media->type() === MediaType::Image;
    }

    public function process(Media $media): void
    {
        /** @var array{format:string,quality:int} $cfg */
        $cfg = (array) config('media.image.optimize');
        $disk = Storage::disk($media->disk);

        $image = ImageManager::gd()->read($disk->get($media->path));
        $binary = (string) $image->toWebp($cfg['quality'] ?? 82);
        $path = sprintf(
            '%s/%s-optimized.webp',
            trim(dirname($media->path), '.'),
            pathinfo($media->path, PATHINFO_FILENAME),
        );

        $disk->put($path, $binary);

        $media->conversions()->updateOrCreate(
            ['name' => 'webp'],
            [
                'disk' => $media->disk,
                'path' => $path,
                'mime' => 'image/webp',
                'size' => strlen($binary),
                'meta' => [],
            ],
        );

        Event::dispatch(new MediaConversionCompleted($media->id, 'webp'));
    }
}
