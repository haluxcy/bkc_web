@extends('layouts.bkc')

@section('content')
@php
    $title = 'Edit Murid';
    $heading = 'Edit Data Murid — ' . $student->nama_lengkap;
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-rose-600 p-6 shadow-xs max-w-3xl">
    <div class="flex items-center justify-between mb-5 pb-3 border-b border-slate-100">
        <div>
            <h3 class="text-base font-bold text-slate-900">Perbarui Profil Murid</h3>
            <p class="text-xs text-slate-500">Dojo saat ini: {{ $student->dojo->nama_dojo }}</p>
        </div>
        <a href="{{ route('pelatih.dashboard') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            ← Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('pelatih.students.update', $student) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Dojo Binaan</label>
            <select name="dojo_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                @foreach($dojos as $d)
                    <option value="{{ $d->id }}" @selected($student->dojo_id === $d->id)>{{ $d->nama_dojo }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $student->nama_lengkap) }}" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">NIA (Opsional)</label>
            <input type="text" name="nia" value="{{ old('nia', $student->nia) }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sabuk</label>
            <select name="belt_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                @foreach($belts as $b)
                    <option value="{{ $b->id }}" @selected($student->belt_id === $b->id)>{{ $b->nama_sabuk }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="L" @selected($student->jenis_kelamin === 'L')>Laki-laki (L)</option>
                <option value="P" @selected($student->jenis_kelamin === 'P')>Perempuan (P)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
            <select name="status" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="aktif" @selected($student->status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($student->status === 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $student->tempat_lahir) }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($student->tanggal_lahir)->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        </div>

        <div class="md:col-span-2 pt-2 flex justify-end gap-2">
            <a href="{{ route('pelatih.dashboard') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-500 transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection