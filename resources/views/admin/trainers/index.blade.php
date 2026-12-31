@extends('layouts.bkc')

@section('content')
@php
    $title = 'Data Pelatih Wilayah';
    $heading = 'Data Pelatih Utama se-Wilayah 2';
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 h-fit shadow-xs">
        <h3 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Akun Pengurus / Pelatih</h3>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                <input type="email" name="email" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Password Awal</label>
                <input type="password" name="password" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Role</label>
                    <select name="role" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                        <option value="pelatih">Pelatih Utama</option>
                        <option value="admin">Admin</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="kestafel">Kestafel</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tingkat DAN</label>
                    <input type="text" name="dan_level" placeholder="1" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">No. HP / WA</label>
                <input type="text" name="no_hp" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <button class="w-full py-2.5 rounded-xl bg-slate-900 text-amber-300 text-sm font-semibold hover:bg-slate-800 transition cursor-pointer">
                Simpan Akun
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-200/80">
            <h3 class="text-sm font-bold text-slate-900">Direktori Pelatih Utama BKC Wilayah 2</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Pelatih</th>
                        <th class="px-4 py-3">DAN</th>
                        <th class="px-4 py-3">Dojo Binaan</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($trainers as $t)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $t->name }}</p>
                                <p class="text-xs text-slate-500">{{ $t->email }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-900 text-amber-300 text-xs font-bold">
                                    {{ $t->dan_level ?? 'Sabuk Hitam' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs space-y-1">
                                @forelse($t->dojos as $d)
                                    <div class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 inline-block mr-1">
                                        {{ $d->nama_dojo }} ({{ $d->students_count }})
                                    </div>
                                @empty
                                    <span class="text-slate-400">Belum ada dojo</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $t->no_hp ?? '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.trainers.edit', $t) }}"
                                       class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.toggle', $t) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-800 hover:bg-amber-100 transition cursor-pointer">
                                            {{ ($t->is_active ?? true) ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data pelatih.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection