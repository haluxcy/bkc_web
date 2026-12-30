<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->no_invoice ?? ('INV-' . $invoice->id) }} — BKC Wilayah 2 Cianjur</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
            .print-sheet { box-shadow: none !important; border: none !important; margin: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 antialiased p-4 sm:p-8">
    <div class="no-print max-w-4xl mx-auto mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('bendahara.invoices.index') }}"
           class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50">
            ← Kembali ke Daftar Invoice
        </a>
        <button type="button" onclick="window.print()"
                class="px-4 py-2 rounded-xl bg-slate-900 text-emerald-300 text-xs sm:text-sm font-bold hover:bg-slate-800 cursor-pointer">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="print-sheet max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-slate-200 pb-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Bandung Karate Club · Wilayah 2 Cianjur</p>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Rekap Invoice Ujian Kenaikan Tingkat (UKT)</h1>
                <p class="text-xs text-slate-500 mt-1">
                    No. Invoice: <span class="font-mono font-bold text-slate-800">{{ $invoice->no_invoice ?? ('INV-' . $invoice->id) }}</span>
                </p>
            </div>
            <div class="sm:text-right text-xs text-slate-600 space-y-1">
                <p><span class="font-semibold text-slate-900">Status:</span> {{ strtoupper((string) $invoice->status) }}</p>
                <p><span class="font-semibold text-slate-900">Tanggal Cetak:</span> {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm bg-slate-50 rounded-xl p-4 border border-slate-200/70">
            <div>
                <p class="text-[11px] uppercase text-slate-500 font-semibold">Dojo</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $invoice->dojo?->nama_dojo ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase text-slate-500 font-semibold">Pelatih Utama</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $invoice->pelatih?->name ?? $invoice->dojo?->pelatih?->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase text-slate-500 font-semibold">Periode UKT</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $invoice->period?->nama_periode ?? '-' }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-900 text-[11px] uppercase text-slate-700">
                        <th class="py-2.5 pr-3">#</th>
                        <th class="py-2.5 px-3">NIA</th>
                        <th class="py-2.5 px-3">Nama Peserta</th>
                        <th class="py-2.5 px-3">Sabuk Awal</th>
                        <th class="py-2.5 px-3">Sabuk Target</th>
                        <th class="py-2.5 pl-3 text-right">Biaya (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($invoice->registrations as $i => $reg)
                        <tr>
                            <td class="py-2.5 pr-3 text-slate-500">{{ $i + 1 }}</td>
                            <td class="py-2.5 px-3 font-mono text-xs">{{ $reg->student?->nia ?? '-' }}</td>
                            <td class="py-2.5 px-3 font-semibold">{{ $reg->student?->nama_lengkap ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-xs">{{ $reg->student?->belt?->nama_sabuk ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-xs">{{ $reg->targetBelt?->nama_sabuk ?? '-' }}</td>
                            <td class="py-2.5 pl-3 text-right font-mono">{{ number_format((int) ($reg->biaya ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-xs text-slate-400">Rincian peserta belum terlampir pada invoice ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-900 font-bold text-slate-900">
                        <td colspan="5" class="py-3 text-right uppercase text-xs tracking-wider">Total Tagihan</td>
                        <td class="py-3 pl-3 text-right font-mono text-base">
                            Rp {{ number_format((int) ($invoice->total_tagihan ?? 0), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="grid grid-cols-2 gap-8 pt-6 text-center text-xs text-slate-600">
            <div>
                <p>Mengetahui, Pelatih Dojo</p>
                <div class="h-16"></div>
                <p class="font-bold text-slate-900 underline">{{ $invoice->pelatih?->name ?? $invoice->dojo?->pelatih?->name ?? '________________' }}</p>
            </div>
            <div>
                <p>Diverifikasi, Bendahara Wilayah 2</p>
                <div class="h-16"></div>
                <p class="font-bold text-slate-900 underline">{{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>
</body>
</html>