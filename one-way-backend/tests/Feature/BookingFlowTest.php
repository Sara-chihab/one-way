<?php

namespace Tests\Feature;

use App\Domain\Payout\Enums\PayoutStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\IdentityDocument;
use App\Models\Payout;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private Station $casa;
    private Station $marrakech;
    private User $owner;
    private User $client;
    private User $agentCasa;
    private User $agentMarrakech;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['inertia.testing.ensure_pages_exist' => false]);
        Storage::fake('local');

        $this->casa = Station::factory()->create(['city' => 'Casablanca', 'name' => 'Maarif']);
        $this->marrakech = Station::factory()->create(['city' => 'Marrakech', 'name' => 'Gueliz']);

        $this->owner = User::factory()->create(['role' => 'loueur']);
        $this->client = $this->makeClient();
        $this->agentCasa = User::factory()->create(['role' => 'agent', 'station_id' => $this->casa->id]);
        $this->agentMarrakech = User::factory()->create(['role' => 'agent', 'station_id' => $this->marrakech->id]);
    }

    private function makeClient(): User
    {
        $user = User::factory()->create(['role' => 'client']);
        $user->update(['first_name' => 'Salma', 'last_name' => 'Alaoui', 'phone' => '0600000000']);

        foreach (['cin', 'permis'] as $type) {
            IdentityDocument::create(['user_id' => $user->id, 'type' => $type, 'path' => "documents/x-{$type}.pdf", 'status' => 'pending']);
        }

        return $user;
    }

    private function nationalCar(array $overrides = []): Car
    {
        return Car::factory()->create(array_merge([
            'station_id' => $this->casa->id,
            'owner_id' => $this->owner->id,
            'home_city' => 'Casablanca',
            'rental_mode' => 'national',
            'price_per_hour' => 55,
        ], $overrides));
    }

    private function payload(Car $car, array $overrides = []): array
    {
        return array_merge([
            'car_id' => $car->id,
            'pickup_station_id' => $this->casa->id,
            'return_station_id' => $this->marrakech->id,
            'duration_value' => 2,
            'duration_unit' => 'j',
            'payment_option' => 'acompte',
        ], $overrides);
    }

    public function test_parcours_complet_reservation_cles_retour_et_paiement_loueur(): void
    {
        $car = $this->nationalCar();

        // 1. Le client réserve
        $response = $this->actingAs($this->client)->post('/client/reservations', $this->payload($car));

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('client.bookings.show', $booking));
        $this->assertEquals(1100.0, (float) $booking->total);
        $this->assertEquals(330.0, (float) $booking->amount_paid_online);
        $this->assertSame('reserve', $car->fresh()->status->value);

        // 2. Impossible de remettre les clés avant validation identité + paiement
        $this->actingAs($this->agentCasa)
            ->post(route('agent.bookings.keys', $booking))
            ->assertSessionHasErrors('booking');
        $this->assertSame('attente', $booking->fresh()->status->value);

        // 3. Un agent d’une autre station ne peut pas agir
        $this->actingAs($this->agentMarrakech)
            ->post(route('agent.bookings.identity', $booking), ['decision' => 'approve'])
            ->assertForbidden();

        // 4. L’agent de départ valide identité, paiement, puis remet les clés
        $this->actingAs($this->agentCasa)
            ->post(route('agent.bookings.identity', $booking), ['decision' => 'approve'])
            ->assertSessionHasNoErrors();
        $this->actingAs($this->agentCasa)
            ->post(route('agent.bookings.payment', $booking))
            ->assertSessionHasNoErrors();
        $this->actingAs($this->agentCasa)
            ->post(route('agent.bookings.keys', $booking), ['notes' => 'RAS'])
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('cours', $booking->status->value);
        $this->assertSame('loue', $car->fresh()->status->value);

        // 5. L’agent de départ ne peut pas clôturer le retour (ce n’est pas sa station de dépose)
        $this->actingAs($this->agentCasa)
            ->post(route('agent.bookings.return', $booking))
            ->assertForbidden();

        // 6. L’agent de la station de dépose clôture le retour
        $this->actingAs($this->agentMarrakech)
            ->post(route('agent.bookings.return', $booking))
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $car->refresh();
        $this->assertSame('finie', $booking->status->value);
        $this->assertSame($this->marrakech->id, (int) $car->station_id);
        $this->assertSame('disponible', $car->status->value);

        // 7. Le listener crée le paiement loueur (70 % de 1100 = 770)
        $payout = Payout::firstOrFail();
        $this->assertSame($booking->id, (int) $payout->booking_id);
        $this->assertSame($this->owner->id, (int) $payout->owner_id);
        $this->assertSame($this->marrakech->id, (int) $payout->station_id);
        $this->assertEquals(770.0, (float) $payout->amount);
        $this->assertSame(PayoutStatus::Due, $payout->status);
    }

    public function test_voiture_de_la_flotte_one_way_ne_cree_pas_de_paiement_loueur(): void
    {
        $car = $this->nationalCar(['owner_id' => null]);

        $this->actingAs($this->client)->post('/client/reservations', $this->payload($car, ['payment_option' => 'surplace']));
        $booking = Booking::firstOrFail();

        $this->actingAs($this->agentCasa)->post(route('agent.bookings.identity', $booking), ['decision' => 'approve']);
        $this->actingAs($this->agentCasa)->post(route('agent.bookings.payment', $booking));
        $this->actingAs($this->agentCasa)->post(route('agent.bookings.keys', $booking));
        $this->actingAs($this->agentMarrakech)->post(route('agent.bookings.return', $booking));

        $this->assertSame('finie', $booking->fresh()->status->value);
        $this->assertSame(0, Payout::count());
    }

    public function test_mode_ville_refuse_une_depose_dans_une_autre_ville(): void
    {
        $car = $this->nationalCar(['rental_mode' => 'ville']);

        $this->actingAs($this->client)
            ->post('/client/reservations', $this->payload($car))
            ->assertSessionHasErrors('return_station_id');

        $this->assertSame(0, Booking::count());
        $this->assertSame('disponible', $car->fresh()->status->value);
    }

    public function test_mode_ville_accepte_une_depose_dans_la_meme_ville(): void
    {
        $car = $this->nationalCar(['rental_mode' => 'ville']);
        $autreStationCasa = Station::factory()->create(['city' => 'Casablanca', 'name' => 'Casa-Voyageurs']);

        $this->actingAs($this->client)
            ->post('/client/reservations', $this->payload($car, ['return_station_id' => $autreStationCasa->id]))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Booking::count());
    }

    public function test_une_voiture_ne_peut_pas_etre_reservee_deux_fois(): void
    {
        $car = $this->nationalCar();
        $second = $this->makeClient();

        $this->actingAs($this->client)->post('/client/reservations', $this->payload($car));
        $this->actingAs($second)
            ->post('/client/reservations', $this->payload($car))
            ->assertSessionHasErrors('car_id');

        $this->assertSame(1, Booking::count());
    }

    public function test_reservation_refusee_si_identite_incomplete(): void
    {
        $car = $this->nationalCar();
        $sansDocuments = User::factory()->create(['role' => 'client']);

        $this->actingAs($sansDocuments)
            ->post('/client/reservations', $this->payload($car))
            ->assertSessionHasErrors('identity');

        $this->assertSame(0, Booking::count());
    }

    public function test_refus_identite_annule_la_reservation_et_libere_la_voiture(): void
    {
        $car = $this->nationalCar();
        $this->actingAs($this->client)->post('/client/reservations', $this->payload($car));
        $booking = Booking::firstOrFail();

        $this->actingAs($this->agentCasa)
            ->post(route('agent.bookings.identity', $booking), ['decision' => 'reject'])
            ->assertSessionHasErrors('reason');

        $this->actingAs($this->agentCasa)
            ->post(route('agent.bookings.identity', $booking), ['decision' => 'reject', 'reason' => 'Permis expiré'])
            ->assertSessionHasNoErrors();

        $this->assertSame('annulee', $booking->fresh()->status->value);
        $this->assertSame('disponible', $car->fresh()->status->value);
    }

    public function test_enregistrement_identite_avec_scans(): void
    {
        $nouveau = User::factory()->create(['role' => 'client']);

        $this->actingAs($nouveau)->post('/client/identite', [
            'first_name' => 'Omar',
            'last_name' => 'Kabbaj',
            'phone' => '06 61 23 45 67',
            'cin' => UploadedFile::fake()->create('cin.pdf', 100, 'application/pdf'),
            'permis' => UploadedFile::fake()->create('permis.pdf', 100, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $nouveau->refresh();
        $this->assertSame('0661234567', $nouveau->phone);
        $this->assertSame(2, $nouveau->identityDocuments()->count());
        $this->assertTrue($nouveau->hasCompleteIdentity());
    }

    public function test_telephone_invalide_refuse(): void
    {
        $nouveau = User::factory()->create(['role' => 'client']);

        $this->actingAs($nouveau)->post('/client/identite', [
            'first_name' => 'Omar',
            'last_name' => 'Kabbaj',
            'phone' => '12345',
            'cin' => UploadedFile::fake()->create('cin.pdf', 100, 'application/pdf'),
            'permis' => UploadedFile::fake()->create('permis.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('phone');
    }

    public function test_devis_calcule_cote_serveur(): void
    {
        $car = $this->nationalCar();

        $response = $this->actingAs($this->client)->postJson('/client/reservations/devis', [
            'car_id' => $car->id,
            'duration_value' => 2,
            'duration_unit' => 'j',
            'payment_option' => 'acompte',
        ])->assertOk();

        $this->assertEquals(1100.0, $response->json('total'));
        $this->assertEquals(330.0, $response->json('pay_now'));
    }

    public function test_un_client_ne_voit_pas_la_reservation_d_un_autre(): void
    {
        $car = $this->nationalCar();
        $this->actingAs($this->client)->post('/client/reservations', $this->payload($car));
        $booking = Booking::firstOrFail();

        $autre = $this->makeClient();

        $this->actingAs($autre)->get(route('client.bookings.show', $booking))->assertForbidden();
        $this->actingAs($this->client)->get(route('client.bookings.show', $booking))->assertOk();
    }
}
