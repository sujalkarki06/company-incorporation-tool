<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ShareholderController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });

Route::get('/home', function () { return view('page.index');})-> name('home');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [CompanyController::class, 'index'])->name('dashboard');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
});

Route::get('/company', [CompanyController::class, 'create'])->name('company.create');
Route::post('/company', [CompanyController::class, 'store'])->name('company.store');

Route::get('/shareholder', [ShareholderController::class, 'create'])->name('shareholder.create');
Route::post('/shareholder', [ShareholderController::class, 'store'])->name('shareholder.store');

Route::get('/success', function () { return view('page.success');})->name('success');


require __DIR__.'/auth.php';
