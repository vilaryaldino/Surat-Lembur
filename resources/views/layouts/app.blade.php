<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengajuan Surat Lembur')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Flatpickr CSS CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        .flatpickr-calendar {
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px -5px rgb(0 0 0 / 0.12), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            border: 1px solid #e2e8f0;
        }
        .flatpickr-day.selected,
        .flatpickr-day.selected:hover {
            background: #4f46e5;
            border-color: #4f46e5;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    @php
        $isSingle = request()->routeIs('lembur.single.*');
        $isMasterDetail = request()->routeIs('lembur.master_detail.*');
    @endphp

    {{-- Top Navigation / Header --}}
    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3">
            <div class="flex items-center justify-between gap-3">
                {{-- Brand --}}
                <a href="{{ route('lembur.single.index') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-indigo-700 text-white flex items-center justify-center shrink-0 shadow-sm group-hover:from-indigo-500 group-hover:to-indigo-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">
                            Pengajuan Surat Lembur
                        </h1>
                        <p class="text-xs text-slate-500">
                            @yield('subtitle', 'Sistem Pengajuan Lembur Pegawai')
                        </p>
                    </div>
                </a>

                {{-- Desktop Navigation Menu --}}
                <nav aria-label="Menu Utama" class="hidden md:flex items-center gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200/70">
                    <a
                        href="{{ route('lembur.single.index') }}"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-2 {{ $isSingle ? 'bg-white text-indigo-700 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}"
                    >
                        <svg class="w-4 h-4 {{ $isSingle ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Konsep 1: Single Data</span>
                    </a>
                    <a
                        href="{{ route('lembur.master_detail.index') }}"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-2 {{ $isMasterDetail ? 'bg-white text-indigo-700 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50' }}"
                    >
                        <svg class="w-4 h-4 {{ $isMasterDetail ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                        </svg>
                        <span>Konsep 2: Master-Detail</span>
                    </a>
                </nav>

                {{-- Oracle Status Pill --}}
                <span class="hidden lg:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Oracle DB
                </span>
            </div>

            {{-- Mobile Navigation Menu (Thumb-friendly Tab Switcher) --}}
            <nav aria-label="Menu Mobile" class="md:hidden mt-3 grid grid-cols-2 gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200/70">
                <a
                    href="{{ route('lembur.single.index') }}"
                    class="py-2 px-2.5 rounded-lg text-center transition flex items-center justify-center gap-1.5 {{ $isSingle ? 'bg-white text-indigo-700 shadow-xs ring-1 ring-slate-200/80 font-semibold' : 'text-slate-600 font-medium hover:text-slate-900' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ $isSingle ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span class="text-xs truncate">Single Data</span>
                </a>
                <a
                    href="{{ route('lembur.master_detail.index') }}"
                    class="py-2 px-2.5 rounded-lg text-center transition flex items-center justify-center gap-1.5 {{ $isMasterDetail ? 'bg-white text-indigo-700 shadow-xs ring-1 ring-slate-200/80 font-semibold' : 'text-slate-600 font-medium hover:text-slate-900' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ $isMasterDetail ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                    <span class="text-xs truncate">Master-Detail</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-5 sm:py-8 space-y-6">

        {{-- Alert Error Koneksi DB (jika ada) --}}
        @if (!empty($dbError))
            <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div>
                    <p class="font-semibold">Perhatian Koneksi Database</p>
                    <p class="mt-0.5 text-amber-800 break-words">{{ $dbError }}</p>
                </div>
            </div>
        @endif

        {{-- Flash Message: Success --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold">Berhasil</p>
                    <p class="mt-0.5 text-emerald-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Flash Message: Error --}}
        @if (session('error'))
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900 flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold">Gagal Menyimpan</p>
                    <p class="mt-0.5 text-rose-800 break-words">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- Validation Errors Summary --}}
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900 shadow-sm">
                <div class="flex items-center gap-2 font-semibold text-rose-800">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" />
                    </svg>
                    Mohon periksa kembali input berikut:
                </div>
                <ul class="mt-2 list-disc list-inside space-y-1 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Flatpickr JS CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    @stack('scripts')
</body>
</html>
