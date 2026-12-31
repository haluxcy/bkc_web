<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'BKC Wilayah 2 Cianjur' }} — bkc_web</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased selection:bg-amber-200 selection:text-slate-950">
@php
    $role = auth()->user()->role;
    $accent = match ($role) {
        'admin' => ['badge' => 'bg-amber-400/15 text-amber-300 border-amber-400/30', 'active' => 'bg-amber-500 text-slate-950 font-semibold', 'ring' => 'from-slate-950 via-slate-900 to-amber-950/40'],
        'pelatih' => ['badge' => 'bg-rose-500/15 text-rose-300 border-rose-500/30', 'active' => 'bg-rose-600 text-white font-semibold', 'ring' => 'from-slate-950 via-slate-900 to-rose-950/40'],
        'bendahara' => ['badge' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', 'active' => 'bg-emerald-500 text-slate-950 font-semibold', 'ring' => 'from-slate-950 via-slate-900 to-emerald-950/40'],
        'kestafel' => ['badge' => 'bg-sky-500/15 text-sky-300 border-sky-500/30', 'active' => 'bg-sky-500 text-slate-950 font-semibold', 'ring' => 'from-slate-950 via-slate-900 to-sky-950/40'],
        default => ['badge' => 'bg-slate-700 text-slate-200 border-slate-600', 'active' => 'bg-slate-700 text-white', 'ring' => 'from-slate-950 to-slate-900'],
    };
@endphp

<div class="min-h-screen flex bg-slate-100 overflow-x-clip">
    {{-- Backdrop HP --}}
    <div id="sidebar-backdrop"
         class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-xs hidden lg:hidden"
         aria-hidden="true"></div>

    {{-- Sidebar (Drawer di HP, tetap di Desktop) --}}
    <aside id="sidebar-drawer"
           class="fixed inset-y-0 left-0 z-40 w-72 max-w-[85vw] -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto bg-gradient-to-b {{ $accent['ring'] }} text-slate-100 flex flex-col shrink-0 border-r border-slate-800/80 transition-transform duration-200 ease-out">
        <div class="px-5 py-4 lg:px-6 lg:py-5 border-b border-white/10 flex items-start justify-between gap-3">
            <div>
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full border text-[11px] font-semibold tracking-wide uppercase {{ $accent['badge'] }}">
                    BKC Wilayah 2
                </div>
                <h1 class="mt-2.5 text-xl font-bold tracking-tight text-white">Bandung Karate Club</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manajemen Dojo, Sabuk & UKT</p>
            </div>
            <button type="button" id="sidebar-close"
                    class="lg:hidden p-2 rounded-lg text-slate-300 hover:bg-white/10 hover:text-white cursor-pointer"
                    aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-3.5 py-4 lg:py-5 space-y-1.5 text-sm overflow-y-auto">
            @if($role === 'pelatih')
                <a href="{{ route('pelatih.dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('pelatih.dashboard') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>Menu Utama & Murid</span>
                </a>
                <a href="{{ route('pelatih.ukt.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('pelatih.ukt.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>Daftar UKT & Invoice</span>
                </a>
                <a href="{{ route('pelatih.assessments.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('pelatih.assessments.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
    <span>Penilaian Ujian UKT</span>
</a>
           @elseif($role === 'admin')
    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.dojos.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dojos.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Master Dojo</span>
    </a>
    <a href="{{ route('admin.students.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.students.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Data Siswa</span>
    </a>
    <a href="{{ route('admin.trainers.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.trainers.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Data Pelatih Wilayah</span>
    </a>
    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Akun & Role</span>
    </a>
    <a href="{{ route('bendahara.invoices.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('bendahara.invoices.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Invoice UKT Per Dojo</span>
    </a>
    <a href="{{ route('admin.ukt.assignments') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.ukt.assignments') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
    <span>Plotting Penguji UKT</span>
    </a>
    <a href="{{ route('bendahara.cashflow.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('bendahara.cashflow.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Kas & Keuangan</span>
    </a>
    <a href="{{ route('admin.ukt.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.ukt.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
        <span>Periode & Kelulusan UKT</span>
    </a>
            @elseif($role === 'bendahara')
                <a href="{{ route('bendahara.invoices.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('bendahara.invoices.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>Invoice UKT Per Dojo</span>
                </a>
                <a href="{{ route('bendahara.cashflow.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('bendahara.cashflow.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>Kas & Keuangan</span>
                </a>
            @elseif($role === 'kestafel')
                <a href="{{ route('kestafel.dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('kestafel.dashboard') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>Monitoring Wilayah</span>
                </a>
                <a href="{{ route('kestafel.trainers.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('kestafel.trainers.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>Data Pelatih Wilayah</span>
                </a>
                <a href="{{ route('kestafel.finance.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('kestafel.finance.*') ? $accent['active'] : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span>Keuangan (Read-Only)</span>
                </a>
            @endif
        </nav>
        <div class="p-4 m-3 rounded-2xl bg-white/5 border border-white/10">
            <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
            <div class="mt-1 flex items-center gap-1.5 flex-wrap">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase border {{ $accent['badge'] }}">{{ $role }}</span>
                <span class="text-[11px] text-slate-400">{{ auth()->user()->dan_level ?? 'Sabuk Hitam' }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3.5">
                @csrf
                <button class="w-full py-2 rounded-xl bg-white/10 hover:bg-rose-600 text-xs font-medium text-white transition cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 py-3.5 sm:px-7 sm:py-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="sidebar-open"
                        class="lg:hidden p-2 -ml-1 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 shrink-0 cursor-pointer"
                        aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight truncate">{{ $heading ?? 'Dashboard' }}</h2>
                    <p class="text-[11px] sm:text-xs text-slate-500 truncate">Cabang Olahraga Karate · Wilayah 2 Cianjur</p>
                </div>
            </div>
            <span class="hidden sm:inline-flex px-3 py-1.5 rounded-full text-xs font-medium bg-slate-900 text-amber-300 shadow-xs shrink-0">
                Sabuk Hitam Verified
            </span>
        </header>

        <main class="p-4 sm:p-7 space-y-5 sm:space-y-6 max-w-7xl w-full mx-auto min-w-0">
            @if(session('success'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 sm:px-5 sm:py-3.5 text-sm font-medium shadow-xs">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 sm:px-5 sm:py-3.5 text-sm font-medium shadow-xs">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script>
(() => {
    const drawer = document.getElementById('sidebar-drawer');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('sidebar-open');
    const closeBtn = document.getElementById('sidebar-close');
    if (!drawer || !backdrop || !openBtn) return;

    const openMenu = () => {
        drawer.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    };
    const closeMenu = () => {
        drawer.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };

    openBtn.addEventListener('click', openMenu);
    closeBtn?.addEventListener('click', closeMenu);
    backdrop.addEventListener('click', closeMenu);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMenu();
    });
})();
</script>
</body>
</html>