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
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class HomeCtrl extends Controller
{
    protected $qrRepository;

    public function __construct(QrRepositoryInterface $qrRepository)
    {
        $this->qrRepository = $qrRepository;
    }

    public function index(Request $request)
    {
        $data = $this->qrRepository->index($request);

        // If it's an AJAX request (for category click), return partial
        if ($request->ajax()) {
            $itemHtml = view(
                'qrtheme.' . $request->tenant->qr_theme . '.partials.items',
                compact('data')
            )->render();

            return response()->json(['itemHtml' => $itemHtml]);
        }

        // Normal page load with filters
        return view(
            'qrtheme.' . $request->tenant->qr_theme . '.home',
            compact('data')
        );
    }

    public function loadCart(Request $request)
    { 
        if($request->ajax()){

            $tenantId = $request->tenant_id ?? $request->tenant->id ?? null;
            $tableNo  = $request->table_no ?? session('table_no');

            if (!$tenantId || !$tableNo) {
                return response()->json(['error' => 'Tenant or Table not found'], 404);
            }

            $tableNo = 'Table '.$tableNo;

            
            $cart = PosCart::with(['items' => function($q){
                                $q->where('status', 'pending');
                            }, 'items.item'])
                            ->where('tenant_id', $tenantId)
                            ->where('table_no', $tableNo)
                            ->where('order_from', 'QR')
                            ->where('status', 'Active')
                            ->first();

                    // dd($cart->items);

            return view(
                'qrtheme.'.request()->tenant->qr_theme.'.components.cartHome',
                compact('cart')
            );
        }

        abort(404);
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

        // Fetch the cart
        $cart = PosCart::with('items')
            ->where('tenant_id',$tenantId)
            ->where('order_from', 'QR')
            ->where('table_no','Table '.$tableId)
            ->first();

        // If cart exists but has no items → delete cart
        if($cart && $cart->items->count() == 0){
            $cart->delete();
            $cart = null; // mark as deleted
        }

        return response()->json([
            'status' => true,
            'cartTotal' => $cart ? $cart->items->sum('total') : 0,
            'cartQty'   => $cart ? $cart->items->sum('variation_qty') : 0
        ]);
    }

    // ***************get variants*********************

    
    public function getVariants(Request $request, $itemId)
    {
        $tenantId = $request->tenant_id ?? $request->tenant->id ?? null;
        $tableNo  = $request->table_no ?? session('table_no');

        if(!$tenantId || !$tableNo){
            return response()->json(['error'=>'Tenant or Table not found'], 404);
        }

        $tableNo = 'Table '.$tableNo;

        // ✅ 1. Get main item
        // $item = CrItem::find($itemId);

        // if(!$item){
        //     return response()->json([
        //         'variants' => [],
        //         'variantQty' => []
        //     ]);
        // }

        // // ✅ 2. Add ITEM as first option (variation_id = 0)
        $data = [];

        // $data[] = [
        //     'id' => 0,
        //     'name' => $item->item_name,
        //     'price' => $item->price,
        //     'offer_price' => $item->offer_price
        // ];

        // ✅ 3. Get actual variants
        $variants = CrItemVariation::where('item_id', $itemId)
            ->where('status','Active')
            ->whereNull('deleted_at')
            ->get();

        foreach($variants as $v){
            $data[] = [
                'id' => $v->id,
                'name' => $v->size,
                'price' => $v->price,
                'offer_price' => $v->offer_price ?? null
            ];
        }


               

        // ✅ 4. Load cart
       $cart = PosCart::where('tenant_id', $tenantId)
                    ->where('order_from', 'QR')
                    ->where('table_no', $tableNo)
                    ->where('status', 'Active')

                    // 🔥 Cart tabhi mile jab pending items ho
                    ->whereHas('items', function($q){
                        $q->where('status', 'pending');
                    })

                    // 🔥 Sirf pending items load karo
                    ->with(['items' => function($q){
                        $q->where('status', 'pending');
                    }])

                    ->first();

        // ✅ 5. Correct qty mapping
        $variantQty = [];

        if($cart){
            foreach($cart->items as $cartItem){

                if($cartItem->item_id == $itemId){

                    $vId = $cartItem->variation_id ?? 0;

                    // 🔥 MAIN FIX HERE
                    if(!empty($cartItem->variation_id)){
                        // Variant case
                        $variantQty[$vId] = $cartItem->variation_qty ?? 0;
                    } else {
                        // Normal item case
                        $variantQty[$vId] = $cartItem->item_qty ?? 0;
                    }
                }
            }
        }


        $addons = CrItemAddon::where('item_id', $itemId)
                ->where('status', 'Active')
                ->whereNull('deleted_at')
                ->get();

        $addonData = [];

        foreach($addons as $a){
            $addonData[] = [
                'id' => $a->id,
                'name' => $a->name,
                'price' => $a->price,
                'offer_price' => $a->offer_price,
                'image' => $a->image,
                'description' => $a->description
            ];
        } 

        // echo "<pre>";
        // print_r($addonData);
        // die;

        return response()->json([
            'variants' => $data,
            'variantQty' => $variantQty,
             'addons'     => $addonData, // ✅ NEW
            'tenant_id' => $tenantId,
            'table_no'  => $tableNo
        ]);
    }

    // **********new function all in one**********


    public function updateCartQty(Request $request)
    {
        $tenantId  = $request->tenant_id;
        $tableId   = $request->table_id;
        $type      = $request->type; // increase / decrease
        $itemId    = $request->item_id;
        $variantId = $request->variant_id ?? null;

        $variationId = ($variantId == 0) ? null : $variantId;

        // ✅ Get/Create Cart
        $cart = PosCart::firstOrCreate([
            'tenant_id' => $tenantId,
            'table_no'  => 'Table '.$tableId,
            'order_from'=> 'QR',
            'order_type'=> 'Table',
            'status'    => 'Active'
        ]);

        // ✅ Find existing item
        $cartItem = PosCartItemsDetail::where('cart_id', $cart->id)
            ->where('item_id', $itemId)
            ->where('status', 'pending')
            ->where('variation_id', $variationId)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | UPDATE EXISTING ITEM
        |--------------------------------------------------------------------------
        */
        if($cartItem){

            // 🔥 Decide qty field
            $isVariant = !empty($cartItem->variation_id);
            $qtyField  = $isVariant ? 'variation_qty' : 'item_qty';

            // Default safety
            if(empty($cartItem->$qtyField)){
                $cartItem->$qtyField = 1;
            }

            // ✅ Increase / Decrease
            if($type === 'increase'){
                $cartItem->$qtyField += 1;
            }

            if($type === 'decrease'){

                if($cartItem->$qtyField > 1){

                    // 🔄 Normal decrease
                    $cartItem->$qtyField -= 1;

                } else {


                    // 🔥 qty = 1 → DELETE ITEM
                    $cartItem->delete();

                    // 🔄 Fresh cart items load karo
                    $remainingItems = PosCartItemsDetail::where('cart_id', $cart->id)
                        ->where('status', 'pending')
                        ->get();

                    // 🔥 Agar cart empty ho gaya → CART bhi delete
                    if($remainingItems->count() == 0){
                        $cart->delete();

                        return response()->json([
                            'status' => true,
                            'deleted' => true,
                            'cart_deleted' => true, // 🔥 important flag
                            'qty' => 0,
                            'itemTotal' => '0.00',
                            'cartTotal' => '0.00',
                            'cartQty' => 0
                        ]);
                    }

                    // 🔄 Agar cart me aur items hai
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

            // 🔥 Price logic
            if($isVariant){
                $price = ($cartItem->variation_offer_price && $cartItem->variation_offer_price > 0)
                    ? $cartItem->variation_offer_price
                    : $cartItem->variation_price;
            } else {
                $price = ($cartItem->item_offer_price && $cartItem->item_offer_price > 0)
                    ? $cartItem->item_offer_price
                    : $cartItem->item_price;
            }

            // ✅ Total update (correct qty)
            $cartItem->total = $price * $cartItem->$qtyField;

            $cartItem->save();
        }

        /*
        |--------------------------------------------------------------------------
        | INSERT NEW ITEM
        |--------------------------------------------------------------------------
        */
        else {

            if($type === 'increase'){

                $itemData = CrItem::find($itemId);

                if(!$itemData){
                    return response()->json([
                        'status' => false,
                        'message' => 'Item not found'
                    ]);
                }

                // Default item values
                $price = $itemData->price;
                $offerPrice = $itemData->offer_price;

                $variationName = null;
                $variationPrice = null;
                $variationOfferPrice = null;

                // 🔥 Variant case
                if($variationId){

                    $variation = CrItemVariation::find($variationId);

                    if($variation){
                        $price = $variation->price;
                        $offerPrice = $variation->offer_price ?? null;

                        $variationName = $variation->size;
                        $variationPrice = $variation->price;
                        $variationOfferPrice = $variation->offer_price ?? null;
                    }
                }

                // ✅ Final price
                $finalPrice = (!empty($offerPrice) && $offerPrice > 0)
                    ? $offerPrice
                    : $price;

                // 🔥 Qty setup
                $itemQty = $variationId ? 0 : 1;
                $variationQty = $variationId ? 1 : 0;

                // ✅ Insert
                $cartItem = PosCartItemsDetail::create([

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

                    // 🔥 IMPORTANT
                    'item_qty' => $itemQty,
                    'variation_qty' => $variationQty,

                    'total' => $finalPrice
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        $cart = PosCart::with('items')->find($cart->id);

        // ✅ Correct qty return
        $qty = 0;
        if($cartItem){
            $qty = !empty($cartItem->variation_id)
                ? $cartItem->variation_qty
                : $cartItem->item_qty;
        }

        return response()->json([
            'status' => true,
            'qty' => $qty,
            'itemTotal' => $cartItem ? number_format($cartItem->total, 2, '.', '') : '0.00',
            'cartTotal' => $cart ? number_format($cart->items->sum('total'), 2, '.', '') : '0.00',
            'cartQty' => $cart ? $cart->items->where('status', 'pending')->sum(function($item){
                return !empty($item->variation_id)
                    ? $item->variation_qty
                    : $item->item_qty;
            }) : 0
        ]);
    }

    // **********send to kichen**************

    public function sendToKitchen(Request $request)
    {
        $tenantId = $request->tenant_id;
        $tableId  = $request->table_id;
        $tableNo  = 'Table '.$tableId;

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

            $item->update([
                'sub_cart_id' => $subCart->id,
                'status' => 'inprogress'
            ]);
        }

        // ✅ Optional: update main cart
        

        return response()->json([
            'status' => true,
            'message' => 'Order sent to kitchen'
        ]);
    }
    public function loadBill(Request $request)
    {
        if($request->ajax()){

            $tenantId = $request->tenant_id ?? null;
            $tableNo  = $request->table_no ?? null;

            if (!$tenantId || !$tableNo) {
                return response()->json(['error' => 'Missing data'], 404);
            }

            $tableNo = 'Table '.$tableNo;

            $cartKichen = PosCart::with([
                'items' => function($q){
                    $q->where('status','!=','pending'); // ✅ only completed items
                },
                'items.item'
            ])
            ->where('tenant_id', $tenantId)
            ->where('table_no', $tableNo)
            ->where('order_from', 'QR')
            ->where('status', 'Active')
            ->first();

            return view(
                'qrtheme.'.request()->tenant->qr_theme.'.components.viewOrderBill',
                compact('cartKichen')
            );
        }

        abort(404);
    }

    public function loadSendCard(Request $request)
    {
        if($request->ajax()){

            $tenantId = $request->tenant_id ?? $request->tenant->id ?? null;
            $tableNo  = $request->table_no ?? session('table_no');

            if (!$tenantId || !$tableNo) {
                return '';
            }

            $tableNo = 'Table '.$tableNo;

            $cart = PosCart::with(['items' => function($q){
                    $q->where('status','!=','pending');
                }])
                ->where('tenant_id', $tenantId)
                ->where('table_no', $tableNo)
                ->where('order_from', 'QR')
                ->where('status', 'Active')
                ->first();

                // echo "<pre>";
                // print_r($cart);
                // die;

            return view(
                'qrtheme.'.request()->tenant->qr_theme.'.components.sendCard',
                compact('cart')
            );
        }

        return '';
    }
    
  public function updateAddon(Request $request)
    {
        // ✅ 1. GET CART
        $cart = PosCart::where('tenant_id', $request->tenant_id)
            ->where('table_no', 'Table '.$request->table_id)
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
            ->first();

        if(!$cartItem){
            return response()->json([
                'status' => false,
                'msg' => 'Cart item not found'
            ]);
        }

        // ✅ 3. EXISTING ADDONS (SAFE HANDLE)
        $existingAddons = [];

        if(!empty($cartItem->addons)){
            if(is_string($cartItem->addons)){
                $existingAddons = json_decode($cartItem->addons, true);
            } else if(is_array($cartItem->addons)){
                $existingAddons = $cartItem->addons;
            }
        }

        // ✅ 4. NEW ADDONS (REQUEST)
        $newAddons = $request->addons ?? [];

        if(is_string($newAddons)){
            $newAddons = json_decode($newAddons, true);
        }

        // Agar single object aaye to array bana do
        if(isset($newAddons['id'])){
            $newAddons = [$newAddons];
        }

        // ✅ 5. CONVERT EXISTING → MAP
        $merged = [];

        foreach($existingAddons as $a){
            $merged[$a['id']] = $a;
        }

        // ✅ 6. MERGE LOGIC
        foreach($newAddons as $a){

            $id  = $a['id'];
            $qty = (int)$a['qty'];

            if(isset($merged[$id])){

                // 🔴 REMOVE
                if($qty <= 1){
                    unset($merged[$id]);
                    continue;
                } else {
                    // 🔄 UPDATE
                    $merged[$id]['qty'] = $qty;
                }

            } else {

                // ➕ ADD NEW
                if($qty > 0){
                    $merged[$id] = [
                        "id" => (string)$a['id'],
                        "qty" => $qty,
                        "name" => $a['name'],
                        "price" => (int)$a['price'],
                        "offer_price" => (int)$a['offer_price']
                    ];
                }
            }
        }

        // ✅ 7. FINAL ARRAY
        $finalAddons = array_values($merged);

        // ✅ 8. SAVE (IMPORTANT → NO json_encode)
        $cartItem->addons = $finalAddons;
        $cartItem->save();

        // ✅ 9. RESPONSE
        return response()->json([
            'status' => true,
            'data' => $finalAddons
        ]);
    }
            

  
}
