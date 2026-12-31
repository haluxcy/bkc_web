@extends('layouts.bkc')

@section('content')
@php
    $title = 'Penilaian Ujian UKT';
    $heading = 'Input Nilai Ujian UKT (M, B, CB, C)';
    $isLocked = (bool) ($activePeriod?->grading_closed_at);

    $safeString = static function ($value, string $default = ''): string {
        if (is_string($value) || is_int($value) || is_float($value)) {
            return (string) $value;
        }
        return $default;
    };

    $grades = (!empty($grades) && is_array($grades))
        ? $grades
        : array_keys(config('ukt.grades', [
            'M'  => ['label' => 'Memuaskan'],
            'B'  => ['label' => 'Baik'],
            'CB' => ['label' => 'Cukup Baik'],
            'C'  => ['label' => 'Cukup'],
        ]));

    $materialsMap = config('ukt.materials', []);
    $criteria = (!empty($criteria) && is_array($criteria))
        ? $criteria
        : (!empty($materialsMap) ? array_keys($materialsMap) : ['aspek_1', 'aspek_2', 'aspek_3']);

    $oldInput = session()->getOldInput();
@endphp

<div class="space-y-6">
    @if ($isLocked)
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-900">
            Penilaian pada periode ini sudah dikunci/ditutup oleh admin. Perubahan nilai tidak dapat disimpan.
        </div>
    @endif

    @if (! $activePeriod)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm font-medium text-amber-900">
            Belum ada periode UKT aktif.
        </div>
    @elseif ($assignments->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white px-5 py-8 text-center text-sm text-slate-500">
            Belum ada penugasan penguji UKT untuk akun kamu pada periode ini.
        </div>
    @else
        @foreach ($assignments as $assignment)
            @php
                $assignmentLocked = $isLocked || !empty($assignment->locked_at);
            @endphp

            <div class="rounded-2xl border border-slate-200/80 bg-white shadow-xs overflow-hidden">
                <div class="px-5 py-4 bg-slate-900 text-white flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold">
                                Sabuk Target: {{ $safeString($assignment->belt?->nama_sabuk, 'Sabuk #' . $assignment->belt_id) }}
                            </h3>
                            @if ($assignmentLocked)
                                <span class="rounded-full bg-rose-500/20 px-2.5 py-0.5 text-[11px] font-bold text-rose-200">
                                    Terkunci
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-300 mt-0.5">
                            Peserta: {{ $assignment->assessments->count() }} / {{ $assignment->max_students }} siswa
                            @if ($assignment->exported_at)
                                · Excel terakhir: {{ $assignment->exported_at->format('d M Y H:i') }}
                            @endif
                        </p>
                    </div>

                    <a href="{{ route('ukt.assignments.excel', $assignment) }}"
                       class="rounded-xl bg-emerald-500 px-3.5 py-2 text-xs font-bold text-slate-950 hover:bg-emerald-400 transition">
                        Download Excel (.xlsx)
                    </a>
                </div>

                <form method="POST"
                      action="{{ route('pelatih.assessments.saveBatch', $assignment) }}"
                      class="p-4 sm:p-5 space-y-4">
                    @csrf

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs sm:text-sm text-left border-collapse">
                            <thead class="bg-slate-100 text-slate-700 text-[11px] uppercase tracking-wider">
                                <tr>
                                    <th class="px-3 py-2.5 sticky left-0 bg-slate-100 z-10">Siswa</th>
                                    @foreach ($criteria as $criterion)
                                        @php
                                            $critKey = $safeString($criterion);
                                            $label = $safeString($materialsMap[$criterion] ?? $materialsMap[$critKey] ?? null);
                                            if ($label === '') {
                                                $label = \Illuminate\Support\Str::headline($critKey);
                                            }
                                        @endphp
                                        <th class="px-3 py-2.5 whitespace-nowrap" title="{{ $label }}">
                                            {{ $critKey }}. {{ \Illuminate\Support\Str::limit($label, 22) }}
                                        </th>
                                    @endforeach
                                    <th class="px-3 py-2.5 whitespace-nowrap">Rekomendasi</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($assignment->assessments as $item)
                                    @php
                                        $student = $item->registration?->student;
                                        $scores = is_array($item->scores) ? $item->scores : [];

                                        $recOld = \Illuminate\Support\Arr::get($oldInput, "assessments.{$item->id}.recommendation");
                                        $rec = $safeString($recOld) !== '' ? $safeString($recOld) : $safeString($item->recommendation, 'pending');

                                        $notesOld = \Illuminate\Support\Arr::get($oldInput, "assessments.{$item->id}.notes");
                                        $notes = $notesOld !== null ? $safeString($notesOld) : $safeString($item->notes);
                                    @endphp
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-3 py-2.5 whitespace-nowrap sticky left-0 bg-white z-10 border-r border-slate-100">
                                            <div class="font-semibold text-slate-900">{{ $safeString($student?->nama_lengkap, '-') }}</div>
                                            <div class="text-[11px] text-slate-500">{{ $safeString($student?->dojo?->nama_dojo, '-') }}</div>
                                        </td>

                                        @foreach ($criteria as $criterion)
                                            @php
                                                $key = $safeString($criterion);
                                                $rawEntry = $scores[$key] ?? ($scores[$criterion] ?? null);

                                                if (is_array($rawEntry)) {
                                                    $defaultGrade = strtoupper($safeString($rawEntry['nilai'] ?? null));
                                                    $defaultStatus = $safeString($rawEntry['status'] ?? null) === 'tdk_diujikan'
                                                        ? 'tdk_diujikan'
                                                        : 'diujikan';
                                                } else {
                                                    $defaultGrade = strtoupper($safeString($rawEntry));
                                                    $defaultStatus = 'diujikan';
                                                }

                                                $oldEntry = \Illuminate\Support\Arr::get($oldInput, "assessments.{$item->id}.scores.{$key}");
                                                if (is_array($oldEntry)) {
                                                    $gradeFromOld = strtoupper($safeString($oldEntry['nilai'] ?? null));
                                                    $statusFromOld = $safeString($oldEntry['status'] ?? null);
                                                    $selectedGrade = $gradeFromOld !== '' ? $gradeFromOld : $defaultGrade;
                                                    $selectedStatus = $statusFromOld !== '' ? $statusFromOld : $defaultStatus;
                                                } elseif ($oldEntry !== null) {
                                                    $selectedGrade = strtoupper($safeString($oldEntry));
                                                    $selectedStatus = $defaultStatus;
                                                } else {
                                                    $selectedGrade = $defaultGrade;
                                                    $selectedStatus = $defaultStatus;
                                                }

                                                $selectedStatus = $selectedStatus === 'tdk_diujikan' ? 'tdk_diujikan' : 'diujikan';
                                            @endphp
                                            <td class="px-2.5 py-2 align-top">
                                                <div class="flex flex-col gap-1 min-w-[108px]">
                                                    <select name="assessments[{{ $item->id }}][scores][{{ $key }}][nilai]"
                                                            @disabled($assignmentLocked)
                                                            class="rounded-lg border-slate-300 text-xs py-1 pr-6 focus:border-amber-500 focus:ring-amber-500 disabled:bg-slate-100 disabled:text-slate-500">
                                                        <option value="" {{ $selectedGrade === '' ? 'selected' : '' }}>-</option>
                                                        @foreach ($grades as $grade)
                                                            @php $g = strtoupper($safeString($grade)); @endphp
                                                            <option value="{{ $g }}" {{ $selectedGrade === $g ? 'selected' : '' }}>
                                                                {{ $g }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <select name="assessments[{{ $item->id }}][scores][{{ $key }}][status]"
                                                            @disabled($assignmentLocked)
                                                            class="rounded-lg border-slate-200 text-[11px] py-1 pr-6 text-slate-600 focus:border-amber-500 focus:ring-amber-500 disabled:bg-slate-100">
                                                        <option value="diujikan" {{ $selectedStatus === 'diujikan' ? 'selected' : '' }}>Diujikan</option>
                                                        <option value="tdk_diujikan" {{ $selectedStatus === 'tdk_diujikan' ? 'selected' : '' }}>Tdk Diujikan</option>
                                                    </select>
                                                </div>
                                            </td>
                                        @endforeach

                                        <td class="px-3 py-2.5 align-top">
                                            <select name="assessments[{{ $item->id }}][recommendation]"
                                                    @disabled($assignmentLocked)
                                                    class="rounded-lg border-slate-300 text-xs py-1.5 pr-7 focus:border-amber-500 focus:ring-amber-500 disabled:bg-slate-100">
                                                <option value="pending" {{ $rec === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="lulus" {{ $rec === 'lulus' ? 'selected' : '' }}>Lulus</option>
                                                <option value="tidak_lulus" {{ $rec === 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                            </select>
                                        </td>

                                        <td class="px-3 py-2.5 align-top">
                                            <input type="text"
                                                   name="assessments[{{ $item->id }}][notes]"
                                                   value="{{ $notes }}"
                                                   placeholder="Catatan..."
                                                   @disabled($assignmentLocked)
                                                   class="w-40 rounded-lg border-slate-300 text-xs py-1.5 focus:border-amber-500 focus:ring-amber-500 disabled:bg-slate-100">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <span>Skala: <strong>M</strong> = Memuaskan, <strong>B</strong> = Baik, <strong>CB</strong> = Cukup Baik, <strong>C</strong> = Cukup</span>
                        <button type="submit"
                                @disabled($assignmentLocked)
                                class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-amber-300 hover:bg-slate-800 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            Simpan & Generate Excel
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    @endif
</div>
@endsection