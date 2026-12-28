<?php

namespace App\Modules\Queue\Services;

use App\Modules\ServiceCatalog\Contracts\ServiceCatalogContract;
use App\Modules\ServiceCatalog\Data\CounterSummary;
use App\Modules\ServiceCatalog\Data\ServiceSummary;
use Illuminate\Validation\ValidationException;

/**
 * Penjaga aturan bisnis lintas modul di dalam modul Queue.
 * Hanya bergantung pada kontrak publik ServiceCatalogContract (bukan Model Service/Counter).
 */
final class QueueEligibilityChecker
{
    public function __construct(private ServiceCatalogContract $catalog) {}

    public function ensureServiceAvailable(int $serviceId): ServiceSummary
    {
        $service = $this->catalog->findService($serviceId);

        if ($service === null || ! $service->isActive) {
            throw ValidationException::withMessages([
                'service_id' => ['Layanan tidak ditemukan atau sedang tidak aktif.'],
            ]);
        }

        return $service;
    }

    public function ensureCounterOpen(int $counterId): CounterSummary
    {
        $counter = $this->catalog->findCounter($counterId);

        if ($counter === null || ! $counter->isOpen()) {
            throw ValidationException::withMessages([
                'counter_id' => ['Loket tidak ditemukan atau sedang tidak aktif.'],
            ]);
        }

        return $counter;
    }
}
