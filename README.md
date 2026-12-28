# REST API Sistem Informasi Antrian Pelayanan Akademik

REST API dan portal layanan antrean akademik **Universitas Harkat Negeri** (Mata Kuliah Pemrograman Web Service — Kelompok 1). Dibangun menggunakan **Laravel 13**, **PHP 8.3**, **Laravel Sanctum**, transaksi database atomik (`DB::transaction` + `lockForUpdate`), integrasi API eksternal dengan pola ketahanan (*timeout, retry, cache, fallback*), pengujian otomatis (PHPUnit + Postman/Newman + Prism Proxy + GitHub Actions), serta struktur **Modular Monolith**.

---

## 1. Instalasi & Menjalankan Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

### Variabel Lingkungan Penting (`.env`)

Jangan pernah menaruh rahasia asli atau token ke dalam repository. Lihat `.env.example`:

- `MAHASISWA_API_URL` — Base URL API SIAKAD eksternal (opsional; kosongkan untuk fallback langsung ke tabel `students`)
- `HOLIDAY_API_URL` — Base URL Nager.Date Public Holiday API (default `https://date.nager.at/api/v3/publicholidays`)
- `CORS_ALLOWED_ORIGINS` — Daftar origin frontend resmi dipisahkan koma (jangan gunakan `*` di produksi)
- `SANCTUM_EXPIRATION` / `SANCTUM_TOKEN_EXPIRATION_HOURS` — Masa berlaku token Sanctum (default 8 jam / 480 menit)
- `DEMO_PASSWORD` — Password akun demo seeder (`202401001@student.harkatnegeri.ac.id`, `petugas@harkatnegeri.ac.id`, `admin@harkatnegeri.ac.id`)

---

## 2. Keamanan API & Matriks Hak Akses (RBAC — Modul 08)

API diamankan secara berlapis: **CORS** → **Rate Limiting** (`api`: 60/mnt, `login`: 5/mnt per email+IP, `tickets`: 10/mnt per user) → **Sanctum Bearer Token** (berumur 8 jam + `abilities`) → **Policy & Gate** → **Form Request Validation**.

### Token Abilities per Peran

| Peran | Abilities Token | Keterangan |
| --- | --- | --- |
| `mahasiswa` | `tickets:read`, `tickets:create` | Ambil tiket & lihat tiket/profil NIM milik sendiri |
| `petugas` | `tickets:read`, `tickets:create`, `tickets:call` | Pantau semua antrean aktif & panggil antrean berikutnya |
| `admin` | `*` | Mengelola katalog layanan akademik + seluruh akses petugas |

### Matriks Hak Akses (`Endpoint × Peran`)

| Endpoint | Tamu | Mahasiswa | Petugas | Admin |
| --- | :---: | :---: | :---: | :---: |
| `POST /api/v1/auth/login` | ✓ | ✓ | ✓ | ✓ |
| `GET /api/v1/services`, `GET /api/v1/services/{id}` | ✓ | ✓ | ✓ | ✓ |
| `GET /api/v1/counters` | ✓ | ✓ | ✓ | ✓ |
| `GET /api/v1/display/tickets` (tanpa NIM) | ✓ | ✓ | ✓ | ✓ |
| `GET /api/v1/me`, `POST /api/v1/auth/logout` | 401 | ✓ | ✓ | ✓ |
| `POST /api/v1/services`, `PATCH/DELETE /api/v1/services/{id}` | 401 | 403 | 403 | ✓ |
| `GET /api/v1/tickets` | 401 | milik sendiri | semua | semua |
| `GET /api/v1/tickets/{id}` | 401 | milik sendiri (lainnya 404) | ✓ | ✓ |
| `POST /api/v1/tickets` | 401 | ✓ (NIM dari token) | ✓ | ✓ |
| `POST /api/v1/tickets/call-next` | 401 | 403 | ✓ (nama dari token) | ✓ |
| `GET /api/v1/mahasiswa/{nim}` | 401 | NIM sendiri (lainnya 404) | ✓ | ✓ |

### Ringkasan Mitigasi OWASP API Security Top 10 (2023)

- **API1 (BOLA)**: `TicketPolicy::view()` memakai `Response::denyAsNotFound()` (`404`); `MahasiswaController::show()` menolak NIM milik orang lain dengan `404`.
- **API2 (Broken Authentication)**: Sanctum token berumur pendek (8 jam), logout mencabut `currentAccessToken()`, rate limit login 5/mnt per `email+IP`, pesan gagal login seragam (anti-enumerasi).
- **API3 (BOPLA / Mass Assignment)**: Kolom `role` dikeluarkan dari `$fillable`; `UserResource`, `TicketResource`, dan `DisplayTicketResource` mengekspos field aman secara eksplisit.
- **API4 & API6 (Resource Consumption)**: Batas `per_page <= 50` + rate limiter `api`, `login`, dan `tickets` (`429 TOO_MANY_REQUESTS` + `Retry-After`).
- **API5 (BFLA)**: Gate `manage-services`, `TicketPolicy::callNext()`, dan middleware `abilities:`.
- **API8 (Security Misconfiguration)**: `config/cors.php` membatasi origin dari `.env`; `URL::forceScheme('https')` di produksi.
- **API7 & API10 (SSRF & Unsafe Consumption)**: URL API eksternal hanya dari `config/services.php`, dilengkapi `timeout`, `retry`, `cache`, dan `fallback`.

