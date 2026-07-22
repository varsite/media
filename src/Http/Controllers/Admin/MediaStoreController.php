<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use Varsite\Media\Actions\StoreMediaAction;
use Varsite\Media\Http\Requests\StoreMediaRequest;
use Varsite\Media\Http\Resources\MediaResource;
use Varsite\Media\Models\Media;

final class MediaStoreController
{
    public function __invoke(StoreMediaRequest $request, StoreMediaAction $action): JsonResponse
    {
        Gate::authorize('create', Media::class);

        $media = $action->execute($request->file('file'), [
            'alt' => $request->input('alt'),
            'description' => $request->input('description'),
            'tags' => $request->input('tags', []),
            'uploaded_by' => $request->user()?->getAuthIdentifier(),
        ]);

        return MediaResource::make($media)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
