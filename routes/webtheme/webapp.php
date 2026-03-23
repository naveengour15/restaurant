<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tenant;

use App\Http\Controllers\Web\HomeCtrl;

  
  Route::get('/', [HomeCtrl::class, 'index']);
  
