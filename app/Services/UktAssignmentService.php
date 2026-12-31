<?php

namespace App\Services;

use App\Models\UktAssessment;
use App\Models\UktExaminerAssignment;
use App\Models\UktPeriod;
use App\Models\UktRegistration;
use Illuminate\Support\Facades\DB;

class UktAssignmentService
{
    public function maxStudentsPerExaminer(): int
    {
        return (int) config('ukt.max_students_per_examiner', 15);
    }

    /**
     * @param  array<int|string, array<int>>  $beltExaminerIds  [belt_id => [user_id, ...]]
     * @return array{assigned_count: int, unassigned_count: int, belts_missing_examiner: int}
     */
    public function autoAssignByBelt(UktPeriod $period, array $beltExaminerIds): array
    {
        $maxPerExaminer = $this->maxStudentsPerExaminer();

        return DB::transaction(function () use ($period, $beltExaminerIds, $maxPerExaminer) {
            $groupedRegistrations = UktRegistration::query()
                ->where('ukt_period_id', $period->id)
                ->orderBy('belt_target_id')
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->groupBy('belt_target_id');

            $assignedCount = 0;
            $unassignedCount = 0;
            $beltsMissingExaminer = 0;

            foreach ($groupedRegistrations as $beltId => $registrations) {
                $beltId = (int) $beltId;
                $rawIds = $beltExaminerIds[$beltId] ?? $beltExaminerIds[(string) $beltId] ?? [];
                $examinerIds = array_values(array_unique(array_filter(array_map('intval', $rawIds))));

                if (empty($examinerIds)) {
                    $beltsMissingExaminer++;
                    $unassignedCount += $registrations->count();
                    continue;
                }

                $existingAssignmentIds = UktExaminerAssignment::query()
                    ->where('ukt_period_id', $period->id)
                    ->where('belt_id', $beltId)
                    ->pluck('id');

                if ($existingAssignmentIds->isNotEmpty()) {
                    UktAssessment::query()
                        ->whereIn('ukt_examiner_assignment_id', $existingAssignmentIds)
                        ->whereNull('graded_at')
                        ->delete();
                }

                $chunks = $registrations->chunk($maxPerExaminer);

                foreach ($examinerIds as $index => $examinerId) {
                    $assignment = UktExaminerAssignment::updateOrCreate(
                        [
                            'ukt_period_id' => $period->id,
                            'belt_id' => $beltId,
                            'examiner_id' => $examinerId,
                        ],
                        ['max_students' => $maxPerExaminer]
                    );

                    $batch = $chunks->get($index, collect());
                    foreach ($batch as $registration) {
                        UktAssessment::updateOrCreate(
                            ['ukt_registration_id' => $registration->id],
                            [
                                'ukt_examiner_assignment_id' => $assignment->id,
                                'examiner_id' => $examinerId,
                            ]
                        );
                        $assignedCount++;
                    }
                }

                $capacity = count($examinerIds) * $maxPerExaminer;
                if ($registrations->count() > $capacity) {
                    $unassignedCount += $registrations->count() - $capacity;
                }
            }

            return [
                'assigned_count' => $assignedCount,
                'unassigned_count' => $unassignedCount,
                'belts_missing_examiner' => $beltsMissingExaminer,
            ];
        });
    }
}