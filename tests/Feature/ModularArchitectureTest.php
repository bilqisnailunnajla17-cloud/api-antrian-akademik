<?php

namespace Tests\Feature;

use App\Models\Counter;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Modules\Queue\Events\TicketCalled;
use App\Modules\ServiceCatalog\Contracts\ServiceCatalogContract;
use App\Modules\ServiceCatalog\Data\CounterSummary;
use App\Modules\ServiceCatalog\Data\ServiceSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ModularArchitectureTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_catalog_contract_returns_readonly_dtos(): void
    {
        $service = Service::query()->create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        $counter = Counter::query()->create([
            'counter_number' => '1',
            'name' => 'Loket 1',
            'status' => 'open',
        ]);

        $catalog = app(ServiceCatalogContract::class);

        $serviceSummary = $catalog->findService($service->id);
        $counterSummary = $catalog->findCounter($counter->id);

        $this->assertInstanceOf(ServiceSummary::class, $serviceSummary);
        $this->assertTrue($catalog->isServiceActive($service->id));
        $this->assertSame('KRS', $serviceSummary->code);

        $this->assertInstanceOf(CounterSummary::class, $counterSummary);
        $this->assertTrue($catalog->isCounterOpen($counter->id));
        $this->assertNull($catalog->findService(99999));
        $this->assertNull($catalog->findCounter(99999));
    }

    public function test_calling_next_ticket_dispatches_ticket_called_event_with_primitive_payload(): void
    {
        Event::fake([TicketCalled::class]);

        $service = Service::query()->create([
            'code' => 'KRS',
            'name' => 'Konsultasi KRS',
            'estimated_duration' => 15,
            'is_active' => true,
        ]);

        $counter = Counter::query()->create([
            'counter_number' => '1',
            'name' => 'Loket 1',
            'status' => 'open',
        ]);

        $ticket = Ticket::query()->create([
            'service_id' => $service->id,
            'ticket_number' => 'KRS-001',
            'student_nim' => '202401001',
            'status' => 'waiting',
        ]);

        $officer = User::factory()->petugas()->create(['name' => 'Petugas Loket 1']);
        Sanctum::actingAs($officer, ['tickets:call']);

        $this->postJson('/api/v1/tickets/call-next', [
            'counter_id' => $counter->id,
        ])->assertOk();

        Event::assertDispatched(TicketCalled::class, function (TicketCalled $event) use ($ticket, $counter): bool {
            return $event->ticketId === $ticket->id
                && $event->ticketNumber === 'KRS-001'
                && $event->studentNim === '202401001'
                && $event->counterId === $counter->id
                && $event->officerName === 'Petugas Loket 1';
        });
    }

    public function test_notification_listener_handles_ticket_called_event(): void
    {
        Log::shouldReceive('info')
            ->once()
            ->withArgs(fn (string $message, array $context): bool => str_contains($message, 'Notifikasi pemanggilan antrean')
                && ($context['ticket_number'] ?? null) === 'KRS-001');

        TicketCalled::dispatch(1, 'KRS-001', '202401001', 1, 'Petugas Loket 1');
    }
}
