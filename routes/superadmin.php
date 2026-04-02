<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardCtrl;
use App\Http\Controllers\SuperAdmin\AuthController;
use App\Http\Controllers\SuperAdmin\WebEnquiryController;
use App\Http\Controllers\SuperAdmin\UserCtrl;
use App\Http\Controllers\SuperAdmin\PlanCtrl;
use App\Http\Controllers\SuperAdmin\ThemeController;
use App\Http\Controllers\SuperAdmin\ModuleController;
use App\Http\Controllers\SuperAdmin\BillingController;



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

      Route::resource('plan', PlanCtrl::class)->except(['show']);
      Route::get('plan/details', [PlanCtrl::class, 'planDetails'])->name('plan.plandetails');
      Route::get('billing-history', [PlanCtrl::class, 'billingHistory'])->name('billinghistory.index');

      Route::resource('users', UserCtrl::class);

      Route::put('/payment-option/{id}', [UserCtrl::class, 'changeStatus'])->name('users.payment_option.update');
      Route::put('/store-status/{id}', [UserCtrl::class, 'changeStoreStatus'])->name('users.store_status.update');

      Route::resource('theme', ThemeController::class);
      Route::get('user-billing/create/{id}', [BillingController::class, 'create'])->name('user-billing.create');
      Route::post('user-billing/store', [BillingController::class, 'store'])->name('user-billing.store');
      Route::post('user-billing/get_plan_detail', [BillingController::class, 'getPlanDetail'])->name('user-billing.get_plan_detail');

     Route::get('billing/create', [BillingController::class, 'createBilling'])->name('billing.create');
     Route::post('billing/store', [BillingController::class, 'storeBilling'])->name('billing.store');

     Route::resource('module', ModuleController::class);
     Route::post('module/status-update/{id}', [ModuleController::class, 'statusUpdate'])->name('module.status.update');
    });
});
