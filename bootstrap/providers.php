<?php

use App\Modules\Notification\Providers\NotificationServiceProvider;
use App\Modules\Queue\Providers\QueueServiceProvider;
use App\Modules\ServiceCatalog\Providers\ServiceCatalogServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    ServiceCatalogServiceProvider::class,
    QueueServiceProvider::class,
    NotificationServiceProvider::class,
];
