<?php

namespace App\Http\Controllers;

use App\Models\UktInvoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BendaharaController extends Controller
{
    public function invoicesIndex(Request $request): View
    {
        $status = in_array($request->string('status')->toString(), ['paid', 'pending', 'unpaid'], true)
            ? $request->string('status')->toString()
            : null;

        $invoices = UktInvoice::query()
            ->with(['dojo.pelatih', 'pelatih', 'period'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $summary = [
            'paid_total' => (int) UktInvoice::where('status', 'paid')->sum('total_tagihan'),
            'pending_total' => (int) UktInvoice::where('status', 'pending')->sum('total_tagihan'),
            'unpaid_total' => (int) UktInvoice::where('status', 'unpaid')->sum('total_tagihan'),
        ];

        return view('bendahara.invoices.index', compact('invoices', 'summary', 'status'));
    }

    public function verifyInvoice(UktInvoice $invoice): RedirectResponse
    {
        $invoice->update([
            'status' => 'paid',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        $noInvoice = $invoice->no_invoice ?? ('INV-' . $invoice->id);

        return back()->with('success', "Invoice {$noInvoice} berhasil ditandai lunas.");
    }

    public function cashflowIndex(): View
    {
        $paidInvoices = UktInvoice::query()
            ->with(['dojo', 'period'])
            ->where('status', 'paid')
            ->latest('verified_at')
            ->get();

        $totalPaid = (int) $paidInvoices->sum('total_tagihan');

        $periodSummaries = UktInvoice::query()
            ->with('period')
            ->get()
            ->groupBy('ukt_period_id')
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'period_id' => $first?->ukt_period_id,
                    'nama_periode' => $first?->period?->nama_periode ?? 'Tanpa Periode',
                    'invoice_count' => $group->count(),
                    'paid_count' => $group->where('status', 'paid')->count(),
                    'paid_total' => (int) $group->where('status', 'paid')->sum('total_tagihan'),
                    'pending_total' => (int) $group->where('status', 'pending')->sum('total_tagihan'),
                    'unpaid_total' => (int) $group->where('status', 'unpaid')->sum('total_tagihan'),
                ];
            })
            ->sortByDesc('period_id')
            ->values();

        return view('bendahara.cashflow.index', compact('paidInvoices', 'totalPaid', 'periodSummaries'));
    }

    public function printInvoice(UktInvoice $invoice): View
    {
        $invoice->load([
            'dojo.pelatih',
            'pelatih',
            'period',
            'registrations.student.belt',
            'registrations.targetBelt',
        ]);

        return view('bendahara.invoices.print', compact('invoice'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $status = in_array($request->string('status')->toString(), ['paid', 'pending', 'unpaid'], true)
            ? $request->string('status')->toString()
            : null;

        $query = UktInvoice::query()
            ->with(['dojo.pelatih', 'pelatih', 'period'])
            ->withCount('registrations')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($request->filled('period_id'), fn ($q) => $q->where('ukt_period_id', $request->integer('period_id')))
            ->latest();

        $filename = 'rekap-invoice-ukt-bkc-wil2-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No Invoice',
                'Dojo',
                'Pelatih',
                'Periode UKT',
                'Jumlah Peserta',
                'Total Tagihan (Rp)',
                'Status',
                'Tanggal Dibuat',
                'Tanggal Diverifikasi',
            ], ';');

            $query->chunk(200, function ($invoices) use ($handle) {
                foreach ($invoices as $inv) {
                    $noInvoice = $inv->no_invoice ?? ('INV-' . $inv->id);
                    $pelatihName = $inv->pelatih?->name ?? $inv->dojo?->pelatih?->name ?? '-';
                    $peserta = $inv->total_peserta ?? $inv->registrations_count ?? 0;

                    fputcsv($handle, [
                        $this->sanitizeCsvCell((string) $noInvoice),
                        $this->sanitizeCsvCell((string) ($inv->dojo?->nama_dojo ?? '-')),
                        $this->sanitizeCsvCell((string) $pelatihName),
                        $this->sanitizeCsvCell((string) ($inv->period?->nama_periode ?? '-')),
                        (int) $peserta,
                        (int) ($inv->total_tagihan ?? 0),
                        strtoupper((string) $inv->status),
                        optional($inv->created_at)->format('Y-m-d H:i') ?? '-',
                        optional($inv->verified_at)->format('Y-m-d H:i') ?? '-',
                    ], ';');
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $status = in_array($request->string('status')->toString(), ['paid', 'pending', 'unpaid'], true)
            ? $request->string('status')->toString()
            : null;

        $invoices = UktInvoice::query()
            ->with(['dojo.pelatih', 'pelatih', 'period'])
            ->withCount('registrations')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($request->filled('period_id'), fn ($q) => $q->where('ukt_period_id', $request->integer('period_id')))
            ->latest()
            ->get();

        $filename = 'rekap-invoice-ukt-bkc-wil2-' . now()->format('Y-m-d_His') . '.xls';
        $filterLabel = $status ? strtoupper($status) : 'SEMUA STATUS';
        $printedAt = now()->format('d/m/Y H:i');

        return response()->streamDownload(function () use ($invoices, $filterLabel, $printedAt) {
            $esc = fn (string $v): string => e($this->sanitizeCsvCell($v));

            $totalPeserta = 0;
            $totalTagihan = 0;

            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>';
            echo 'table{border-collapse:collapse;font-family:Calibri,Arial,sans-serif;font-size:11pt;}';
            echo '.title{background:#0F172A;color:#FFFFFF;font-size:14pt;font-weight:bold;padding:10px;text-align:left;}';
            echo '.sub{background:#E2E8F0;color:#334155;font-size:10pt;font-style:italic;padding:6px 10px;text-align:left;}';
            echo 'th{background:#1E293B;color:#A7F3D0;border:1px solid #0F172A;padding:8px;text-align:center;}';
            echo 'td{border:1px solid #CBD5E1;padding:6px 8px;vertical-align:middle;}';
            echo '.alt td{background:#F8FAFC;}';
            echo '.center{text-align:center;}';
            echo '.num{text-align:right;mso-number-format:"\\#\\,\\#\\#0";}';
            echo '.paid{background:#D1FAE5;color:#065F46;font-weight:bold;text-align:center;}';
            echo '.pending{background:#FEF3C7;color:#92400E;font-weight:bold;text-align:center;}';
            echo '.unpaid{background:#FFE4E6;color:#9F1239;font-weight:bold;text-align:center;}';
            echo '.total td{background:#E2E8F0;color:#0F172A;font-weight:bold;border-top:2px solid #0F172A;}';
            echo '</style></head><body><table>';

            echo '<tr><td colspan="9" class="title">' . $esc('BANDUNG KARATE CLUB (BKC) — WILAYAH 2 CIANJUR') . '</td></tr>';
            echo '<tr><td colspan="9" class="sub">' . $esc("Rekap Invoice UKT ({$filterLabel}) — Dicetak: {$printedAt}") . '</td></tr>';

            echo '<tr>';
            foreach (['No Invoice', 'Dojo', 'Pelatih', 'Periode UKT', 'Peserta', 'Total Tagihan (Rp)', 'Status', 'Dibuat', 'Diverifikasi'] as $h) {
                echo '<th>' . $esc($h) . '</th>';
            }
            echo '</tr>';

            foreach ($invoices as $i => $inv) {
                $st = strtolower((string) $inv->status);
                $badgeClass = match ($st) {
                    'paid' => 'paid',
                    'pending' => 'pending',
                    default => 'unpaid',
                };

                $noInvoice = $inv->no_invoice ?? ('INV-' . $inv->id);
                $pelatihName = $inv->pelatih?->name ?? $inv->dojo?->pelatih?->name ?? '-';
                $peserta = (int) ($inv->total_peserta ?? $inv->registrations_count ?? 0);
                $nominal = (int) ($inv->total_tagihan ?? 0);

                $totalPeserta += $peserta;
                $totalTagihan += $nominal;

                $rowClass = ($i % 2 === 1) ? ' class="alt"' : '';

                echo "<tr{$rowClass}>";
                echo '<td>' . $esc((string) $noInvoice) . '</td>';
                echo '<td>' . $esc((string) ($inv->dojo?->nama_dojo ?? '-')) . '</td>';
                echo '<td>' . $esc((string) $pelatihName) . '</td>';
                echo '<td>' . $esc((string) ($inv->period?->nama_periode ?? '-')) . '</td>';
                echo '<td class="center">' . $peserta . '</td>';
                echo '<td class="num">' . $nominal . '</td>';
                echo '<td class="' . $badgeClass . '">' . $esc(strtoupper($st)) . '</td>';
                echo '<td class="center">' . $esc(optional($inv->created_at)->format('d/m/Y H:i') ?? '-') . '</td>';
                echo '<td class="center">' . $esc(optional($inv->verified_at)->format('d/m/Y H:i') ?? '-') . '</td>';
                echo '</tr>';
            }

            echo '<tr class="total">';
            echo '<td colspan="4">TOTAL</td>';
            echo '<td class="center">' . $totalPeserta . '</td>';
            echo '<td class="num">' . $totalTagihan . '</td>';
            echo '<td colspan="3"></td>';
            echo '</tr>';

            echo '</table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    private function sanitizeCsvCell(string $value): string
    {
        $trimmed = ltrim($value);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}