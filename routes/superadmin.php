<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardCtrl;
use App\Http\Controllers\SuperAdmin\AuthController;
use App\Http\Controllers\SuperAdmin\UserCtrl;


Route::middleware(['web'])->group(function () {
  Route::get('/', [AuthController::class, 'login']);
  Route::get('/login', [AuthController::class, 'login'])->name('login');
  Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');

    Route::middleware(['auth:admin'])->group(function () {
      Route::get('/dashboard', [DashboardCtrl::class, 'index'])->name('dashboard'); 
      Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
      
      Route::resource('users', UserCtrl::class);
    });
});
