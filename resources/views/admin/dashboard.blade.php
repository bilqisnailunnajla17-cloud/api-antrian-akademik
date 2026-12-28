@extends('layouts.app')

@section('title', 'Admin — Kelola Layanan Akademik')
@section('header_subtitle', 'Dashboard Administrator & Master Layanan')

@section('content')
<div class="space-y-8">
    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-beige-600/80 rounded-2xl p-5 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500">Total Layanan</span>
            <p id="statTotalServices" class="mt-1 font-mono text-3xl font-extrabold text-harkat-700">0</p>
        </div>
        <div class="bg-white border border-beige-600/80 rounded-2xl p-5 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500">Layanan Aktif</span>
            <p id="statActiveServices" class="mt-1 font-mono text-3xl font-extrabold text-emerald-700">0</p>
        </div>
        <div class="bg-white border border-beige-600/80 rounded-2xl p-5 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500">Antrean Menunggu</span>
            <p id="statWaitingTickets" class="mt-1 font-mono text-3xl font-extrabold text-amber-700">0</p>
        </div>
        <div class="bg-white border border-beige-600/80 rounded-2xl p-5 shadow-sm">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500">Sedang Dipanggil</span>
            <p id="statCalledTickets" class="mt-1 font-mono text-3xl font-extrabold text-harkat-700">0</p>
        </div>
    </div>

    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-harkat-700">Kelola Data Layanan Akademik</h2>
            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                Akses khusus Admin Akademik untuk menambah atau menghapus data kategori layanan via REST API (<span class="font-mono">/api/v1/services</span>).
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('petugas.dashboard') }}" class="px-4 py-2.5 bg-beige-200 hover:bg-beige-400 text-harkat-800 border border-beige-600 rounded-xl text-xs font-bold transition">
                Panel Petugas &rarr;
            </a>
            <button
                onclick="openAddServiceModal()"
                class="px-4 py-2.5 bg-harkat-700 hover:bg-harkat-500 text-beige-200 rounded-xl text-sm font-bold shadow-md shadow-harkat-900/20 flex items-center gap-2 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Layanan Baru</span>
            </button>
        </div>
    </div>

    <!-- Services Table -->
    <div class="bg-white border border-beige-600/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-neutral-700">
                <thead class="bg-beige-500/70 text-xs uppercase font-semibold text-harkat-800 border-b border-beige-600">
                    <tr>
                        <th class="px-6 py-4">Kode</th>
                        <th class="px-6 py-4">Nama Layanan</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-center">Durasi</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="servicesTableBody" class="divide-y divide-beige-400">
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-neutral-500">
                            Memuat data layanan...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL: TAMBAH LAYANAN BARU -->
