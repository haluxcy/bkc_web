@extends('layouts.bkc')

@section('content')
@php
    $title = 'Monitoring Wilayah';
    $heading = 'Monitoring Wilayah 2 (Read-Only)';
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-sky-500 p-4 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Pelatih</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_pelatih'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-slate-900 p-4 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Dojo</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_dojo'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-indigo-500 p-4 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Murid Aktif</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_murid'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-emerald-500 p-4 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">UKT Lunas</p>
        <p class="text-lg font-extrabold text-emerald-700 mt-1">Rp {{ number_format($stats['ukt_lunas'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-amber-500 p-4 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Piutang UKT</p>
        <p class="text-lg font-extrabold text-amber-600 mt-1">Rp {{ number_format($stats['ukt_piutang'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="rounded-2xl bg-slate-900 text-slate-200 p-5 border border-slate-800 flex items-center justify-between gap-4">
    <div>
        <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-300 border border-sky-400/30">Audit Mode</span>
        <p class="mt-2 text-sm text-slate-300">
            @if($activePeriod)
                Periode aktif: <strong class="text-white">{{ $activePeriod->nama_periode }}</strong> ({{ $activePeriod->lokasi_ujian }}).
            @else
                Belum ada periode UKT aktif.
            @endif
        </p>
    </div>
    <span class="text-xs text-slate-400">Tanpa hak ubah data</span>
</div>
@endsection