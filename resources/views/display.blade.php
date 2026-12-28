@extends('layouts.app')

@section('title', 'Layar Monitor Antrean')
@section('header_subtitle', 'Tampilan Ruang Tunggu Real-Time (Publik)')

@section('content')
<div class="space-y-6">
    <!-- Top Live Banner -->
    <div class="bg-gradient-to-r from-harkat-800 via-harkat-700 to-harkat-900 rounded-2xl p-6 shadow-lg border border-harkat-900 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-beige-200/90">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                Layar Informasi Antrean Ruang Tunggu
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Antrean Pelayanan Akademik Hari Ini</h1>
        </div>
        <button onclick="loadDisplayTickets()" class="px-4 py-2 rounded-xl text-xs font-bold bg-beige-200 hover:bg-beige-400 text-harkat-800 transition self-start sm:self-center">
            Segarkan Layar
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Main Spotlight: Sedang Dipanggil -->
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-harkat-700 flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        Sedang Dipanggil
                    </h2>
                    <span id="displayCalledBadge" class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">0 Aktif</span>
                </div>
                <div id="displayCalledContainer" class="space-y-4">
                    <div class="py-16 text-center text-neutral-500 bg-beige-100/60 rounded-2xl border border-dashed border-beige-600">
                        <p class="text-base font-semibold text-neutral-600">Menunggu panggilan dari petugas loket...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Antrean Menunggu -->
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-harkat-700 flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                        Antrean Berikutnya
                    </h2>
                    <span id="displayWaitingBadge" class="text-xs px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-semibold">0 Menunggu</span>
                </div>
                <div id="displayWaitingContainer" class="space-y-3 max-h-[540px] overflow-y-auto pr-1">
                    <div class="py-16 text-center text-neutral-500 bg-beige-100/60 rounded-2xl border border-dashed border-beige-600">
                        <p class="text-sm font-semibold text-neutral-600">Belum ada antrean menunggu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadDisplayTickets();
        setInterval(loadDisplayTickets, 5000);
    });

    async function loadDisplayTickets() {
        try {
            const response = await fetch(`${API_BASE}/display/tickets`, { headers: { 'Accept': 'application/json' } });
            const result = await response.json();
            const tickets = result.data || [];

            const called = tickets.filter(t => t.status === 'called');
            const waiting = tickets.filter(t => t.status === 'waiting');

            document.getElementById('displayCalledBadge').textContent = `${called.length} Sedang Dilayani`;
            document.getElementById('displayWaitingBadge').textContent = `${waiting.length} Menunggu`;

            const calledContainer = document.getElementById('displayCalledContainer');
            if (called.length === 0) {
                calledContainer.innerHTML = `
                    <div class="py-16 text-center text-neutral-500 bg-beige-100/60 rounded-2xl border border-dashed border-beige-600">
                        <p class="text-base font-semibold text-neutral-600">Belum ada antrean yang sedang dipanggil</p>
                        <p class="text-xs text-neutral-500 mt-1">Silakan tunggu panggilan nomor tiket Anda</p>
                    </div>
                `;
            } else {
                const ordered = [...called].reverse();
                calledContainer.innerHTML = ordered.map((t, idx) => {
                    const isLatest = idx === 0;
                    return `
                        <div class="${isLatest ? 'bg-gradient-to-r from-harkat-700 via-harkat-800 to-harkat-900 border-harkat-900 text-white shadow-xl p-7' : 'bg-beige-100/80 border-beige-600 text-neutral-900 p-5'} border rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                ${isLatest ? '<span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold bg-beige-200 text-harkat-800 mb-2 animate-pulse">PANGGILAN TERBARU</span>' : ''}
                                <div class="font-mono ${isLatest ? 'text-5xl sm:text-6xl text-white' : 'text-3xl text-harkat-700'} font-black tracking-tight">
                                    ${escapeHtml(t.ticket_number)}
                                </div>
                                <p class="text-sm ${isLatest ? 'text-beige-200' : 'text-neutral-600'} font-semibold mt-1">
                                    ${escapeHtml(t.service?.name || 'Pelayanan Akademik')}
                                </p>
                            </div>
                            <div class="${isLatest ? 'bg-harkat-900/75 border-beige-200/25 text-beige-200' : 'bg-white border-beige-600 text-harkat-700'} border rounded-2xl px-5 py-4 text-left sm:text-right">
                                <span class="text-[11px] uppercase tracking-wider opacity-75 block">Silakan Menuju</span>
                                <span class="${isLatest ? 'text-xl text-white' : 'text-base text-harkat-700'} font-extrabold block mt-0.5">
                                    ${escapeHtml(t.counter?.name || 'Loket Pelayanan')}
                                </span>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            const waitingContainer = document.getElementById('displayWaitingContainer');
            if (waiting.length === 0) {
                waitingContainer.innerHTML = `
                    <div class="py-16 text-center text-neutral-500 bg-beige-100/60 rounded-2xl border border-dashed border-beige-600">
                        <p class="text-sm font-semibold text-neutral-600">Tidak ada antrean menunggu</p>
                    </div>
                `;
            } else {
                waitingContainer.innerHTML = waiting.map((t, idx) => `
                    <div class="bg-beige-100/80 border border-beige-600/80 rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-beige-500 text-harkat-800 text-xs font-bold flex items-center justify-center">#${idx + 1}</span>
                            <div>
                                <span class="font-mono font-extrabold text-xl text-harkat-800">${escapeHtml(t.ticket_number)}</span>
                                <p class="text-xs text-neutral-600">${escapeHtml(t.service?.name || '-')}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu</span>
                    </div>
                `).join('');
            }
        } catch (err) {
            console.error('Error loading display tickets:', err);
        }
    }
</script>
@endpush
