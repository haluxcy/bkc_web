@extends('layouts.bkc')

@section('content')
@php
    $title = 'Cashflow UKT';
    $heading = 'Arus Kas & Pemasukan Lunas';
    $periodSummaries = $periodSummaries ?? collect();
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-emerald-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pemasukan Lunas</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-700">Rp {{ number_format((int) ($totalPaid ?? 0), 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-slate-700 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Invoice Terverifikasi</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $paidInvoices->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-amber-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi Cepat</p>
        <div class="mt-3 flex flex-wrap gap-2">
            <a href="{{ route('bendahara.invoices.exportCsv', ['status' => 'paid']) }}"
               class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-500 transition">
                Export CSV Lunas
            </a>
            <a href="{{ route('bendahara.invoices.index') }}"
               class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
                Daftar Invoice
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs mt-6">
    <div class="px-4 sm:px-6 py-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-sm font-bold text-slate-900">Rekap Cashflow Per Periode UKT</h3>
        <span class="text-xs text-slate-500">Akumulasi seluruh dojo per periode</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Periode UKT</th>
                    <th class="px-4 py-3 text-center">Invoice (Lunas / Total)</th>
                    <th class="px-4 py-3 text-right">Lunas</th>
                    <th class="px-4 py-3 text-right">Pending</th>
                    <th class="px-4 py-3 text-right">Belum Bayar</th>
                    <th class="px-4 py-3 text-right">Export</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($periodSummaries as $row)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $row['nama_periode'] }}</td>
                        <td class="px-4 py-3 text-center text-xs font-mono text-slate-700">
                            {{ $row['paid_count'] }} / {{ $row['invoice_count'] }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-emerald-700 whitespace-nowrap">
                            Rp {{ number_format((int) $row['paid_total'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-amber-600 whitespace-nowrap">
                            Rp {{ number_format((int) $row['pending_total'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-rose-600 whitespace-nowrap">
                            Rp {{ number_format((int) $row['unpaid_total'], 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if(!empty($row['period_id']))
                                <a href="{{ route('bendahara.invoices.exportCsv', ['period_id' => $row['period_id'], 'status' => 'paid']) }}"
                                   class="inline-block px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    CSV Lunas
                                </a>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data rekap periode UKT.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs mt-6">
    <div class="px-4 sm:px-6 py-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-sm font-bold text-slate-900">Riwayat Pemasukan Lunas Per Dojo</h3>
        <span class="text-xs text-slate-500">Diurutkan berdasarkan waktu verifikasi terbaru</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Dojo</th>
                    <th class="px-4 py-3">Periode UKT</th>
                    <th class="px-4 py-3">Diverifikasi</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($paidInvoices as $inv)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-mono text-xs font-semibold whitespace-nowrap">
                            {{ $inv->no_invoice ?? ('INV-' . $inv->id) }}
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $inv->dojo?->nama_dojo ?? '-' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $inv->period?->nama_periode ?? '-' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">
                            {{ optional($inv->verified_at)->format('d/m/Y H:i') ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-emerald-700 whitespace-nowrap">
                            Rp {{ number_format((int) ($inv->total_tagihan ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('bendahara.invoices.print', $inv) }}" target="_blank" rel="noopener"
                               class="inline-block px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                Cetak
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada invoice yang berstatus lunas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection