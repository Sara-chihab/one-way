<?php

namespace App\Domain\Payout\Services;

/**
 * Répartition entre le loueur et la plateforme. Montants en centimes entiers.
 */
class CommissionService
{
    public const OWNER_PERCENT = 70;

    public function ownerShare(int $cents): int
    {
        return intdiv($cents * self::OWNER_PERCENT, 100);
    }

    public function platformShare(int $cents): int
    {
        return $cents - $this->ownerShare($cents);
    }
}
