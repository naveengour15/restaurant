@extends('admin.layouts.app')

@section('content')
@php
    $tenant = request()->tenant; 
    $orders = $data['orders'] ?? collect();
    if (!($orders instanceof \Illuminate\Support\Collection)) {
        $orders = collect($orders);
    }

    $filters = $data['filters'] ?? ['q' => ''];
    $searchValue = (string) ($filters['q'] ?? '');
    $dateFrom = (string) ($filters['date_from'] ?? '');
    $dateTo = (string) ($filters['date_to'] ?? '');
    $activeTab = strtolower(trim((string) ($filters['active_tab'] ?? 'all')));
    $orderTypes = $data['orderTypes'] ?? collect();
    if (!($orderTypes instanceof \Illuminate\Support\Collection)) {
        $orderTypes = collect($orderTypes);
    }
    $orderTypeFilter = trim((string) ($filters['order_type'] ?? ''));
    if ($orderTypeFilter === '') {
        $orderTypeFilter = 'all';
    }
    if (!in_array($activeTab, ['all', 'kitchen', 'progress', 'delivered', 'cancelled'], true)) {
        $activeTab = 'all';
    }

    $normalizeStatus = static function ($status) {
        return strtolower(trim((string) $status));
    };

    $stringContains = static function (?string $haystack, string $needle): bool {
        $haystack = strtolower(trim((string) $haystack));
        $needle = strtolower(trim($needle));

        if ($needle === '') {
            return true;
        }

        return $haystack !== '' && str_contains($haystack, $needle);
    };

    $isPending = static function ($status) use ($normalizeStatus) {
        $status = $normalizeStatus($status);
        return in_array($status, ['pending', 'confirmed', 'new'], true);
    };

    $isProcessing = static function ($status) use ($normalizeStatus) {
        $status = $normalizeStatus($status);
        return in_array($status, ['processing', 'preparing', 'in progress', 'out for delivery'], true);
    };

    $isCompleted = static function ($status) use ($normalizeStatus) {
        $status = $normalizeStatus($status);
        return in_array($status, ['completed', 'complete', 'served', 'delivered', 'paid'], true);
    };

    $isCancelled = static function ($status) use ($normalizeStatus) {
        $status = $normalizeStatus($status);
        return str_contains($status, 'cancel') || $status === 'unpaid';
    };

    $confirmedCount = $orders->filter(fn ($order) => $normalizeStatus($order->status ?? '') === 'confirmed')->count();
    $pendingCount = $orders->filter(fn ($order) => $isPending($order->status ?? ''))->count();
    $processingCount = $orders->filter(fn ($order) => $isProcessing($order->status ?? ''))->count();
    $outForDeliveryCount = $orders->filter(fn ($order) => $normalizeStatus($order->status ?? '') === 'out for delivery')->count();
    $deliveredCount = $orders->filter(fn ($order) => in_array($normalizeStatus($order->status ?? ''), ['delivered', 'served'], true))->count();
    $cancelledCount = $orders->filter(fn ($order) => $isCancelled($order->status ?? ''))->count();

    $pendingOrders = $orders->filter(fn ($order) => $isPending($order->status ?? ''))->values();
    $processingOrders = $orders->filter(fn ($order) => $isProcessing($order->status ?? ''))->values();
    $completedOrders = $orders->filter(fn ($order) => $isCompleted($order->status ?? ''))->values();
    $cancelledOrders = $orders->filter(fn ($order) => $isCancelled($order->status ?? ''))->values();

    $kitchenCarts = $data['kitchenCarts'] ?? collect();
    if (!($kitchenCarts instanceof \Illuminate\Support\Collection)) {
        $kitchenCarts = collect($kitchenCarts);
    }
    $kitchenOrdersCount = $kitchenCarts->count();
    $kitchenItemsTotal = (int) ($data['kitchenItemsTotal'] ?? $kitchenCarts->sum('kitchen_items_count'));

    $progressCarts = $data['progressCarts'] ?? collect();
    if (!($progressCarts instanceof \Illuminate\Support\Collection)) {
        $progressCarts = collect($progressCarts);
    }
    $progressOrdersCount = $progressCarts->count();
    $progressItemsTotal = (int) ($data['progressItemsTotal'] ?? $progressCarts->sum('progress_items_count'));

    $statusBadgeClass = static function (string $status): string {
        $key = strtolower(trim($status));
        return match ($key) {
            'done', 'completed' => 'success',
            'start' => 'warning',
            'inprogress' => 'primary',
            'delayed' => 'danger',
            default => 'secondary',
        };
    };

    $orderMatchesSearch = static function ($order) use ($searchValue, $stringContains) {
        $needle = strtolower(trim($searchValue));
        if ($needle === '') {
            return true;
        }

        $fields = [
            $order->id ?? '',
            $order->token_no ?? '',
            $order->customer_name ?? '',
            $order->waiter_name ?? '',
            $order->table_name ?? '',
            $order->room_name ?? '',
            $order->order_type ?? '',
            $order->status ?? '',
        ];

        foreach ($fields as $field) {
            if ($stringContains((string) $field, $needle)) {
                return true;
            }
        }

        $items = $order->orderItems ?? collect();
        if (!($items instanceof \Illuminate\Support\Collection)) {
            $items = collect($items);
        }

        foreach ($items as $item) {
            if (
                $stringContains((string) ($item->item_name ?? ''), $needle) ||
                $stringContains((string) ($item->variation_name ?? ''), $needle)
            ) {
                return true;
            }
        }

        return false;
    };

    $cartMatchesSearch = static function ($cart, string $itemsKey, string $linkedOrderKey) use ($searchValue, $stringContains) {
        $needle = strtolower(trim($searchValue));
        if ($needle === '') {
            return true;
        }

        $linkedOrder = $cart->{$linkedOrderKey} ?? null;
        $tokenNo = $linkedOrder->token_no ?? null;

        $fields = [
            $cart->id ?? '',
            $cart->order_type ?? '',
            $cart->table_no ?? '',
            $cart->room_no ?? '',
            $cart->customer_name ?? '',
            $cart->waiter_name ?? '',
            $cart->progress_status ?? '',
            $cart->kitchen_status ?? '',
            $tokenNo ?? '',
        ];

        foreach ($fields as $field) {
            if ($stringContains((string) $field, $needle)) {
                return true;
            }
        }

        $items = $cart->{$itemsKey} ?? collect();
        if (!($items instanceof \Illuminate\Support\Collection)) {
            $items = collect($items);
        }

        foreach ($items as $item) {
            if (
                $stringContains((string) ($item->item_name ?? ''), $needle) ||
                $stringContains((string) ($item->variation_name ?? ''), $needle)
            ) {
                return true;
            }
        }

        return false;
    };

    $orders = $orders->filter(fn ($order) => $orderMatchesSearch($order))->values();
    $pendingOrders = $pendingOrders->filter(fn ($order) => $orderMatchesSearch($order))->values();
    $processingOrders = $processingOrders->filter(fn ($order) => $orderMatchesSearch($order))->values();
    $completedOrders = $completedOrders->filter(fn ($order) => $orderMatchesSearch($order))->values();
    $cancelledOrders = $cancelledOrders->filter(fn ($order) => $orderMatchesSearch($order))->values();

    $kitchenCarts = $kitchenCarts->filter(fn ($cart) => $cartMatchesSearch($cart, 'kitchen_items', 'kitchen_order'))->values();
    $progressCarts = $progressCarts->filter(fn ($cart) => $cartMatchesSearch($cart, 'progress_items', 'progress_order'))->values();
    $kitchenOrdersCount = $kitchenCarts->count();
    $progressOrdersCount = $progressCarts->count();
    $kitchenItemsTotal = (int) $kitchenCarts->sum('kitchen_items_count');
    $progressItemsTotal = (int) $progressCarts->sum('progress_items_count');
