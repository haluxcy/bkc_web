@extends('layouts.bkc')

@section('content')
@php
    $title = 'Keuangan Wilayah';
    $heading = 'Laporan Keuangan UKT (Read-Only)';
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-emerald-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Lunas</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($summary['paid'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-amber-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Pending</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">Rp {{ number_format($summary['pending'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-rose-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Belum Bayar</p>
        <p class="text-2xl font-extrabold text-rose-600 mt-1">Rp {{ number_format($summary['unpaid'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
    <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
        <h3 class="text-sm font-bold text-slate-900">Rekap Invoice UKT Wilayah 2</h3>
        <span class="text-xs px-2.5 py-1 rounded-full bg-sky-50 text-sky-800 border border-sky-200 font-semibold">Read-Only</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Dojo</th>
                    <th class="px-4 py-3">Pelatih</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($invoices as $inv)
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
                        <td class="px-4 py-3 text-slate-600">{{ $inv->pelatih->name }}</td>
                        <td class="px-4 py-3 font-bold text-slate-900">Rp {{ number_format($inv->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $stClass }}">{{ $inv->status }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection