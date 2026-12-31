<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\UktPeriodController;
use App\Http\Controllers\Admin\UktAssignmentController;

use App\Models\Belt;
use App\Models\Dojo;
use App\Models\Student;
use App\Models\UktInvoice;
use App\Models\UktPeriod;
use App\Models\UktRegistration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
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

    public function editDojo(Dojo $dojo): View
    {
        $trainers = User::where('role', 'pelatih')->orderBy('name')->get();

        return view('admin.dojos.edit', compact('dojo', 'trainers'));
    }

    public function updateDojo(Request $request, Dojo $dojo): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dojo'    => ['required', 'string', 'max:120'],
            'user_id'      => ['nullable', 'exists:users,id'],
            'alamat'       => ['nullable', 'string', 'max:255'],
            'hari_latihan' => ['nullable', 'string', 'max:100'],
            'jam_latihan'  => ['nullable', 'string', 'max:100'],
        ]);

        $dojo->update($validated);

        return redirect()
            ->route('admin.dojos.index')
            ->with('success', "Data dojo \"{$dojo->nama_dojo}\" berhasil diperbarui.");
    }

    public function editTrainer(User $user): View
    {
        return view('admin.trainers.edit', compact('user'));
    }

    public function updateTrainer(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:120'],
            'email'     => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role'      => ['required', Rule::in(['pelatih', 'bendahara', 'kestafel', 'admin'])],
            'dan_level' => ['nullable', 'string', 'max:40'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'role'      => $validated['role'],
            'dan_level' => $validated['dan_level'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.trainers.index')
            ->with('success', "Data pelatih/pengurus \"{$user->name}\" berhasil diperbarui.");
    }

    public function resetTrainerPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', "Password untuk \"{$user->name}\" berhasil direset.");
    }

    public function studentsIndex(Request $request): View
    {
        $dojoId = $request->integer('dojo_id') ?: null;
        $search = trim((string) $request->string('q'));

        $students = Student::query()
            ->with(['dojo', 'belt'])
            ->when($dojoId, fn ($q) => $q->where('dojo_id', $dojoId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nia', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_lengkap')
            ->paginate(25)
            ->withQueryString();

        $dojos = Dojo::orderBy('nama_dojo')->get();

        return view('admin.students.index', compact('students', 'dojos', 'dojoId', 'search'));
    }

    public function editStudent(Student $student): View
    {
        $dojos = Dojo::orderBy('nama_dojo')->get();
        $belts = Belt::orderBy('urutan')->get();

        return view('admin.students.edit', compact('student', 'dojos', 'belts'));
    }

    public function updateStudent(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap'  => ['required', 'string', 'max:120'],
            'nia'           => ['nullable', 'string', 'max:50', Rule::unique('students', 'nia')->ignore($student->id)],
            'dojo_id'       => ['required', 'exists:dojos,id'],
            'belt_id'       => ['required', 'exists:belts,id'],
            'tempat_lahir'  => ['nullable', 'string', 'max:80'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'status'        => ['required', 'in:aktif,nonaktif'],
        ]);

        $student->update($validated);

        return redirect()
            ->route('admin.students.index', ['dojo_id' => $student->dojo_id])
            ->with('success', "Data siswa \"{$student->nama_lengkap}\" berhasil diperbarui.");
    }

    public function destroyStudent(Student $student): RedirectResponse
    {
        $nama = $student->nama_lengkap;
        $student->delete();

        return back()->with('success', "Siswa \"{$nama}\" berhasil dihapus.");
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
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'dan_level' => $data['dan_level'] ?: null,
            'no_hp' => $data['no_hp'] ?: null,
            'is_active' => true,
        ]);

        return back()->with('success', "Akun {$data['name']} berhasil dibuat.");
    }

    public function usersIndex(Request $request): View
    {
        $role = trim((string) $request->string('role'));
        $status = trim((string) $request->string('status'));
        $search = trim((string) $request->string('q'));

        $users = User::query()
            ->withCount('dojos')
            ->when(in_array($role, ['admin', 'pelatih', 'bendahara', 'kestafel'], true), function ($q) use ($role) {
                $q->where('role', $role);
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("FIELD(role, 'admin', 'bendahara', 'kestafel', 'pelatih')")
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('admin.users.index', compact('users', 'roleCounts', 'role', 'status', 'search'));
    }

    public function editUser(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'pelatih', 'bendahara', 'kestafel'])],
            'dan_level' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        if ($user->id === auth()->id() && ! $isActive) {
            return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Tidak bisa menurunkan role akun admin sendiri.');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'dan_level' => $validated['dan_level'] ?: null,
            'no_hp' => $validated['no_hp'] ?: null,
            'is_active' => $isActive,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun \"{$user->name}\" berhasil diperbarui.");
    }

    public function resetUserPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', "Password \"{$user->name}\" berhasil direset.");
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        if ($user->dojos()->exists()) {
            return back()->with('error', "Akun \"{$user->name}\" masih terikat sebagai pelatih utama dojo. Pindahkan dojo dulu sebelum menghapus.");
        }

        $nama = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun \"{$nama}\" berhasil dihapus.");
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