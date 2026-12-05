<?php

namespace App\Domain\Payout\Actions;

use App\Domain\Payout\Enums\PayoutStatus;
use App\Models\Payout;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ConfirmRecovery
{
    public function __invoke(Payout $payout): Payout
    {
        return DB::transaction(function () use ($payout) {
            $payout = Payout::whereKey($payout->id)->lockForUpdate()->firstOrFail();

            if ($payout->status !== PayoutStatus::Due) {
                throw new RuntimeException('Ce paiement n’est pas en attente de récupération.');
            }

            $payout->update([
                'status'       => PayoutStatus::Recovered,
                'recovered_at' => now(),
            ]);

            return $payout;
        });
    }
}
