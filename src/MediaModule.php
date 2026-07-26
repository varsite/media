<?php

declare(strict_types=1);

namespace Varsite\Media;

use Varsite\Platform\Contracts\PlatformModule;

/**
 * Deklaracja modułu Media dla platformy (rejestr modułów, RBAC).
 * Autonomiczny (niezmiennik §0.8): własne modele/migracje/API; zależy tylko od Core.
 */
final class MediaModule implements PlatformModule
{
    public function key(): string
    {
        return 'media';
    }

    public function label(): string
    {
        return 'Biblioteka mediów';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    /** @return array<int, string> */
    public function permissions(): array
    {
        return [
            'media.view',
            'media.upload',
            'media.update',
            'media.delete',
        ];
    }
}
