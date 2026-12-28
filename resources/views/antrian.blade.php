<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Antrean Akademik Terpadu</title>
    
    <!-- Google Fonts (Poppins matching Universitas Harkat Negeri + Space Grotesk for Ticket Numbers) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        mono: ['Space Grotesk', 'monospace'],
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
        @media print {
            body * {
                visibility: hidden;
            }
            #printableTicketModal, #printableTicketModal * {
                visibility: visible;
            }
            #printableTicketModal {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 0;
                background: white;
            }
            .no-print {
                display: none !important;
            }
        }
        
        .pulse-subtle {
            animation: pulseSubtle 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulseSubtle {
            0%, 100% { opacity: 1; }
            50% { opacity: .75; }
        }
    </style>
</head>
<body class="bg-beige-100 text-neutral-900 min-h-screen flex flex-col font-sans antialiased selection:bg-harkat-700 selection:text-beige-200">

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed top-5 right-5 z-50 flex flex-col gap-3 pointer-events-none"></div>

    <!-- Top Institutional Utility Bar (Harkat Negeri #55111c) -->
    <div class="bg-harkat-800 text-beige-200 text-xs no-print border-b border-harkat-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between">
            <span class="font-medium tracking-wide text-beige-200/90">Portal Layanan Antrean Akademik</span>
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 text-beige-200/90">
                    <span id="liveDate" class="text-[11px]">Loading...</span>
                    <span class="text-beige-500/40">|</span>
                    <span id="liveClock" class="font-mono font-bold text-white tracking-wide">00:00:00</span>
                </div>
                <div class="flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-harkat-900/80 border border-beige-200/25 text-beige-200 text-[11px] font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="hidden sm:inline">API</span> Online
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Header (Harkat Negeri Primary Maroon #681727) -->
    <header class="bg-harkat-700 border-b-4 border-beige-500 sticky top-0 z-40 shadow-md no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand / Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-11 h-11 rounded-xl bg-harkat-900 border border-beige-200/25 flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6 text-beige-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-xl font-bold text-white tracking-tight">Antrean Akademik</h1>
                            <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded bg-harkat-900/80 text-beige-200 border border-beige-200/25">REST API v1</span>
                        </div>
                        <p class="text-xs text-beige-200/80">Layanan Antrean Terintegrasi Mahasiswa & Petugas</p>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <nav class="hidden md:flex items-center space-x-1 bg-harkat-800/90 p-1.5 rounded-xl border border-harkat-900">
                    <button onclick="switchTab('kios')" id="tab-btn-kios" class="tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-beige-200 text-harkat-800 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Kios Mahasiswa</span>
                    </button>
                    <button onclick="switchTab('monitoring')" id="tab-btn-monitoring" class="tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center gap-2 text-beige-200/80 hover:text-white hover:bg-harkat-900/70">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Monitoring & Petugas</span>
                    </button>
                    <button onclick="switchTab('services')" id="tab-btn-services" class="tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center gap-2 text-beige-200/80 hover:text-white hover:bg-harkat-900/70">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Kelola Layanan</span>
                    </button>
                </nav>
            </div>

            <!-- Mobile Navigation Tab Bar -->
            <div class="flex md:hidden overflow-x-auto pb-3 gap-2 no-scrollbar">
                <button onclick="switchTab('kios')" id="tab-btn-kios-m" class="tab-btn-m flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold bg-beige-200 text-harkat-800 shadow-sm">
                    Kios Mahasiswa
                </button>
                <button onclick="switchTab('monitoring')" id="tab-btn-monitoring-m" class="tab-btn-m flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold text-beige-200 bg-harkat-800 border border-harkat-900">
                    Monitoring & Petugas
                </button>
                <button onclick="switchTab('services')" id="tab-btn-services-m" class="tab-btn-m flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold text-beige-200 bg-harkat-800 border border-harkat-900">
                    Kelola Layanan
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- ======================================================== -->
        <!-- TAB 1: KIOS MAHASISWA -->
        <!-- ======================================================== -->
        <section id="tab-kios" class="tab-content block space-y-8">
            <!-- Hero Banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-harkat-800 via-harkat-700 to-harkat-900 border border-harkat-900 p-6 sm:p-8 shadow-lg">
                <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-beige-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="max-w-2xl relative z-10">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-beige-200/15 text-beige-200 border border-beige-200/30 mb-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Mandiri & Cepat
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Kios Antrean Akademik</h2>
                    <p class="mt-2 text-sm sm:text-base text-beige-200/90">
                        Cek data mahasiswa Anda dengan memasukkan NIM, pilih keperluan layanan akademik, dan dapatkan nomor tiket antrean secara instan.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Step 1: Cek NIM Mahasiswa -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-8 h-8 rounded-xl bg-beige-500/70 text-harkat-700 font-bold flex items-center justify-center border border-beige-600 text-sm">
                                1
                            </div>
                            <h3 class="text-lg font-bold text-harkat-700">Verifikasi NIM Mahasiswa</h3>
                        </div>

                        <form id="formCheckNim" onsubmit="handleCheckNim(event)" class="space-y-4">
                            <div>
                                <label for="inputNim" class="block text-xs font-semibold uppercase tracking-wider text-neutral-600 mb-2">
                                    Nomor Induk Mahasiswa (NIM)
                                </label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        id="inputNim" 
                                        placeholder="Contoh: 202401001" 
                                        required 
                                        autocomplete="off"
                                        class="w-full bg-beige-100/70 border border-beige-600 rounded-xl px-4 py-3 pr-32 text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-harkat-700 focus:border-harkat-700 font-mono text-base transition-all"
                                    />
                                    <button 
                                        type="submit" 
                                        id="btnCheckNim"
                                        class="absolute right-2 top-2 px-4 py-1.5 bg-harkat-700 hover:bg-harkat-500 text-beige-200 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm"
                                    >
                                        <span id="btnCheckNimText">Periksa NIM</span>
                                        <svg id="btnCheckNimSpinner" class="hidden animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Quick Sample NIMs -->
                            <div>
                                <span class="text-xs text-neutral-500">Contoh data uji seeder:</span>
                                <div class="flex flex-wrap gap-2 mt-1.5">
                                    <button type="button" onclick="fillNim('202401001')" class="px-2.5 py-1 rounded-md text-xs font-mono font-semibold bg-beige-200 hover:bg-beige-500 text-harkat-700 border border-beige-600 transition">202401001</button>
                                    <button type="button" onclick="fillNim('202401002')" class="px-2.5 py-1 rounded-md text-xs font-mono font-semibold bg-beige-200 hover:bg-beige-500 text-harkat-700 border border-beige-600 transition">202401002</button>
                                    <button type="button" onclick="fillNim('202401003')" class="px-2.5 py-1 rounded-md text-xs font-mono font-semibold bg-beige-200 hover:bg-beige-500 text-harkat-700 border border-beige-600 transition">202401003</button>
                                </div>
                            </div>
                        </form>

                        <!-- Student Card Result -->
                        <div id="studentCardContainer" class="mt-6">
                            <!-- Empty / Not verified placeholder -->
                            <div id="studentPlaceholder" class="p-6 rounded-xl border border-dashed border-beige-600 bg-beige-100/50 text-center text-neutral-500">
                                <svg class="w-10 h-10 mx-auto mb-2 text-beige-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-xs">Silakan periksa NIM Anda terlebih dahulu sebelum memilih layanan</p>
                            </div>

                            <!-- Student Info Card (Visible upon success) -->
                            <div id="studentInfoCard" class="hidden bg-gradient-to-br from-beige-200/80 to-white border border-harkat-700/30 rounded-xl p-5 shadow-sm">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-full bg-harkat-700 border border-harkat-800 flex items-center justify-center text-beige-200 font-bold text-lg shadow-sm">
                                            <span id="studentAvatar">M</span>
                                        </div>
                                        <div>
                                            <h4 id="studentNama" class="text-base font-bold text-harkat-800">Nama Mahasiswa</h4>
                                            <p id="studentNimDisplay" class="text-xs font-mono font-semibold text-harkat-600">NIM: -</p>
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

                            <!-- Student Error / Not Found Alert -->
                            <div id="studentErrorAlert" class="hidden mt-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-3">
                                <svg class="w-5 h-5 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <div>
                                    <span class="font-bold block" id="studentErrorTitle">Mahasiswa Tidak Ditemukan</span>
                                    <span id="studentErrorMessage">Pastikan nomor NIM yang Anda masukkan sudah terdaftar.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Pilih Layanan & Ambil Tiket -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-beige-500/70 text-harkat-700 font-bold flex items-center justify-center border border-beige-600 text-sm">
                                    2
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-harkat-700">Pilih Layanan Akademik</h3>
                                    <p class="text-xs text-neutral-500">Pilih salah satu layanan yang ingin Anda tuju</p>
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
                                <svg class="w-6 h-6 animate-spin mx-auto mb-2 text-harkat-700" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Memuat daftar layanan akademik...
                            </div>
                        </div>

                        <!-- Take Ticket Action Footer -->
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
        </section>

        <!-- ======================================================== -->
        <!-- TAB 2: MONITORING & PETUGAS LOKET -->
        <!-- ======================================================== -->
        <section id="tab-monitoring" class="tab-content hidden space-y-8">
            <!-- Header Bar -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-harkat-700 flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
                        Monitoring Antrean & Kontrol Loket
                    </h2>
                    <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                        Tampilan antrean aktif hari ini & konsol pemanggilan nomor antrean untuk petugas loket.
                    </p>
                </div>
                <div class="flex items-center gap-3">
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
                            placeholder="Contoh: Bpk. Ahmad" 
                            value="Petugas Akademik"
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

            <!-- Display Screen / Live Monitoring View -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Sedang Dipanggil (Called) Cards -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold text-harkat-700 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                Sedang Dipanggil Saat Ini
                            </h3>
                            <span id="calledCountBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">0 Aktif</span>
                        </div>

                        <!-- Active Called Tickets Container -->
                        <div id="calledTicketsContainer" class="space-y-4">
                            <!-- Empty placeholder -->
                            <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                                <svg class="w-12 h-12 mx-auto mb-2 text-beige-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                <p class="text-sm font-semibold text-neutral-600">Belum ada antrean yang sedang dipanggil</p>
                                <p class="text-xs text-neutral-500 mt-1">Petugas dapat menekan tombol "Panggil Berikutnya" di atas</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Antrean Menunggu (Waiting) List -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold text-harkat-700 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                Antrean Menunggu Panggilan
                            </h3>
                            <span id="waitingCountBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-semibold">0 Menunggu</span>
                        </div>

                        <!-- Waiting Tickets Container -->
                        <div id="waitingTicketsContainer" class="space-y-2.5 max-h-[500px] overflow-y-auto pr-1">
                            <!-- Empty placeholder -->
                            <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                                <p class="text-sm font-semibold text-neutral-600">Tidak ada antrean menunggu</p>
                                <p class="text-xs text-neutral-500 mt-1">Semua mahasiswa telah dilayani</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======================================================== -->
        <!-- TAB 3: KELOLA LAYANAN -->
        <!-- ======================================================== -->
        <section id="tab-services" class="tab-content hidden space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border border-beige-600/80 rounded-2xl p-6 shadow-sm">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-harkat-700">Kelola Data Layanan Akademik</h2>
                    <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                        Tambah atau hapus data kategori layanan akademik via API RESTful (/api/v1/services)
                    </p>
                </div>
                <button 
                    onclick="openAddServiceModal()" 
                    class="px-4 py-2.5 bg-harkat-700 hover:bg-harkat-500 text-beige-200 rounded-xl text-sm font-bold shadow-md shadow-harkat-900/20 flex items-center gap-2 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Layanan Baru</span>
                </button>
            </div>

            <!-- Table of Services -->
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
        </section>
    </main>

    <!-- Footer (Harkat Negeri Primary Maroon #681727) -->
    <footer class="bg-harkat-700 border-t-4 border-beige-500 py-6 mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-beige-200/90">
            Sistem Antrean Akademik &copy; 2026. Didukung oleh Laravel REST API & Tailwind CSS.
        </div>
    </footer>

    <!-- ======================================================== -->
    <!-- MODAL 1: TIKET ANTREAN MAHASISWA (PRINTABLE RECEIPT) -->
    <!-- ======================================================== -->
    <div id="ticketModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm">
        <div id="printableTicketModal" class="bg-white text-neutral-900 rounded-3xl max-w-sm w-full p-6 shadow-2xl relative overflow-hidden border border-beige-600">
            <!-- Cutout Circles Decorative -->
            <div class="absolute -left-3 top-28 w-6 h-6 bg-neutral-900/70 rounded-full no-print"></div>
            <div class="absolute -right-3 top-28 w-6 h-6 bg-neutral-900/70 rounded-full no-print"></div>

            <div class="text-center pb-5 border-b-2 border-dashed border-beige-600">
                <span class="text-[11px] font-bold uppercase tracking-widest text-harkat-700">Tiket Antrean Akademik</span>
                <h3 class="text-lg font-extrabold text-harkat-800">UNIVERSITAS HARKAT NEGERI</h3>
                <p id="ticketCreatedAt" class="text-xs text-neutral-500 mt-1">16 Nov 2026, 19:45 WIB</p>
            </div>

            <!-- Big Ticket Number -->
            <div class="py-6 text-center">
                <span class="text-xs uppercase font-semibold text-neutral-500 tracking-wider">Nomor Antrean Anda</span>
                <div id="ticketNumberDisplay" class="font-mono text-5xl font-black text-harkat-700 my-2 tracking-tight">
                    AKD-001
                </div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-beige-200 text-harkat-700 border border-beige-600">
                    <span class="w-2 h-2 rounded-full bg-harkat-700 animate-ping"></span>
                    <span id="ticketStatusDisplay">Menunggu Panggilan</span>
                </div>
            </div>

            <!-- Ticket Details -->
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

            <!-- Modal Action Buttons (Hidden on Print) -->
            <div class="mt-6 flex gap-2 no-print">
                <button 
                    onclick="window.print()" 
                    class="flex-1 py-2.5 rounded-xl text-xs font-bold bg-harkat-700 hover:bg-harkat-500 text-beige-200 flex items-center justify-center gap-1.5 shadow-sm transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Tiket</span>
                </button>
                <button 
                    onclick="closeTicketModal()" 
                    class="px-4 py-2.5 rounded-xl text-xs font-bold bg-beige-200 hover:bg-beige-500 text-harkat-800 border border-beige-600 transition"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: TAMBAH LAYANAN BARU -->
    <!-- ======================================================== -->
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

    <!-- ======================================================== -->
    <!-- JAVASCRIPT LOGIC (FETCH API INTEGRATION) -->
    <!-- ======================================================== -->
    <script>
        // API Base URL
        const API_BASE = '/api/v1';

        // State Store
        let state = {
            verifiedStudent: null,
            services: [],
            selectedServiceId: null,
            counters: [],
            tickets: [],
            lastCalledTicket: null,
            audioEnabled: true,
            activeTab: 'kios',
            pollingInterval: null
        };

        // Initialize App
        document.addEventListener('DOMContentLoaded', () => {
            initClock();
            loadServices();
            loadCounters();
            loadTickets();

            // Auto-refresh tickets queue every 6 seconds
            state.pollingInterval = setInterval(() => {
                if (state.activeTab === 'monitoring' || state.activeTab === 'kios') {
                    loadTickets(false); // silent refresh
                }
            }, 6000);
        });

        // ----------------------------------------------------
        // Tab Navigation
        // ----------------------------------------------------
        function switchTab(tabName) {
            state.activeTab = tabName;
            
            // Toggle active classes on tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.className = 'tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center gap-2 text-beige-200/80 hover:text-white hover:bg-harkat-900/70';
            });
            document.querySelectorAll('.tab-btn-m').forEach(btn => {
                btn.className = 'tab-btn-m flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold text-beige-200 bg-harkat-800 border border-harkat-900';
            });

            const activeBtn = document.getElementById(`tab-btn-${tabName}`);
            if (activeBtn) {
                activeBtn.className = 'tab-btn px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-beige-200 text-harkat-800 shadow-sm';
            }
            const activeBtnM = document.getElementById(`tab-btn-${tabName}-m`);
            if (activeBtnM) {
                activeBtnM.className = 'tab-btn-m flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold bg-beige-200 text-harkat-800 shadow-sm';
            }

            // Hide/Show tab contents
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            const targetContent = document.getElementById(`tab-${tabName}`);
            if (targetContent) {
                targetContent.classList.remove('hidden');
            }

            if (tabName === 'services') {
                renderServicesTable();
            } else if (tabName === 'monitoring') {
                loadTickets();
            }
        }

        // ----------------------------------------------------
        // Live Clock
        // ----------------------------------------------------
        function initClock() {
            const update = () => {
                const now = new Date();
                const clockEl = document.getElementById('liveClock');
                const dateEl = document.getElementById('liveDate');
                if (clockEl) {
                    clockEl.textContent = now.toLocaleTimeString('id-ID', { hour12: false }) + ' WIB';
                }
                if (dateEl) {
                    dateEl.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' });
                }
            };
            update();
            setInterval(update, 1000);
        }

        // ----------------------------------------------------
        // Audio & Chime
        // ----------------------------------------------------
        function toggleAudio() {
            state.audioEnabled = !state.audioEnabled;
            const icon = document.getElementById('audioIcon');
            const text = document.getElementById('audioText');
            if (state.audioEnabled) {
                icon.textContent = '🔊';
                text.textContent = 'Suara Aktif';
                showToast('Fitur suara pengumuman diaktifkan', 'info');
            } else {
                icon.textContent = '🔇';
                text.textContent = 'Suara Nonaktif';
                showToast('Fitur suara pengumuman dinonaktifkan', 'warning');
            }
        }

        function playChimeThenSpeak(textToSpeak) {
            if (!state.audioEnabled) return;

            try {
                // Web Audio API Ding-Dong
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const playTone = (freq, start, duration) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + start);
                    gain.gain.setValueAtTime(0.3, ctx.currentTime + start);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + start + duration);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + start);
                    osc.stop(ctx.currentTime + start + duration);
                };

                // Play pleasant 2-tone airport chime
                playTone(587.33, 0, 0.4); // D5
                playTone(880.00, 0.35, 0.7); // A5

                // Speech synthesis after chime
                setTimeout(() => {
                    if ('speechSynthesis' in window) {
                        window.speechSynthesis.cancel();
                        const utterance = new SpeechSynthesisUtterance(textToSpeak);
                        utterance.lang = 'id-ID';
                        utterance.rate = 0.9;
                        utterance.pitch = 1.0;
                        window.speechSynthesis.speak(utterance);
                    }
                }, 900);
            } catch (e) {
                console.warn('Audio context error:', e);
            }
        }

        // ----------------------------------------------------
        // Toast Notifications
        // ----------------------------------------------------
        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const toast = document.createElement('div');
            const colors = {
                success: 'bg-emerald-700 text-white border-emerald-800',
                error: 'bg-rose-700 text-white border-rose-800',
                warning: 'bg-amber-600 text-white border-amber-700',
                info: 'bg-harkat-700 text-beige-200 border-harkat-900',
            }[type] || 'bg-harkat-800 text-beige-200 border-harkat-900';

            toast.className = `${colors} border px-4 py-3 rounded-xl shadow-xl flex items-center gap-3 text-xs font-semibold pointer-events-auto transform translate-y-2 opacity-0 transition-all duration-300`;
            toast.innerHTML = `
                <span>${message}</span>
            `;

            container.appendChild(toast);
            setTimeout(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('translate-y-2', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // ----------------------------------------------------
        // 1. KIOS MAHASISWA: CEK NIM (GET /api/v1/mahasiswa/{nim})
        // ----------------------------------------------------
        function fillNim(nim) {
            const input = document.getElementById('inputNim');
            if (input) {
                input.value = nim;
                handleCheckNim(new Event('submit'));
            }
        }

        async function handleCheckNim(e) {
            if (e) e.preventDefault();
            const nim = document.getElementById('inputNim').value.trim();
            if (!nim) return;

            const btnText = document.getElementById('btnCheckNimText');
            const spinner = document.getElementById('btnCheckNimSpinner');
            const btn = document.getElementById('btnCheckNim');

            btn.disabled = true;
            btnText.classList.add('hidden');
            spinner.classList.remove('hidden');

            // Hide previous results
            document.getElementById('studentPlaceholder').classList.add('hidden');
            document.getElementById('studentInfoCard').classList.add('hidden');
            document.getElementById('studentErrorAlert').classList.add('hidden');

            try {
                const response = await fetch(`${API_BASE}/mahasiswa/${encodeURIComponent(nim)}`, {
                    headers: { 'Accept': 'application/json' }
                });

                const result = await response.json();

                if (response.ok && result.success && result.data) {
                    state.verifiedStudent = result.data;

                    // Populate Card
                    document.getElementById('studentNama').textContent = result.data.nama;
                    document.getElementById('studentNimDisplay').textContent = `NIM: ${result.data.nim}`;
                    document.getElementById('studentProdi').textContent = result.data.prodi || '-';
                    document.getElementById('studentAvatar').textContent = (result.data.nama || 'M').charAt(0).toUpperCase();
                    document.getElementById('studentStatusBadge').textContent = result.data.status || 'Aktif';
                    document.getElementById('studentSource').textContent = result.source || 'Lokal';

                    document.getElementById('studentInfoCard').classList.remove('hidden');
                    showToast(`Mahasiswa diverifikasi: ${result.data.nama}`, 'success');
                } else {
                    state.verifiedStudent = null;
                    document.getElementById('studentErrorMessage').textContent = result.message || 'NIM tidak ditemukan dalam database.';
                    document.getElementById('studentErrorAlert').classList.remove('hidden');
                    showToast(result.message || 'Mahasiswa tidak ditemukan', 'error');
                }
            } catch (err) {
                state.verifiedStudent = null;
                document.getElementById('studentErrorMessage').textContent = 'Gagal menghubungi server API.';
                document.getElementById('studentErrorAlert').classList.remove('hidden');
                showToast('Gagal terhubung ke API Mahasiswa', 'error');
            } finally {
                btn.disabled = false;
                btnText.classList.remove('hidden');
                spinner.classList.add('hidden');
                updateTakeTicketButtonState();
            }
        }

        // ----------------------------------------------------
        // 2. KIOS MAHASISWA: DAFTAR LAYANAN (GET /api/v1/services)
        // ----------------------------------------------------
        async function loadServices() {
            try {
                const response = await fetch(`${API_BASE}/services`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();
                
                // Result from ServiceResource::collection is { data: [...] }
                state.services = result.data || [];
                renderServiceGrid();
                renderServicesTable();
            } catch (err) {
                console.error('Error fetching services:', err);
                const grid = document.getElementById('serviceGrid');
                if (grid) {
                    grid.innerHTML = `
                        <div class="col-span-full py-8 text-center text-rose-700 text-sm">
                            Gagal memuat layanan akademik. Periksa koneksi backend API.
                        </div>
                    `;
                }
            }
        }

        function renderServiceGrid() {
            const grid = document.getElementById('serviceGrid');
            if (!grid) return;

            const activeServices = state.services.filter(s => s.is_active);

            if (activeServices.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full py-8 text-center text-neutral-500 text-sm">
                        Belum ada layanan aktif yang tersedia saat ini.
                    </div>
                `;
                return;
            }

            grid.innerHTML = activeServices.map(service => {
                const isSelected = state.selectedServiceId === service.id;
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
                                <span class="text-[11px] text-neutral-500 flex items-center gap-1">
                                    ⏱️ ~${service.estimated_duration || 15} mnt
                                </span>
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
            state.selectedServiceId = serviceId;
            const s = state.services.find(item => item.id === serviceId);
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
            const canTake = Boolean(state.verifiedStudent && state.selectedServiceId);
            btn.disabled = !canTake;
        }

        // ----------------------------------------------------
        // 3. KIOS MAHASISWA: AMBIL TIKET (POST /api/v1/tickets)
        // ----------------------------------------------------
        async function handleTakeTicket() {
            if (!state.verifiedStudent || !state.selectedServiceId) {
                showToast('Lengkapi verifikasi NIM dan pilih layanan terlebih dahulu!', 'warning');
                return;
            }

            const btn = document.getElementById('btnTakeTicket');
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Mencetak Tiket...</span>
            `;

            try {
                const response = await fetch(`${API_BASE}/tickets`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        service_id: state.selectedServiceId,
                        student_nim: state.verifiedStudent.nim,
                    })
                });

                const result = await response.json();

                if (response.status === 201 && result.data) {
                    const ticket = result.data;
                    showTicketModal(ticket);
                    showToast(`Tiket ${ticket.ticket_number} berhasil diambil!`, 'success');
                    
                    // Refresh queues
                    loadTickets();
                } else {
                    const errMsg = result.message || 'Gagal mengambil nomor tiket.';
                    showToast(errMsg, 'error');
                }
            } catch (err) {
                console.error('Error taking ticket:', err);
                showToast('Terjadi kesalahan jaringan saat mengambil tiket.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    <span>Ambil Tiket Antrean</span>
                `;
                updateTakeTicketButtonState();
            }
        }

        function showTicketModal(ticket) {
            const modal = document.getElementById('ticketModal');
            if (!modal) return;

            document.getElementById('ticketNumberDisplay').textContent = ticket.ticket_number;
            document.getElementById('ticketServiceName').textContent = ticket.service?.name || '-';
            document.getElementById('ticketStudentNim').textContent = ticket.student_nim;
            document.getElementById('ticketStudentNama').textContent = state.verifiedStudent?.nama || '-';
            document.getElementById('ticketDuration').textContent = `${ticket.service?.estimated_duration || 15} Menit`;
            document.getElementById('ticketCreatedAt').textContent = new Date(ticket.created_at || Date.now()).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) + ' WIB';
            
            modal.classList.remove('hidden');
        }

        function closeTicketModal() {
            const modal = document.getElementById('ticketModal');
            if (modal) modal.classList.add('hidden');
        }

        // ----------------------------------------------------
        // 4. MONITORING: DAFTAR TIKET (GET /api/v1/tickets)
        // ----------------------------------------------------
        async function loadTickets(showLoading = true) {
            try {
                const response = await fetch(`${API_BASE}/tickets`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();
                state.tickets = result.data || [];

                renderMonitoringScreen();
            } catch (err) {
                console.error('Error loading tickets:', err);
            }
        }

        function renderMonitoringScreen() {
            const calledTickets = state.tickets.filter(t => t.status === 'called');
            const waitingTickets = state.tickets.filter(t => t.status === 'waiting');

            // Badges
            const calledBadge = document.getElementById('calledCountBadge');
            const waitingBadge = document.getElementById('waitingCountBadge');
            if (calledBadge) calledBadge.textContent = `${calledTickets.length} Sedang Dilayani`;
            if (waitingBadge) waitingBadge.textContent = `${waitingTickets.length} Menunggu`;

            // Render Called Container
            const calledContainer = document.getElementById('calledTicketsContainer');
            if (calledContainer) {
                if (calledTickets.length === 0) {
                    calledContainer.innerHTML = `
                        <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                            <p class="text-sm font-semibold text-neutral-600">Belum ada antrean yang sedang dipanggil</p>
                            <p class="text-xs text-neutral-500 mt-1">Petugas dapat menekan tombol "Panggil Berikutnya" di atas</p>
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
            }

            // Render Waiting Container
            const waitingContainer = document.getElementById('waitingTicketsContainer');
            if (waitingContainer) {
                if (waitingTickets.length === 0) {
                    waitingContainer.innerHTML = `
                        <div class="py-12 text-center text-neutral-500 bg-beige-100/60 rounded-xl border border-dashed border-beige-600">
                            <p class="text-sm font-semibold text-neutral-600">Tidak ada antrean menunggu</p>
                            <p class="text-xs text-neutral-500 mt-1">Semua antrean telah dilayani</p>
                        </div>
                    `;
                } else {
                    waitingContainer.innerHTML = waitingTickets.map((t, idx) => {
                        return `
                            <div class="bg-beige-100/70 border border-beige-600/80 rounded-xl p-3.5 flex items-center justify-between hover:border-harkat-500 transition">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-lg bg-beige-500 text-harkat-800 text-xs font-bold flex items-center justify-center">
                                        #${idx + 1}
                                    </span>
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
                        `;
                    }).join('');
                }
            }
        }

        // ----------------------------------------------------
        // 5. PETUGAS LOKET: PANGGIL ANTREAN (POST /api/v1/tickets/call-next)
        // ----------------------------------------------------
        async function loadCounters() {
            try {
                const response = await fetch(`${API_BASE}/counters`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();
                state.counters = result.data || [];

                const select = document.getElementById('selectCounter');
                if (select) {
                    if (state.counters.length === 0) {
                        select.innerHTML = '<option value="">-- Tidak ada loket aktif --</option>';
                    } else {
                        select.innerHTML = state.counters.map(c => `
                            <option value="${c.id}">${escapeHtml(c.name)} (${c.counter_number})</option>
                        `).join('');
                    }
                }
            } catch (err) {
                console.error('Error fetching counters:', err);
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
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        counter_id: parseInt(counterId),
                        officer_name: officerName,
                    })
                });

                const result = await response.json();

                if (response.ok && result.data) {
                    state.lastCalledTicket = result.data;
                    const ticketNum = result.data.ticket_number;
                    const counterName = result.data.counter?.name || `Loket ${counterId}`;

                    showToast(`Memanggil: ${ticketNum} menuju ${counterName}`, 'success');

                    // Voice announcement:
                    // Separate letters and digits for clear pronunciation, e.g. "A K D 0 0 1"
                    const formattedTicketForVoice = ticketNum.split('').join(' ');
                    const announcementText = `Nomor antrean, ${formattedTicketForVoice}, silakan menuju ke ${counterName}`;
                    playChimeThenSpeak(announcementText);

                    // Refresh queues
                    loadTickets();
                } else if (response.status === 409) {
                    // Queue empty
                    showToast(result.message || 'Tidak ada antrean yang menunggu.', 'info');
                } else {
                    const msg = result.message || 'Gagal memanggil antrean.';
                    showToast(msg, 'error');
                }
            } catch (err) {
                console.error('Error calling next ticket:', err);
                showToast('Terjadi kesalahan jaringan saat memanggil antrean.', 'error');
            } finally {
                btn.disabled = false;
                btnText.textContent = 'Panggil Berikutnya';
            }
        }

        function handleRecall() {
            if (!state.lastCalledTicket) {
                showToast('Belum ada antrean yang pernah dipanggil di sesi ini.', 'warning');
                return;
            }
            const ticketNum = state.lastCalledTicket.ticket_number;
            const counterName = state.lastCalledTicket.counter?.name || 'Loket Pelayanan';
            const formattedTicketForVoice = ticketNum.split('').join(' ');
            const announcementText = `Panggilan ulang. Nomor antrean, ${formattedTicketForVoice}, silakan menuju ke ${counterName}`;
            playChimeThenSpeak(announcementText);
            showToast(`Memanggil ulang: ${ticketNum}`, 'info');
        }

        // ----------------------------------------------------
        // 6. KELOLA LAYANAN: TABEL, TAMBAH, HAPUS (CRUD)
        // ----------------------------------------------------
        function renderServicesTable() {
            const tbody = document.getElementById('servicesTableBody');
            if (!tbody) return;

            if (state.services.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-neutral-500">
                            Belum ada data layanan di database. Klik "Tambah Layanan Baru" untuk menambahkan.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = state.services.map(s => {
                return `
                    <tr class="hover:bg-beige-100/80 transition">
                        <td class="px-6 py-4 font-mono font-bold text-harkat-700">
                            ${escapeHtml(s.code)}
                        </td>
                        <td class="px-6 py-4 font-semibold text-neutral-900">
                            ${escapeHtml(s.name)}
                        </td>
                        <td class="px-6 py-4 text-xs text-neutral-600 max-w-xs truncate">
                            ${escapeHtml(s.description || '-')}
                        </td>
                        <td class="px-6 py-4 text-center font-mono text-xs text-neutral-700">
                            ${s.estimated_duration || 15} Menit
                        </td>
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
                `;
            }).join('');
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
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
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
                    loadServices(); // reload both table & kiosk cards
                } else {
                    const msg = result.message || Object.values(result.errors || {}).flat().join(', ') || 'Gagal menyimpan layanan.';
                    showToast(msg, 'error');
                }
            } catch (err) {
                console.error('Error creating service:', err);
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
                    headers: { 'Accept': 'application/json' }
                });

                if (response.status === 204 || response.ok) {
                    showToast(`Layanan "${serviceName}" berhasil dihapus.`, 'info');
                    loadServices();
                } else {
                    const result = await response.json().catch(() => ({}));
                    showToast(result.message || 'Gagal menghapus layanan.', 'error');
                }
            } catch (err) {
                console.error('Error deleting service:', err);
                showToast('Terjadi kesalahan jaringan saat menghapus layanan.', 'error');
            }
        }

        // Helper: escape HTML to prevent XSS
        function escapeHtml(str) {
            if (!str) return '';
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