@endphp

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">
                    Orders
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2">
                        <i class="icon-refresh-ccw"></i>
                    </a>
                </h3>
            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <div class="daterangepick custom-date form-control w-auto d-flex align-items-center justify-content-between">
                    <i class="icon-calendar-fold text-dark fs-14 me-2"></i>
                    <span class="reportrange-picker"></span>
                </div>
                
                @if(strtolower($tenant->system_type) == "pos")
                  <a href="{{ route('admin.pos.index') }}" class="btn btn-primary d-inline-flex align-items-center">
                    <i class="icon-circle-plus me-1"></i>Add New
                  </a>
                @endif
            </div>
        </div>











        <div class="row orders-list-four">

            <div class="col-xxl-3 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">In Kitchen</span>
                                <h4 class="mb-0">{{ $kitchenOrdersCount }}</h4>
                            </div>
                            <div class="avatar bg-soft-primary fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-circle-arrow-out-down-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">In Progress</span>
                                <h4 class="mb-0">{{ $progressOrdersCount }}</h4>
                            </div>
                            <div class="avatar bg-soft-orange fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-loader"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">Completed</span>
                                <h4 class="mb-0">{{ $deliveredCount }}</h4>
                            </div>
                            <div class="avatar badge-soft-success fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-send"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <div class="col-xxl-3 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">Cancelled</span>
                                <h4 class="mb-0">{{ $cancelledCount }}</h4>
                            </div>
                            <div class="avatar bg-soft-danger fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-user-x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pb-4 mb-4 border-bottom">
            <ul class="nav nav-tabs nav-tabs-solid border-0" role="tablist">
                <li class="nav-item">
                    <a href="#order-tab1" class="nav-link {{ $activeTab === 'all' ? 'active' : '' }}" data-bs-toggle="tab" data-tab-key="all">All Orders ({{ $orders->count() }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab2" class="nav-link {{ $activeTab === 'kitchen' ? 'active' : '' }}" data-bs-toggle="tab" data-tab-key="kitchen">In Kitchen ({{ $kitchenOrdersCount }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab3" class="nav-link {{ $activeTab === 'progress' ? 'active' : '' }}" data-bs-toggle="tab" data-tab-key="progress">In Progress ({{ $progressOrdersCount }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab4" class="nav-link {{ $activeTab === 'delivered' ? 'active' : '' }}" data-bs-toggle="tab" data-tab-key="delivered">Completed ({{ $completedOrders->count() }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab5" class="nav-link {{ $activeTab === 'cancelled' ? 'active' : '' }}" data-bs-toggle="tab" data-tab-key="cancelled">Cancelled ({{ $cancelledOrders->count() }})</a>
                </li>
            </ul>

            <form method="GET" action="{{ route('admin.orders.index') }}" 
                id="ordersFilterForm">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="input-group input-group-flat w-auto">
                    <input type="text" class="form-control" id="searchInput" name="q"
                    value="{{ $searchValue }}" placeholder="Search">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div>
                    <div class="input-group input-group-flat w-auto">
                        <select class="form-select form-select-sm" id="orderTypeFilter" name="order_type" aria-label="Order type">
                            <option value="all" {{ strcasecmp($orderTypeFilter, 'all') === 0 ? 'selected' : '' }}>All Order Types</option>
                            @foreach ($orderTypes as $type)
                                <option value="{{ $type }}" {{ strcasecmp($orderTypeFilter, $type) === 0 ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <input type="hidden" name="date_from" value="{{ $dateFrom }}">
                <input type="hidden" name="date_to" value="{{ $dateTo }}">
                <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab }}">
            </form>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade {{ $activeTab === 'all' ? 'show active' : '' }}" id="order-tab1">
                <div class="row">
                    @forelse($orders as $order)
                        @include('admin.orders.partials.order-card', ['order' => $order])
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">No orders found.</div>
                            </div>
                        </div>
                    @endforelse
                </div>



   <!-- table start -->
                        {{-- <div class="table-responsive table-nowrap">
                            <table class="table mb-0 border datatable">
                                <thead>
                                    <tr>
                                        <th>Order</th>
            <th>Customer</th>
            <th>Token</th>
            <th>Time</th>
            <th>Items</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($orders as $order)
                                       
                                    @include('admin.orders.components.allorders', ['order' => $order])
                                     @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No orders found.</td>
                                        </tr>
                                        @endforelse
                                   
                                </tbody>
                            </table>
                        </div> --}}
                        <!-- table end -->

            </div>

            <div class="tab-pane fade {{ $activeTab === 'kitchen' ? 'show active' : '' }}" id="order-tab2">
                <div class="row">
                    @forelse($kitchenCarts as $cart)
                        @php
                            $cartId = (int) ($cart->id ?? 0);
                            $cartType = trim((string) ($cart->order_type ?? ''));
                            $cartTable = trim((string) ($cart->table_no ?? ''));
                            $cartItemsCount = (int) ($cart->kitchen_items_count ?? 0);
                            $cartUpdatedAt = $cart->updated_at instanceof \Illuminate\Support\Carbon
                                ? $cart->updated_at
                                : (!empty($cart->updated_at) ? \Illuminate\Support\Carbon::parse($cart->updated_at, config('app.timezone')) : null);
                            $cartTimeLabel = $cartUpdatedAt ? $cartUpdatedAt->timezone(config('app.timezone'))->format('h:i A') : '--:--';

                            $kitchenOrder = $cart->kitchen_order ?? null;
                            $kitchenOrderId = $kitchenOrder ? (int) $kitchenOrder->id : (int) ($cart->order_id ?? 0);
                            $tokenNumber = (int) ($kitchenOrder->token_no ?? 0);
                            $displayNumber = $tokenNumber > 0 ? str_pad((string) $tokenNumber, 2, '0', STR_PAD_LEFT) : str_pad((string) $cartId, 2, '0', STR_PAD_LEFT);
                            $kitchenStatus = trim((string) ($cart->kitchen_status ?? ''));
                            $kitchenStatusClass = $kitchenStatus !== '' ? $statusBadgeClass($kitchenStatus) : 'secondary';

                            $items = $cart->kitchen_items ?? collect();
                            if (!($items instanceof \Illuminate\Support\Collection)) {
                                $items = collect($items);
                            }

                            $paymentStatus = null;
                            if ($kitchenOrder && $kitchenOrder->transactions && $kitchenOrder->transactions->isNotEmpty()) {
                                $paymentStatus = $kitchenOrder->transactions->first()->payment_status ?? null;
                            }
                            $paymentStatus = $paymentStatus ?: 'unpaid';
                            $isBilled = strtolower((string) $paymentStatus) === 'paid';
                        @endphp
                        <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                            <div class="card flex-fill">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                            <div class="avatar avatar-lg bg-primary rounded-circle">
                                                <i class="icon-shopping-bag"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fs-14 fw-semibold">#{{ $displayNumber }}</h6>
                                                <p class="mb-0 d-flex align-items-center gap-2">
                                                    {{ $cartType !== '' ? $cartType : 'Order' }}
                                                    @if($cartTable !== '')
                                                        <span class="text-light">|</span> Table {{ $cartTable }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> {{ $cartTimeLabel }}</h6>
                                            @if($kitchenOrderId > 0)
                                                <div class="dropstart">
                                                    <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                        <i class="icon-ellipsis-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu p-3">
                                                        @if(strtolower((string) $paymentStatus) !== 'paid')
                                                            <li>
                                                                <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-pay-complete" data-url="{{ url('admin/pos/order/'.$kitchenOrderId) }}" data-complete-url="{{ url('admin/pos/order/'.$kitchenOrderId.'/complete') }}">
                                                                    <i class="icon-pointer me-2"></i>Pay & Complete
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-print-receipt" data-url="{{ url('admin/pos/order/'.$kitchenOrderId) }}">
                                                                <i class="icon-printer me-2"></i>Print Receipt
                                                            </a>
                                                        </li>
                                                        @if(strtolower((string) $kitchenStatus)!= 'delivered')
                                                        <li>
                                                            <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $kitchenOrderId]) }}">
                                                                @csrf
                                                                <input type="hidden" name="status" value="Delivered">
                                                                <button type="submit" class="dropdown-item rounded d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                                                    <i class="icon-check-check me-2"></i>Completed 
                                                                </button>
                                                            </form>
                                                        </li>
                                                        @endif
                                                       
                                                        <li>
                                                            <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $kitchenOrderId]) }}">
                                                                @csrf
                                                                <input type="hidden" name="status" value="Cancel">
                                                                <button type="submit" class="dropdown-item rounded d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                                                    <i class="icon-x me-2"></i>Cancel
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> {{ $tokenNumber > 0 ? $tokenNumber : '-' }}</p>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($kitchenStatus !== '')
                                                <span class="badge badge-soft-{{ $kitchenStatusClass }}">Kitchen Status: {{ strtoupper($kitchenStatus) }}</span>
                                            @endif
                                            {{-- <span class="badge badge-soft-primary">Items: {{ $cartItemsCount }}</span> --}}
                                        </div>
                                    </div>

                                    @php
                                        $firstItem = $items->first();
                                        $remainingItemsCount = max(0, $items->count() - 1);
                                        $cartRoom = trim((string) ($cart->room_no ?? ''));
                                        $cartCustomer = trim((string) ($cart->customer_name ?? ''));
                                        $cartWaiter = trim((string) ($cart->waiter_name ?? ''));
                                        $cartNotes = trim((string) ($cart->notes ?? ''));
                                        $kitchenDetailItems = $items->map(function ($item) {
                                            $itemName = trim((string) ($item->item_name ?? 'Item'));
                                            $itemQty = max(1, (int) ($item->item_qty ?? 1));

                                            $variationName = trim((string) ($item->variation_name ?? ''));
                                            $variationQty = (int) ($item->variation_qty ?? 0);

                                            $addons = $item->addons ?? null;
                                            if (is_string($addons) && $addons !== '') {
                                                $decodedAddons = json_decode($addons, true);
                                                $addons = is_array($decodedAddons) ? $decodedAddons : [];
                                            }
                                            if (!is_array($addons)) {
                                                $addons = [];
                                            }

                                            $addonParts = collect($addons)
                                                ->map(function ($addon) {
                                                    if (is_object($addon)) {
                                                        $addon = (array) $addon;
                                                    }
                                                    if (!is_array($addon)) {
                                                        return null;
                                                    }
                                                    $name = trim((string) ($addon['name'] ?? $addon['label'] ?? ''));
                                                    $qty = (int) ($addon['qty'] ?? 0);
                                                    if ($name === '') {
                                                        return null;
                                                    }
                                                    return $qty > 0 ? ($name . ' x' . $qty) : $name;
                                                })
                                                ->filter()
                                                ->values()
                                                ->all();

                                            return [
                                                'name' => $itemName,
                                                'qty' => $itemQty,
                                                'variation_name' => $variationName,
                                                'variation_qty' => $variationQty,
                                                'addons' => $addonParts,
                                            ];
                                        })->values()->all();
                                        $kitchenViewMeta = [
                                            'display' => "#{$displayNumber}",
                                            'orderId' => $kitchenOrderId,
                                            'type' => $cartType !== '' ? $cartType : 'Order',
                                            'status' => $kitchenStatus,
                                            'token' => $tokenNumber > 0 ? $tokenNumber : '',
                                            'time' => $cartTimeLabel,
                                            'table' => $cartTable,
                                            'room' => $cartRoom,
                                            'customer' => $cartCustomer,
                                            'waiter' => $cartWaiter,
                                            'notes' => $cartNotes,
                                        ];
                                    @endphp
                                    <div class="mb-3 pb-3 border-bottom">
                                        <div class="orders-list">
                                            @if($firstItem)
                                                @php
                                                    $itemName = trim((string) ($firstItem->item_name ?? 'Item'));
                                                    $itemQty = (int) ($firstItem->item_qty ?? 1);

                                                    $variationName = trim((string) ($firstItem->variation_name ?? ''));
                                                    $variationQty = (int) ($firstItem->variation_qty ?? 0);

                                                    $addons = $firstItem->addons ?? null;
                                                    if (is_string($addons) && $addons !== '') {
                                                        $decodedAddons = json_decode($addons, true);
                                                        $addons = is_array($decodedAddons) ? $decodedAddons : [];
                                                    }
                                                    if (!is_array($addons)) {
                                                        $addons = [];
                                                    }

                                                    $addonLabel = collect($addons)
                                                        ->map(function ($addon) {
                                                            if (is_object($addon)) {
                                                                $addon = (array) $addon;
                                                            }
                                                            if (!is_array($addon)) {
                                                                return null;
                                                            }

                                                            $name = trim((string) ($addon['name'] ?? ''));
                                                            $qty = (int) ($addon['qty'] ?? 0);
                                                            if ($name === '') {
                                                                return null;
                                                            }
                                                            return $qty > 0 ? ($name . ' x' . $qty) : $name;
                                                        })
                                                        ->filter()
                                                        ->values()
                                                        ->implode(', ');
                                                @endphp
                                                <div class="orders text-dark mb-3">
                                                    {{-- <p><span class="dot"></span>{{ $itemName }}</p> --}}
                                                    <p>{{ $itemName }}</p>
                                                    <span class="line"></span>
                                                    {{-- <p class="text-dark">x{{ $itemQty }}</p> --}}
                                                </div>

                                                @if($variationName !== '' || $addonLabel !== '')
                                                    <div class="bg-light rounded py-1 px-2 mb-3">
                                                        @if($variationName !== '')
                                                            <p class="mb-1 fw-medium d-flex align-items-center text-dark fs-12">
                                                                <i class="icon-box me-1"></i>
                                                                Variation : {{ $variationName }}@if($variationQty > 0) (x{{ $variationQty }})@endif
                                                            </p>
                                                        @endif
                                                        @if($addonLabel !== '')
                                                            <p class="mb-0 fw-medium d-flex align-items-center text-dark fs-12">
                                                                <i class="icon-circle-plus me-1"></i>
                                                                Addons : {{ $addonLabel }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                @endif
                                            @else
                                                <p class="mb-0 fs-13 text-muted">No items</p>
                                            @endif
                                        </div>
                                        @if($remainingItemsCount > 0)
                                            <div class="mt-2 d-flex justify-content-end">
                                                <a href="#" class="fs-13 fw-medium text-primary js-order-view-more"
                                                    data-order-items='@json($kitchenDetailItems, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'
                                                    data-order-meta='@json($kitchenViewMeta, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'
                                                >View More ({{ $remainingItemsCount }})</a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                        <p class="badge badge-soft-{{ $isBilled ? 'success' : 'warning' }} mb-0">{{ $isBilled ? 'Billed' : 'Unbilled' }}</p>
                                        <p class="mb-0"> {{ ucfirst((string) $paymentStatus) }} </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">No kitchen items.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="tab-pane fade {{ $activeTab === 'progress' ? 'show active' : '' }}" id="order-tab3">
                <div class="row">
                    @forelse($progressCarts as $cart)
                        @php
                            $cartId = (int) ($cart->id ?? 0);
                            $cartType = trim((string) ($cart->order_type ?? ''));
                            $cartTable = trim((string) ($cart->table_no ?? ''));
                            $itemsCount = (int) ($cart->progress_items_count ?? 0);

                            $cartUpdatedAt = $cart->updated_at instanceof \Illuminate\Support\Carbon
                                ? $cart->updated_at
                                : (!empty($cart->updated_at) ? \Illuminate\Support\Carbon::parse($cart->updated_at, config('app.timezone')) : null);
                            $cartTimeLabel = $cartUpdatedAt ? $cartUpdatedAt->timezone(config('app.timezone'))->format('h:i A') : '--:--';

                            $progressOrder = $cart->progress_order ?? null;
                            $progressOrderId = $progressOrder ? (int) $progressOrder->id : (int) ($cart->order_id ?? 0);
                            $tokenNumber = (int) ($progressOrder->token_no ?? 0);
                            $displayNumber = $tokenNumber > 0 ? str_pad((string) $tokenNumber, 2, '0', STR_PAD_LEFT) : str_pad((string) $cartId, 2, '0', STR_PAD_LEFT);
                            $progressStatus = trim((string) ($cart->progress_status ?? ''));
                            $progressStatusClass = $progressStatus !== '' ? $statusBadgeClass($progressStatus) : 'secondary';

                            $items = $cart->progress_items ?? collect();
                            if (!($items instanceof \Illuminate\Support\Collection)) {
                                $items = collect($items);
                            }

                            $paymentStatus = null;
                            if ($progressOrder && $progressOrder->transactions && $progressOrder->transactions->isNotEmpty()) {
                                $paymentStatus = $progressOrder->transactions->first()->payment_status ?? null;
                            }
                            $paymentStatus = $paymentStatus ?: 'unpaid';
                            $isBilled = strtolower((string) $paymentStatus) === 'paid';
                            $progressDetailItems = $items->map(function ($item) {
                                $itemName = trim((string) ($item->item_name ?? 'Item'));
                                $itemQty = max(1, (int) ($item->item_qty ?? 1));

                                $variationName = trim((string) ($item->variation_name ?? ''));
                                $variationQty = (int) ($item->variation_qty ?? 0);

                                $addons = $item->addons ?? null;
                                if (is_string($addons) && $addons !== '') {
                                    $decodedAddons = json_decode($addons, true);
                                    $addons = is_array($decodedAddons) ? $decodedAddons : [];
                                }
                                if (!is_array($addons)) {
                                    $addons = [];
                                }

                                $addonParts = collect($addons)
                                    ->map(function ($addon) {
                                        if (is_object($addon)) {
                                            $addon = (array) $addon;
                                        }
                                        if (!is_array($addon)) {
                                            return null;
                                        }
                                        $name = trim((string) ($addon['name'] ?? $addon['label'] ?? ''));
                                        $qty = (int) ($addon['qty'] ?? 0);
                                        if ($name === '') {
                                            return null;
                                        }
                                        return $qty > 0 ? ($name . ' x' . $qty) : $name;
                                    })
                                    ->filter()
                                    ->values()
                                    ->all();

                                return [
                                    'name' => $itemName,
                                    'qty' => $itemQty,
                                    'variation_name' => $variationName,
                                    'variation_qty' => $variationQty,
                                    'addons' => $addonParts,
                                ];
                            })->values()->all();
                            $progressViewMeta = [
                                'display' => "#{$displayNumber}",
                                'orderId' => $progressOrderId,
                                'type' => $cartType !== '' ? $cartType : 'Order',
                                'status' => $progressStatus,
                                'token' => $tokenNumber > 0 ? $tokenNumber : '',
                                'time' => $cartTimeLabel,
                                'table' => $cartTable,
                                'room' => '',
                                'customer' => trim((string) ($cart->customer_name ?? '')),
                                'waiter' => trim((string) ($cart->waiter_name ?? '')),
                                'notes' => trim((string) ($cart->notes ?? '')),
                            ];
                        @endphp
                        <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                            <div class="card flex-fill">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                            <div class="avatar avatar-lg bg-primary rounded-circle">
                                                <i class="icon-shopping-bag"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fs-14 fw-semibold">#{{ $displayNumber }}</h6>
                                                <p class="mb-0 d-flex align-items-center gap-2">
                                                    {{ $cartType !== '' ? $cartType : 'Order' }}
                                                    @if($cartTable !== '')
                                                        <span class="text-light">|</span> Table {{ $cartTable }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> {{ $cartTimeLabel }}</h6>
                                            @if($progressOrderId > 0)
                                                <div class="dropstart">
                                                    <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                        <i class="icon-ellipsis-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu p-3">
                                                        @if(strtolower((string) $paymentStatus) !== 'paid')
                                                            <li>
                                                                <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-pay-complete" data-url="{{ url('admin/pos/order/'.$progressOrderId) }}" data-complete-url="{{ url('admin/pos/order/'.$progressOrderId.'/complete') }}">
                                                                    <i class="icon-pointer me-2"></i>Pay & Complete
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-print-receipt" data-url="{{ url('admin/pos/order/'.$progressOrderId) }}">
                                                                <i class="icon-printer me-2"></i>Print Receipt
                                                            </a>
                                                        </li>
                                                        @if(strtolower((string) $progressStatus)!= 'delivered')
                                                       <li>
                                                           <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $progressOrderId]) }}">
                                                               @csrf
                                                                <input type="hidden" name="status" value="Delivered">
                                                                <button type="submit" class="dropdown-item rounded d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                                                    <i class="icon-check-check me-2"></i>Completed
                                                                </button>
                                                            </form>
                                                        </li>
                                                        @endif
                                                        @if(strtolower((string) $paymentStatus) !== 'paid')
                                                        <li>
                                                            <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $progressOrderId]) }}">
                                                                @csrf
                                                                <input type="hidden" name="status" value="Cancel">
                                                                <button type="submit" class="dropdown-item rounded d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                                                    <i class="icon-x me-2"></i>Cancel
                                                                </button>
                                                            </form>
                                                        </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            @endif

                                            @if(!empty($cartTable) && $progressOrderId == 0)
                                                <div class="dropstart">
                                                    <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                        <i class="icon-ellipsis-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu p-3">
                                                        @if(strtolower((string) $paymentStatus) !== 'paid')
                                                            <li>
                                                                <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-pay-complete" data-sync-url="{{ url('admin/syncTableCartOrders/'.$cartId) }}">
                                                                    <i class="icon-pointer me-2"></i>Pay & Complete 
                                                                </a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> {{ $tokenNumber > 0 ? $tokenNumber : '-' }}</p>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($progressStatus !== '')
                                                <span class="badge badge-soft-{{ $progressStatusClass }}">Kitchen Status: {{ strtoupper($progressStatus) }}</span>
                                            @endif
                                            <span class="badge badge-soft-primary">Items: {{ $itemsCount }}</span>
                                        </div>
                                    </div>

                                    @php
                                        $firstItem = $items->first();
                                        $remainingItemsCount = max(0, $items->count() - 1);
                                    @endphp
                                    <div class="mb-3 pb-3 border-bottom">
                                        <div class="orders-list">
                                            @if($firstItem)
                                                @php
                                                    $itemName = trim((string) ($firstItem->item_name ?? 'Item'));
                                                    $itemQty = (int) ($firstItem->item_qty ?? 1);

                                                    $variationName = trim((string) ($firstItem->variation_name ?? ''));
                                                    $variationQty = (int) ($firstItem->variation_qty ?? 0);

                                                    $addons = $firstItem->addons ?? null;
                                                    if (is_string($addons) && $addons !== '') {
                                                        $decodedAddons = json_decode($addons, true);
                                                        $addons = is_array($decodedAddons) ? $decodedAddons : [];
                                                    }
                                                    if (!is_array($addons)) {
                                                        $addons = [];
                                                    }

                                                    $addonLabel = collect($addons)
                                                        ->map(function ($addon) {
                                                            if (is_object($addon)) {
                                                                $addon = (array) $addon;
                                                            }
                                                            if (!is_array($addon)) {
                                                                return null;
                                                            }

                                                            $name = trim((string) ($addon['name'] ?? ''));
                                                            $qty = (int) ($addon['qty'] ?? 0);
                                                            if ($name === '') {
                                                                return null;
                                                            }
                                                            return $qty > 0 ? ($name . ' x' . $qty) : $name;
                                                        })
                                                        ->filter()
                                                        ->values()
                                                        ->implode(', ');
                                                @endphp
                                                <div class="orders text-dark mb-3">
                                                    {{-- <p><span class="dot"></span>{{ $itemName }}</p> --}}
                                                    <p>{{ $itemName }}</p>
                                                    <span class="line"></span>
                                                    {{-- <p class="text-dark">x{{ $itemQty }}</p> --}}
                                                </div>

                                                @if($variationName !== '' || $addonLabel !== '')
                                                    <div class="bg-light rounded py-1 px-2 mb-3">
                                                        @if($variationName !== '')
                                                            <p class="mb-1 fw-medium d-flex align-items-center text-dark fs-12">
                                                                <i class="icon-box me-1"></i>
                                                                Variation : {{ $variationName }}@if($variationQty > 0) (x{{ $variationQty }})@endif
                                                            </p>
                                                        @endif
                                                        @if($addonLabel !== '')
                                                            <p class="mb-0 fw-medium d-flex align-items-center text-dark fs-12">
                                                                <i class="icon-circle-plus me-1"></i>
                                                                Addons : {{ $addonLabel }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                @endif
                                            @else
                                                <p class="mb-0 fs-13 text-muted">No items</p>
                                            @endif
                                        </div>
                                        @if($remainingItemsCount > 0)
                                            <div class="mt-2 d-flex justify-content-end">
                                                <a href="#" class="fs-13 fw-medium text-primary js-order-view-more"
                                                    data-order-items='@json($progressDetailItems, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'
                                                    data-order-meta='@json($progressViewMeta, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'
                                                >View More ({{ $remainingItemsCount }})</a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                        <p class="badge badge-soft-{{ $isBilled ? 'success' : 'warning' }} mb-0">{{ $isBilled ? 'Billed' : 'Unbilled' }}</p>
                                        <p class="mb-0"> {{ ucfirst((string) $paymentStatus) }} </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">No in-progress items.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="tab-pane fade {{ $activeTab === 'delivered' ? 'show active' : '' }}" id="order-tab4">
                <div class="row">
                    @forelse($completedOrders as $order)
                        @include('admin.orders.partials.order-card', ['order' => $order])
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">No completed orders.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="tab-pane fade {{ $activeTab === 'cancelled' ? 'show active' : '' }}" id="order-tab5">
                <div class="row">
                    @forelse($cancelledOrders as $order)
                        @include('admin.orders.partials.order-card', ['order' => $order])
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">No cancelled orders.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print details modal -->
<div class="modal fade" id="print_reciept">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Print Reciept</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body"> 
                <!-- Item 1 -->
                <div class="mb-3 pb-3 border-bottom" id="pos-receipt-info-block">
                </div>

                <!-- Item 2 -->
                <div class="mb-3 pb-3 border-bottom" id="pos-receipt-items-block">
                </div>

                <!-- Item 3 -->
                <div class="mb-3 pb-3 border-bottom" id="pos-receipt-summary-block">
                </div>
                <h5 class="mb-0 d-flex align-items-center justify-content-between">Total <span>&#8377; </span></h5>
            </div>

            <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                {{-- <button type="button" id="pos-receipt-print-btn" class="btn btn-primary w-100 m-0">Print</button> --}}
                <a href="#" id="pos-receipt-print-link" class="btn btn-primary w-100 m-0" target="_blank" rel="noopener">Print</a>
            </div>
        </div>
    </div>
</div>

<!-- Kitchen order more details modal -->
<div class="modal fade" id="order_more_details_modal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Order Details</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 pb-3 border-bottom" id="order-more-info-block"></div>
                <div class="mb-3 pb-3 border-bottom" id="order-more-items-block"></div>
                <div class="mb-3" id="order-more-notes-block"></div>
            </div>
            <div class="modal-footer d-flex align-items-center justify-content-end flex-nowrap gap-2">
                <button type="button" class="btn btn-light m-0" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid order view more modal -->
<div class="modal fade" id="unpaid_order_view_more">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Order Details</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 pb-3 border-bottom" id="unpaid-order-info-block"></div>
                <div class="mb-3 pb-3 border-bottom" id="unpaid-order-items-block"></div>
                <div class="mb-3 pb-3 border-bottom" id="unpaid-order-summary-block"></div>
                <div id="unpaid-order-payment-block"></div>
            </div>
            <div class="modal-footer d-flex align-items-center justify-content-end flex-nowrap gap-2">
                <button type="button" class="btn btn-light m-0" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Pay & Complete Order modal -->
<div class="modal fade" id="pay_complete_order">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Pay & Complete Order</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body"> 
                <div class="p-3 border rounded mb-4">
                    <h3 class="text-center mb-0">Final Total : <span id="pos-pay-final-total">&#8377; 0.00</span></h3>
                </div>
                <!-- start row -->
                <div class="row g-4">
                    <div class="col-lg-6 border-end">
                        <!-- Item 1 -->
                        <div class="mb-3 pb-3 border-bottom">
                            <h5 class="mb-3 fs-16">Order Info</h5>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Order No <span id="pos-pay-order-no" class="fw-medium text-dark">-</span> </h6>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> No of Items <span id="pos-pay-items-count" class="fw-medium text-dark">0</span> </h6>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Order Type<span id="pos-pay-order-type" class="fw-medium text-dark">-</span> </h6>
                        </div>

                        <!-- Item 2 -->
                        <div class="mb-3 pb-3 border-bottom orders-list">
                            <h5 class="mb-3 fs-16">Ordered Menus</h5>
                            <div id="pos-pay-ordered-items">
                                <div class="text-muted fs-13">No items.</div>
                            </div>
                        </div>

                        <!-- Item 3 -->
                         @php
                         $gstTax =  getGstTax();

                            $taxName = null;
                            $taxPercentage = null;

                            if(!empty($gstTax))
                            {
                                $taxName = $gstTax->name;
                                $taxPercentage = $gstTax->percentage;
                            }

                        @endphp
                        <div>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total<span id="pos-pay-subtotal" class="fw-medium text-dark">&#8377; 0.00</span> </h6>
                           @if(!empty($gstTax))
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> {{$taxName}} ({{$taxPercentage}}%)<span id="pos-pay-tax" class="fw-medium text-dark"> &#8377; 0.00</span> </h6>
                            @endif
                            
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Total<span id="pos-pay-total" class="fw-medium text-dark"> &#8377; 0.00</span> </h6>
                        </div>

                    </div>
                    <!-- end cold -->
                    <div class="col-lg-6">
                        <div>
                            <h6 class="mb-3">Payment Type</h6>   
                            <ul class="nav nav-tabs nav-tabs-solid border-0 flex-nowrap mb-4" role="tablist">
                                <li class="nav-item w-100">                                             
                                    <a href="#order-tab6" class="nav-link active d-flex align-items-center justify-content-center w-100" data-bs-toggle="tab">&#8377;  Cash</a>
                                </li>
                                <li class="nav-item w-100">
                                    <a href="#order-tab7" class="nav-link d-flex align-items-center justify-content-center w-100" data-bs-toggle="tab"><i class="icon-credit-card me-1"></i>Card</a>
                                </li>
                                <li class="nav-item w-100">
                                    <a href="#order-tab8" class="nav-link d-flex align-items-center justify-content-center w-100" data-bs-toggle="tab"><i class="icon-scan-text me-1"></i>Scan</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- Item 1 -->
                                <div class="tab-pane show active" id="order-tab6">
                                    <div class="col-6">
                                        <label class="form-label">Discount</label>
                                        <input type="number" name="discount" min="0" class="form-control pos-pay-discount" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Tips</label>
                                        <input type="number" min="0"  class="form-control pos-pay-tips" name="tips_amount" value="0">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pay Amount</label>
                                        <input type="text" name="pay_amount" class="form-control pos-pay-amount"  readonly>
                                    </div>
                                    <div>
                                        <label class="form-label fw-semibold">Note</label>
                                        <textarea rows="4" class="form-control pos-pay-notes"></textarea>
                                    </div>
                                </div>
                                <!-- Item 2 -->
                                <div class="tab-pane" id="order-tab7">
                                    <div class="col-6">
                                        <label class="form-label">Discount</label>
                                        <input type="number" name="discount" min="0" class="form-control pos-pay-discount" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Tips</label>
                                        <input type="number" min="0" class="form-control pos-pay-tips" name="tips_amount" value="0">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pay Amount</label>
                                        <input type="text" name="pay_amount" class="form-control pos-pay-amount"  readonly>
                                    </div>
                                    <div class="mb-4 text-center p-4 border rounded d-flex align-items-center justify-content-center flex-column gap-2">
                                        <img src="{{ asset('adminAssests/img/icons/mobile-phone.svg') }}" alt="Mobile" class="img-fluid d-block custom-line-img-two">
                                        
                                        Tap or Swipe your card to pay
                                    </div>
                                    <div>
                                        <label class="form-label fw-semibold">Note</label>
                                        <textarea rows="4" class="form-control pos-pay-notes"></textarea>
                                    </div>
                                </div>
                                <!-- Item 3 -->
                                <div class="tab-pane" id="order-tab8">
                                   <div class="col-6">
                                        <label class="form-label">Discount</label>
                                        <input type="number" name="discount" min="0" class="form-control pos-pay-discount" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Tips</label>
                                        <input type="number" min="0" class="form-control pos-pay-tips" name="tips_amount" value="0">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pay Amount</label>
                                        <input type="text" name="pay_amount" class="form-control pos-pay-amount"  readonly>
                                    </div>
                                    <div class="mb-4 text-center p-4 border rounded d-flex align-items-center justify-content-center flex-column gap-2">
                                        <img src="{{ asset('adminAssests/img/icons/qr-img.svg') }}" alt="Mobile" class="img-fluid d-block custom-line-img-two">
                                        Scan with your UPI app to pay
                                    </div>
                                    <div>
                                        <label class="form-label fw-semibold">Note</label>
                                        <textarea rows="4" class="form-control pos-pay-notes"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>

            <div class="modal-footer d-flex align-items-center justify-content-end flex-nowrap gap-2">
                <button type="button" class="btn btn-light m-0" data-bs-dismiss="modal">Close</button>
                <button type="button" id="pos-pay-complete-btn" class="btn btn-primary m-0">Pay & Complete Order</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showAjaxMessage(type, message) {
    var cls = type === 'success' ? 'alert-success' : 'alert-danger';
    var $box = $('#ajax-message-box');

    if (!$box.length) {
        $('body').append(
            '<div id="ajax-message-box" style="position:fixed;bottom:20px;right:20px;z-index:2000;min-width:280px;max-width:420px;"></div>'
        );
        $box = $('#ajax-message-box');
    }

    var $alert = $(
        '<div class="alert ' + cls + ' alert-dismissible fade show shadow-sm mb-2" role="alert">' +
            $('<div/>').text(message).html() +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
        '</div>'
    );

    $box.html($alert);
    setTimeout(function () {
        $alert.alert('close');
    }, 2500);
}

@if (session('success'))
    showAjaxMessage('success', {!! json_encode(session('success')) !!});
@endif
@if (session('error'))
    showAjaxMessage('error', {!! json_encode(session('error')) !!});
@endif


    
(function () {
var $searchInput = $('#searchInput');
var $searchForm = $('#ordersFilterForm');
var $activeTabInput = $('#activeTabInput');
var $orderTypeFilter = $('#orderTypeFilter');
var debounceTimer = null;

$searchInput.on('input', function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(function () {
        $searchForm.trigger('submit');
    }, 400);
});
 
 if ($orderTypeFilter.length) {
     $orderTypeFilter.on('change', function () {
         $searchForm.trigger('submit');
     });
 }

$('[data-bs-toggle="tab"][data-tab-key]').on('shown.bs.tab', function () {
    var tabKey = $(this).data('tab-key') || 'all';
    if ($activeTabInput.length) {
        $activeTabInput.val(tabKey);
    }
});
})();


