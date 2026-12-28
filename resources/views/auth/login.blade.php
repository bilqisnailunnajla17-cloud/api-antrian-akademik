@extends('layouts.app')

@section('title', 'Masuk Sistem Antrean')
@section('header_subtitle', 'Autentikasi Pengguna Berdasarkan Peran')

@section('content')
@php
    $selectedRole = old('login_as', $activeRole ?? 'mahasiswa');
@endphp

<div class="max-w-lg mx-auto">
    <div class="bg-white border border-beige-600/80 rounded-2xl shadow-md overflow-hidden">
        <!-- Card Header -->
        <div class="bg-gradient-to-r from-harkat-800 via-harkat-700 to-harkat-900 px-6 py-6 text-center">
            <span class="inline-block text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-beige-200/15 text-beige-200 border border-beige-200/25 mb-2">
                Universitas Harkat Negeri
            </span>
            <h1 class="text-2xl font-extrabold text-white">Masuk ke Sistem</h1>
            <p class="text-xs text-beige-200/85 mt-1">Pilih peran Anda lalu masukkan kredensial akun</p>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Role Switcher Tabs -->
            <div class="grid grid-cols-3 gap-1.5 bg-beige-200 p-1.5 rounded-xl border border-beige-600">
                <button type="button" onclick="selectLoginRole('mahasiswa')" id="role-tab-mahasiswa" class="role-tab py-2 px-2 rounded-lg text-xs font-bold transition text-center">
                    Mahasiswa
                </button>
                <button type="button" onclick="selectLoginRole('petugas')" id="role-tab-petugas" class="role-tab py-2 px-2 rounded-lg text-xs font-bold transition text-center">
                    Petugas
                </button>
                <button type="button" onclick="selectLoginRole('admin')" id="role-tab-admin" class="role-tab py-2 px-2 rounded-lg text-xs font-bold transition text-center">
                    Admin
                </button>
            </div>

            <!-- Validation Error Alert -->
            @if($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <p class="font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="login_as" id="inputLoginAs" value="{{ $selectedRole }}">

                <div>
                    <label for="identifier" id="labelIdentifier" class="block text-xs font-semibold uppercase tracking-wider text-neutral-600 mb-1.5">
                        NIM Mahasiswa
                    </label>
                    <input
                        type="text"
                        name="identifier"
                        id="identifier"
                        value="{{ old('identifier') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Contoh: 202401001"
                        class="w-full bg-beige-100/70 border border-beige-600 rounded-xl px-4 py-3 text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-harkat-700 text-sm font-mono"
                    />
                    <p id="helperIdentifier" class="mt-1 text-[11px] text-neutral-500">
                        Masukkan NIM Anda yang terdaftar pada sistem akademik.
                    </p>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-neutral-600 mb-1.5">
                        Password
                    </label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full bg-beige-100/70 border border-beige-600 rounded-xl px-4 py-3 text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-harkat-700 text-sm"
                    />
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-neutral-600 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="w-4 h-4 rounded accent-harkat-700 border-beige-600">
                        <span>Ingat sesi login saya</span>
                    </label>
                    <a href="{{ route('portal') }}" class="text-xs font-semibold text-harkat-700 hover:text-harkat-900">
                        &larr; Kembali ke Portal
                    </a>
                </div>

                <button
                    type="submit"
                    id="btnLoginSubmit"
                    class="w-full py-3 rounded-xl text-sm font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 shadow-md shadow-harkat-900/20 transition"
                >
                    Masuk sebagai Mahasiswa
                </button>
            </form>

            <!-- Quick Demo Accounts Helper -->
            <div class="pt-5 border-t border-beige-400">
                <p class="text-[11px] font-bold uppercase tracking-wider text-harkat-700 mb-2.5">
                    Akun Contoh (Klik untuk isi otomatis, password: <span class="font-mono">password</span>)
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemoAccount('mahasiswa', '202401001')" class="p-2.5 rounded-xl bg-beige-100 hover:bg-beige-400 border border-beige-600 text-left transition">
                        <span class="block text-[10px] font-bold uppercase text-harkat-700">Mahasiswa</span>
                        <span class="block text-xs font-mono text-neutral-800 truncate">202401001</span>
                    </button>
                    <button type="button" onclick="fillDemoAccount('petugas', 'petugas@harkatnegeri.ac.id')" class="p-2.5 rounded-xl bg-beige-100 hover:bg-beige-400 border border-beige-600 text-left transition">
                        <span class="block text-[10px] font-bold uppercase text-harkat-700">Petugas</span>
                        <span class="block text-xs font-mono text-neutral-800 truncate">petugas@...</span>
                    </button>
                    <button type="button" onclick="fillDemoAccount('admin', 'admin@harkatnegeri.ac.id')" class="p-2.5 rounded-xl bg-beige-100 hover:bg-beige-400 border border-beige-600 text-left transition">
                        <span class="block text-[10px] font-bold uppercase text-harkat-700">Admin</span>
                        <span class="block text-xs font-mono text-neutral-800 truncate">admin@...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const roleConfig = {
        mahasiswa: {
            label: 'NIM Mahasiswa',
            placeholder: 'Contoh: 202401001',
            helper: 'Masukkan NIM mahasiswa Anda (atau email kampus) yang terdaftar.',
            button: 'Masuk sebagai Mahasiswa'
        },
        petugas: {
            label: 'Email Petugas Loket',
            placeholder: 'Contoh: petugas@harkatnegeri.ac.id',
            helper: 'Gunakan email staf loket yang telah didaftarkan admin.',
            button: 'Masuk sebagai Petugas Loket'
        },
        admin: {
            label: 'Email Admin Akademik',
            placeholder: 'Contoh: admin@harkatnegeri.ac.id',
            helper: 'Khusus akun administrator untuk pengelolaan master layanan.',
            button: 'Masuk sebagai Admin Akademik'
        }
    };

    function selectLoginRole(role) {
        const cfg = roleConfig[role] || roleConfig.mahasiswa;
        document.getElementById('inputLoginAs').value = role;
        document.getElementById('labelIdentifier').textContent = cfg.label;
        document.getElementById('identifier').placeholder = cfg.placeholder;
        document.getElementById('helperIdentifier').textContent = cfg.helper;
        document.getElementById('btnLoginSubmit').textContent = cfg.button;

        document.querySelectorAll('.role-tab').forEach(btn => {
            btn.className = 'role-tab py-2 px-2 rounded-lg text-xs font-bold transition text-center text-harkat-700 hover:bg-beige-400';
        });

        const activeBtn = document.getElementById(`role-tab-${role}`);
        if (activeBtn) {
            activeBtn.className = 'role-tab py-2 px-2 rounded-lg text-xs font-bold transition text-center bg-harkat-700 text-beige-200 shadow-sm';
        }
    }

    function fillDemoAccount(role, identifier) {
        selectLoginRole(role);
        document.getElementById('identifier').value = identifier;
        document.getElementById('password').value = 'password';
    }

    document.addEventListener('DOMContentLoaded', () => {
        selectLoginRole(@json($selectedRole));
    });
</script>
@endpush
