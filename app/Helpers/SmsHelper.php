<?php

use App\Models\EcomBrand;
use App\Models\EcomCart;
use App\Models\EcomCartItem;
use App\Models\EcomCategory;
use App\Models\EcomOrderItem;
use App\Models\EcomProduct;
use App\Models\EcomProductImage;
use App\Models\EcomComboOffer;
use App\Models\EcomStock;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Auth;
 use App\Models\EcomComboOfferProductImage;

if (!function_exists('SendPushNotification')) {
    function SendPushNotification(
        $pushTokens,
        $body,
        $data,
        $sendMode = NOTIFICATION_SEND_MODE_WEB,
        $totalUnreadNotifications = 0,
        $title = '',
        $notificationImage = '',
       
    ) {
        //dd( storage_path('app/public/firebase.json'));

        try {

            if (!file_exists(storage_path('app/public/firebase.json'))) {
                //dd('File does not exist');
            }
            // Initialize Firebase SDK
            $factory = (new Factory)->withServiceAccount(storage_path('app/public/firebase.json'));

            $messaging = $factory->createMessaging();

            // Prepare notification based on send mode
            if ($sendMode == NOTIFICATION_SEND_MODE_IOS || $sendMode == NOTIFICATION_SEND_MODE_WEB) {
                $msg = [
                    'title'   => $title ? $title : 'Chaloonline',
                    'body'    => $body,
                    'vibrate' => 1,
                    'badge'   => $totalUnreadNotifications,
                    'sound'   => 1,
                    'icon'    => 'icon',
                ];

                $message = CloudMessage::new()
                    ->withNotification(Notification::create($title, $body, $notificationImage))
                    ->withData(array_merge($data, ['notification' => json_encode($msg)]));
            } elseif ($sendMode == NOTIFICATION_SEND_MODE_ANDROID) {
                // Android-specific data payload
                $data['body'] = $body;
                $data['title'] = $title;
                $message = CloudMessage::new()
                    ->withData($data);  // Attach custom data payload for Android
            }

            // Send messages to each token
            $messages = [];
            foreach ($pushTokens as $token) {
                $messages[] = $message->withChangedTarget('token', $token); // Set each token individually
            }

            // Send all messages
            $sendReport = $messaging->sendAll($messages);

            // Check results of sending messages
            foreach ($sendReport->successes() as $response) {
                echo 'Message sent successfully to ' . $response->target() . "\n";
            }

            foreach ($sendReport->failures() as $failure) {
                echo 'Message failed to ' . $failure->target() . ' because: ' . $failure->error()->getMessage() . "\n";
            }

            // Return the result of sending messages
            return [
                'success_count' => count($sendReport->successes()),
                'failure_count' => count($sendReport->failures()),
            ];

        } catch (\Kreait\Firebase\Exception\MessagingException $e) {
            return 'Error sending push notification: ' . $e->getMessage();
        } catch (\Throwable $e) {
            return 'An error occurred: ' . $e->getMessage();
        }
    }
}

if (!function_exists('sendOtp')) {
    function sendOtp(string $number, string $otp , $name="ChaloOnline"): array
    {
        try {
            $apiKey = 'gwGNVGWFsEm0WoV99rkQag';
            $senderId = 'SMTLPL';
            $entityId = '1701173252768182611';
            $templateId = '1707173261059981615';
            $text = "$otp is verification otp for ".$name.". OTPs are SECRET. DO NOT disclose it to anyone. SMT Labs Private Limited";
            $route = 8;

            $url = "https://www.smsgatewayhub.com/api/mt/SendSMS?" . http_build_query([
                'APIKey' => $apiKey,
                'senderid' => $senderId,
                'channel' => 2,
                'DCS' => 0,
                'flashsms' => 0,
                'number' => $number,
                'text' => $text,
                'route' => $route,
                'EntityId' => $entityId,
                'dlttemplateid' => $templateId,
            ]);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            Log::info("OTP sent to {$number}. Response: {$response}");

            if ($httpCode === 200) {
                return ['status' => true, 'message' => 'OTP sent successfully'];
            }

            return ['status' => false, 'message' => 'Failed to send OTP', 'response' => $response];
        } catch (\Exception $e) {
            Log::error("Error sending OTP to {$number}: " . $e->getMessage());
            return ['status' => false, 'message' => 'An error occurred', 'details' => $e->getMessage()];
        }
    }
}

if (!function_exists('calculateTax')) {
    function calculateTax($price, $taxRate, $isInclusive = true) {
        if ($isInclusive) {
            // If price includes tax
            $basePrice = $price / (1 + ($taxRate / 100));
            $taxAmount = $price - $basePrice;
            return [
                'base_price' => round($basePrice, 2),
                'tax_amount' => round($taxAmount, 2),
                'total_price' => round($price, 2)
            ];
        } else {
            // If price is before tax
            $taxAmount = ($price * $taxRate) / 100;
            $totalPrice = $price + $taxAmount;
            return [
                'base_price' => round($price, 2),
                'tax_amount' => round($taxAmount, 2),
                'total_price' => round($totalPrice, 2)
            ];
        }
    }
}
// Example Usage:
// $price = 1000; // Base price
// $taxRate = 18; // 18% GST

