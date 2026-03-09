<?php
use App\Models\EcomCategory;
use App\Models\EcomBrand;

if (!function_exists('getOrderValue')) {
    function getOrderValue($order)
    {
        $order->phone = $order->deliveryAddress?->phone 
            ?? $order->customer?->phone 
            ?? null;
        $order->name = $order->deliveryAddress?->fullname 
            ?? $order->customer?->name 
            ?? null;
        $order->address1 = $order->deliveryAddress?->address_line1 
            ?? $order->customer?->address1 
            ?? null;
        $order->address2 = $order->deliveryAddress?->address_line2
            ?? $order->customer?->address2
            ?? null;
        $order->address2 = $order->deliveryAddress?->address_line2
            ?? $order->customer?->address2
            ?? null;
        $order->landmark = $order->deliveryAddress?->landmark
            ?? $order->customer?->landmark
            ?? null;
            
        $order->city = $order->deliveryAddress?->city
            ?? $order->customer?->city
            ?? null;
        $order->state = $order->deliveryAddress?->state
            ?? $order->customer?->state
            ?? null;
        $order->postal_code = $order->deliveryAddress?->postal_code
            ?? $order->customer?->pincode
            ?? null;
        
        return $order;
    }
}

if (!function_exists('getProductCategory')) {
    function getProductCategory($tenantId)
    {
        return EcomCategory::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();
    }
}