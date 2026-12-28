<?php

namespace App\Services;

use App\Models\Counter;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Modules\Queue\Events\TicketCalled;
use App\Modules\Queue\Services\QueueEligibilityChecker;
use App\Services\External\HolidayClient;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class TicketQueueService
{
    public function __construct(
        private HolidayClient $holidayClient,
        private QueueEligibilityChecker $eligibility,
    ) {}

    /**
     * Menerbitkan nomor tiket antrean secara atomik dengan pessimistic row lock.
     * Menolak pembuatan tiket pada hari libur nasional (dengan fallback fail-open bila API eksternal down).
     */
    public function take(int $serviceId, string $studentNim): Ticket
    {
        $holiday = $this->holidayClient->isPublicHoliday();
        if ($holiday['is_holiday']) {
            throw ValidationException::withMessages([
                'service_id' => ["Layanan tutup pada hari libur nasional ({$holiday['name']})."],
            ]);
        }

        $serviceSummary = $this->eligibility->ensureServiceAvailable($serviceId);

        return DB::transaction(function () use ($serviceSummary, $studentNim): Ticket {
            // Kunci baris layanan untuk menjamin urutan nomor tiket bebas race condition
            $service = Service::query()->whereKey($serviceSummary->id)->lockForUpdate()->first();

            if (! $service || ! $service->is_active) {
                throw ValidationException::withMessages([
                    'service_id' => ['Layanan tidak ditemukan atau sedang tidak aktif.'],
                ]);
            }

            $prefix = preg_replace('/[^A-Za-z0-9]/', '', strtoupper($service->code));
            if ($prefix === '' || $prefix === null) {
                throw ValidationException::withMessages([
                    'service_id' => ['Kode layanan tidak valid.'],
                ]);
            }

            $latestNumber = Ticket::query()
                ->where('service_id', $service->id)
                ->orderByDesc('id')
                ->value('ticket_number');

            $next = 1;
            if ($latestNumber !== null) {
                $matched = preg_match('/^'.preg_quote($prefix, '/').'-(\d+)$/', $latestNumber, $m);
                if (! $matched) {
                    throw new \RuntimeException('Format nomor tiket terakhir tidak sesuai: '.$latestNumber);
                }
                $next = (int) $m[1] + 1;
            }

            $ticket = Ticket::query()->create([
                'service_id' => $service->id,
                'counter_id' => null,
                'student_nim' => $studentNim,
                'ticket_number' => $prefix.'-'.str_pad((string) $next, 3, '0', STR_PAD_LEFT),
                'status' => 'waiting',
            ]);

            TicketLog::query()->create([
                'ticket_id' => $ticket->id,
                'officer_name' => null,
                'action' => 'created',
            ]);

            return $ticket->load(['service', 'counter']);
        }, 5);
    }

    /**
     * Mengunci loket dan mengklaim satu tiket menunggu berikutnya secara FIFO + pessimistic lock,
     * lalu memancarkan event domain TicketCalled untuk modul Notification.
     */
    public function callNext(int $counterId, string $officerName): Ticket
    {
        $counterSummary = $this->eligibility->ensureCounterOpen($counterId);

        $ticket = DB::transaction(function () use ($counterSummary, $officerName): Ticket {
            $counter = Counter::query()->whereKey($counterSummary->id)->lockForUpdate()->first();

            if (! $counter || ! in_array($counter->status, ['active', 'open'], true)) {
                throw ValidationException::withMessages([
                    'counter_id' => ['Loket tidak ditemukan atau sedang tidak aktif.'],
                ]);
            }

            $ticket = Ticket::query()
                ->where('status', 'waiting')
                ->whereDate('created_at', today())
                ->orderBy('created_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                throw new ConflictHttpException('Tidak ada antrean yang menunggu.');
            }

            $ticket->update([
                'counter_id' => $counter->id,
                'status' => 'called',
            ]);

            TicketLog::query()->create([
                'ticket_id' => $ticket->id,
                'officer_name' => $officerName,
                'action' => 'called',
            ]);

            return $ticket->load(['service', 'counter']);
        }, 5);

        TicketCalled::dispatch(
            $ticket->id,
            $ticket->ticket_number,
            $ticket->student_nim,
            (int) $ticket->counter_id,
            $officerName,
        );

        return $ticket;
    }
}
