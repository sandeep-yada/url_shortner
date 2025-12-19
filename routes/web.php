<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('login');
});

Route::get('invite', function () {
    return view('invite');
})->name('invite');

Route::post('login', [LoginController::class,'login'])->name('login');
Route::get('logout', [LoginController::class,'logout'])->name('logout');

Route::get('dashboard', [\App\Http\Controllers\DashboardController::class,'dashboard'])->name('dashboard');

