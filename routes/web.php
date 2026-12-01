<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\MentalHealthController;
use App\Models\Visit;
use App\Models\Student;
use App\Models\Medicine;
use App\Models\HealthCheck;
use App\Models\MentalHealth;

// ---------- Halaman login (hanya untuk yang belum login) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ---------- Halaman yang wajib login ----------
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('dashboard', [
            'visits'         => Visit::with('student')->latest('waktu')->get(),
            'students'       => Student::orderBy('nama')->get(),
            'medicines'      => Medicine::orderBy('nama_obat')->get(),
            'healthChecks'   => HealthCheck::with('student')->latest('tanggal')->latest('id')->get(),
            'totalSiswa'     => Student::count(),
            'totalObat'      => (int) Medicine::sum('stok'),
            'totalKunjungan' => Visit::count(),
        ]);
    })->name('dashboard');

    Route::resource('students', StudentController::class)->except(['create', 'show', 'edit']);
    Route::resource('medicines', MedicineController::class)->except(['create', 'show', 'edit']);
    Route::resource('visits', VisitController::class)->except(['create', 'show', 'edit']);
    Route::resource('health-checks', HealthCheckController::class)->except(['create', 'show', 'edit']);
    Route::get('/kesehatan-mental', [MentalHealthController::class, 'index'])->name('mental-health.index');
});