$(function () {
    const $picker = $('.daterangepick');
    if (!$picker.length || !window.moment) {
        return;
    }

    const $form = $('#ordersFilterForm');
    const $from = $form.find('input[name="date_from"]');
    const $to = $form.find('input[name="date_to"]');

    const today = moment(); // ✅ today date

    const initialFrom = $from.val() ? moment($from.val(), 'YYYY-MM-DD') : today;
    const initialTo = $to.val() ? moment($to.val(), 'YYYY-MM-DD') : today;

    const pickerInstance = $picker.data('daterangepicker');

    function updateLabel(start, end) {
        $picker.find('.reportrange-picker')
            .text(`${start.format('D MMM YY')} - ${end.format('D MMM YY')}`);
    }

    if (pickerInstance) {
        pickerInstance.setStartDate(initialFrom);
        pickerInstance.setEndDate(initialTo);

        // ✅ also update hidden inputs on load
        $from.val(initialFrom.format('YYYY-MM-DD'));
        $to.val(initialTo.format('YYYY-MM-DD'));

        updateLabel(initialFrom, initialTo);
    }

    $picker.on('apply.daterangepicker', function (ev, picker) {
        $from.val(picker.startDate.format('YYYY-MM-DD'));
        $to.val(picker.endDate.format('YYYY-MM-DD'));
        updateLabel(picker.startDate, picker.endDate);
        $form.trigger('submit');
    });

    $picker.on('cancel.daterangepicker', function () {
        $from.val('');
        $to.val('');
        $form.trigger('submit');
    });
});

