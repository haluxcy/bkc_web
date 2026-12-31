<?php

namespace App\Http\Controllers;

use App\Models\Belt;
use App\Models\Dojo;
use App\Models\Student;
use App\Models\UktInvoice;
use App\Models\UktPeriod;
use App\Models\UktRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PelatihController extends Controller
{
    public function dashboard(): View
    {
        $dojos = Dojo::where('user_id', auth()->id())
            ->where('is_active', true)
            ->with(['students' => fn ($q) => $q->with('belt')->orderBy('nama_lengkap')])
            ->withCount('students')
            ->orderBy('nama_dojo')
            ->get();

        $belts = Belt::orderBy('urutan')->get();
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();

        return view('pelatih.dashboard', compact('dojos', 'belts', 'activePeriod'));
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'dojo_id' => ['required', 'integer'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nia' => ['nullable', 'string', 'max:50', 'unique:students,nia'],
            'belt_id' => ['required', 'exists:belts,id'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:80'],
            'tanggal_lahir' => ['nullable', 'date'],
        ]);

        $dojo = Dojo::where('id', $data['dojo_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        Student::create([
            'dojo_id' => $dojo->id,
            'belt_id' => $data['belt_id'],
            'nia' => $data['nia'] ?: null,
            'nama_lengkap' => $data['nama_lengkap'],
            'tempat_lahir' => $data['tempat_lahir'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $data['jenis_kelamin'],
            'status' => 'aktif',
        ]);

        return back()->with('success', "Murid {$data['nama_lengkap']} berhasil masuk ke {$dojo->nama_dojo}.");
    }

    public function uktIndex(): View
    {
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();
        $dojos = Dojo::where('user_id', auth()->id())
            ->where('is_active', true)
            ->withCount('students')
            ->orderBy('nama_dojo')
            ->get();
        $invoices = UktInvoice::where('user_id', auth()->id())
            ->with(['period', 'dojo', 'registrations'])
            ->latest()
            ->get();

        return view('pelatih.ukt.index', compact('activePeriod', 'dojos', 'invoices'));
    }

    public function uktDojo(Dojo $dojo): View
    {
        abort_if($dojo->user_id !== auth()->id(), 403, 'Ini bukan dojo binaan Anda.');

        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();
        $belts = Belt::orderBy('urutan')->get()->keyBy('urutan');
        $students = $dojo->students()
            ->with('belt')
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        $existingInvoice = $activePeriod
            ? UktInvoice::where('ukt_period_id', $activePeriod->id)
                ->where('dojo_id', $dojo->id)
                ->with(['registrations.student', 'registrations.targetBelt'])
                ->first()
            : null;

        return view('pelatih.ukt.dojo', compact('dojo', 'activePeriod', 'students', 'belts', 'existingInvoice'));
    }

    public function storeUktInvoice(Request $request, Dojo $dojo): RedirectResponse
    {
        abort_if($dojo->user_id !== auth()->id(), 403, 'Ini bukan dojo binaan Anda.');

        $data = $request->validate([
            'ukt_period_id' => ['required', 'exists:ukt_periods,id'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'distinct'],
        ]);

        $period = UktPeriod::where('id', $data['ukt_period_id'])
            ->where('is_active', true)
            ->firstOrFail();

        if (UktInvoice::where('ukt_period_id', $period->id)->where('dojo_id', $dojo->id)->exists()) {
            return back()->with('error', "Invoice UKT untuk {$dojo->nama_dojo} di periode ini sudah diterbitkan.");
        }

        $students = Student::with('belt')
            ->where('dojo_id', $dojo->id)
            ->whereIn('id', $data['student_ids'])
            ->where('status', 'aktif')
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Tidak ada murid valid yang dipilih.');
        }

        $belts = Belt::orderBy('urutan')->get();
        $beltsByOrder = $belts->groupBy('urutan');
        $fallbackBelt = $belts->first();

        try {
            DB::transaction(function () use ($period, $dojo, $students, $beltsByOrder, $fallbackBelt) {
                $invoice = UktInvoice::create([
                    'no_invoice' => sprintf(
                        'INV-UKT-%s-D%d-%s',
                        now()->format('Ymd'),
                        $dojo->id,
                        strtoupper(substr(uniqid(), -4))
                    ),
                    'ukt_period_id' => $period->id,
                    'dojo_id' => $dojo->id,
                    'user_id' => auth()->id(),
                    'total_peserta' => 0,
                    'total_tagihan' => 0,
                    'status' => 'unpaid',
                ]);

                $totalPeserta = 0;
                $totalTagihan = 0;

                foreach ($students as $student) {
                    $currentBelt = $student->belt;
                    $nextOrder = $currentBelt ? ((int) $currentBelt->urutan + 1) : null;
                    $targetBelt = ($nextOrder !== null ? $beltsByOrder->get($nextOrder)?->first() : null)
                        ?? $currentBelt
                        ?? $fallbackBelt;

                    $beltAwalId = $student->belt_id ?? $currentBelt?->id ?? $targetBelt?->id;
                    $beltTargetId = $targetBelt?->id ?? $beltAwalId;

                    if (! $beltAwalId || ! $beltTargetId) {
                        throw new \RuntimeException("Data sabuk murid {$student->nama_lengkap} belum lengkap.");
                    }

                    $biaya = (int) ($targetBelt?->biaya_ukt ?? 0);

                    UktRegistration::create([
                        'ukt_period_id' => $period->id,
                        'ukt_invoice_id' => $invoice->id,
                        'student_id' => $student->id,
                        'belt_awal_id' => $beltAwalId,
                        'belt_target_id' => $beltTargetId,
                        'biaya' => $biaya,
                        'status_lulus' => 'proses',
                    ]);

                    $totalPeserta++;
                    $totalTagihan += $biaya;
                }

                $invoice->update([
                    'total_peserta' => $totalPeserta,
                    'total_tagihan' => $totalTagihan,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('pelatih.ukt.index')
            ->with('success', "Invoice UKT untuk {$dojo->nama_dojo} berhasil dibuat.");
    }

    public function uploadProof(Request $request, UktInvoice $invoice): RedirectResponse
    {
        $user = $request->user();

        if ($invoice->user_id !== $user->id && $invoice->dojo?->user_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($invoice->bukti_bayar && Storage::disk('public')->exists($invoice->bukti_bayar)) {
            Storage::disk('public')->delete($invoice->bukti_bayar);
        }

        $path = $validated['bukti_bayar']->store('bukti-bayar-ukt', 'public');

        $invoice->update([
            'bukti_bayar' => $path,
            'status' => $invoice->status === 'paid' ? 'paid' : 'pending',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi Bendahara.');
    }

    public function editStudent(Student $student): View
    {
        $student->load('dojo');
        abort_if($student->dojo->user_id !== auth()->id(), 403, 'Ini bukan murid dari dojo binaan Anda.');

        $dojos = Dojo::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('nama_dojo')
            ->get();
        $belts = Belt::orderBy('urutan')->get();

        return view('pelatih.students.edit', compact('student', 'dojos', 'belts'));
    }

    public function updateStudent(Request $request, Student $student): RedirectResponse
    {
        $student->load('dojo');
        abort_if($student->dojo->user_id !== auth()->id(), 403, 'Ini bukan murid dari dojo binaan Anda.');

        $data = $request->validate([
            'dojo_id' => ['required', 'integer'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nia' => ['nullable', 'string', 'max:50', 'unique:students,nia,' . $student->id],
            'belt_id' => ['required', 'exists:belts,id'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:80'],
            'tanggal_lahir' => ['nullable', 'date'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $targetDojo = Dojo::where('id', $data['dojo_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $student->update([
            'dojo_id' => $targetDojo->id,
            'belt_id' => $data['belt_id'],
            'nia' => $data['nia'] ?: null,
            'nama_lengkap' => $data['nama_lengkap'],
            'tempat_lahir' => $data['tempat_lahir'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $data['jenis_kelamin'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('pelatih.dashboard')
            ->with('success', "Data murid {$student->nama_lengkap} berhasil diperbarui.");
    }

    public function destroyStudent(Student $student): RedirectResponse
    {
        $student->load('dojo');
        abort_if($student->dojo->user_id !== auth()->id(), 403, 'Ini bukan murid dari dojo binaan Anda.');

        if ($student->uktRegistrations()->exists()) {
    $student->update(['status' => 'nonaktif']);

    return back()->with(
        'warning',
        "Murid {$student->nama_lengkap} memiliki riwayat UKT, jadi statusnya diubah menjadi nonaktif."
    );
}

$student->delete();

        return back()->with('success', "Murid {$nama} berhasil dihapus.");
    }

    public function bulkDestroyStudents(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'distinct'],
        ], [
            'student_ids.required' => 'Pilih minimal satu murid yang ingin dihapus.',
        ]);

        $students = Student::with('dojo')
            ->whereIn('id', $data['student_ids'])
            ->get();

        if ($students->isEmpty() || $students->contains(fn ($s) => $s->dojo?->user_id !== auth()->id())) {
            abort(403, 'Ada murid yang bukan dari dojo binaan Anda.');
        }

        $blocked = $students->filter(fn ($s) => $s->uktRegistrations()->exists());
        $deletable = $students->reject(fn ($s) => $s->uktRegistrations()->exists());

        $deletedCount = 0;
        if ($deletable->isNotEmpty()) {
            $deletedCount = Student::whereIn('id', $deletable->pluck('id'))->delete();
        }

        if ($blocked->isNotEmpty()) {
            $names = $blocked->pluck('nama_lengkap')->implode(', ');
            $msg = "{$deletedCount} murid berhasil dihapus. {$blocked->count()} murid dilewati karena sudah punya riwayat UKT ({$names}); ubah statusnya menjadi nonaktif saja.";

            return back()->with($deletedCount > 0 ? 'success' : 'error', $msg);
        }

        return back()->with('success', "{$deletedCount} murid berhasil dihapus.");
    }
}