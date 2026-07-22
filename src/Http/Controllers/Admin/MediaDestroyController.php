<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Controllers\Admin;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Varsite\Media\Actions\DeleteMediaAction;
use Varsite\Media\Models\Media;

final class MediaDestroyController
{
    public function __invoke(Media $media, DeleteMediaAction $action): Response
    {
        Gate::authorize('delete', $media);

        $action->execute($media);

        return response()->noContent();
    }
}