let orderReceiptData = null;
const receiptModalEl = document.getElementById('print_reciept');
const unpaidOrderModalEl = document.getElementById('unpaid_order_view_more');
const orderMoreModalEl = document.getElementById('order_more_details_modal');
let unpaidOrderData = null;
const payCompleteModalEl = document.getElementById('pay_complete_order');
let payCompleteData = null;
const receiptCurrencySymbol = '₹';
const receiptPrintBaseUrl = "{{ url('admin/order-print/pdf') }}";
const receiptInvoiceBaseUrl = "{{ url('admin/order-invoice/pdf') }}";

function escapeHtml(value) {
    if (value === null || value === undefined) return '';
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatMoneyPlain(value) {
    const num = Number(value || 0);
    return `${receiptCurrencySymbol} ${num.toFixed(2)}`;
}

/* function formatReceiptDateTime(value) {
    if (!value) return '-';
    const date = value instanceof Date ? value : new Date(value);
    if (Number.isNaN(date.getTime())) return '-';
    return date.toLocaleString();
} */


function formatReceiptDateTime(value) {
    if (!value) return '-';

    const date = value instanceof Date ? value : new Date(value);
    if (Number.isNaN(date.getTime())) return '-';

    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();

    let hours = date.getHours();
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');

    const ampm = hours >= 12 ? 'AM' : 'PM'; 
    const ampmFixed = hours >= 12 ? 'PM' : 'AM';

    hours = hours % 12 || 12;
    hours = String(hours).padStart(2, '0');

    return `${day}-${month}-${year}, ${hours}:${minutes}:${seconds} ${ampmFixed}`;
}

function buildReceiptDataFromOrder(order) {
    const orderId = order.id ?? order.order_id ?? order.orderId ?? null;
    const items = Array.isArray(order.items) ? order.items : [];
    const mappedItems = items.map((item) => {
        const qty = Number(item.item_qty || 0);
        const unit = Number(item.offer_price || 0) > 0 ? Number(item.offer_price) : Number(item.price || 0);
        const lineTotal = Number(item.line_total ?? (unit * qty));
        const variation = item.variation_name ? `${item.variation_name}${item.variation_qty ? ` (x${item.variation_qty})` : ''}` : '';
        const addons = Array.isArray(item.addons) ? item.addons : [];
        const addonLabel = addons.map((addon) => {
            const name = addon.name || addon.label || '';
            const addonQty = Number(addon.qty || 0);
            return name ? `${name}${addonQty ? ` x${addonQty}` : ''}` : '';
        }).filter(Boolean).join(', ');

        return {
            name: item.item_name || 'Item',
            qty,
            unit,
            lineTotal,
            variation,
            addons: addonLabel,
        };
    });

    const transaction = order.transaction || null;

    return {
        datetime: order.order_date || order.created_at || new Date(),
        orderId,
        orderType: order.order_type || '-',
        itemsCount: Number(order.items_count || mappedItems.length || 0),
        items: mappedItems,
        subtotal: Number(order.subtotal || 0),
        tax: Number(order.tax || 0),
        total: Number(order.total || 0),
        discount: Number(transaction?.discount || 0),
        tips: Number(transaction?.tips_amount || 0),
        payAmount: Number(transaction?.pay_amount || 0),
        notes: transaction?.notes || '',
        paidAt: transaction?.paid_at || null,
    };
}

function buildUnpaidOrderDataFromOrder(order) {
    const items = Array.isArray(order.items) ? order.items : [];
    const mappedItems = items.map((item) => {
        const qty = Number(item.item_qty || 0);
        const unit = Number(item.offer_price || 0) > 0 ? Number(item.offer_price) : Number(item.price || 0);
        const lineTotal = Number(item.line_total ?? (unit * qty));
        const variation = item.variation_name ? `${item.variation_name}${item.variation_qty ? ` (x${item.variation_qty})` : ''}` : '';
        const addons = Array.isArray(item.addons) ? item.addons : [];
        const addonLabel = addons.map((addon) => {
            const name = addon.name || addon.label || '';
            const addonQty = Number(addon.qty || 0);
            return name ? `${name}${addonQty ? ` x${addonQty}` : ''}` : '';
        }).filter(Boolean).join(', ');

        return {
            name: item.item_name || 'Item',
            qty,
            unit,
            lineTotal,
            variation,
            addons: addonLabel,
        };
    });

    const transaction = order.transaction || (Array.isArray(order.transactions) ? order.transactions[0] : null);

    return {
        datetime: order.order_date || order.created_at || new Date(),
        orderId: order.id,
        tokenNo: order.token_no || '',
        orderType: order.order_type || '-',
        status: order.status || '-',
        customer: order.customer_name || '-',
        waiter: order.waiter_name || '-',
        table: order.table_name || order.table_no || '-',
        room: order.room_name || order.room_no || '-',
        itemsCount: Number(order.items_count || mappedItems.length || 0),
        items: mappedItems,
        subtotal: Number(order.subtotal || 0),
        tax: Number(order.tax || 0),
        total: Number(order.total || 0),
        discount: Number(transaction?.discount || 0),
        tips: Number(transaction?.tips_amount || 0),
        payAmount: Number(transaction?.pay_amount || 0),
        paymentStatus: String(transaction?.payment_status || 'unpaid'),
        notes: transaction?.notes || '',
        paidAt: transaction?.paid_at || null,
    };
}

function populateUnpaidOrderModal(data) {
    if (!unpaidOrderModalEl || !data) return;

    const infoBlock = unpaidOrderModalEl.querySelector('#unpaid-order-info-block');
    /* if (infoBlock) {
        const paidAtLabel = data.paidAt ? formatReceiptDateTime(data.paidAt) : '';
        const notesLabel = data.notes ? escapeHtml(data.notes) : '';
        infoBlock.innerHTML = `
            <h5 class="mb-3 fs-16">Order Info</h5>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Date &amp; Time <span class="fw-medium text-dark">${escapeHtml(formatReceiptDateTime(data.datetime))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Order No <span class="fw-medium text-dark">${data.orderId ? `#${escapeHtml(data.orderId)}` : '-'}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Token No <span class="fw-medium text-dark">${data.tokenNo ? escapeHtml(String(data.tokenNo)) : '-'}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Order Type <span class="fw-medium text-dark">${escapeHtml(data.orderType || '-')}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Status <span class="fw-medium text-dark">${escapeHtml(String(data.status || '-'))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Customer <span class="fw-medium text-dark">${escapeHtml(String(data.customer || '-'))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Waiter <span class="fw-medium text-dark">${escapeHtml(String(data.waiter || '-'))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Table <span class="fw-medium text-dark">${escapeHtml(String(data.table || '-'))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${paidAtLabel || notesLabel ? 'mb-3' : 'mb-0'}">Room <span class="fw-medium text-dark">${escapeHtml(String(data.room || '-'))}</span></h6>
            ${paidAtLabel ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${notesLabel ? 'mb-3' : 'mb-0'}">Paid At <span class="fw-medium text-dark">${escapeHtml(paidAtLabel)}</span></h6>` : ''}
            ${notesLabel ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Notes <span class="fw-medium text-dark">${notesLabel}</span></h6>` : ''}
        `;
    } */

    const itemsBlock = unpaidOrderModalEl.querySelector('#unpaid-order-items-block');
    if (itemsBlock) {
        if (!data.items || !data.items.length) {
            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="text-center text-muted py-2">No items.</div>
            `;
        } else {
            const linesHtml = data.items.map((item, idx) => {
                const detailParts = [];
                if (item.variation) detailParts.push(`Variation: ${escapeHtml(item.variation)}`);
                if (item.addons) detailParts.push(`Addons: ${escapeHtml(item.addons)}`);
                const detail = detailParts.length ? `<div class="fs-12 text-muted">${detailParts.join(' • ')}</div>` : '';
                return `
                    <div class="d-flex align-items-start justify-content-between gap-2 ${idx === data.items.length - 1 ? '' : 'pb-2 border-bottom'}">
                        <div class="flex-grow-1">
                            <div class="fs-14 fw-normal">${escapeHtml(item.name)} &times;${item.qty}</div>
                            ${detail}
                        </div>
                        <div class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(item.lineTotal))}</div>
                    </div>
                `;
            }).join('');
            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="d-flex flex-column gap-2">${linesHtml}</div>
            `;
        }
    }

    const summaryBlock = unpaidOrderModalEl.querySelector('#unpaid-order-summary-block');
    if (summaryBlock) {
        const hasDiscount = Number(data.discount || 0) > 0;
        const hasTips = Number(data.tips || 0) > 0;
        const hasPayAmount = Number(data.payAmount || 0) > 0;

        summaryBlock.innerHTML = `
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.subtotal))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasDiscount || hasTips || hasPayAmount ? 'mb-3' : 'mb-0'}">Tax <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.tax))}</span></h6>
            ${hasDiscount ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasTips || hasPayAmount ? 'mb-3' : 'mb-0'}">Discount <span class="fw-medium text-dark">- ${escapeHtml(formatMoneyPlain(data.discount))}</span></h6>` : ''}
            ${hasTips ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasPayAmount ? 'mb-3' : 'mb-0'}">Tips <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.tips))}</span></h6>` : ''}
            ${hasPayAmount ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Paid Amount <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.payAmount))}</span></h6>` : ''}
        `;
    }

    const paymentBlock = unpaidOrderModalEl.querySelector('#unpaid-order-payment-block');
    if (paymentBlock) {
        const status = String(data.paymentStatus || 'unpaid').toLowerCase();
        const badgeClass = status === 'paid' ? 'success' : 'warning';
        paymentBlock.innerHTML = `
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0 d-flex align-items-center">Total</h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-soft-${badgeClass}">${escapeHtml(status)}</span>
                    <span class="fw-semibold text-dark">${escapeHtml(formatMoneyPlain(data.total))}</span>
                </div>
            </div>
        `;
    }
}

