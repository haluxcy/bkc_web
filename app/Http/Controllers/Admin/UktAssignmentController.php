<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Belt;
use App\Models\UktAssessment;
use App\Models\UktExaminerAssignment;
use App\Models\UktPeriod;
use App\Models\UktRegistration;
use App\Models\User;
use App\Services\UktAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UktAssignmentController extends Controller
{
    public function index(): View
    {
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();

        $belts = Belt::orderBy('urutan')->get();
        $trainers = User::where('role', 'pelatih')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $registrationsByBelt = collect();
        $assignmentsByBelt = collect();

        if ($activePeriod) {
            $registrationsByBelt = UktRegistration::where('ukt_period_id', $activePeriod->id)
                ->get()
                ->groupBy('belt_target_id');

            $assignmentsByBelt = UktExaminerAssignment::where('ukt_period_id', $activePeriod->id)
                ->with(['examiner', 'belt'])
                ->withCount('assessments')
                ->get()
                ->groupBy('belt_id');
        }

        return view('admin.ukt.assignments', compact(
            'activePeriod',
            'belts',
            'trainers',
            'registrationsByBelt',
            'assignmentsByBelt'
        ));
    }

    public function autoAssign(Request $request, UktAssignmentService $service): RedirectResponse
    {
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();
        if (! $activePeriod) {
            return back()->with('error', 'Belum ada periode UKT aktif.');
        }

        $validated = $request->validate([
            'assignments' => ['nullable', 'array'],
            'assignments.*' => ['array'],
            'assignments.*.*' => ['integer', 'exists:users,id'],
        ]);

        $result = $service->autoAssignByBelt($activePeriod, $validated['assignments'] ?? []);

        $msg = "Pembagian selesai: {$result['assigned_count']} peserta terplot.";
        if ($result['unassigned_count'] > 0) {
            $msg .= " Sisa {$result['unassigned_count']} peserta belum kebagian (tambah pelatih penguji agar max 15/pelatih terpenuhi).";
        }

        return back()->with(
            $result['unassigned_count'] > 0 ? 'error' : 'success',
            $msg
        );
    }

    public function finalize(UktPeriod $period): RedirectResponse
    {
        $assessments = UktAssessment::whereHas('registration', fn ($q) => $q->where('ukt_period_id', $period->id))
            ->with('registration.student')
            ->get();

        DB::transaction(function () use ($assessments) {
            foreach ($assessments as $assessment) {
                $reg = $assessment->registration;
                if (! $reg || $assessment->recommendation === 'pending') {
                    continue;
                }

                $reg->update(['status_lulus' => $assessment->recommendation]);

                if ($reg->student) {
                    $beltId = $assessment->recommendation === 'lulus'
                        ? $reg->belt_target_id
                        : $reg->belt_awal_id;
                    $reg->student->update(['belt_id' => $beltId]);
                }
            }
        });

        return back()->with('success', 'Kelulusan UKT dan kenaikan sabuk berhasil disinkronkan.');
    }
}
