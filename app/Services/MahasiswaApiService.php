<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MahasiswaApiService
{
    /**
     * Cari data mahasiswa dari API SIAKAD eksternal dengan timeout, retry, cache,
     * dan fallback ke database lokal bila layanan eksternal gagal.
     *
     * @return array{status: string, source: string, data: ?Student}
     */
    public function cariMahasiswa(string $nim): array
    {
        $baseUrl = rtrim((string) config('services.mahasiswa.url', ''), '/');
        $cacheKey = "mahasiswa_profile_{$nim}";

        $cached = Cache::get($cacheKey);
        if ($cached instanceof Student) {
            return [
                'status' => 'found',
                'source' => 'cache',
                'data' => $cached,
            ];
        }

        if ($baseUrl !== '') {
            $url = $baseUrl.'/api/mahasiswa/'.rawurlencode($nim);

            try {
                $response = Http::acceptJson()
                    ->timeout(5)
                    ->retry(2, 200, throw: false)
                    ->get($url);

                if ($response->status() === 404) {
                    return [
                        'status' => 'not_found',
                        'source' => 'api',
                        'data' => null,
                    ];
                }

                if ($response->successful()) {
                    $payload = $response->json();
                    $data = is_array($payload) ? ($payload['data'] ?? null) : null;

                    if (($payload['success'] ?? false) === false) {
                        return [
                            'status' => 'not_found',
                            'source' => 'api',
                            'data' => null,
                        ];
                    }

                    if (
                        ($payload['success'] ?? false) === true &&
                        is_array($data) &&
                        ($data['nim'] ?? null) === $nim &&
                        ! empty($data['nama']) &&
                        ! empty($data['prodi']) &&
                        ! empty($data['status'])
                    ) {
                        $student = Student::updateOrCreate(
                            ['nim' => $nim],
                            [
                                'nama' => $data['nama'],
                                'prodi' => $data['prodi'],
                                'status' => $data['status'],
                            ]
                        );

                        Cache::put($cacheKey, $student, 300);

                        return [
                            'status' => 'found',
                            'source' => 'api',
                            'data' => $student,
                        ];
                    }
                } else {
                    Log::warning("API SIAKAD mengembalikan status {$response->status()} untuk NIM {$nim}");
                }
            } catch (\Throwable $e) {
                Log::warning("Gagal menghubungi API SIAKAD untuk NIM {$nim}: ".$e->getMessage());
            }
        }

        // Fallback: cari data mahasiswa di database lokal.
        $student = Student::where('nim', $nim)->first();

        if ($student) {
            return [
                'status' => 'found',
                'source' => 'database',
                'data' => $student,
            ];
        }

        return [
            'status' => 'not_found',
            'source' => 'database',
            'data' => null,
        ];
    }
}
