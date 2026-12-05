<?php

namespace App\Domain\Identity\Policies;

use App\Models\IdentityDocument;
use App\Models\User;

/** Version minimale. PROPRIÉTAIRE : B. */
class DocumentPolicy
{
    public function view(User $user, IdentityDocument $document): bool
    {
        return $user->hasRole('admin', 'agent') || (int) $document->user_id === (int) $user->id;
    }
}
