<?php

namespace App\Repositories\Admin;

use App\Models\PosOrder;
use App\Models\PosOrderItemDetail;
use App\Models\CrCustomer;
use App\Models\CrTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class OrderRepository implements OrderRepositoryInterface
{

    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Base query
        $orders = PosOrder::with(['tenant'])
            ->where('tenant_id', $tenantId)
            ->get(); 

        $collection = collect($orders);
        $data['list'] = $collection->values();
        $data['orders'] = $orders;

        return $data;
    }
    
    public function storeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => ['required', 'string'],
            'customer_id' => ['nullable', 'integer', 'min:1'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.name' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.offer_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.variation' => ['nullable', 'array'],
            'items.*.addons' => ['nullable', 'array'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => $validator->errors()->first()
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = optional($authUser->tenant)->id;


        $today = Carbon::today()->toDateString();
        $orderDateTime = Carbon::now();

        $meta = $request->input('meta');
        $orderType = trim($request->order_type);

        $customerId = $request->customer_id ?? null;
        $customerName = $request->customer_name ?? '';
        $tableName = $request->table_name ?? '';
        $tableId = $meta['table_id'] ?? null;

        if ($orderType === 'Table' && $tableId && $tenantId) {

            $tableRow = CrTable::where('tenant_id', $tenantId)
                ->where('id', $tableId)
                ->first();

            if ($tableRow) {
                $tableName = $tableRow->table_name;
            }
        } else {
            $tableName = null;
        }

        if ($customerId && !$customerName && $tenantId) {

            $customerRow = CrCustomer::where('tenant_id', $tenantId)
                ->where('id', $customerId)
                ->first();

            if ($customerRow) {
                $customerName = $customerRow->name;
            }
        }

        $lastToken = PosOrder::where('tenant_id', $tenantId)
            ->whereDate('order_date', $today)
            ->max('token_no');

        $tokenNo = $lastToken ? $lastToken + 1 : 1;

        $order = PosOrder::create([
            'tenant_id' => $tenantId,
            'order_type' => $orderType,
            'customer_id' => $customerId,
            'customer_name' => $customerName ?: null,
            'waiter_name' => $request->waiter_name,
            'table_name' => $tableName ?: null,
            'room_name' => $request->room_name,
            'order_date' => $orderDateTime,
            'token_no' => $tokenNo,
            'items_count' => count($request->items),
            'subtotal' => $request->subtotal,
            'tax' => $request->tax,
            'total' => $request->total,
            'status' => $request->input('status', 'Pending'),
            'notes' => $request->notes,
            'meta' => $meta,
        ]);

        $items = [];

        foreach ($request->items as $item) {

            $qty = (int) $item['qty'];
            $price = (float) $item['price'];
            $offerPrice = $item['offer_price'] ?? null;

            $effectivePrice = $offerPrice ?: $price;

            $items[] = [
                'order_id' => $order->id,
                'item_id' => $item['id'],
                'item_name' => $item['name'],
                'item_image' => $item['image'] ?? '',
                'item_qty' => $qty,
                'item_price' => $price,
                'item_offer_price' => $offerPrice,
                'addons' => isset($item['addons']) ? json_encode($item['addons']) : null,
                'total' => round($effectivePrice * $qty, 2),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        PosOrderItemDetail::insert($items);

         $request->merge([
            'table_name' => 'pos_orders',
            'table_id' => $order->id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'order_id' => $order->id,
            'token_no' => $order->token_no,
            'total' => $order->total
        ];
    }
}