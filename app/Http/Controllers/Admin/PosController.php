<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\PosRepositoryInterface;
use App\Models\CrItem;
use App\Models\CrItemVariation;
use App\Models\CrItemAddon;
use Illuminate\Support\Facades\Auth;
use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\PosCart;
use App\Models\CrTable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

class PosController extends Controller
{
    protected $posRepository;

    public function __construct(PosRepositoryInterface $posRepository)
    {
        $this->posRepository = $posRepository;
    }

    public function index(Request $request)
    {
        $data = $this->posRepository->index($request);
        if ($request->ajax()) {
            $html = view('admin.pos.menu', compact('data'))->render();
            return response()->json(['html' => $html]);
        }
        return view('admin.pos.index', compact('data'));
    }

    public function itemDetails(Request $request, $item)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $itemData = CrItem::with('category')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->findOrFail($item);

        $variations = CrItemVariation::where('item_id', $itemData->id)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->get();

        $addons = CrItemAddon::where('item_id', $itemData->id)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->get();

        $html = view('admin.pos.item_details', [
            'item' => $itemData,
            'variations' => $variations,
            'addons' => $addons,
        ])->render();

        return response()->json(['html' => $html]);
    }

    public function storeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.name' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string'],
            'waiter_name' => ['nullable', 'string'],
            'table_name' => ['nullable', 'string'],
            'room_name' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        $today = Carbon::today()->toDateString();

        $lastToken = PosOrder::where('tenant_id', $tenantId)
            ->whereDate('order_date', $today)
            ->max('token_no');
        $tokenNo = $lastToken ? ($lastToken + 1) : 1;

        $order = PosOrder::create([
            'tenant_id' => $tenantId,
            'user_id' => $authUser->id,
            'order_type' => $request->order_type,
            'customer_name' => $request->customer_name,
            'waiter_name' => $request->waiter_name,
            'table_name' => $request->table_name,
            'room_name' => $request->room_name,
            'order_date' => $today,
            'token_no' => $tokenNo,
            'items_count' => count($request->items),
            'subtotal' => $request->subtotal,
            'tax' => $request->tax,
            'total' => $request->total,
            'status' => $request->input('status', 'Pending'),
            'notes' => $request->notes,
            'meta' => $request->input('meta'),
        ]);

        $items = [];
        foreach ($request->items as $item) {
            $items[] = [
                'order_id' => $order->id,
                'item_id' => $item['id'],
                'item_name' => $item['name'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['price'] * $item['qty'],
                'variation' => $item['variation'] ?? null,
                'addons' => $item['addons'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        PosOrderItem::insert($items);

        return response()->json([
            'status' => 'success',
            'order_id' => $order->id,
            'token_no' => $order->token_no,
            'order_type' => $order->order_type,
            'items_count' => $order->items_count,
            'total' => $order->total,
            'customer_name' => $order->customer_name,
            'table_name' => $order->table_name,
            'room_name' => $order->room_name,
        ]);
    }

    public function initializeTableCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_id' => ['required', 'integer'],
            'customer_id' => ['nullable', 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $table_id = trim($request->table_id);

        // Get table details
        $table = CrTable::where('id', $table_id)
            ->where('tenant_id', $tenantId)
            ->firstOrFail();

        // Generate unique order_id (format: ORDER_TIMESTAMP_RANDOM)
         $orderId = 'ORD-'.$table_id.'-'.date('YmdHis');


        //$orderId = $table_id. date('YmdHis') . '-' . strtoupper(substr(uniqid(), -4));

        // Create cart entry
        $cart = PosCart::create([
            'customer_id' => $request->customer_id,
            'table_no' => $table->table_name,
            'order_id' => $orderId,
            'status' => 'active',
        ]);

        return response()->json([
            'status' => 'success',
            'cart_id' => $cart->id,
            'order_id' => $cart->order_id,
            'table_no' => $cart->table_no,
            'created_at' => $cart->created_at,
            'msg' => 'Cart initialized successfully',
        ]);
    }
   
}
