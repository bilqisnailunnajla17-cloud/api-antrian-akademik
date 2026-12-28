<?php

namespace App\Modules\Notification\Listeners;

use App\Modules\Queue\Events\TicketCalled;
use Illuminate\Support\Facades\Log;

/**
 * Listener satu arah pada modul Notification: Queue tidak bergantung pada modul ini.
 */
final class RecordTicketCalledNotification
{
    public function handle(TicketCalled $event): void
    {
        Log::info('Notifikasi pemanggilan antrean diterbitkan.', [
            'ticket_id' => $event->ticketId,
            'ticket_number' => $event->ticketNumber,
            'counter_id' => $event->counterId,
            'officer_name' => $event->officerName,
        ]);
    }
}
