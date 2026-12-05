<?php

namespace Tests\Feature;

use App\Domain\Payout\Enums\PayoutStatus;
use App\Enums\Role;
use App\Models\Payout;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayoutFlowTest extends TestCase
{
    use RefreshDatabase;

    private function payout(Station $station, PayoutStatus $status = PayoutStatus::Due): Payout
    {
        return Payout::factory()->create(['station_id' => $station->id, 'status' => $status, 'amount' => 700.00]);
    }

    public function test_payment_cannot_be_validated_before_recovery(): void
    {
        $station = Station::factory()->create();
        $agent = User::factory()->create(['role' => Role::Agent, 'station_id' => $station->id]);
        $payout = $this->payout($station, PayoutStatus::Due);

        $this->actingAs($agent)->post(route('agent.payouts.pay', $payout))->assertSessionHasErrors('payout');
        $this->assertSame(PayoutStatus::Due, $payout->fresh()->status);
    }

    public function test_full_recovery_then_payment(): void
    {
        $station = Station::factory()->create();
        $agent = User::factory()->create(['role' => Role::Agent, 'station_id' => $station->id]);
        $payout = $this->payout($station);

        $this->actingAs($agent)->post(route('agent.payouts.recover', $payout));
        $this->assertSame(PayoutStatus::Recovered, $payout->fresh()->status);

        $this->actingAs($agent)->post(route('agent.payouts.pay', $payout));
        $this->assertSame(PayoutStatus::Paid, $payout->fresh()->status);
        $this->assertNotNull($payout->fresh()->paid_at);
    }

    public function test_agent_of_another_station_gets_403(): void
    {
        $station = Station::factory()->create();
        $other = User::factory()->create(['role' => Role::Agent, 'station_id' => Station::factory()->create()->id]);
        $payout = $this->payout($station);

        $this->actingAs($other)->post(route('agent.payouts.recover', $payout))->assertForbidden();
    }
}
