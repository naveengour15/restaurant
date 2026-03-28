<?php

use Illuminate\Support\Facades\DB;
use App\Models\DemoBrand;

if (!function_exists('getBrandsByCategory')) {
    function getBrandsByCategory($categoryId)
    {
        $brands = [];
        if(!empty($categoryId)) {

            $brands = DemoBrand::whereIn('id', function($query) use ($categoryId) {
                $query->select('brand_id')
                    ->from('demo_products')
                    ->where('cat_id', $categoryId);
            })
            ->distinct()
            ->get(['id', 'name']);      
        } 

        return $brands;              
    }
}