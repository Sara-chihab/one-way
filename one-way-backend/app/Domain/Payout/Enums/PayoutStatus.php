<?php

namespace App\Domain\Payout\Enums;

enum PayoutStatus: string
{
    case Due = 'due';
    case Recuperee = 'recuperee';
    case Payee = 'payee';
}
