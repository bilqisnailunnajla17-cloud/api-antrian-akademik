<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ApiDocsController extends Controller
{
    public function index(): View
    {
        return view('api-docs', [
            'baseUrl' => url('/api'),
        ]);
    }

    public function openapi(): JsonResponse
    {
        $spec = [
            'openapi' => '3.1.0',
            'info' => [
                'title' => 'Sistem Antrean Akademik REST API — Universitas Harkat Negeri',
                'version' => '1.2.0',
                'description' => 'Dokumentasi kontrak REST API resmi untuk pengelolaan layanan akademik, autentikasi Sanctum & RBAC, verifikasi mahasiswa, loket pelayanan, pengambilan tiket antrean, dan pemanggilan antrean berbasis transaksi atomik.',
            ],
            'servers' => [
                [
                    'url' => url('/api'),
                    'description' => 'Server API Aktif',
                ],
            ],
            'tags' => [
                ['name' => 'Services', 'description' => 'CRUD Master Layanan Akademik'],
                ['name' => 'Tickets', 'description' => 'Monitoring, Ambil Tiket, dan Panggil Antrean'],
                ['name' => 'Mahasiswa', 'description' => 'Verifikasi Data Mahasiswa (SIAKAD + Fallback DB)'],
                ['name' => 'Counters', 'description' => 'Daftar Loket Pelayanan Aktif'],
            ],
            'paths' => [
                '/v1/services' => [
                    'get' => [
                        'tags' => ['Services'],
                        'summary' => 'Daftar semua layanan akademik (paginasi)',
                        'parameters' => [
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'required' => false,
                                'schema' => ['type' => 'integer', 'default' => 1],
                                'description' => 'Nomor halaman paginasi (10 layanan per halaman).',
                            ],
                        ],
                        'responses' => [
                            '200' => ['description' => 'Daftar layanan akademik berhasil diambil.'],
                        ],
                    ],
                    'post' => [
                        'tags' => ['Services'],
                        'summary' => 'Tambah layanan akademik baru',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/ServicePayload'],
                                ],
                            ],
                        ],
                        'responses' => [
                            '201' => ['description' => 'Layanan baru berhasil dibuat (+ header Location).'],
                            '422' => ['description' => 'Validasi input gagal.'],
                        ],
                    ],
                ],
                '/v1/services/{id}' => [
                    'get' => [
                        'tags' => ['Services'],
                        'summary' => 'Lihat detail 1 layanan akademik',
                        'parameters' => [
                            ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']],
                        ],
                        'responses' => [
                            '200' => ['description' => 'Detail layanan ditemukan.'],
                            '404' => ['description' => 'Layanan tidak ditemukan.'],
                        ],
                    ],
                    'patch' => [
                        'tags' => ['Services'],
                        'summary' => 'Ubah data layanan akademik',
                        'parameters' => [
                            ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']],
                        ],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/ServicePayload'],
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => ['description' => 'Layanan berhasil diperbarui.'],
                            '404' => ['description' => 'Layanan tidak ditemukan.'],
                            '422' => ['description' => 'Validasi input gagal.'],
                        ],
                    ],
                    'delete' => [
                        'tags' => ['Services'],
                        'summary' => 'Hapus layanan akademik',
                        'parameters' => [
                            ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']],
                        ],
                        'responses' => [
                            '204' => ['description' => 'Layanan berhasil dihapus (tanpa body).'],
                            '404' => ['description' => 'Layanan tidak ditemukan.'],
                        ],
                    ],
                ],
                '/v1/tickets' => [
                    'get' => [
                        'tags' => ['Tickets'],
                        'summary' => 'Daftar antrean aktif hari ini (waiting & called)',
                        'responses' => [
                            '200' => ['description' => 'Daftar tiket aktif hari ini beserta relasi service dan counter.'],
                        ],
                    ],
                    'post' => [
                        'tags' => ['Tickets'],
                        'summary' => 'Mahasiswa mengambil tiket antrean baru',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/TakeTicketPayload'],
                                ],
                            ],
                        ],
                        'responses' => [
                            '201' => ['description' => 'Tiket antrean baru berhasil diterbitkan.'],
                            '422' => ['description' => 'Validasi gagal atau layanan tidak aktif.'],
                        ],
                    ],
                ],
                '/v1/tickets/call-next' => [
                    'post' => [
                        'tags' => ['Tickets'],
                        'summary' => 'Petugas loket memanggil antrean berikutnya (FIFO + Lock)',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/CallNextTicketPayload'],
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => ['description' => 'Tiket antrean berikutnya berhasil dipanggil.'],
                            '409' => ['description' => 'Antrean kosong (code: QUEUE_EMPTY).'],
                            '422' => ['description' => 'Validasi gagal atau loket tidak aktif.'],
                        ],
                    ],
                ],
                '/v1/mahasiswa/{nim}' => [
                    'get' => [
                        'tags' => ['Mahasiswa'],
                        'summary' => 'Verifikasi dan ambil profil mahasiswa berdasarkan NIM',
                        'parameters' => [
                            ['name' => 'nim', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string', 'example' => '202401001']],
                        ],
                        'responses' => [
                            '200' => ['description' => 'Data mahasiswa ditemukan (dari API SIAKAD atau fallback database lokal).'],
                            '404' => ['description' => 'Mahasiswa tidak ditemukan.'],
                        ],
                    ],
                ],
                '/v1/counters' => [
                    'get' => [
                        'tags' => ['Counters'],
                        'summary' => 'Daftar loket pelayanan yang sedang buka/aktif',
                        'responses' => [
                            '200' => ['description' => 'Daftar loket pelayanan aktif berhasil diambil.'],
                        ],
                    ],
                ],
            ],
            'components' => [
                'schemas' => [
                    'ServicePayload' => [
                        'type' => 'object',
                        'required' => ['code', 'name'],
                        'properties' => [
                            'code' => ['type' => 'string', 'maxLength' => 10, 'example' => 'BEAS'],
                            'name' => ['type' => 'string', 'maxLength' => 255, 'example' => 'Pendaftaran Beasiswa'],
                            'description' => ['type' => 'string', 'nullable' => true, 'example' => 'Verifikasi berkas beasiswa akademik'],
                            'estimated_duration' => ['type' => 'integer', 'minimum' => 1, 'example' => 15],
                            'is_active' => ['type' => 'boolean', 'example' => true],
                        ],
                    ],
                    'TakeTicketPayload' => [
                        'type' => 'object',
                        'required' => ['service_id', 'student_nim'],
                        'properties' => [
                            'service_id' => ['type' => 'integer', 'example' => 1],
                            'student_nim' => ['type' => 'string', 'maxLength' => 30, 'example' => '202401001'],
                        ],
                    ],
                    'CallNextTicketPayload' => [
                        'type' => 'object',
                        'required' => ['counter_id', 'officer_name'],
                        'properties' => [
                            'counter_id' => ['type' => 'integer', 'example' => 1],
                            'officer_name' => ['type' => 'string', 'maxLength' => 120, 'example' => 'Petugas Loket 1'],
                        ],
                    ],
                ],
            ],
        ];

        return response()->json($spec, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function postman(): Response
    {
        $collection = [
            'info' => [
                'name' => 'Sistem Antrean Akademik API v1 — Universitas Harkat Negeri',
                'description' => 'Koleksi endpoint REST API v1 untuk pengujian menggunakan Postman.',
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            ],
            'variable' => [
                ['key' => 'base_url', 'value' => url('/api')],
                ['key' => 'nim_demo', 'value' => '202401001'],
                ['key' => 'service_id', 'value' => '1'],
                ['key' => 'counter_id', 'value' => '1'],
            ],
            'item' => [
                [
                    'name' => 'Services (Layanan Akademik)',
                    'item' => [
                        $this->postmanItem('GET Daftar Layanan', 'GET', '{{base_url}}/v1/services?page=1'),
                        $this->postmanItem('POST Tambah Layanan Baru', 'POST', '{{base_url}}/v1/services', [
                            'code' => 'BEAS',
                            'name' => 'Layanan Beasiswa Akademik',
                            'description' => 'Verifikasi dan pengajuan beasiswa mahasiswa aktif',
                            'estimated_duration' => 15,
                            'is_active' => true,
                        ]),
                        $this->postmanItem('GET Detail Layanan', 'GET', '{{base_url}}/v1/services/{{service_id}}'),
                        $this->postmanItem('PATCH Ubah Layanan', 'PATCH', '{{base_url}}/v1/services/{{service_id}}', [
                            'name' => 'Konsultasi KRS & Akademik (Update)',
                            'estimated_duration' => 20,
                            'is_active' => true,
                        ]),
                        $this->postmanItem('DELETE Hapus Layanan', 'DELETE', '{{base_url}}/v1/services/{{service_id}}'),
                    ],
                ],
                [
                    'name' => 'Tickets (Tiket & Antrean)',
                    'item' => [
                        $this->postmanItem('GET Antrean Aktif Hari Ini', 'GET', '{{base_url}}/v1/tickets'),
                        $this->postmanItem('POST Ambil Tiket Antrean', 'POST', '{{base_url}}/v1/tickets', [
                            'service_id' => 1,
                            'student_nim' => '202401001',
                        ]),
                        $this->postmanItem('POST Panggil Antrean Berikutnya', 'POST', '{{base_url}}/v1/tickets/call-next', [
                            'counter_id' => 1,
                            'officer_name' => 'Petugas Loket 1',
                        ]),
                    ],
                ],
                [
                    'name' => 'Mahasiswa',
                    'item' => [
                        $this->postmanItem('GET Verifikasi NIM Mahasiswa', 'GET', '{{base_url}}/v1/mahasiswa/{{nim_demo}}'),
                    ],
                ],
                [
                    'name' => 'Counters (Loket Pelayanan)',
                    'item' => [
                        $this->postmanItem('GET Daftar Loket Aktif', 'GET', '{{base_url}}/v1/counters'),
                    ],
                ],
            ],
        ];

        return response(
            json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '{}',
            200,
            [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="antrian_akademik_api.postman_collection.json"',
            ]
        );
    }

    /**
     * @param  array<string, mixed>|null  $body
     * @return array<string, mixed>
     */
    private function postmanItem(string $name, string $method, string $url, ?array $body = null): array
    {
        $headers = [
            ['key' => 'Accept', 'value' => 'application/json'],
        ];

        $request = [
            'method' => $method,
            'header' => $headers,
            'url' => ['raw' => $url],
        ];

        if ($body !== null) {
            $request['header'][] = ['key' => 'Content-Type', 'value' => 'application/json'];
            $request['body'] = [
                'mode' => 'raw',
                'raw' => json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            ];
        }

        return [
            'name' => $name,
            'request' => $request,
        ];
    }
}
