@extends('layouts.bkc')

@section('content')
@php
    $title = 'Periode & Kelulusan UKT';
    $heading = 'Manajemen Periode & Kelulusan UKT';
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs mb-6">
    <h3 class="text-sm font-bold text-slate-900 mb-4">Buka / Tambah Periode UKT</h3>
    <form method="POST" action="{{ route('admin.ukt.periods.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Periode</label>
            <input type="text" name="nama_periode" required placeholder="UKT Semester 1 2027" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Ujian</label>
            <input type="date" name="tanggal_ujian" required class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Lokasi Ujian</label>
            <input type="text" name="lokasi_ujian" required placeholder="GOR Cianjur" class="w-full rounded-xl border-slate-300 text-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div class="flex items-center gap-3">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                Aktifkan
            </label>
            <button class="px-4 py-2.5 rounded-xl bg-slate-900 text-amber-300 text-sm font-semibold hover:bg-slate-800 transition cursor-pointer">
                Simpan
            </button>
        </div>
    </form>
</div>

@if ($activePeriod)
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h3 class="text-sm font-bold text-slate-900">
                    Status Penilaian — {{ $activePeriod->nama_periode }}
                </h3>
                @if ($activePeriod->grading_closed_at)
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">
                        Ditutup / Terkunci
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                        Terbuka untuk Penguji
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-1">
                @if ($activePeriod->grading_closed_at)
                    Ditutup pada {{ \Illuminate\Support\Carbon::parse($activePeriod->grading_closed_at)->format('d M Y H:i') }}. Penguji tidak dapat mengubah nilai.
                @else
                    Penguji masih dapat mengisi dan memperbarui nilai di menu penilaian.
                @endif
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if ($activePeriod->grading_closed_at)
                <form method="POST" action="{{ route('admin.periods.reopenGrading', $activePeriod) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 text-slate-950 text-xs font-bold hover:bg-amber-400 transition cursor-pointer">
                        Buka Kembali Penilaian
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.periods.closeGrading', $activePeriod) }}" onsubmit="return confirm('Tutup penilaian untuk periode ini? Penguji tidak akan bisa mengubah nilai.');">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition cursor-pointer">
                        Tutup Penilaian
                    </button>
                </form>
            @endif
        </div>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
    <div class="px-6 py-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold text-slate-900">
                Peserta & Kelulusan UKT {{ $activePeriod ? '— ' . $activePeriod->nama_periode : '' }}
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">Lulus otomatis menaikkan sabuk (pastikan penilaian pelatih sudah tersimpan)</p>
        </div>

        @if ($activePeriod)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.ukt.periods.exportGraduation', $activePeriod) }}"
                   class="px-3.5 py-2 rounded-xl bg-slate-900 text-amber-300 text-xs font-bold hover:bg-slate-800 transition">
                    Export Rekap per Pelatih (ZIP)
                </a>

                @if (!empty($trainers))
                    <form method="GET" action="{{ route('admin.ukt.periods.exportGraduation', $activePeriod) }}" class="flex items-center gap-1.5">
                        <select name="trainer_id" class="rounded-xl border-slate-300 text-xs">
                            <option value="">Semua Pelatih</option>
                            @foreach($trainers as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                        <button class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                            Download CSV
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    @if ($activePeriod && $registrations->isNotEmpty())
        <div class="px-6 py-3 bg-slate-50 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer mr-2">
                    <input type="checkbox" id="check-all-ukt" class="rounded border-slate-300 text-slate-900 focus:ring-amber-500">
                    Pilih Semua
                </label>

                <button type="button" onclick="submitBulkGraduation('lulus')"
                        class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-500 transition cursor-pointer">
                    Luluskan Terpilih
                </button>

                <button type="button" onclick="submitBulkGraduation('tidak_lulus')"
                        class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold hover:bg-rose-500 transition cursor-pointer">
                    Tidak Lulus Terpilih
                </button>

                <button type="button" onclick="submitBulkGraduation('proses')"
                        class="px-3 py-1.5 rounded-lg bg-slate-200 text-slate-800 text-xs font-bold hover:bg-slate-300 transition cursor-pointer">
                    Set Proses
                </button>
            </div>

            <span id="selected-ukt-count" class="text-xs font-semibold text-slate-500">0 dipilih</span>
        </div>

        <form id="bulk-graduation-form" method="POST" action="{{ route('admin.ukt.registrations.bulkGraduation', $activePeriod) }}" class="hidden">
            @csrf
            <input type="hidden" name="status_lulus" id="bulk-graduation-status" value="lulus">
            <input type="hidden" name="force_graduation" id="bulk-force-graduation" value="0">
            <div id="bulk-registration-ids"></div>
        </form>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-slate-200 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 w-10 text-center">
                        <span class="sr-only">Pilih</span>
                    </th>
                    <th class="px-4 py-3">Murid</th>
                    <th class="px-4 py-3">Dojo</th>
                    <th class="px-4 py-3">Sabuk Awal → Target</th>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Penilai</th>
                    <th class="px-4 py-3">Status Nilai</th>
                    <th class="px-4 py-3">Kelulusan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registrations as $r)
                    @php
                        $invStatus = $r->invoice->status ?? '-';
                        $invClass = match($invStatus) {
                            'paid' => 'bg-emerald-100 text-emerald-800',
                            'pending' => 'bg-amber-100 text-amber-800',
                            default => 'bg-slate-100 text-slate-700',
                        };

                        $rawAssessments = $r->assessments ?? null;
                        if ($rawAssessments instanceof \Illuminate\Support\Collection) {
                            $assessment = $rawAssessments->first();
                        } elseif (is_array($rawAssessments)) {
                            $assessment = $rawAssessments[0] ?? null;
                        } else {
                            $assessment = $rawAssessments;
                        }

                        $examinerName = $assessment?->assignment?->examiner?->name ?? '-';
                        $scores = is_array($assessment?->scores ?? null) ? $assessment->scores : [];

                        $hasSavedScores = collect($scores)->contains(function ($entry) {
                            if (is_array($entry)) {
                                $nilai = $entry['nilai'] ?? null;
                                $status = $entry['status'] ?? 'diujikan';
                                return (is_scalar($nilai) && trim((string) $nilai) !== '') || $status === 'tdk_diujikan';
                            }
                            return is_scalar($entry) && trim((string) $entry) !== '';
                        });

                        $isSaved = (bool) ($assessment && ($assessment->graded_at !== null || $hasSavedScores));
                        $rec = $assessment?->recommendation ?? 'pending';
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3 text-center">
                            <input type="checkbox"
                                   class="ukt-row-checkbox rounded border-slate-300 text-slate-900 focus:ring-amber-500"
                                   value="{{ $r->id }}"
                                   data-name="{{ $r->student->nama_lengkap }}"
                                   data-saved="{{ $isSaved ? '1' : '0' }}">
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $r->student->nama_lengkap }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $r->student->dojo->nama_dojo }}</td>
                        <td class="px-4 py-3 text-xs">{{ $r->beltAwal->nama_sabuk }} → <strong class="text-slate-900">{{ $r->beltTarget->nama_sabuk }}</strong></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $invClass }}">{{ $invStatus }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-700">{{ $examinerName }}</td>
                        <td class="px-4 py-3 text-xs">
                            @if ($isSaved)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                    Sudah Disimpan
                                </span>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    Rek: <strong class="uppercase">{{ $rec }}</strong>
                                    @if ($assessment?->graded_at)
                                        · {{ \Illuminate\Support\Carbon::parse($assessment->graded_at)->format('d/m H:i') }}
                                    @endif
                                </div>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                    Belum Disimpan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.ukt.registrations.update', $r) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="status_lulus" class="rounded-lg border-slate-300 text-xs focus:border-amber-500 focus:ring-amber-500">
                                    <option value="proses" @selected($r->status_lulus === 'proses')>Proses</option>
                                    <option value="lulus" @selected($r->status_lulus === 'lulus')>Lulus</option>
                                    <option value="tidak_lulus" @selected($r->status_lulus === 'tidak_lulus')>Tidak Lulus</option>
                                </select>
                                <button class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-700 transition cursor-pointer">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada peserta UKT pada periode aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($activePeriod && $registrations->isNotEmpty())
