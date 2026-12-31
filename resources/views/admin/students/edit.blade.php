@extends('layouts.bkc')

@section('content')
@php
    $title = 'Edit Siswa';
    $heading = 'Edit Data Siswa Wilayah 2';
@endphp

<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Admin · Master Siswa</p>
            <p class="text-sm text-slate-500">Perbarui identitas, dojo, sabuk, atau status siswa.</p>
        </div>
        <a href="{{ route('admin.students.index', ['dojo_id' => $student->dojo_id]) }}"
           class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.students.update', $student) }}"
          class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
        @csrf
        @method('PATCH')

        <div>
            <label for="nama_lengkap" class="mb-1.5 block text-xs font-semibold text-slate-700">Nama Lengkap</label>
            <input id="nama_lengkap" type="text" name="nama_lengkap" required
                   value="{{ old('nama_lengkap', $student->nama_lengkap) }}"
                   class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="nia" class="mb-1.5 block text-xs font-semibold text-slate-700">NIA</label>
                <input id="nia" type="text" name="nia"
                       value="{{ old('nia', $student->nia) }}"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>

            <div>
                <label for="jenis_kelamin" class="mb-1.5 block text-xs font-semibold text-slate-700">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    <option value="L" @selected(old('jenis_kelamin', $student->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin', $student->jenis_kelamin) === 'P')>Perempuan (P)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="tempat_lahir" class="mb-1.5 block text-xs font-semibold text-slate-700">Tempat Lahir</label>
                <input id="tempat_lahir" type="text" name="tempat_lahir"
                       value="{{ old('tempat_lahir', $student->tempat_lahir) }}"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>

            <div>
                <label for="tanggal_lahir" class="mb-1.5 block text-xs font-semibold text-slate-700">Tanggal Lahir</label>
                <input id="tanggal_lahir" type="date" name="tanggal_lahir"
                       value="{{ old('tanggal_lahir', optional($student->tanggal_lahir)->format('Y-m-d')) }}"
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="dojo_id" class="mb-1.5 block text-xs font-semibold text-slate-700">Dojo</label>
                <select id="dojo_id" name="dojo_id" required
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    @foreach ($dojos as $dojo)
                        <option value="{{ $dojo->id }}" @selected(old('dojo_id', $student->dojo_id) == $dojo->id)>
                            {{ $dojo->nama_dojo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="belt_id" class="mb-1.5 block text-xs font-semibold text-slate-700">Tingkat Sabuk</label>
                <select id="belt_id" name="belt_id" required
                        class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    @foreach ($belts as $belt)
                        <option value="{{ $belt->id }}" @selected(old('belt_id', $student->belt_id) == $belt->id)>
                            {{ $belt->nama_sabuk }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="status" class="mb-1.5 block text-xs font-semibold text-slate-700">Status</label>
            <select id="status" name="status" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                <option value="aktif" @selected(old('status', $student->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $student->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.students.index', ['dojo_id' => $student->dojo_id]) }}"
               class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-amber-300 hover:bg-slate-800 transition cursor-pointer">
                Simpan Siswa
            </button>
        </div>
    </form>
</div>
@endsection