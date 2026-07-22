<?php

declare(strict_types=1);

return [
    // Dysk Flysystem (host-agnostyczny, przez env): local | s3 | r2 ...
    'disk' => env('MEDIA_DISK', env('FILESYSTEM_DISK', 'local')),

    // Katalog bazowy w obrębie dysku.
    'directory' => 'media',

    // Limity i allowlista realnego MIME (walidacja przez finfo, nie rozszerzenie).
    'max_upload_kb' => (int) env('MEDIA_MAX_UPLOAD_KB', 51200), // 50 MB
    'allowed_mimes' => [
        'image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif',
        'audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/mp4', 'audio/aac',
        'application/pdf',
    ],

    // Konwersje obrazów (Faza 1).
    'image' => [
        'thumbnails' => [
            'thumb' => ['width' => 320, 'height' => 320, 'fit' => 'contain'],
        ],
        // Optymalizacja do nowoczesnego formatu.
        'optimize' => ['format' => 'webp', 'quality' => 82],
        'strip_exif' => true,
    ],
];