<div id="addServiceModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm">
    <div class="bg-white border border-beige-600 rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-beige-400">
            <h3 class="text-lg font-bold text-harkat-700 flex items-center gap-2">
                <svg class="w-5 h-5 text-harkat-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Data Layanan
            </h3>
            <button onclick="closeAddServiceModal()" class="text-neutral-400 hover:text-harkat-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="formAddService" onsubmit="handleCreateService(event)" class="mt-4 space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-neutral-600 mb-1.5">Kode Layanan *</label>
                <input
                    type="text"
                    id="newServiceCode"
                    placeholder="Contoh: BEAS"
                    maxlength="10"
                    required
                    class="w-full bg-beige-100/70 border border-beige-600 rounded-xl px-4 py-2.5 text-neutral-900 font-mono uppercase text-sm focus:outline-none focus:ring-2 focus:ring-harkat-700"
                />
                <span class="text-[11px] text-neutral-500">Maks. 10 karakter, harus unik (contoh: KRS, SRT, BEAS).</span>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-neutral-600 mb-1.5">Nama Layanan *</label>
                <input
                    type="text"
                    id="newServiceName"
                    placeholder="Contoh: Pendaftaran Beasiswa Akademik"
                    required
                    class="w-full bg-beige-100/70 border border-beige-600 rounded-xl px-4 py-2.5 text-neutral-900 text-sm focus:outline-none focus:ring-2 focus:ring-harkat-700"
                />
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-neutral-600 mb-1.5">Deskripsi Layanan</label>
                <textarea
                    id="newServiceDesc"
                    rows="2"
                    placeholder="Deskripsi berkas dan proses layanan..."
                    class="w-full bg-beige-100/70 border border-beige-600 rounded-xl px-4 py-2 text-neutral-900 text-sm focus:outline-none focus:ring-2 focus:ring-harkat-700"
                ></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-neutral-600 mb-1.5">Estimasi Durasi (Menit)</label>
                <input
                    type="number"
                    id="newServiceDuration"
                    placeholder="15"
                    min="1"
                    value="15"
                    class="w-full bg-beige-100/70 border border-beige-600 rounded-xl px-4 py-2.5 text-neutral-900 text-sm focus:outline-none focus:ring-2 focus:ring-harkat-700"
                />
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input
                    type="checkbox"
                    id="newServiceActive"
                    checked
                    class="w-4 h-4 rounded accent-harkat-700 border-beige-600 focus:ring-harkat-700"
                />
                <label for="newServiceActive" class="text-xs text-neutral-700 font-medium">Layanan Langsung Aktif</label>
            </div>

            <div class="pt-4 border-t border-beige-400 flex gap-2">
                <button
                    type="submit"
                    id="btnSubmitService"
                    class="flex-1 py-2.5 bg-harkat-700 hover:bg-harkat-500 text-beige-200 rounded-xl text-xs font-bold shadow-sm transition flex items-center justify-center gap-1.5"
                >
                    <span>Simpan Layanan</span>
                </button>
                <button
                    type="button"
                    onclick="closeAddServiceModal()"
                    class="px-4 py-2.5 bg-beige-200 hover:bg-beige-500 text-harkat-800 border border-beige-600 rounded-xl text-xs font-semibold transition"
                >
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let adminServices = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadServices();
        loadTicketStats();
        setInterval(loadTicketStats, 8000);
    });

    async function loadServices() {
        try {
            const response = await fetch(`${API_BASE}/services`, { headers: { 'Accept': 'application/json' } });
            const result = await response.json();
            adminServices = result.data || [];

            document.getElementById('statTotalServices').textContent = adminServices.length;
            document.getElementById('statActiveServices').textContent = adminServices.filter(s => s.is_active).length;

            renderServicesTable();
        } catch (err) {
            console.error('Error loading services:', err);
        }
    }

    async function loadTicketStats() {
        try {
            const response = await fetch(`${API_BASE}/tickets`, { headers: apiHeaders(), credentials: 'same-origin' });
            const result = await response.json();
            const tickets = result.data || [];
            document.getElementById('statWaitingTickets').textContent = tickets.filter(t => t.status === 'waiting').length;
            document.getElementById('statCalledTickets').textContent = tickets.filter(t => t.status === 'called').length;
        } catch (err) {
            console.error('Error loading ticket stats:', err);
        }
    }

    function renderServicesTable() {
        const tbody = document.getElementById('servicesTableBody');
        if (!tbody) return;

        if (adminServices.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-neutral-500">
                        Belum ada data layanan di database. Klik "Tambah Layanan Baru" untuk menambahkan.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = adminServices.map(s => `
            <tr class="hover:bg-beige-100/80 transition">
                <td class="px-6 py-4 font-mono font-bold text-harkat-700">${escapeHtml(s.code)}</td>
                <td class="px-6 py-4 font-semibold text-neutral-900">${escapeHtml(s.name)}</td>
                <td class="px-6 py-4 text-xs text-neutral-600 max-w-xs truncate">${escapeHtml(s.description || '-')}</td>
                <td class="px-6 py-4 text-center font-mono text-xs text-neutral-700">${s.estimated_duration || 15} Menit</td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold ${
                        s.is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-neutral-100 text-neutral-500 border border-neutral-200'
                    }">
                        ${s.is_active ? 'Aktif' : 'Nonaktif'}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <button
                        onclick="handleDeleteService(${s.id}, '${escapeHtml(s.name)}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 hover:bg-harkat-700 text-harkat-700 hover:text-beige-200 border border-harkat-200 transition flex items-center gap-1.5 ml-auto"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Hapus</span>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function openAddServiceModal() {
        document.getElementById('formAddService').reset();
        document.getElementById('addServiceModal').classList.remove('hidden');
    }

    function closeAddServiceModal() {
        document.getElementById('addServiceModal').classList.add('hidden');
    }

    async function handleCreateService(e) {
        e.preventDefault();
        const code = document.getElementById('newServiceCode').value.trim().toUpperCase();
        const name = document.getElementById('newServiceName').value.trim();
        const description = document.getElementById('newServiceDesc').value.trim();
        const duration = parseInt(document.getElementById('newServiceDuration').value) || 15;
        const isActive = document.getElementById('newServiceActive').checked;

        const btn = document.getElementById('btnSubmitService');
        btn.disabled = true;

        try {
            const response = await fetch(`${API_BASE}/services`, {
                method: 'POST',
                headers: apiHeaders(true),
                credentials: 'same-origin',
                body: JSON.stringify({
                    code: code,
                    name: name,
                    description: description || null,
                    estimated_duration: duration,
                    is_active: isActive
                })
            });

            const result = await response.json();

            if (response.status === 201) {
                showToast(`Layanan ${name} berhasil ditambahkan!`, 'success');
                closeAddServiceModal();
                loadServices();
            } else {
                const msg = result.message || Object.values(result.errors || {}).flat().join(', ') || 'Gagal menyimpan layanan.';
                showToast(msg, 'error');
            }
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat menambah layanan.', 'error');
        } finally {
            btn.disabled = false;
        }
    }

    async function handleDeleteService(serviceId, serviceName) {
        if (!confirm(`Apakah Anda yakin ingin menghapus layanan "${serviceName}"?`)) {
            return;
        }

        try {
            const response = await fetch(`${API_BASE}/services/${serviceId}`, {
                method: 'DELETE',
                headers: apiHeaders(),
                credentials: 'same-origin'
            });

            if (response.status === 204 || response.ok) {
                showToast(`Layanan "${serviceName}" berhasil dihapus.`, 'info');
                loadServices();
            } else {
                const result = await response.json().catch(() => ({}));
                showToast(result.message || 'Gagal menghapus layanan.', 'error');
            }
        } catch (err) {
            showToast('Terjadi kesalahan jaringan saat menghapus layanan.', 'error');
        }
    }
</script>
@endpush
