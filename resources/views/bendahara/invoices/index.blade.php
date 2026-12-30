@extends('layouts.bkc')

@section('content')
@php
    $title = 'Invoice UKT Per Dojo';
    $heading = 'Verifikasi Invoice UKT Per Dojo';
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-emerald-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Lunas</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-700">Rp {{ number_format($summary['paid_total'] ?? 0, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-amber-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Menunggu Verifikasi</p>
        <p class="mt-2 text-2xl font-extrabold text-amber-600">Rp {{ number_format($summary['pending_total'] ?? 0, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-rose-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Belum Bayar</p>
        <p class="mt-2 text-2xl font-extrabold text-rose-600">Rp {{ number_format($summary['unpaid_total'] ?? 0, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
    <div class="px-4 sm:px-6 py-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-sm font-bold text-slate-900">Daftar Invoice UKT</h3>
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-semibold">
                <a href="{{ route('bendahara.invoices.index') }}" class="px-3 py-1.5 rounded-lg {{ !$status ? 'bg-slate-900 text-emerald-300' : 'text-slate-600' }}">Semua</a>
                <a href="{{ route('bendahara.invoices.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg {{ $status === 'pending' ? 'bg-slate-900 text-emerald-300' : 'text-slate-600' }}">Pending</a>
                <a href="{{ route('bendahara.invoices.index', ['status' => 'paid']) }}" class="px-3 py-1.5 rounded-lg {{ $status === 'paid' ? 'bg-slate-900 text-emerald-300' : 'text-slate-600' }}">Lunas</a>
            </div>
            {{-- <a href="{{ route('bendahara.invoices.exportCsv', request()->query()) }}"
               class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-500 transition">
                Export CSV
            </a> --}}
            <a href="{{ route('bendahara.invoices.exportExcel', request()->query()) }}"
   class="px-3.5 py-2 rounded-xl bg-slate-900 text-emerald-300 text-xs font-semibold hover:bg-slate-800 transition">
    Export Excel
</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Dojo / Pelatih</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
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
                        <td class="px-4 py-3 font-mono text-xs font-semibold whitespace-nowrap">{{ $inv->no_invoice ?? $inv->nomor_invoice ?? ('INV-' . $inv->id) }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $inv->dojo?->nama_dojo ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ $inv->pelatih?->name ?? $inv->dojo?->pelatih?->name ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 font-bold text-slate-900 whitespace-nowrap">Rp {{ number_format((int) ($inv->total_tagihan ?? 0), 0, ',', '.') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $stClass }}">{{ $inv->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('bendahara.invoices.print', $inv) }}" target="_blank" rel="noopener"
                               class="inline-block px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                Cetak
                            </a>
                            @if($inv->bukti_bayar)
                                <a href="{{ asset('storage/' . $inv->bukti_bayar) }}" target="_blank" rel="noopener"
                                   class="inline-block px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    Lihat Bukti
                                </a>
                            @endif
                            @if($inv->status !== 'paid')
                                <form method="POST" action="{{ route('bendahara.invoices.verify', $inv) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-500 transition cursor-pointer">
                                        Tandai Lunas
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada invoice.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection