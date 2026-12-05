<?php

namespace Tests\Feature;

use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Écrit en binôme (J1 et J4) : un rôle n’entre jamais dans l’espace d’un autre. */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['inertia.testing.ensure_pages_exist' => false]);
    }

    private function user(string $role, ?int $stationId = null): User
    {
        return User::factory()->create(['role' => $role, 'station_id' => $stationId]);
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/client/reservation')->assertRedirect('/login');
        $this->get('/agent/reservations')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_client_ne_peut_acceder_qu_a_son_espace(): void
    {
        $client = $this->user('client');

        $this->actingAs($client)->get('/client/reservation')->assertOk();
        $this->actingAs($client)->get('/agent/reservations')->assertForbidden();
        $this->actingAs($client)->get('/admin')->assertForbidden();
        $this->actingAs($client)->get('/admin/stations')->assertForbidden();
    }

    public function test_loueur_n_accede_ni_au_client_ni_a_l_agent_ni_a_l_admin(): void
    {
        $loueur = $this->user('loueur');

        $this->actingAs($loueur)->get('/client/reservation')->assertForbidden();
        $this->actingAs($loueur)->get('/agent/reservations')->assertForbidden();
        $this->actingAs($loueur)->get('/admin')->assertForbidden();
    }

    public function test_agent_accede_a_ses_reservations_mais_pas_a_l_admin_ni_au_client(): void
    {
        $station = Station::factory()->create();
        $agent = $this->user('agent', $station->id);

        $this->actingAs($agent)->get('/agent/reservations')->assertOk();
        $this->actingAs($agent)->get('/admin')->assertForbidden();
        $this->actingAs($agent)->get('/client/reservation')->assertForbidden();
    }

    public function test_agent_sans_station_est_refuse(): void
    {
        $agent = $this->user('agent');

        $this->actingAs($agent)->get('/agent/reservations')->assertForbidden();
    }

    public function test_admin_accede_a_l_administration(): void
    {
        Station::factory()->create();
        $admin = $this->user('admin');

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/stations')->assertOk();
        $this->actingAs($admin)->get('/client/reservation')->assertForbidden();
    }

    public function test_dashboard_redirige_selon_le_role(): void
    {
        $this->actingAs($this->user('client'))->get('/dashboard')->assertRedirect(route('client.wizard'));
        $this->actingAs($this->user('admin'))->get('/dashboard')->assertRedirect(route('admin.overview'));
    }

    public function test_admin_cree_et_supprime_une_station_vide(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->post('/admin/stations', [
            'name' => 'Aéroport Tanger',
            'city' => 'Tanger',
            'capacity' => 6,
            'is_airport' => true,
        ])->assertSessionHasNoErrors();

        $station = Station::where('name', 'Aéroport Tanger')->firstOrFail();

        $this->actingAs($admin)->delete("/admin/stations/{$station->id}")->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('stations', ['id' => $station->id]);
    }
}
