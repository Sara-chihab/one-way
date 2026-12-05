<?php

namespace App\Http\Controllers\Agent;

use App\Domain\Payout\Actions\ConfirmRecovery;
use App\Domain\Payout\Actions\PayOwner;
use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class PayoutOpsController extends Controller
{
    public function index(Request $request): Response
    {
        $payouts = Payout::with(['owner:id,name', 'car:id,brand,model,plate'])
            ->where('station_id', $request->user()->station_id)
            ->latest('id')
            ->get()
            ->map(fn (Payout $p) => [
                'id'        => $p->id,
                'ownerName' => $p->owner->name,
                'carLabel'  => $p->car->brand . ' ' . $p->car->model . ' · ' . $p->car->plate,
                'amount'    => $p->amount,
                'status'    => $p->status->value,
            ]);

        return Inertia::render('Agent/Payouts', ['payouts' => $payouts]);
    }

    public function confirmRecovery(Payout $payout, ConfirmRecovery $action): RedirectResponse
    {
        $this->authorizeStation($payout);

        try {
            $action($payout, $this->agent());
        } catch (RuntimeException $e) {
            return back()->withErrors(['payout' => $e->getMessage()]);
        }

        return back()->with('success', 'Récupération confirmée.');
    }

    public function pay(Payout $payout, PayOwner $action): RedirectResponse
    {
        $this->authorizeStation($payout);

        try {
            $action($payout, $this->agent());
        } catch (RuntimeException $e) {
            return back()->withErrors(['payout' => $e->getMessage()]);
        }

        return back()->with('success', 'Paiement du loueur validé.');
    }

    private function agent(): User
    {
        return request()->user();
    }

    private function authorizeStation(Payout $payout): void
    {
        abort_unless($payout->station_id === request()->user()->station_id, 403);
    }
}
