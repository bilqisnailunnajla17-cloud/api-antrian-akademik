# Changelog

Seluruh perubahan penting pada proyek **REST API Sistem Informasi Antrian Pelayanan Akademik** dicatat pada dokumen ini mengikuti Semantic Versioning.

## [1.2.0] - 2026-12-28

### Added (Milestone M4 — Secure API & Automated Testing + Pembuka M5)
- **Autentikasi Sanctum & RBAC (Modul 08)**:
  - Endpoint `POST /api/v1/auth/login`, `POST /api/v1/auth/logout`, dan `GET /api/v1/me` dengan token Bearer berumur 8 jam dan pesan gagal login seragam (anti-enumerasi).
  - Token abilities berbasis peran (`mahasiswa`, `petugas`, `admin`), Gate `manage-services`, dan `TicketPolicy` (`Response::denyAsNotFound()` untuk cegah BOLA pada detail tiket).
  - Endpoint publik layar TV `GET /api/v1/display/tickets` tanpa membocorkan `student_nim`.
  - Rate limiting eksplisit (`api`, `login`, `tickets`) dengan respons `429 TOO_MANY_REQUESTS` + header `Retry-After`, serta `config/cors.php` terbatas dari `.env`.
  - Exception handler global terstandar `{ message, code }` untuk status `401`, `403`, `404`, `405`, `409`, `429`.
- **Automated Testing, Contract Test & CI (Modul 09)**:
  - Suite test lanjutan: `AuthApiTest`, `AuthorizationApiTest`, `TicketValidationTest` (`#[DataProvider]`), `ExternalApiResilienceTest` (`Http::sequence`, `Sleep::fake`, `failedConnection`, `preventStrayRequests`), `TicketHolidayMockTest` (`$this->mock`, `travelTo`), dan `ApiContractTest` (`assertExactJsonStructure`, `AssertableJson`).
  - Postman Collection v2.1 (`postman/academic-queue.postman_collection.json`), environment `local` & `ci` tanpa rahasia, dan data iterasi `postman/validasi-tiket.json` untuk Newman.
  - Workflow GitHub Actions `.github/workflows/api-tests.yml` (Redocly lint, PHPUnit coverage ≥ 70%, Newman lewat Stoplight Prism proxy + artefak JUnit).
- **Modular Monolith & Dokumentasi Arsitektur (Modul 10)**:
  - Modul `app/Modules/ServiceCatalog`, `app/Modules/Queue`, dan `app/Modules/Notification` beserta kontrak `ServiceCatalogContract`, DTO readonly (`ServiceSummary`, `CounterSummary`), dan event `TicketCalled`.
  - Fitness function `tests/Unit/ModuleBoundaryTest.php` untuk menegakkan batas modul otomatis.
  - Diagram C4 Level 1–3, rancangan alternatif Microservices di `docs/architecture/`, dan `docs/adr/001-modular-monolith.md`.

### Changed
- `docs/openapi.yaml` diperbarui ke OpenAPI `3.1.0` versi `1.2.0` lengkap dengan `securitySchemes`, `additionalProperties: false`, dan respons keamanan (`401`, `403`, `429`).
- `User::$fillable` tidak lagi menyertakan kolom `role` untuk mencegah mass assignment (OWASP API3).
- `HolidayClient` dan `MahasiswaApiService` membaca URL dari `config/services.php` dengan `timeout`, `retry`, `cache`, dan `fallback`.
- `ServiceController`, `CounterController`, dan `TicketController` kini konsisten memakai Form Request dan API Resource.

## [1.1.0] - 2026-11-16

### Added (Milestone M3 — Core API / UTS)
- Endpoint CRUD master data layanan (`/api/v1/services`), daftar loket (`/api/v1/counters`), verifikasi mahasiswa (`/api/v1/mahasiswa/{nim}`), serta transaksi antrean (`/api/v1/tickets`, `/api/v1/tickets/call-next`).
- Transaksi database atomik (`DB::transaction` + pessimistic `lockForUpdate`) untuk pengambilan nomor tiket dan pemanggilan antrean FIFO.
- Integrasi API eksternal mahasiswa dengan fallback database lokal dan client hari libur nasional (`HolidayClient`).
- Kontrak awal `docs/openapi.yaml` versi `1.1.0`.
