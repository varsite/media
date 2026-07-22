<?php

declare(strict_types=1);

namespace Varsite\Media\Policies;

use Illuminate\Contracts\Auth\Access\Authorizable;

/**
 * RBAC modułu Media. Typ-hint `Authorizable` (kontrakt), NIE konkretny User z Core —
 * moduł nie zależy od implementacji innych modułów (niezmiennik §0.8).
 * Uprawnienia deklaruje MediaModule::permissions(); rozdziela je warstwa RBAC Core.
 */
final class MediaPolicy
{
    public function viewAny(Authorizable $user): bool
    {
        return $user->can('media.view');
    }

    public function view(Authorizable $user): bool
    {
        return $user->can('media.view');
    }

    public function create(Authorizable $user): bool
    {
        return $user->can('media.upload');
    }

    public function update(Authorizable $user): bool
    {
        return $user->can('media.update');
    }

    public function delete(Authorizable $user): bool
    {
        return $user->can('media.delete');
    }
}
