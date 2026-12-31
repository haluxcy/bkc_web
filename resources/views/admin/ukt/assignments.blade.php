@extends('layouts.bkc')

@section('content')
@php
    $title = 'Plotting Penguji UKT';
    $heading = 'Plotting Penguji & Pembagian Sabuk UKT';
    $maxPerExaminer = (int) config('ukt.max_students_per_examiner', 15);
@endphp

<div class="space-y-6">
    @if (! $activePeriod)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm font-medium text-amber-900">
            Belum ada periode UKT aktif. Aktifkan periode terlebih dahulu di menu <strong>Periode & Kelulusan UKT</strong>.
        </div>
    @else
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-xs">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Periode Aktif</p>
                <h3 class="text-base font-bold text-slate-900">{{ $activePeriod->nama_periode ?? 'Periode #' . $activePeriod->id }}</h3>
                <p class="text-xs text-slate-500">Batas maksimal: <strong>{{ $maxPerExaminer }} siswa</strong> per pelatih penguji.</p>
            </div>

            <form method="POST" action="{{ route('admin.ukt.finalize', $activePeriod) }}"
                  onsubmit="return confirm('Sinkronkan rekomendasi nilai ke status kelulusan & sabuk siswa?');">
                @csrf
                <button type="submit"
                        class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition cursor-pointer">
                    Finalisasi Kelulusan
                </button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.ukt.assignments.autoAssign') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($belts as $belt)
                    @php
                        $regs = $registrationsByBelt->get($belt->id, collect());
                        $assignedList = $assignmentsByBelt->get($belt->id, collect());
                        $selectedIds = $assignedList->pluck('examiner_id')->all();
                        $capacity = count($selectedIds) * $maxPerExaminer;
                    @endphp

                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">{{ $belt->nama_sabuk }}</h4>
                                <p class="text-xs text-slate-500">
                                    Peserta: <strong>{{ $regs->count() }}</strong> siswa
                                    · Kapasitas plot: <strong>{{ $capacity }}</strong>
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $capacity >= $regs->count() && $regs->count() > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ count($selectedIds) }} Penguji
                            </span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">
                                Pilih Pelatih Penguji (bisa lebih dari 1)
                            </label>
                            <select name="assignments[{{ $belt->id }}][]" multiple size="4"
                                    class="w-full rounded-xl border-slate-300 text-xs focus:border-amber-500 focus:ring-amber-500">
                                @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}" @selected(in_array($trainer->id, $selectedIds, true))>
                                        {{ $trainer->name }} ({{ $trainer->dan_level ?? 'DAN' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if ($assignedList->isNotEmpty())
                            <div class="pt-2 border-t border-slate-100 space-y-1.5">
                                @foreach ($assignedList as $assign)
                                    <div class="flex items-center justify-between text-xs bg-slate-50 rounded-lg px-3 py-2">
                                        <span class="font-medium text-slate-700">
                                            {{ $assign->examiner?->name }}
                                            <span class="text-slate-400">({{ $assign->assessments_count }}/{{ $assign->max_students }})</span>
                                        </span>
                                        <a href="{{ route('ukt.assignments.excel', $assign) }}"
                                           class="font-semibold text-sky-700 hover:underline">
                                            Excel
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-amber-300 hover:bg-slate-800 transition cursor-pointer">
                    Bagi Otomatis (Max {{ $maxPerExaminer }} Siswa / Pelatih)
                </button>
            </div>
        </form>
    @endif
</div>
@endsection