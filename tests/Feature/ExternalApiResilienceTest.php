<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Services\External\HolidayClient;
use App\Services\MahasiswaApiService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Sleep;
use Tests\TestCase;

class ExternalApiResilienceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Sleep::fake();
    }

    public function test_holiday_retry_recovers_after_one_server_error(): void
    {
        Http::fake([
            '*/publicholidays/*' => Http::sequence()
                ->pushStatus(500)
                ->push([['date' => '2026-12-25', 'localName' => 'Hari Raya Natal']], 200),
        ]);

        $result = app(HolidayClient::class)->isPublicHoliday(Carbon::parse('2026-12-25'));

        $this->assertTrue($result['is_holiday']);
        $this->assertSame('Hari Raya Natal', $result['name']);
        Http::assertSentCount(2);
        Sleep::assertSleptTimes(1);
    }

    public function test_holiday_connection_failure_falls_back_and_is_logged(): void
    {
        Http::fake(['*' => Http::failedConnection()]);
        Log::shouldReceive('warning')->once();

        $result = app(HolidayClient::class)->isPublicHoliday(Carbon::parse('2026-12-25'));

        $this->assertFalse($result['is_holiday']);
        $this->assertNull($result['name']);
    }

    public function test_holiday_request_matches_external_contract(): void
    {
        Http::fake(['*' => Http::response([])]);

        app(HolidayClient::class)->isPublicHoliday(Carbon::parse('2026-08-17'));

        Http::assertSent(fn (Request $request): bool => str_ends_with($request->url(), '/publicholidays/2026/ID')
            && $request->method() === 'GET'
            && $request->hasHeader('Accept', 'application/json'));
    }

    public function test_holiday_response_is_cached_per_year(): void
    {
        Http::fake([
            '*/publicholidays/2026/ID' => Http::response([
                ['date' => '2026-08-17', 'localName' => 'Hari Kemerdekaan RI'],
            ], 200),
        ]);

        $client = app(HolidayClient::class);
        $this->assertTrue($client->isHoliday(Carbon::parse('2026-08-17')));
        $this->assertFalse($client->isHoliday(Carbon::parse('2026-08-18')));

        Http::assertSentCount(1);
    }

    public function test_mahasiswa_api_falls_back_to_local_database_when_external_connection_fails(): void
    {
        config(['services.mahasiswa.url' => 'https://siakad.example.test']);

        Student::query()->create([
            'nim' => '202401001',
            'nama' => 'Budi Santoso',
            'prodi' => 'Teknik Informatika',
            'status' => 'Aktif',
        ]);

        Http::fake(['*' => Http::failedConnection()]);
        Log::shouldReceive('warning')->once();

        $result = app(MahasiswaApiService::class)->cariMahasiswa('202401001');

        $this->assertSame('found', $result['status']);
        $this->assertSame('database', $result['source']);
        $this->assertSame('Budi Santoso', $result['data']?->nama);
    }

    public function test_mahasiswa_api_caches_successful_external_response(): void
    {
        config(['services.mahasiswa.url' => 'https://siakad.example.test']);

        Http::fake([
            'https://siakad.example.test/api/mahasiswa/202401005' => Http::response([
                'success' => true,
                'data' => [
                    'nim' => '202401005',
                    'nama' => 'Rina Kusuma',
                    'prodi' => 'Teknik Informatika',
                    'status' => 'Aktif',
                ],
            ], 200),
        ]);

        $service = app(MahasiswaApiService::class);
        $first = $service->cariMahasiswa('202401005');
        $second = $service->cariMahasiswa('202401005');

        $this->assertSame('api', $first['source']);
        $this->assertSame('cache', $second['source']);
        $this->assertSame('Rina Kusuma', $second['data']?->nama);
        Http::assertSentCount(1);
    }
}
