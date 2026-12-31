@extends('layouts.bkc')

@section('content')
@php
    $title = 'Data Siswa';
    $heading = 'Data Siswa Dojo Wilayah 2';
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Admin · Master Siswa</p>
            <p class="text-sm text-slate-500">Filter berdasarkan dojo, cari nama lengkap/NIA, atau ubah data siswa.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.dashboard') }}"
               class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Dashboard
            </a>
            <a href="{{ route('admin.dojos.index') }}"
               class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Daftar Dojo
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.students.index') }}"
          class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:grid-cols-4">
        <select name="dojo_id" class="rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            <option value="">Semua Dojo</option>
            @foreach ($dojos as $dojo)
                <option value="{{ $dojo->id }}" @selected((int) $dojoId === $dojo->id)>
                    {{ $dojo->nama_dojo }}
                </option>
            @endforeach
        </select>

        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama lengkap atau NIA..."
               class="sm:col-span-2 rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="flex-1 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-amber-300 hover:bg-slate-800 transition cursor-pointer">
                Filter
            </button>
            @if ($dojoId || $search)
                <a href="{{ route('admin.students.index') }}"
                   class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-200/80 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Nama Lengkap</th>
                    <th class="px-4 py-3">NIA</th>
                    <th class="px-4 py-3">Dojo</th>
                    <th class="px-4 py-3">Sabuk</th>
                    <th class="px-4 py-3">JK</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($students as $student)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $student->nama_lengkap }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $student->nia ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $student->dojo?->nama_dojo ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $student->belt?->nama_sabuk ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $student->jenis_kelamin ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ ($student->status ?? 'aktif') === 'aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                {{ $student->status ?? 'aktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.students.edit', $student) }}"
                                   class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.students.destroy', $student) }}"
                                      onsubmit="return confirm('Hapus data siswa {{ $student->nama_lengkap }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">
                            Belum ada data siswa yang cocok dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $students->links() }}
    </div>
</div>
@endsection