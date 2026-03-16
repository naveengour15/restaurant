<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface OrderRepositoryInterface
{
    public function index(Request $request);
    public function storeOrder(Request $request);
    public function updateStatus(Request $request, int $orderId);
}
