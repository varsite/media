<?php

declare(strict_types=1);

namespace Varsite\Media\Events;

use Illuminate\Foundation\Events\Dispatchable;

/** Wariant/derywat wygenerowany (np. 'thumb', 'webp'). */
final class MediaConversionCompleted
{
    use Dispatchable;

    public function __construct(
        public readonly int $mediaId,
        public readonly string $conversion,
    ) {}
}
