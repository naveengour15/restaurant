<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tenant;

use App\Http\Controllers\GeneralMenu\GMHomeCtrl;

  
  Route::get('/', [GMHomeCtrl::class, 'index']);