<?php

declare(strict_types=1);

use Varsite\Platform\Routing\ScopedRoutes;
use Varsite\Media\Http\Controllers\Admin\MediaDestroyController;
use Varsite\Media\Http\Controllers\Admin\MediaIndexController;
use Varsite\Media\Http\Controllers\Admin\MediaShowController;
use Varsite\Media\Http\Controllers\Admin\MediaStoreController;
use Varsite\Media\Http\Controllers\Admin\MediaUpdateController;
use Varsite\Media\Http\Controllers\Admin\StorageStatsController;

/**
 * Admin API modułu Media. Autoryzacja: auth:sanctum + polityki (RBAC).
 * Publicznych list Media nie wystawiamy (dostęp do plików przez URL/CDN).
 */
return static function (ScopedRoutes $r): void {
    $r->middleware(['auth:sanctum'])
        ->prefix('api/v1/admin/media')
        ->group(function (ScopedRoutes $r): void {
            $r->get('stats/storage', StorageStatsController::class);
            $r->get('/', MediaIndexController::class);
            $r->post('/', MediaStoreController::class);
            $r->get('{media}', MediaShowController::class);
            $r->patch('{media}', MediaUpdateController::class);
            $r->delete('{media}', MediaDestroyController::class);
        });
};
