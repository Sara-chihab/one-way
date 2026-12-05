<?php

namespace App\Http\Controllers\Agent;

use App\Domain\Booking\Actions\CloseReturn;
use App\Domain\Booking\Actions\ConfirmPayment;
use App\Domain\Booking\Actions\ReleaseKeys;
use App\Domain\Booking\Actions\ValidateIdentity;
use App\Domain\Booking\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agent\CloseReturnRequest;
use App\Http\Requests\Agent\ReleaseKeysRequest;
use App\Http\Requests\Agent\ValidateIdentityRequest;
use App\Models\Booking;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Page Agent/Bookings + actions identité / paiement client / clés / retour. */
class BookingOpsController extends Controller
{
    public function index(Request $request): Response
    {
        $stationId = $this->stationId($request);
        $station = Station::findOrFail($stationId);
        $tab = $request->query('tab', 'all');
        $q = mb_strtolower(trim((string) $request->query('q', '')));

        $all = Booking::query()
            ->with(['user', 'car', 'pickupStation', 'returnStation'])
            ->whereIn('status', [BookingStatus::Attente->value, BookingStatus::EnCours->value])
            ->where(function ($w) use ($stationId) {
                $w->where(fn ($x) => $x->where('pickup_station_id', $stationId)->where('status', BookingStatus::Attente->value))
                  ->orWhere(fn ($x) => $x->where('status', BookingStatus::EnCours->value)
                      ->where(fn ($y) => $y->where('pickup_station_id', $stationId)->orWhere('return_station_id', $stationId)));
            })
            ->latest()
            ->get();

        $waiting = fn (Booking $b) => $b->status === BookingStatus::Attente;

        $counts = [
            'all' => $all->count(),
            'identity' => $all->filter(fn ($b) => $waiting($b) && ! $b->identity_validated_at)->count(),
            'payment' => $all->filter(fn ($b) => $waiting($b) && ! $b->payment_validated_at)->count(),
            'ongoing' => $all->filter(fn ($b) => $b->status === BookingStatus::EnCours)->count(),
        ];

        $rows = $all
            ->filter(fn ($b) => match ($tab) {
                'identity' => $waiting($b) && ! $b->identity_validated_at,
                'payment' => $waiting($b) && ! $b->payment_validated_at,
                'ongoing' => $b->status === BookingStatus::EnCours,
                default => true,
            })
            ->filter(fn ($b) => $q === '' || str_contains(mb_strtolower($b->user->fullName() . ' ' . $b->car->brand_model . ' ' . $b->reference), $q))
            ->map(fn (Booking $b) => [
                'id' => $b->id,
                'reference' => $b->reference,
                'client' => $b->user->fullName(),
                'car' => $b->car->brand_model,
                'type' => $waiting($b) ? 'depart' : 'retour',
                'from' => $b->pickupStation->name,
                'to' => $b->returnStation->name,
                'identityValidated' => (bool) $b->identity_validated_at,
                'paymentValidated' => (bool) $b->payment_validated_at,
                'prepaid' => (float) $b->amount_paid_online > 0,
                'progress' => $b->progress,
                'total' => (float) $b->total,
                'nextAction' => $b->nextActionFor($stationId),
            ])
            ->values();

        return Inertia::render('Agent/Bookings', [
            'station' => ['id' => $station->id, 'name' => $station->name, 'city' => $station->city],
            'bookings' => $rows,
            'counts' => $counts,
            'filters' => ['tab' => $tab, 'q' => $q],
        ]);
    }

    public function validateIdentity(ValidateIdentityRequest $request, Booking $booking, ValidateIdentity $action): RedirectResponse
    {
        $approve = $request->validated('decision') === 'approve';
        $action->handle($request->user(), $booking, $approve, $request->validated('reason'));

        return back()->with('success', $approve ? 'Identité validée.' : 'Identité refusée : réservation annulée.');
    }

    public function confirmPayment(Request $request, Booking $booking, ConfirmPayment $action): RedirectResponse
    {
        $action->handle($request->user(), $booking);

        return back()->with('success', 'Paiement encaissé.');
    }

    public function releaseKeys(ReleaseKeysRequest $request, Booking $booking, ReleaseKeys $action): RedirectResponse
    {
        $action->handle($request->user(), $booking, $request->validated('notes'));

        return back()->with('success', 'Clés remises : location en cours.');
    }

    public function closeReturn(CloseReturnRequest $request, Booking $booking, CloseReturn $action): RedirectResponse
    {
        $action->handle($request->user(), $booking, $request->validated('notes'));

        return back()->with('success', 'Retour clôturé : voiture disponible dans cette station.');
    }

    /** L’agent travaille sur sa station ; l’admin peut choisir via ?station=ID. */
    private function stationId(Request $request): int
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return (int) ($request->query('station') ?: Station::query()->orderBy('id')->value('id'));
        }

        abort_unless($user->station_id, 403, 'Aucune station ne vous est affectée.');

        return (int) $user->station_id;
    }
}
