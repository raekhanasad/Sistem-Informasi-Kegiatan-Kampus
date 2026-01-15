<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| HOME (ROOT)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
});
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN ROUTE (Middleware: role admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.session', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::get('/admin/kegiatan', [KegiatanController::class, 'index']);
    Route::post('/admin/kegiatan', [KegiatanController::class, 'store']);
    Route::delete('/admin/kegiatan/{id}', [KegiatanController::class, 'destroy']);

    Route::get('/admin/laporan', [LaporanController::class, 'index']);
    Route::post('/admin/laporan/{id}', [LaporanController::class, 'generate']);
});

/*
|--------------------------------------------------------------------------
| MAHASISWA ROUTE (Middleware: role mahasiswa)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.session', 'role:mahasiswa'])->group(function () {

    Route::get('/mahasiswa/dashboard', function () {
        return view('mahasiswa.dashboard', [
            'kegiatan' => \App\Models\Kegiatan::where('status', 'aktif')->get()
        ]);
    });

    Route::post('/daftar/{id}', [PendaftaranController::class, 'daftar']);
});
