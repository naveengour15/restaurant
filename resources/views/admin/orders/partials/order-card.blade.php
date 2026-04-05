@php
    $orderType = trim((string) ($order->order_type ?? 'Order'));
    $status = trim((string) ($order->status ?? 'Pending'));
    $normalizedStatus = strtolower($status);

    $payment_status = optional(optional($order->transactions)->first())->payment_status ?? 'unpaid';
    $orderId = (int) ($order->id ?? 0);
    $displaySourceId = (int) ($order->display_id ?? $orderId);
    $isCartFallback = (bool) ($order->is_cart_fallback ?? false);
    $cartId = (int) ($order->cart_id ?? 0);

    $isBilled='';
    if($payment_status=='paid'){
        $isBilled = 'paid';
    }


    $displayNumber = str_pad((string) $displaySourceId, 2, '0', STR_PAD_LEFT);

    $tokenNumber = (int) ($order->token_no ?? 0);
    $customerName = trim((string) ($order->customer_name ?: optional($order->customer)->name ?: 'Walk-in Customer'));

    $metaText = '';
    if ($orderType === 'Table' && !empty($order->table_name)) {
        $metaText = $order->table_name;
    } elseif (!empty($order->room_name)) {
        $metaText = 'Room : ' . $order->room_name;
    }

    $createdAt = null;
    if (!empty($order->updated_at)) {
        $createdAt = $order->updated_at instanceof \Illuminate\Support\Carbon
            ? $order->updated_at
            : \Illuminate\Support\Carbon::parse($order->updated_at, config('app.timezone'));
    } elseif (!empty($order->created_at)) {
        $createdAt = \Illuminate\Support\Carbon::parse($order->created_at, config('app.timezone'));
    }
    $timeLabel = $createdAt ? $createdAt->timezone(config('app.timezone'))->format('h:i A') : '--:--';

    $items = $order->orderItems ?? collect();
    if (!($items instanceof \Illuminate\Support\Collection)) {
        $items = collect($items);
    }
    $statusClass = 'secondary';
    if (str_contains($normalizedStatus, 'cancel')) {
        $statusClass = 'danger';
    } elseif (in_array($normalizedStatus, ['completed', 'complete', 'served', 'delivered', 'paid'], true)) {
        $statusClass = 'success';
    } elseif (in_array($normalizedStatus, ['processing', 'preparing', 'in progress', 'out for delivery'], true)) {
        $statusClass = 'warning';
    } elseif (in_array($normalizedStatus, ['pending', 'confirmed', 'new'], true)) {
        $statusClass = 'primary';
    }

   // $isBilled = in_array($normalizedStatus, ['completed', 'complete', 'served', 'delivered', 'paid'], true);

    $statusOptions = $data['statusOptions'];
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
                        <p class="mb-0 d-flex align-items-center">
                            @if($orderType!="Table")
                              {{ $orderType }}
                            @endif
                            @if($metaText !== '')
                                <span class="text-light">|</span>{{ $metaText }}  
                            @endif
                        </p>
                    </div>
                </div>
                
                @if($orderId > 0 && $orderType !== 'Table')
                    <div class="dropstart">
                        <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                            <i class="icon-ellipsis-vertical"></i>
                        </button>
                        <ul class="dropdown-menu p-3">
                            @if(strtolower((string) $payment_status) !== 'paid')
                                <li>
                                    <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-pay-complete" data-url="{{ url('admin/pos/order/'.$orderId) }}" data-complete-url="{{ url('admin/pos/order/'.$orderId.'/complete') }}">
                                        <i class="icon-pointer me-2"></i>Pay & Complete
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-print-receipt" data-url="{{ url('admin/pos/order/'.$orderId) }}">
                                    <i class="icon-printer me-2"></i>Print Receipt
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/order-invoice/pdf/'.$orderId) }}" class="dropdown-item rounded d-flex align-items-center">
                                    <i class="icon-printer me-2"></i>Invoice Download
                                </a>
                            </li>
                            @if(strtolower($status)!='delivered')
                            <li>
                                <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $orderId]) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="Delivered">
                                    <button type="submit" class="dropdown-item rounded d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                        <i class="icon-check-check me-2"></i>Completed
                                    </button>
                                </form>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $orderId]) }}">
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
           
                @if($orderType=='Table')
                    <div class="dropstart">
                        <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                            <i class="icon-ellipsis-vertical"></i>
                        </button>
                        <ul class="dropdown-menu p-3">
                            @if(strtolower((string) $payment_status) !== 'paid')
                                <li>
                                    @if($isCartFallback && $cartId > 0)
                                        <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-pay-complete" data-sync-url="{{ url('admin/syncTableCartOrders/'.$cartId) }}">
                                            <i class="icon-pointer me-2"></i>Pay & Complete
                                        </a>
                                    @elseif($orderId > 0 )
                                    @if(strtolower((string) $status)!= 'cancelled')
                                        <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-pay-complete" data-url="{{ url('admin/pos/order/'.$orderId) }}" data-complete-url="{{ url('admin/pos/order/'.$orderId.'/complete') }}">
                                            <i class="icon-pointer me-2"></i>Pay & Complete
                                        </a>
                                    @else
                                    <li>
                                        <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-print-receipt" data-url="{{ url('admin/pos/order/'.$orderId) }}">
                                            <i class="icon-printer me-2"></i>Print Receipt
                                        </a>
                                    </li>
                                    @endif
                                    @endif
                                </li>
                            @endif
                            @if(strtolower((string) $payment_status)== 'paid' && $orderId > 0)
                            <li>
                                <a href="#" class="dropdown-item rounded d-flex align-items-center js-order-print-receipt" data-url="{{ url('admin/pos/order/'.$orderId) }}">
                                    <i class="icon-printer me-2"></i>Print Receipt
                                </a>
                            </li>
                            @if(strtolower((string) $status)!= 'delivered')
                            <li>
                                <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $orderId]) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="Delivered">
                                    <button type="submit" class="dropdown-item rounded d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                        <i class="icon-check-check me-2"></i>Completed
                                    </button>
                                </form>
                            </li>
                            @if(strtolower((string) $payment_status)!= 'paid' && strtolower((string) $status)!= 'completed')
                            <li>
                                <form method="POST" action="{{ route('admin.orders.status.update', ['order' => $orderId]) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="Cancel">
                                    <button type="submit" class="dropdown-item rounded d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                        <i class="icon-x me-2"></i>Cancel
                                    </button>
                                </form>
                            </li>
                            @endif
                            @endif
                            @endif
                        </ul>
                    </div>
                @endif
                
             </div>

            <div class="d-flex align-items-center justify-content-between mb-3">
                {{-- <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> {{ $tokenNumber > 0 ? $tokenNumber : '-' }}</p> --}}
                <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> {{ $timeLabel }}</h6>
            </div>

            @php
    $firstItem = $items->first();
    $remainingItemsCount = max(0, $items->count() - 1);
    $orderDetailItems = $items->map(function ($item) {
        $itemName = trim((string) ($item->item_name ?? 'Item'));
        $itemQty = max(1, (int) ($item->item_qty ?? 1));

        $variationName = trim((string) ($item->variation_name ?? ''));
        $variationQty = (int) ($item->variation_qty ?? 0);

        $addons = $item->addons;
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
    $orderViewMeta = [
        'display' => "#{$displayNumber}",
        'orderId' => $orderId,
        'type' => $orderType,
        'status' => $status,
        'token' => $tokenNumber > 0 ? $tokenNumber : '',
        'time' => $timeLabel,
        'table' => $order->table_name ?: ($order->table_no ?? ''),
        'room' => $order->room_name ?: ($order->room_no ?? ''),
        'customer' => $customerName,
        'waiter' => trim((string) ($order->waiter_name ?? '')),
        'notes' => trim((string) ($order->notes ?? '')),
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

                            $addons = $firstItem->addons;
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

                    @if(!empty($order->notes))
                        <div class="bg-light rounded py-1 px-2 mb-3">
                            <p class="mb-0 fw-medium d-flex align-items-center text-dark"><i class="icon-badge-info me-1"></i> Notes : {{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
                @if($remainingItemsCount > 0 && ($orderId > 0 || ($isCartFallback && $cartId > 0)))
                    <div class="mt-2 d-flex justify-content-end">
                        <a href="#" class="fs-13 fw-medium text-primary js-order-view-more"
                            data-order-items='@json($orderDetailItems, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'
                            data-order-meta='@json($orderViewMeta, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'
                        >View More ({{ $remainingItemsCount }})</a>
                    </div>
                @endif
            </div>
           
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <p class="badge badge-soft-{{ $isBilled ? 'success' : 'warning' }} mb-0">{{ $isBilled ? 'Billed' : 'Unbilled' }}</p>
                <p> {{ ucfirst($payment_status) }} </p>
                <p class="badge badge-soft-{{ $statusClass }} mb-0 text-capitalize">{{ $status ?: 'Pending' }}</p>
            </div>
          
        </div>
    </div>
</div>