// $result = calculateTax($price, $taxRate, false);
// print_r($result);


if (!function_exists('imageUrl')) {
    function imageUrl($url=null , $type="no_image")
    {
        if($url==null)
        {
            if($type=='upload_image'){
                return  asset('upload-image.png');
            }elseif($type=='qrcode'){
                return  asset('qr-code.png');
            }
            elseif($type=='logo'){
                return  asset('logo.jpg');
            }else{
                return  asset('no-image.png');
            }

            
        }
       return  env('AWS_URL')."/".$url;
    }
}
if (!function_exists('demoCategoryExists')) {
    function demoCategoryExists($tenantId ,$demoCategoryId)
    {
        

        return EcomCategory::where('tenant_id', $tenantId)
            ->where('demo_category_id', $demoCategoryId)
            ->exists();
    }
}
if (!function_exists('ecomProductExists')) {
    function ecomProductExists($tenantId ,$id)
    {
        return EcomProduct::where('tenant_id', $tenantId)
            ->where('id', $id)
            ->where('home_section_id', '>', 0)
            ->exists();
    }
}

if (!function_exists('demoProductExists')) {
    function demoProductExists($tenantId ,$demoCategoryId)
    {
        

        return EcomProduct::where('tenant_id', $tenantId)
            ->where('demo_product_id', $demoCategoryId)
            ->exists();
    }
}
if (!function_exists('demoBrandExists')) {
    function demoBrandExists($tenantId ,$demoCategoryId)
    {
        

        return EcomBrand::where('tenant_id', $tenantId)
            ->where('demo_brand_id', $demoCategoryId)
            ->exists();
    }
}

if (!function_exists('getStockSummary')) {
    function getStockSummary($product_id)
    {
        // Get total ordered quantity
        $orderedQty = EcomOrderItem::where('product_id', $product_id)
        ->whereIn('order_status', ['pending', 'processing', 'shipped', 'out_for_delivery', 'delivered'])
        ->sum('quantity');


        // Fetch stock summary (credit & debit)
        $stockSummary = EcomStock::where('product_id', $product_id)
            ->selectRaw("
                SUM(CASE WHEN qty_type = 'credit' THEN qty ELSE 0 END) as total_credit,
                SUM(CASE WHEN qty_type = 'debit' THEN qty ELSE 0 END) as total_debit,
                (SUM(CASE WHEN qty_type = 'credit' THEN qty ELSE 0 END) - 
                 SUM(CASE WHEN qty_type = 'debit' THEN qty ELSE 0 END)) as stock_balance
            ")
            ->first();

        // Calculate current available stock

        $current_stock = $stockSummary->stock_balance - $orderedQty;


        // Update available stock in `EcomProduct`
        EcomProduct::where('id', $product_id)->update(['available_stock' => $current_stock]);

        // Return stock details
        return [
            'total_credit' => $stockSummary->total_credit ?? 0,
            'total_debit' => $stockSummary->total_debit ?? 0,
            'total_ordered_qty' => $orderedQty,
            'current_stock' => $current_stock
        ];
    }
}


if (!function_exists('productPhotoUpdate')) {
    function productPhotoUpdate($product_id) {
        $product = EcomProduct::find($product_id);

        if (!$product) {
            return false; // or throw an exception / return error response
        }

        $photos = [];

        $images = EcomProductImage::where('product_id', $product_id)->get();

        foreach ($images as $img) {
            $photos[] = [
                'id' => $img->id,
                'image' => $img->image_path,
                'thumbnail' => $img->thumbnail_image_path,
            ];
        }

        // Save JSON photos data to `photos` column
        $product->photos = $photos; // make sure the `photos` column is casted to 'array' or 'json' in your model
        $product->save();

        return true;
    }
}




if (!function_exists('comboOfferProductPhotoUpdate')) {

    function comboOfferProductPhotoUpdate($combo_id)
    {
        $combo = EcomComboOffer::find($combo_id);

        if (!$combo) {
            return false;
        }

        $photos = [];

        foreach ($combo->images as $img) {
            $photos[] = [
                'id' => $img->id,
                'image' => $img->image_path,
                'thumbnail' => $img->thumbnail_image_path,
            ];
        }

        $combo->photos = $photos;
        $combo->save();

        return true;
    }
}

if (!function_exists('cartCount')) {
    function cartCount() {
        if(Auth::guard('customer')->check()){
             return EcomCartItem::where(['customer_id'=> Auth::guard('customer')->user()->id])->count();
        }else{
            return 0;
        }
      

       
    }
}



