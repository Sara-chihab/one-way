<?php

namespace App\Domain\Identity\Enums;

enum DocumentStatus: string
{
    case Pending = 'pending';
    case Validated = 'validated';
    case Rejected = 'rejected';
}
