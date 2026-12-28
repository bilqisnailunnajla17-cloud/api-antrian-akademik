<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use App\Services\External\HolidayClient;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Mockery\MockInterface;
use Tests\TestCase;

class TicketHolidayMockTest extends TestCase
{
    use RefreshDatabase;

    public function test_taking_ticket_on_national_holiday_is_rejected(): void
    {
        $this->travelTo(Carbon::parse('2026-12-25 09:00:00'));

        $this->mock(HolidayClient::class, function (MockInterface $mock): void {
            $mock->shouldReceive('isPublicHoliday')
                ->once()
                ->andReturn([
                    'is_holiday' => true,
                    'name' => 'Hari Raya Natal',
                ]);
        });

        $service = Service::query()->create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        Sanctum::actingAs(User::factory()->mahasiswa('202401001')->create(), ['tickets:create']);

        $this->postJson('/api/v1/tickets', [
            'service_id' => $service->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrorFor('service_id');

        $this->assertDatabaseCount('tickets', 0);
    }
}