function populateReceiptModalFromOrder(data) {
    if (!receiptModalEl || !data) return;

    const printLink = receiptModalEl.querySelector('#pos-receipt-print-link');
    if (printLink) {
        if (data.orderId) {
            printLink.href = `${receiptPrintBaseUrl}/${encodeURIComponent(data.orderId)}`;
            printLink.classList.remove('disabled');
        } else {
            printLink.href = '#';
            printLink.classList.add('disabled');
        }
    }

    const invoiceLink = receiptModalEl.querySelector('#pos-receipt-invoice-link');
    if (invoiceLink) {
        if (data.orderId) {
            invoiceLink.href = `${receiptInvoiceBaseUrl}/${encodeURIComponent(data.orderId)}`;
            invoiceLink.classList.remove('disabled');
        } else {
            invoiceLink.href = '#';
            invoiceLink.classList.add('disabled');
        }
    }

    const infoBlock = receiptModalEl.querySelector('#pos-receipt-info-block');
    if (infoBlock) {
        const paidAtLabel = data.paidAt ? formatReceiptDateTime(data.paidAt) : '';
        const notesLabel = data.notes ? escapeHtml(data.notes) : '';
        infoBlock.innerHTML = `
            <h5 class="mb-3 fs-16">Order Info</h5>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Date &amp; Time <span id="pos-receipt-datetime" class="fw-medium text-dark">${escapeHtml(formatReceiptDateTime(data.datetime))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Order No <span id="pos-receipt-order-no" class="fw-medium text-dark">${data.orderId ? `#${escapeHtml(data.orderId)}` : '-'}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">No of Items <span id="pos-receipt-items-count" class="fw-medium text-dark">${escapeHtml(String(data.itemsCount || 0))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${paidAtLabel || notesLabel ? 'mb-3' : 'mb-0'}">Order Type <span id="pos-receipt-order-type" class="fw-medium text-dark">${escapeHtml(data.orderType || '-')}</span></h6>
            ${paidAtLabel ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${notesLabel ? 'mb-3' : 'mb-0'}">Paid At <span class="fw-medium text-dark">${escapeHtml(paidAtLabel)}</span></h6>` : ''}
            ${notesLabel ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Notes <span class="fw-medium text-dark">${notesLabel}</span></h6>` : ''}
        `;
    }

    const itemsBlock = receiptModalEl.querySelector('#pos-receipt-items-block');
    if (itemsBlock) {
        if (!data.items || !data.items.length) {
            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="text-center text-muted py-2">No items.</div>
            `;
        } else {
            const linesHtml = data.items.map((item, idx) => {
                const detailParts = [];
                if (item.variation) detailParts.push(`Variation: ${escapeHtml(item.variation)}`);
                if (item.addons) detailParts.push(`Addons: ${escapeHtml(item.addons)}`);
                const detail = detailParts.length ? `<div class="fs-12 text-muted">${detailParts.join(' • ')}</div>` : '';
                return `
                    <div class="d-flex align-items-start justify-content-between gap-2 ${idx === data.items.length - 1 ? '' : 'pb-2 border-bottom'}">
                        <div class="flex-grow-1">
                            <div class="fs-14 fw-normal">${escapeHtml(item.name)} &times;${item.qty}</div>
                            ${detail}
                        </div>
                        <div class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(item.lineTotal))}</div>
                    </div>
                `;
            }).join('');
            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="d-flex flex-column gap-2">${linesHtml}</div>
            `;
        }
    }

    const summaryBlock = receiptModalEl.querySelector('#pos-receipt-summary-block');
    if (summaryBlock) {
        const hasDiscount = Number(data.discount || 0) > 0;
        const hasTips = Number(data.tips || 0) > 0;
        const hasPayAmount = Number(data.payAmount || 0) > 0;

        summaryBlock.innerHTML = `
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.subtotal))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasDiscount || hasTips || hasPayAmount ? 'mb-3' : 'mb-0'}">Tax <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.tax))}</span></h6>
            ${hasDiscount ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasTips || hasPayAmount ? 'mb-3' : 'mb-0'}">Discount <span class="fw-medium text-dark">- ${escapeHtml(formatMoneyPlain(data.discount))}</span></h6>` : ''}
            ${hasTips ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasPayAmount ? 'mb-3' : 'mb-0'}">Tips <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.tips))}</span></h6>` : ''}
            ${hasPayAmount ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Paid Amount <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.payAmount))}</span></h6>` : ''}
        `;
    }

    const totalSpan = receiptModalEl.querySelector('.modal-body h5.mb-0 span');
    if (totalSpan) totalSpan.textContent = formatMoneyPlain(data.total);
}

