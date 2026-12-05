<?php

namespace App\Domain\Identity\Enums;

enum DocumentType: string
{
    case Cin = 'cin';
    case Permis = 'permis';
    case CarteGrise = 'carte_grise';
    case Assurance = 'assurance';
}
