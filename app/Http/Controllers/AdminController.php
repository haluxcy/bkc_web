<?php

namespace App\Http\Controllers;

use App\Models\Dojo;
use App\Models\Student;
use App\Models\UktInvoice;
use App\Models\UktPeriod;
use App\Models\UktRegistration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_pelatih' => User::where('role', 'pelatih')->count(),
            'total_dojo' => Dojo::count(),
            'total_murid' => Student::where('status', 'aktif')->count(),
            'pending_invoices' => UktInvoice::where('status', 'pending')->count(),
        ];
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();

        return view('admin.dashboard', compact('stats', 'activePeriod'));
    }

    public function dojosIndex(): View
    {
        $dojos = Dojo::with('pelatih')->withCount('students')->orderBy('nama_dojo')->get();
        $trainers = User::where('role', 'pelatih')->where('is_active', true)->orderBy('name')->get();

        return view('admin.dojos.index', compact('dojos', 'trainers'));
    }

    public function storeDojo(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'nama_dojo' => ['required', 'string', 'max:120'],
            'alamat' => ['required', 'string'],
            'hari_latihan' => ['required', 'string', 'max:80'],
            'jam_latihan' => ['required', 'string', 'max:50'],
        ]);
        Dojo::create($data + ['is_active' => true]);

        return back()->with('success', "Dojo {$data['nama_dojo']} berhasil dibuat.");
    }

    public function trainersIndex(): View
    {
        $trainers = User::where('role', 'pelatih')->with(['dojos' => fn ($q) => $q->withCount('students')])->orderBy('name')->get();

        return view('admin.trainers.index', compact('trainers'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,pelatih,bendahara,kestafel'],
            'dan_level' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:25'],
        ]);
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'dan_level' => $data['dan_level'] ?: null,
            'no_hp' => $data['no_hp'] ?: null,
            'is_active' => true,
        ]);

        return back()->with('success', "Akun {$data['name']} berhasil dibuat.");
    }

    public function uktIndex(): View
    {
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();
        $registrations = $activePeriod
            ? UktRegistration::where('ukt_period_id', $activePeriod->id)->with(['student.dojo.pelatih', 'beltAwal', 'beltTarget', 'invoice'])->latest()->get()
            : collect();

        return view('admin.ukt.index', compact('activePeriod', 'registrations'));
    }

    public function storeUktPeriod(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_periode' => ['required', 'string', 'max:120'],
            'tanggal_ujian' => ['required', 'date'],
            'lokasi_ujian' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        DB::transaction(function () use ($data, $request) {
            $isActive = $request->boolean('is_active');
            if ($isActive) {
                UktPeriod::query()->update(['is_active' => false]);
            }
            UktPeriod::create($data + ['is_active' => $isActive]);
        });

        return back()->with('success', "Periode UKT {$data['nama_periode']} disimpan.");
    }

    public function updateGraduation(Request $request, UktRegistration $registration): RedirectResponse
    {
        $data = $request->validate(['status_lulus' => ['required', 'in:proses,lulus,tidak_lulus']]);
        DB::transaction(function () use ($registration, $data) {
            $registration->update(['status_lulus' => $data['status_lulus']]);
            if ($data['status_lulus'] === 'lulus') {
                $registration->student->update(['belt_id' => $registration->belt_target_id]);
            } elseif ($data['status_lulus'] === 'tidak_lulus') {
                $registration->student->update(['belt_id' => $registration->belt_awal_id]);
            }
        });

        return back()->with('success', 'Status kelulusan UKT diperbarui.');
    }
    public function toggleDojoStatus(Dojo $dojo): RedirectResponse
{
    $dojo->update(['is_active' => ! $dojo->is_active]);

    return back()->with('success', "Status {$dojo->nama_dojo} diubah menjadi " . ($dojo->is_active ? 'Aktif' : 'Nonaktif') . '.');
}

public function toggleUserStatus(User $user): RedirectResponse
{
    if ($user->id === auth()->id()) {
        return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
    }

    $user->update(['is_active' => ! $user->is_active]);

    return back()->with('success', "Status akun {$user->name} diubah menjadi " . ($user->is_active ? 'Aktif' : 'Nonaktif') . '.');
}
}