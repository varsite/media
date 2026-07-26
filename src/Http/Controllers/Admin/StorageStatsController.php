<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Varsite\Media\Models\Media;

/** Dane widgetu "wykorzystanie przestrzeni" modułu Media. */
final class StorageStatsController
{
    public function __invoke(): JsonResponse
    {
        $bytes = (int) Media::query()->sum('size');
        $files = Media::query()->count();

        // Limit z konfiguracji modułu; bez niego pasek postępu nie ma odniesienia
        // i widget pokazuje samą wartość.
        $limit = (int) config('media.storage_limit_bytes', 0);

        return response()->json(['data' => array_filter([
            'value' => $this->human($bytes),
            'delta' => $files,
            'hint' => sprintf('%d %s w bibliotece', $files, $this->plural($files)),
            'percent' => $limit > 0 ? min(100, (int) round($bytes / $limit * 100)) : null,
            'limit' => $limit > 0 ? $this->human($limit) : null,
        ], static fn (mixed $v): bool => $v !== null)]);
    }

    private function human(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1024 ** 2) {
            return round($bytes / 1024).' KB';
        }

        return round($bytes / 1024 ** 2, 1).' MB';
    }

    private function plural(int $count): string
    {
        return $count === 1 ? 'plik' : 'plików';
    }
}
