@extends('layouts.bkc')

@section('content')
@php
    $title = 'Dashboard Pelatih';
    $heading = 'Menu Utama & Murid Per Dojo';
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-rose-600 p-6 shadow-xs">
    <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Murid Baru</h3>
    <form method="POST" action="{{ route('pelatih.students.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Dojo Binaan</label>
            <select name="dojo_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                @foreach($dojos as $d)
                    <option value="{{ $d->id }}">{{ $d->nama_dojo }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">NIA (Opsional)</label>
            <input type="text" name="nia" class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sabuk Saat Ini</label>
            <select name="belt_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                @foreach($belts as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_sabuk }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" required class="w-full rounded-xl border-slate-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="L">Laki-laki (L)</option>
                <option value="P">Perempuan (P)</option>
            </select>
        </div>
        <div class="flex items-end">
            <button class="w-full py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-500 transition cursor-pointer">
                Simpan Murid
            </button>
        </div>
    </form>
</div>

@forelse($dojos as $d)
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">{{ $d->nama_dojo }}</h3>
                <p class="text-xs text-slate-500">
                    {{ $d->hari_latihan }} · {{ $d->jam_latihan }} ·
                    <span class="font-semibold text-rose-700">{{ $d->students_count }} murid</span>
                </p>
            </div>
            @if($activePeriod)
                <a href="{{ route('pelatih.ukt.dojo', $d) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-500 transition">
                    Daftarkan UKT
                </a>
            @endif
        </div>

        <form method="POST" action="{{ route('pelatih.students.bulkDestroy') }}" class="dojo-bulk-form">
            @csrf
            @method('DELETE')

            <div class="bulk-toolbar hidden px-6 py-2.5 bg-rose-50 border-b border-rose-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="font-semibold text-rose-900">
                    <span class="bulk-count">0</span> murid dipilih
                </span>
                <button type="submit"
                        onclick="return confirm('Hapus semua murid yang dicentang?')"
                        class="px-3 py-1.5 rounded-lg bg-rose-600 text-white font-semibold hover:bg-rose-500 transition cursor-pointer">
                    Hapus Terpilih
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-2.5 w-10 text-center">
                                <input type="checkbox" class="select-all-dojo rounded border-slate-500 text-rose-600 focus:ring-rose-500 cursor-pointer" aria-label="Pilih semua murid di {{ $d->nama_dojo }}">
                            </th>
                            <th class="px-4 py-2.5">NIA</th>
                            <th class="px-4 py-2.5">Nama</th>
                            <th class="px-4 py-2.5">L/P</th>
                            <th class="px-4 py-2.5">Sabuk</th>
                            <th class="px-4 py-2.5">Status</th>
                            <th class="px-4 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($d->students as $s)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-2.5 text-center">
                                    <input type="checkbox" name="student_ids[]" value="{{ $s->id }}" class="student-checkbox rounded border-slate-300 text-rose-600 focus:ring-rose-500 cursor-pointer">
                                </td>
                                <td class="px-4 py-2.5 text-xs font-mono text-slate-500">{{ $s->nia ?? '-' }}</td>
                                <td class="px-4 py-2.5 font-semibold text-slate-900">{{ $s->nama_lengkap }}</td>
                                <td class="px-4 py-2.5 text-xs">{{ $s->jenis_kelamin }}</td>
                                <td class="px-4 py-2.5">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">{{ $s->belt->nama_sabuk }}</span>
                                </td>
                                <td class="px-4 py-2.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $s->status === 'aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                        {{ $s->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right whitespace-nowrap space-x-1.5">
                                    <a href="{{ route('pelatih.students.edit', $s) }}" class="px-2.5 py-1 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                        Edit
                                    </a>
                                    <button type="submit"
                                            form="delete-student-{{ $s->id }}"
                                            onclick="return confirm('Hapus murid {{ $s->nama_lengkap }}?')"
                                            class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold hover:bg-rose-600 hover:text-white transition cursor-pointer">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-5 text-center text-xs text-slate-400">Belum ada murid di dojo ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        {{-- Form hapus satuan di luar form bulk (HTML5 form attribute) --}}
        @foreach($d->students as $s)
            <form id="delete-student-{{ $s->id }}" method="POST" action="{{ route('pelatih.students.destroy', $s) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
@empty
    <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm text-slate-500">Belum ada dojo yang ditugaskan ke akun Anda.</div>
@endforelse

<script>
(() => {
    document.querySelectorAll('.dojo-bulk-form').forEach((form) => {
        const selectAll = form.querySelector('.select-all-dojo');
        const checkboxes = Array.from(form.querySelectorAll('.student-checkbox'));
        const toolbar = form.querySelector('.bulk-toolbar');
        const countEl = form.querySelector('.bulk-count');

        const sync = () => {
            const checked = checkboxes.filter((cb) => cb.checked).length;
            if (countEl) countEl.textContent = checked;
            if (toolbar) toolbar.classList.toggle('hidden', checked === 0);
            if (selectAll) {
                selectAll.checked = checkboxes.length > 0 && checked === checkboxes.length;
                selectAll.indeterminate = checked > 0 && checked < checkboxes.length;
            }
        };

        selectAll?.addEventListener('change', () => {
            checkboxes.forEach((cb) => { cb.checked = selectAll.checked; });
            sync();
        });

        checkboxes.forEach((cb) => cb.addEventListener('change', sync));
    });
})();
</script>
@endsection