function populateOrderMoreModal(info, items) {
    if (!orderMoreModalEl) return;

    const infoBlock = orderMoreModalEl.querySelector('#order-more-info-block');
    if (infoBlock) {
        const displayLabel = info.display || (info.orderId ? `#${info.orderId}` : '-');
        const locationLabel = [info.table, info.room].filter(Boolean).join(' / ') || '-';
        const contactLabel = [info.customer, info.waiter].filter(Boolean).join(' / ') || '-';
        const updatedLabel = info.time || '-';

        infoBlock.innerHTML = `
            <h5 class="mb-3 fs-16">Order Info</h5>
            <div class="row g-2">
                <div class="col-6">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Order <span class="fw-medium text-dark">${escapeHtml(displayLabel)}</span></h6>
                </div>
                <div class="col-6">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Status <span class="fw-medium text-dark">${escapeHtml(info.status || '-')}</span></h6>
                </div>
                <div class="col-6">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Type <span class="fw-medium text-dark">${escapeHtml(info.type || '-')}</span></h6>
                </div>
                <div class="col-6">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Token <span class="fw-medium text-dark">${escapeHtml(info.token || '-')}</span></h6>
                </div>
                <div class="col-6">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Location <span class="fw-medium text-dark">${escapeHtml(locationLabel)}</span></h6>
                </div>
                <div class="col-6">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Contacts <span class="fw-medium text-dark">${escapeHtml(contactLabel)}</span></h6>
                </div>
                <div class="col-12">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Updated <span class="fw-medium text-dark">${escapeHtml(updatedLabel)}</span></h6>
                </div>
            </div>
        `;
    }

    const itemsBlock = orderMoreModalEl.querySelector('#order-more-items-block');
    if (itemsBlock) {
        if (!Array.isArray(items) || !items.length) {
            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="text-center text-muted py-2">No items.</div>
            `;
        } else {
            const linesHtml = items.map((item, idx) => {
                const variationName = String(item.variation_name || '').trim();
                const detailParts = [];
                if (variationName) {
                    const variationQty = Number(item.variation_qty || 0);
                    detailParts.push(`Variation: ${escapeHtml(variationName)}${variationQty > 0 ? ` (x${variationQty})` : ''}`);
                }
                if (Array.isArray(item.addons) && item.addons.length) {
                    detailParts.push(`Addons: ${escapeHtml(item.addons.join(', '))}`);
                }
                const detailHtml = detailParts.length ? `<div class="fs-12 text-muted">${detailParts.join(' • ')}</div>` : '';
                return `
                    <div class="d-flex align-items-start justify-content-between gap-2 ${idx === items.length - 1 ? '' : 'pb-2 border-bottom'}">
                        <div class="flex-grow-1">
                            <div class="fs-14 fw-normal">${escapeHtml(item.name || 'Item')}</div>
                            ${detailHtml}
                        </div>
                    </div>
                `;
            }).join('');
            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="d-flex flex-column gap-2">${linesHtml}</div>
            `;
        }
    }

    const notesBlock = orderMoreModalEl.querySelector('#order-more-notes-block');
    if (notesBlock) {
        if (info.notes) {
            notesBlock.innerHTML = `
                <div class="bg-light rounded py-2 px-3">
                    <p class="mb-0 fs-13 text-dark"><strong>Notes:</strong> ${escapeHtml(info.notes)}</p>
                </div>
            `;
        } else {
            notesBlock.innerHTML = '';
        }
    }
}

