<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name', 'LIBY') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Same font as master layout -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons — same as dashboard sidebar -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Custom scrollbar styling — same as master.blade.php */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Input focus ring animation */
        .form-input:focus {
            outline: none;
            border-color: rgb(59 130 246);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        /* Button shine hover effect */
        .btn-shine::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.12), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        .btn-shine:hover::after {
            transform: translateX(100%);
        }
    </style>
</head>

{{--
    Layout: split-screen
    Left  → dark panel (slate-950)  —  mirrors the sidebar from master.blade.php
    Right → light panel (slate-50)  —  mirrors the main content area from master.blade.php
--}}
<body class="antialiased selection:bg-blue-600 selection:text-white">
<div class="flex min-h-screen">

    {{-- ─── LEFT PANEL: Dark, mirrors sidebar ────────────── --}}
    <aside class="hidden lg:flex flex-col justify-between w-[42%] xl:w-[38%] bg-gradient-to-br from-blue-950 to-black border-r border-blue-900/40 px-12 py-12 relative overflow-hidden shrink-0">

        {{-- Blue glow effects --}}
        <div class="pointer-events-none absolute -top-32 -left-32 w-96 h-96 rounded-full bg-blue-600 blur-[140px] opacity-[0.25]"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-blue-800 blur-[140px] opacity-[0.20]"></div>

        {{-- Logo — identical markup to master.blade.php sidebar --}}
        <div class="relative z-10 flex items-center gap-3">
            <img src="{{ asset('images/logo.svg') }}" alt="LIBY Logo" class="w-10 h-10 object-contain">
            <span class="text-xl font-bold tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400 uppercase">
                {{ config('app.name', 'LIBY') }}
            </span>
        </div>

        {{-- Centre text area --}}
        <div class="relative z-10 space-y-6">
            <div class="space-y-3">
                <h2 class="text-3xl font-bold text-white leading-snug">
                    Sistem Perpustakaan<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Digital Sekolah</span>
                </h2>
                <p class="text-sm text-slate-400 leading-relaxed max-w-xs">
                    Kelola peminjaman, pengembalian, katalog buku, dan data siswa dengan mudah & terintegrasi.
                </p>
            </div>

            {{-- Feature pills — same indigo/slate accent colours --}}
            <div class="space-y-2.5">
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-blue-500/10 border border-blue-500/20">
                        <i data-lucide="book-open" class="w-4 h-4 text-blue-400"></i>
                    </span>
                    Manajemen Katalog Buku
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-blue-500/10 border border-blue-500/20">
                        <i data-lucide="users" class="w-4 h-4 text-blue-400"></i>
                    </span>
                    Data Siswa Terintegrasi
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-300">
                    <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-blue-500/10 border border-blue-500/20">
                        <i data-lucide="book-check" class="w-4 h-4 text-blue-400"></i>
                    </span>
                    Transaksi Peminjaman & Pengembalian
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <p class="relative z-10 text-xs text-slate-600">
            &copy; {{ date('Y') }} {{ config('app.name', 'LIBY') }}. All rights reserved.
        </p>
    </aside>

    {{-- ─── RIGHT PANEL: Light, mirrors main content area ─ --}}
    <main class="flex flex-1 items-center justify-center bg-slate-50 px-6 py-12 sm:px-12">

        <div class="w-full max-w-[370px]">

            {{-- Mobile-only logo --}}
            <div class="lg:hidden flex items-center justify-center gap-3 mb-10">
                <img src="{{ asset('images/logo.svg') }}" alt="LIBY Logo" class="w-9 h-9 object-contain">
                <span class="text-lg font-bold tracking-wide text-slate-800 uppercase">{{ config('app.name', 'LIBY') }}</span>
            </div>

            {{-- Heading --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">Selamat datang 👋</h1>
                <p class="mt-1.5 text-sm text-slate-500">Masuk untuk mengakses perpustakaan.</p>
            </div>

            {{-- Error alert — same rose styling as other views --}}
            @if($errors->any())
                <div class="flex items-start gap-3 mb-6 px-4 py-3.5 text-sm text-rose-600 bg-rose-50 border border-rose-100 rounded-xl">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <ul class="list-disc pl-3 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ── Form Card ──
                 Background + shadow match the white cards in master.blade.php header area
            --}}
            <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm shadow-slate-200/40 px-7 py-8">
                <form method="POST" action="{{ route('authenticate') }}" class="space-y-5" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Email
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="admin@natnat.com"
                                class="form-input w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 transition-all"
                            >
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="••••••••"
                                class="form-input w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-10 text-sm text-slate-900 placeholder-slate-400 transition-all"
                            >
                            {{-- Toggle Show/Hide --}}
                            <button
                                type="button"
                                id="togglePassword"
                                onclick="togglePasswordVisibility()"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-pointer"
                                title="Tampilkan/Sembunyikan password"
                            >
                                <i data-lucide="eye" id="iconEye" class="w-4 h-4"></i>
                                <i data-lucide="eye-off" id="iconEyeOff" class="w-4 h-4 hidden"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center gap-2.5">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            class="w-4 h-4 rounded text-indigo-600 border-slate-300 bg-slate-50 focus:ring-indigo-500 cursor-pointer"
                        >
                        <label for="remember" class="text-sm text-slate-600 cursor-pointer select-none">
                            Ingat sesi saya
                        </label>
                    </div>

                    {{-- Submit — same indigo-500 accent used across the dashboard --}}
                    <button
                        type="submit"
                        class="btn-shine relative overflow-hidden flex items-center justify-center w-full gap-2 rounded-xl bg-blue-600 py-2.5 px-4 text-sm font-semibold text-white shadow-md shadow-blue-600/25 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all cursor-pointer"
                    >
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>

            {{-- Bottom Note --}}
            <p class="mt-6 text-center text-xs text-slate-400">
                Hubungi administrator jika Anda tidak memiliki akses.
            </p>
        </div>
    </main>
</div>

<script>
    lucide.createIcons();

    function togglePasswordVisibility() {
        const input     = document.getElementById('password');
        const iconEye    = document.getElementById('iconEye');
        const iconEyeOff = document.getElementById('iconEyeOff');

        if (input.type === 'password') {
            input.type = 'text';
            iconEye.classList.add('hidden');
            iconEyeOff.classList.remove('hidden');
        } else {
            input.type = 'password';
            iconEye.classList.remove('hidden');
            iconEyeOff.classList.add('hidden');
        }
    }
</script>
</body>
</html>
