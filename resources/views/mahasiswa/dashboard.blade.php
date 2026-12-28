@extends('layouts.app')

@section('title', 'Kios Mahasiswa')
@section('header_subtitle', 'Portal Pengambilan Tiket Antrean Mahasiswa')

@section('content')
<div class="space-y-8">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-harkat-800 via-harkat-700 to-harkat-900 border border-harkat-900 p-6 sm:p-8 shadow-lg">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-beige-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-2xl relative z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-beige-200/15 text-beige-200 border border-beige-200/30 mb-3">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Akses Khusus Mahasiswa
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="mt-2 text-sm sm:text-base text-beige-200/90">
                Pilih keperluan layanan akademik Anda, ambil nomor tiket antrean secara instan, dan pantau posisi antrean Anda secara langsung di halaman ini.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Column: Profil Mahasiswa & Tiket Aktif Saya -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Profil Terverifikasi -->
            <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-beige-500/70 text-harkat-700 font-bold flex items-center justify-center border border-beige-600 text-sm">
                            1
                        </div>
                        <h3 class="text-lg font-bold text-harkat-700">Profil Mahasiswa Anda</h3>
                    </div>
                    <button onclick="loadLoggedInStudent()" class="text-xs font-medium text-harkat-700 hover:text-harkat-900">
                        Segarkan
                    </button>
                </div>

                <!-- Loading state -->
                <div id="studentLoading" class="p-6 rounded-xl border border-dashed border-beige-600 bg-beige-100/50 text-center text-neutral-500 text-xs">
                    Memverifikasi data mahasiswa ({{ auth()->user()->nim }})...
                </div>

                <!-- Student Info Card -->
                <div id="studentInfoCard" class="hidden bg-gradient-to-br from-beige-200/80 to-white border border-harkat-700/30 rounded-xl p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-harkat-700 border border-harkat-800 flex items-center justify-center text-beige-200 font-bold text-lg shadow-sm">
                                <span id="studentAvatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <h4 id="studentNama" class="text-base font-bold text-harkat-800">{{ auth()->user()->name }}</h4>
                                <p id="studentNimDisplay" class="text-xs font-mono font-semibold text-harkat-600">NIM: {{ auth()->user()->nim }}</p>
                            </div>
                        </div>
                        <span id="studentStatusBadge" class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Aktif
                        </span>
                    </div>
                    <div class="mt-4 pt-3 border-t border-beige-600/70 grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="text-neutral-500 block">Program Studi</span>
                            <span id="studentProdi" class="font-semibold text-neutral-800">-</span>
                        </div>
                        <div>
                            <span class="text-neutral-500 block">Sumber Data</span>
                            <span id="studentSource" class="font-mono font-semibold text-harkat-700 capitalize">-</span>
                        </div>
                    </div>
                </div>

                <!-- Error Alert -->
                <div id="studentErrorAlert" class="hidden mt-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <span class="font-bold block">Data Mahasiswa Belum Terverifikasi</span>
                    <span id="studentErrorMessage">Silakan hubungi petugas akademik jika NIM Anda belum ditemukan.</span>
                </div>
            </div>

            <!-- Tiket Antrean Aktif Milik Sendiri -->
            <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-harkat-700">Tiket Antrean Aktif Saya</h3>
                    <span id="myTicketsBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-beige-200 text-harkat-800 border border-beige-600 font-semibold">0 Aktif</span>
                </div>

                <div id="myTicketsContainer" class="space-y-3">
                    <div class="py-8 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600 text-xs">
                        Anda belum memiliki tiket antrean aktif hari ini.
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Pilih Layanan & Ambil Tiket -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-beige-500/70 text-harkat-700 font-bold flex items-center justify-center border border-beige-600 text-sm">
                            2
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-harkat-700">Pilih Layanan Akademik</h3>
                            <p class="text-xs text-neutral-500">Pilih layanan yang ingin Anda tuju hari ini</p>
                        </div>
                    </div>
                    <button onclick="loadServices()" class="text-xs font-medium text-harkat-700 hover:text-harkat-900 flex items-center gap-1 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Segarkan
                    </button>
                </div>

                <!-- Service Card Grid -->
                <div id="serviceGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="col-span-full py-8 text-center text-neutral-500 text-sm">
                        Memuat daftar layanan akademik...
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="mt-8 pt-5 border-t border-beige-600/70 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-neutral-600 text-center sm:text-left">
                        Layanan terpilih: <span id="selectedServiceName" class="font-semibold text-harkat-700">Belum dipilih</span>
                    </div>
                    <button
                        id="btnTakeTicket"
                        onclick="handleTakeTicket()"
                        disabled
                        class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-bold text-sm bg-harkat-700 hover:bg-harkat-500 disabled:opacity-45 disabled:cursor-not-allowed text-beige-200 transition-all shadow-md shadow-harkat-900/20 flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                        <span>Ambil Tiket Antrean</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: TIKET ANTREAN MAHASISWA (PRINTABLE RECEIPT) -->
