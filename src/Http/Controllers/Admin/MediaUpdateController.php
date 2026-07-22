<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Controllers\Admin;

use Illuminate\Support\Facades\Gate;
use Varsite\Media\Http\Requests\UpdateMediaRequest;
use Varsite\Media\Http\Resources\MediaResource;
use Varsite\Media\Models\Media;

final class MediaUpdateController
{
    public function __invoke(UpdateMediaRequest $request, Media $media): MediaResource
    {
        Gate::authorize('update', $media);

        $media->update($request->only(['alt', 'description', 'tags']));

        return MediaResource::make($media);
    }
}
