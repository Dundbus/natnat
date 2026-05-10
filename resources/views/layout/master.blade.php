<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS (Vite) & Scripts offline -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* ─── Custom Scrollbar ──────────────────────────────────────────── */
        .custom-scroll::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 5px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* ─── Dark Mode Toggle Button ───────────────────────────────────── */
        #dark-toggle { transition: all .3s; }

        /* ─── Dark Mode: hanya background halaman yang gelap ─────────────── */
        html.dark body               { background: linear-gradient(135deg, #000000 0%, #030d1e 100%) !important; -webkit-font-smoothing: antialiased; }

        /* Background halaman utama (sekitar card) → gelap */
        html.dark .bg-slate-50       { background: transparent !important; }

        /* Header → gelap */
        html.dark header             { background-color: rgba(15,23,42,.98) !important; border-color: #334155 !important; backdrop-filter: none !important; }
        html.dark header .text-slate-800 { color: #f1f5f9 !important; }
        html.dark header .text-slate-700 { color: #e2e8f0 !important; }
        html.dark header .text-slate-500 { color: #94a3b8 !important; }
        html.dark header .text-slate-400 { color: #94a3b8 !important; }
        html.dark header .border-slate-200 { border-color: #334155 !important; }
        html.dark header .hover\:bg-slate-100:hover { background-color: #1e293b !important; }

        /* Dropdown profile menu → gelap */
        html.dark header .bg-white.border  { background-color: #1e293b !important; border-color: #334155 !important; }
        html.dark header .bg-slate-50\/50  { background-color: rgba(30,41,59,.5) !important; }
        html.dark header .text-slate-900   { color: #f1f5f9 !important; }
        html.dark header .text-slate-600   { color: #94a3b8 !important; }
        html.dark header .ring-slate-200   { --tw-ring-color: #334155 !important; }
        html.dark header span.text-slate-700 { color: #e2e8f0 !important; }

        /* Footer → gelap */
        html.dark footer             { background-color: #0f172a !important; border-color: #1e293b !important; }
        html.dark footer *           { color: #475569 !important; }

        /* SweetAlert → gelap */
        html.dark .swal2-popup       { background-color: #1e293b !important; color: #1e293b !important; border: 1px solid #334155; }
        html.dark .swal2-title       { color: #0f172a !important; }
        html.dark .swal2-html-container { color: #334155 !important; }
    </style>
</head>

<body
    class="bg-gradient-to-br from-slate-50 to-blue-50 text-slate-900 antialiased selection:bg-blue-600 selection:text-white flex h-screen overflow-hidden"
    x-data="{ sidebarOpen: false }">

    <!-- Mobile Screen Overlay -->
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-slate-900/80 backdrop-blur-sm lg:hidden"
        @click="sidebarOpen = false"></div>

    <!-- Sidebar Menu (Kiri) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-56 flex flex-col shrink-0 transition-transform duration-300 ease-in-out bg-gradient-to-b from-blue-950 to-black backdrop-blur-xl border-r border-blue-900/40 lg:translate-x-0 lg:static">

        <!-- Logo Area -->
        <div class="flex items-center justify-center h-20 px-6 border-b border-slate-800/60 shrink-0">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="LIBY Logo" class="w-10 h-10 object-contain">
                <span
                    class="text-xl font-bold tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400 uppercase">
                    {{ config('app.name', 'LIBY') }}
                </span>
            </div>
        </div>

        <!-- Navigation Links (Slide Bar Menu) -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto sidebar-scroll">

            <!-- Dashboard -->
            <a href="{{ url('/') }}"
                class="flex items-center px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl {{ request()->is('/') ? 'bg-blue-500/10 text-blue-400' : 'text-slate-400 hover:bg-blue-900/30 hover:text-white' }} group relative">
                @if(request()->is('/'))
                    <div class="absolute left-0 w-1 h-7 bg-blue-500 rounded-r-md"></div>
                @endif
                <i data-lucide="layout-dashboard" class="w-6 h-6 mr-4 transition-transform group-hover:scale-110"></i>
                <span>Dashboard</span>
            </a>

            <!-- Label: Master Data -->
            <p class="px-4 pt-5 pb-2 text-sm font-semibold tracking-wider text-slate-500 uppercase">Master Data</p>

            <a href="{{ url('/siswa') }}"
                class="flex items-center px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl {{ request()->is('siswa*') ? 'bg-blue-900/50 text-white' : 'text-slate-400 hover:bg-blue-900/30 hover:text-white' }} group relative">
                @if(request()->is('siswa*'))
                    <div class="absolute left-0 w-1 h-7 bg-blue-500 rounded-r-md"></div>
                @endif
                <i data-lucide="users" class="w-6 h-6 mr-4 transition-transform group-hover:scale-110"></i>
                <span>Data Siswa</span>
            </a>

            <a href="{{ url('/buku') }}"
                class="flex items-center px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl {{ request()->is('buku*') ? 'bg-blue-900/50 text-white' : 'text-slate-400 hover:bg-blue-900/30 hover:text-white' }} group relative">
                @if(request()->is('buku*'))
                    <div class="absolute left-0 w-1 h-7 bg-blue-500 rounded-r-md"></div>
                @endif
                <i data-lucide="book" class="w-6 h-6 mr-4 transition-transform group-hover:scale-110"></i>
                <span>Data Buku</span>
            </a>

            <a href="{{ url('/kategori') }}"
                class="flex items-center px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl {{ request()->is('kategori*') ? 'bg-blue-900/50 text-white' : 'text-slate-400 hover:bg-blue-900/30 hover:text-white' }} group relative">
                @if(request()->is('kategori*'))
                    <div class="absolute left-0 w-1 h-7 bg-blue-500 rounded-r-md"></div>
                @endif
                <i data-lucide="tag" class="w-6 h-6 mr-4 transition-transform group-hover:scale-110"></i>
                <span>Kategori Buku</span>
            </a>

            <a href="{{ url('/user') }}"
                class="flex items-center px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl {{ request()->is('user*') ? 'bg-blue-900/50 text-white' : 'text-slate-400 hover:bg-blue-900/30 hover:text-white' }} group relative">
                @if(request()->is('user*'))
                    <div class="absolute left-0 w-1 h-7 bg-blue-500 rounded-r-md"></div>
                @endif
                <i data-lucide="user-cog" class="w-6 h-6 mr-4 transition-transform group-hover:scale-110"></i>
                <span>Data User</span>
            </a>

            <!-- Label: Transaksi -->
            <p class="px-4 pt-5 pb-2 text-sm font-semibold tracking-wider text-slate-500 uppercase">Transaksi</p>

            <a href="{{ url('/peminjaman') }}"
                class="flex items-center px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl {{ request()->is('peminjaman*') || request()->is('pengembalian*') ? 'bg-blue-900/50 text-white' : 'text-slate-400 hover:bg-blue-900/30 hover:text-white' }} group relative">
                @if(request()->is('peminjaman*') || request()->is('pengembalian*'))
                    <div class="absolute left-0 w-1 h-7 bg-blue-400 rounded-r-md"></div>
                @endif
                <i data-lucide="refresh-cw" class="w-6 h-6 mr-4 transition-transform group-hover:scale-110"></i>
                <span>Data Sirkulasi</span>
            </a>

            <!-- Label: Laporan -->
            <p class="px-4 pt-5 pb-2 text-sm font-semibold tracking-wider text-slate-500 uppercase">Laporan</p>

            <a href="{{ route('laporan.denda') }}"
                class="flex items-center px-4 py-3.5 text-base font-medium transition-all duration-200 rounded-xl {{ request()->is('laporan*') ? 'bg-blue-900/50 text-white' : 'text-slate-400 hover:bg-blue-900/30 hover:text-white' }} group relative">
                @if(request()->is('laporan*'))
                    <div class="absolute left-0 w-1 h-7 bg-blue-300 rounded-r-md"></div>
                @endif
                <i data-lucide="file-bar-chart" class="w-6 h-6 mr-4 transition-transform group-hover:scale-110"></i>
                <span>Laporan Denda</span>
            </a>

        </nav>

        <!-- Sidebar Bottom (User Summary) -->
        <div class="p-4 border-t border-slate-800/60 shrink-0">
            <div
                class="flex items-center gap-3 px-3 py-2 rounded-xl bg-slate-800/30 border border-slate-700/50 transition-colors hover:bg-slate-800/50 cursor-pointer">
                <div class="flex items-center justify-center w-9 h-9 text-white bg-blue-600 rounded-lg">
                    <span class="text-sm font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                </div>
                <i data-lucide="chevrons-up-down" class="w-4 h-4 text-slate-500"></i>
            </div>
        </div>
    </aside>

    <!-- Main Content wrapper -->
    <div class="flex flex-col flex-1 min-w-0 h-screen overflow-hidden transition-all duration-300 bg-gradient-to-br from-slate-50 to-blue-50">

        <!-- Header / Topbar -->
        <header
            class="shrink-0 z-30 flex items-center justify-between px-6 py-4 bg-white/90 backdrop-blur-md border-b border-blue-100/80 shadow-sm shadow-blue-200/20">
            <div class="flex items-center gap-4">
                <!-- Mobile menu toggle -->
                <button @click="sidebarOpen = true"
                    class="p-2 text-slate-500 transition-colors rounded-lg hover:bg-slate-100 focus:outline-none lg:hidden">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>

                <!-- Page Header Title -->
                <h1 class="text-xl font-bold text-slate-800 tracking-tight lg:ml-0">
                    @yield('header_title', 'Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-4">
                <!-- Notification Bell -->
                <button
                    class="relative p-2 text-slate-400 transition-colors rounded-full hover:bg-slate-100 hover:text-slate-600 focus:outline-none">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
                </button>

                <!-- Dark Mode Toggle -->
                <button id="dark-toggle" title="Toggle Dark Mode"
                    class="relative p-2 text-slate-400 transition-colors rounded-full hover:bg-slate-100 hover:text-slate-600 focus:outline-none">
                    <i data-lucide="moon" id="icon-moon" class="w-5 h-5"></i>
                    <i data-lucide="sun" id="icon-sun" class="w-5 h-5 hidden"></i>
                </button>

                <!-- Profile Dropdown -->
                <div x-data="{ dropdownOpen: false }" class="relative">
                    <button @click="dropdownOpen = !dropdownOpen"
                        class="flex items-center gap-2 p-1 pl-2 pr-3 transition-colors border border-transparent rounded-full hover:bg-slate-100 hover:border-slate-200 focus:outline-none">
                        <div class="flex items-center justify-center w-8 h-8 text-white bg-blue-600 rounded-full ring-2 ring-blue-200">
                            <span class="text-xs font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <span class="text-sm font-medium text-slate-700 hidden md:block">Hi, {{ auth()->user()->name }}</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform duration-200"
                            :class="dropdownOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- Dropdown transition -->
                    <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-100"
 id                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" @click.away="dropdownOpen = false"
                        class="absolute right-0 z-40 w-56 mt-3 origin-top-right bg-white border border-slate-100 rounded-2xl shadow-xl shadow-slate-200/50 overflow-hidden"
                        style="display: none;">

                        <div class="px-4 py-3 bg-slate-50/50 border-b border-slate-100">
                            <p class="text-sm text-slate-500">Signed in as</p>
                            <p class="text-sm font-medium text-slate-900 truncate">{{ auth()->user()->email }}</p>
                        </div>

                        <div class="p-2">
                            <a href="#"
                                class="flex items-center px-3 py-2 text-sm font-medium text-slate-600 transition-colors rounded-xl hover:text-blue-600 hover:bg-blue-50">
                                <i data-lucide="user" class="w-4 h-4 mr-3"></i> Profile
                            </a>
                            <a href="#"
                                class="flex items-center px-3 py-2 text-sm font-medium text-slate-600 transition-colors rounded-xl hover:text-blue-600 hover:bg-blue-50">
                                <i data-lucide="settings" class="w-4 h-4 mr-3"></i> Settings
                            </a>
                        </div>

                        <div class="p-2 border-t border-slate-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center w-full px-3 py-2 text-sm font-medium text-rose-600 transition-colors rounded-xl hover:bg-rose-50">
                                    <i data-lucide="log-out" class="w-4 h-4 mr-3"></i> Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto custom-scroll w-full">
            <div class="px-6 py-8 md:px-8 mx-auto max-w-7xl">
                <!-- Content Yield -->
                @yield('content')
            </div>

            <!-- Footer -->
            <footer
                class="px-6 py-6 mt-8 text-sm text-center text-slate-400 border-t border-blue-100/80 bg-blue-50/40">
                <div
                    class="mx-auto max-w-7xl flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
                    <div class="flex items-center gap-4 text-slate-400">
                        <a href="#" class="hover:text-slate-600 transition-colors">Privacy</a>
                        <a href="#" class="hover:text-slate-600 transition-colors">Terms</a>
                        <a href="#" class="hover:text-slate-600 transition-colors">Help</a>
                    </div>
                </div>
            </footer>
        </main>

    </div>

    @stack('scripts')

    <script>
        // ─── Dark Mode ────────────────────────────────────────────────────────────
        const htmlEl    = document.documentElement;
        const toggleBtn = document.getElementById('dark-toggle');
        const iconMoon  = document.getElementById('icon-moon');
        const iconSun   = document.getElementById('icon-sun');

        function applyDark(dark) {
            if (dark) {
                htmlEl.classList.add('dark');
                iconMoon.classList.add('hidden');
                iconSun.classList.remove('hidden');
            } else {
                htmlEl.classList.remove('dark');
                iconMoon.classList.remove('hidden');
                iconSun.classList.add('hidden');
            }
        }

        // Init dari localStorage
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyDark(savedTheme === 'dark' || (!savedTheme && prefersDark));

        toggleBtn.addEventListener('click', () => {
            const isDark = htmlEl.classList.contains('dark');
            applyDark(!isDark);
            localStorage.setItem('theme', !isDark ? 'dark' : 'light');
        });

        // ─── Toast Notifikasi Global ────────────────────────────────────────────
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if(session('success'))
            Toast.fire({ icon: 'success', title: '{{ addslashes(session('success')) }}' });
        @endif
        @if(session('error'))
            Toast.fire({ icon: 'error', title: '{{ addslashes(session('error')) }}' });
        @endif

        // ─── Konfirmasi Hapus Global ────────────────────────────────────────────
        function confirmDelete(formId, itemName) {
            Swal.fire({
                title: 'Hapus Data?',
                text: 'Data "' + (itemName || 'ini') + '" akan dihapus permanen dan tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) document.getElementById(formId).submit();
            });
        }

        // ─── Konfirmasi Bayar Denda Global ──────────────────────────────────────
        function confirmBayarDenda(formId, nominal) {
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                html: 'Tandai denda <strong>Rp ' + nominal + '</strong> sebagai lunas?<br><small>Nominal denda akan direset ke Rp 0.</small>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Sudah Dibayar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) document.getElementById(formId).submit();
            });
        }
    </script>
</body>

</html>
