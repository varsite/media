<?php

declare(strict_types=1);

namespace Varsite\Media;

use Varsite\Platform\Contracts\ModuleManifest;
use Varsite\Platform\Contracts\PlatformModule;

final class MediaModule implements PlatformModule
{
    public function manifest(): ModuleManifest
    {
        return new ModuleManifest(
            key: 'media',
            name: 'Biblioteka mediów',
            version: '1.0.0',
            description: 'Pliki i obrazy współdzielone przez moduły platformy.',
            author: 'Varsite',
            section: 'content',
            icon: 'image',
            order: 30,
            permissions: [
                'media.view',
                'media.upload',
                'media.update',
                'media.delete',
            ],
            requiresGeneration: '^0.6',
        );
    }
}
