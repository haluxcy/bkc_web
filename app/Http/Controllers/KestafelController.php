<?php

namespace App\Http\Controllers;

use App\Models\Dojo;
use App\Models\Student;
use App\Models\UktInvoice;
use App\Models\UktPeriod;
use App\Models\User;
use Illuminate\View\View;

class KestafelController extends Controller
{
    public function dashboard(): View
    {
        $activePeriod = UktPeriod::where('is_active', true)->latest()->first();
        $stats = [
            'total_pelatih' => User::where('role', 'pelatih')->where('is_active', true)->count(),
            'total_dojo' => Dojo::where('is_active', true)->count(),
            'total_murid' => Student::where('status', 'aktif')->count(),
            'ukt_lunas' => UktInvoice::where('status', 'paid')->sum('total_tagihan'),
            'ukt_piutang' => UktInvoice::whereIn('status', ['unpaid', 'pending'])->sum('total_tagihan'),
        ];

        return view('kestafel.dashboard', compact('activePeriod', 'stats'));
    }

    public function trainersIndex(): View
    {
        $trainers = User::where('role', 'pelatih')->with(['dojos' => fn ($q) => $q->withCount('students')])->orderBy('name')->get();

        return view('kestafel.trainers.index', compact('trainers'));
    }

    public function financeIndex(): View
    {
        $invoices = UktInvoice::with(['period', 'dojo', 'pelatih'])->latest()->get();
        $summary = [
            'paid' => $invoices->where('status', 'paid')->sum('total_tagihan'),
            'pending' => $invoices->where('status', 'pending')->sum('total_tagihan'),
            'unpaid' => $invoices->where('status', 'unpaid')->sum('total_tagihan'),
        ];

        return view('kestafel.finance.index', compact('invoices', 'summary'));
    }
}