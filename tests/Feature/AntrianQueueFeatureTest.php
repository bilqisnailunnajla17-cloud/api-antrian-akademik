<?php

namespace Tests\Feature;

use App\Models\Counter;
use App\Models\Service;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AntrianQueueFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake(['*' => Http::response([])]);

        Counter::create([
            'counter_number' => '1',
            'name' => 'Loket 1 - Pelayanan Akademik',
            'status' => 'open',
        ]);

        Service::create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS & Akademik',
            'description' => 'Pelayanan KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        Student::create([
            'nim' => '202401001',
            'nama' => 'Budi Santoso',
            'prodi' => 'Teknik Informatika',
            'status' => 'Aktif',
        ]);
    }

    public function test_homepage_loads_portal_view(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Portal Layanan Antrean Akademik');
        $response->assertSee('Kios Mahasiswa');
        $response->assertSee('Panel Petugas Loket');
        $response->assertSee('Admin Akademik');
        $response->assertSee('Layar Monitor TV');
    }

    public function test_public_display_page_is_accessible_without_login(): void
    {
        $response = $this->get('/display');

        $response->assertStatus(200);
        $response->assertSee('Layar Informasi Antrean Ruang Tunggu');
    }

    public function test_api_docs_and_spec_artifacts_are_accessible(): void
    {
        $this->get('/api-docs')
            ->assertStatus(200)
            ->assertSee('Dokumentasi REST API')
            ->assertSee('OpenAPI 3.1.0');

        $this->getJson('/docs/openapi.json')
            ->assertStatus(200)
            ->assertJsonPath('openapi', '3.1.0')
            ->assertJsonStructure(['info', 'paths' => ['/v1/services', '/v1/tickets', '/v1/tickets/call-next', '/v1/mahasiswa/{nim}', '/v1/counters']]);

        $this->get('/docs/postman-collection.json')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/json')
            ->assertSee('Sistem Antrean Akademik API v1');
    }

    public function test_guests_are_redirected_to_login_for_protected_dashboards(): void
    {
        $this->get('/mahasiswa')->assertRedirect('/login');
        $this->get('/petugas')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_mahasiswa_can_login_with_nim_and_only_access_mahasiswa_dashboard(): void
    {
        $mahasiswa = User::factory()->mahasiswa('202401001')->create([
            'name' => 'Budi Santoso',
            'email' => '202401001@student.harkatnegeri.ac.id',
        ]);

        $response = $this->post('/login', [
            'identifier' => '202401001',
            'password' => 'password',
            'login_as' => 'mahasiswa',
        ]);

        $response->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($mahasiswa);

        $this->get('/mahasiswa')->assertStatus(200)->assertSee('Budi Santoso');
        $this->get('/petugas')->assertForbidden();
        $this->get('/admin')->assertForbidden();
    }

    public function test_petugas_can_login_and_only_access_petugas_dashboard(): void
    {
        $petugas = User::factory()->petugas()->create([
            'name' => 'Petugas Loket 1',
            'email' => 'petugas@harkatnegeri.ac.id',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'petugas@harkatnegeri.ac.id',
            'password' => 'password',
            'login_as' => 'petugas',
        ]);

        $response->assertRedirect(route('petugas.dashboard'));
        $this->assertAuthenticatedAs($petugas);

        $this->get('/petugas')->assertStatus(200)->assertSee('Panel Pemanggil Petugas Loket');
        $this->get('/mahasiswa')->assertForbidden();
        $this->get('/admin')->assertForbidden();
    }

    public function test_admin_can_login_and_access_admin_and_petugas_dashboards(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Akademik',
            'email' => 'admin@harkatnegeri.ac.id',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'admin@harkatnegeri.ac.id',
            'password' => 'password',
            'login_as' => 'admin',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertStatus(200)->assertSee('Kelola Data Layanan Akademik');
        $this->get('/petugas')->assertStatus(200);
        $this->get('/mahasiswa')->assertForbidden();
    }

    public function test_login_fails_when_role_tab_mismatches_or_password_invalid(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@harkatnegeri.ac.id',
        ]);

        $this->post('/login', [
            'identifier' => 'admin@harkatnegeri.ac.id',
            'password' => 'wrong-password',
            'login_as' => 'admin',
        ])->assertSessionHasErrors('identifier');

        $this->post('/login', [
            'identifier' => 'admin@harkatnegeri.ac.id',
            'password' => 'password',
            'login_as' => 'mahasiswa',
        ])->assertSessionHasErrors('identifier');

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect(route('portal'));

        $this->assertGuest();
    }

    public function test_check_mahasiswa_by_nim(): void
    {
        $mahasiswa = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($mahasiswa, ['tickets:read']);

        $response = $this->getJson('/api/v1/mahasiswa/202401001');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'nim' => '202401001',
                    'nama' => 'Budi Santoso',
                ],
            ]);
    }

    public function test_check_mahasiswa_not_found(): void
    {
        $petugas = User::factory()->petugas()->create();
        Sanctum::actingAs($petugas, ['tickets:read']);

        $response = $this->getJson('/api/v1/mahasiswa/999999999');

        $response->assertStatus(404)
            ->assertJsonPath('code', 'NOT_FOUND');
    }

    public function test_get_and_create_and_delete_service(): void
    {
        $response = $this->getJson('/api/v1/services');
        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'links', 'meta']);

        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin, ['*']);

        $createResponse = $this->postJson('/api/v1/services', [
            'code' => 'TEST',
            'name' => 'Layanan Testing',
            'description' => 'Untuk unit testing',
            'estimated_duration' => 10,
            'is_active' => true,
        ]);
        $createResponse->assertStatus(201)
            ->assertHeader('Location')
            ->assertJsonPath('data.code', 'TEST');

        $serviceId = $createResponse->json('data.id');

        $deleteResponse = $this->deleteJson('/api/v1/services/'.$serviceId);
        $deleteResponse->assertStatus(204);

        $this->assertDatabaseMissing('services', ['id' => $serviceId]);
    }

    public function test_take_ticket_and_call_next(): void
    {
        $service = Service::first();
        $counter = Counter::first();

        $mahasiswa = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($mahasiswa, ['tickets:read', 'tickets:create']);

        $takeResponse = $this->postJson('/api/v1/tickets', [
            'service_id' => $service->id,
        ]);

        $takeResponse->assertStatus(201)
            ->assertHeader('Location')
            ->assertJsonPath('data.ticket_number', 'KRS-001')
            ->assertJsonPath('data.status', 'waiting')
            ->assertJsonPath('data.student_nim', '202401001');

        $indexResponse = $this->getJson('/api/v1/tickets');
        $indexResponse->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $petugas = User::factory()->petugas()->create(['name' => 'Petugas Budi']);
        Sanctum::actingAs($petugas, ['tickets:read', 'tickets:call']);

        $callResponse = $this->postJson('/api/v1/tickets/call-next', [
            'counter_id' => $counter->id,
        ]);

        $callResponse->assertStatus(200)
            ->assertJsonPath('data.ticket_number', 'KRS-001')
            ->assertJsonPath('data.status', 'called')
            ->assertJsonPath('data.counter_id', $counter->id);

        $emptyCallResponse = $this->postJson('/api/v1/tickets/call-next', [
            'counter_id' => $counter->id,
        ]);

        $emptyCallResponse->assertStatus(409)
            ->assertJsonPath('code', 'QUEUE_EMPTY');
    }
}
