<?php

namespace Tests\Feature;

use App\Models\Counter;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiContractTest extends TestCase
{
    use RefreshDatabase;

    private static function isIso8601(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $value) === 1;
    }

    public function test_ticket_response_matches_contract_schema(): void
    {
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response([])]);

        $service = Service::query()->create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS',
            'description' => 'Pelayanan KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        $student = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($student, ['tickets:read', 'tickets:create']);

        $created = $this->postJson('/api/v1/tickets', [
            'service_id' => $service->id,
        ])->assertCreated();

        $ticketId = $created->json('data.id');

        $this->getJson("/api/v1/tickets/{$ticketId}")
            ->assertOk()
            ->assertExactJsonStructure([
                'data' => [
                    'id',
                    'ticket_number',
                    'student_nim',
                    'status',
                    'service_id',
                    'counter_id',
                    'service' => ['id', 'code', 'name', 'description', 'estimated_duration', 'is_active', 'created_at'],
                    'counter',
                    'created_at',
                ],
            ])
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $data) => $data
                    ->whereAllType([
                        'id' => 'integer',
                        'ticket_number' => 'string',
                        'student_nim' => 'string',
                        'service_id' => 'integer',
                        'service.id' => 'integer',
                        'service.code' => 'string',
                        'service.name' => 'string',
                        'service.is_active' => 'boolean',
                    ])
                    ->where('status', fn (string $status): bool => in_array($status, ['waiting', 'called', 'completed', 'cancelled'], true))
                    ->where('created_at', self::isIso8601(...))
                    ->etc()));
    }

    public function test_service_response_matches_contract_schema(): void
    {
        $service = Service::query()->create([
            'code' => 'SRT',
            'name' => 'Surat Aktif Kuliah',
            'description' => 'Surat keterangan aktif',
            'estimated_duration' => 10,
            'is_active' => true,
        ]);

        $this->getJson("/api/v1/services/{$service->id}")
            ->assertOk()
            ->assertExactJsonStructure([
                'data' => [
                    'id',
                    'code',
                    'name',
                    'description',
                    'estimated_duration',
                    'is_active',
                    'created_at',
                ],
            ]);
    }

    public function test_public_display_tickets_omits_student_nim(): void
    {
        $service = Service::query()->create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        Ticket::query()->create([
            'service_id' => $service->id,
            'ticket_number' => 'KRS-001',
            'student_nim' => '202401001',
            'status' => 'waiting',
        ]);

        $this->getJson('/api/v1/display/tickets')
            ->assertOk()
            ->assertExactJsonStructure([
                'data' => [
                    [
                        'id',
                        'ticket_number',
                        'status',
                        'service' => ['id', 'code', 'name'],
                        'counter',
                        'created_at',
                    ],
                ],
            ])
            ->assertJsonMissingPath('data.0.student_nim');
    }

    public function test_error_bodies_follow_uniform_error_contract(): void
    {
        $this->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertExactJsonStructure(['message', 'code'])
            ->assertJsonPath('code', 'UNAUTHENTICATED');

        $student = User::factory()->mahasiswa('202401001')->create();
        Sanctum::actingAs($student, ['tickets:read']);

        $this->getJson('/api/v1/tickets/999999')
            ->assertNotFound()
            ->assertExactJsonStructure(['message', 'code'])
            ->assertJsonPath('code', 'NOT_FOUND');

        $this->postJson('/api/v1/services', ['code' => 'X', 'name' => 'Test'])
            ->assertForbidden()
            ->assertExactJsonStructure(['message', 'code'])
            ->assertJsonPath('code', 'FORBIDDEN');

        $counter = Counter::query()->create([
            'counter_number' => '1',
            'name' => 'Loket 1',
            'status' => 'open',
        ]);

        Sanctum::actingAs(User::factory()->petugas()->create(), ['tickets:call']);

        $this->postJson('/api/v1/tickets/call-next', ['counter_id' => $counter->id])
            ->assertConflict()
            ->assertExactJsonStructure(['message', 'code'])
            ->assertJsonPath('code', 'QUEUE_EMPTY');
    }
}
