<?php

use Illuminate\Support\Facades\Route;
// 1. IMPORT CONTROLLER INI (Wajib ditambahkan agar route bisa baca controllernya)
use App\Modules\HarmoTalent\Controllers\HarmoTalentController;
use App\Http\Controllers\InstansiController;



/*
|--------------------------------------------------------------------------
| WALI - PUBLIC PAGES
|--------------------------------------------------------------------------
*/

// WELCOME
Route::get('/', function () {
    return view('wali.welcome');
})->name('wali.welcome');

// LOGIN & REGISTER
Route::get('/wali/login', function () {
    return view('wali.login');
})->name('wali.login');

Route::get('/wali/register', function () {
    return view('wali.register');
})->name('wali.register');

/*
|--------------------------------------------------------------------------
| WALI - AUTHENTICATED PAGES
|--------------------------------------------------------------------------
*/

    Route::get('/wali/home', function () {
        return view('wali.home');
    })->name('wali.home');

    // 🔴 INI YANG TADI ERROR (HarmoFind)
    Route::get('/wali/harmofind', function () {
        return view('wali.harmofind');
    })->name('wali.harmofind');

    // HarmoView
    Route::get('/wali/harmoview', function () {
        return view('wali.harmoview');
    })->name('wali.harmoview');

    // 2. INI TAMBAHAN ROUTE HARMOTALENT
    // Mengarah ke fungsi 'tampilan' yang baru saja kita buat di Controller
    Route::get('/harmotalent', [HarmoTalentController::class, 'tampilan'])->name('harmotalent.view');







// Route untuk memilih bakat
Route::get('/harmotalent', [HarmoTalentController::class, 'tampilan'])->name('harmotalent.view');

// Route untuk menampilkan hasil list (Data Dummy Seeder)
Route::get('/harmotalent/result', [HarmoTalentController::class, 'showResult'])->name('harmotalent.result');


// Route untuk halaman list instansi
Route::get('/instansi', [InstansiController::class, 'index'])->name('instansi.index');