@extends('layouts.app')

@section('title', 'Akses Ditolak')
@section('header_subtitle', 'Pembatasan Hak Akses Pengguna')

@section('content')
<div class="max-w-lg mx-auto py-10">
    <div class="bg-white border border-beige-600/80 rounded-2xl p-8 text-center shadow-sm space-y-4">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-harkat-50 border border-harkat-200 flex items-center justify-center text-harkat-700">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <span class="inline-block text-xs font-mono font-bold px-2.5 py-0.5 rounded bg-beige-500 text-harkat-800">403 FORBIDDEN</span>
        <h1 class="text-2xl font-extrabold text-harkat-700">Akses Tidak Diizinkan</h1>
        <p class="text-sm text-neutral-600">
            {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>

        <div class="pt-4 flex flex-col sm:flex-row justify-center gap-3">
            @auth
                <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 transition">
                    Kembali ke Dashboard Anda
                </a>
            @endauth
            <a href="{{ route('portal') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-beige-200 hover:bg-beige-500 text-harkat-800 border border-beige-600 transition">
                Ke Portal Utama
            </a>
        </div>
    </div>
</div>
@endsection
