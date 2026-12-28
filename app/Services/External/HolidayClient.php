<?php

namespace App\Services\External;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HolidayClient
{
    /**
     * Memeriksa apakah tanggal target adalah hari libur nasional Indonesia.
     * Menggunakan cache 24 jam, timeout 5 detik, retry 2 kali, dan fail-open fallback.
     *
     * @return array{is_holiday: bool, name: ?string}
     */
    public function isPublicHoliday(?Carbon $date = null): array
    {
        $targetDate = $date ?? Carbon::today();
        $year = $targetDate->year;
        $dateString = $targetDate->format('Y-m-d');
        $cacheKey = "public_holidays_id_{$year}";
        $baseUrl = rtrim((string) config('services.holiday.url', 'https://date.nager.at/api/v3/publicholidays'), '/');

        try {
            $holidays = Cache::remember($cacheKey, 86400, function () use ($baseUrl, $year): array {
                $response = Http::acceptJson()
                    ->timeout(5)
                    ->retry(2, 200)
                    ->get("{$baseUrl}/{$year}/ID");

                $data = $response->json();

                return is_array($data) ? $data : [];
            });

            foreach ($holidays as $holiday) {
                if (is_array($holiday) && ($holiday['date'] ?? null) === $dateString) {
                    return [
                        'is_holiday' => true,
                        'name' => $holiday['localName'] ?? $holiday['name'] ?? 'Hari Libur Nasional',
                    ];
                }
            }

            return ['is_holiday' => false, 'name' => null];
        } catch (\Throwable $e) {
            Log::warning('Gagal menghubungi Nager.Date API: '.$e->getMessage());

            return ['is_holiday' => false, 'name' => null];
        }
    }

    public function isHoliday(?Carbon $date = null): bool
    {
        return $this->isPublicHoliday($date)['is_holiday'];
    }
}
