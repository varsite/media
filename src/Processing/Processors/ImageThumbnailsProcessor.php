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

/** Odczyt wymiarów + generacja miniatur (WebP). Re-enkodowanie usuwa EXIF. */
final class ImageThumbnailsProcessor implements MediaProcessor
{
    public function supports(Media $media): bool
    {
        return $media->type() === MediaType::Image;
    }

    public function process(Media $media): void
    {
        $disk = Storage::disk($media->disk);
        $source = $disk->get($media->path);

        $probe = ImageManager::gd()->read($source);
        if ($media->width === null || $media->height === null) {
            $media->update(['width' => $probe->width(), 'height' => $probe->height()]);
        }

        /** @var array<string, array{width:int,height:int,fit?:string}> $thumbnails */
        $thumbnails = (array) config('media.image.thumbnails', []);

        foreach ($thumbnails as $name => $spec) {
            // Świeży odczyt per wariant — Intervention v3 mutuje instancję.
            $thumb = ImageManager::gd()->read($source)->scaleDown($spec['width'], $spec['height']);
            $binary = (string) $thumb->toWebp(82);
            $path = $this->variantPath($media, $name);

            $disk->put($path, $binary);

            $media->conversions()->updateOrCreate(
                ['name' => $name],
                [
                    'disk' => $media->disk,
                    'path' => $path,
                    'mime' => 'image/webp',
                    'size' => strlen($binary),
                    'meta' => ['width' => $thumb->width(), 'height' => $thumb->height()],
                ],
            );

            Event::dispatch(new MediaConversionCompleted($media->id, $name));
        }
    }

    private function variantPath(Media $media, string $name): string
    {
        return sprintf(
            '%s/%s-%s.webp',
            trim(dirname($media->path), '.'),
            pathinfo($media->path, PATHINFO_FILENAME),
            $name,
        );
    }
}
