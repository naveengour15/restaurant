<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tenant;

use App\Http\Controllers\QrMenu\HomeCtrl;

  
  Route::get('/', [HomeCtrl::class, 'index']);
  
  // Route::get('/qrcategories/', [HomeCtrl::class, 'allCategories'])->name('categories');

  // Route::get('/all-items', [HomeCtrl::class,'allItems'])->name('all.items');
