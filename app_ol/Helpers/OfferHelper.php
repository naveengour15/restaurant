<?php

use App\Models\EcomOffer;
use App\Models\EcomOfferProduct;

if (!function_exists('getOffer')) {
    function getOffer($offer, $originalPrice)
    {   
        $viewValue = '';
        if ($offer && $offer->discount_amount > 0)
        {
            $discountValue = $discountPercent = 0;
            if($offer->discount_type == 'fixed') {
                $discountValue = $offer->discount_amount;
                $price = $originalPrice - $discountValue;
                $price = round($price, 2);
                $discountValue = round($discountValue, 2);
                $viewValue = 'Rs. '. $discountValue.' ';               
            } else {
                $discountPercent = $offer->discount_amount;
                $discountValue = ($originalPrice * $offer->discount_amount) / 100;
                $price = $originalPrice - $discountValue;

                $price = round($price, 2);
                $discountPercent = round($discountPercent, 2);                
                $viewValue = $discountPercent. ' % ';
            }

            return array('price' => $price, 'discount_value' => $discountValue, 'discount_percent' => $discountPercent, 'view_value' => $viewValue);
        } else {
             return array('price' => $originalPrice, 'discount_value' => 0, 'discount_percent' => 0, 'view_value' => $viewValue);
        }
    }
}

if (!function_exists('getOfferValue')) {
    function getOfferValue($discountValue, $discountPercent, $quantity, $originalPrice)
    {   
        if($discountValue > 0) {
            $discountValue = $discountValue * $quantity;
            return round($discountValue, 2);            
        } else if ($discountPercent > 0)
        {
            $discountValue = ($originalPrice * $discountPercent) / 100;            
            return round($discountValue, 2);
        } else {
            return 0;
        }
    }
}


if (!function_exists('getOfferDiscountOnCartProduct')) {
    function getOfferDiscountOnCartProduct($cartItems, $tenantId)
    {
        $totalOfferAmount = 0;
        $latestOffer = getLatestOfferProducts($tenantId);
        if(!empty($latestOffer)) {
            $offer = $latestOffer['offer'];
            $offerProducts = $latestOffer['offerProducts'];

            foreach ($cartItems as $item) {
                
                if ($item->product) {
                    $originalPrice = $item->product->sale_price * $item->quantity;
                    $offerValue = getProductInOffer($offer, $offerProducts, $item->product_id, $originalPrice);

                    if((isset($offerValue['discount_value'])) && ($offerValue['discount_value'] > 0))
                    {
                        $totalOfferAmount = $totalOfferAmount + $offerValue['discount_value'];
                    } elseif((isset($offerValue['discount_percent'])) && ($offerValue['discount_percent'] > 0))
                    {
                        //originalPrice
                        $discountPercent = $offerValue['discount_percent'];
                        $discountValue = ($originalPrice * $discountPercent) / 100;
                        $totalOfferAmount = $totalOfferAmount + $discountValue;
                    }
                }
            }
        }
        return $totalOfferAmount;
    }

}


if (!function_exists('getLatestOfferProducts')) {
    function getLatestOfferProducts($tenantId)
    {
        $offer = EcomOffer::where('tenant_id', $tenantId)
            ->where('start_time_offer', '<=', now())
            ->where('end_time_offer', '>=', now())
            ->orderBy('id', 'desc')
            ->first();

        if(!empty($offer)) {

            $offerProducts = EcomOfferProduct::where('offer_id', $offer->id)
            ->orderBy('id')
            ->get();
            return array('offer' => $offer, 'offerProducts' => $offerProducts);
        }
    }
}


if (!function_exists('getProductInOffer')) {
    function getProductInOffer($offer, $offerProducts, $productId, $originalPrice)
    {
        if(!empty($offerProducts)) {

            foreach($offerProducts as $product)
            {
                if($product->product_id == $productId){
                    return getOffer($offer, $originalPrice);
                }
            }            
        } 

        return array('price' => $originalPrice, 'discount_value' => 0, 'discount_percent' => 0, 'view_value' => '');              
    }
}