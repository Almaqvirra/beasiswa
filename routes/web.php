<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\BeasiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::middleware(['auth', 'isUser'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::get('/pendaftaran/create/{beasiswa_id?}', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

    Route::get('/beasiswa', [BeasiswaController::class, 'index'])->name('beasiswa.index');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/pendaftaran/stats', [AdminController::class, 'pendaftaranStats'])->name('admin.pendaftaran.stats');
    
    Route::get('/admin/pendaftaran/trashed', [AdminController::class, 'trashedPendaftaran'])->name('admin.pendaftaran.trashed');
    Route::get('/admin/beasiswa/trashed', [BeasiswaController::class, 'trashed'])->name('admin.beasiswa.trashed');
    
    Route::get('/admin/pendaftaran/{id}', [AdminController::class, 'showPendaftaran'])->name('admin.pendaftaran.show');
    Route::patch('/admin/pendaftaran/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.pendaftaran.update-status');
    Route::delete('/admin/pendaftaran/{id}', [AdminController::class, 'destroyPendaftaran'])->name('admin.pendaftaran.destroy');
    Route::patch('/admin/pendaftaran/{id}/restore', [AdminController::class, 'restorePendaftaran'])->name('admin.pendaftaran.restore');
    Route::delete('/admin/pendaftaran/{id}/force-delete', [AdminController::class, 'forceDeletePendaftaran'])->name('admin.pendaftaran.force-delete');
    
    Route::get('/admin/pendaftaran', [AdminController::class, 'managePendaftaran'])->name('admin.pendaftaran.index');
    Route::get('/admin/export-data', [AdminController::class, 'exportData'])->name('admin.export-data');
    Route::get('/admin/export-excel', [AdminController::class, 'exportExcel'])->name('admin.export-excel');

    Route::get('/admin/beasiswa', [BeasiswaController::class, 'adminIndex'])->name('admin.beasiswa.index');
    Route::get('/admin/beasiswa/export', [BeasiswaController::class, 'exportPdf'])->name('admin.beasiswa.export-pdf');
    Route::get('/admin/beasiswa/export-excel', [BeasiswaController::class, 'exportExcel'])->name('admin.beasiswa.export-excel');
    Route::get('/admin/beasiswa/create', [BeasiswaController::class, 'create'])->name('admin.beasiswa.create');
    Route::post('/admin/beasiswa', [BeasiswaController::class, 'store'])->name('admin.beasiswa.store');
    Route::get('/admin/beasiswa/{id}/edit', [BeasiswaController::class, 'edit'])->name('admin.beasiswa.edit');
    Route::put('/admin/beasiswa/{id}', [BeasiswaController::class, 'update'])->name('admin.beasiswa.update');
    Route::delete('/admin/beasiswa/{id}', [BeasiswaController::class, 'destroy'])->name('admin.beasiswa.destroy');
    Route::patch('/admin/beasiswa/{id}/restore', [BeasiswaController::class, 'restore'])->name('admin.beasiswa.restore');
    Route::delete('/admin/beasiswa/{id}/force-delete', [BeasiswaController::class, 'forceDelete'])->name('admin.beasiswa.force-delete');

    Route::get('/admin/beasiswa/trashed', [BeasiswaController::class, 'trashed'])->name('admin.beasiswa.trashed');
    Route::patch('/admin/beasiswa/{id}/restore', [BeasiswaController::class, 'restore'])->name('admin.beasiswa.restore');
    Route::delete('/admin/beasiswa/{id}/force-delete', [BeasiswaController::class, 'forceDelete'])->name('admin.beasiswa.force-delete');
});
