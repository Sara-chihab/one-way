<?php

namespace App\Domain\Payout\Services;

/**
 * Version minimale pour que le listener fonctionne.
 * PROPRIÉTAIRE : B (règle 70/30, écrite en binôme avec A).
 */
class CommissionService
{
    public function ownerShare(float $total): float
    {
        return round($total * (float) config('oneway.owner_share', 0.70), 2);
    }

    public function platformShare(float $total): float
    {
        return round($total - $this->ownerShare($total), 2);
    }
}
