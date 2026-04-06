<?php

namespace App\Repositories\Admin;
use Illuminate\Http\Request;

interface PosRepositoryInterface
{
    public function index(Request $request);
    public function itemDetails(Request $request, $item);
    public function initializeCart(Request $request);
    public function showCart(Request $request);
    public function activeCarts(Request $request);
    public function switchCart(Request $request);
    public function storeCartItems(Request $request);
    public function updateCartItemQty(Request $request, $cartItem);
    public function updateCartAddonQty(Request $request, $cartItem);
    public function destroyCartItem(Request $request, $cartItem);
    public function clearCart(Request $request);
    public function destroyCart(Request $request, $cart);
    public function sendToKitchen(Request $request);
    public function addSubCartStore(Request $request);
}

