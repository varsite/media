<?php

declare(strict_types=1);

namespace Varsite\Media\Events;

use Illuminate\Foundation\Events\Dispatchable;

/** Plik zapisany. Wyzwala pipeline; extension point dla konsumentów (od Fazy 2). */
final class MediaUploaded
{
    use Dispatchable;

    public function __construct(public readonly int $mediaId) {}
}
