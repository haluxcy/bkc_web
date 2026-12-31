@extends('layouts.bkc')

@section('content')
@php
    $title = 'Edit Dojo';
    $heading = 'Edit Data Dojo Wilayah 2';
@endphp

<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Admin · Dojo</p>
            <p class="text-sm text-slate-500">Perbarui nama, pelatih utama, dan jadwal latihan dojo.</p>
        </div>
        <a href="{{ route('admin.dojos.index') }}"
           class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.dojos.update', $dojo) }}"
          class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
        @csrf
        @method('PATCH')

        <div>
            <label for="nama_dojo" class="mb-1.5 block text-xs font-semibold text-slate-700">Nama Dojo</label>
            <input id="nama_dojo" type="text" name="nama_dojo" required
                   value="{{ old('nama_dojo', $dojo->nama_dojo) }}"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div>
            <label for="user_id" class="mb-1.5 block text-xs font-semibold text-slate-700">Pelatih Utama</label>
            <select id="user_id" name="user_id"
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                <option value="">— Belum Ditentukan —</option>
                @foreach ($trainers as $trainer)
                    <option value="{{ $trainer->id }}" @selected(old('user_id', $dojo->user_id) == $trainer->id)>
                        {{ $trainer->name }} ({{ $trainer->dan_level ?? 'Pelatih' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="alamat" class="mb-1.5 block text-xs font-semibold text-slate-700">Alamat / Lokasi Latihan</label>
            <input id="alamat" type="text" name="alamat"
                   value="{{ old('alamat', $dojo->alamat) }}"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="hari_latihan" class="mb-1.5 block text-xs font-semibold text-slate-700">Hari Latihan</label>
                <input id="hari_latihan" type="text" name="hari_latihan"
                       value="{{ old('hari_latihan', $dojo->hari_latihan) }}"
                       placeholder="Contoh: Selasa & Kamis"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>

            <div>
                <label for="jam_latihan" class="mb-1.5 block text-xs font-semibold text-slate-700">Jam Latihan</label>
                <input id="jam_latihan" type="text" name="jam_latihan"
                       value="{{ old('jam_latihan', $dojo->jam_latihan) }}"
                       placeholder="Contoh: 16:00 - 17:30"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.dojos.index') }}"
               class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-amber-300 hover:bg-slate-800 transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection