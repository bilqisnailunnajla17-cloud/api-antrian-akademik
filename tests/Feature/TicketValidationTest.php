<?php

namespace Tests\Feature;

use App\Models\Counter;
use App\Models\Service;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TicketValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: Closure, 1: string}>
     */
    public static function invalidTicketPayloads(): array
    {
        return [
            'service_id kosong' => [
                fn (array $p): array => array_diff_key($p, ['service_id' => 1]),
                'service_id',
            ],
            'service_id bukan integer' => [
                fn (array $p): array => [...$p, 'service_id' => 'bukan-angka'],
                'service_id',
            ],
            'service_id tidak ada di database' => [
                fn (array $p): array => [...$p, 'service_id' => 99999],
                'service_id',
            ],
            'student_nim kosong untuk petugas' => [
                fn (array $p): array => array_diff_key($p, ['student_nim' => 1]),
                'student_nim',
            ],
            'student_nim melebihi 30 karakter' => [
                fn (array $p): array => [...$p, 'student_nim' => str_repeat('1', 31)],
                'student_nim',
            ],
        ];
    }

    #[DataProvider('invalidTicketPayloads')]
    public function test_invalid_ticket_payload_is_rejected(Closure $mutate, string $expectedField): void
    {
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response([])]);

        $service = Service::query()->create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        Sanctum::actingAs(User::factory()->petugas()->create(), ['tickets:create']);

        $valid = [
            'service_id' => $service->id,
            'student_nim' => '202401001',
        ];

        $this->postJson('/api/v1/tickets', $mutate($valid))
            ->assertUnprocessable()
            ->assertJsonValidationErrorFor($expectedField);

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_inactive_service_is_rejected_when_taking_ticket(): void
    {
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response([])]);

        $inactive = Service::query()->create([
            'code' => 'OFF',
            'name' => 'Layanan Nonaktif',
            'estimated_duration' => 10,
            'is_active' => false,
        ]);

        Sanctum::actingAs(User::factory()->mahasiswa('202401001')->create(), ['tickets:create']);

        $this->postJson('/api/v1/tickets', [
            'service_id' => $inactive->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrorFor('service_id');

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_closed_counter_is_rejected_when_calling_next_ticket(): void
    {
        $closedCounter = Counter::query()->create([
            'counter_number' => '9',
            'name' => 'Loket Tutup',
            'status' => 'closed',
        ]);

        Sanctum::actingAs(User::factory()->petugas()->create(), ['tickets:call']);

        $this->postJson('/api/v1/tickets/call-next', [
            'counter_id' => $closedCounter->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrorFor('counter_id');
    }
}
