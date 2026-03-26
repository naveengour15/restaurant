<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardCtrl;
use App\Http\Controllers\SuperAdmin\AuthController;
use App\Http\Controllers\SuperAdmin\WebEnquiryController;
use App\Http\Controllers\SuperAdmin\UserCtrl;
use App\Http\Controllers\SuperAdmin\UserController;


Route::middleware(['web'])->group(function () {
  Route::get('/', [AuthController::class, 'login']);
  Route::get('/login', [AuthController::class, 'login'])->name('login');
  Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');

    Route::middleware(['auth:admin'])->group(function () {
      Route::get('/dashboard', [DashboardCtrl::class, 'index'])->name('dashboard'); 
      Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

      //Web Enquires
      Route::get('web-enquiries', [WebEnquiryController::class, 'webEnquiries'])->name('app-enquiries.web-enquiries');
      Route::get('web-enquiries/show/{id}', [WebEnquiryController::class, 'show'])->name('app-enquiries.web-enquiries.show');
      Route::get('create-web-store/{id}', [WebEnquiryController::class, 'createWebStore'])->name('app-create-web-store');
      Route::put('web-inquiries/{id}', [WebEnquiryController::class, 'updateInquiryStatus'])->name('app-enquiries.status.update');

      Route::delete('web-inquiries/{id}', [WebEnquiryController::class, 'deleteEnquiry'])->name('app-enquiries.delete');

      //Route::get('users', [UserController::class, 'index'])->name('users.index');

      Route::resource('users', UserController::class);
      
      //Route::resource('users', UserCtrl::class);
    });
});
