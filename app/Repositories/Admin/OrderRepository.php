<?php

namespace App\Repositories\Admin;

use App\Models\PosOrder;
use App\Models\PosOrderItemDetail;
use App\Models\OrderTransaction;
use App\Models\CrCustomer;
use App\Models\CrTable;
use App\Models\PosCartItemsDetail;
use Illuminate\Database\Eloquent\Builder;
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

        $query = PosOrder::query()
            ->with(['customer', 'orderItems'])
            ->where('tenant_id', $tenantId);

        $search = trim((string) $request->input('q', ''));
        $status = trim((string) $request->input('status', ''));
        $orderType = trim((string) $request->input('order_type', ''));
        $dateFrom = trim((string) $request->input('date_from', ''));
        $dateTo = trim((string) $request->input('date_to', ''));

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder
                    ->where('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('waiter_name', 'like', '%' . $search . '%')
                    ->orWhere('table_name', 'like', '%' . $search . '%')
                    ->orWhere('room_name', 'like', '%' . $search . '%')
                    ->orWhere('order_type', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');

                if (is_numeric($search)) {
                    $builder
                        ->orWhere('id', (int) $search)
                        ->orWhere('token_no', (int) $search);
                }
            });
        }

        if ($orderType !== '' && strtolower($orderType) !== 'all') {
            $query->where('order_type', $orderType);
        }

        if ($status !== '' && strtolower($status) !== 'all') {
            $normalizedStatus = strtolower($status);

            if ($normalizedStatus === 'cancelled') {
                $query->whereRaw('LOWER(status) LIKE ?', ['%cancel%']);
            } elseif ($normalizedStatus === 'completed') {
                $query->whereRaw('LOWER(status) IN (?, ?, ?, ?, ?)', ['completed', 'complete', 'served', 'delivered', 'paid']);
            } elseif ($normalizedStatus === 'processing') {
                $query->whereRaw('LOWER(status) IN (?, ?, ?, ?)', ['processing', 'preparing', 'in progress', 'out for delivery']);
            } elseif ($normalizedStatus === 'pending') {
                $query->whereRaw('LOWER(status) IN (?, ?, ?)', ['pending', 'confirmed', 'new']);
            } else {
                $query->whereRaw('LOWER(status) = ?', [$normalizedStatus]);
            }
        }

        if ($dateFrom !== '' && $dateTo !== '') {
            $query->whereBetween('order_date', [$dateFrom, $dateTo]);
        }

        $orders = $query
            ->orderByDesc('created_at')
            ->get();

        $statusRows = PosOrder::query()
            ->where('tenant_id', $tenantId)
            ->selectRaw('LOWER(status) as status_key, COUNT(*) as total')
            ->groupBy('status_key')
            ->get();

        $summary = [
            'all' => (int) $statusRows->sum('total'),
            'pending' => 0,
            'processing' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        foreach ($statusRows as $row) {
            $statusKey = trim((string) ($row->status_key ?? ''));
            $total = (int) ($row->total ?? 0);

            if ($statusKey === '') {
                continue;
            }

            if (str_contains($statusKey, 'cancel')) {
                $summary['cancelled'] += $total;
                continue;
            }

            if (in_array($statusKey, ['completed', 'complete', 'served', 'delivered', 'paid'], true)) {
                $summary['completed'] += $total;
                continue;
            }

            if (in_array($statusKey, ['processing', 'preparing', 'in progress', 'out for delivery'], true)) {
                $summary['processing'] += $total;
                continue;
            }

            if (in_array($statusKey, ['pending', 'confirmed', 'new'], true)) {
                $summary['pending'] += $total;
            }
        }

        $data['list'] = collect($orders)->values();
        $data['orders'] = $orders;
        $data['summary'] = $summary;
        $data['filters'] = [
            'q' => $search,
            'status' => $status,
            'order_type' => $orderType,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];

       $data['statusOptions'] = [
            'Pending',
            'Preparing',
            'Served',
            'Delivered',
            'Complete',
            'Cancel'
        ];

        return $data;
    }
    
    public function storeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => ['required', 'string'],
            'customer_id' => ['nullable', 'integer', 'min:1'],
            'meta' => ['nullable', 'array'],
            //'order_type' => ['required_if:order_type,Table', 'integer', 'min:1'],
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

        $cartIdRaw = null;
        if (is_array($meta)) {
            $cartIdRaw = $meta['cart_id'] ?? null;
        } elseif (is_object($meta)) {
            $cartIdRaw = $meta->cart_id ?? null;
        }
        $cartId = (is_numeric($cartIdRaw) && (string) $cartIdRaw !== '') ? (int) $cartIdRaw : null;

       /* if ($cartId) {
            $remaining = PosCartItemsDetail::where('cart_id', $cartId)
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', '!=', 'completed');
                })
                ->count();

            if ($remaining > 0) {
                return [
                    'status' => 'error',
                    'msg' => 'Please wait until all items are marked completed in kitchen before Pay & Complete Order.'
                ];
            }
        } */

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
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $items = [];

        foreach ($request->items as $item) {

            $qty = (int) $item['qty'];
            $price = (float) $item['price'];
            $offerPrice = $item['offer_price'] ?? null;
            $offerPrice = ($offerPrice === '' || $offerPrice === null) ? null : (float) $offerPrice;

            $variationInput = $item['variation'] ?? null;
            if (is_object($variationInput)) {
                $variationInput = (array) $variationInput;
            }

            $variation = null;
            if (is_array($variationInput)) {
                $variation = array_is_list($variationInput)
                    ? ($variationInput[0] ?? null)
                    : $variationInput;
            }

            if (is_object($variation)) {
                $variation = (array) $variation;
            }
            if (!is_array($variation)) {
                $variation = [];
            }

            $variationIdRaw = $variation['id'] ?? null;
            $variationId = (is_numeric($variationIdRaw) && (string) $variationIdRaw !== '')
                ? (int) $variationIdRaw
                : null;
            $variationName = trim((string) ($variation['name'] ?? $variation['label'] ?? ''));
            $variationQty = ($variationId || $variationName !== '')
                ? max(1, (int) ($variation['qty'] ?? $qty))
                : null;
            $variationPrice = array_key_exists('price', $variation)
                ? (float) round((float) $variation['price'], 2)
                : null;
            $variationOfferPrice = array_key_exists('offer_price', $variation)
                ? (float) round((float) $variation['offer_price'], 2)
                : null;

            $effectivePrice = $offerPrice ?: $price;

            $items[] = [
                'order_id' => $order->id,
                'item_id' => $item['id'],
                'item_name' => $item['name'],
                'item_image' => $item['image'] ?? $item['item_image'] ?? '',
                'item_qty' => $qty,
                'item_price' => $price,
                'item_offer_price' => $offerPrice,
                'variation_id' => $variationId,
                'variation_name' => $variationName !== '' ? $variationName : null,
                'variation_qty' => $variationQty,
                'variation_price' => $variationPrice,
                'variation_offer_price' => $variationOfferPrice,
                'addons' => isset($item['addons']) ? json_encode($item['addons']) : null,
                'total' => round($effectivePrice * $qty, 2),
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id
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

    public function showOrder(Request $request, int $orderId)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        if (!$tenantId) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Tenant not found.'
            ], 404);
        }

        $order = PosOrder::with('orderItems')
            ->where('tenant_id', $tenantId)
            ->find($orderId);

        if (!$order) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Order not found.'
            ], 404);
        }

        $items = $order->orderItems->map(function (PosOrderItemDetail $row) {
            $qty = (int) ($row->item_qty ?? 0);
            $price = (float) ($row->item_price ?? 0);
            $offer = $row->item_offer_price !== null ? (float) $row->item_offer_price : 0.0;
            $unit = $offer > 0 ? $offer : $price;
            $lineTotal = $row->total !== null ? (float) $row->total : (float) round($unit * $qty, 2);

            return [
                'id' => (int) $row->id,
                'item_id' => (int) $row->item_id,
                'item_name' => (string) ($row->item_name ?? ''),
                'item_qty' => $qty,
                'price' => $price,
                'offer_price' => $offer,
                'line_total' => $lineTotal,
                'variation_name' => (string) ($row->variation_name ?? ''),
                'variation_qty' => (int) ($row->variation_qty ?? 0),
                'variation_price' => $row->variation_price !== null ? (float) $row->variation_price : null,
                'variation_offer_price' => $row->variation_offer_price !== null ? (float) $row->variation_offer_price : null,
                'addons' => $row->addons ?? [],
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'order' => [
                'id' => (int) $order->id,
                'token_no' => $order->token_no,
                'order_type' => (string) ($order->order_type ?? ''),
                'customer_name' => (string) ($order->customer_name ?? ''),
                'table_name' => (string) ($order->table_name ?? ''),
                'room_name' => (string) ($order->room_name ?? ''),
                'waiter_name' => (string) ($order->waiter_name ?? ''),
                'items_count' => (int) ($order->items_count ?? $items->count()),
                'subtotal' => (float) ($order->subtotal ?? 0),
                'tax' => (float) ($order->tax ?? 0),
                'total' => (float) ($order->total ?? 0),
                'order_date' => $order->order_date ? Carbon::parse($order->order_date)->toIso8601String() : null,
                'items' => $items,
            ]
        ]);
    }

    public function completeOrder(Request $request, int $orderId)
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_status' => ['nullable', 'string', 'max:50'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'coupon_code' => ['nullable', 'string', 'max:100'],
            'pay_amount' => ['required', 'numeric', 'min:0'],
            'tips_amount' => ['nullable', 'numeric', 'min:0'],
            'reference_id' => ['nullable', 'string', 'max:191'],
            'notes' => ['nullable', 'string'],
            'meta' => ['nullable', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'msg' => $validator->errors()->first(),
            ], 422);
        }

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        if (!$tenantId) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Tenant not found.'
            ], 404);
        }

        $order = PosOrder::where('tenant_id', $tenantId)->find($orderId);
        if (!$order) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Order not found.'
            ], 404);
        }

        $discount = (float) ($request->input('discount', 0) ?? 0);
        $tips = (float) ($request->input('tips_amount', 0) ?? 0);
        $payAmount = (float) max(0, round(((float) ($order->total ?? 0)) - $discount, 2));

        $transaction = OrderTransaction::create([
            'tenant_id' => $tenantId,
            'order_id' => $order->id,
            'payment_method' => $request->input('payment_method') ?: null,
            'payment_status' => $request->input('payment_status', 'paid'),
            'discount' => $discount,
            'coupon_code' => $request->input('coupon_code') ?: null,
            'pay_amount' => $payAmount,
            'tips_amount' => $tips,
            'paid_at' => Carbon::now(),
            'reference_id' => $request->input('reference_id') ?: null,
            'notes' => $request->input('notes') ?: null,
            'meta' => $request->input('meta', null),
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
        ]);

        //$order->status = 'Complete';
        //$order->save();

        return response()->json([
            'status' => 'success',
            'transaction_id' => (int) $transaction->id,
            'order_id' => (int) $order->id,
            'order_status' => (string) $order->status,
        ]);
    }

    public function updateStatus(Request $request, int $orderId)
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first());
        }

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        if (!$tenantId) {
            return back()->with('error', 'Tenant not found.');
        }

        $order = PosOrder::where('tenant_id', $tenantId)->find($orderId);
        if (!$order) {
            return back()->with('error', 'Order not found.');
        }

        $inputStatus = trim((string) $request->input('status'));
        $statusKey = strtolower($inputStatus);

        $statusMap = [
            'pending' => 'Pending',
            'preparing' => 'Preparing',
            'processing' => 'Processing',
            'served' => 'Served',
            'delivered' => 'Delivered',
            'complete' => 'Complete',
            'completed' => 'Complete',
            'cancel' => 'Cancelled',
            'cancelled' => 'Cancelled',
        ];

        if (!array_key_exists($statusKey, $statusMap)) {
            return back()->with('error', 'Invalid status.');
        }

        $nextStatus = $statusMap[$statusKey];
        if ((string) $order->status === $nextStatus) {
            return back()->with('success', 'Order status is already ' . $nextStatus . '.');
        }

        $order->status = $nextStatus;
        $order->save();

        return back()->with('success', 'Order status updated to ' . $nextStatus . '.');
    }
}
