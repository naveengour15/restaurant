<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface OrderRepositoryInterface
{
    public function index(Request $request);
    public function storeOrder(Request $request);
    public function showOrder(Request $request, int $orderId);
    public function completeOrder(Request $request, int $orderId);
    public function updateStatus(Request $request, int $orderId);
    public function countOrder($startDate, $endDate);
    public function getRevenueData($startDate, $type);
    public function syncTableCartOrders($cartId);
    
    
}
