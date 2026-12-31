<?php

namespace App\Services;

use App\Models\UktAssessment;
use App\Models\UktExaminerAssignment;
use App\Models\UktPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class UktExcelExportService
{
    public function storeForAssignment(UktExaminerAssignment $assignment): string
    {
        $assignment->loadMissing([
            'period',
            'examiner',
            'belt',
            'assessments.registration.student.dojo',
            'assessments.registration.beltAwal',
            'assessments.registration.beltTarget',
        ]);

        $criteriaKeys = $this->resolveCriteriaKeys();
        $materialsMap = config('ukt.materials', []);

        $filename = sprintf(
            'exports/penilaian-ukt-assignment-%s-%s.csv',
            $assignment->id,
            now()->format('Ymd-His')
        );

        $headings = [
            'No',
            'Nama Peserta',
            'NIA',
            'Dojo',
            'Sabuk Awal',
            'Sabuk Target',
            ...$this->buildAspectHeadings($criteriaKeys, $materialsMap),
            'Rekomendasi',
            'Catatan',
        ];

        $lines = [$this->toCsvLine($headings)];

        $assessments = Collection::make($assignment->assessments ?? [])->values();
        foreach ($assessments as $index => $assessment) {
            $reg = $assessment->registration ?? null;
            $student = $reg?->student;

            $beltAwal = $reg?->beltAwal?->nama_sabuk
                ?? $student?->belt?->nama_sabuk
                ?? '-';

            $beltTarget = $reg?->beltTarget?->nama_sabuk
                ?? $assignment->belt?->nama_sabuk
                ?? '-';

            $scores = is_array($assessment->scores ?? null) ? $assessment->scores : [];

            $row = [
                $index + 1,
                $student?->nama_lengkap ?? '-',
                $student?->nia ?? '-',
                $student?->dojo?->nama_dojo ?? '-',
                $beltAwal,
                $beltTarget,
                ...$this->extractAspectCells($scores, $criteriaKeys, $assessment),
                $assessment->recommendation ?? $assessment->status ?? 'pending',
                $assessment->notes ?? $assessment->catatan ?? '',
            ];

            $lines[] = $this->toCsvLine($row);
        }

        $this->writeCsv($filename, $lines);

        if ($assignment->isFillable('excel_path') || array_key_exists('excel_path', $assignment->getAttributes())) {
            $assignment->forceFill([
                'excel_path'  => $filename,
                'exported_at' => now(),
            ])->save();
        }

        return $filename;
    }

    public function generateForAssignment(UktExaminerAssignment $assignment): string
    {
        return $this->storeForAssignment($assignment);
    }

    public function exportGraduationByPeriod(UktPeriod $period, ?int $trainerId = null): string
    {
        $period->loadMissing([
            'registrations.student.dojo',
            'registrations.beltAwal',
            'registrations.beltTarget',
        ]);

        $registrations = Collection::make($period->registrations ?? []);
        $regIds = $registrations->pluck('id')->filter()->values();

        $assessmentsByReg = $regIds->isNotEmpty()
            ? UktAssessment::query()
                ->whereIn('ukt_registration_id', $regIds)
                ->with(['assignment.examiner'])
                ->get()
                ->groupBy('ukt_registration_id')
            : collect();

        $grouped = $registrations->groupBy(function ($reg) use ($assessmentsByReg) {
            $dojo = $reg->student?->dojo;
            $trainerFromDojo = $dojo?->trainer_id ?? $dojo?->pelatih_id ?? $dojo?->user_id ?? null;
            $firstAssn = $assessmentsByReg->get($reg->id)?->first()?->assignment;
            $trainerFromAssn = $firstAssn?->examiner_id ?? null;

            return $trainerFromDojo ?? $trainerFromAssn ?? 0;
        });

        if ($trainerId !== null) {
            $grouped = $grouped->filter(fn ($items, $key) => (int) $key === $trainerId);
        }

        $criteriaKeys = $this->resolveCriteriaKeys();
        $materialsMap = config('ukt.materials', []);

        $folder = "exports/ukt-period-{$period->id}-" . now()->format('Ymd-His');
        Storage::disk('local')->makeDirectory($folder);

        $createdFiles = [];
        $headings = [
            'No',
            'Periode',
            'Dojo',
            'Pelatih',
            'Nama Peserta',
            'NIA',
            'Sabuk Awal',
            'Sabuk Target',
            ...$this->buildAspectHeadings($criteriaKeys, $materialsMap),
            'Rekomendasi Penguji',
            'Kelulusan Final Admin',
            'Catatan Manual / Paraf',
        ];

        foreach ($grouped as $examinerKey => $rows) {
            $firstReg = $rows->first();
            $dojoName = $firstReg?->student?->dojo?->nama_dojo ?? 'umum';
            $firstAssn = $assessmentsByReg->get($firstReg?->id)?->first()?->assignment;
            $examinerName = $firstAssn?->examiner?->name
                ?? $firstReg?->student?->dojo?->trainer?->name
                ?? "pelatih-{$examinerKey}";

            $safeSlug = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower("{$dojoName}-{$examinerName}"));
            $relativeCsv = "{$folder}/rekap-kelulusan-{$safeSlug}.csv";

            $lines = [$this->toCsvLine($headings)];

            foreach ($rows->values() as $idx => $reg) {
                $student = $reg->student;
                $assessment = $assessmentsByReg->get($reg->id)?->first();
                $scores = is_array($assessment?->scores ?? null) ? $assessment->scores : [];

                $beltTarget = $reg->beltTarget?->nama_sabuk
                    ?? $assessment?->assignment?->belt?->nama_sabuk
                    ?? '-';

                $lines[] = $this->toCsvLine([
                    $idx + 1,
                    $period->nama_periode,
                    $student?->dojo?->nama_dojo ?? '-',
                    $examinerName,
                    $student?->nama_lengkap ?? '-',
                    $student?->nia ?? '-',
                    $reg->beltAwal?->nama_sabuk ?? '-',
                    $beltTarget,
                    ...$this->extractAspectCells($scores, $criteriaKeys, $assessment),
                    $assessment?->recommendation ?? $assessment?->status ?? 'pending',
                    $reg->status_lulus ?? 'proses',
                    '',
                ]);
            }

            $this->writeCsv($relativeCsv, $lines);
            $createdFiles[] = $relativeCsv;
        }

        if ($createdFiles === []) {
            throw new RuntimeException('Tidak ada data rekap kelulusan UKT untuk di-export.');
        }

        if ($trainerId !== null || ! class_exists(ZipArchive::class)) {
            return $createdFiles[0];
        }

        $zipRelative = "{$folder}.zip";
        $zipFullPath = Storage::disk('local')->path($zipRelative);
        $zip = new ZipArchive();

        if ($zip->open($zipFullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file ZIP rekap kelulusan UKT.');
        }

        foreach ($createdFiles as $csvPath) {
            $zip->addFile(Storage::disk('local')->path($csvPath), basename($csvPath));
        }
        $zip->close();

        return $zipRelative;
    }

    /**
     * @return array<int, string>
     */
    private function resolveCriteriaKeys(): array
    {
        $materials = config('ukt.materials', []);
        if (is_array($materials) && $materials !== []) {
            return array_map('strval', array_keys($materials));
        }

        $criteria = config('ukt.criteria', ['aspek_1', 'aspek_2', 'aspek_3']);
        return is_array($criteria) ? array_map('strval', $criteria) : ['aspek_1', 'aspek_2', 'aspek_3'];
    }

    /**
     * @param  array<int, string>  $criteriaKeys
     * @param  array<string, mixed>  $materialsMap
     * @return array<int, string>
     */
    private function buildAspectHeadings(array $criteriaKeys, array $materialsMap): array
    {
        $headings = [];

        foreach ($criteriaKeys as $key) {
            $label = $materialsMap[$key] ?? null;
            $labelText = is_scalar($label) ? trim((string) $label) : Str::headline($key);
            $headings[] = "{$key} - {$labelText}";
        }

        return $headings;
    }

    /**
     * @param  array<string, mixed>  $scores
     * @param  array<int, string>  $criteriaKeys
     * @return array<int, string>
     */
    private function extractAspectCells(array $scores, array $criteriaKeys, ?UktAssessment $assessment): array
    {
        $cells = [];

        foreach ($criteriaKeys as $key) {
            $entry = $scores[$key] ?? null;

            if (is_array($entry)) {
                $status = ($entry['status'] ?? 'diujikan') === 'tdk_diujikan'
                    ? 'tdk_diujikan'
                    : 'diujikan';

                if ($status === 'tdk_diujikan') {
                    $cells[] = 'TDK DIUJIKAN';
                    continue;
                }

                $nilai = $entry['nilai'] ?? null;
                $cells[] = (is_scalar($nilai) && trim((string) $nilai) !== '')
                    ? strtoupper(trim((string) $nilai))
                    : '-';
                continue;
            }

            if (is_scalar($entry) && trim((string) $entry) !== '') {
                $cells[] = strtoupper(trim((string) $entry));
                continue;
            }

            // Fallback legacy jika hanya 1 aspek pertama yang tersimpan di kolom nilai/score
            if ($key === ($criteriaKeys[0] ?? null) && $assessment !== null) {
                $fallback = $assessment->nilai ?? $assessment->score ?? null;
                $cells[] = (is_scalar($fallback) && trim((string) $fallback) !== '')
                    ? strtoupper(trim((string) $fallback))
                    : '-';
                continue;
            }

            $cells[] = '-';
        }

        return $cells;
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function writeCsv(string $path, array $lines): void
    {
        $content = "\xEF\xBB\xBF" . implode("\r\n", $lines) . "\r\n";
        Storage::disk('local')->put($path, $content);
    }

    /**
     * @param  array<int, mixed>  $fields
     */
    private function toCsvLine(array $fields): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $fields);
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        return rtrim((string) $line, "\r\n");
    }
}