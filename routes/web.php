<?php

use App\Http\Controllers\Admin\UktAssignmentController;
use App\Http\Controllers\Admin\UktPeriodController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BendaharaController;
use App\Http\Controllers\KestafelController;
use App\Http\Controllers\Pelatih\UktAssessmentController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::get('/dashboard', fn () => match (auth()->user()->role) {
    'admin' => redirect()->route('admin.dashboard'),
    'pelatih' => redirect()->route('pelatih.dashboard'),
    'bendahara' => redirect()->route('bendahara.invoices.index'),
    'kestafel' => redirect()->route('kestafel.dashboard'),
    default => abort(403, 'Role tidak dikenali.'),
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:admin,pelatih'])->prefix('pelatih')->name('pelatih.')->group(function () {
    Route::get('/dashboard', [PelatihController::class, 'dashboard'])->name('dashboard');
    Route::post('/students', [PelatihController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{student}/edit', [PelatihController::class, 'editStudent'])->name('students.edit');
    Route::patch('/students/{student}', [PelatihController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/bulk-destroy', [PelatihController::class, 'bulkDestroyStudents'])->name('students.bulkDestroy');
    Route::delete('/students/{student}', [PelatihController::class, 'destroyStudent'])->name('students.destroy');

    Route::get('/ukt', [PelatihController::class, 'uktIndex'])->name('ukt.index');
    Route::get('/ukt/dojo/{dojo}', [PelatihController::class, 'uktDojo'])->name('ukt.dojo');
    Route::post('/ukt/dojo/{dojo}', [PelatihController::class, 'storeUktInvoice'])->name('ukt.store');
    Route::post('/ukt/invoice/{invoice}/upload-proof', [PelatihController::class, 'uploadProof'])->name('ukt.uploadProof');

    Route::get('/ukt/assessments', [UktAssessmentController::class, 'index'])->name('assessments.index');
    Route::post('/ukt/assignments/{assignment}/assessments', [UktAssessmentController::class, 'saveBatch'])->name('assessments.saveBatch');
});

// Download Excel penilaian UKT (pelatih pemilik, admin, dan kestafel)
Route::middleware(['auth', 'role:admin,pelatih,kestafel'])->group(function () {
    Route::get('/ukt/assignments/{assignment}/excel', [UktAssessmentController::class, 'downloadExcel'])
        ->name('ukt.assignments.excel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Master Dojo
    Route::get('/dojos', [AdminController::class, 'dojosIndex'])->name('dojos.index');
    Route::post('/dojos', [AdminController::class, 'storeDojo'])->name('dojos.store');
    Route::get('/dojos/{dojo}/edit', [AdminController::class, 'editDojo'])->name('dojos.edit');
    Route::patch('/dojos/{dojo}', [AdminController::class, 'updateDojo'])->name('dojos.update');
    Route::patch('/dojos/{dojo}/toggle', [AdminController::class, 'toggleDojoStatus'])->name('dojos.toggle');

    // Data Pelatih Wilayah
    Route::get('/trainers', [AdminController::class, 'trainersIndex'])->name('trainers.index');
    Route::get('/trainers/{user}/edit', [AdminController::class, 'editTrainer'])->name('trainers.edit');
    Route::patch('/trainers/{user}', [AdminController::class, 'updateTrainer'])->name('trainers.update');
    Route::patch('/trainers/{user}/reset-password', [AdminController::class, 'resetTrainerPassword'])->name('trainers.resetPassword');

    // Kelola Semua Akun & Role (CRUD)
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/users/{user}/reset-password', [AdminController::class, 'resetUserPassword'])->name('users.resetPassword');
    Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Kelola & Edit Data Siswa
    Route::get('/students', [AdminController::class, 'studentsIndex'])->name('students.index');
    Route::get('/students/{student}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::patch('/students/{student}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [AdminController::class, 'destroyStudent'])->name('students.destroy');

    Route::get('/ukt/periods/{period}/export-graduation', [UktPeriodController::class, 'exportGraduation'])
    ->name('ukt.periods.exportGraduation');

    // UKT & Plotting Penguji
    Route::get('/ukt', [AdminController::class, 'uktIndex'])->name('ukt.index');
    Route::post('/ukt/periods', [AdminController::class, 'storeUktPeriod'])->name('ukt.periods.store');
    Route::post('/periods/{period}/close-grading', [UktPeriodController::class, 'closeGrading'])->name('periods.closeGrading');
    Route::post('/periods/{period}/reopen-grading', [UktPeriodController::class, 'reopenGrading'])->name('periods.reopenGrading');
    Route::patch('/ukt/registrations/{registration}', [AdminController::class, 'updateGraduation'])->name('ukt.registrations.update');
    Route::get('/ukt/assignments', [UktAssignmentController::class, 'index'])->name('ukt.assignments');
    Route::post('/ukt/assignments/auto-assign', [UktAssignmentController::class, 'autoAssign'])->name('ukt.assignments.autoAssign');
    Route::post('/ukt/ukt-periods/{period}/finalize', [UktAssignmentController::class, 'finalize'])->name('ukt.finalize');
   Route::post('/ukt/{period}/registrations/bulk-graduation', [UktPeriodController::class, 'bulkGraduation'])
    ->name('ukt.registrations.bulkGraduation');
});

Route::middleware(['auth', 'role:admin,bendahara'])->prefix('bendahara')->name('bendahara.')->group(function () {
    Route::get('/invoices', [BendaharaController::class, 'invoicesIndex'])->name('invoices.index');
    Route::get('/invoices/export-csv', [BendaharaController::class, 'exportCsv'])->name('invoices.exportCsv');
    Route::get('/invoices/export-excel', [BendaharaController::class, 'exportExcel'])->name('invoices.exportExcel');
    Route::get('/invoices/{invoice}/print', [BendaharaController::class, 'printInvoice'])->name('invoices.print');
    Route::patch('/invoices/{invoice}/verify', [BendaharaController::class, 'verifyInvoice'])->name('invoices.verify');
    Route::get('/cashflow', [BendaharaController::class, 'cashflowIndex'])->name('cashflow.index');
});

Route::middleware(['auth', 'role:kestafel'])->prefix('kestafel')->name('kestafel.')->group(function () {
    Route::get('/dashboard', [KestafelController::class, 'dashboard'])->name('dashboard');
    Route::get('/trainers', [KestafelController::class, 'trainersIndex'])->name('trainers.index');
    Route::get('/finance', [KestafelController::class, 'financeIndex'])->name('finance.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';