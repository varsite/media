<?php

declare(strict_types=1);

namespace Varsite\Media\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Zapis pliku na dysk (Flysystem) z deterministyczną, losową ścieżką + checksum. */
final class MediaStorage
{
    public function __construct(
        private readonly string $disk,
        private readonly string $directory,
    ) {}

    /** @return array<string, mixed> atrybuty do utworzenia rekordu Media */
    public function store(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?? 'bin'));
        $path = sprintf('%s/%s/%s.%s', $this->directory, now()->format('Y/m'), (string) Str::ulid(), $extension);

        $stream = fopen($file->getRealPath(), 'rb');
        Storage::disk($this->disk)->put($path, $stream);
        if (is_resource($stream)) {
            fclose($stream);
        }

        return [
            'disk' => $this->disk,
            'path' => $path,
            'filename' => basename($path),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'extension' => $extension,
            'size' => $file->getSize() ?? 0,
            'checksum' => hash_file('sha256', $file->getRealPath()) ?: '',
        ];
    }
}
