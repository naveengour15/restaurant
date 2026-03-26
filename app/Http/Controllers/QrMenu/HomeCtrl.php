<?php


namespace App\Http\Controllers\QrMenu;
use App\Repositories\QrTheme\QrRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Models\PosCart;
use App\Models\CrItem;
use App\Models\CrItemVariation;
use App\Models\PosCartItemsDetail;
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

            $cart = PosCart::with('items.item')
                    ->where('tenant_id', $tenantId)
                    ->where('table_no', $tableNo)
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

    public function updateCartQty(Request $request)
    {
        $tenantId = $request->tenant_id;
        $tableId  = $request->table_id;
        $type     = $request->type;

        $item = PosCartItemsDetail::find($request->item_id);

        if(!$item){
            return response()->json([
                'status' => false,
                'message' => 'Item not found'
            ]);
        }

        // Increase / Decrease Qty
        if($type === 'increase'){
            $item->item_qty += 1;
        }

        if($type === 'decrease'){

            if($item->item_qty > 1){
                $item->item_qty -= 1;
            }else{
                $item->delete();
            }
        }

        // Update total
        if($item->exists){
            $price = $item->item_offer_price && $item->item_offer_price > 0 
            ? $item->item_offer_price 
            : $item->item_price;

            $item->total = $price * $item->item_qty;
            $item->save();
        }

        // Get cart again
        $cart = PosCart::with('items')
            ->where('tenant_id',$tenantId)
            ->where('table_no','Table '.$tableId)
            ->first();

        $qty = $item->exists ? $item->item_qty : 0;
        $itemTotal = $item->exists ? number_format($item->total, 2, '.', '') : '0.00';

        return response()->json([

            'status' => true,

            'qty' => $qty,

            'itemTotal' => $itemTotal,

            'cartTotal' => $cart ? $cart->items->sum('total') : 0,

            'cartQty' => $cart ? $cart->items->sum('item_qty') : 0

        ]);
    }
    public function deleteCartItem(Request $request)
    {

        $tenantId = $request->tenant_id;
        $tableId  = $request->table_id;

        $item = PosCartItemsDetail::find($request->item_id);

        if(!$item){
        return response()->json(['status'=>false]);
        }

        $cartId = $item->cart_id;

        $item->delete();

        $cart = PosCart::with('items')
        ->where('tenant_id',$tenantId)
        ->where('table_no','Table '.$tableId)
        ->first();

        return response()->json([

        'status'=>true,

        'cartTotal'=>$cart ? $cart->items->sum('total') : 0,

        'cartQty'=>$cart ? $cart->items->sum('item_qty') : 0

        ]);

    }

    // ***************add cart*********************

    public function addCartItem(Request $request)
    {
        $tenantId = $request->tenant_id;
        $tableId  = $request->table_id;
        $itemId   = $request->item_id;
        $variation_id = $request->variation_id;

       

       

        // Item fetch
        $item = CrItem::find($itemId);

        if(!$item){
            return response()->json([
                'status' => false,
                'message' => 'Item not found'
            ]);
        }

        // Find or create cart
        $cart = PosCart::firstOrCreate([
            'tenant_id' => $tenantId,
            'table_no'  => 'Table '.$tableId,
            'order_from' => "QR",
            'status'    => 'Active'
        ]);

        // Check item already exists in cart
        $cartItem = PosCartItemsDetail::where('cart_id',$cart->id)
            ->where('item_id',$itemId)
            ->first();

        // Price logic (offer price if exists)
        $price = (!empty($item->offer_price) && $item->offer_price > 0)
            ? $item->offer_price
            : $item->price;

        if($cartItem){

            // increase qty
            $cartItem->item_qty += 1;
            $cartItem->total = $price * $cartItem->item_qty;
            $cartItem->save();

        }else{

            // insert new cart item
            // Check if this item+variation already exists in cart
                $existing = PosCartItemsDetail::where('cart_id', $cart->id)
                    ->where('item_id', $item->id)
                    ->where('variation_id', $variation_id)
                    ->first();

                if ($existing) {
                    // Update the existing record: increment quantity and total
                    $existing->item_qty += 1;
                    $existing->total = ($existing->item_price ?? $item->price) * $existing->item_qty;
                    $existing->save();
                } else {
                    // Insert new record
                    PosCartItemsDetail::create([
                        'cart_id' => $cart->id,
                        'item_id' => $item->id,
                        'variation_id' => $variation_id,
                        'item_name' => $item->item_name,
                        'item_image' => $item->image,
                        'item_price' => $item->price,
                        'item_offer_price' => $item->offer_price,
                        'item_qty' => 1,
                        'total' => $price
                    ]);
                }
        }

        // Reload cart
        $cart = PosCart::with('items')->find($cart->id);

        return response()->json([

            'status' => true,

            'cartTotal' => number_format($cart->items->sum('total'),2,'.',''),

            'cartQty' => $cart->items->sum('item_qty')

        ]);
    }



    public function getVariants(Request $request, $itemId)
    {
        $tenantId = $request->tenant_id; // from AJAX
        $tableId  = $request->table_id;  // from AJAX

        // Fetch only active variants for this item & tenant
        $variants = CrItemVariation::where('item_id', $itemId)
                    ->where('status', 'Active')
                    ->whereNull('deleted_at')
                    ->get(['size as name','price','id']);

        return response()->json([
            'variants' => $variants,
            'tenant_id' => $tenantId,
            'table_id' => $tableId
        ]);
    }



    
    

  
}
