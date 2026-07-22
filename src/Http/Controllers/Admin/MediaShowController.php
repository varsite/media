<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Controllers\Admin;

use Illuminate\Support\Facades\Gate;
use Varsite\Media\Http\Resources\MediaResource;
use Varsite\Media\Models\Media;

final class MediaShowController
{
    public function __invoke(Media $media): MediaResource
    {
        Gate::authorize('view', $media);

        return MediaResource::make($media->load('conversions'));
    }
}
