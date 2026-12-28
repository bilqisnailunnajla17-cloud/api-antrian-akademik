<?php

namespace App\Modules\ServiceCatalog\Services;

use App\Models\Counter;
use App\Models\Service;
use App\Modules\ServiceCatalog\Contracts\ServiceCatalogContract;
use App\Modules\ServiceCatalog\Data\CounterSummary;
use App\Modules\ServiceCatalog\Data\ServiceSummary;

final class EloquentServiceCatalog implements ServiceCatalogContract
{
    public function findService(int $id): ?ServiceSummary
    {
        $service = Service::query()->find($id);

        if ($service === null) {
            return null;
        }

        return new ServiceSummary(
            id: $service->id,
            code: $service->code,
            name: $service->name,
            estimatedDuration: (int) ($service->estimated_duration ?? 15),
            isActive: (bool) $service->is_active,
        );
    }

    public function isServiceActive(int $id): bool
    {
        return $this->findService($id)?->isActive ?? false;
    }

    public function findCounter(int $id): ?CounterSummary
    {
        $counter = Counter::query()->find($id);

        if ($counter === null) {
            return null;
        }

        return new CounterSummary(
            id: $counter->id,
            counterNumber: (string) $counter->counter_number,
            name: $counter->name,
            status: $counter->status,
        );
    }

    public function isCounterOpen(int $id): bool
    {
        return $this->findCounter($id)?->isOpen() ?? false;
    }
}
