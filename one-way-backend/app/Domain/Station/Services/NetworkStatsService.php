<?php

namespace App\Domain\Station\Services;

use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Fleet\Enums\CarStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Station;

class NetworkStatsService
{
    public function __construct(private StationStatsService $stations)
    {
    }

    /** KPIs nationaux (page Admin/Overview). */
    public function overview(): array
    {
        $rows = $this->stations->rows();

        $monthRevenue = (float) Booking::query()
            ->whereNotNull('payment_validated_at')
            ->where('payment_validated_at', '>=', now()->startOfMonth())
            ->sum('total');

        return [
            'kpis' => [
                'monthRevenue' => $monthRevenue,
                'activeRentals' => Booking::where('status', BookingStatus::EnCours->value)->count(),
                'fleetTotal' => Car::count(),
                'fleetOwners' => Car::whereNotNull('owner_id')->count(),
                'activeStations' => Station::active()->count(),
                'saturatedStations' => collect($rows)->where('state', 'saturee')->count(),
                'pendingValidation' => Car::where('status', CarStatus::Validation->value)->count()
                    + Booking::where('status', BookingStatus::Attente->value)->count(),
            ],
            'monthlyRevenue' => $this->monthlyRevenue(10),
            'flows' => $this->topFlows(6),
        ];
    }

    /** CA des $months derniers mois (clé 'Y-m'), mois vides à 0. */
    public function monthlyRevenue(int $months = 10): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);

        $byMonth = Booking::query()
            ->whereNotNull('payment_validated_at')
            ->where('payment_validated_at', '>=', $start)
            ->get(['total', 'payment_validated_at'])
            ->groupBy(fn (Booking $b) => $b->payment_validated_at->format('Y-m'))
            ->map(fn ($g) => (float) $g->sum('total'));

        $series = [];
        for ($i = 0; $i < $months; $i++) {
            $m = $start->copy()->addMonths($i);
            $series[] = ['month' => $m->format('Y-m'), 'revenue' => (float) ($byMonth[$m->format('Y-m')] ?? 0)];
        }

        return $series;
    }

    /** Principaux flux « ville de départ → ville d’arrivée ». */
    public function topFlows(int $limit = 6): array
    {
        return Booking::query()
            ->with(['pickupStation:id,city', 'returnStation:id,city'])
            ->where('status', '!=', BookingStatus::Annulee->value)
            ->get()
            ->groupBy(fn (Booking $b) => $b->pickupStation->city . ' → ' . $b->returnStation->city)
            ->map(fn ($g) => $g->count())
            ->sortDesc()
            ->take($limit)
            ->map(fn ($count, $route) => ['route' => $route, 'count' => $count])
            ->values()
            ->all();
    }
}
