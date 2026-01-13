<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\MahasiswaExcelController;
use App\Exports\MahasiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\PdfController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD (redirect by role)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard'); // ke dashboard admin
    }

    return redirect()->route('mahasiswa.daftar');
})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth','role:admin'])->group(function () {

    // 📊 dashboard admin
    Route::get('/dashboard',[MahasiswaController::class,'dashboardAdmin'])
        ->name('admin.dashboard');

    Route::post('/{id}/verifikasi', [MahasiswaController::class,'verifikasi'])
    ->name('admin.verifikasi');

    // 📋 list pendaftar
    Route::get('/',[MahasiswaController::class,'index'])
        ->name('admin.index');

    // 🔍 detail pendaftar
    Route::get('/{id}/detail',[MahasiswaController::class,'detailAdmin'])
        ->name('admin.detail');

    // ✅ verifikasi / batal verifikasi
    Route::post('/{id}/verifikasi',[MahasiswaController::class,'verifikasi'])
        ->name('admin.verifikasi');

    Route::resource('/dosen', DosenController::class);

    Route::post('/{id}/set-dosen',[MahasiswaController::class,'setDosen'])
    ->name('admin.setDosen');

    Route::get('/admin/mahasiswa/export', [MahasiswaExcelController::class, 'export'])
    ->name('mahasiswa.export');

    Route::get('/admin/mahasiswa/export', function () {
    return Excel::download(new MahasiswaExport, 'mahasiswa.xlsx');
        })->name('admin.mahasiswa.export');

Route::get('/kartu-ujian/{id}', [PdfController::class, 'kartuUjian'])
    ->name('kartu.ujian');

Route::get('/verifikasi-kartu/{id}', [PdfController::class, 'verifikasi'])
    ->name('kartu.verifikasi');

});


/*
|--------------------------------------------------------------------------
| MAHASISWA ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('mahasiswa')->middleware(['auth','role:mahasiswa'])->group(function () {

    Route::get('/daftar', [MahasiswaController::class,'create'])
        ->name('mahasiswa.daftar');

    Route::post('/daftar', [MahasiswaController::class,'store'])
        ->name('mahasiswa.daftar.store');

    Route::get('/detail/{id}', [MahasiswaController::class,'show'])
        ->name('mahasiswa.detail');

    Route::get('/edit/{id}', [MahasiswaController::class,'edit'])
        ->name('mahasiswa.edit');

    Route::post('/update/{id}', [MahasiswaController::class,'update'])
        ->name('mahasiswa.update');

    Route::get('/kartu-ujian/{id}', [PdfController::class,'kartuUjian'])
        ->name('mahasiswa.kartu.ujian');


});


/*
|--------------------------------------------------------------------------
| PROFILE (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
