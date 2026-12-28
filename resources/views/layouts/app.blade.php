<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Antrean Akademik') — Universitas Harkat Negeri</title>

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
    </style>
    @stack('styles')
</head>
<body class="bg-beige-100 text-neutral-900 min-h-screen flex flex-col font-sans antialiased selection:bg-harkat-700 selection:text-beige-200">

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed top-5 right-5 z-50 flex flex-col gap-3 pointer-events-none"></div>

    <!-- Top Institutional Utility Bar -->
    <div class="bg-harkat-800 text-beige-200 text-xs no-print border-b border-harkat-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between gap-4">
            <span class="font-medium tracking-wide text-beige-200/90 truncate">Universitas Harkat Negeri &bull; Layanan Antrean Akademik</span>
            <div class="flex items-center gap-3 flex-shrink-0">
                <div class="hidden sm:flex items-center gap-2 text-beige-200/90">
                    <span id="liveDate" class="text-[11px]">Memuat tanggal...</span>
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

    <!-- Navigation Header -->
    <header class="bg-harkat-700 border-b-4 border-beige-500 sticky top-0 z-40 shadow-md no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                <!-- Brand / Logo -->
                <a href="{{ route('portal') }}" class="flex items-center space-x-3 group">
                    <div class="w-11 h-11 rounded-xl bg-harkat-900 border border-beige-200/25 flex items-center justify-center shadow-md group-hover:bg-harkat-800 transition">
                        <svg class="w-6 h-6 text-beige-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-lg sm:text-xl font-bold text-white tracking-tight">Antrean Akademik</span>
                            <span class="hidden sm:inline text-[10px] font-semibold uppercase px-2 py-0.5 rounded bg-harkat-900/80 text-beige-200 border border-beige-200/25">REST API v1</span>
                        </div>
                        <p class="text-[11px] sm:text-xs text-beige-200/80">@yield('header_subtitle', 'Layanan Antrean Terintegrasi Mahasiswa & Petugas')</p>
                    </div>
                </a>

                <!-- Role-Aware Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1 bg-harkat-800/90 p-1.5 rounded-xl border border-harkat-900">
                    <a href="{{ route('portal') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ request()->routeIs('portal') ? 'bg-beige-200 text-harkat-800 shadow-sm' : 'text-beige-200/85 hover:text-white hover:bg-harkat-900/70' }}">
                        Portal
                    </a>

                    @auth
                        @if(auth()->user()->isMahasiswa())
                            <a href="{{ route('mahasiswa.dashboard') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-beige-200 text-harkat-800 shadow-sm' : 'text-beige-200/85 hover:text-white hover:bg-harkat-900/70' }}">
                                Kios Mahasiswa
                            </a>
                        @endif

                        @if(auth()->user()->isPetugas() || auth()->user()->isAdmin())
                            <a href="{{ route('petugas.dashboard') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ request()->routeIs('petugas.dashboard') ? 'bg-beige-200 text-harkat-800 shadow-sm' : 'text-beige-200/85 hover:text-white hover:bg-harkat-900/70' }}">
                                Panel Petugas
                            </a>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ request()->routeIs('admin.dashboard') ? 'bg-beige-200 text-harkat-800 shadow-sm' : 'text-beige-200/85 hover:text-white hover:bg-harkat-900/70' }}">
                                Kelola Layanan
                            </a>
                        @endif
                    @endauth

                    <a href="{{ route('display') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ request()->routeIs('display') ? 'bg-beige-200 text-harkat-800 shadow-sm' : 'text-beige-200/85 hover:text-white hover:bg-harkat-900/70' }}">
                        Layar Monitor
                    </a>
                    <a href="{{ route('api.docs') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ request()->routeIs('api.docs') ? 'bg-beige-200 text-harkat-800 shadow-sm' : 'text-beige-200/85 hover:text-white hover:bg-harkat-900/70' }}">
                        API Docs
                    </a>
                </nav>

                <!-- Right Auth Actions -->
                <div class="flex items-center gap-2.5">
                    @auth
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-xs font-bold text-white leading-tight">{{ auth()->user()->name }}</span>
                            <span class="text-[11px] text-beige-200/80">{{ auth()->user()->roleLabel() }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-harkat-900 hover:bg-harkat-500 text-beige-200 border border-beige-200/25 transition flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    @else
                        @if(!request()->routeIs('login'))
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-xs font-bold bg-beige-200 hover:bg-beige-400 text-harkat-800 transition shadow-sm">
                                Masuk / Login
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Mobile Navigation Links -->
            <div class="flex md:hidden overflow-x-auto pb-3 gap-2">
                <a href="{{ route('portal') }}" class="flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold {{ request()->routeIs('portal') ? 'bg-beige-200 text-harkat-800' : 'text-beige-200 bg-harkat-800 border border-harkat-900' }}">Portal</a>
                @auth
                    @if(auth()->user()->isMahasiswa())
                        <a href="{{ route('mahasiswa.dashboard') }}" class="flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-beige-200 text-harkat-800' : 'text-beige-200 bg-harkat-800 border border-harkat-900' }}">Kios Mahasiswa</a>
                    @endif
                    @if(auth()->user()->isPetugas() || auth()->user()->isAdmin())
                        <a href="{{ route('petugas.dashboard') }}" class="flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold {{ request()->routeIs('petugas.dashboard') ? 'bg-beige-200 text-harkat-800' : 'text-beige-200 bg-harkat-800 border border-harkat-900' }}">Panel Petugas</a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-beige-200 text-harkat-800' : 'text-beige-200 bg-harkat-800 border border-harkat-900' }}">Kelola Layanan</a>
                    @endif
                @endauth
                <a href="{{ route('display') }}" class="flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold {{ request()->routeIs('display') ? 'bg-beige-200 text-harkat-800' : 'text-beige-200 bg-harkat-800 border border-harkat-900' }}">Layar Monitor</a>
                <a href="{{ route('api.docs') }}" class="flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold {{ request()->routeIs('api.docs') ? 'bg-beige-200 text-harkat-800' : 'text-beige-200 bg-harkat-800 border border-harkat-900' }}">API Docs</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center justify-between">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-harkat-700 border-t-4 border-beige-500 py-6 mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-beige-200/90">
            Sistem Antrean Akademik &copy; 2026 &mdash; Universitas Harkat Negeri. Didukung oleh Laravel REST API &amp; Tailwind CSS.
        </div>
    </footer>

    <!-- Shared Base Script -->
    <script>
        const API_BASE = '/api/v1';

        function apiHeaders(includeJson = false) {
            const headers = {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            };
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }
            if (includeJson) {
                headers['Content-Type'] = 'application/json';
            }
            return headers;
        }

        document.addEventListener('DOMContentLoaded', () => {
            initClock();
        });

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
            toast.innerHTML = `<span>${escapeHtml(message)}</span>`;

            container.appendChild(toast);
            setTimeout(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('translate-y-2', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        function playChimeThenSpeak(textToSpeak, audioEnabled = true) {
            if (!audioEnabled) return;

            try {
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

                playTone(587.33, 0, 0.4);
                playTone(880.00, 0.35, 0.7);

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
    @stack('scripts')
</body>
</html>
