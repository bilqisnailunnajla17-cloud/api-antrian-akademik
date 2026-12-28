<?php

namespace App\Modules\Queue\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Event publik modul Queue: hanya memuat data primitif (bukan Model Eloquent)
 * agar siap diproses lewat queue / message broker.
 */
final class TicketCalled
{
    use Dispatchable;

    public function __construct(
        public readonly int $ticketId,
        public readonly string $ticketNumber,
        public readonly string $studentNim,
        public readonly int $counterId,
        public readonly string $officerName,
    ) {}
}
