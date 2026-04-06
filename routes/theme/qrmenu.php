<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tenant;

use App\Http\Controllers\QrMenu\HomeCtrl;
use App\Http\Controllers\QrMenu\OnlyQrMenuCtrl;

  Route::get('/', [HomeCtrl::class, 'index']);

  Route::get('/cart/ajax', [HomeCtrl::class, 'loadCart'])->name('cart.ajax');

  Route::get('/cart/qty', [HomeCtrl::class, 'getCartQty'])->name('cart.qty');

  
  Route::post('/cart/add-cart-item', [HomeCtrl::class,'addCartItem'])->name('cart.item.add');
  Route::post('/cart/qty-update', [HomeCtrl::class,'updateCartQty'])->name('cart.qty-update');

  Route::post('/cart/delete-item',[HomeCtrl::class,'deleteCartItem'])->name('cart.item.delete');



Route::get('/item-variants/{item}', [HomeCtrl::class, 'getVariants'])->name('item.variants');

Route::post('/send-to-kitchen', [HomeCtrl::class, 'sendToKitchen'])->name('send.to.kitchen');

Route::get('/bill/ajax', [HomeCtrl::class, 'loadBill'])->name('bill.ajax'); 

Route::get('/send-card/ajax', [HomeCtrl::class, 'loadSendCard'])->name('send.card.ajax');


Route::post('/cart/addon-update', [HomeCtrl::class, 'updateAddon'])->name('cart.addon.update');

Route::post('/remove-addon', [HomeCtrl::class, 'removeAddon'])->name('cart.remove.addon');

Route::get('/notification/check', [HomeCtrl::class, 'checkNewNotification']);
Route::get('/cart-print/{id}', [HomeCtrl::class, 'downloadCartPrint'])
    ->name('cart.print');

    Route::post('/save-customer', [HomeCtrl::class, 'saveCustomer'])->name('save.customer');

    Route::get('/review-questions', [HomeCtrl::class, 'getQuestions']);
    Route::post('/submit-review', [HomeCtrl::class, 'store']);

    
 