<div id="ticketModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm">
    <div id="printableTicketModal" class="bg-white text-neutral-900 rounded-3xl max-w-sm w-full p-6 shadow-2xl relative overflow-hidden border border-beige-600">
        <div class="absolute -left-3 top-28 w-6 h-6 bg-neutral-900/70 rounded-full no-print"></div>
        <div class="absolute -right-3 top-28 w-6 h-6 bg-neutral-900/70 rounded-full no-print"></div>

        <div class="text-center pb-5 border-b-2 border-dashed border-beige-600">
            <span class="text-[11px] font-bold uppercase tracking-widest text-harkat-700">Tiket Antrean Akademik</span>
            <h3 class="text-lg font-extrabold text-harkat-800">UNIVERSITAS HARKAT NEGERI</h3>
            <p id="ticketCreatedAt" class="text-xs text-neutral-500 mt-1">-</p>
        </div>

        <div class="py-6 text-center">
            <span class="text-xs uppercase font-semibold text-neutral-500 tracking-wider">Nomor Antrean Anda</span>
            <div id="ticketNumberDisplay" class="font-mono text-5xl font-black text-harkat-700 my-2 tracking-tight">
                -
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-beige-200 text-harkat-700 border border-beige-600">
                <span class="w-2 h-2 rounded-full bg-harkat-700 animate-ping"></span>
                <span id="ticketStatusDisplay">Menunggu Panggilan</span>
            </div>
        </div>

        <div class="space-y-2.5 py-4 border-t-2 border-dashed border-beige-600 text-xs">
            <div class="flex justify-between">
                <span class="text-neutral-500">Layanan:</span>
                <span id="ticketServiceName" class="font-bold text-neutral-800 text-right">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-neutral-500">NIM Mahasiswa:</span>
                <span id="ticketStudentNim" class="font-mono font-bold text-neutral-800">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-neutral-500">Nama Mahasiswa:</span>
                <span id="ticketStudentNama" class="font-bold text-neutral-800 text-right">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-neutral-500">Estimasi Pelayanan:</span>
                <span id="ticketDuration" class="font-semibold text-neutral-700">- Menit</span>
            </div>
        </div>

        <div class="pt-4 text-center text-[11px] text-neutral-500 border-t border-beige-400">
            Harap perhatikan layar monitor dan dengarkan pemanggilan suara nomor tiket Anda.
        </div>

        <div class="mt-6 flex gap-2 no-print">
            <button onclick="window.print()" class="flex-1 py-2.5 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Tiket</span>
            </button>
            <button onclick="closeTicketModal()" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-beige-200 hover:bg-beige-500 text-harkat-800 border border-beige-600 transition">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const CURRENT_USER_NIM = @json(auth()->user()->nim ?? '');
    const CURRENT_USER_NAME = @json(auth()->user()->name);

    let studentState = {
        verifiedStudent: null,
        services: [],
        selectedServiceId: null,
        tickets: []
    };

    document.addEventListener('DOMContentLoaded', () => {
        loadLoggedInStudent();
        loadServices();
        loadMyTickets();

        setInterval(loadMyTickets, 6000);
    });

    async function loadLoggedInStudent() {
        const loading = document.getElementById('studentLoading');
        const card = document.getElementById('studentInfoCard');
        const errBox = document.getElementById('studentErrorAlert');

        if (!CURRENT_USER_NIM) {
            loading.classList.add('hidden');
            errBox.classList.remove('hidden');
            document.getElementById('studentErrorMessage').textContent = 'Akun mahasiswa ini belum memiliki NIM terdaftar.';
            return;
        }

        loading.classList.remove('hidden');
        card.classList.add('hidden');
        errBox.classList.add('hidden');

        try {
            const response = await fetch(`${API_BASE}/mahasiswa/${encodeURIComponent(CURRENT_USER_NIM)}`, {
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const result = await response.json();

            if (response.ok && result.success && result.data) {
                studentState.verifiedStudent = result.data;
                document.getElementById('studentNama').textContent = result.data.nama;
                document.getElementById('studentNimDisplay').textContent = `NIM: ${result.data.nim}`;
                document.getElementById('studentProdi').textContent = result.data.prodi || '-';
                document.getElementById('studentAvatar').textContent = (result.data.nama || 'M').charAt(0).toUpperCase();
                document.getElementById('studentStatusBadge').textContent = result.data.status || 'Aktif';
                document.getElementById('studentSource').textContent = result.source || 'Database';

                loading.classList.add('hidden');
                card.classList.remove('hidden');
            } else {
                studentState.verifiedStudent = { nim: CURRENT_USER_NIM, nama: CURRENT_USER_NAME };
                loading.classList.add('hidden');
                errBox.classList.remove('hidden');
                document.getElementById('studentErrorMessage').textContent = result.message || 'NIM tidak ditemukan pada layanan mahasiswa.';
            }
        } catch (err) {
            loading.classList.add('hidden');
            errBox.classList.remove('hidden');
            document.getElementById('studentErrorMessage').textContent = 'Gagal menghubungi server API mahasiswa.';
        } finally {
            updateTakeTicketButtonState();
        }
    }

    async function loadServices() {
        try {
            const response = await fetch(`${API_BASE}/services`, {
                headers: { 'Accept': 'application/json' }
            });
            const result = await response.json();
            studentState.services = result.data || [];
            renderServiceGrid();
        } catch (err) {
            const grid = document.getElementById('serviceGrid');
            if (grid) {
                grid.innerHTML = `<div class="col-span-full py-8 text-center text-rose-700 text-sm">Gagal memuat layanan akademik.</div>`;
            }
        }
    }

    function renderServiceGrid() {
        const grid = document.getElementById('serviceGrid');
        if (!grid) return;

        const activeServices = studentState.services.filter(s => s.is_active);
        if (activeServices.length === 0) {
            grid.innerHTML = `<div class="col-span-full py-8 text-center text-neutral-500 text-sm">Belum ada layanan aktif tersedia saat ini.</div>`;
            return;
        }

        grid.innerHTML = activeServices.map(service => {
            const isSelected = studentState.selectedServiceId === service.id;
            return `
                <div
                    onclick="selectService(${service.id})"
                    class="cursor-pointer rounded-xl p-4 transition-all duration-200 border text-left relative flex flex-col justify-between ${
                        isSelected
                            ? 'bg-harkat-50 border-harkat-700 shadow-md ring-2 ring-harkat-700/20'
                            : 'bg-beige-100/50 border-beige-600/80 hover:border-harkat-500 hover:bg-beige-200/70'
                    }"
                >
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase ${
                                isSelected ? 'bg-harkat-700 text-beige-200' : 'bg-beige-500/80 text-harkat-800 border border-beige-600'
                            }">
                                ${escapeHtml(service.code)}
                            </span>
                            <span class="text-[11px] text-neutral-500">~${service.estimated_duration || 15} mnt</span>
                        </div>
                        <h4 class="font-bold text-sm ${isSelected ? 'text-harkat-800' : 'text-neutral-900'} mb-1">${escapeHtml(service.name)}</h4>
                        <p class="text-xs text-neutral-600 line-clamp-2">${escapeHtml(service.description || 'Pelayanan administrasi akademik resmi.')}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t ${isSelected ? 'border-harkat-200' : 'border-beige-400'} flex items-center justify-between text-xs">
                        <span class="text-[11px] ${isSelected ? 'text-harkat-700 font-bold' : 'text-neutral-500'}">
                            ${isSelected ? '✓ Terpilih' : 'Klik untuk memilih'}
                        </span>
                        <div class="w-4 h-4 rounded-full border flex items-center justify-center text-[10px] ${
                            isSelected ? 'border-harkat-700 bg-harkat-700 text-beige-200' : 'border-beige-600 bg-white'
                        }">
                            ${isSelected ? '✓' : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function selectService(serviceId) {
        studentState.selectedServiceId = serviceId;
        const s = studentState.services.find(item => item.id === serviceId);
        const label = document.getElementById('selectedServiceName');
        if (label && s) {
            label.textContent = `${s.name} (${s.code})`;
        }
        renderServiceGrid();
        updateTakeTicketButtonState();
    }

    function updateTakeTicketButtonState() {
        const btn = document.getElementById('btnTakeTicket');
        if (!btn) return;
        btn.disabled = !Boolean(studentState.verifiedStudent && studentState.selectedServiceId);
    }

    async function handleTakeTicket() {
        if (!studentState.verifiedStudent || !studentState.selectedServiceId) {
            showToast('Pilih layanan terlebih dahulu sebelum mengambil tiket.', 'warning');
            return;
        }

        const btn = document.getElementById('btnTakeTicket');
        btn.disabled = true;

        try {
            const response = await fetch(`${API_BASE}/tickets`, {
                method: 'POST',
                headers: apiHeaders(true),
                credentials: 'same-origin',
                body: JSON.stringify({
                    service_id: studentState.selectedServiceId,
                    student_nim: studentState.verifiedStudent.nim,
                })
            });

            const result = await response.json();

            if (response.status === 201 && result.data) {
                showTicketModal(result.data);
                showToast(`Tiket ${result.data.ticket_number} berhasil diambil!`, 'success');
                loadMyTickets();
            } else {
                showToast(result.message || 'Gagal mengambil nomor tiket.', 'error');
            }
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat mengambil tiket.', 'error');
        } finally {
            updateTakeTicketButtonState();
        }
    }

    async function loadMyTickets() {
        try {
            const response = await fetch(`${API_BASE}/tickets`, {
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const result = await response.json();
            const allTickets = result.data || [];
            const waitingQueue = allTickets.filter(t => t.status === 'waiting');
            const myTickets = allTickets.filter(t => t.student_nim === CURRENT_USER_NIM);

            const badge = document.getElementById('myTicketsBadge');
            if (badge) badge.textContent = `${myTickets.length} Aktif`;

            const container = document.getElementById('myTicketsContainer');
            if (!container) return;

            if (myTickets.length === 0) {
                container.innerHTML = `
                    <div class="py-8 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600 text-xs">
                        Anda belum memiliki tiket antrean aktif hari ini.
                    </div>
                `;
                return;
            }

            container.innerHTML = myTickets.map(t => {
                const isCalled = t.status === 'called';
                const aheadCount = waitingQueue.findIndex(w => w.id === t.id);
                return `
                    <div class="${isCalled ? 'bg-gradient-to-r from-harkat-700 to-harkat-800 text-white border-harkat-900 shadow-md' : 'bg-beige-100/80 text-neutral-900 border-beige-600'} border rounded-xl p-4 flex items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xl font-extrabold ${isCalled ? 'text-white' : 'text-harkat-700'}">${escapeHtml(t.ticket_number)}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${isCalled ? 'bg-beige-200 text-harkat-800' : 'bg-amber-50 text-amber-700 border border-amber-200'}">
                                    ${isCalled ? 'SEDANG DIPANGGIL' : 'MENUNGGU'}
                                </span>
                            </div>
                            <p class="text-xs ${isCalled ? 'text-beige-200' : 'text-neutral-600'} mt-1">${escapeHtml(t.service?.name || '-')}</p>
                            <p class="text-[11px] ${isCalled ? 'text-beige-200/90 font-semibold' : 'text-neutral-500'} mt-0.5">
                                ${isCalled
                                    ? `Silakan menuju ${escapeHtml(t.counter?.name || 'Loket Pelayanan')}`
                                    : (aheadCount > 0 ? `Ada ${aheadCount} antrean di depan Anda` : 'Anda berada di urutan berikutnya!')}
                            </p>
                        </div>
                    </div>
                `;
            }).join('');
        } catch (err) {
            console.error('Error loading student tickets:', err);
        }
    }

    function showTicketModal(ticket) {
        const modal = document.getElementById('ticketModal');
        if (!modal) return;
        document.getElementById('ticketNumberDisplay').textContent = ticket.ticket_number;
        document.getElementById('ticketServiceName').textContent = ticket.service?.name || '-';
        document.getElementById('ticketStudentNim').textContent = ticket.student_nim;
        document.getElementById('ticketStudentNama').textContent = studentState.verifiedStudent?.nama || CURRENT_USER_NAME;
        document.getElementById('ticketDuration').textContent = `${ticket.service?.estimated_duration || 15} Menit`;
        document.getElementById('ticketCreatedAt').textContent = new Date(ticket.created_at || Date.now()).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) + ' WIB';
        modal.classList.remove('hidden');
    }

    function closeTicketModal() {
        const modal = document.getElementById('ticketModal');
        if (modal) modal.classList.add('hidden');
    }
</script>
@endpush
