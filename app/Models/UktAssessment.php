<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UktAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ukt_registration_id',
        'ukt_examiner_assignment_id',
        'examiner_id',
        'scores',
        'recommendation',
        'notes',
        'graded_at',
    ];

    protected function casts(): array
    {
        return [
            'scores' => 'array',
            'graded_at' => 'datetime',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(UktRegistration::class, 'ukt_registration_id');
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(UktExaminerAssignment::class, 'ukt_examiner_assignment_id');
    }

    public function examiner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'examiner_id');
    }

    /**
     * Ambil detail 1 materi (1..16) sesuai config('ukt.materials').
     */
    public function materialScore(int $materialNumber): array
    {
        $raw = $this->scores[(string) $materialNumber] ?? $this->scores[$materialNumber] ?? [];

        if (! is_array($raw)) {
            return [
                'nilai' => is_string($raw) && $raw !== '' ? strtoupper($raw) : null,
                'status' => 'diujikan',
            ];
        }

        return [
            'nilai' => isset($raw['nilai']) && $raw['nilai'] !== '' ? strtoupper((string) $raw['nilai']) : null,
            'status' => ($raw['status'] ?? 'diujikan') === 'tdk_diujikan' ? 'tdk_diujikan' : 'diujikan',
        ];
    }

    /**
     * Hitung rata-rata bobot (C=1, CB=2, B=3, M=4) dari materi yang diujikan.
     */
    public function averageWeight(): ?float
    {
        $weights = array_map(
            fn (array $meta) => $meta['weight'] ?? 0,
            config('ukt.grades', [
                'C' => ['weight' => 1],
                'CB' => ['weight' => 2],
                'B' => ['weight' => 3],
                'M' => ['weight' => 4],
            ])
        );

        $materials = array_keys(config('ukt.materials', range(1, 16)));
        $total = 0;
        $count = 0;

        foreach ($materials as $no) {
            $entry = $this->materialScore((int) $no);
            if ($entry['status'] === 'tdk_diujikan' || empty($entry['nilai'])) {
                continue;
            }

            if (isset($weights[$entry['nilai']])) {
                $total += $weights[$entry['nilai']];
                $count++;
            }
        }

        return $count > 0 ? round($total / $count, 2) : null;
    }

    /**
     * Label hasil akhir ala blangko BKC.
     */
    public function finalResultLabel(): string
    {
        $avg = $this->averageWeight();

        if ($avg === null) {
            return '-';
        }

        return match (true) {
            $avg >= 3.5 => 'MEMUASKAN',
            $avg >= 2.75 => 'BAIK',
            $avg >= 2.0 => 'CUKUP BAIK',
            default => 'CUKUP',
        };
    }
}