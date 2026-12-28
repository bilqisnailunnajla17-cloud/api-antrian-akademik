# ADR-001: Mempertahankan Arsitektur Modular Monolith untuk Academic Queue API

- **Status**: Diterima (2026-12-28)
- **Pengambil Keputusan**: Kelompok 1 — Pemrograman Web Service (Universitas Harkat Negeri)
- **Cakupan**: Proyek `api-antrian-akademik` (Milestone M5 — Reliability & Performance)

---

## 1. Konteks

Proyek **REST API Sistem Informasi Antrian Pelayanan Akademik** dibangun oleh satu tim kecil (mahasiswa Semester 7) dengan satu jadwal rilis akademik dan cakupan pengguna satu kampus (Universitas Harkat Negeri). Fitur inti mencakup:

- autentikasi & otorisasi berbasis peran (`mahasiswa`, `petugas`, `admin`) menggunakan Laravel Sanctum,
- katalog master data layanan akademik & loket pelayanan,
- pengambilan tiket dan pemanggilan antrean FIFO secara atomik menggunakan `DB::transaction()` + `lockForUpdate()`,
- verifikasi profil mahasiswa & pengecekan hari libur nasional dari API eksternal dengan timeout, retry, cache, dan fallback.

Kebutuhan konsistensi data transaksi antrean sangat tinggi (nomor tiket tidak boleh ganda dan dua loket tidak boleh memanggil tiket yang sama), sementara beban operasional infrastruktur harus rendah.

---

## 2. Opsi yang Dipertimbangkan

1. **Monolith standar tanpa batas internal (kondisi v1.1.0)** — seluruh controller, service, dan model saling mengakses langsung tanpa batas domain.
2. **Modular Monolith di `app/Modules/` dengan kontrak (interface + DTO), event domain, dan fitness function (`ModuleBoundaryTest`)**.
3. **Microservices penuh** — memecah menjadi 4 layanan terpisah (`Identity`, `ServiceCatalog`, `Queue`, `Notification`) lengkap dengan API Gateway, Service Discovery, Database per Service, dan Message Broker (lihat `docs/architecture/microservices-alternative.mmd`).

---

## 3. Matriks Keputusan Pemisahan Service

Setiap driver dinilai dengan skala **0** (tidak ada), **1** (ada tetapi kecil), atau **2** (nyata dan mendesak):

| Driver Pemisahan | Skor (0–2) | Bukti / Alasan |
| --- | :---: | --- |
| Deployment independen | 0 | Satu tim kecil (Hukum Conway), satu jadwal rilis bersama |
| Profil skala berbeda | 0 | Beban satu kampus relatif merata; tidak ada beban ekstrem ribuan kali lipat pada satu modul saja |
| Isolasi kegagalan | 1 | Pengiriman/pencatatan notifikasi pemanggilan antrean tidak boleh menggagalkan transaksi `callNext` |
| Otonomi tim (Conway) | 0 | Satu kelompok berkoordinasi harian pada satu repository |
| Teknologi berbeda | 0 | Seluruh domain memakai PHP 8.3 / Laravel 13 |
| Kepatuhan & keamanan data | 0 | Tidak ada regulasi pemisahan fisik database antar-modul |
| **Total Manfaat Pemisahan** | **1 / 12** | **Sangat rendah** |
| **Kesiapan Operasional** | **Rendah** | CI otomatis sudah ada (M4), tetapi belum ada Kubernetes, service discovery, maupun distributed tracing |

---

## 4. Evaluasi Trade-off Atribut Kualitas

| Atribut Kualitas | Modular Monolith | Microservices | Prioritas Proyek |
| --- | --- | --- | --- |
| Kesederhanaan pengembangan | Tinggi | Rendah | **Tinggi** |
| Kemudahan deployment | Tinggi (1 unit) | Rendah (≥ 4 pipeline) | **Tinggi** |
| Konsistensi data antrean | Tinggi (ACID lokal + `lockForUpdate`) | Rendah–sedang (eventual / Saga) | **Tinggi** |
| Testability | Tinggi (PHPUnit + Newman + Prism) | Sedang (butuh Pact + env terpadu) | **Tinggi** |
| Biaya infrastruktur | Rendah | Tinggi | **Tinggi** |
| Kinerja (latensi) | Tinggi (in-process) | Sedang (hop jaringan) | Sedang |
| Isolasi kegagalan | Sedang (terbantu event + queue) | Tinggi | Sedang |
| Skalabilitas granular | Rendah | Tinggi | Rendah |
| Otonomi tim | Sedang | Tinggi | Rendah |

---

## 5. Keputusan

Memilih **Opsi 2 — Modular Monolith** dengan prinsip *MonolithFirst* (Fowler, 2015):

- Menata batas modul di `app/Modules/` (`ServiceCatalog`, `Queue`, `Notification`) menggunakan **Service Provider** per modul yang didaftarkan di `bootstrap/providers.php`.
- Komunikasi sinkron lintas modul wajib melalui **Kontrak & DTO readonly** (`ServiceCatalogContract`, `ServiceSummary`, `CounterSummary`).
- Komunikasi satu arah ke `Notification` memakai **Event domain primitif** (`TicketCalled`) sehingga `Queue` tidak bergantung pada `Notification`, dan siap dipindahkan ke *queued listener* pada Minggu 12 untuk menyelesaikan satu-satunya driver (isolasi kegagalan).
- Menegakkan batas modul secara otomatis di CI melalui `tests/Unit/ModuleBoundaryTest.php`.

---

## 6. Konsekuensi

**Positif (+):**
- Satu unit deployment, biaya infrastruktur rendah, dan transaksi antrean tetap ACID (`DB::transaction` + `lockForUpdate`).
- Batas domain bersih dan ditegakkan otomatis oleh `ModuleBoundaryTest` di setiap pull request.
- Modul `Notification` sudah decoupled via event sehingga menjadi kandidat termudah jika kelak diekstrak menggunakan pola *Strangler Fig*.

**Negatif (-):**
- Seluruh modul masih diskalakan sebagai satu unit aplikasi.
- Foreign key lintas tabel (`tickets.service_id -> services.id`) masih dipertahankan di database bersama dan harus dilepas pertama kali bila modul kelak dipisah menjadi service tersendiri.

---

## 7. Kondisi Peninjauan Ulang

ADR ini wajib ditinjau ulang apabila:
1. Jumlah tim pengembang tumbuh menjadi lebih dari 2 tim independen dengan siklus rilis berbeda, **atau**
2. Sistem diperluas menjadi multi-kampus sehingga satu modul (misalnya notifikasi real-time atau analitik) membutuhkan skala dan isolasi kegagalan terpisah secara signifikan, **dan** prasyarat operasional (orkestrasi, observability terdistribusi, automated provisioning) telah tersedia.
