<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — BKC Wilayah 2 Cianjur</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center px-5 py-10 sm:px-10 bg-slate-100 text-slate-900 antialiased">
    {{-- Form Login --}}
    <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
        <div class="mb-6 flex flex-col items-center text-center">
                <img src="{{ asset('images/bkc.png') }}"
                     alt="Logo BKC Wilayah 2 Cianjur"
                     class="w-full h-full object-contain"
                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                <span class="hidden text-lg font-extrabold tracking-wider text-amber-300">BKC</span>
            <p class="mt-4 text-xs font-bold uppercase tracking-wider text-amber-600">Akses Terbatas</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke Akun</h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Gunakan email pengurus atau pelatih yang terdaftar.</p>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm font-medium text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="nama@bkc.test"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>

            <div class="flex items-center justify-between gap-2 pt-1 text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-semibold text-slate-700 hover:text-amber-600">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit"
                    class="w-full mt-2 py-3 rounded-xl bg-slate-950 text-amber-300 text-sm font-bold hover:bg-slate-800 transition cursor-pointer">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-[11px] text-slate-400">
            BKC Wilayah 2 Cianjur · Akun dibuat oleh Admin
        </div>
    </div>
</body>
</html>