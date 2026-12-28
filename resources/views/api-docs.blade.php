<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dokumentasi REST API v1 — Sistem Antrean Akademik Universitas Harkat Negeri</title>

    <!-- Google Fonts: Poppins + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        harkat: {
                            50: '#fdf2f4',
                            100: '#fae6e9',
                            200: '#f3cfd5',
                            500: '#89233a',
                            600: '#791d30',
                            700: '#681727',
                            800: '#55111c',
                            900: '#460c15',
                        },
                        beige: {
                            100: '#fbf8f2',
                            200: '#f7f2e7',
                            400: '#f3eada',
                            500: '#eadcc5',
                            600: '#dfcbaf',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #dfcbaf; border-radius: 9999px; }
        .dark-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .dark-scrollbar::-webkit-scrollbar-track { background: #0f172a; }
        .dark-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 9999px; }
    </style>
</head>
<body class="bg-beige-100 text-neutral-900 min-h-screen flex flex-col font-sans antialiased selection:bg-harkat-700 selection:text-beige-200">

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed top-5 right-5 z-50 flex flex-col gap-2.5 pointer-events-none"></div>

    <!-- 1. Top Announcement Strip -->
    <div class="bg-harkat-800 text-beige-200 text-xs border-b border-harkat-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-center sm:justify-between gap-2">
            <div class="flex items-center gap-2 text-center sm:text-left">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></span>
                <span class="font-medium">
                    Web Service REST API <strong>v1.0.0</strong> &bull; Kontrak <strong>OpenAPI 3.1.0</strong> &bull; 10 Endpoint Aktif &amp; Teruji Otomatis
                </span>
            </div>
            <a href="{{ route('api.openapi') }}" target="_blank" class="font-semibold text-beige-200 hover:text-white underline decoration-beige-500/60 underline-offset-4 transition">
                Buka OpenAPI JSON &rarr;
            </a>
        </div>
    </div>

    <!-- 2. Sticky Developer Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-beige-600/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 py-3 gap-4">
                <!-- Brand -->
                <a href="{{ route('api.docs') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-harkat-700 text-beige-200 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <span class="block text-base font-extrabold text-harkat-700 leading-tight">Antrean Akademik</span>
                        <span class="block text-[11px] font-medium text-neutral-500">Dokumentasi REST API v1.0.0</span>
                    </div>
                </a>

                <!-- Center Section Scroll Navigation -->
                <nav class="hidden lg:flex items-center gap-1 bg-beige-100 p-1 rounded-xl border border-beige-600/70">
                    <a href="#ringkasan" class="nav-pill px-3.5 py-1.5 rounded-lg text-xs font-semibold text-harkat-800 bg-beige-400 transition">Ringkasan</a>
                    <a href="#kategori" class="nav-pill px-3.5 py-1.5 rounded-lg text-xs font-semibold text-neutral-600 hover:text-harkat-700 hover:bg-beige-200 transition">Kategori</a>
                    <a href="#endpoints" class="nav-pill px-3.5 py-1.5 rounded-lg text-xs font-semibold text-neutral-600 hover:text-harkat-700 hover:bg-beige-200 transition">Endpoint &amp; Try It</a>
                    <a href="#status" class="nav-pill px-3.5 py-1.5 rounded-lg text-xs font-semibold text-neutral-600 hover:text-harkat-700 hover:bg-beige-200 transition">Kode Status</a>
                    <a href="#unduhan" class="nav-pill px-3.5 py-1.5 rounded-lg text-xs font-semibold text-neutral-600 hover:text-harkat-700 hover:bg-beige-200 transition">Unduhan</a>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-2">
                    <a href="{{ route('portal') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-beige-200 text-neutral-700 border border-beige-600 transition">
                        Portal
                    </a>
                    <a href="{{ route('display') }}" class="hidden md:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-beige-200 text-neutral-700 border border-beige-600 transition">
                        Monitor TV
                    </a>
                    <a href="{{ route('api.postman') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Postman</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- 3. Hero Section (#ringkasan) -->
        <section id="ringkasan" class="relative overflow-hidden bg-gradient-to-b from-white via-beige-100 to-beige-100 border-b border-beige-600/60">
            <div class="absolute right-0 top-0 w-96 h-96 bg-harkat-700/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 relative z-10">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-harkat-50 text-harkat-700 border border-harkat-200 mb-4">
                        Portal Pengembang &bull; OpenAPI 3.1.0 Compliant
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-harkat-800 tracking-tight leading-tight">
                        Dokumentasi REST API <span class="text-harkat-700">Antrean Akademik</span>
                    </h1>
                    <p class="mt-4 text-sm sm:text-base text-neutral-600 leading-relaxed">
                        Spesifikasi lengkap endpoint Web Service Laravel untuk layanan Kios Mahasiswa, verifikasi NIM (SIAKAD + fallback lokal), manajemen layanan akademik, dan pemanggilan loket berbasis transaksi atomik (<code class="font-mono text-xs px-1.5 py-0.5 rounded bg-beige-200 text-harkat-800">DB::transaction</code> + <code class="font-mono text-xs px-1.5 py-0.5 rounded bg-beige-200 text-harkat-800">lockForUpdate</code>).
                    </p>
                </div>

                <!-- CTA + Inline Search Bar -->
                <div class="mt-7 flex flex-col md:flex-row items-stretch md:items-center gap-3 max-w-3xl">
                    <a href="#endpoints" class="px-5 py-3 rounded-xl text-xs sm:text-sm font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 shadow-md shadow-harkat-900/15 flex items-center justify-center gap-2 transition flex-shrink-0">
                        <span>Eksplorasi &amp; Uji Endpoint</span>
                        <span>&darr;</span>
                    </a>
                    <div class="relative flex-1 flex items-center">
                        <svg class="w-4 h-4 text-neutral-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input
                            type="text"
                            id="searchEndpointInput"
                            oninput="handleSearchChange()"
                            placeholder="Cari endpoint (/v1/tickets, services, call-next, 409, nim)..."
                            class="w-full bg-white border border-beige-600 rounded-xl pl-10 pr-20 py-3 text-xs sm:text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-harkat-700 shadow-xs"
                        />
                        <button type="button" onclick="scrollToEndpoints()" class="absolute right-2 px-3 py-1.5 rounded-lg text-xs font-bold bg-beige-200 hover:bg-beige-500 text-harkat-800 transition">
                            Cari
                        </button>
                    </div>
                </div>

                <!-- Base URL Pill Box -->
                <div class="mt-5 inline-flex flex-wrap items-center gap-2 bg-white border border-beige-600 rounded-xl px-3.5 py-2 shadow-xs">
                    <span class="px-2 py-0.5 rounded bg-harkat-700 text-beige-200 text-[10px] font-bold uppercase tracking-wider">Base URL</span>
                    <code id="baseUrlText" class="font-mono text-xs sm:text-sm font-semibold text-neutral-800">{{ $baseUrl }}</code>
                    <button type="button" onclick="copyText(document.getElementById('baseUrlText').textContent, 'Base URL disalin!')" class="ml-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-beige-200 hover:bg-beige-500 text-harkat-800 transition">
                        Salin
                    </button>
                </div>

                <!-- 3 KPI Summary Cards -->
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white border border-beige-600/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-harkat-50 border border-harkat-200 flex items-center justify-center text-harkat-700 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500">Total Endpoint Aktif</span>
                            <p class="font-mono text-2xl font-extrabold text-harkat-800">10 <span class="text-xs font-sans font-medium text-neutral-500">/ 4 Modul</span></p>
                        </div>
                    </div>

                    <div class="bg-white border border-beige-600/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-harkat-50 border border-harkat-200 flex items-center justify-center text-harkat-700 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500">Kontrak Spesifikasi</span>
                            <p class="font-mono text-2xl font-extrabold text-harkat-800">v1.0.0 <span class="text-xs font-sans font-medium text-neutral-500">OpenAPI 3.1.0</span></p>
                        </div>
                    </div>

                    <div class="bg-white border border-beige-600/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500">Keamanan Transaksi</span>
                            <p class="font-mono text-2xl font-extrabold text-emerald-700">100% <span class="text-xs font-sans font-medium text-neutral-500">Row-Lock FIFO</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Domain Category Filter Grid (#kategori) -->
        <section id="kategori" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-harkat-700">Modul Layanan</span>
                    <h2 class="text-2xl font-extrabold text-harkat-800 mt-0.5">Pilih Kategori Endpoint Layanan</h2>
                </div>
                <p class="text-xs text-neutral-500">Klik kategori untuk menyaring daftar endpoint di bawah</p>
            </div>

            <div id="categoryFilterGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4"></div>
        </section>

        <!-- 5. Interactive Endpoint Explorer (#endpoints) -->
        <section id="endpoints" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-harkat-800">
                        Daftar Endpoint <span id="endpointCountLabel" class="font-mono text-lg text-harkat-700">(10)</span>
                    </h2>
                    <p class="text-xs text-neutral-600 mt-0.5">Klik kartu endpoint untuk melihat spesifikasi, contoh kode cURL/JS/PHP, atau uji langsung (Try It) ke server aktif.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="expandAllEndpoints()" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-beige-200 text-harkat-800 border border-beige-600 transition">
                        Buka Semua
                    </button>
                    <button type="button" onclick="collapseAllEndpoints()" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-beige-200 text-neutral-700 border border-beige-600 transition">
                        Tutup Semua
                    </button>
                </div>
            </div>

            <!-- 2-Column Master-Detail Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left Sticky Sidebar -->
                <aside class="lg:col-span-3 lg:sticky lg:top-24 bg-white border border-beige-600/80 rounded-2xl p-4 shadow-xs">
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-beige-400">
                        <span class="text-xs font-bold text-harkat-800">Navigasi Cepat</span>
                        <span id="sidebarCountBadge" class="text-[11px] font-mono font-semibold text-neutral-500">10 item</span>
                    </div>
                    <div id="sidebarEndpointList" class="space-y-1.5 max-h-[540px] overflow-y-auto custom-scrollbar pr-1"></div>
                </aside>

                <!-- Right Main Accordion List -->
                <div id="endpointAccordionList" class="lg:col-span-9 space-y-4"></div>
            </div>
        </section>

        <!-- 6. HTTP Status Codes & Header Guide (#status) -->
        <section id="status" class="bg-white border-y border-beige-600/70 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-harkat-700">Standar Respon REST</span>
                    <h2 class="text-2xl font-extrabold text-harkat-800 mt-0.5">Kode Status HTTP &amp; Panduan Header</h2>
                    <p class="text-xs sm:text-sm text-neutral-600 mt-1">Setiap endpoint mengembalikan format JSON konsisten sesuai standar RESTful Laravel.</p>
                </div>

                <!-- 3x2 Status Code Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-beige-100/60 border border-beige-600/80 rounded-2xl p-5">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-2.5 py-0.5 rounded-lg font-mono text-xs font-bold bg-emerald-700 text-white">200</span>
                            <h3 class="text-sm font-bold text-neutral-900">OK — Permintaan Berhasil</h3>
                        </div>
                        <p class="text-xs text-neutral-600 leading-relaxed">Permintaan GET, PATCH, atau pemanggilan antrean (<code class="font-mono">call-next</code>) berhasil diproses dan mengembalikan payload JSON.</p>
                    </div>

                    <div class="bg-beige-100/60 border border-beige-600/80 rounded-2xl p-5">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-2.5 py-0.5 rounded-lg font-mono text-xs font-bold bg-sky-700 text-white">201</span>
                            <h3 class="text-sm font-bold text-neutral-900">Created — Resource Dibuat</h3>
                        </div>
                        <p class="text-xs text-neutral-600 leading-relaxed">Layanan baru (<code class="font-mono">+ header Location</code>) atau tiket antrean mahasiswa berhasil dibuat dan disimpan ke database.</p>
                    </div>

                    <div class="bg-beige-100/60 border border-beige-600/80 rounded-2xl p-5">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-2.5 py-0.5 rounded-lg font-mono text-xs font-bold bg-slate-700 text-white">204</span>
                            <h3 class="text-sm font-bold text-neutral-900">No Content — Dihapus</h3>
                        </div>
                        <p class="text-xs text-neutral-600 leading-relaxed">Operasi <code class="font-mono">DELETE /v1/services/{id}</code> berhasil menghapus data tanpa mengembalikan body JSON.</p>
                    </div>

                    <div class="bg-beige-100/60 border border-beige-600/80 rounded-2xl p-5">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-2.5 py-0.5 rounded-lg font-mono text-xs font-bold bg-amber-600 text-white">404</span>
                            <h3 class="text-sm font-bold text-neutral-900">Not Found — Data Tidak Ada</h3>
                        </div>
                        <p class="text-xs text-neutral-600 leading-relaxed">ID layanan atau NIM mahasiswa tidak ditemukan di API SIAKAD maupun database lokal.</p>
                    </div>

                    <div class="bg-beige-100/60 border border-beige-600/80 rounded-2xl p-5">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-2.5 py-0.5 rounded-lg font-mono text-xs font-bold bg-orange-600 text-white">409</span>
                            <h3 class="text-sm font-bold text-neutral-900">Conflict — Antrean Kosong</h3>
                        </div>
                        <p class="text-xs text-neutral-600 leading-relaxed">Dikembalikan oleh <code class="font-mono">POST /v1/tickets/call-next</code> dengan kode <code class="font-mono">QUEUE_EMPTY</code> saat tidak ada antrean menunggu hari ini.</p>
                    </div>

                    <div class="bg-beige-100/60 border border-beige-600/80 rounded-2xl p-5">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-2.5 py-0.5 rounded-lg font-mono text-xs font-bold bg-rose-700 text-white">422</span>
                            <h3 class="text-sm font-bold text-neutral-900">Unprocessable — Validasi Gagal</h3>
                        </div>
                        <p class="text-xs text-neutral-600 leading-relaxed">Validasi <code class="font-mono">FormRequest</code> gagal (misal kode layanan duplikat, <code class="font-mono">service_id</code> tidak aktif, atau <code class="font-mono">counter_id</code> tidak valid).</p>
                    </div>
                </div>

                <!-- 2-Column Bottom Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Uniform Error JSON Example -->
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-md flex flex-col">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-800">
                            <span class="text-xs font-bold text-beige-400">Contoh Respon Error (HTTP 409 / 422)</span>
                            <button type="button" onclick="copyText(document.getElementById('sampleErrorJson').textContent, 'Contoh JSON error disalin!')" class="text-xs font-semibold text-slate-300 hover:text-white transition">
                                Salin JSON
                            </button>
                        </div>
                        <pre id="sampleErrorJson" class="font-mono text-xs text-emerald-300 overflow-x-auto dark-scrollbar leading-relaxed">{
  "message": "Tidak ada antrean yang menunggu.",
  "code": "QUEUE_EMPTY"
}

/* Contoh HTTP 422 Validasi FormRequest */
{
  "message": "The code has already been taken.",
  "errors": {
    "code": ["The code has already been taken."]
  }
}</pre>
                    </div>

                    <!-- Required Headers & Demo Data -->
                    <div class="bg-beige-100/60 border border-beige-600/80 rounded-2xl p-6 flex flex-col justify-between space-y-5">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-harkat-50 text-harkat-700 border border-harkat-200 mb-3">
                                Panduan Header &amp; Data Pengujian
                            </span>
                            <h3 class="text-lg font-extrabold text-harkat-800">Header Wajib &amp; Data Demo API</h3>
                            <ul class="mt-3 space-y-2.5 text-xs text-neutral-700">
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-700 font-bold mt-0.5">&#10003;</span>
                                    <span>Selalu sertakan header <code class="font-mono font-semibold text-harkat-800 bg-white px-1.5 py-0.5 rounded border border-beige-600">Accept: application/json</code> agar respon error (404, 409, 422) selalu dirender dalam format JSON.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-700 font-bold mt-0.5">&#10003;</span>
                                    <span>Untuk endpoint <code class="font-mono font-semibold">POST</code> dan <code class="font-mono font-semibold">PATCH</code>, tambahkan header <code class="font-mono font-semibold text-harkat-800 bg-white px-1.5 py-0.5 rounded border border-beige-600">Content-Type: application/json</code>.</span>
                                </li>
                            </ul>
                        </div>

                        <div class="bg-beige-200/90 border border-beige-600 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-harkat-700">Data Seeder Siap Uji (Budi Santoso)</span>
                                <span class="block font-mono text-xs font-bold text-neutral-900 mt-0.5">NIM: 202401001 &bull; Service ID: 1 &bull; Counter ID: 1</span>
                            </div>
                            <button type="button" onclick="copyText('202401001', 'NIM demo 202401001 disalin!')" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 transition flex-shrink-0">
                                Salin NIM Demo
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. Developer Artifacts CTA Banner (#unduhan) -->
        <section id="unduhan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-harkat-800 via-harkat-700 to-harkat-900 border border-harkat-900 p-8 sm:p-10 shadow-xl">
                <div class="absolute -right-12 -bottom-12 w-72 h-72 bg-beige-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <span class="inline-block text-[11px] font-bold uppercase tracking-widest text-beige-200/80 mb-2">Artefak Pengembang</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Siap Integrasi dengan Postman &amp; OpenAPI?</h2>
                        <p class="text-xs sm:text-sm text-beige-200/90 mt-2">
                            Unduh koleksi Postman v2.1 siap pakai atau baca spesifikasi kontrak OpenAPI 3.1.0 JSON untuk integrasi aplikasi mobile, kios, atau sistem akademik kampus.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('api.postman') }}" class="px-5 py-3 rounded-xl text-xs font-bold bg-beige-200 hover:bg-beige-400 text-harkat-800 shadow-md transition">
                            Postman Collection (.json)
                        </a>
                        <a href="{{ route('api.openapi') }}" target="_blank" class="px-5 py-3 rounded-xl text-xs font-bold bg-harkat-900 hover:bg-harkat-500 text-beige-200 border border-beige-200/30 transition">
                            OpenAPI 3.1.0 Spec (.json)
                        </a>
                        <a href="{{ route('portal') }}" class="px-5 py-3 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white border border-white/25 transition">
                            Portal Aplikasi &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- 8. Footer -->
    <footer class="bg-harkat-900 text-beige-200/85 border-t-4 border-beige-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-harkat-800">
                <div>
                    <h3 class="text-base font-extrabold text-white">Antrean Akademik API</h3>
                    <p class="text-xs text-beige-200/75 mt-2 leading-relaxed">
                        Portal dokumentasi Web Service REST API v1 untuk layanan antrean akademik terpadu Universitas Harkat Negeri.
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Navigasi Portal</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('portal') }}" class="hover:text-white transition">Portal Utama</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk Mahasiswa / Petugas / Admin</a></li>
                        <li><a href="{{ route('display') }}" class="hover:text-white transition">Layar Monitor Ruang Tunggu</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Status Layanan API</h4>
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-harkat-800 border border-beige-200/20 text-xs font-semibold text-beige-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>REST API Aktif &amp; Terverifikasi</span>
                    </div>
                    <p class="text-[11px] text-beige-200/65 mt-2 font-mono">{{ $baseUrl }}/v1</p>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-beige-200/70">
                <span>&copy; 2026 Sistem Antrean Akademik — Universitas Harkat Negeri.</span>
                <span>Laravel REST API v1.0.0 &bull; OpenAPI 3.1.0</span>
            </div>
        </div>
    </footer>

    <!-- ======================================================== -->
    <!-- INTERACTIVE API DOCUMENTATION ENGINE -->
    <!-- ======================================================== -->
    <script>
        const BASE_URL = @json($baseUrl);

        const CATEGORIES = [
            { id: 'all', label: 'Semua Endpoint', desc: 'Tampilkan seluruh endpoint REST API v1', icon: '⚡' },
            { id: 'services', label: 'Layanan Akademik', desc: 'CRUD master kategori layanan & durasi', icon: '📋' },
            { id: 'tickets', label: 'Tiket & Antrean', desc: 'Ambil tiket, monitoring aktif, panggil FIFO', icon: '🎫' },
            { id: 'mahasiswa', label: 'Data Mahasiswa', desc: 'Verifikasi NIM via SIAKAD & fallback lokal', icon: '🎓' },
            { id: 'counters', label: 'Loket Pelayanan', desc: 'Daftar loket aktif yang sedang beroperasi', icon: '🖥️' },
        ];

        const ENDPOINTS = [
            {
                id: 'services-index',
                category: 'services',
                method: 'GET',
                path: '/v1/services',
                title: 'Daftar Layanan Akademik',
                tags: ['ServiceResource', 'Pagination'],
                description: 'Mengambil daftar seluruh layanan akademik terbaru dengan paginasi 10 item per halaman.',
                note: 'Mengembalikan koleksi melalui ServiceResource lengkap dengan metadata paginasi Laravel (links & meta).',
                params: [
                    { name: 'page', in: 'QUERY', type: 'integer', required: false, default: '1', desc: 'Nomor halaman paginasi (default: 1).' }
                ],
                sampleBody: null,
                responses: [
                    {
                        status: 200,
                        label: '200 OK — Daftar Layanan (Paginasi)',
                        body: {
                            data: [
                                {
                                    id: 1,
                                    code: 'KRS',
                                    name: 'Konsultasi KRS & Akademik',
                                    description: 'Konsultasi kartu rencana studi, persetujuan dosen wali, revisi nilai',
                                    estimated_duration: 15,
                                    is_active: true,
                                    created_at: '2026-12-11T08:00:00.000000Z'
                                }
                            ],
                            links: { first: `${BASE_URL}/v1/services?page=1`, last: `${BASE_URL}/v1/services?page=1`, prev: null, next: null },
                            meta: { current_page: 1, per_page: 10, total: 4 }
                        }
                    }
                ]
            },
            {
                id: 'services-store',
                category: 'services',
                method: 'POST',
                path: '/v1/services',
                title: 'Tambah Layanan Baru',
                tags: ['201 + Location', 'Validation'],
                description: 'Menambahkan kategori layanan akademik baru ke database dan mengembalikan header Location resource baru.',
                note: 'Field code harus unik (maksimal 10 karakter) karena dipakai sebagai awalan nomor tiket antrean (misal BEAS-001).',
                params: [
                    { name: 'code', in: 'BODY', type: 'string', required: true, desc: 'Kode unik layanan (maks 10 karakter, contoh: BEAS).' },
                    { name: 'name', in: 'BODY', type: 'string', required: true, desc: 'Nama lengkap layanan akademik (maks 255 karakter).' },
                    { name: 'description', in: 'BODY', type: 'string', required: false, desc: 'Penjelasan singkat layanan dan berkas yang diperlukan.' },
                    { name: 'estimated_duration', in: 'BODY', type: 'integer', required: false, desc: 'Estimasi durasi pelayanan dalam menit (minimal 1).' },
                    { name: 'is_active', in: 'BODY', type: 'boolean', required: false, desc: 'Status aktif layanan (true/false).' }
                ],
                sampleBody: {
                    code: 'BEAS',
                    name: 'Layanan Beasiswa Akademik',
                    description: 'Verifikasi berkas pendaftaran beasiswa mahasiswa aktif',
                    estimated_duration: 15,
                    is_active: true
                },
                responses: [
                    {
                        status: 201,
                        label: '201 Created — Layanan Dibuat (+ Header Location)',
                        body: {
                            data: {
                                id: 5,
                                code: 'BEAS',
                                name: 'Layanan Beasiswa Akademik',
                                description: 'Verifikasi berkas pendaftaran beasiswa mahasiswa aktif',
                                estimated_duration: 15,
                                is_active: true,
                                created_at: '2026-12-11T08:30:00.000000Z'
                            }
                        }
                    },
                    {
                        status: 422,
                        label: '422 Unprocessable — Validasi Gagal',
                        body: {
                            message: 'The code has already been taken.',
                            errors: {
                                code: ['The code has already been taken.']
                            }
                        }
                    }
                ]
            },
            {
                id: 'services-show',
                category: 'services',
                method: 'GET',
                path: '/v1/services/{id}',
                title: 'Detail 1 Layanan Akademik',
                tags: ['ServiceResource', '404 Handler'],
                description: 'Mengambil informasi detail satu layanan akademik berdasarkan ID.',
                note: 'Menggunakan Service::findOrFail($id); jika ID tidak ditemukan, Laravel otomatis mengembalikan 404 JSON.',
                params: [
                    { name: 'id', in: 'PATH', type: 'integer', required: true, default: '1', desc: 'ID unik layanan akademik.' }
                ],
                sampleBody: null,
                responses: [
                    {
                        status: 200,
                        label: '200 OK — Detail Layanan',
                        body: {
                            data: {
                                id: 1,
                                code: 'KRS',
                                name: 'Konsultasi KRS & Akademik',
                                description: 'Konsultasi kartu rencana studi, persetujuan dosen wali, revisi nilai',
                                estimated_duration: 15,
                                is_active: true,
                                created_at: '2026-12-11T08:00:00.000000Z'
                            }
                        }
                    },
                    {
                        status: 404,
                        label: '404 Not Found — ID Tidak Ditemukan',
                        body: {
                            message: 'No query results for model [App\\Models\\Service] 999'
                        }
                    }
                ]
            },
            {
                id: 'services-update',
                category: 'services',
                method: 'PATCH',
                path: '/v1/services/{id}',
                title: 'Ubah Data Layanan',
                tags: ['Partial Update', 'Validation'],
                description: 'Memperbarui sebagian atau seluruh atribut layanan akademik berdasarkan ID.',
                note: 'Mendukung PATCH maupun PUT. Field bersifat sometimes sehingga Anda cukup mengirim field yang ingin diubah.',
                params: [
                    { name: 'id', in: 'PATH', type: 'integer', required: true, default: '1', desc: 'ID layanan yang akan diubah.' },
                    { name: 'name', in: 'BODY', type: 'string', required: false, desc: 'Nama layanan baru.' },
                    { name: 'estimated_duration', in: 'BODY', type: 'integer', required: false, desc: 'Durasi pelayanan baru dalam menit.' },
                    { name: 'is_active', in: 'BODY', type: 'boolean', required: false, desc: 'Aktifkan/nonaktifkan layanan.' }
                ],
                sampleBody: {
                    name: 'Konsultasi KRS & Akademik',
                    estimated_duration: 15,
                    is_active: true
                },
                responses: [
                    {
                        status: 200,
                        label: '200 OK — Layanan Diperbarui',
                        body: {
                            data: {
                                id: 1,
                                code: 'KRS',
                                name: 'Konsultasi KRS & Akademik',
                                description: 'Konsultasi kartu rencana studi, persetujuan dosen wali, revisi nilai',
                                estimated_duration: 15,
                                is_active: true,
                                created_at: '2026-12-11T08:00:00.000000Z'
                            }
                        }
                    },
                    {
                        status: 404,
                        label: '404 Not Found — ID Tidak Ditemukan',
                        body: { message: 'No query results for model [App\\Models\\Service] 999' }
                    }
                ]
            },
            {
                id: 'services-destroy',
                category: 'services',
                method: 'DELETE',
                path: '/v1/services/{id}',
                title: 'Hapus Layanan Akademik',
                tags: ['204 No Content'],
                description: 'Menghapus data layanan akademik secara permanen berdasarkan ID.',
                note: 'Berhati-hatilah saat menguji endpoint ini pada layanan produksi karena menghapus layanan juga akan memengaruhi tiket terkait (cascade delete).',
                params: [
                    { name: 'id', in: 'PATH', type: 'integer', required: true, default: '999', desc: 'ID layanan yang ingin dihapus (default 999 agar aman saat dicoba).' }
                ],
                sampleBody: null,
                responses: [
                    {
                        status: 204,
                        label: '204 No Content — Berhasil Dihapus',
                        body: null
                    },
                    {
                        status: 404,
                        label: '404 Not Found — ID Tidak Ditemukan',
                        body: { message: 'No query results for model [App\\Models\\Service] 999' }
                    }
                ]
            },
            {
                id: 'tickets-index',
                category: 'tickets',
                method: 'GET',
                path: '/v1/tickets',
                title: 'Monitoring Antrean Aktif Hari Ini',
                tags: ['FIFO Order', 'Eager Load'],
                description: 'Mengambil daftar seluruh tiket antrean aktif hari ini dengan status waiting dan called beserta relasi service dan counter.',
                note: 'Digunakan oleh halaman Layar Monitor TV (/display), Panel Petugas (/petugas), dan ringkasan tiket aktif Mahasiswa (/mahasiswa).',
                params: [],
                sampleBody: null,
                responses: [
                    {
                        status: 200,
                        label: '200 OK — Daftar Antrean Aktif',
                        body: {
                            data: [
                                {
                                    id: 1,
                                    service_id: 1,
                                    counter_id: 1,
                                    ticket_number: 'KRS-001',
                                    student_nim: '202401001',
                                    status: 'called',
                                    created_at: '2026-12-11T08:10:00.000000Z',
                                    service: { id: 1, code: 'KRS', name: 'Konsultasi KRS & Akademik', estimated_duration: 15 },
                                    counter: { id: 1, counter_number: '1', name: 'Loket 1 - Pelayanan Akademik', status: 'open' }
                                }
                            ]
                        }
                    }
                ]
            },
            {
                id: 'tickets-store',
                category: 'tickets',
                method: 'POST',
                path: '/v1/tickets',
                title: 'Ambil Tiket Antrean Mahasiswa',
                tags: ['TakeTicketRequest', 'DB::transaction', 'lockForUpdate'],
                description: 'Menerbitkan nomor tiket antrean baru secara atomik dengan format KODE-NNN (misal KRS-001) dan mencatat log pembuatan tiket.',
                note: 'TicketQueueService::take() mengunci baris services dengan lockForUpdate() agar nomor tiket tidak pernah bentrok meski diakses bersamaan.',
                params: [
                    { name: 'service_id', in: 'BODY', type: 'integer', required: true, desc: 'ID layanan aktif (wajib ada di tabel services).' },
                    { name: 'student_nim', in: 'BODY', type: 'string', required: true, desc: 'NIM mahasiswa pengambil antrean (maks 30 karakter).' }
                ],
                sampleBody: {
                    service_id: 1,
                    student_nim: '202401001'
                },
                responses: [
                    {
                        status: 201,
                        label: '201 Created — Tiket Diterbitkan',
                        body: {
                            data: {
                                id: 1,
                                service_id: 1,
                                counter_id: null,
                                student_nim: '202401001',
                                ticket_number: 'KRS-001',
                                status: 'waiting',
                                service: { id: 1, code: 'KRS', name: 'Konsultasi KRS & Akademik', estimated_duration: 15 },
                                counter: null
                            }
                        }
                    },
                    {
                        status: 422,
                        label: '422 Unprocessable — Validasi / Layanan Nonaktif',
                        body: {
                            message: 'Layanan tidak ditemukan atau sedang tidak aktif.',
                            errors: {
                                service_id: ['Layanan tidak ditemukan atau sedang tidak aktif.']
                            }
                        }
                    }
                ]
            },
            {
                id: 'tickets-call-next',
                category: 'tickets',
                method: 'POST',
                path: '/v1/tickets/call-next',
                title: 'Panggil Antrean Berikutnya (Petugas)',
                tags: ['CallNextTicketRequest', 'DB::transaction', '409 QUEUE_EMPTY'],
                description: 'Memanggil satu tiket berstatus waiting paling awal hari ini (FIFO), mengubah statusnya menjadi called, dan menautkannya ke loket pemanggil.',
                note: 'Menggunakan lockForUpdate() pada loket dan tiket agar dua petugas loket tidak pernah memanggil nomor antrean yang sama.',
                params: [
                    { name: 'counter_id', in: 'BODY', type: 'integer', required: true, desc: 'ID loket aktif (status open/active di tabel counters).' },
                    { name: 'officer_name', in: 'BODY', type: 'string', required: true, desc: 'Nama petugas loket yang memanggil (maks 120 karakter).' }
                ],
                sampleBody: {
                    counter_id: 1,
                    officer_name: 'Petugas Loket 1'
                },
                responses: [
                    {
                        status: 200,
                        label: '200 OK — Antrean Berhasil Dipanggil',
                        body: {
                            data: {
                                id: 1,
                                service_id: 1,
                                counter_id: 1,
                                student_nim: '202401001',
                                ticket_number: 'KRS-001',
                                status: 'called',
                                service: { id: 1, code: 'KRS', name: 'Konsultasi KRS & Akademik' },
                                counter: { id: 1, counter_number: '1', name: 'Loket 1 - Pelayanan Akademik', status: 'open' }
                            }
                        }
                    },
                    {
                        status: 409,
                        label: '409 Conflict — Antrean Kosong (QUEUE_EMPTY)',
                        body: {
                            message: 'Tidak ada antrean yang menunggu.',
                            code: 'QUEUE_EMPTY'
                        }
                    },
                    {
                        status: 422,
                        label: '422 Unprocessable — Loket Tidak Aktif / Validasi Gagal',
                        body: {
                            message: 'Loket tidak ditemukan atau sedang tidak aktif.',
                            errors: {
                                counter_id: ['Loket tidak ditemukan atau sedang tidak aktif.']
                            }
                        }
                    }
                ]
            },
            {
                id: 'mahasiswa-show',
                category: 'mahasiswa',
                method: 'GET',
                path: '/v1/mahasiswa/{nim}',
                title: 'Verifikasi Profil Mahasiswa via NIM',
                tags: ['External API + Fallback DB'],
                description: 'Mencari data mahasiswa berdasarkan NIM melalui API eksternal SIAKAD, dengan mekanisme fallback otomatis ke tabel students lokal jika server eksternal tidak dapat dijangkau.',
                note: 'Field source pada respons JSON menandakan asal data: "api" (SIAKAD eksternal) atau "database" (fallback database lokal).',
                params: [
                    { name: 'nim', in: 'PATH', type: 'string', required: true, default: '202401001', desc: 'Nomor Induk Mahasiswa (contoh seeder: 202401001).' }
                ],
                sampleBody: null,
                responses: [
                    {
                        status: 200,
                        label: '200 OK — Data Mahasiswa Ditemukan',
                        body: {
                            success: true,
                            message: 'Data mahasiswa ditemukan',
                            source: 'database',
                            data: {
                                id: 1,
                                nim: '202401001',
                                nama: 'Budi Santoso',
                                prodi: 'Teknik Informatika',
                                status: 'Aktif'
                            }
                        }
                    },
                    {
                        status: 404,
                        label: '404 Not Found — Mahasiswa Tidak Ditemukan',
                        body: {
                            success: false,
                            message: 'Mahasiswa tidak ditemukan',
                            data: null
                        }
                    }
                ]
            },
            {
                id: 'counters-index',
                category: 'counters',
                method: 'GET',
                path: '/v1/counters',
                title: 'Daftar Loket Pelayanan Aktif',
                tags: ['Open / Active Counters'],
                description: 'Mengambil daftar seluruh loket pelayanan yang berstatus open atau active untuk pilihan dropdown pada Panel Petugas.',
                note: 'Hanya loket yang aktif/terbuka yang dapat menerima permintaan pemanggilan antrean pada endpoint /v1/tickets/call-next.',
                params: [],
                sampleBody: null,
                responses: [
                    {
                        status: 200,
                        label: '200 OK — Daftar Loket Aktif',
                        body: {
                            data: [
                                { id: 1, counter_number: '1', name: 'Loket 1 - Pelayanan Akademik', status: 'open' },
                                { id: 2, counter_number: '2', name: 'Loket 2 - Layanan Administrasi & Surat', status: 'open' },
                                { id: 3, counter_number: '3', name: 'Loket 3 - Legalisir & Kemahasiswaan', status: 'open' }
                            ]
                        }
                    }
                ]
            }
        ];

        const docsState = {
            category: 'all',
            search: '',
            expandedIds: new Set(['services-index', 'tickets-store']),
            tabModes: {},      // endpointId -> 'spec' | 'try'
            codeLangs: {},     // endpointId -> 'curl' | 'js' | 'php'
            respTabs: {},      // endpointId -> index
            liveResults: {}    // endpointId -> { status, ms, bodyText, ok }
        };

        document.addEventListener('DOMContentLoaded', () => {
            renderAll();
        });

        function getMethodColor(method) {
            return {
                GET: 'bg-emerald-700 text-white',
                POST: 'bg-sky-700 text-white',
                PATCH: 'bg-amber-600 text-white',
                PUT: 'bg-amber-600 text-white',
                DELETE: 'bg-rose-700 text-white'
            }[method] || 'bg-slate-700 text-white';
        }

        function getFilteredEndpoints() {
            const q = docsState.search.trim().toLowerCase();
            return ENDPOINTS.filter(ep => {
                const matchCat = docsState.category === 'all' || ep.category === docsState.category;
                if (!matchCat) return false;
                if (!q) return true;
                const haystack = [
                    ep.method,
                    ep.path,
                    ep.title,
                    ep.description,
                    ...ep.tags,
                    ...ep.responses.map(r => String(r.status))
                ].join(' ').toLowerCase();
                return haystack.includes(q);
            });
        }

        function renderAll() {
            renderCategoryGrid();
            renderEndpointExplorer();
        }

        function renderCategoryGrid() {
            const grid = document.getElementById('categoryFilterGrid');
            if (!grid) return;

            grid.innerHTML = CATEGORIES.map(cat => {
                const count = cat.id === 'all' ? ENDPOINTS.length : ENDPOINTS.filter(e => e.category === cat.id).length;
                const isActive = docsState.category === cat.id;
                return `
                    <button
                        type="button"
                        onclick="selectCategory('${cat.id}')"
                        class="text-left rounded-2xl p-4 border transition-all duration-200 ${
                            isActive
                                ? 'bg-harkat-700 text-white border-harkat-900 shadow-md'
                                : 'bg-white text-neutral-900 border-beige-600/80 hover:border-harkat-500 hover:bg-beige-200/50 shadow-xs'
                        }"
                    >
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-lg">${cat.icon}</span>
                            <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-full ${
                                isActive ? 'bg-beige-200 text-harkat-800' : 'bg-beige-200 text-harkat-700 border border-beige-600'
                            }">${count}</span>
                        </div>
                        <h3 class="text-sm font-bold ${isActive ? 'text-white' : 'text-harkat-800'}">${escapeHtml(cat.label)}</h3>
                        <p class="text-[11px] mt-1 ${isActive ? 'text-beige-200/90' : 'text-neutral-500'} line-clamp-2">${escapeHtml(cat.desc)}</p>
                    </button>
                `;
            }).join('');
        }

        function selectCategory(categoryId) {
            docsState.category = categoryId;
            renderAll();
        }

        function handleSearchChange() {
            docsState.search = document.getElementById('searchEndpointInput').value;
            renderEndpointExplorer();
        }

        function scrollToEndpoints() {
            document.getElementById('endpoints')?.scrollIntoView({ behavior: 'smooth' });
        }

        function expandAllEndpoints() {
            getFilteredEndpoints().forEach(ep => docsState.expandedIds.add(ep.id));
            renderEndpointExplorer();
        }

        function collapseAllEndpoints() {
            docsState.expandedIds.clear();
            renderEndpointExplorer();
        }

        function toggleEndpoint(id) {
            if (docsState.expandedIds.has(id)) {
                docsState.expandedIds.delete(id);
            } else {
                docsState.expandedIds.add(id);
            }
            renderEndpointExplorer();
        }

        function jumpToEndpoint(id) {
            docsState.expandedIds.add(id);
            renderEndpointExplorer();
            setTimeout(() => {
                document.getElementById(`ep-card-${id}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 30);
        }

        function setEndpointMode(id, mode) {
            docsState.tabModes[id] = mode;
            renderEndpointExplorer();
        }

        function setCodeLang(id, lang) {
            docsState.codeLangs[id] = lang;
            renderEndpointExplorer();
        }

        function setRespTab(id, idx) {
            docsState.respTabs[id] = idx;
            renderEndpointExplorer();
        }

        function buildSampleUrl(ep) {
            let path = ep.path;
            const queryParts = [];
            ep.params.forEach(p => {
                if (p.in === 'PATH') {
                    path = path.replace(`{${p.name}}`, p.default || '1');
                } else if (p.in === 'QUERY' && p.default) {
                    queryParts.push(`${encodeURIComponent(p.name)}=${encodeURIComponent(p.default)}`);
                }
            });
            return `${BASE_URL}${path}${queryParts.length ? '?' + queryParts.join('&') : ''}`;
        }

        function generateSnippet(ep, lang) {
            const url = buildSampleUrl(ep);
            const hasBody = ep.sampleBody !== null;
            const jsonStr = hasBody ? JSON.stringify(ep.sampleBody, null, 2) : '';

            if (lang === 'js') {
                return hasBody
                    ? `const response = await fetch('${url}', {\n  method: '${ep.method}',\n  headers: {\n    'Accept': 'application/json',\n    'Content-Type': 'application/json',\n  },\n  body: JSON.stringify(${jsonStr})\n});\nconst data = await response.json();\nconsole.log(data);`
                    : `const response = await fetch('${url}', {\n  method: '${ep.method}',\n  headers: { 'Accept': 'application/json' }\n});\n${ep.method === 'DELETE' ? "console.log('Status:', response.status);" : 'const data = await response.json();\nconsole.log(data);'}`;
            }

            if (lang === 'php') {
                const lower = ep.method.toLowerCase();
                return hasBody
                    ? `use Illuminate\\Support\\Facades\\Http;\n\n$response = Http::acceptJson()->${lower}('${url}', ${jsonStr.replace(/\{/g, '[').replace(/\}/g, ']').replace(/"([^"]+)":/g, "'$1' =>")});\n\n$data = $response->json();`
                    : `use Illuminate\\Support\\Facades\\Http;\n\n$response = Http::acceptJson()->${lower}('${url}');\n$data = $response->json();`;
            }

            // Default: cURL
            if (hasBody) {
                return `curl -X ${ep.method} "${url}" \\\n  -H "Accept: application/json" \\\n  -H "Content-Type: application/json" \\\n  -d '${JSON.stringify(ep.sampleBody)}'`;
            }
            return `curl -X ${ep.method} "${url}" \\\n  -H "Accept: application/json"`;
        }

        function renderEndpointExplorer() {
            const filtered = getFilteredEndpoints();
            document.getElementById('endpointCountLabel').textContent = `(${filtered.length})`;
            document.getElementById('sidebarCountBadge').textContent = `${filtered.length} item`;

            // Render Sidebar
            const sidebar = document.getElementById('sidebarEndpointList');
            if (filtered.length === 0) {
                sidebar.innerHTML = `<p class="text-xs text-neutral-500 py-4 text-center">Tidak ada endpoint cocok.</p>`;
            } else {
                sidebar.innerHTML = filtered.map(ep => {
                    const isOpen = docsState.expandedIds.has(ep.id);
                    return `
                        <button
                            type="button"
                            onclick="jumpToEndpoint('${ep.id}')"
                            class="w-full text-left px-2.5 py-2 rounded-xl flex items-center gap-2 transition ${
                                isOpen
                                    ? 'bg-harkat-50 border border-harkat-200 text-harkat-800 font-semibold'
                                    : 'hover:bg-beige-100 text-neutral-700 border border-transparent'
                            }"
                        >
                            <span class="w-12 text-center py-0.5 rounded text-[9px] font-mono font-bold flex-shrink-0 ${getMethodColor(ep.method)}">${ep.method}</span>
                            <span class="font-mono text-[11px] truncate">${escapeHtml(ep.path)}</span>
                        </button>
                    `;
                }).join('');
            }

            // Render Accordions
            const container = document.getElementById('endpointAccordionList');
            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="bg-white border border-beige-600/80 rounded-2xl p-10 text-center">
                        <p class="text-sm font-bold text-harkat-800">Endpoint tidak ditemukan</p>
                        <p class="text-xs text-neutral-500 mt-1">Coba kata kunci lain atau pilih kategori "Semua Endpoint".</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = filtered.map(ep => {
                const isOpen = docsState.expandedIds.has(ep.id);
                const mode = docsState.tabModes[ep.id] || 'spec';
                const lang = docsState.codeLangs[ep.id] || 'curl';
                const respIdx = docsState.respTabs[ep.id] || 0;
                const activeResp = ep.responses[respIdx] || ep.responses[0];
                const snippet = generateSnippet(ep, lang);

                return `
                    <div id="ep-card-${ep.id}" class="bg-white border ${isOpen ? 'border-harkat-700/50 shadow-md' : 'border-beige-600/80 shadow-xs hover:border-harkat-500/50'} rounded-2xl overflow-hidden transition scroll-mt-24">
                        <!-- Accordion Header -->
                        <button
                            type="button"
                            onclick="toggleEndpoint('${ep.id}')"
                            class="w-full px-5 py-4 flex flex-wrap items-center justify-between gap-3 text-left ${isOpen ? 'bg-beige-100/80 border-b border-beige-500' : 'hover:bg-beige-100/40'} transition"
                        >
                            <div class="flex flex-wrap items-center gap-3 min-w-0">
                                <span class="w-16 text-center py-1 rounded-lg font-mono text-xs font-bold flex-shrink-0 ${getMethodColor(ep.method)}">${ep.method}</span>
                                <code class="font-mono text-xs sm:text-sm font-bold text-harkat-800">${escapeHtml(ep.path)}</code>
                                <span class="text-xs sm:text-sm text-neutral-600 font-medium">&mdash; ${escapeHtml(ep.title)}</span>
                            </div>
                            <div class="flex items-center gap-2 ml-auto">
                                <div class="hidden sm:flex flex-wrap gap-1.5">
                                    ${ep.tags.map(tag => `<span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-beige-200 text-harkat-800 border border-beige-600">${escapeHtml(tag)}</span>`).join('')}
                                </div>
                                <svg class="w-4 h-4 text-harkat-700 transition-transform duration-200 ${isOpen ? 'rotate-180' : ''}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </button>

                        ${isOpen ? `
                            <div class="p-5 sm:p-6 space-y-5">
                                <!-- Top Row: Description & Mode Switcher -->
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <p class="text-xs sm:text-sm text-neutral-700 leading-relaxed max-w-2xl">${escapeHtml(ep.description)}</p>
                                    <div class="inline-flex bg-beige-200 p-1 rounded-xl border border-beige-600 flex-shrink-0 self-start">
                                        <button type="button" onclick="setEndpointMode('${ep.id}', 'spec')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition ${mode === 'spec' ? 'bg-harkat-700 text-beige-200 shadow-xs' : 'text-harkat-800 hover:bg-beige-400'}">
                                            Spesifikasi &amp; Contoh
                                        </button>
                                        <button type="button" onclick="setEndpointMode('${ep.id}', 'try')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition ${mode === 'try' ? 'bg-harkat-700 text-beige-200 shadow-xs' : 'text-harkat-800 hover:bg-beige-400'}">
                                            Coba Langsung (Try It)
                                        </button>
                                    </div>
                                </div>

                                <!-- Info Callout Banner -->
                                <div class="p-3.5 rounded-xl bg-harkat-50/70 border border-harkat-200 text-xs text-harkat-900 flex items-start gap-2.5">
                                    <span class="font-bold text-harkat-700 flex-shrink-0">&#9432;</span>
                                    <span>${escapeHtml(ep.note)}</span>
                                </div>

                                ${mode === 'spec' ? renderSpecMode(ep, lang, snippet, respIdx, activeResp) : renderTryMode(ep)}
                            </div>
                        ` : ''}
                    </div>
                `;
            }).join('');
        }

        function renderSpecMode(ep, lang, snippet, respIdx, activeResp) {
            const paramsTable = ep.params.length > 0 ? `
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-harkat-800 mb-2.5">Parameter Request</h4>
                    <div class="overflow-x-auto border border-beige-600/80 rounded-xl">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-beige-200/80 text-harkat-800 uppercase font-semibold border-b border-beige-600">
                                <tr>
                                    <th class="px-4 py-2.5">Nama</th>
                                    <th class="px-4 py-2.5">Lokasi</th>
                                    <th class="px-4 py-2.5">Tipe</th>
                                    <th class="px-4 py-2.5">Status</th>
                                    <th class="px-4 py-2.5">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-beige-400">
                                ${ep.params.map(p => `
                                    <tr>
                                        <td class="px-4 py-2.5 font-mono font-bold text-harkat-700">${escapeHtml(p.name)}</td>
                                        <td class="px-4 py-2.5 font-mono text-[11px] text-neutral-600">${escapeHtml(p.in)}</td>
                                        <td class="px-4 py-2.5 font-mono text-[11px] text-neutral-600">${escapeHtml(p.type)}</td>
                                        <td class="px-4 py-2.5">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold ${p.required ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-neutral-100 text-neutral-600 border border-neutral-200'}">
                                                ${p.required ? 'WAJIB' : 'Opsional'}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2.5 text-neutral-600">${escapeHtml(p.desc)}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            ` : '';

            const respJson = activeResp.body === null
                ? '// 204 No Content (tidak mengembalikan body)'
                : JSON.stringify(activeResp.body, null, 2);

            return `
                ${paramsTable}

                <!-- 2-Column Dark Code & Response Split -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                    <!-- Left: Request Snippet -->
                    <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-slate-800">
                                <div class="flex items-center gap-1">
                                    ${['curl', 'js', 'php'].map(l => `
                                        <button type="button" onclick="setCodeLang('${ep.id}', '${l}')" class="px-2.5 py-1 rounded-md font-mono text-[10px] font-bold uppercase transition ${lang === l ? 'bg-harkat-700 text-beige-200' : 'text-slate-400 hover:text-white'}">
                                            ${l === 'js' ? 'JAVASCRIPT' : l.toUpperCase()}
                                        </button>
                                    `).join('')}
                                </div>
                                <button type="button" onclick="copySnippet('${ep.id}', '${lang}')" class="text-[11px] font-semibold text-slate-300 hover:text-white transition">Salin</button>
                            </div>
                            <pre class="font-mono text-xs text-slate-100 overflow-x-auto dark-scrollbar leading-relaxed">${escapeHtml(snippet)}</pre>
                        </div>

                        ${ep.sampleBody ? `
                            <div class="pt-3 border-t border-slate-800">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-beige-400">Contoh Request JSON</span>
                                    <button type="button" onclick="copyPayload('${ep.id}')" class="text-[11px] font-semibold text-slate-300 hover:text-white transition">Salin Payload</button>
                                </div>
                                <pre class="font-mono text-xs text-amber-200 overflow-x-auto dark-scrollbar leading-relaxed">${escapeHtml(JSON.stringify(ep.sampleBody, null, 2))}</pre>
                            </div>
                        ` : ''}
                    </div>

                    <!-- Right: Response Examples -->
                    <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 flex flex-col">
                        <div class="flex items-center justify-between pb-2.5 mb-2 border-b border-slate-800">
                            <div class="flex flex-wrap items-center gap-1">
                                ${ep.responses.map((r, idx) => `
                                    <button type="button" onclick="setRespTab('${ep.id}', ${idx})" class="px-2.5 py-1 rounded-md font-mono text-[10px] font-bold transition ${respIdx === idx ? 'bg-emerald-700 text-white' : 'text-slate-400 hover:text-white'}">
                                        HTTP ${r.status}
                                    </button>
                                `).join('')}
                            </div>
                            <button type="button" onclick="copyResponse('${ep.id}', ${respIdx})" class="text-[11px] font-semibold text-slate-300 hover:text-white transition">Salin</button>
                        </div>
                        <span class="text-[11px] font-semibold text-beige-400 mb-2">${escapeHtml(activeResp.label)}</span>
                        <pre class="font-mono text-xs text-emerald-300 overflow-x-auto dark-scrollbar leading-relaxed flex-grow">${escapeHtml(respJson)}</pre>
                    </div>
                </div>
            `;
        }

        function renderTryMode(ep) {
            const urlParams = ep.params.filter(p => p.in === 'PATH' || p.in === 'QUERY');
            const live = docsState.liveResults[ep.id];
            const initialUrl = buildSampleUrl(ep);

            return `
                <div class="bg-beige-100/70 border border-beige-600 rounded-2xl p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold text-harkat-800 block">Simulasi Permintaan Langsung ke Server API</span>
                            <div class="mt-1 flex items-center gap-1.5 text-xs">
                                <span class="text-neutral-500">Target URL:</span>
                                <code id="try-url-${ep.id}" class="font-mono font-semibold text-harkat-700 break-all">${escapeHtml(initialUrl)}</code>
                            </div>
                        </div>
                        <button
                            type="button"
                            id="try-btn-${ep.id}"
                            onclick="sendLiveRequest('${ep.id}')"
                            class="px-5 py-2.5 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 shadow-sm transition flex items-center justify-center gap-2 flex-shrink-0"
                        >
                            <span>Kirim Request Live</span>
                        </button>
                    </div>

                    ${urlParams.length > 0 ? `
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            ${urlParams.map(p => `
                                <div>
                                    <label class="block text-[11px] font-bold text-neutral-700 mb-1">
                                        ${escapeHtml(p.name)} <span class="font-mono text-harkat-700">(${escapeHtml(p.in)})</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="try-param-${ep.id}-${p.name}"
                                        value="${escapeHtml(p.default || '')}"
                                        oninput="updateLiveUrlPreview('${ep.id}')"
                                        class="w-full bg-white border border-beige-600 rounded-xl px-3.5 py-2 font-mono text-xs text-neutral-900 focus:outline-none focus:ring-2 focus:ring-harkat-700"
                                    />
                                </div>
                            `).join('')}
                        </div>
                    ` : ''}

                    ${ep.sampleBody ? `
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-[11px] font-bold text-neutral-700">Request Body (JSON)</label>
                                <button type="button" onclick="resetTryBody('${ep.id}')" class="text-[11px] font-semibold text-harkat-700 hover:text-harkat-900">
                                    Reset ke Contoh Awal
                                </button>
                            </div>
                            <textarea
                                id="try-body-${ep.id}"
                                rows="6"
                                class="w-full bg-white border border-beige-600 rounded-xl p-3.5 font-mono text-xs text-neutral-900 focus:outline-none focus:ring-2 focus:ring-harkat-700"
                            >${escapeHtml(JSON.stringify(ep.sampleBody, null, 2))}</textarea>
                        </div>
                    ` : ''}

                    ${live ? `
                        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-800">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded font-mono text-[11px] font-bold ${live.ok ? 'bg-emerald-700 text-white' : 'bg-rose-700 text-white'}">
                                        HTTP ${live.status}
                                    </span>
                                    <span class="font-mono text-[11px] text-slate-400">${live.ms} ms</span>
                                </div>
                                <button type="button" onclick="copyLiveOutput('${ep.id}')" class="text-[11px] font-semibold text-slate-300 hover:text-white transition">
                                    Salin Output
                                </button>
                            </div>
                            <pre class="font-mono text-xs text-emerald-300 overflow-x-auto dark-scrollbar max-h-80 leading-relaxed">${escapeHtml(live.bodyText)}</pre>
                        </div>
                    ` : ''}
                </div>
            `;
        }

        function computeLiveUrl(ep) {
            let path = ep.path;
            const queryParts = [];
            ep.params.forEach(p => {
                const input = document.getElementById(`try-param-${ep.id}-${p.name}`);
                const val = input ? input.value.trim() : (p.default || '');
                if (p.in === 'PATH') {
                    path = path.replace(`{${p.name}}`, encodeURIComponent(val || '1'));
                } else if (p.in === 'QUERY' && val) {
                    queryParts.push(`${encodeURIComponent(p.name)}=${encodeURIComponent(val)}`);
                }
            });
            return `${BASE_URL}${path}${queryParts.length ? '?' + queryParts.join('&') : ''}`;
        }

        function updateLiveUrlPreview(id) {
            const ep = ENDPOINTS.find(item => item.id === id);
            const targetEl = document.getElementById(`try-url-${id}`);
            if (ep && targetEl) {
                targetEl.textContent = computeLiveUrl(ep);
            }
        }

        function resetTryBody(id) {
            const ep = ENDPOINTS.find(item => item.id === id);
            const textarea = document.getElementById(`try-body-${id}`);
            if (ep && textarea && ep.sampleBody) {
                textarea.value = JSON.stringify(ep.sampleBody, null, 2);
                showToast('Payload JSON dikembalikan ke contoh awal.', 'info');
            }
        }

        async function sendLiveRequest(id) {
            const ep = ENDPOINTS.find(item => item.id === id);
            if (!ep) return;

            const url = computeLiveUrl(ep);
            const btn = document.getElementById(`try-btn-${id}`);
            const bodyTextarea = document.getElementById(`try-body-${id}`);

            const options = {
                method: ep.method,
                headers: { 'Accept': 'application/json' }
            };

            if (ep.sampleBody !== null && bodyTextarea) {
                try {
                    const parsed = JSON.parse(bodyTextarea.value);
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify(parsed);
                } catch (e) {
                    showToast('Format JSON pada Request Body tidak valid!', 'error');
                    return;
                }
            }

            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Mengirim Request...';
            }

            const started = performance.now();
            try {
                const response = await fetch(url, options);
                const elapsed = Math.round(performance.now() - started);
                const rawText = await response.text();
                let formatted = rawText;

                if (response.status === 204 || rawText === '') {
                    formatted = '// 204 No Content (Operasi berhasil tanpa body respons)';
                } else {
                    try {
                        formatted = JSON.stringify(JSON.parse(rawText), null, 2);
                    } catch (_) {
                        formatted = rawText;
                    }
                }

                docsState.liveResults[id] = {
                    status: response.status,
                    ms: elapsed,
                    ok: response.ok,
                    bodyText: formatted
                };
                showToast(`Request selesai — HTTP ${response.status} (${elapsed} ms)`, response.ok ? 'success' : 'warning');
            } catch (err) {
                docsState.liveResults[id] = {
                    status: 'ERR',
                    ms: Math.round(performance.now() - started),
                    ok: false,
                    bodyText: `Gagal menghubungi server: ${err.message}`
                };
                showToast('Gagal menghubungi server API.', 'error');
            } finally {
                renderEndpointExplorer();
            }
        }

        function copySnippet(id, lang) {
            const ep = ENDPOINTS.find(item => item.id === id);
            if (ep) copyText(generateSnippet(ep, lang), `Kode ${lang.toUpperCase()} disalin!`);
        }

        function copyPayload(id) {
            const ep = ENDPOINTS.find(item => item.id === id);
            if (ep && ep.sampleBody) copyText(JSON.stringify(ep.sampleBody, null, 2), 'Payload JSON disalin!');
        }

        function copyResponse(id, respIdx) {
            const ep = ENDPOINTS.find(item => item.id === id);
            const resp = ep?.responses[respIdx];
            if (resp) {
                const text = resp.body === null ? '' : JSON.stringify(resp.body, null, 2);
                copyText(text, `Contoh respon HTTP ${resp.status} disalin!`);
            }
        }

        function copyLiveOutput(id) {
            const live = docsState.liveResults[id];
            if (live) copyText(live.bodyText, 'Output respons live disalin!');
        }

        function copyText(text, successMsg = 'Berhasil disalin!') {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => showToast(successMsg, 'success')).catch(() => showToast('Gagal menyalin teks.', 'error'));
            } else {
                const el = document.createElement('textarea');
                el.value = text;
                document.body.appendChild(el);
                el.select();
                document.execCommand('copy');
                el.remove();
                showToast(successMsg, 'success');
            }
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const colors = {
                success: 'bg-emerald-700 text-white border-emerald-800',
                error: 'bg-rose-700 text-white border-rose-800',
                warning: 'bg-amber-600 text-white border-amber-700',
                info: 'bg-harkat-700 text-beige-200 border-harkat-900',
            }[type] || 'bg-harkat-800 text-beige-200 border-harkat-900';

            const toast = document.createElement('div');
            toast.className = `${colors} border px-4 py-2.5 rounded-xl shadow-xl text-xs font-semibold pointer-events-auto transition-all duration-300`;
            toast.textContent = message;
            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-1');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    </script>
</body>
</html>
