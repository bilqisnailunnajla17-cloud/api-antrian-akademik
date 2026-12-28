<?php

namespace App\Modules\Queue\Providers;

use App\Modules\Queue\Services\QueueEligibilityChecker;
use Illuminate\Support\ServiceProvider;

class QueueServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(QueueEligibilityChecker::class);
    }
}