---

## 3. Testing, Contract Test & CI (Modul 09)

```bash
# Unit, Feature, Security, Mocking, Contract & Architecture Tests
php artisan test

# Dengan code coverage (memerlukan PCOV atau Xdebug, ditegakkan di GitHub Actions)
php artisan test --coverage --min=70

# Validasi kontrak OpenAPI 3.1.0
npx @redocly/cli@2 lint docs/openapi.yaml

# Jalankan Newman (Collection v2.1) — kirim password via --env-var, jangan simpan di file
npx newman@6 run postman/academic-queue.postman_collection.json \
  -e postman/local.postman_environment.json \
  --env-var password=<password-demo> \
  --folder "01 Auth" --folder "02 Alur Antrean"

npx newman@6 run postman/academic-queue.postman_collection.json \
  -e postman/local.postman_environment.json \
  --env-var password=<password-demo> \
  --folder "03 Validasi (data-driven)" -d postman/validasi-tiket.json

npx newman@6 run postman/academic-queue.postman_collection.json \
  -e postman/local.postman_environment.json \
  --env-var password=<password-demo> \
  --folder "04 Keamanan (langsung ke server)"
```

### Matriks Cakupan `Endpoint × Status Code`

Keterangan: **P** = Postman/Newman, **F** = PHPUnit Feature/Contract Test, **–** = tidak dijanjikan kontrak.

| Endpoint | 2xx | 401 | 403 | 404 | 409 | 422 | 429 |
| --- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| `POST /auth/login` | P F | – | – | – | – | P F | F |
| `POST /auth/logout` | P F | F | – | – | – | – | – |
| `GET /me` | P F | P F | – | – | – | – | – |
| `GET /services`, `GET /services/{id}` | P F | – | – | F | – | – | – |
| `POST/PATCH/DELETE /services` | F | F | P F | F | – | F | – |
| `GET /counters`, `GET /display/tickets` | P F | – | – | – | – | – | – |
| `GET /tickets` | F | F | – | – | – | – | – |
| `GET /tickets/{id}` | P F | F | – | F | – | – | – |
| `POST /tickets` | P F | P F | – | – | – | P F | F |
| `POST /tickets/call-next` | P F | F | P F | – | P F | F | – |
| `GET /mahasiswa/{nim}` | P F | F | – | P F | – | – | – |

### Ringkasan Metrik Pengujian

- **PHPUnit**: ≥ 60 test (Unit, Feature, Security, Validation DataProvider, External API Resilience, Mocking, Contract, & Architecture Boundary), 100% lulus.
- **Postman / Newman**: 18 request dalam 4 folder (`01 Auth`, `02 Alur Antrean`, `03 Validasi (data-driven)`, `04 Keamanan`), > 35 assertion, auto-login, chaining ID, dan JSON Schema validation.
- **CI/CD**: `.github/workflows/api-tests.yml` menjalankan `contract-lint` (Redocly), `phpunit` (`--coverage --min=70`), dan `newman` (lewat Stoplight Prism proxy `--errors`) dengan unggahan artefak JUnit XML.

---

## 4. Arsitektur Modular Monolith (Modul 10)

Aplikasi dipertahankan sebagai **Modular Monolith** (satu unit deployment, transaksi ACID lokal) dengan batas modul tegas di `app/Modules/` yang ditegakkan oleh fitness function `tests/Unit/ModuleBoundaryTest.php`.

| Modul / Komponen | Kemampuan Bisnis | Data yang Dimiliki | API Publik (Kontrak / Event) |
| --- | --- | --- | --- |
| `ServiceCatalog` (`app/Modules/ServiceCatalog`) | Katalog layanan & loket pelayanan | `services`, `counters` | `ServiceCatalogContract`, DTO `ServiceSummary`, `CounterSummary` |
| `Queue` (`app/Modules/Queue`) | Pengambilan tiket & pemanggilan antrean FIFO atomik | `tickets`, `ticket_logs` | Event `TicketCalled` (payload primitif) |
| `Notification` (`app/Modules/Notification`) | Pencatatan & pengiriman notifikasi pemanggilan antrean | — (log/queue) | Tidak ada (hanya mendengar event `TicketCalled`) |
| `Identity` (`AuthController`, `User`) | Login, token Sanctum, peran & abilities | `users`, `personal_access_tokens` | `auth:sanctum`, `abilities:`, `Gate::define('manage-services')` |
| `External Adapters` (`app/Services`) | Verifikasi SIAKAD & kalender hari libur nasional | `students`, cache | `HolidayClient`, `MahasiswaApiService` |

### Dokumen & Diagram Arsitektur

- **ADR-001**: [`docs/adr/001-modular-monolith.md`](docs/adr/001-modular-monolith.md)
- **C4 Level 1 (System Context)**: [`docs/architecture/c4-context.mmd`](docs/architecture/c4-context.mmd)
- **C4 Level 2 (Container)**: [`docs/architecture/c4-container.mmd`](docs/architecture/c4-container.mmd)
- **C4 Level 3 (Component / Modul)**: [`docs/architecture/c4-component-modules.mmd`](docs/architecture/c4-component-modules.mmd)
- **Rancangan Alternatif Microservices**: [`docs/architecture/microservices-alternative.mmd`](docs/architecture/microservices-alternative.mmd)
- **Kontrak OpenAPI v1.2.0**: [`docs/openapi.yaml`](docs/openapi.yaml)
