<?php

namespace App\Enums;

enum UserRole: string
{
    case Client = 'client';
    case Loueur = 'loueur';
    case Agent = 'agent';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Client => 'Client',
            self::Loueur => 'Loueur',
            self::Agent => 'Agent de station',
            self::Admin => 'Administrateur',
        };
    }
}
