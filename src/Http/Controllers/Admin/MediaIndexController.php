<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Varsite\Media\Http\Resources\MediaResource;
use Varsite\Media\Models\Media;

final class MediaIndexController
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Media::class);

        $query = Media::query()->latest();

        if ($type = $request->string('type')->toString()) {
            $query->where('mime_type', 'like', $type.'/%');
        }

        if ($tag = $request->string('tag')->toString()) {
            $query->whereJsonContains('tags', $tag);
        }

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('original_name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        return MediaResource::collection($query->paginate(24));
    }
}
