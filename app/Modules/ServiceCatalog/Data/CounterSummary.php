<?php

namespace App\Modules\ServiceCatalog\Data;

/**
 * Data Transfer Object: salinan data loket pelayanan yang aman dibagikan antarmodul.
 */
final readonly class CounterSummary
{
    public function __construct(
        public int $id,
        public string $counterNumber,
        public string $name,
        public string $status,
    ) {}

    public function isOpen(): bool
    {
        return in_array($this->status, ['open', 'active'], true);
    }
}
