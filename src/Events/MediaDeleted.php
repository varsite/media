<?php

declare(strict_types=1);

namespace Varsite\Media\Events;

use Illuminate\Foundation\Events\Dispatchable;

/** Media usunięte. Extension point: konsumenci reagują (np. czyszczą referencje). */
final class MediaDeleted
{
    use Dispatchable;

    public function __construct(public readonly int $mediaId) {}
}
