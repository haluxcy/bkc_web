@extends('layouts.bkc')

@section('content')
@php
    $title = 'Peserta UKT Dojo';
    $heading = 'Peserta UKT — ' . $dojo->nama_dojo;
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
    <div class="flex items-center justify-between mb-5 pb-3 border-b border-slate-100">
        <div>
            <h3 class="text-base font-bold text-slate-900">{{ $dojo->nama_dojo }}</h3>
            <p class="text-xs text-slate-500">{{ $activePeriod?->nama_periode ?? 'Tidak ada periode aktif' }}</p>
        </div>
        <a href="{{ route('pelatih.ukt.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            ← Kembali
        </a>
    </div>

    @if($existingInvoice)
        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
            Invoice <strong>{{ $existingInvoice->no_invoice }}</strong> sudah diterbitkan untuk dojo ini
            ({{ $existingInvoice->total_peserta }} peserta, Rp {{ number_format($existingInvoice->total_tagihan, 0, ',', '.') }}).
        </div>
    @elseif($activePeriod)
        <form method="POST" action="{{ route('pelatih.ukt.store', $dojo) }}">
            @csrf
            <input type="hidden" name="ukt_period_id" value="{{ $activePeriod->id }}">
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-2.5 w-12 text-center">Pilih</th>
                            <th class="px-4 py-2.5">Nama Murid</th>
                            <th class="px-4 py-2.5">Sabuk Sekarang</th>
                            <th class="px-4 py-2.5">Target Sabuk & Biaya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($students as $s)
                            @php $target = $belts->get($s->belt->urutan + 1) ?? $s->belt; @endphp
                            <tr class="hover:bg-rose-50/30 transition">
                                <td class="px-4 py-2.5 text-center">
                                    <input type="checkbox" name="student_ids[]" value="{{ $s->id }}" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                </td>
                                <td class="px-4 py-2.5 font-semibold text-slate-900">{{ $s->nama_lengkap }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-600">{{ $s->belt->nama_sabuk }}</td>
                                <td class="px-4 py-2.5 text-xs font-bold text-slate-900">
                                    {{ $target->nama_sabuk }} <span class="text-rose-600">· Rp {{ number_format($target->biaya_ukt, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button class="mt-5 px-5 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-500 transition cursor-pointer">
                Terbitkan 1 Invoice UKT Dojo
            </button>
        </form>
    @endif
</div>
@endsection