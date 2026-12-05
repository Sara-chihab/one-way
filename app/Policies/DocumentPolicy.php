<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, Document $document): bool
    {
        if ($document->owner_type === User::class && $user->id === $document->owner_id) {
            return true;
        }

        // L'agent ne voit que les documents de sa station (à compléter avec la station du document).
        return $user->role === Role::Agent;
    }
}