<script>
    (() => {
        const checkAll = document.getElementById('check-all-ukt');
        const countEl = document.getElementById('selected-ukt-count');
        const rowBoxes = () => Array.from(document.querySelectorAll('.ukt-row-checkbox'));

        function syncCount() {
            const boxes = rowBoxes();
            const checked = boxes.filter(cb => cb.checked);
            if (countEl) countEl.textContent = `${checked.length} dipilih`;
            if (checkAll) {
                checkAll.checked = boxes.length > 0 && checked.length === boxes.length;
                checkAll.indeterminate = checked.length > 0 && checked.length < boxes.length;
            }
        }

        checkAll?.addEventListener('change', () => {
            rowBoxes().forEach(cb => { cb.checked = checkAll.checked; });
            syncCount();
        });

        document.addEventListener('change', (e) => {
            if (e.target.classList?.contains('ukt-row-checkbox')) {
                syncCount();
            }
        });

        window.submitBulkGraduation = function (status) {
            const selected = rowBoxes().filter(cb => cb.checked);
            if (selected.length === 0) {
                alert('Pilih minimal 1 peserta dulu.');
                return;
            }

            const ids = selected.map(cb => cb.value);
            const labelMap = {
                lulus: 'Lulus',
                tidak_lulus: 'Tidak Lulus',
                proses: 'Proses',
            };
            const label = labelMap[status] ?? status;

            let forceGraduation = '0';
            if (status === 'lulus') {
                const unsaved = selected.filter(cb => cb.dataset.saved !== '1');
                if (unsaved.length > 0) {
                    const names = unsaved.map(cb => cb.dataset.name || `#${cb.value}`).join(', ');
                    const override = confirm(
                        `Penilaian pelatih belum tersimpan untuk: ${names}.\n\nTetap paksa luluskan dan naikkan sabuk?`
                    );
                    if (!override) return;
                    forceGraduation = '1';
                } else if (!confirm(`Ubah status kelulusan ${ids.length} peserta menjadi "${label}"?`)) {
                    return;
                }
            } else if (!confirm(`Ubah status kelulusan ${ids.length} peserta menjadi "${label}"?`)) {
                return;
            }

            const container = document.getElementById('bulk-registration-ids');
            const statusInput = document.getElementById('bulk-graduation-status');
            const forceInput = document.getElementById('bulk-force-graduation');
            const form = document.getElementById('bulk-graduation-form');

            container.innerHTML = '';
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'registration_ids[]';
                input.value = id;
                container.appendChild(input);
            });

            statusInput.value = status;
            forceInput.value = forceGraduation;
            form.submit();
        };
    })();
</script>
@endif
@endsection