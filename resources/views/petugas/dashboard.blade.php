@extends('layouts.app')

@section('title', 'Panel Petugas Loket')
@section('header_subtitle', 'Konsol Pemanggilan & Monitoring Antrean Loket')

@section('content')
<div class="space-y-8">
    <!-- Header Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-harkat-700 flex items-center gap-2.5">
                <span class="w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
                Panel Petugas Loket &amp; Monitoring Antrean
            </h2>
            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                Bertugas sebagai <strong class="text-harkat-800">{{ auth()->user()->name }}</strong>. Pilih loket aktif untuk memanggil nomor antrean mahasiswa.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('display') }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-beige-100 hover:bg-beige-400 text-harkat-800 border border-beige-600 transition">
                Buka Layar TV &#8599;
            </a>
            <button onclick="toggleAudio()" id="btnAudioToggle" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-beige-200 hover:bg-beige-400 text-harkat-800 border border-beige-600 flex items-center gap-2 transition">
                <span id="audioIcon">🔊</span>
                <span id="audioText">Suara Aktif</span>
            </button>
            <button onclick="loadTickets()" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center gap-2 shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>Refresh Antrean</span>
            </button>
        </div>
    </div>

    <!-- Petugas Loket Console -->
    <div class="bg-gradient-to-r from-beige-200 via-beige-100 to-beige-200 border-2 border-harkat-700/30 rounded-2xl p-6 shadow-sm">
        <div class="flex items-center gap-2.5 mb-5">
            <div class="w-9 h-9 rounded-xl bg-harkat-700 flex items-center justify-center text-beige-200 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-harkat-800">Panel Pemanggil Petugas Loket</h3>
                <p class="text-xs text-harkat-600">Pilih nomor loket tempat Anda bertugas lalu tekan tombol panggil</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-end">
            <div class="md:col-span-4">
                <label for="selectCounter" class="block text-xs font-semibold uppercase tracking-wider text-harkat-800 mb-2">
                    Pilih Loket Pelayanan
                </label>
                <select
                    id="selectCounter"
                    class="w-full bg-white border border-beige-600 rounded-xl px-4 py-3 text-neutral-900 focus:outline-none focus:ring-2 focus:ring-harkat-700 text-sm"
                >
                    <option value="">-- Memuat Loket... --</option>
                </select>
            </div>

            <div class="md:col-span-4">
                <label for="inputOfficerName" class="block text-xs font-semibold uppercase tracking-wider text-harkat-800 mb-2">
                    Nama Petugas / Operator
                </label>
                <input
                    type="text"
                    id="inputOfficerName"
                    value="{{ auth()->user()->name }}"
                    class="w-full bg-white border border-beige-600 rounded-xl px-4 py-3 text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-harkat-700 text-sm"
                />
            </div>

            <div class="md:col-span-4 flex gap-2">
                <button
                    id="btnCallNext"
                    onclick="handleCallNext()"
                    class="flex-1 py-3 px-5 rounded-xl font-bold text-sm bg-harkat-700 hover:bg-harkat-500 text-beige-200 transition-all shadow-md shadow-harkat-900/20 flex items-center justify-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    <span id="btnCallNextText">Panggil Berikutnya</span>
                </button>
                <button
                    id="btnRecall"
                    onclick="handleRecall()"
                    title="Panggil ulang nomor terakhir"
                    class="p-3 rounded-xl bg-beige-500 hover:bg-beige-600 text-harkat-800 border border-beige-600 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Live Queue Monitoring -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Sedang Dipanggil -->
        <div class="lg:col-span-7">
            <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-harkat-700 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        Sedang Dipanggil Saat Ini
                    </h3>
                    <span id="calledCountBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">0 Sedang Dilayani</span>
                </div>
                <div id="calledTicketsContainer" class="space-y-4">
                    <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                        <p class="text-sm font-semibold text-neutral-600">Belum ada antrean yang sedang dipanggil</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menunggu Panggilan -->
        <div class="lg:col-span-5">
            <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-harkat-700 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        Antrean Menunggu Panggilan
                    </h3>
                    <span id="waitingCountBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-semibold">0 Menunggu</span>
                </div>
                <div id="waitingTicketsContainer" class="space-y-2.5 max-h-[500px] overflow-y-auto pr-1">
                    <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                        <p class="text-sm font-semibold text-neutral-600">Tidak ada antrean menunggu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let petugasState = {
        counters: [],
        tickets: [],
        lastCalledTicket: null,
        audioEnabled: true
    };

    document.addEventListener('DOMContentLoaded', () => {
        loadCounters();
        loadTickets();
        setInterval(loadTickets, 6000);
    });

    function toggleAudio() {
        petugasState.audioEnabled = !petugasState.audioEnabled;
        document.getElementById('audioIcon').textContent = petugasState.audioEnabled ? '🔊' : '🔇';
        document.getElementById('audioText').textContent = petugasState.audioEnabled ? 'Suara Aktif' : 'Suara Nonaktif';
        showToast(petugasState.audioEnabled ? 'Fitur suara pengumuman diaktifkan' : 'Fitur suara pengumuman dinonaktifkan', petugasState.audioEnabled ? 'info' : 'warning');
    }

    async function loadCounters() {
        try {
            const response = await fetch(`${API_BASE}/counters`, { headers: { 'Accept': 'application/json' } });
            const result = await response.json();
            petugasState.counters = result.data || [];

            const select = document.getElementById('selectCounter');
            if (select) {
                if (petugasState.counters.length === 0) {
                    select.innerHTML = '<option value="">-- Tidak ada loket aktif --</option>';
                } else {
                    select.innerHTML = petugasState.counters.map(c => `
                        <option value="${c.id}">${escapeHtml(c.name)} (${escapeHtml(c.counter_number)})</option>
                    `).join('');
                }
            }
        } catch (err) {
            console.error('Error fetching counters:', err);
        }
    }

    async function loadTickets() {
        try {
            const response = await fetch(`${API_BASE}/tickets`, { headers: apiHeaders(), credentials: 'same-origin' });
            const result = await response.json();
            petugasState.tickets = result.data || [];
            renderQueueLists();
        } catch (err) {
            console.error('Error loading tickets:', err);
        }
    }

    function renderQueueLists() {
        const calledTickets = petugasState.tickets.filter(t => t.status === 'called');
        const waitingTickets = petugasState.tickets.filter(t => t.status === 'waiting');

        document.getElementById('calledCountBadge').textContent = `${calledTickets.length} Sedang Dilayani`;
        document.getElementById('waitingCountBadge').textContent = `${waitingTickets.length} Menunggu`;

        const calledContainer = document.getElementById('calledTicketsContainer');
        if (calledTickets.length === 0) {
            calledContainer.innerHTML = `
                <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                    <p class="text-sm font-semibold text-neutral-600">Belum ada antrean yang sedang dipanggil</p>
                    <p class="text-xs text-neutral-500 mt-1">Tekan tombol "Panggil Berikutnya" di atas untuk memanggil antrean</p>
                </div>
            `;
        } else {
            calledContainer.innerHTML = calledTickets.map((t, idx) => {
                const isLatest = idx === calledTickets.length - 1;
                return `
                    <div class="${isLatest ? 'bg-gradient-to-r from-harkat-700 via-harkat-800 to-harkat-900 border-harkat-900 text-white shadow-lg' : 'bg-beige-100/80 border-beige-600 text-neutral-900'} border rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl ${isLatest ? 'bg-beige-200/15 border-beige-200/30 text-beige-200' : 'bg-beige-500/70 border-beige-600 text-harkat-700'} border flex items-center justify-center">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs uppercase font-semibold ${isLatest ? 'text-beige-200/80' : 'text-neutral-500'}">Nomor Antrean</span>
                                    ${isLatest ? '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-beige-200 text-harkat-800 animate-pulse">PANGGILAN BARU</span>' : ''}
                                </div>
                                <div class="font-mono text-3xl font-extrabold ${isLatest ? 'text-white' : 'text-harkat-700'} tracking-wide">
                                    ${escapeHtml(t.ticket_number)}
                                </div>
                                <div class="text-xs ${isLatest ? 'text-beige-200' : 'text-harkat-600'} font-semibold mt-0.5">
                                    ${escapeHtml(t.service?.name || 'Pelayanan Akademik')}
                                </div>
                            </div>
                        </div>
                        <div class="w-full sm:w-auto ${isLatest ? 'bg-harkat-900/70 border-beige-200/20' : 'bg-white border-beige-600'} px-4 py-3 rounded-xl border text-right">
                            <span class="text-[11px] ${isLatest ? 'text-beige-200/70' : 'text-neutral-500'} block uppercase font-medium">Tujuan</span>
                            <span class="text-sm font-bold ${isLatest ? 'text-beige-200' : 'text-harkat-700'}">${escapeHtml(t.counter?.name || 'Loket Petugas')}</span>
                            <span class="text-[11px] font-mono ${isLatest ? 'text-beige-200/80' : 'text-neutral-500'} block mt-0.5">NIM: ${escapeHtml(t.student_nim)}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        const waitingContainer = document.getElementById('waitingTicketsContainer');
        if (waitingTickets.length === 0) {
            waitingContainer.innerHTML = `
                <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                    <p class="text-sm font-semibold text-neutral-600">Tidak ada antrean menunggu</p>
                    <p class="text-xs text-neutral-500 mt-1">Semua antrean telah dilayani</p>
                </div>
            `;
        } else {
            waitingContainer.innerHTML = waitingTickets.map((t, idx) => `
                <div class="bg-beige-100/70 border border-beige-600/80 rounded-xl p-3.5 flex items-center justify-between hover:border-harkat-500 transition">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-beige-500 text-harkat-800 text-xs font-bold flex items-center justify-center">#${idx + 1}</span>
                        <div>
                            <span class="font-mono font-bold text-base text-harkat-800">${escapeHtml(t.ticket_number)}</span>
                            <p class="text-xs text-neutral-600">${escapeHtml(t.service?.name || '-')}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-mono text-neutral-700 font-semibold">${escapeHtml(t.student_nim)}</span>
                        <span class="text-[10px] text-amber-700 block font-semibold">Menunggu</span>
                    </div>
                </div>
            `).join('');
        }
    }

    async function handleCallNext() {
        const counterId = document.getElementById('selectCounter').value;
        const officerName = document.getElementById('inputOfficerName').value.trim() || 'Petugas Loket';

        if (!counterId) {
            showToast('Pilih loket terlebih dahulu sebelum memanggil antrean!', 'warning');
            return;
        }

        const btn = document.getElementById('btnCallNext');
        const btnText = document.getElementById('btnCallNextText');
        btn.disabled = true;
        btnText.textContent = 'Memanggil...';

        try {
            const response = await fetch(`${API_BASE}/tickets/call-next`, {
                method: 'POST',
                headers: apiHeaders(true),
                credentials: 'same-origin',
                body: JSON.stringify({
                    counter_id: parseInt(counterId),
                })
            });

            const result = await response.json();

            if (response.ok && result.data) {
                petugasState.lastCalledTicket = result.data;
                const ticketNum = result.data.ticket_number;
                const counterName = result.data.counter?.name || `Loket ${counterId}`;
                showToast(`Memanggil: ${ticketNum} menuju ${counterName}`, 'success');

                const formattedTicketForVoice = ticketNum.split('').join(' ');
                playChimeThenSpeak(`Nomor antrean, ${formattedTicketForVoice}, silakan menuju ke ${counterName}`, petugasState.audioEnabled);
                loadTickets();
            } else if (response.status === 409) {
                showToast(result.message || 'Tidak ada antrean yang menunggu.', 'info');
            } else {
                showToast(result.message || 'Gagal memanggil antrean.', 'error');
            }
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat memanggil antrean.', 'error');
        } finally {
            btn.disabled = false;
            btnText.textContent = 'Panggil Berikutnya';
        }
    }

    function handleRecall() {
        if (!petugasState.lastCalledTicket) {
            showToast('Belum ada antrean yang pernah dipanggil di sesi ini.', 'warning');
            return;
        }
        const ticketNum = petugasState.lastCalledTicket.ticket_number;
        const counterName = petugasState.lastCalledTicket.counter?.name || 'Loket Pelayanan';
        const formattedTicketForVoice = ticketNum.split('').join(' ');
        playChimeThenSpeak(`Panggilan ulang. Nomor antrean, ${formattedTicketForVoice}, silakan menuju ke ${counterName}`, petugasState.audioEnabled);
        showToast(`Memanggil ulang: ${ticketNum}`, 'info');
    }
</script>
@endpush
