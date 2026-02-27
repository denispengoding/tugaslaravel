<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index'])->name('index');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/data', [PageController::class, 'data'])->name('data');

// DI SINI PERUBAHANNYA: 
// Nama fungsi 'project_show' diganti jadi 'portfolioDetail' agar sama dengan isi filenya.
Route::get('/portofolio/{slug}', [PageController::class, 'portfolioDetail'])->name('project_show');