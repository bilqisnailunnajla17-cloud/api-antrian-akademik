@extends('layouts.app')

@section('title', 'Portal Sistem Antrean Akademik')
@section('header_subtitle', 'Pilih Portal Akses Sesuai Peran Anda')

@section('content')
<div class="space-y-8">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-harkat-800 via-harkat-700 to-harkat-900 border border-harkat-900 p-7 sm:p-10 shadow-lg">
        <div class="absolute -right-12 -bottom-12 w-80 h-80 bg-beige-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-3xl relative z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-beige-200/15 text-beige-200 border border-beige-200/30 mb-3">
                Sistem Antrean Terpadu &bull; Universitas Harkat Negeri
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                Portal Layanan Antrean Akademik
            </h1>
            <p class="mt-3 text-sm sm:text-base text-beige-200/90 leading-relaxed">
                Silakan pilih portal sesuai hak akses Anda. Mahasiswa, Petugas Loket, dan Admin Akademik masuk dengan akun masing-masing, sedangkan Layar Monitor dapat dibuka langsung untuk ruang tunggu.
            </p>

            @auth
                <div class="mt-6 inline-flex flex-wrap items-center gap-3 bg-harkat-900/80 border border-beige-200/25 rounded-xl px-4 py-3">
                    <span class="text-xs text-beige-200">
                        Anda masuk sebagai <strong class="text-white">{{ auth()->user()->name }}</strong> ({{ auth()->user()->roleLabel() }})
                    </span>
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="px-4 py-1.5 rounded-lg text-xs font-bold bg-beige-200 hover:bg-beige-400 text-harkat-800 transition">
                        Buka Dashboard Anda &rarr;
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Portal Role Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- 1. Mahasiswa -->
        <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-harkat-700 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-beige-500/70 border border-beige-600 flex items-center justify-center text-harkat-700 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-harkat-50 text-harkat-700 border border-harkat-200 mb-2">Login NIM</span>
                <h2 class="text-lg font-bold text-harkat-700">Kios Mahasiswa</h2>
                <p class="mt-2 text-xs text-neutral-600 leading-relaxed">
                    Khusus mahasiswa untuk memilih layanan akademik, mengambil nomor antrean, mencetak struk, dan memantau antrean sendiri.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-beige-400">
                @if(auth()->check() && auth()->user()->isMahasiswa())
                    <a href="{{ route('mahasiswa.dashboard') }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 transition">
                        <span>Buka Kios Mahasiswa</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login', ['role' => 'mahasiswa']) }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 transition">
                        <span>Masuk Mahasiswa</span>
                        <span>&rarr;</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- 2. Petugas Loket -->
        <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-harkat-700 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-beige-500/70 border border-beige-600 flex items-center justify-center text-harkat-700 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z"/></svg>
                </div>
                <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-harkat-50 text-harkat-700 border border-harkat-200 mb-2">Login Petugas</span>
                <h2 class="text-lg font-bold text-harkat-700">Panel Petugas Loket</h2>
                <p class="mt-2 text-xs text-neutral-600 leading-relaxed">
                    Khusus petugas loket untuk memilih meja layanan, memanggil antrean berikutnya dengan suara otomatis, dan panggil ulang.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-beige-400">
                @if(auth()->check() && (auth()->user()->isPetugas() || auth()->user()->isAdmin()))
                    <a href="{{ route('petugas.dashboard') }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 transition">
                        <span>Buka Panel Petugas</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login', ['role' => 'petugas']) }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 transition">
                        <span>Masuk Petugas</span>
                        <span>&rarr;</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- 3. Admin Akademik -->
        <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-harkat-700 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-beige-500/70 border border-beige-600 flex items-center justify-center text-harkat-700 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-harkat-50 text-harkat-700 border border-harkat-200 mb-2">Login Admin</span>
                <h2 class="text-lg font-bold text-harkat-700">Admin Akademik</h2>
                <p class="mt-2 text-xs text-neutral-600 leading-relaxed">
                    Khusus administrator untuk mengelola master layanan akademik (tambah &amp; hapus layanan) serta memantau kinerja antrean.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-beige-400">
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 transition">
                        <span>Buka Dashboard Admin</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 transition">
                        <span>Masuk Admin</span>
                        <span>&rarr;</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- 4. Layar Monitor TV (Publik) -->
        <div class="bg-gradient-to-br from-beige-200 to-white border-2 border-beige-600 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-harkat-700 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-harkat-700 flex items-center justify-center text-beige-200 mb-4 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 mb-2">Akses Publik</span>
                <h2 class="text-lg font-bold text-harkat-700">Layar Monitor TV</h2>
                <p class="mt-2 text-xs text-neutral-600 leading-relaxed">
                    Tampilan layar ruang tunggu tanpa login. Menampilkan nomor antrean yang sedang dipanggil dan daftar antrean menunggu secara otomatis.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-beige-500">
                <a href="{{ route('display') }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-beige-500 hover:bg-harkat-700 text-harkat-800 hover:text-beige-200 border border-beige-600 flex items-center justify-center gap-1.5 transition">
                    <span>Buka Layar Monitor</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Role Access Summary Strip -->
    <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="text-sm font-bold text-harkat-700 uppercase tracking-wider">Ringkasan Hak Akses Sistem</h3>
            <a href="{{ route('api.docs') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-beige-200 hover:bg-harkat-700 text-harkat-800 hover:text-beige-200 border border-beige-600 transition self-start sm:self-auto">
                <span>Buka Dokumentasi REST API (/api-docs)</span>
                <span>&rarr;</span>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 rounded-xl bg-beige-100/80 border border-beige-600/70">
                <p class="font-bold text-harkat-800 mb-1">1. Mahasiswa</p>
                <p class="text-neutral-600">Hanya dapat melihat profil sendiri, memilih layanan, mengambil nomor antrean untuk NIM sendiri, dan memantau status antreannya.</p>
            </div>
            <div class="p-4 rounded-xl bg-beige-100/80 border border-beige-600/70">
                <p class="font-bold text-harkat-800 mb-1">2. Petugas Loket</p>
                <p class="text-neutral-600">Dapat memanggil antrean berikutnya, memanggil ulang nomor antrean, dan memantau antrean aktif harian tanpa akses ubah data layanan.</p>
            </div>
            <div class="p-4 rounded-xl bg-beige-100/80 border border-beige-600/70">
                <p class="font-bold text-harkat-800 mb-1">3. Admin Akademik</p>
                <p class="text-neutral-600">Memiliki kendali penuh mengelola kategori layanan (tambah &amp; hapus), melihat ringkasan antrean, serta dapat mengakses panel petugas.</p>
            </div>
        </div>
    </div>
</div>
@endsection
