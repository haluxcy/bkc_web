@extends('layouts.bkc')

@section('content')
@php
    $title = 'Periode & Kelulusan UKT';
    $heading = 'Manajemen Periode & Kelulusan UKT';
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
    <h3 class="text-sm font-bold text-slate-900 mb-4">Buka / Tambah Periode UKT</h3>
    <form method="POST" action="{{ route('admin.ukt.periods.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Periode</label>
            <input type="text" name="nama_periode" required placeholder="UKT Semester 1 2027" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Ujian</label>
            <input type="date" name="tanggal_ujian" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Lokasi Ujian</label>
            <input type="text" name="lokasi_ujian" required placeholder="GOR Cianjur" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div class="flex items-center gap-3">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                Aktifkan
            </label>
            <button class="px-4 py-2.5 rounded-xl bg-slate-900 text-amber-300 text-sm font-semibold hover:bg-slate-800 transition cursor-pointer">
                Simpan
            </button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
    <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
        <h3 class="text-sm font-bold text-slate-900">
            Peserta & Kelulusan UKT {{ $activePeriod ? '— ' . $activePeriod->nama_periode : '' }}
        </h3>
        <span class="text-xs text-slate-500">Lulus otomatis menaikkan sabuk</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Murid</th>
                    <th class="px-4 py-3">Dojo</th>
                    <th class="px-4 py-3">Sabuk Awal → Target</th>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Kelulusan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registrations as $r)
                    @php
                        $invStatus = $r->invoice->status ?? '-';
                        $invClass = match($invStatus) {
                            'paid' => 'bg-emerald-100 text-emerald-800',
                            'pending' => 'bg-amber-100 text-amber-800',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $r->student->nama_lengkap }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $r->student->dojo->nama_dojo }}</td>
                        <td class="px-4 py-3 text-xs">{{ $r->beltAwal->nama_sabuk }} → <strong class="text-slate-900">{{ $r->beltTarget->nama_sabuk }}</strong></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $invClass }}">{{ $invStatus }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.ukt.registrations.update', $r) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="status_lulus" class="rounded-lg border-slate-300 text-xs focus:border-amber-500 focus:ring-amber-500">
                                    <option value="proses" @selected($r->status_lulus === 'proses')>Proses</option>
                                    <option value="lulus" @selected($r->status_lulus === 'lulus')>Lulus</option>
                                    <option value="tidak_lulus" @selected($r->status_lulus === 'tidak_lulus')>Tidak Lulus</option>
                                </select>
                                <button class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-700 transition cursor-pointer">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada peserta UKT pada periode aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection