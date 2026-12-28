<?php

namespace App\Modules\ServiceCatalog\Data;

/**
 * Data Transfer Object: salinan data layanan yang aman dibagikan antarmodul.
 */
final readonly class ServiceSummary
{
    public function __construct(
        public int $id,
        public string $code,
        public string $name,
        public int $estimatedDuration,
        public bool $isActive,
    ) {}
}
