<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\UktAssessment;
use App\Models\UktExaminerAssignment;
use App\Models\UktPeriod;
use App\Services\UktExcelExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UktAssessmentController extends Controller
{
    public function index(): View
    {
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();
        $userId = auth()->id();

        $assignments = collect();
        if ($activePeriod) {
            $assignments = UktExaminerAssignment::where('ukt_period_id', $activePeriod->id)
                ->where('examiner_id', $userId)
                ->with([
                    'belt',
                    'assessments.registration.student.dojo',
                    'assessments.registration.beltAwal',
                    'assessments.registration.beltTarget',
                ])
                ->get();
        }

        $materials = config('ukt.materials', []);
        $criteria = ! empty($materials)
            ? array_keys($materials)
            : config('ukt.criteria', ['aspek_1', 'aspek_2', 'aspek_3']);

        $gradesConfig = config('ukt.grades', ['M', 'B', 'CB', 'C']);
        $grades = array_is_list($gradesConfig)
            ? $gradesConfig
            : array_keys($gradesConfig);

        return view('pelatih.assessments.index', [
            'activePeriod' => $activePeriod,
            'assignments'  => $assignments,
            'criteria'     => $criteria,
            'grades'       => $grades,
        ]);
    }

    public function saveBatch(
        Request $request,
        UktExaminerAssignment $assignment,
        UktExcelExportService $excelService
    ): RedirectResponse {
        abort_unless($assignment->examiner_id === auth()->id(), 403);

        $assignment->loadMissing('period');
        if ($assignment->period?->grading_closed_at !== null || $assignment->locked_at !== null) {
            return back()->with('error', 'Penilaian UKT sudah ditutup oleh admin. Perubahan nilai dikunci.');
        }

        $materials = config('ukt.materials', []);
        $criteria = ! empty($materials)
            ? array_keys($materials)
            : config('ukt.criteria', ['aspek_1', 'aspek_2', 'aspek_3']);

        $gradesConfig = config('ukt.grades', ['M', 'B', 'CB', 'C']);
        $grades = array_values(array_map(
            static fn ($g) => strtoupper((string) $g),
            array_is_list($gradesConfig) ? $gradesConfig : array_keys($gradesConfig)
        ));

        $validated = $request->validate([
            'assessments' => ['required', 'array'],
            'assessments.*.scores' => ['nullable', 'array'],
            'assessments.*.scores.*' => ['nullable'],
            'assessments.*.scores.*.nilai' => ['nullable', 'string', Rule::in($grades)],
            'assessments.*.scores.*.status' => ['nullable', 'string', Rule::in(['diujikan', 'tdk_diujikan'])],
            'assessments.*.recommendation' => ['required', Rule::in(['pending', 'lulus', 'tidak_lulus'])],
            'assessments.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($assignment, $validated, $criteria) {
            $allowedIds = UktAssessment::where('ukt_examiner_assignment_id', $assignment->id)
                ->pluck('id')
                ->flip();

            foreach ($validated['assessments'] as $assessmentId => $payload) {
                $assessmentId = (int) $assessmentId;
                if (! $allowedIds->has($assessmentId)) {
                    continue;
                }

                $rawScores = is_array($payload['scores'] ?? null) ? $payload['scores'] : [];
                $cleanScores = [];
                $hasAnyScore = false;

                foreach ($criteria as $criterion) {
                    $key = (string) $criterion;
                    $entry = $rawScores[$key] ?? ($rawScores[$criterion] ?? null);

                    if (is_array($entry)) {
                        $nilaiRaw = $entry['nilai'] ?? null;
                        $nilai = (is_string($nilaiRaw) && trim($nilaiRaw) !== '')
                            ? strtoupper(trim($nilaiRaw))
                            : null;

                        $statusRaw = $entry['status'] ?? 'diujikan';
                        $status = $statusRaw === 'tdk_diujikan' ? 'tdk_diujikan' : 'diujikan';
                    } else {
                        $nilai = (is_string($entry) && trim($entry) !== '')
                            ? strtoupper(trim($entry))
                            : null;
                        $status = 'diujikan';
                    }

                    $cleanScores[$key] = [
                        'nilai'  => $nilai,
                        'status' => $status,
                    ];

                    if ($nilai !== null || $status === 'tdk_diujikan') {
                        $hasAnyScore = true;
                    }
                }

                $recommendation = $payload['recommendation'];

                UktAssessment::where('id', $assessmentId)->update([
                    'scores'         => $cleanScores,
                    'recommendation' => $recommendation,
                    'notes'          => $payload['notes'] ?? null,
                    'graded_at'      => ($hasAnyScore || $recommendation !== 'pending') ? now() : null,
                ]);
            }
        });

        $freshAssignment = $assignment->fresh([
            'period',
            'examiner',
            'belt',
            'assessments.registration.student.dojo',
            'assessments.registration.beltAwal',
            'assessments.registration.beltTarget',
        ]);

        if ($freshAssignment) {
            $excelService->storeForAssignment($freshAssignment);
        }

        return back()->with('success', 'Nilai tersimpan dan file rekap (.csv) otomatis diperbarui.');
    }

    public function downloadExcel(
        UktExaminerAssignment $assignment,
        UktExcelExportService $excelService
    ): BinaryFileResponse|StreamedResponse {
        $user = auth()->user();
        $isAllowed = $assignment->examiner_id === $user->id
            || in_array($user->role, ['admin', 'kestafel'], true);

        abort_unless($isAllowed, 403);

        $path = is_string($assignment->excel_path) ? $assignment->excel_path : null;
        if (! $path || ! Storage::disk('local')->exists($path)) {
            $path = $excelService->storeForAssignment($assignment);
        }

        return Storage::disk('local')->download($path, basename($path));
    }

    public function closeGrading(UktPeriod $period): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $period->update([
            'grading_closed_at' => now(),
            'grading_closed_by' => auth()->id(),
        ]);

        return back()->with('success', "Penilaian periode {$period->nama_periode} berhasil ditutup.");
    }

    public function reopenGrading(UktPeriod $period): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $period->update([
            'grading_closed_at' => null,
            'grading_closed_by' => null,
        ]);

        return back()->with('success', "Penilaian periode {$period->nama_periode} dibuka kembali.");
    }
}