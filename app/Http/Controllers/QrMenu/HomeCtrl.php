<?php


namespace App\Http\Controllers\QrMenu;
use App\Repositories\QrTheme\QrRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Models\PosCart;
use App\Models\CrItem;
use App\Models\CrItemVariation;
use App\Models\PosCartItemsDetail;
use App\Models\CrItemAddon;
use App\Models\PosSubCart;
use App\Models\CrTable;
use App\Models\Tenant;
use App\Models\CrCustomer;
use App\Models\Notification;
use App\Models\CrReviewTitle;
use App\Models\CrOrderRating;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
require_once app_path('Helpers/FirebaseHelper.php'); 

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class HomeCtrl extends Controller
{
    protected $qrRepository;

    public function __construct(QrRepositoryInterface $qrRepository)
    {
        $this->qrRepository = $qrRepository;
    }
    
    public function tableName($tableNo,$tenantId)
    {
        

        $table = CrTable::where('tenant_id', $tenantId)
                        ->where('id', $tableNo)
                        ->first();
         return $table->table_name ?? "Table 0";               
    }

    private function generateCartOrderId($tenantId, $tableNo )
    {
         $typeKey = 'TB';
 
        
 
        $uniqueId = strtoupper(Str::random(4));
 
    
        $tenant = Tenant::find($tenantId);
 
        $storeName = $tenant->name;
 
        // First 3 letters of store name
        $storeCode = strtoupper(substr(preg_replace('/\s+/', '', $storeName), 0, 3));
 
        return $storeCode . '-' . $typeKey . '-' . $uniqueId . '-' . date('YmdHis');
    }

   

    public function index(Request $request)
    {     

        $tenantId = $request->tenant->id;
        $tenantId  = $request->get('tenant_id');
        $tableId  = $request->get('table_id');

        // ❌ table_id missing
        if (!$tableId) {
            abort(400, 'Table ID missing');
        }


        

        $tableNo = $this->tableName($tableId, $tenantId);

        // ✅ check table
        $table = CrTable::where('tenant_id', $tenantId)
                        ->where('id', $tableId)
                        ->first();

        if (!$table) {
            return response()->view('errors.table_not_found', [
                'message' => 'Table not found'
            ], 404);
        }

        // ✅ MAIN DATA
        $data = $this->qrRepository->index($request);

        // 🔥 AJAX RESPONSE (IMPORTANT - ye upar hi rahega)
        if ($request->ajax()) {
            $itemHtml = view(
                'qrtheme.' . $request->tenant->qr_theme . '.partials.items',
                compact('data','tableNo')
            )->render();

            return response()->json(['itemHtml' => $itemHtml]);
        }

    // 🔥 ✅ SEARCH PAGE CONDITION (YAHI LAGANA HAI)
        if ($request->has('search_page')) {
            return view(
                'qrtheme.' . $request->tenant->qr_theme . '.search',
                compact('data','tableNo')
            );
        }

        // 🔥 DEFAULT HOME PAGE
        return view(
            'qrtheme.' . $request->tenant->qr_theme . '.home',
            compact('data','tableNo')
        );
    }

    public function loadCart(Request $request)
    { 
        if($request->ajax()){

            $tenantId = $request->tenant_id ?? optional($request->tenant)->id;
            $tableNo  = $request->table_no ?? session('table_no');

            if (!$tenantId || !$tableNo) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tenant or Table not found'
                ], 404);
            }

            $tableNo=$this->tableName($tableNo,$tenantId);

            // $tableNo = 'Table '.$tableNo;

            // ✅ Get Cart
            $cart = PosCart::with([
                    'items' => function($q){
                        $q->where('status', 'pending');
                    },
                    'items.item'
                ])
                ->where('tenant_id', $tenantId)
                ->where('table_no', $tableNo)
                ->where('order_from', 'QR')
                ->where('status', 'Active')
                ->first();

            /*
            |--------------------------------------------------------------------------
            | 🔥 CALCULATIONS
            |--------------------------------------------------------------------------
            */

            $cartTotal = 0;
            $cartQty = 0;

            if($cart && $cart->items){

                foreach($cart->items as $item){

                    // ✅ Item qty
                    $itemQty = !empty($item->variation_id)
                        ? $item->variation_qty
                        : $item->item_qty;

                    // ✅ Base price
                   $basePrice = !empty($item->variation_id)
                        ? (
                            (!empty($item->variation_offer_price) && $item->variation_offer_price > 0)
                                ? $item->variation_offer_price
                                : $item->variation_price
                        )
                        : (
                            (!empty($item->item_offer_price) && $item->item_offer_price > 0)
                                ? $item->item_offer_price
                                : $item->item_price
                        );
                    // ✅ Addons total
                    $addonsTotal = 0;
                    $addonsQty = 0;

                    if(!empty($item->addons)){
                        $addons = is_string($item->addons)
                            ? json_decode($item->addons, true)
                            : $item->addons;

                        foreach($addons as $addon){
                            $addonPrice = !empty($addon['offer_price']) ? $addon['offer_price'] : $addon['price'];

                            $addonsTotal += ($addonPrice * $addon['qty']);
                            $addonsQty += (int)$addon['qty'];
                        }
                    }

                    // ✅ Item total
                    $itemTotal = ($basePrice * $itemQty) + $addonsTotal;

                    $cartTotal += $itemTotal;

                    // ✅ Cart qty = item qty + addons qty
                    $cartQty += $itemQty + $addonsQty;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 🔥 VIEW RESPONSE
            |--------------------------------------------------------------------------
            */
            // echo "<pre>";
            // print_r($cartTotal);
            // die;
            return view(
                'qrtheme.'.optional($request->tenant)->qr_theme.'.components.cartHome',
                compact('cart', 'cartTotal', 'cartQty')
            );
        }

        abort(404);
    }

    public function getCartQty(Request $request)
    {
        $tenantId = $request->tenant_id ?? optional($request->tenant)->id;
        $tableNo  = $request->table_no ?? session('table_no');

        if (!$tenantId || !$tableNo) {
            return response()->json([
                'status' => false,
                'cartQty' => 0
            ]);
        }

        // $tableNo = 'Table '.$tableNo;
        $tableNo=$this->tableName($tableNo,$tenantId);

        $cart = PosCart::with([
                'items' => function($q){
                    $q->where('status', 'pending');
                }
            ])
            ->where('tenant_id', $tenantId)
            ->where('table_no', $tableNo)
            ->where('order_from', 'QR')
            ->where('status', 'Active')
            ->first();

        $cartQty = 0;

        if($cart && $cart->items){

            foreach($cart->items as $item){

                // item qty
                $itemQty = !empty($item->variation_id)
                    ? $item->variation_qty
                    : $item->item_qty;

                // addons qty
                $addonsQty = 0;

                if(!empty($item->addons)){
                    $addons = is_string($item->addons)
                        ? json_decode($item->addons, true)
                        : $item->addons;

                    foreach($addons as $addon){
                        $addonsQty += (int)$addon['qty'];
                    }
                }

                $cartQty += $itemQty + $addonsQty;
            }
        }
        // echo "<pre>";
        // print_r($cartQty);
        // die;

        return response()->json([
            'status'  => true,
            'cartQty' => $cartQty
        ]);
    }
     // ***************delete cart item*********************
    public function deleteCartItem(Request $request)
    {
        $tenantId = $request->tenant_id;
        $tableId  = $request->table_id;

        // Fetch the item
        $item = PosCartItemsDetail::find($request->item_id);

        if(!$item){
            return response()->json(['status'=>false]);
        }

        $cartId = $item->cart_id;

        // Delete the item
        $item->delete();

        $tableNo=$this->tableName($tableId,$tenantId);
        $cartAll = PosCart::with(['items'])
                        ->where('tenant_id', $tenantId)
                        ->where('order_from', 'QR')
                        ->where('table_no', $tableNo)
                        ->first();

        // If cart exists but has no items → delete cart
        if($cartAll && $cartAll->items->count() == 0){
            $cartAll->delete();
            $cartAll = null; // mark as deleted
        }

        // Fetch the cart
        $cart = PosCart::with(['items' => function ($query) {
                            $query->where('status', 'pending');
                        }])
                        ->where('tenant_id', $tenantId)
                        ->where('order_from', 'QR')
                        ->where('table_no', $tableNo)
                        ->first();

        // If cart exists but has no items → delete cart
        // if($cart && $cart->items->count() == 0){
        //     $cart->delete();
        //     $cart = null; // mark as deleted
        // }

        return response()->json([
            'status' => true,
            'cartTotal' => $cart ? $cart->items->sum('total') : 0,
            'cartQty'   => $cart ? $cart->items->sum('variation_qty') : 0
        ]);
    }

    // ***************get variants*********************


    // **********new function all in one**********
    public function getVariants(Request $request, $itemId)
    {
        $tenantId = $request->tenant_id ?? $request->tenant->id ?? null;
        $tableNo  = $request->table_no ?? session('table_no');

        if(!$tenantId || !$tableNo){
            return response()->json(['error'=>'Tenant or Table not found'], 404);
        }

        $tableNo = $this->tableName($tableNo,$tenantId);

        // ✅ Get variants
        $variants = CrItemVariation::where('item_id', $itemId)
            ->where('status','Active')
            ->whereNull('deleted_at')
            ->get();

        // ✅ Get addons (common for item)
        $addons = CrItemAddon::where('item_id', $itemId)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->get();

        // ✅ Load cart with pending items
        $cart = PosCart::where('tenant_id', $tenantId)
            ->where('order_from', 'QR')
            ->where('table_no', $tableNo)
            ->where('status', 'Active')
            ->whereHas('items', function($q){
                $q->where('status', 'pending');
            })
            ->with(['items' => function($q){
                $q->where('status', 'pending');
            }])
            ->first();

        $finalVariants = [];

        foreach($variants as $v){

            // 🔥 Default qty = 0
            $variantQty = 0;
            $existingAddonQty = [];

            if($cart){
                foreach($cart->items as $cartItem){

                    if($cartItem->item_id == $itemId && $cartItem->variation_id == $v->id){

                        // ✅ Variant qty
                        $variantQty = $cartItem->variation_qty ?? 0;

                        // ✅ Addons from cart
                        if(!empty($cartItem->addons)){

                            $addonsArr = is_string($cartItem->addons)
                                ? json_decode($cartItem->addons, true)
                                : $cartItem->addons;

                            if(is_array($addonsArr)){
                                foreach($addonsArr as $a){
                                    $existingAddonQty[$a['id']] = $a['qty'];
                                }
                            }
                        }
                    }
                }
            }

            // ✅ Attach addons inside variant
            $addonData = [];

            foreach($addons as $a){
            $addonData[] = [
                    'id' => $a->id,
                    'name' => $a->name,
                    'price' => $a->price,
                    'offer_price' => $a->offer_price,
                    'image' => $a->image,
                    'description' => $a->description,

                    // 🔥 DB se (addons table se)
                    // 'qty' => $a->qty ?? 0,  // agar column hai to, warna 0

                    // 🔥 Cart se (user selected qty)
                    'addon_qty' => $existingAddonQty[$a->id] ?? 0,
                    'qty' => $existingAddonQty[$a->id] ?? 0
                ];
                        }

            // ✅ Final variant object
            $finalVariants[] = [
                'id' => $v->id,
                'name' => $v->size,
                'price' => $v->price,
                'offer_price' => $v->offer_price ?? null,
                'qty' => $variantQty,
                'addons' => $addonData
            ];
        }
        
        // echo "<pre>";
        // print_r($finalVariants);
        // die;
        return response()->json([
            'variants' => $finalVariants,
            'tenant_id' => $tenantId,
            'table_no'  => $tableNo,
            // 'addons'     => $addonData,
        ]);
    }

   

    // ************************update addons and varient***********
    public function updateCartQty(Request $request)
    {
        $tenantId  = $request->tenant_id;
        $tableId   = $request->table_id;
        $type      = $request->type; // increase / decrease
        $itemId    = $request->item_id;
        $variantId = $request->variant_id ?? null;

        $variationId = ($variantId == 0) ? null : $variantId;

        $tableNo=$this->tableName($tableId,$tenantId);

        // ✅ Get/Create Cart
        $cart = PosCart::firstOrCreate([
            'tenant_id' => $tenantId,
            'table_no'  => $tableNo,
            'order_from'=> 'QR',
            'order_type'=> 'Table',
            'status'    => 'Active'
        ],
        [
            
            'order_id' => $this->generateCartOrderId($tenantId, $tableNo)
        ]);

        // ✅ Find item
        $cartItem = PosCartItemsDetail::where('cart_id', $cart->id)
            ->where('item_id', $itemId)
            ->where('status', 'pending')
            ->where('variation_id', $variationId)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | 🔥 CREATE ITEM IF NOT EXISTS
        |--------------------------------------------------------------------------
        */
        if(!$cartItem && $type === 'increase'){

            $itemData = CrItem::find($itemId);

            if(!$itemData){
                return response()->json([
                    'status' => false,
                    'message' => 'Item not found'
                ]);
            }

            $price = $itemData->price;
            $offerPrice = $itemData->offer_price;

            $variationName = null;
            $variationPrice = null;
            $variationOfferPrice = null;

            if($variationId){
                $variation = CrItemVariation::find($variationId);

                if($variation){
                    $price = $variation->price;
                    $offerPrice = $variation->offer_price;

                    $variationName = $variation->size;
                    $variationPrice = $variation->price;
                    $variationOfferPrice = $variation->offer_price;
                }
            }

            $finalPrice = (!empty($offerPrice) && $offerPrice > 0)
                ? $offerPrice
                : $price;

            $cartItemData = PosCartItemsDetail::create([
                'cart_id' => $cart->id,
                'item_id' => $itemId,
                'variation_id' => $variationId,

                'item_name' => $itemData->item_name,
                'item_image' => $itemData->image,

                'item_price' => $itemData->price,
                'item_offer_price' => $itemData->offer_price,

                'variation_name' => $variationName,
                'variation_price' => $variationPrice,
                'variation_offer_price' => $variationOfferPrice,

                'item_qty' => $variationId ? 0 : 1,
                'variation_qty' => $variationId ? 1 : 0,

                'addons' => null,

                'total' => $finalPrice
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE / DELETE
        |--------------------------------------------------------------------------
        */
        if($cartItem){

            $isVariant = !empty($cartItem->variation_id);
            $qtyField  = $isVariant ? 'variation_qty' : 'item_qty';

            if(empty($cartItem->$qtyField)){
                $cartItem->$qtyField = 1;
            }

            if($type === 'increase'){
                $cartItem->$qtyField += 1;
            }

            if($type === 'decrease'){

                if($cartItem->$qtyField > 1){
                    $cartItem->$qtyField -= 1;
                } else {

                    $cartItem->delete();

                    $remainingItems = PosCartItemsDetail::where('cart_id', $cart->id)
                        // ->where('status', 'pending')
                        ->get();

                    if($remainingItems->count() == 0){
                        $cart->delete();

                        return response()->json([
                            'status' => true,
                            'deleted' => true,
                            'cart_deleted' => true,
                            'qty' => 0,
                            'itemTotal' => '0.00',
                            'cartTotal' => '0.00',
                            'cartQty' => 0
                        ]);
                    }

                    return response()->json([
                        'status' => true,
                        'deleted' => true,
                        'qty' => 0,
                        'itemTotal' => '0.00',
                        'cartTotal' => number_format($remainingItems->sum('total'), 2, '.', ''),
                        'cartQty' => $remainingItems->sum(function($item){
                            return !empty($item->variation_id)
                                ? $item->variation_qty
                                : $item->item_qty;
                        })
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 🔥 TOTAL CALCULATION (SAFE + ADDONS)
            |--------------------------------------------------------------------------
            */

            // Base price
            if(!empty($cartItem->variation_id)){
                $basePrice = ($cartItem->variation_offer_price && $cartItem->variation_offer_price > 0)
                    ? $cartItem->variation_offer_price
                    : $cartItem->variation_price;
            } else {
                $basePrice = ($cartItem->item_offer_price && $cartItem->item_offer_price > 0)
                    ? $cartItem->item_offer_price
                    : $cartItem->item_price;
            }

            $qty = !empty($cartItem->variation_id)
                ? $cartItem->variation_qty
                : $cartItem->item_qty;

            $baseTotal = $basePrice * $qty;

            // ✅ Normalize addons
            $addonsTotal = 0;
            $addons = [];

            if(!empty($cartItem->addons)){
                $addons = is_string($cartItem->addons)
                    ? json_decode($cartItem->addons, true)
                    : $cartItem->addons;

                if(!is_array($addons)){
                    $addons = [];
                }
            }

            // ✅ Addons loop safe
            foreach($addons as $addon){
                if(is_array($addon)){
                    $price = $addon['offer_price'] ?? $addon['price'] ?? 0;
                    $addonQty = $addon['qty'] ?? 0;

                    $addonsTotal += ($price * $addonQty);
                }
            }

            // ✅ Final total
            $cartItem->total = $baseTotal + $addonsTotal;
            $cartItem->save();
        }

        /*
        |--------------------------------------------------------------------------
        | REFRESH CART
        |--------------------------------------------------------------------------
        */

        $cart = PosCart::with(['items' => function ($query) {
                    $query->where('status', 'pending');
                }])->find($cart->id);

        $qty = 0;
        $itemTotal = 0;

        if($cartItem){

            $qty = !empty($cartItem->variation_id)
                ? $cartItem->variation_qty
                : $cartItem->item_qty;

            if(!empty($cartItem->variation_id)){
                $basePrice = ($cartItem->variation_offer_price && $cartItem->variation_offer_price > 0)
                    ? $cartItem->variation_offer_price
                    : $cartItem->variation_price;
            } 

            $itemTotal = $basePrice ;
        }

        $cartTotal = $cart ? $cart->items->sum('total') : 0;

        $cartQty = 0;

        if($cart){
            foreach($cart->items as $item){

                $itemQty = !empty($item->variation_id)
                    ? $item->variation_qty
                    : $item->item_qty;

                $addonsQty = 0;

                if(!empty($item->addons)){
                    $addons = is_string($item->addons)
                        ? json_decode($item->addons, true)
                        : $item->addons;

                    if(is_array($addons)){
                        foreach($addons as $addon){
                            $addonsQty += (int)($addon['qty'] ?? 0);
                        }
                    }
                }

                $cartQty += $itemQty + $addonsQty;
            }
        }

        return response()->json([
            'status' => true,
            'qty' => $qty,
            'itemTotal' => number_format($itemTotal, 2, '.', ''),
            'cartTotal' => number_format($cartTotal, 2, '.', ''),
            'cartQty' => $cartQty
        ]);
    }

    // **********send to kichen**************

    public function sendToKitchen(Request $request)
    {
        $tenantId = $request->tenant_id;
        $tableId  = $request->table_id;
        // $tableNo  = 'Table '.$tableId;
        $tableNo=$this->tableName($tableId,$tenantId);

        // ✅ Get cart
        $cart = PosCart::with('items')
            ->where('tenant_id', $tenantId)
            ->where('table_no', $tableNo)
            ->where('order_from', 'QR')
            ->where('status', 'Active')
            ->first();

        if(!$cart || !$cart->items->count()){
            return response()->json([
                'status' => false,
                'message' => 'Cart empty'
            ]);
        }

        // ✅ Create Sub Cart (Kitchen Order)
        $subCart = PosSubCart::create([
            'cart_id' => $cart->id,
            'status' => 'inprogress',
            'updated_by_id' => null,
            'updated_by_name' => 'QR User',
            'updated_by_role_id' => null
        ]);

        // ✅ Update all cart items
        foreach($cart->items as $item){

            $item->where('status','pending')->update([
                'sub_cart_id' => $subCart->id,
                'status' => 'inprogress'
            ]);
        }

        // ✅ Optional: update main cart

        // 🔥 ✅ NOTIFICATION CALL
        $this->createNotification([
            'tenant_id' => $tenantId,
            'pos_cart_id' => $cart->id,
            'pos_sub_cart_id' => $subCart->id,

            'table_id' => $tableId,
            'table_name' => $tableNo,

            'sender_type' => 'user', // QR user
            'receiver_type' => 'kitchen',
            'receiver_id' => $tenantId,

            // 'title' => 'New Order from '.$tableNo,
            // 'body' => 'New order received from '.$tableNo,

            'title' => '🍽️ New Order from ' . $tableNo,
            'body'  => 'A new order has been placed from ' . $tableNo . '. Please start preparing it.',

            'data' => json_encode([
                    'cart_id' => $cart->id,
                    'sub_cart_id' => $subCart->id
            ])
        ]);
            

        return response()->json([
            'status' => true,
            'message' => 'Order sent to kitchen'
        ]);
    }
    // public function loadBill(Request $request)
    // {
    //     if($request->ajax()){

    //         $tenantId = $request->tenant_id ?? null;
    //         $tableNo  = $request->table_no ?? null;

    //         if (!$tenantId || !$tableNo) {
    //             return response()->json(['error' => 'Missing data'], 404);
    //         }

    //         // $tableNo = 'Table '.$tableNo;
    //           $tableNo=$this->tableName($tableNo,$tenantId);

    //         $cartKichen = PosCart::with([
    //             'items' => function($q){
    //                 $q->where('status','!=','pending'); // ✅ only completed items
    //             },
    //             'items.item'
    //         ])
    //         ->where('tenant_id', $tenantId)
    //         ->where('table_no', $tableNo)
    //         ->where('order_from', 'QR')
    //         ->where('status', 'Active')
    //         ->first();

    //         return view(
    //             'qrtheme.'.request()->tenant->qr_theme.'.components.viewOrderBill',
    //             compact('cartKichen')
    //         );
    //     }

    //     abort(404);
    // }

    public function loadBill(Request $request)
    {
        if($request->ajax()){

            $tenantId = $request->tenant_id ?? null;
            $tableNo  = $request->table_no ?? null;

            if (!$tenantId || !$tableNo) {
                return response()->json(['error' => 'Missing data'], 404);
            }

            $tableNo = $this->tableName($tableNo,$tenantId);

            $cartKichen = PosCart::with([
                'items' => function($q){
                    $q->where('status','!=','pending');
                },
                'items.item'
            ])
            ->where('tenant_id', $tenantId)
            ->where('table_no', $tableNo)
            ->where('order_from', 'QR')
            ->where('status', 'Active')
            ->first();

            // ✅ FIXED TOTAL QTY
            $totalQty = 0;

            if($cartKichen && $cartKichen->items && count($cartKichen->items)){

                foreach($cartKichen->items as $item){

                    // ✅ item qty
                    $itemQty = !empty($item->variation_id)
                        ? (int)($item->variation_qty ?? 0)
                        : (int)($item->item_qty ?? 0);

                    // ✅ addons qty
                    $addonsQty = 0;

                    if(!empty($item->addons)){

                        // 🔥 ALWAYS decode properly
                        $addons = is_array($item->addons)
                            ? $item->addons
                            : json_decode($item->addons, true);

                        if(is_array($addons)){
                            foreach($addons as $addon){

                                // 🔥 SAFETY CHECK
                                if(isset($addon['qty'])){
                                    $addonsQty += (int)$addon['qty'];
                                }
                            }
                        }
                    }

                    // ✅ FINAL ADD
                    $totalQty += ($itemQty + $addonsQty);
                }
            }

            // 🔥 DEBUG (optional)
            // dd($totalQty);

            return view(
                'qrtheme.'.request()->tenant->qr_theme.'.components.viewOrderBill',
                compact('cartKichen','totalQty' )
            );
        }

        abort(404);
    }

    // public function loadSendCard(Request $request)
    // {
      
    //     if($request->ajax()){

    //         $tenantId = $request->tenant_id ?? $request->tenant->id ?? null;
    //         $tableNo  = $request->table_no ?? session('table_no');

    //         if (!$tenantId || !$tableNo) {
    //             return '';
    //         }

    //         // $tableNo = 'Table '.$tableNo;
    //           $tableNo=$this->tableName($tableNo,$tenantId);

    //         $cart = PosCart::with(['items' => function($q){
    //                 $q->where('status','!=','pending');
    //             }])
    //             ->where('tenant_id', $tenantId)
    //             ->where('table_no', $tableNo)
    //             ->where('order_from', 'QR')
    //             ->where('status', 'Active')
    //             ->first();

    //             // echo "<pre>";
    //             // print_r($cart);
    //             // die;

    //         return view(
    //             'qrtheme.'.request()->tenant->qr_theme.'.components.sendCard',
    //             compact('cart')
    //         );
    //     }

    //     return '';
    // }

    public function loadSendCard(Request $request)
    {
        if($request->ajax()){

            $tenantId = $request->tenant_id ?? $request->tenant->id ?? null;
            $tableNo  = $request->table_no ?? session('table_no');

            if (!$tenantId || !$tableNo) {
                return '';
            }

            $tableNo=$this->tableName($tableNo,$tenantId);

            $cart = PosCart::with(['items' => function($q){
                    $q->where('status','!=','pending');
                }])
                ->where('tenant_id', $tenantId)
                ->where('table_no', $tableNo)
                ->where('order_from', 'QR')
                ->where('status', 'Active')
                ->first();

            // 🔥 ADD THIS (same logic as getCartQty)
            $cartQty = 0;

            if($cart && $cart->items){

                foreach($cart->items as $item){

                    // item qty
                    $itemQty = !empty($item->variation_id)
                        ? $item->variation_qty
                        : $item->item_qty;

                    // addons qty
                    $addonsQty = 0;

                    if(!empty($item->addons)){
                        $addons = is_string($item->addons)
                            ? json_decode($item->addons, true)
                            : $item->addons;

                        foreach($addons as $addon){
                            $addonsQty += (int)$addon['qty'];
                        }
                    }

                    $cartQty += $itemQty + $addonsQty;
                }
            }

            return view(
                'qrtheme.'.request()->tenant->qr_theme.'.components.sendCard',
                compact('cart','cartQty') // ✅ pass karo
            );
        }

        return '';
    }
      
    public function updateAddon(Request $request)
    {
        // ✅ 1. GET CART

        

        $tableNo=$this->tableName($request->table_id,$request->tenant_id);
        $cart = PosCart::where('tenant_id', $request->tenant_id)
            ->where('table_no', $tableNo)
            ->where('status', 'Active')
            ->first();

        if(!$cart){
            return response()->json([
                'status' => false,
                'msg' => 'Cart not found'
            ]);
        }

        // ✅ 2. GET CART ITEM
        $cartItem = PosCartItemsDetail::where('cart_id', $cart->id)
            ->where('item_id', $request->item_id)
            ->where('variation_id', $request->variant_id)
            ->where('status', 'pending')
            ->first();

        if(!$cartItem){
            return response()->json([
                'status' => false,
                'msg' => 'Cart item not found'
            ]);
        }

        // ✅ 3. EXISTING ADDONS
        $existingAddons = [];

        if(!empty($cartItem->addons)){
            $existingAddons = is_string($cartItem->addons)
                ? json_decode($cartItem->addons, true)
                : $cartItem->addons;
        }

        // ✅ 4. NEW ADDONS
        $newAddons = $request->addons ?? [];

        if(is_string($newAddons)){
            $newAddons = json_decode($newAddons, true);
        }

        if(isset($newAddons['id'])){
            $newAddons = [$newAddons];
        }

        // ✅ 5. MERGE MAP
        $merged = [];

        foreach($existingAddons as $a){
            $merged[$a['id']] = $a;
        }

        foreach($newAddons as $a){

            $id  = $a['id'];
            $qty = (int)$a['qty'];

            if(isset($merged[$id])){

                // ❌ REMOVE
                if($qty <= 1){
                    unset($merged[$id]);
                    continue;
                }

                // 🔄 UPDATE
                $merged[$id]['qty'] = $qty;
                $merged[$id]['addon_qty'] = $qty;

            } else {

                // ➕ ADD
                if($qty > 0){
                    $merged[$id] = [
                        "id" => (string)$a['id'],
                        "qty" => $qty,
                        "addon_qty" => $qty,
                        "name" => $a['name'],
                        "price" => (int)$a['price'],
                        "offer_price" => (int)$a['offer_price']
                    ];
                }
            }
        }

        // ✅ 6. FINAL ARRAY
        $finalAddons = array_values($merged);

        // ✅ 7. SAVE
        $cartItem->addons = $finalAddons;
        $cartItem->save();

        /*
        |--------------------------------------------------------------------------
        | 🔥 CALCULATIONS
        |--------------------------------------------------------------------------
        */

        // Base item price
        $basePrice = !empty($cartItem->variation_id)
            ? ($cartItem->variation_offer_price ?? $cartItem->variation_price)
            : ($cartItem->item_offer_price ?? $cartItem->item_price);

        $qty = !empty($cartItem->variation_id)
            ? $cartItem->variation_qty
            : $cartItem->item_qty;

        $baseTotal = $basePrice * $qty;

        // Addons total
        $addonsTotal = 0;

        foreach($finalAddons as $addon){
            $addonPrice = !empty($addon['offer_price']) ? $addon['offer_price'] : $addon['price'];
            $addonsTotal += ($addonPrice * $addon['qty']);
        }

        // Final item total
        $itemTotal = $baseTotal + $addonsTotal;

        // Save total in DB
        $cartItem->total = $itemTotal;
        $cartItem->save();

        // Cart totals
        $cartItems = PosCartItemsDetail::where('cart_id', $cart->id)
            ->where('status', 'pending')
            ->get();

        $cartTotal = $cartItems->sum('total');

        $cartQty = $cartItems->sum(function($item){

            $itemQty = !empty($item->variation_id)
                ? $item->variation_qty
                : $item->item_qty;

            // ✅ Add addons qty
            $addonsQty = 0;

            if(!empty($item->addons)){
                $addons = is_string($item->addons)
                    ? json_decode($item->addons, true)
                    : $item->addons;

                foreach($addons as $addon){
                    $addonsQty += (int)$addon['qty'];
                }
            }

            return $itemQty + $addonsQty;
        });

        /*
        |--------------------------------------------------------------------------
        | RESPONSE (same pattern as updateCartQty)
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'status' => true,
            'qty' => $qty,
            'itemTotal' => number_format($itemTotal, 2, '.', ''),
            'addonsTotal' => number_format($addonsTotal, 2, '.', ''),
            'cartTotal' => number_format($cartTotal, 2, '.', ''),
            'cartQty' => $cartQty,
            'addons' => $finalAddons
        ]);
    }

    public function removeAddon(Request $request)
    {
        // ✅ GET CART
         $tableNo=$this->tableName($request->table_id,$request->tenant_id);
        $cart = PosCart::where('tenant_id', $request->tenant_id)
            ->where('table_no', $tableNo)
            ->where('status', 'Active')
            ->first();

        if(!$cart){
            return response()->json(['status' => false]);
        }

        // ✅ GET CART ITEM
        $cartItem = PosCartItemsDetail::where('cart_id', $cart->id)
            ->where('item_id', $request->item_id)
            ->where('status', 'pending')
            ->where('variation_id', $request->variant_id)
            ->first();

        if(!$cartItem){
            return response()->json(['status' => false]);
        }

        // ✅ EXISTING ADDONS
        $addons = is_string($cartItem->addons)
            ? json_decode($cartItem->addons, true)
            : ($cartItem->addons ?? []);

        // ✅ REMOVE ONLY SELECTED ADDON
        $addonId = $request->addon_id;

        $filtered = array_filter($addons, function($a) use ($addonId){
            return $a['id'] != $addonId;
        });

        $finalAddons = array_values($filtered);

        // ✅ SAVE
        $cartItem->addons = $finalAddons;
        
        /*
        |-----------------------------
        | 🔥 RECALCULATE TOTAL
        |-----------------------------
        */

        $basePrice = !empty($cartItem->variation_id)
            ? ($cartItem->variation_offer_price ?? $cartItem->variation_price)
            : ($cartItem->item_offer_price ?? $cartItem->item_price);

        $qty = !empty($cartItem->variation_id)
            ? $cartItem->variation_qty
            : $cartItem->item_qty;

        $addonsTotal = 0;

        foreach($finalAddons as $a){
            $price = !empty($a['offer_price']) ? $a['offer_price'] : $a['price'];
            $addonsTotal += ($price * $a['qty']);
        }

        $itemTotal = ($basePrice * $qty) + $addonsTotal;

        $cartItem->total = $itemTotal;
        $cartItem->save();

        // ✅ CART TOTAL
        $cartItems = PosCartItemsDetail::where('cart_id', $cart->id)
            ->where('status','pending')
            ->get();

        $cartTotal = $cartItems->sum('total');

        $cartQty = $cartItems->sum(function($item){

            $itemQty = !empty($item->variation_id)
                ? $item->variation_qty
                : $item->item_qty;

            $addonsQty = 0;

            if(!empty($item->addons)){
                $addons = is_string($item->addons)
                    ? json_decode($item->addons, true)
                    : $item->addons;

                foreach($addons as $a){
                    $addonsQty += (int)$a['qty'];
                }
            }

            return $itemQty + $addonsQty;
        });

        return response()->json([
            'status' => true,
            'cartTotal' => number_format($cartTotal,2,'.',''),
            'cartQty' => $cartQty
        ]);
    }
    // ****************send to notification entry****************

    private function createNotification($data)
    {
        return Notification::create([

            'tenant_id' => $data['tenant_id'] ?? null,
            'pos_cart_id' => $data['pos_cart_id'] ?? null,
            'pos_sub_cart_id' => $data['pos_sub_cart_id'] ?? null,
            'order_id' => $data['order_id'] ?? null,

            'table_id' => $data['table_id'] ?? null,
            'table_name' => $data['table_name'] ?? null,

            // 🔹 Sender (User / QR)
            'sender_id' => $data['sender_id'] ?? null,
            'sender_type' => $data['sender_type'] ?? 'user',

            // 🔹 Receiver (Kitchen)
            'receiver_id' => $data['receiver_id'] ?? null,
            'receiver_type' => $data['receiver_type'] ?? 'kitchen',

            'notification_type' => $data['notification_type'] ?? 'order_send',

            'title' => $data['title'] ?? 'New Order',
            'body' => $data['body'] ?? '',

            'data' => $data['data'] ?? null,

            'send_type' => 'app',
            'status' => 'sent',
        ]);
    }

   public function checkNewNotification(Request $request)
    {
        // ✅ validation
        if(!$request->tenant_id || !$request->table_id){
            return response()->json([
                'status' => false,
                'message' => 'Invalid request'
            ]);
        }

        $notification = Notification::where('tenant_id', $request->tenant_id)
            // ->where('table_id', $request->table_id)
            ->where('receiver_type', $request->receiver_type) // ✅ FIX
            ->whereIn('notification_type', ['order_start','order_done','order_ready', 'order_received']) // ✅ FIX
            ->where('id', '>', $request->last_id)
            ->latest()
            ->first();

          

        return response()->json([
            'status' => true,
            'data' => $notification
        ]);
    }

    // ***************pdf download******************
//    public function downloadCartPrint(Request $request)
//     { 

    
//         $cartId = $request->cart_id;

//         // ✅ cart + tenant load
//         $cart = PosCart::with(['items','tenant'])->findOrFail($cartId);

//         $tenant = $cart->tenant;

//         // ✅ theme safe check
//         $theme = $tenant->qr_theme ?? 'default';

//         // 🔥 dynamic blade path
//         $viewPath = 'qrtheme.'.$theme.'.pdf.bill-print';

//         // ❗ fallback अगर theme view exist ना करे
//         if (!view()->exists($viewPath)) {
//             $viewPath = 'qrtheme.qrmenu.pdf.bill-print';
//         }

//         $items = $cart->items ?? collect();

//         // ✅ totals
//         $subtotal = $items->sum('total');
//         $tax = 0;
//         $discount = 0;
//         $total = $subtotal + $tax - $discount;

//         $pdf = Pdf::loadView($viewPath, [
//             'invoiceId' => 'CART-'.$cart->id,
//             'tenant' => $tenant,
//             'cart' => $cart,
//             'items' => $items,
//             'orderDate' => $cart->created_at,
//             'subtotal' => $subtotal,
//             'taxHalf' => $tax / 2,
//             'discount' => $discount,
//             'total' => $total
//         ]);

//         return $pdf->download('cart-print.pdf');
//     }

public function downloadCartPrint(Request $request, $id)
{
    $tenantId = $request->tenant_id;
    $tableNo  = $request->table_no;
    $cart = PosCart::with(['items','tenant'])->findOrFail($id);

    // echo "<pre>";
    // print_r($cart);
    // die;

    $items = $cart->items ?? collect();

    $subtotal = $items->sum('total');
    $tax = 0;
    $discount = 0;
    $total = $subtotal + $tax - $discount;

    $theme = $cart->tenant->qr_theme ?? 'default';
    $viewPath = 'qrtheme.' . $theme . '.pdf.bill-print';

    $pdf = Pdf::loadView($viewPath, [
        'invoiceId' => $cart->order_id,
        'tenant' => $cart->tenant,
        'cart' => $cart,
        'items' => $items,
        'orderDate' => $cart->created_at,
        'subtotal' => $subtotal,
        'taxHalf' => $tax/2,
        'discount' => $discount,
        'total' => $total
    ]);
    
    // return $pdf->download('cart-bill.pdf');
    return $pdf->download('cart-bill-' . now()->format('Ymd_His') . '.pdf');
}

// ************customer information start***********

// public function saveCustomer(Request $request)
// {
//     // ✅ validation
//     $request->validate([
//         'name' => 'required',
//         'mobile' => ['required', 'digits:10'],
//         'cart_id' => 'required'
//     ]);

//     // ✅ customer find or create (duplicate avoid)
//     $customer = CrCustomer::firstOrCreate(
//         [
//             'mobile_number' => $request->mobile // 🔥 unique check
//         ],
//         [
//             'name' => $request->name,
//             'tenant_id' => $request->tenant_id ?? null
//         ]
//     );

//     // ✅ cart update with customer_id
//     PosCart::where('id', $request->cart_id)
//         ->update([
//             'customer_id' => $customer->id
//         ]);

//     return response()->json([
//         'status' => true,
//         'customer_id' => $customer->id
//     ]);
// }
// ************customer information end***********
// *********Review data tenat start***********
public function getQuestions(Request $request)
{
    $tenantId = $request->tenant_id;

    $data = CrReviewTitle::where('tenant_id', $tenantId)
                ->where('status', 'active')
                ->get();

   
    if($data->isEmpty()){
        return response()->json([
            'status' => false,
            'data' => []
        ]);
    }

    
    return response()->json([
        'status' => true,
        'data' => $data
    ]);
}




public function store(Request $request)
{
    $cart = PosCart::find($request->cart_id);

   

    if(!$cart){
        return response()->json(['status' => false]);
    }

    foreach ($request->reviews as $item) {

        CrOrderRating::create([
            'tenant_id'        => $request->tenant_id,
            'review_title_id'  => $item['review_title_id'],
            'order_id'         => $cart->order_id ?? null,
            'customer_id'      => $cart->customer_id ?? 0,
            'rating'           => $item['rating'] ?? 5,
            'review'           => $item['review'] ?? null,
            'status'           => 'active',
            'updated_by_id'    => null,
            'updated_by_name'  => null,
            'updated_by_role_id'=> null,
        ]);
    }

    return response()->json([
        'status' => true
    ]);
}
// *********Review data tenat end***********
public function saveCustomer(Request $request)
{
    // ✅ validation
    $request->validate([
        'name' => 'required',
        'mobile' => ['required', 'digits:10'],
        'cart_id' => 'required'
    ]);
 
    // ✅ customer find or create (duplicate avoid)
    $customer = CrCustomer::firstOrCreate(
        [
            'mobile_number' => $request->mobile // 🔥 unique check
        ],
        [
            'name' => $request->name,
            'tenant_id' => $request->tenant_id ?? null
        ]
    );
 
    // ✅ cart update with customer_id
    PosCart::where('id', $request->cart_id)
        ->update([
            'customer_id' => $customer->id
        ]);
 
    return response()->json([
        'status' => true,
        'customer_id' => $customer->id
    ]);
}
// *********Review data firebase end***********
// public function saveCustomer_firebase(Request $request)
// {
//     // ✅ validation
//     $request->validate([
//         'name' => 'required',
//         'mobile' => ['required', 'digits:10'],
//         'cart_id' => 'required',
//         'fcm_token' => 'nullable'
//     ]);

//     // ✅ customer find or create
//     $customer = CrCustomer::firstOrCreate(
//         [
//             'mobile_number' => $request->mobile
//         ],
//         [
//             'name' => $request->name,
//             'tenant_id' => $request->tenant_id ?? null,
//             'fcm_token' => $request->fcm_token ?? null
//         ]
//     );

//     // ✅ update token only if changed
//     if ($request->fcm_token && $customer->fcm_token != $request->fcm_token) {
//         $customer->update([
//             'fcm_token' => $request->fcm_token
//         ]);
//     }

//     // ✅ cart update
//     PosCart::where('id', $request->cart_id)
//         ->update([
//             'customer_id' => $customer->id
//         ]);

//     return response()->json([
//         'status' => true,
//         'customer_id' => $customer->id
//     ]);
// }

// *********firebase notification************

// public function testNotification()
// {
//     // $token = "USER_FCM_TOKEN"; 
//     $token = "cy5Mwk0jk2AXGbds-dGhq3:APA91bG1PAxljg2sAFipXqKTWKSIiyAkke16vVrRFfn3zD9d2EXAL4vXVwHljDvkCzVOkfNKWgo5mi0h7nrVUCuL36tcqgnvzDc8XvaP681AR79N8rVTGEc";

//     $res = sendFirebaseNotification(
//         $token,
//         "Order Placed 🍔",
//         "Your order is successfully placed!"
//     );

//     dd($res);
// }

  
}
