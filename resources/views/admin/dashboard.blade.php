@extends('layouts.bkc')

@section('content')
@php
    $title = 'Dashboard Admin';
    $heading = 'Dashboard Admin Wilayah 2';
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-amber-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pelatih Utama</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['total_pelatih'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Terdaftar di Wilayah 2</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-slate-900 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Dojo</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['total_dojo'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Unit latihan aktif</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-emerald-500 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Murid Aktif</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['total_murid'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Seluruh dojo binaan</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-amber-400 p-5 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Invoice Pending</p>
        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['pending_invoices'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Menunggu Bendahara</p>
    </div>
</div>

<div class="rounded-2xl bg-gradient-to-r from-slate-950 via-slate-900 to-amber-950/60 text-white p-6 border border-slate-800 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-400/15 text-amber-300 border border-amber-400/30">
                Periode UKT Aktif
            </span>
            @if($activePeriod)
                <h3 class="mt-2 text-xl font-bold tracking-tight">{{ $activePeriod->nama_periode }}</h3>
                <p class="text-sm text-slate-300 mt-0.5">
                    Tanggal: {{ $activePeriod->tanggal_ujian->format('d M Y') }} · Lokasi: {{ $activePeriod->lokasi_ujian }}
                </p>
            @else
                <h3 class="mt-2 text-xl font-bold tracking-tight">Belum Ada Periode Aktif</h3>
                <p class="text-sm text-slate-300 mt-0.5">Aktifkan periode ujian agar pelatih dapat menerbitkan invoice per dojo.</p>
            @endif
        </div>
        <a href="{{ route('admin.ukt.index') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 text-slate-950 text-sm font-bold hover:bg-amber-400 transition">
            Kelola UKT & Kelulusan
        </a>
    </div>
</div>
@endsection