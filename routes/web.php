<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('login');
});

Route::get('invite', [\App\Http\Controllers\InviteController::class,'index'])->name('invite')->middleware('authCheck');
Route::post('invite/store', [\App\Http\Controllers\InviteController::class,'store']);

Route::post('login', [LoginController::class,'login'])->name('login');
Route::get('logout', [LoginController::class,'logout'])->name('logout');

Route::get('dashboard', [\App\Http\Controllers\DashboardController::class,'dashboard'])->name('dashboard');





Route::get('generate/url', [\App\Http\Controllers\UrlController::class,'index'])->name('generate')->middleware('authCheck');
Route::post('create/url', [\App\Http\Controllers\UrlController::class,'create']);
Route::get('{code}', [\App\Http\Controllers\UrlController::class,'redirect']);
