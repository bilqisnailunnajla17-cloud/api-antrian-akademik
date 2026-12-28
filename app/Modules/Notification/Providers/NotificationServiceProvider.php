<?php

namespace App\Modules\Notification\Providers;

use App\Modules\Notification\Listeners\RecordTicketCalledNotification;
use App\Modules\Queue\Events\TicketCalled;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Queue tidak mengetahui keberadaan modul Notification (ketergantungan satu arah via event)
        Event::listen(TicketCalled::class, RecordTicketCalledNotification::class);
    }
}
