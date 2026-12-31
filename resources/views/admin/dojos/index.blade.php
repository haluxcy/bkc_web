@extends('layouts.bkc')

@section('content')
@php
    $title = 'Master Dojo';
    $heading = 'Master Dojo Wilayah 2';
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 h-fit shadow-xs">
        <h3 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Dojo Baru</h3>
        <form method="POST" action="{{ route('admin.dojos.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Pelatih Utama</label>
                <select name="user_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    <option value="">-- Pilih Pelatih --</option>
                    @foreach($trainers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->dan_level ?? 'DAN' }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Dojo</label>
                <input type="text" name="nama_dojo" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500" placeholder="Contoh: Dojo Sukamaju">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat</label>
                <textarea name="alamat" required rows="2" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Hari Latihan</label>
                    <input type="text" name="hari_latihan" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500" placeholder="Selasa & Kamis">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Latihan</label>
                    <input type="text" name="jam_latihan" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500" placeholder="16:00 - 17:30">
                </div>
            </div>
            <button class="w-full py-2.5 rounded-xl bg-slate-900 text-amber-300 text-sm font-semibold hover:bg-slate-800 transition cursor-pointer">
                Simpan Dojo
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Daftar Dojo Wilayah 2</h3>
            <span class="text-xs px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 font-semibold">{{ $dojos->count() }} Dojo</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Dojo</th>
                        <th class="px-4 py-3">Pelatih Utama</th>
                        <th class="px-4 py-3">Jadwal</th>
                        <th class="px-4 py-3 text-center">Murid</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dojos as $d)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $d->nama_dojo }}</p>
                                <p class="text-xs text-slate-500">{{ $d->alamat }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $d->pelatih->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $d->hari_latihan }}<br><span class="text-slate-400">{{ $d->jam_latihan }}</span></td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">{{ $d->students_count }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.dojos.edit', $d) }}"
                                       class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.dojos.toggle', $d) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-800 hover:bg-amber-100 transition cursor-pointer">
                                            {{ ($d->is_active ?? true) ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data dojo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection