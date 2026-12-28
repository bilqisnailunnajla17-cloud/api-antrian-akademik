<?php

namespace Tests\Feature;

use App\Models\Counter;
use App\Models\Service;
use App\Models\Student;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthorizationApiTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    private Counter $counter;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake(['*' => Http::response([])]);

        $this->service = Service::query()->create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS & Akademik',
            'description' => 'Pelayanan KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        $this->counter = Counter::query()->create([
            'counter_number' => '1',
            'name' => 'Loket 1 - Pelayanan Akademik',
            'status' => 'open',
        ]);
    }

    public function test_guest_cannot_access_protected_ticket_and_service_mutation_endpoints(): void
    {
        $this->getJson('/api/v1/tickets')->assertUnauthorized()->assertJsonPath('code', 'UNAUTHENTICATED');
        $this->postJson('/api/v1/tickets', ['service_id' => $this->service->id])->assertUnauthorized();
        $this->postJson('/api/v1/tickets/call-next', ['counter_id' => $this->counter->id])->assertUnauthorized();
        $this->postJson('/api/v1/services', ['code' => 'NEW', 'name' => 'Baru'])->assertUnauthorized();
    }

    public function test_student_only_sees_own_tickets_on_index(): void
    {
        $studentA = User::factory()->mahasiswa('202401001')->create();
        $studentB = User::factory()->mahasiswa('202401002')->create();

        $ticketA = Ticket::query()->create([
            'service_id' => $this->service->id,
            'ticket_number' => 'KRS-001',
            'student_nim' => $studentA->nim,
            'status' => 'waiting',
        ]);

        Ticket::query()->create([
            'service_id' => $this->service->id,
            'ticket_number' => 'KRS-002',
            'student_nim' => $studentB->nim,
            'status' => 'waiting',
        ]);

        Sanctum::actingAs($studentA, ['tickets:read']);

        $this->getJson('/api/v1/tickets')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $ticketA->id)
            ->assertJsonPath('data.0.student_nim', '202401001');
    }

    public function test_student_cannot_view_other_students_ticket_returns_404(): void
    {
        $studentA = User::factory()->mahasiswa('202401001')->create();
        $studentB = User::factory()->mahasiswa('202401002')->create();

        $otherTicket = Ticket::query()->create([
            'service_id' => $this->service->id,
            'ticket_number' => 'KRS-001',
            'student_nim' => $studentB->nim,
            'status' => 'waiting',
        ]);

        Sanctum::actingAs($studentA, ['tickets:read']);

        $this->getJson("/api/v1/tickets/{$otherTicket->id}")
            ->assertNotFound()
            ->assertJsonPath('code', 'NOT_FOUND');
    }

    public function test_student_cannot_view_other_students_mahasiswa_profile(): void
    {
        Student::query()->create([
            'nim' => '202401002',
            'nama' => 'Siti Rahmawati',
            'prodi' => 'Sistem Informasi',
            'status' => 'Aktif',
        ]);

        $studentA = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($studentA, ['tickets:read']);

        $this->getJson('/api/v1/mahasiswa/202401002')
            ->assertNotFound()
            ->assertJsonPath('code', 'NOT_FOUND');
    }

    public function test_student_cannot_spoof_another_nim_when_taking_ticket(): void
    {
        $student = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($student, ['tickets:create']);

        $response = $this->postJson('/api/v1/tickets', [
            'service_id' => $this->service->id,
            'student_nim' => '999999999',
        ]);

        $response->assertCreated()
            ->assertHeader('Location')
            ->assertJsonPath('data.student_nim', '202401001');
    }

    public function test_student_cannot_call_next_ticket(): void
    {
        $student = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($student, ['tickets:call']);

        $this->postJson('/api/v1/tickets/call-next', [
            'counter_id' => $this->counter->id,
        ])
            ->assertForbidden()
            ->assertJsonPath('code', 'FORBIDDEN');
    }

    public function test_officer_token_without_call_ability_is_rejected(): void
    {
        $officer = User::factory()->petugas()->create();
        Sanctum::actingAs($officer, ['tickets:read']);

        $this->postJson('/api/v1/tickets/call-next', [
            'counter_id' => $this->counter->id,
        ])
            ->assertForbidden()
            ->assertJsonPath('code', 'FORBIDDEN');
    }

    public function test_officer_can_call_next_and_officer_name_is_taken_from_token(): void
    {
        $ticket = Ticket::query()->create([
            'service_id' => $this->service->id,
            'ticket_number' => 'KRS-001',
            'student_nim' => '202401001',
            'status' => 'waiting',
        ]);

        $officer = User::factory()->petugas()->create(['name' => 'Petugas Resmi']);
        Sanctum::actingAs($officer, ['tickets:call']);

        $this->postJson('/api/v1/tickets/call-next', [
            'counter_id' => $this->counter->id,
        ])
            ->assertOk()
            ->assertJsonPath('data.id', $ticket->id)
            ->assertJsonPath('data.status', 'called');

        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'officer_name' => 'Petugas Resmi',
            'action' => 'called',
        ]);
    }

    public function test_only_admin_can_create_update_or_delete_service(): void
    {
        $officer = User::factory()->petugas()->create();
        Sanctum::actingAs($officer, ['*']);

        $this->postJson('/api/v1/services', [
            'code' => 'BEAS',
            'name' => 'Beasiswa',
        ])->assertForbidden()->assertJsonPath('code', 'FORBIDDEN');

        $this->patchJson("/api/v1/services/{$this->service->id}", [
            'name' => 'Diubah Petugas',
        ])->assertForbidden()->assertJsonPath('code', 'FORBIDDEN');

        $this->deleteJson("/api/v1/services/{$this->service->id}")
            ->assertForbidden()
            ->assertJsonPath('code', 'FORBIDDEN');

        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin, ['*']);

        $created = $this->postJson('/api/v1/services', [
            'code' => 'BEAS',
            'name' => 'Beasiswa Akademik',
            'estimated_duration' => 10,
            'is_active' => true,
        ])->assertCreated()->assertHeader('Location');

        $serviceId = $created->json('data.id');

        $this->patchJson("/api/v1/services/{$serviceId}", [
            'name' => 'Beasiswa Unggulan',
        ])->assertOk()->assertJsonPath('data.name', 'Beasiswa Unggulan');

        $this->deleteJson("/api/v1/services/{$serviceId}")->assertNoContent();
    }

    public function test_eleventh_ticket_request_in_a_minute_is_throttled(): void
    {
        $student = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($student, ['tickets:create']);

        foreach (range(1, 10) as $attempt) {
            $this->postJson('/api/v1/tickets', [
                'service_id' => $this->service->id,
            ])->assertCreated();
        }

        $this->postJson('/api/v1/tickets', [
            'service_id' => $this->service->id,
        ])
            ->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertJsonPath('code', 'TOO_MANY_REQUESTS');
    }
}
