<?php

declare(strict_types=1);

namespace Varsite\Media\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Varsite\Media\Events\MediaUploaded;
use Varsite\Media\Models\Media;
use Varsite\Media\Services\MediaStorage;

/** Upload → zapis pliku → rekord Media → zdarzenie (pipeline w tle). */
final class StoreMediaAction
{
    /** @param array{alt?:string|null,description?:string|null,tags?:array<int,string>,uploaded_by?:int|null} $attributes */
    public function execute(UploadedFile $file, array $attributes = []): Media
    {
        $storage = new MediaStorage(
            (string) config('media.disk'),
            (string) config('media.directory'),
        );

        $stored = $storage->store($file);

        $media = Media::create([
            ...$stored,
            'slug' => $this->uniqueSlug($stored['original_name']),
            'alt' => $attributes['alt'] ?? null,
            'description' => $attributes['description'] ?? null,
            'tags' => $attributes['tags'] ?? [],
            'uploaded_by' => $attributes['uploaded_by'] ?? null,
            'meta' => [],
        ]);

        MediaUploaded::dispatch($media->id);

        return $media;
    }

    private function uniqueSlug(string $originalName): string
    {
        $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'media';
        $slug = $base;
        $i = 1;

        while (Media::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }
}
