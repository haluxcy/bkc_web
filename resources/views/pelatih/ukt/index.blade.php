@extends('layouts.bkc')

@section('content')
@php
    $title = 'Daftar UKT & Invoice';
    $heading = 'Pendaftaran UKT & Riwayat Invoice';
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
    <h3 class="text-sm font-bold text-slate-900 mb-3">
        Pilih Dojo UKT {{ $activePeriod ? '— ' . $activePeriod->nama_periode : '(Belum Ada Periode Aktif)' }}
    </h3>
    @if($activePeriod)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($dojos as $d)
                <div class="border border-slate-200 rounded-xl p-4 flex items-center justify-between hover:border-rose-300 transition">
                    <div>
                        <p class="font-bold text-slate-900">{{ $d->nama_dojo }}</p>
                        <p class="text-xs text-slate-500">{{ $d->students_count }} murid aktif</p>
                    </div>
                    <a href="{{ route('pelatih.ukt.dojo', $d) }}" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-rose-600 transition">
                        Pilih Peserta
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
    <div class="px-6 py-4 border-b border-slate-200/80">
        <h3 class="text-sm font-bold text-slate-900">Riwayat Invoice UKT Per Dojo</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">No Invoice</th>
                    <th class="px-4 py-3">Dojo</th>
                    <th class="px-4 py-3">Peserta</th>
                    <th class="px-4 py-3">Tagihan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Bukti Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($invoices as $inv)
                    @php
                        $stClass = match($inv->status) {
                            'paid' => 'bg-emerald-100 text-emerald-800',
                            'pending' => 'bg-amber-100 text-amber-800',
                            default => 'bg-rose-100 text-rose-800',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $inv->no_invoice }}</td>
                        <td class="px-4 py-3 font-medium">{{ $inv->dojo->nama_dojo }}</td>
                        <td class="px-4 py-3">{{ $inv->total_peserta }}</td>
                        <td class="px-4 py-3 font-bold text-slate-900">Rp {{ number_format($inv->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $stClass }}">{{ $inv->status }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($inv->status !== 'paid')
                                <form method="POST" action="{{ route('pelatih.ukt.uploadProof', $inv) }}" enctype="multipart/form-data" class="flex items-center gap-2">
                                    @csrf
                                    <input type="file" name="bukti_bayar" required class="text-xs w-44 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                                    <button class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-500 transition cursor-pointer">Upload</button>
                                </form>
                            @else
                                <span class="text-xs text-emerald-700 font-bold">Terverifikasi Lunas</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada invoice UKT.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection