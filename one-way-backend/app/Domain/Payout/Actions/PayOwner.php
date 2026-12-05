<?php

namespace App\Domain\Payout\Actions;

use App\Domain\Payout\Enums\PayoutStatus;
use App\Models\Payout;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PayOwner
{
    public function __invoke(Payout $payout, User $agent): Payout
    {
        return DB::transaction(function () use ($payout, $agent) {
            $payout = Payout::whereKey($payout->id)->lockForUpdate()->firstOrFail();

            if ($payout->status !== PayoutStatus::Recovered) {
                throw new RuntimeException('Le loueur doit d’abord récupérer sa voiture.');
            }

            $payout->update([
                'status'  => PayoutStatus::Paid,
                'paid_at' => now(),
                'paid_by' => $agent->id,
            ]);

            return $payout;
        });
    }
}
