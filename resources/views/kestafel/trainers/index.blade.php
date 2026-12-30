@extends('layouts.bkc')

@section('content')
@php
    $title = 'Data Pelatih Wilayah';
    $heading = 'Data Pelatih Utama (Read-Only)';
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
    <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
        <h3 class="text-sm font-bold text-slate-900">Data Pelatih Utama se-Wilayah 2 Cianjur</h3>
        <span class="text-xs px-2.5 py-1 rounded-full bg-sky-50 text-sky-800 border border-sky-200 font-semibold">Read-Only</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Nama Pelatih</th>
                    <th class="px-4 py-3">DAN</th>
                    <th class="px-4 py-3">Dojo Binaan</th>
                    <th class="px-4 py-3">Kontak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($trainers as $t)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $t->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-900 text-sky-300 text-xs font-bold">{{ $t->dan_level ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs space-y-1">
                            @foreach($t->dojos as $d)
                                <div class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 inline-block mr-1">{{ $d->nama_dojo }} ({{ $d->students_count }} murid)</div>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $t->no_hp ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection