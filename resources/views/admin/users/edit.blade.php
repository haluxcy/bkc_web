@extends('layouts.bkc')

@section('content')
@php
    $title = 'Edit Akun & Role';
    $heading = 'Edit Akun Pengguna';
@endphp

<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <p class="text-sm text-slate-500">Ubah profil, role akses, status aktif, atau reset password akun.</p>
        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}"
          class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Role</label>
                <select name="role" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    @foreach (['pelatih' => 'Pelatih', 'bendahara' => 'Bendahara', 'kestafel' => 'Kestafel', 'admin' => 'Admin'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('role', $user->role) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tingkat DAN</label>
                <input type="text" name="dan_level" value="{{ old('dan_level', $user->dan_level) }}"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">No. HP / WA</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))
                   class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
            <span>Akun aktif</span>
        </label>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-slate-900 text-amber-300 text-sm font-bold hover:bg-slate-800 cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.users.resetPassword', $user) }}"
          class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        @csrf
        @method('PATCH')
        <h3 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100">Reset Password</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Password Baru</label>
                <input type="password" name="password" required minlength="8"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required minlength="8"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit"
                    class="px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 text-sm font-bold text-amber-900 hover:bg-amber-100 cursor-pointer">
                Reset Password
            </button>
        </div>
    </form>
</div>
@endsection
