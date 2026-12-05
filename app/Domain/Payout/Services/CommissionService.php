<?php

namespace App\Domain\Payout\Services;

/**
 * Répartition entre le loueur et la plateforme.
 *
 * La base (table payouts, colonne amount) stocke des dirhams en decimal(10,2).
 * Les calculs se font en centimes entiers pour éviter les erreurs d'arrondi,
 * puis le résultat est renvoyé sous forme de chaîne à 2 décimales.
 */
class CommissionService
{
    public const OWNER_PERCENT = 70;

    public function ownerShare(string|float|int $dirhams): string
    {
        $cents = $this->toCents($dirhams);

        return $this->fromCents(intdiv($cents * self::OWNER_PERCENT, 100));
    }

    public function platformShare(string|float|int $dirhams): string
    {
        $cents = $this->toCents($dirhams);
        $owner = intdiv($cents * self::OWNER_PERCENT, 100);

        return $this->fromCents($cents - $owner);
    }

    private function toCents(string|float|int $dirhams): int
    {
        return (int) round((float) $dirhams * 100);
    }

    private function fromCents(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
