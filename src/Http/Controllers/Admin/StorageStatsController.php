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

        return response()->json(['data' => [
            'value' => $this->human($bytes),
            'delta' => $files,
            'hint' => sprintf('%d %s w bibliotece', $files, $this->plural($files)),
        ]]);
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
