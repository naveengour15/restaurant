<?php

namespace App\Repositories\Admin;

use App\Models\PosOrder;
use App\Models\PosOrderItemDetail;
use App\Models\OrderTransaction;
use App\Models\CrCustomer;
use App\Models\CrTable;
use App\Models\PosCart;
use App\Models\PosCartItemsDetail;
use App\Models\PosSubCart;
use App\Models\CrItem;

use App\Models\CrTableReservation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\OrderReportExport;
use App\Exports\EarningReportExport;
use App\Exports\SalesReportExport;
use App\Exports\CustomerReportExport;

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

        $query = PosOrder::with(['transactions', 'customer', 'orderItems'])
            ->with(['customer', 'orderItems'])
            ->where('tenant_id', $tenantId);

        $search = trim((string) $request->input('q', ''));
        $status = trim((string) $request->input('status', ''));
        $orderType = trim((string) $request->input('order_type', ''));
        $dateFrom = trim((string) $request->input('date_from', ''));
        $dateTo = trim((string) $request->input('date_to', ''));
        $activeTab = trim((string) $request->input('active_tab', 'all'));

        $normalizedOrderTypeFilter = '';
        $shouldFilterByOrderType = false;
        if ($orderType !== '' && strtolower($orderType) !== 'all') {
            $shouldFilterByOrderType = true;
            $normalizedOrderTypeFilter = strtolower(trim($orderType));
        }
        $orderTypeMatches = function (?string $value) use ($shouldFilterByOrderType, $normalizedOrderTypeFilter) {
            if (!$shouldFilterByOrderType) {
                return true;
            }
            $value = strtolower(trim((string) ($value ?? '')));
            return $value !== '' && $value === $normalizedOrderTypeFilter;
        };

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

        if ($shouldFilterByOrderType) {
            $query->whereRaw('LOWER(order_type) = ?', [$normalizedOrderTypeFilter]);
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

        $rangeStart = null;
        $rangeEnd = null;
        if ($dateFrom !== '' || $dateTo !== '') {
            try {
                $rangeStart = $dateFrom !== ''
                    ? Carbon::parse($dateFrom, config('app.timezone'))->startOfDay()
                    : null;
                $rangeEnd = $dateTo !== ''
                    ? Carbon::parse($dateTo, config('app.timezone'))->endOfDay()
                    : null;

                $query->where(function (Builder $builder) use ($rangeStart, $rangeEnd) {
                    $dateColumn = 'order_date';
                    $fallbackColumn = 'created_at';

                    $applyRange = function (Builder $q, string $column) use ($rangeStart, $rangeEnd) {
                        if ($rangeStart && $rangeEnd) {
                            $q->whereBetween($column, [$rangeStart, $rangeEnd]);
                        } elseif ($rangeStart) {
                            $q->where($column, '>=', $rangeStart);
                        } elseif ($rangeEnd) {
                            $q->where($column, '<=', $rangeEnd);
                        }
                    };

                    $builder->where(function (Builder $q) use ($applyRange, $dateColumn) {
                        $applyRange($q, $dateColumn);
                    })->orWhere(function (Builder $q) use ($applyRange, $dateColumn, $fallbackColumn) {
                        $q->whereNull($dateColumn);
                        $applyRange($q, $fallbackColumn);
                    });
                });
            } catch (\Throwable $exception) {
                // Ignore invalid date input and return the unfiltered order list.
            }
        }

        $orders = $query
            ->orderByDesc('created_at')
            ->get();

        // Fallback: if order items are missing, hydrate from cart items using meta cart/sub-cart ids.
        $ordersMissingItems = $orders->filter(function (PosOrder $order) {
            $items = $order->orderItems ?? null;
            return !($items instanceof \Illuminate\Support\Collection) || $items->isEmpty();
        });

        if ($ordersMissingItems->isNotEmpty()) {
            $cartIds = [];
            $subCartIds = [];

            foreach ($ordersMissingItems as $order) {
                $meta = $order->meta;
                if (!is_array($meta)) {
                    continue;
                }

                $cartIdRaw = $meta['cart_id'] ?? null;
                if (is_numeric($cartIdRaw) && (string) $cartIdRaw !== '') {
                    $cartIds[] = (int) $cartIdRaw;
                }

                $subIdsRaw = $meta['sub_cart_ids'] ?? [];
                if (is_array($subIdsRaw)) {
                    foreach ($subIdsRaw as $subIdRaw) {
                        if (is_numeric($subIdRaw) && (string) $subIdRaw !== '') {
                            $subCartIds[] = (int) $subIdRaw;
                        }
                    }
                }
            }

            $cartIds = array_values(array_unique($cartIds));
            $subCartIds = array_values(array_unique($subCartIds));

            if (!empty($cartIds) || !empty($subCartIds)) {
                $fallbackQuery = PosCartItemsDetail::query();

                if (!empty($cartIds)) {
                    $fallbackQuery->whereIn('cart_id', $cartIds);
                }

                if (!empty($subCartIds)) {
                    if (!empty($cartIds)) {
                        $fallbackQuery->orWhereIn('sub_cart_id', $subCartIds);
                    } else {
                        $fallbackQuery->whereIn('sub_cart_id', $subCartIds);
                    }
                }

                $fallbackItems = $fallbackQuery->orderBy('id')->get();

                $itemsByCart = $fallbackItems->groupBy('cart_id');
                $itemsBySubCart = $fallbackItems->groupBy('sub_cart_id');

                foreach ($ordersMissingItems as $order) {
                    $meta = is_array($order->meta) ? $order->meta : [];
                    $orderCartId = $meta['cart_id'] ?? null;
                    $orderSubCartIds = is_array($meta['sub_cart_ids'] ?? null) ? $meta['sub_cart_ids'] : [];

                    $resolvedItems = collect();

                    if (!empty($orderSubCartIds)) {
                        foreach ($orderSubCartIds as $subIdRaw) {
                            $subId = (is_numeric($subIdRaw) && (string) $subIdRaw !== '') ? (int) $subIdRaw : null;
                            if ($subId && $itemsBySubCart->has($subId)) {
                                $resolvedItems = $resolvedItems->merge($itemsBySubCart->get($subId));
                            }
                        }
                    } elseif (is_numeric($orderCartId) && (string) $orderCartId !== '') {
                        $cartId = (int) $orderCartId;
                        if ($itemsByCart->has($cartId)) {
                            $resolvedItems = $itemsByCart->get($cartId);
                        }
                    }

                    if ($resolvedItems instanceof \Illuminate\Support\Collection && $resolvedItems->isNotEmpty()) {
                        $order->setRelation('orderItems', $resolvedItems->values());
                    }
                }
            }
        }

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

        $kitchenStatuses = ['inprogress'];
        $progressStatuses = ['start', 'done'];

        $loadOrdersGroupedByCartId = function (array $cartIds) use ($tenantId) {
            $cartIds = collect($cartIds)
                ->filter(fn ($id) => is_numeric($id) && (int) $id > 0)
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            if ($cartIds->isEmpty()) {
                return collect();
            }

            return PosOrder::query()
                ->with('transactions')
                ->where('tenant_id', $tenantId)
                ->orderByDesc('id')
                ->get()
                ->filter(function (PosOrder $order) use ($cartIds) {
                    $meta = is_array($order->meta) ? $order->meta : [];
                    $cartId = $meta['cart_id'] ?? null;

                    return is_numeric($cartId) && $cartIds->contains((int) $cartId);
                })
                ->groupBy(function (PosOrder $order) {
                    $meta = is_array($order->meta) ? $order->meta : [];
                    $cartId = $meta['cart_id'] ?? null;
                    return is_numeric($cartId) ? (int) $cartId : null;
                });
        };

        $kitchenSubCarts = PosSubCart::query()
            ->whereIn('status', $kitchenStatuses)
            ->get();

        $kitchenSubCartIds = $kitchenSubCarts->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $kitchenCartIds = $kitchenSubCarts->pluck('cart_id')->map(fn ($id) => (int) $id)->values()->all();
        $kitchenSubCartsByCart = $kitchenSubCarts->groupBy('cart_id');

        $kitchenItemCounts = collect();
        if (!empty($kitchenSubCartIds)) {
            $kitchenItemCounts = PosCartItemsDetail::query()
                ->selectRaw('cart_id, COUNT(*) as item_count')
                ->whereIn('sub_cart_id', $kitchenSubCartIds)
                ->groupBy('cart_id')
                ->get()
                ->keyBy('cart_id');
        }

        $kitchenCarts = collect();
        if (!empty($kitchenCartIds)) {
            $kitchenItems = PosCartItemsDetail::query()
                ->whereIn('cart_id', $kitchenCartIds)
                ->whereIn('sub_cart_id', $kitchenSubCartIds)
                ->orderBy('id')
                ->get()
                ->groupBy('cart_id');

            $kitchenOrders = $loadOrdersGroupedByCartId($kitchenCartIds);

            $kitchenCarts = PosCart::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $kitchenCartIds)
                ->orderByDesc('id')
                ->get()
                ->map(function (PosCart $cart) use ($kitchenItemCounts, $kitchenItems, $kitchenOrders, $kitchenSubCartsByCart) {
                    $countRow = $kitchenItemCounts->get((int) $cart->id);
                    $cart->kitchen_items_count = (int) ($countRow->item_count ?? 0);
                    $cart->kitchen_items = ($kitchenItems->get((int) $cart->id) ?? collect())->values();

                    $orderGroup = $kitchenOrders->get((int) $cart->id);
                    $order = $orderGroup instanceof \Illuminate\Support\Collection ? $orderGroup->first() : null;
                    $cart->kitchen_order = $order;
                    $subCartGroup = $kitchenSubCartsByCart->get((int) $cart->id);
                    $subCart = $subCartGroup instanceof \Illuminate\Support\Collection ? $subCartGroup->sortByDesc('id')->first() : null;
                    $cart->kitchen_status = $subCart ? (string) $subCart->status : '';
                    return $cart;
                })
                ->values();
        }

        $kitchenItemsTotal = (int) $kitchenItemCounts->sum('item_count');
        if ($shouldFilterByOrderType) {
            $kitchenCarts = $kitchenCarts->filter(fn ($cart) => $orderTypeMatches($cart->order_type))->values();
        }
        $kitchenItemsTotal = (int) $kitchenCarts->sum('kitchen_items_count');

        $progressSubCarts = PosSubCart::query()
            ->whereIn('status', $progressStatuses)
            ->get();

        $progressSubCartIds = $progressSubCarts->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $progressCartIds = $progressSubCarts->pluck('cart_id')->map(fn ($id) => (int) $id)->values()->all();
        $progressSubCartsByCart = $progressSubCarts->groupBy('cart_id');

        $progressItemCounts = collect();
        if (!empty($progressSubCartIds)) {
            $progressItemCounts = PosCartItemsDetail::query()
                ->selectRaw('cart_id, COUNT(*) as item_count')
                ->whereIn('sub_cart_id', $progressSubCartIds)
                ->groupBy('cart_id')
                ->get()
                ->keyBy('cart_id');
        }

        $progressCarts = collect();
        if (!empty($progressCartIds)) {
            $progressItems = PosCartItemsDetail::query()
                ->whereIn('cart_id', $progressCartIds)
                ->whereIn('sub_cart_id', $progressSubCartIds)
                ->orderBy('id')
                ->get()
                ->groupBy('cart_id');

            $progressOrders = $loadOrdersGroupedByCartId($progressCartIds);

            $progressCarts = PosCart::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $progressCartIds)
                ->orderByDesc('id')
                ->get()
                ->map(function (PosCart $cart) use ($progressItemCounts, $progressItems, $progressOrders, $progressSubCartsByCart) {
                    $countRow = $progressItemCounts->get((int) $cart->id);
                    $cart->progress_items_count = (int) ($countRow->item_count ?? 0);
                    $cart->progress_items = ($progressItems->get((int) $cart->id) ?? collect())->values();

                    $orderGroup = $progressOrders->get((int) $cart->id);
                    $order = $orderGroup instanceof \Illuminate\Support\Collection ? $orderGroup->first() : null;
                    $cart->progress_order = $order;
                    $subCartGroup = $progressSubCartsByCart->get((int) $cart->id);
                    $subCart = $subCartGroup instanceof \Illuminate\Support\Collection ? $subCartGroup->sortByDesc('id')->first() : null;
                    $cart->progress_status = $subCart ? (string) $subCart->status : '';
                    return $cart;
                })
                ->values();
        }

        $progressItemsTotal = (int) $progressItemCounts->sum('item_count');
        if ($shouldFilterByOrderType) {
            $progressCarts = $progressCarts->filter(fn ($cart) => $orderTypeMatches($cart->order_type))->values();
        }
        $progressItemsTotal = (int) $progressCarts->sum('progress_items_count');

        if ($rangeStart || $rangeEnd) {
            $cartInDateRange = function ($cart) use ($rangeStart, $rangeEnd) {
                $date = $cart->updated_at ?? $cart->created_at ?? null;
                if (!$date) {
                    return true;
                }

                $date = $date instanceof Carbon
                    ? $date
                    : Carbon::parse($date, config('app.timezone'));

                if ($rangeStart && $date->lt($rangeStart)) {
                    return false;
                }
                if ($rangeEnd && $date->gt($rangeEnd)) {
                    return false;
                }
                return true;
            };

            $kitchenCarts = $kitchenCarts->filter($cartInDateRange)->values();
            $progressCarts = $progressCarts->filter($cartInDateRange)->values();
            $kitchenOrdersCount = $kitchenCarts->count();
            $progressOrdersCount = $progressCarts->count();
            $kitchenItemsTotal = (int) $kitchenCarts->sum('kitchen_items_count');
            $progressItemsTotal = (int) $progressCarts->sum('progress_items_count');
        }

        $existingOrderCartIds = $orders
            ->map(function (PosOrder $order) {
                $meta = is_array($order->meta) ? $order->meta : [];
                $cartId = $meta['cart_id'] ?? null;
                return (is_numeric($cartId) && (string) $cartId !== '') ? (int) $cartId : null;
            })
            ->filter(fn ($cartId) => !is_null($cartId))
            ->unique()
            ->values()
            ->all();

        $buildFallbackOrderFromCart = function (PosCart $cart, string $sourceStatus) {
            $linkedOrder = $cart->progress_order ?? $cart->kitchen_order ?? null;
            $linkedOrderId = $linkedOrder ? (int) ($linkedOrder->id ?? 0) : (int) ($cart->order_id ?? 0);

            $fallbackOrder = new \stdClass();
            $fallbackOrder->id = $linkedOrderId > 0 ? $linkedOrderId : null;
            $fallbackOrder->display_id = $linkedOrderId > 0 ? $linkedOrderId : (int) ($cart->id ?? 0);
            $fallbackOrder->token_no = $linkedOrder ? ($linkedOrder->token_no ?? null) : null;
            $fallbackOrder->order_type = (string) ($linkedOrder->order_type ?? $cart->order_type ?? 'Order');
            $fallbackOrder->customer_name = (string) ($linkedOrder->customer_name ?? $cart->customer_name ?? '');
            $fallbackOrder->customer = $linkedOrder->customer ?? null;
            $fallbackOrder->waiter_name = (string) ($linkedOrder->waiter_name ?? $cart->waiter_name ?? '');
            $fallbackOrder->table_name = (string) ($linkedOrder->table_name ?? $cart->table_no ?? '');
            $fallbackOrder->room_name = (string) ($linkedOrder->room_name ?? $cart->room_no ?? '');
            $fallbackOrder->status = (string) ($linkedOrder->status ?? $sourceStatus);
            $fallbackOrder->notes = (string) ($linkedOrder->notes ?? $cart->notes ?? '');
            $fallbackOrder->transactions = $linkedOrder && $linkedOrder->transactions
                ? $linkedOrder->transactions
                : collect();
            $fallbackOrder->created_at = $linkedOrder->created_at ?? $cart->created_at ?? null;
            $fallbackOrder->updated_at = $linkedOrder->updated_at ?? $cart->updated_at ?? null;
            $fallbackOrder->orderItems = collect(
                $cart->progress_items
                ?? $cart->kitchen_items
                ?? []
            );
            $fallbackOrder->cart_id = (int) ($cart->id ?? 0);
            $fallbackOrder->is_cart_fallback = $linkedOrderId <= 0;

            return $fallbackOrder;
        };

        $fallbackOrders = collect();

        foreach ($progressCarts as $cart) {
            $cartId = (int) ($cart->id ?? 0);
            if ($cartId > 0 && !in_array($cartId, $existingOrderCartIds, true)) {
                $fallbackOrder = $buildFallbackOrderFromCart($cart, 'Processing');
                if (!$shouldFilterByOrderType || $orderTypeMatches($fallbackOrder->order_type)) {
                    $fallbackOrders->push($fallbackOrder);
                    $existingOrderCartIds[] = $cartId;
                }
            }
        }

        foreach ($kitchenCarts as $cart) {
            $cartId = (int) ($cart->id ?? 0);
            if ($cartId > 0 && !in_array($cartId, $existingOrderCartIds, true)) {
                $fallbackOrder = $buildFallbackOrderFromCart($cart, 'Pending');
                if (!$shouldFilterByOrderType || $orderTypeMatches($fallbackOrder->order_type)) {
                    $fallbackOrders->push($fallbackOrder);
                    $existingOrderCartIds[] = $cartId;
                }
            }
        }

        $allOrders = collect($orders)
            ->concat($fallbackOrders)
            ->sortByDesc(function ($order) {
                $updatedAt = $order->updated_at ?? $order->created_at ?? null;

                if ($updatedAt instanceof Carbon) {
                    return $updatedAt->timestamp;
                }

                if ($updatedAt) {
                    try {
                        return Carbon::parse($updatedAt, config('app.timezone'))->timestamp;
                    } catch (\Throwable $exception) {
                        return 0;
                    }
                }

                return 0;
            })
            ->values();

        $data['list'] = $allOrders;
        $data['orders'] = $allOrders;
        $data['summary'] = $summary;
        $data['kitchenCarts'] = $kitchenCarts;
        $data['kitchenItemsTotal'] = $kitchenItemsTotal;
        $data['progressCarts'] = $progressCarts;
        $data['progressItemsTotal'] = $progressItemsTotal;
        $orderTypes = PosOrder::query()
            ->where('tenant_id', $tenantId)
            ->whereNotNull('order_type')
            ->pluck('order_type')
            ->map(fn ($type) => trim((string) $type))
            ->filter(fn ($type) => $type !== '')
            ->unique()
            ->sort()
            ->values();
        $data['orderTypes'] = $orderTypes;

        $data['filters'] = [
            'q' => $search,
            'status' => $status,
            'order_type' => $orderType,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'active_tab' => $activeTab,
        ];

       $data['statusOptions'] = [
            'Delivered',
            'Cancel'
            // 'Pending',
            // 'Preparing',
            // 'Served',
            // 'Complete',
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

        // For Table, build order items from the table cart (cart_id/sub_cart_id) so all sent-to-kitchen items are included.
        $cartRows = null;
        $metaToStore = $meta;
        $itemsCountForOrder = is_array($request->items) ? count($request->items) : 0;

        if ($orderType === 'Table' && $cartId && $tenantId) {
            $cart = PosCart::where('id', $cartId)
                ->where('tenant_id', $tenantId)
                ->where('status', 'active')
                ->first();

            if ($cart) {
                $cartRows = PosCartItemsDetail::where('cart_id', $cartId)->orderBy('id')->get();
                $itemsCountForOrder = $cartRows->count();

                $subCartIds = $cartRows
                    ->pluck('sub_cart_id')
                    ->filter(fn ($v) => !is_null($v) && (int) $v > 0)
                    ->map(fn ($v) => (int) $v)
                    ->unique()
                    ->values()
                    ->all();

                $metaArray = is_array($meta) ? $meta : [];
                $metaArray['cart_id'] = (int) $cartId;
                $metaArray['sub_cart_ids'] = $subCartIds;
                $metaArray['order_datetime'] = $cart->created_at;
                $metaToStore = $metaArray;
            }
        }else{
            $order_datetime = now();
        }

        $order = PosOrder::create([
            'tenant_id' => $tenantId,
            'order_type' => $orderType,
            'order_datetime' => $order_datetime,
            'customer_id' => $customerId,
            'customer_name' => $customerName ?: null,
            'waiter_name' => $request->waiter_name,
            'table_name' => $tableName ?: null,
            'room_name' => $request->room_name,
            'order_date' => $orderDateTime,
            'token_no' => $tokenNo,
            'order_id'=>$request->meta['cart_order_id'] ?? null,
            'items_count' => $itemsCountForOrder,
            'subtotal' => $request->subtotal,
            'tax' => $request->tax,
            'total' => $request->total,
            'status' => $request->input('status', 'Pending'),
            'notes' => $request->notes,
            'meta' => $metaToStore,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $items = [];

        if ($cartRows) {
            foreach ($cartRows as $row) {
                $items[] = [
                    'order_id' => $order->id,
                    'item_id' => $row->item_id,
                    'item_name' => $row->item_name,
                    'item_image' => $row->item_image ?? '',
                    'item_qty' => (int) ($row->item_qty ?? 0),
                    'item_price' => (float) ($row->item_price ?? 0),
                    'item_offer_price' => $row->item_offer_price !== null ? (float) $row->item_offer_price : null,
                    'variation_id' => $row->variation_id ? (int) $row->variation_id : null,
                    'variation_name' => !empty($row->variation_name) ? (string) $row->variation_name : null,
                    'variation_qty' => $row->variation_qty !== null ? (int) $row->variation_qty : null,
                    'variation_price' => $row->variation_price !== null ? (float) $row->variation_price : null,
                    'variation_offer_price' => $row->variation_offer_price !== null ? (float) $row->variation_offer_price : null,
                    'addons' => $row->addons ? json_encode($row->addons) : null,
                    'total' => $row->total !== null ? (float) $row->total : 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'updated_by_id' => $authUser->id,
                    'updated_by_name' => $authUser->name,
                    'updated_by_role_id' => $authUser->updated_by_role_id,
                ];
            }
        } else {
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
        }

        PosOrderItemDetail::insert($items);

        // For Take Away orders, move the POS cart into kitchen flow:
        // - create a sub-cart entry
        // - mark cart items as `inprogress`
        // - assign `sub_cart_id` on cart items
        $orderTypeKey = strtolower(trim((string) $orderType));
        if ($cartId && in_array($orderTypeKey, ['take away', 'takeaway', 'delivery'], true)) {
            $cart = PosCart::where('id', $cartId)
                ->where('tenant_id', $tenantId)
                ->first();

            if ($cart) {
                DB::transaction(function () use ($authUser, $cart) {
                    $subCart = PosSubCart::create([
                        'cart_id' => (int) $cart->id,
                        'status' => 'inprogress',
                        'updated_by_id' => $authUser->id,
                        'updated_by_name' => $authUser->name,
                        'updated_by_role_id' => $authUser->updated_by_role_id,
                    ]);

                    // Assign sub_cart_id to all items that don't have it yet.
                    PosCartItemsDetail::where('cart_id', $cart->id)
                        ->whereNull('sub_cart_id')
                        ->update([
                            'sub_cart_id' => (int) $subCart->id,
                            'updated_at' => now(),
                            'updated_by_id' => $authUser->id,
                            'updated_by_name' => $authUser->name,
                            'updated_by_role_id' => $authUser->updated_by_role_id,
                        ]);

                    // Mark pending/null items as inprogress for kitchen.
                    PosCartItemsDetail::where('cart_id', $cart->id)
                        ->where(function ($q) {
                            $q->whereNull('status')->orWhere('status', 'pending');
                        })
                        ->update([
                            'status' => 'inprogress',
                            'updated_at' => now(),
                            'updated_by_id' => $authUser->id,
                            'updated_by_name' => $authUser->name,
                            'updated_by_role_id' => $authUser->updated_by_role_id,
                        ]);
                });
            }
        }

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

        $order = PosOrder::with(['orderItems', 'transactions'])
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

        $transaction = null;
        if ($order->transactions && $order->transactions->isNotEmpty()) {
            $transaction = $order->transactions->sortByDesc('id')->first();
        }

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
                'transaction' => $transaction ? [
                    'discount' => (float) ($transaction->discount ?? 0),
                    'tips_amount' => (float) ($transaction->tips_amount ?? 0),
                    'pay_amount' => (float) ($transaction->pay_amount ?? 0),
                    'notes' => (string) ($transaction->notes ?? ''),
                    'paid_at' => $transaction->paid_at ? Carbon::parse($transaction->paid_at)->toIso8601String() : null,
                    'payment_status' => (string) ($transaction->payment_status ?? ''),
                ] : null,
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

        // Ensure Take Away orders create a kitchen sub-cart and mark items `inprogress`.
        $orderTypeKey = strtolower(trim((string) ($order->order_type ?? '')));
        if (in_array($orderTypeKey, ['take away', 'takeaway', 'delivery'], true)) {
            $meta = $order->meta;
            $cartIdRaw = is_array($meta) ? ($meta['cart_id'] ?? null) : null;
            $cartId = (is_numeric($cartIdRaw) && (string) $cartIdRaw !== '') ? (int) $cartIdRaw : null;

            if ($cartId) {
                $cart = PosCart::where('id', $cartId)
                    ->where('tenant_id', $tenantId)
                    ->first();

                if ($cart) {
                    DB::transaction(function () use ($authUser, $cart) {
                        $subCart = PosSubCart::where('cart_id', $cart->id)
                            ->orderByDesc('id')
                            ->first();

                        if (!$subCart) {
                            $subCart = PosSubCart::create([
                                'cart_id' => (int) $cart->id,
                                'status' => 'inprogress',
                                'updated_by_id' => $authUser->id,
                                'updated_by_name' => $authUser->name,
                                'updated_by_role_id' => $authUser->updated_by_role_id,
                            ]);
                        }

                        PosCartItemsDetail::where('cart_id', $cart->id)
                            ->whereNull('sub_cart_id')
                            ->update([
                                'sub_cart_id' => (int) $subCart->id,
                                'updated_at' => now(),
                                'updated_by_id' => $authUser->id,
                                'updated_by_name' => $authUser->name,
                                'updated_by_role_id' => $authUser->updated_by_role_id,
                            ]);

                        PosCartItemsDetail::where('cart_id', $cart->id)
                            ->where(function ($q) {
                                $q->whereNull('status')->orWhere('status', 'pending');
                            })
                            ->update([
                                'status' => 'inprogress',
                                'updated_at' => now(),
                                'updated_by_id' => $authUser->id,
                                'updated_by_name' => $authUser->name,
                                'updated_by_role_id' => $authUser->updated_by_role_id,
                            ]);
                    });
                }
            }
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
            // 'pending' => 'Pending',
            // 'preparing' => 'Preparing',
            // 'processing' => 'Processing',
            // 'served' => 'Served',
            // 'complete' => 'Complete',
            // 'completed' => 'Complete',
            'cancel' => 'Cancelled',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
        ];

        if (!array_key_exists($statusKey, $statusMap)) {
            return back()->with('error', 'Invalid status.');
        }

        $nextStatus = $statusMap[$statusKey];
        if ((string) $order->status === $nextStatus) {
            return back()->with('success', 'Order status is already ' . $nextStatus . '.');
        }

        if ($nextStatus === 'Delivered') {
            $meta = is_array($order->meta) ? $order->meta : [];
            $cartIdRaw = $meta['cart_id'] ?? null;
            $cartId = (is_numeric($cartIdRaw) && (string) $cartIdRaw !== '') ? (int) $cartIdRaw : null;

            if ($cartId) {
                PosCartItemsDetail::where('cart_id', $cartId)->delete();
                PosSubCart::where('cart_id', $cartId)->delete();
                PosCart::where('id', $cartId)
                    ->where('tenant_id', $tenantId)
                    ->delete();
            }
        }

        $order->status = $nextStatus;
        $order->updated_at = Carbon::now();
        $order->save();

        return back()->with('success', 'Order status updated to ' . $nextStatus . '.');
    }

    public function syncTableCartOrders($cartId)
    {
        $authUser = Auth::user();
        $tenant = $authUser ? $authUser->tenant : null;
        $tenantId = $tenant ? $tenant->id : null;

        $cartId = is_numeric($cartId) ? (int) $cartId : 0;
        if (!$tenantId || $cartId <= 0) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Invalid cart or tenant.',
            ], 422);
        }

        $existingOrder = PosOrder::query()
            ->where('tenant_id', $tenantId)
            ->orderByDesc('id')
            ->get()
            ->first(function (PosOrder $order) use ($cartId) {
                $meta = is_array($order->meta) ? $order->meta : [];
                $metaCartId = $meta['cart_id'] ?? null;
                return is_numeric($metaCartId) && (int) $metaCartId === $cartId;
            });

        if ($existingOrder) {
            return response()->json([
                'status' => 'success',
                'order_id' => (int) $existingOrder->id,
                'order_url' => url('admin/pos/order/' . (int) $existingOrder->id),
                'complete_url' => url('admin/pos/order/' . (int) $existingOrder->id . '/complete'),
                'created' => false,
            ]);
        }

        $cart = PosCart::query()
            ->with(['items', 'customer'])
            ->where('tenant_id', $tenantId)
            ->where('order_type', 'Table')
            ->find($cartId);

        if (!$cart) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Table cart not found.',
            ], 404);
        }

        $cartItems = $cart->items ?? collect();
        if (!($cartItems instanceof \Illuminate\Support\Collection) || $cartItems->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Cart has no items.',
            ], 422);
        }

        $nextToken = ((int) PosOrder::query()
            ->where('tenant_id', $tenantId)
            ->whereDate('order_date', Carbon::today()->toDateString())
            ->max('token_no')) + 1;

        $subCartIds = $cartItems
            ->pluck('sub_cart_id')
            ->filter(fn ($v) => !is_null($v) && (int) $v > 0)
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values()
            ->all();

        // Calculate subtotal
        $subtotal = (float) $cartItems->sum(function ($item) {
            if ($item->total !== null) {
                return (float) $item->total;
            }

            $qty = (int) ($item->item_qty ?? 0);
            $price = $item->item_offer_price !== null
                ? (float) $item->item_offer_price
                : (float) ($item->item_price ?? 0);

            return round($qty * $price, 2);
        });

        // 18% Tax Calculation

        $gstTax = getGstTax();

        $taxRate = 0;

        if (!empty($gstTax)) {
            $taxRate = $gstTax->percentage ?? 0;
        }

        $taxAmount = round(($subtotal * $taxRate) / 100, 2);
        $totalAmount = round($subtotal + $taxAmount, 2);

        $order = PosOrder::create([
            'tenant_id' => $tenantId,
            'order_type' => 'Table',
            'customer_id' => $cart->customer_id,
            'customer_name' => $cart->customer->name ?? null,
            'waiter_name' => null,
            'table_name' => $cart->table_no ?: null,
            'room_name' => null,
            'order_id' => $cart->order_id,
            'order_datetime' => $cart->created_at,
            'order_date' => $cart->created_at ?? Carbon::now(),
            'token_no' => $nextToken++,
            'items_count' => (int) $cartItems->count(),
            'subtotal' => $subtotal,
            'tax' => $taxAmount,
            'total' => $totalAmount,
            'status' => 'Pending',
            'notes' => null,
            'meta' => [
                'cart_id' => (int) $cart->id,
                'sub_cart_ids' => $subCartIds,
            ],
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $orderItems = [];
        foreach ($cartItems as $item) {
            $qty = (int) ($item->item_qty ?? 0);
            $price = (float) ($item->item_price ?? 0);
            $offerPrice = $item->item_offer_price !== null ? (float) $item->item_offer_price : null;

            $lineTotal = $item->total !== null
                ? (float) $item->total
                : round(($offerPrice ?: $price) * $qty, 2);

            $orderItems[] = [
                'order_id' => $order->id,
                'item_id' => $item->item_id,
                'item_name' => $item->item_name,
                'item_image' => $item->item_image ?? '',
                'item_qty' => $qty,
                'item_price' => $price,
                'item_offer_price' => $offerPrice,
                'variation_id' => $item->variation_id ? (int) $item->variation_id : null,
                'variation_name' => $item->variation_name ?: null,
                'variation_qty' => $item->variation_qty !== null ? (int) $item->variation_qty : null,
                'variation_price' => $item->variation_price !== null ? (float) $item->variation_price : null,
                'variation_offer_price' => $item->variation_offer_price !== null ? (float) $item->variation_offer_price : null,
                'addons' => $item->addons ? json_encode($item->addons) : null,
                'total' => $lineTotal,
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
            ];
        }

        if (!empty($orderItems)) {
            PosOrderItemDetail::insert($orderItems);
        }

        $cart->order_id = $order->order_id;
        $cart->updated_by_id = $authUser->id;
        $cart->updated_by_name = $authUser->name;
        $cart->updated_by_role_id = $authUser->updated_by_role_id;
        $cart->save();

        return response()->json([
            'status' => 'success',
            'order_id' => (int) $order->id,
            'order_url' => url('admin/pos/order/' . (int) $order->id),
            'complete_url' => url('admin/pos/order/' . (int) $order->id . '/complete'),
            'created' => true,
        ]);
    }

    function countOrder($startDate, $endDate) {

        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        $fromDate = $request->from_date ?? now();
        $toDate = $request->to_date ?? now();

        $items = CrItem::where('tenant_id', $tenantId)
        ->where('status', 'Active')
        ->orderBy('item_name', 'asc')
        ->select('id', 'item_name')
        ->get();

        $order = PosOrder::where('tenant_id', $tenantId)
        ->where('status', 'Delivered')
        ->whereBetween('order_date', [
            Carbon::parse($fromDate)->startOfDay(),
            Carbon::parse($toDate)->endOfDay()
        ])
        ->count();

        
        $sales = PosOrder::where('tenant_id', $tenantId)
        ->where('status', 'Delivered')
        ->whereBetween('order_date', [
            Carbon::parse($fromDate)->startOfDay(),
            Carbon::parse($toDate)->endOfDay()
        ])
        ->sum('total');

        $totalItemQty = PosOrderItemDetail::whereHas('order', function ($q) use ($tenantId, $fromDate, $toDate) {
            $q->where('tenant_id', $tenantId)
            ->where('status', 'Delivered')
            ->whereBetween('order_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ]);
        })->sum('item_qty');

        $totalReservation = CrTableReservation::where('tenant_id', $tenantId)
        ->where('status', 'Booked')
        ->whereBetween('reserve_datetime', [
            Carbon::parse($fromDate)->startOfDay(),
            Carbon::parse($toDate)->endOfDay()
        ])
        ->count();

        $averageValues = $totalItemQty ? round($sales / $totalItemQty, 2) : 0;


        $maxOrderItems = PosOrderItemDetail::select(
        'item_id',
        DB::raw('SUM(item_qty) as total_qty'),
        DB::raw('SUM(item_price) as total_price')
        )
        ->whereHas('order', function ($q) use ($tenantId, $fromDate, $toDate) {
            $q->where('tenant_id', $tenantId)
            ->where('status', 'Delivered')
            ->whereBetween('order_date', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay()
            ]);
        })
        ->whereHas('item') 
        ->with('item')
        ->groupBy('item_id')
        ->orderByDesc('total_qty')
        ->limit(5)
        ->get();
        
        return [
            'total_orders' => $order,
            'total_sales' => $sales,
            'average_value' => $averageValues,
            'total_reservation' => $totalReservation,
            'items' => $items,
            'max_order_items' => $maxOrderItems,
        ];
    }

    public function getRevenueData($startDate, $type)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $startDate = Carbon::parse($startDate);

        if ($type == 'weekly') {

            $start = $startDate->copy()->startOfWeek();
            $end   = $startDate->copy()->endOfWeek();

            $select = DB::raw('DAYOFWEEK(order_date) as group_key');

            $map = [
                2 => 'Mon', 3 => 'Tue', 4 => 'Wed',
                5 => 'Thu', 6 => 'Fri', 7 => 'Sat', 1 => 'Sun'
            ];

        } elseif ($type == 'monthly') {

            $start = $startDate->copy()->startOfMonth();
            $end   = $startDate->copy()->endOfMonth();

            $select = DB::raw('DAY(order_date) as group_key');

            $map = [];
            for ($i = 1; $i <= $start->daysInMonth; $i++) {
                $map[$i] = $i;
            }

        } else { // yearly

            $start = $startDate->copy()->startOfYear();
            $end   = $startDate->copy()->endOfYear();

            $select = DB::raw('MONTH(order_date) as group_key');

            $map = [
                1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',
                5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',
                9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'
            ];
        }

        $query = PosOrder::where('tenant_id', $tenantId)
            ->where('status', 'Delivered')
            ->whereBetween('order_date', [$start, $end])
            ->select(
                $select,
                DB::raw('SUM(total) as total_amount')
            )
            ->groupBy('group_key')
            ->pluck('total_amount', 'group_key');

        $labels = [];
        $finalData = [];

        foreach ($map as $key => $label) {
            $labels[] = $label;
            $finalData[] = $query[$key] ?? 0;
        }

        $totalRevenue = PosOrder::where('tenant_id', $tenantId)
            ->where('status', 'Delivered')
            ->whereBetween('order_date', [$start, $end])
            ->sum('total');

        return [
            'labels' => $labels,
            'data'   => $finalData,
            'total_revenue' => $totalRevenue,
        ];
    }


    public function export(Request $request)
    {
        return Excel::download(new OrderReportExport($request), 'orders.xlsx');
    }

     public function exportEarningReport(Request $request)
    {
        return Excel::download(new earningReportExport($request), 'earnings.xlsx');
    }

       public function exportSalesReport(Request $request)
    {
        return Excel::download(new SalesReportExport($request), 'sales.xlsx');
    }

       public function exportCustomerReport(Request $request)
    {
        return Excel::download(new CustomerReportExport($request), 'customers.xlsx');
    }

    /**************************** END ****************************/ 
}