function openUnpaidOrderModal(orderUrl) {
    if (!orderUrl || !unpaidOrderModalEl) return;

    fetch(orderUrl, { headers: { 'Accept': 'application/json' } })
        .then((resp) => resp.json())
        .then((payload) => {
            if (!payload || payload.status !== 'success' || !payload.order) {
                alert(payload && payload.msg ? payload.msg : 'Unable to load order details.');
                return;
            }
            unpaidOrderData = buildUnpaidOrderDataFromOrder(payload.order);
            populateUnpaidOrderModal(unpaidOrderData);
            if (unpaidOrderModalEl && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(unpaidOrderModalEl).show();
            }
        })
        .catch(() => {
            alert('Unable to load order details.');
        });
}

function openReceiptPrintWindow(data) {
    if (!data || !receiptModalEl) return;
    const printWindow = window.open('', '_blank', 'width=900,height=700');
    if (!printWindow) return;

    const bodyHtml = receiptModalEl.querySelector('.modal-body')?.innerHTML || '';
    printWindow.document.open();
    printWindow.document.write(`
        <html>
        <head>
            <title>Receipt</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 24px; }
                h5, h6 { margin: 0 0 10px; }
                .border-bottom { border-bottom: 1px solid #e5e5e5; }
                .text-muted { color: #6c757d; }
                .fw-medium { font-weight: 600; }
                .fw-normal { font-weight: 400; }
                .text-dark { color: #111; }
                .fs-12 { font-size: 12px; }
                .fs-14 { font-size: 14px; }
                .fs-16 { font-size: 16px; }
                .d-flex { display: flex; }
                .align-items-start { align-items: flex-start; }
                .justify-content-between { justify-content: space-between; }
                .gap-2 { gap: 8px; }
                .pb-2 { padding-bottom: 8px; }
                .mb-3 { margin-bottom: 12px; }
            </style>
        </head>
        <body>
            ${bodyHtml}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.onload = function () {
        printWindow.print();
        printWindow.close();
    };
}

function buildPayCompleteDataFromOrder(order) {
    const items = Array.isArray(order.items) ? order.items : [];
    const mappedItems = items.map((item) => {
        const qty = Math.max(1, Number(item.item_qty || 0));
        const unit = Number(item.offer_price || 0) > 0 ? Number(item.offer_price) : Number(item.price || 0);
        const lineTotal = Number(item.line_total ?? (unit * qty));

        const variationName = String(item.variation_name || '').trim();
        const variationQty = Number(item.variation_qty || 0);
        const variationPrice = item.variation_price !== null ? Number(item.variation_price) : null;
        const variationOffer = item.variation_offer_price !== null ? Number(item.variation_offer_price) : null;

        const addons = Array.isArray(item.addons) ? item.addons : [];
        const addonsText = addons
            .filter((addon) => String(addon.name || '').trim())
            .map((addon) => {
                const addonName = escapeHtml(String(addon.name || '').trim());
                const addonQty = Math.max(0, Number(addon.qty || 0));
                const addonPrice = Number(addon.price || 0);
                const addonOffer = Number(addon.offer_price || 0);
                const priceHtml = addonOffer > 0
                    ? `<span class="text-decoration-line-through me-1">${escapeHtml(formatMoneyPlain(addonPrice))}</span>${escapeHtml(formatMoneyPlain(addonOffer))}`
                    : escapeHtml(formatMoneyPlain(addonPrice));
                return `${addonName} ×${addonQty} ${priceHtml}`;
            })
            .filter(Boolean)
            .join(', ');

        return {
            name: item.item_name || 'Item',
            qty,
            lineTotal,
            variationName,
            variationQty,
            variationPrice,
            variationOffer,
            addonsText,
        };
    });

    return {
        orderId: order.id,
        orderType: order.order_type || '-',
        itemsCount: Number(order.items_count || mappedItems.length || 0),
        items: mappedItems,
        subtotal: Number(order.subtotal || 0),
        tax: Number(order.tax || 0),
        total: Number(order.total || 0),
    };
}

function populatePayCompleteModal(data) {
    if (!payCompleteModalEl || !data) return;

    const finalTotalEl = payCompleteModalEl.querySelector('#pos-pay-final-total');
    const orderNoEl = payCompleteModalEl.querySelector('#pos-pay-order-no');
    const itemsCountEl = payCompleteModalEl.querySelector('#pos-pay-items-count');
    const orderTypeEl = payCompleteModalEl.querySelector('#pos-pay-order-type');
    const itemsWrap = payCompleteModalEl.querySelector('#pos-pay-ordered-items');
    const subtotalEl = payCompleteModalEl.querySelector('#pos-pay-subtotal');
    const taxEl = payCompleteModalEl.querySelector('#pos-pay-tax');
    const totalEl = payCompleteModalEl.querySelector('#pos-pay-total');

    if (finalTotalEl) finalTotalEl.textContent = formatMoneyPlain(data.total);
    if (orderNoEl) orderNoEl.textContent = data.orderId ? `#${data.orderId}` : '-';
    if (itemsCountEl) itemsCountEl.textContent = String(data.itemsCount || 0);
    if (orderTypeEl) orderTypeEl.textContent = data.orderType || '-';

    if (itemsWrap) {
        itemsWrap.innerHTML = '';
        if (!data.items.length) {
            itemsWrap.innerHTML = '<div class="text-muted fs-13">No items.</div>';
        } else {
            data.items.forEach((item, index) => {
                const row = document.createElement('h6');
                row.className = 'fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 orders-two';
                row.innerHTML = `${escapeHtml(item.name)} ×${item.qty} <span class="line"></span><span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(item.lineTotal))}</span>`;
                itemsWrap.appendChild(row);

                const detailParts = [];
                if (item.variationName) {
                    const priceHtml = item.variationOffer > 0
                        ? `<span class="text-decoration-line-through me-1">${escapeHtml(formatMoneyPlain(item.variationPrice || 0))}</span>${escapeHtml(formatMoneyPlain(item.variationOffer))}`
                        : escapeHtml(formatMoneyPlain(item.variationPrice || 0));
                    const vQty = item.variationQty > 0 ? item.variationQty : item.qty;
                    detailParts.push(`Size: ${escapeHtml(item.variationName)} ×${vQty} ${priceHtml}`);
                }
                if (item.addonsText) {
                    detailParts.push(`Addons: ${item.addonsText}`);
                }
                if (detailParts.length) {
                    const detailsEl = document.createElement('div');
                    detailsEl.className = 'text-muted fs-12 mb-2';
                    detailsEl.innerHTML = detailParts.join('<br>');
                    itemsWrap.appendChild(detailsEl);
                }
                if (index === data.items.length - 1) {
                    row.classList.remove('mb-3');
                }
            });
        }
    }

    if (subtotalEl) subtotalEl.textContent = formatMoneyPlain(data.subtotal);
    if (taxEl) taxEl.textContent = formatMoneyPlain(data.tax);
    if (totalEl) totalEl.textContent = formatMoneyPlain(data.total);

    const discountEls = payCompleteModalEl.querySelectorAll('.pos-pay-discount');
    const tipsEls = payCompleteModalEl.querySelectorAll('.pos-pay-tips');
    const payAmountEls = payCompleteModalEl.querySelectorAll('.pos-pay-amount');
    const notesEls = payCompleteModalEl.querySelectorAll('.pos-pay-notes');

    discountEls.forEach((el) => { el.value = '0'; });
    tipsEls.forEach((el) => { el.value = '0'; });
    payAmountEls.forEach((el) => { el.value = Number(data.total).toFixed(2); });
    notesEls.forEach((el) => { el.value = ''; });
}

function getActivePaymentPane() {
    return payCompleteModalEl ? payCompleteModalEl.querySelector('.tab-pane.active') : null;
}

function getActivePaymentFields() {
    const pane = getActivePaymentPane();
    if (!pane) {
        return { pane: null, discountEl: null, tipsEl: null, payAmountEl: null, notesEl: null };
    }
    return {
        pane,
        discountEl: pane.querySelector('.pos-pay-discount'),
        tipsEl: pane.querySelector('.pos-pay-tips'),
        payAmountEl: pane.querySelector('.pos-pay-amount'),
        notesEl: pane.querySelector('.pos-pay-notes'),
    };
}

function getActivePaymentMethod() {
    const pane = getActivePaymentPane();
    const id = pane ? String(pane.getAttribute('id') || '').trim() : '';
    if (id === 'order-tab7') return 'card';
    if (id === 'order-tab8') return 'upi';
    return 'cash';
}

function recalcPayAmount() {
    if (!payCompleteModalEl) return;
    const total = Number(payCompleteModalEl.dataset.total || 0);
    const fields = getActivePaymentFields();
    const discount = fields.discountEl ? Math.max(0, Number(fields.discountEl.value || 0)) : 0;
    const payAmount = Math.max(0, Number((total - discount).toFixed(2)));
    if (fields.payAmountEl) fields.payAmountEl.value = payAmount.toFixed(2);
}

const orderBaseUrl = "{{ url('admin/pos/order') }}";

function openPayCompleteModal(orderUrl, completeUrl) {
    if (!orderUrl || !completeUrl || !payCompleteModalEl) return;

    fetch(orderUrl, { headers: { 'Accept': 'application/json' } })
        .then((resp) => resp.json())
        .then((payload) => {
            if (!payload || payload.status !== 'success' || !payload.order) {
                alert(payload && payload.msg ? payload.msg : 'Unable to load order.');
                return;
            }
            const order = payload.order;
            payCompleteModalEl.dataset.orderId = String(order.id || '');
            payCompleteModalEl.dataset.total = String(order.total || 0);
            payCompleteModalEl.dataset.completeUrl = completeUrl;

            payCompleteData = buildPayCompleteDataFromOrder(order);
            populatePayCompleteModal(payCompleteData);
            recalcPayAmount();

            if (window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(payCompleteModalEl).show();
            }
        })
        .catch(() => {
            alert('Unable to load order.');
        });
}

function syncAndOpenPayComplete(syncUrl) {
    if (!syncUrl) return;

    fetch(syncUrl, { headers: { 'Accept': 'application/json' } })
        .then((resp) => resp.json())
        .then((payload) => {
            if (!payload || payload.status !== 'success') {
                const message = payload && payload.msg ? payload.msg : 'Unable to sync order.';
                if (typeof showAjaxMessage === 'function') {
                    showAjaxMessage('error', message);
                } else {
                    alert(message);
                }
                return;
            }

            const orderId = payload.order_id ? String(payload.order_id) : '';
            const orderUrl = payload.order_url || (orderId ? `${orderBaseUrl}/${orderId}` : '');
            const completeUrl = payload.complete_url || (orderId ? `${orderBaseUrl}/${orderId}/complete` : '');
            if (!orderUrl || !completeUrl) {
                const message = 'Unable to load order.';
                if (typeof showAjaxMessage === 'function') {
                    showAjaxMessage('error', message);
                } else {
                    alert(message);
                }
                return;
            }

            openPayCompleteModal(orderUrl, completeUrl);
        })
        .catch(() => {
            const message = 'Unable to sync order.';
            if (typeof showAjaxMessage === 'function') {
                showAjaxMessage('error', message);
            } else {
                alert(message);
            }
        });
}

function syncAndOpenUnpaidView(syncUrl) {
    if (!syncUrl) return;

    fetch(syncUrl, { headers: { 'Accept': 'application/json' } })
        .then((resp) => resp.json())
        .then((payload) => {
            if (!payload || payload.status !== 'success') {
                const message = payload && payload.msg ? payload.msg : 'Unable to sync order.';
                if (typeof showAjaxMessage === 'function') {
                    showAjaxMessage('error', message);
                } else {
                    alert(message);
                }
                return;
            }

            const orderId = payload.order_id ? String(payload.order_id) : '';
            const orderUrl = payload.order_url || (orderId ? `${orderBaseUrl}/${orderId}` : '');
            if (!orderUrl) {
                const message = 'Unable to load order details.';
                if (typeof showAjaxMessage === 'function') {
                    showAjaxMessage('error', message);
                } else {
                    alert(message);
                }
                return;
            }

            openUnpaidOrderModal(orderUrl);
        })
        .catch(() => {
            const message = 'Unable to sync order.';
            if (typeof showAjaxMessage === 'function') {
                showAjaxMessage('error', message);
            } else {
                alert(message);
            }
        });
}

document.addEventListener('click', function (event) {
    const receiptOpenBtn = event.target.closest('.js-order-print-receipt');
    if (receiptOpenBtn) {
        event.preventDefault();
        const url = receiptOpenBtn.getAttribute('data-url');
        if (!url) return;

        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then((resp) => resp.json())
            .then((payload) => {
                if (!payload || payload.status !== 'success' || !payload.order) {
                    alert(payload && payload.msg ? payload.msg : 'Unable to load receipt.');
                    return;
                }
                orderReceiptData = buildReceiptDataFromOrder(payload.order);
                populateReceiptModalFromOrder(orderReceiptData);
                if (receiptModalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(receiptModalEl).show();
                }
            })
            .catch(() => {
                alert('Unable to load receipt.');
            });
        return;
    }

    const viewMoreBtn = event.target.closest('.js-order-view-more');
    if (viewMoreBtn) {
        event.preventDefault();
        const itemsPayload = viewMoreBtn.getAttribute('data-order-items');
        let parsedItems = [];
        if (itemsPayload) {
            try {
                parsedItems = JSON.parse(itemsPayload);
            } catch (err) {
                parsedItems = [];
            }
        }
        let orderInfo = {};
        const metaPayload = viewMoreBtn.getAttribute('data-order-meta');
        if (metaPayload) {
            try {
                orderInfo = JSON.parse(metaPayload);
            } catch (err) {
                orderInfo = {};
            }
        }
        orderInfo = {
            display: orderInfo.display || '',
            orderId: orderInfo.orderId || '',
            type: orderInfo.type || '',
            status: orderInfo.status || '',
            token: orderInfo.token || '',
            time: orderInfo.time || '',
            table: orderInfo.table || '',
            room: orderInfo.room || '',
            customer: orderInfo.customer || '',
            waiter: orderInfo.waiter || '',
            notes: orderInfo.notes || '',
        };
        populateOrderMoreModal(orderInfo, parsedItems);
        if (orderMoreModalEl && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(orderMoreModalEl).show();
        }
        return;
    }

    const receiptPrintBtn = event.target.closest('#pos-receipt-print-btn');
    if (receiptPrintBtn) {
        event.preventDefault();
        if (!orderReceiptData) return;
        populateReceiptModalFromOrder(orderReceiptData);
        openReceiptPrintWindow(orderReceiptData);
    }

    const payCompleteBtn = event.target.closest('.js-order-pay-complete');
    if (payCompleteBtn) {
        event.preventDefault();
        const syncUrl = payCompleteBtn.getAttribute('data-sync-url');
        const url = payCompleteBtn.getAttribute('data-url');
        const completeUrl = payCompleteBtn.getAttribute('data-complete-url');
        if (syncUrl) {
            syncAndOpenPayComplete(syncUrl);
            return;
        }
        openPayCompleteModal(url, completeUrl);
    }

    const submitPayCompleteBtn = event.target.closest('#pos-pay-complete-btn');
    if (submitPayCompleteBtn) {
        event.preventDefault();
        if (!payCompleteModalEl) return;
        const orderId = String(payCompleteModalEl.dataset.orderId || '').trim();
        const completeUrl = String(payCompleteModalEl.dataset.completeUrl || '').trim();
        const total = Number(payCompleteModalEl.dataset.total || 0);

        const fields = getActivePaymentFields();
        const discountEl = fields.discountEl;
        const tipsEl = fields.tipsEl;
        const amountEl = fields.payAmountEl;
        const notesEl = fields.notesEl;

        if (!orderId || !completeUrl) return;

        const discount = Math.max(0, Number(discountEl ? discountEl.value : 0));
        const tips = Math.max(0, Number(tipsEl ? tipsEl.value : 0));
        const payAmount = amountEl ? Math.max(0, Number(amountEl.value || 0)) : Math.max(0, Number((total - discount).toFixed(2)));
        const payload = {
            payment_method: getActivePaymentMethod(),
            payment_status: 'paid',
            discount,
            tips_amount: tips,
            pay_amount: payAmount,
            notes: notesEl ? String(notesEl.value || '').trim() : '',
        };

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        submitPayCompleteBtn.disabled = true;

        fetch(completeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        })
            .then((resp) => resp.json())
            .then((data) => {
                if (data && data.status === 'success') {
                    if (window.bootstrap) {
                        bootstrap.Modal.getOrCreateInstance(payCompleteModalEl).hide();
                    }
                    window.location.reload();
                    return;
                }
                alert((data && data.msg) || 'Unable to complete payment.');
            })
            .catch(() => {
                alert('Unable to complete payment.');
            })
            .finally(() => {
                submitPayCompleteBtn.disabled = false;
            });
    }
});

document.addEventListener('input', function (event) {
    if (event.target && (event.target.classList.contains('pos-pay-discount') || event.target.classList.contains('pos-pay-tips'))) {
        recalcPayAmount();
    }
});

document.addEventListener('shown.bs.tab', function (event) {
    if (payCompleteModalEl && payCompleteModalEl.contains(event.target)) {
        recalcPayAmount();
    }
});
</script>
@endpush
