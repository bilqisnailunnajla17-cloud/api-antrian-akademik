<?php

namespace App\Modules\ServiceCatalog\Contracts;

use App\Modules\ServiceCatalog\Data\CounterSummary;
use App\Modules\ServiceCatalog\Data\ServiceSummary;

/**
 * API publik modul ServiceCatalog.
 * Modul lain hanya boleh bergantung pada interface dan DTO ini, bukan Model Eloquent internal.
 */
interface ServiceCatalogContract
{
    public function findService(int $id): ?ServiceSummary;

    public function isServiceActive(int $id): bool;

    public function findCounter(int $id): ?CounterSummary;

    public function isCounterOpen(int $id): bool;
}
