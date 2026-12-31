@extends('layouts.bkc')

@section('content')
@php
    $title = 'Kelola Akun & Role';
    $heading = 'Daftar Semua Akun & Role Wilayah 2';
    $roleBadge = [
        'admin' => 'bg-slate-900 text-amber-300',
        'bendahara' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
        'kestafel' => 'bg-sky-50 text-sky-800 border border-sky-200',
        'pelatih' => 'bg-amber-50 text-amber-800 border border-amber-200',
    ];
@endphp

<div class="space-y-6">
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

    {{-- Ringkasan per role --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach (['admin' => 'Admin', 'bendahara' => 'Bendahara', 'kestafel' => 'Kestafel', 'pelatih' => 'Pelatih'] as $key => $label)
            <a href="{{ route('admin.users.index', ['role' => $key]) }}"
               class="rounded-2xl border p-4 transition {{ $role === $key ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200/80 bg-white text-slate-900 hover:bg-slate-50' }}">
                <p class="text-[11px] uppercase tracking-wider opacity-70 font-semibold">{{ $label }}</p>
                <p class="text-2xl font-extrabold mt-1">{{ $roleCounts[$key] ?? 0 }}</p>
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Create --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 h-fit shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Akun Baru</h3>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Password Awal</label>
                    <input type="password" name="password" required minlength="8"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Role</label>
                        <select name="role" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                            <option value="pelatih" @selected(old('role') === 'pelatih')>Pelatih</option>
                            <option value="bendahara" @selected(old('role') === 'bendahara')>Bendahara</option>
                            <option value="kestafel" @selected(old('role') === 'kestafel')>Kestafel</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tingkat DAN</label>
                        <input type="text" name="dan_level" value="{{ old('dan_level') }}" placeholder="DAN 1"
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">No. HP / WA</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
                <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-slate-900 text-amber-300 text-sm font-semibold hover:bg-slate-800 transition cursor-pointer">
                    Simpan Akun
                </button>
            </form>
        </div>

        {{-- Tabel Semua Role --}}
        <div class="lg:col-span-2 space-y-4">
            <form method="GET" action="{{ route('admin.users.index') }}"
                  class="grid grid-cols-1 sm:grid-cols-4 gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                <select name="role" class="rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    <option value="">Semua Role</option>
                    @foreach (['admin' => 'Admin', 'bendahara' => 'Bendahara', 'kestafel' => 'Kestafel', 'pelatih' => 'Pelatih'] as $k => $v)
                        <option value="{{ $k }}" @selected($role === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    <option value="">Semua Status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                </select>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama/email/HP..."
                       class="rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 rounded-xl bg-slate-900 px-3 py-2 text-sm font-bold text-amber-300 hover:bg-slate-800 transition cursor-pointer">
                        Filter
                    </button>
                    @if ($role || $status || $search)
                        <a href="{{ route('admin.users.index') }}"
                           class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3">Pengguna</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3">DAN / HP</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $u)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-slate-900">{{ $u->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $u->email }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $roleBadge[$u->role] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ strtoupper($u->role) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600">
                                        <div>{{ $u->dan_level ?? '-' }}</div>
                                        <div class="text-slate-400">{{ $u->no_hp ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.users.edit', $u) }}"
                                               class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                                Edit
                                            </a>
                                            @if ($u->id !== auth()->id())
                                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="px-2.5 py-1.5 rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-800 hover:bg-amber-100 cursor-pointer">
                                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                                      onsubmit="return confirm('Hapus akun {{ $u->name }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada akun yang sesuai filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $users->links() }}</div>
        </div>
    </div>
</div>
@endsection