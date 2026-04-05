@php

 $currentStatus = strtolower((string) ($data['filters']['status'] ?? ''));
 $statusLink = function ($status) use ($data) 
 {
        return request()->fullUrlWithQuery(['status' => $status ?: null]);
 };
    

@endphp

<div class="row g-4" id="kitchen-results">

@forelse ($data['list'] as $cart)
    @php

        $customerName = optional($cart->customer)->name ?: 'Walk in Customer';
        $orderTypeRaw = strtolower((string) ($cart->order_type ?? ''));
        $orderTypeLabel = $orderTypeRaw === 'table' ? 'Table'
            : ($orderTypeRaw === 'take away' || $orderTypeRaw === 'takeaway' ? 'Take Away'
            : ($orderTypeRaw === 'delivery' ? 'Delivery' : ucfirst($orderTypeRaw)));
        $tableNumber = trim((string) ($cart->table_no ?? ''));

        $filteredItems = $cart->cartItems;
        if ($currentStatus === 'inprogress') {
            $filteredItems = $cart->cartItems->where('status', 'inprogress');
        }elseif ($currentStatus === 'start') {
            $filteredItems = $cart->cartItems->where('status', 'start');
        } 
        elseif ($currentStatus === 'done') {
            $filteredItems = $cart->cartItems->where('status', 'done');
        }
        
        elseif ($currentStatus === 'in_kitchen') {
            $filteredItems = $cart->cartItems->filter(function ($item) {
                $statusVal = strtolower((string) ($item->status ?? ''));
                return $statusVal === '' || $statusVal === 'pending';
            });
        }

        $statusGroups = collect();
        if ($currentStatus !== '') {
            if ($filteredItems->isNotEmpty()) {
                $statusGroups = collect([[
                    'status' => $currentStatus,
                    'items' => $filteredItems->values(),
                ]]);
            }
        } else {
            $statusGroups = $filteredItems
                ->groupBy(function ($item) {
                    $status = strtolower((string) ($item->status ?? ''));
                    return in_array($status, ['inprogress', 'start', 'done'], true) ? $status : 'done';
                })
                ->sortBy(function ($items, $statusKey) {
                    return match ($statusKey) {
                        'inprogress' => 1,
                        'start' => 2,
                        'done' => 3
                    };
                })
                ->map(function ($items, $statusKey) {
                    return [
                        'status' => $statusKey,
                        'items' => $items->values(),
                    ];
                })
                ->values();
        }
    @endphp
    @foreach ($statusGroups as $group)
        @php
            $groupStatus = $group['status'];
            $groupItems = collect($group['items'])->sortBy('id');
            $headerClass = $groupStatus === 'start' ? 'bg-success' : ($groupStatus === 'done' ? 'bg-success' : ($groupStatus === 'inprogress' ? 'bg-secondary' : 'bg-gray'));
            $dotClass = $groupStatus === 'done' ? 'success' : ($groupStatus === 'start' ? 'success' : '');
        @endphp
        <div class="col-xl-4 col-lg-6 col-md-6 d-flex kitchen-details">
            <div class="card flex-fill mb-0">
                <div class="card-header {{ $headerClass }}">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar rounded-circle bg-white">
                                <i class="icon-hand-platter fs-24 text-dark"></i>
                            </div>
                           
                            <p class="mb-0 text-white fw-semibold fs-14px">{{ $customerName }}
                            @if($orderTypeLabel!="Table")
                                <span class="fs-13 fw-normal d-block mt-1">{{ $orderTypeLabel }}</span>
                            @endif
                                @if ($tableNumber !== '')
                                    <span class="fs-13 fw-normal d-block">{{ $tableNumber }}</span>
                                @endif
                            </p>
                        </div>
                        <span class="badge bg-white text-center text-dark">#{{ $cart->order_id ?? $cart->id }}</span>
                    </div>
                </div>
                <div class="card-body border-bottom">
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <h6 class="mb-0 fw-normal fs-14">Order Date Time: <span class="fw-semibold"></span></h6>
                        <p class="mb-0 fw-normal text-dark">{{ optional($cart->created_at)->format('d M Y, h:i A') }}</p>
                    </div>
                </div>

                <div class="card-body">
                    <div class="orders-list mb-4">
                        @foreach ($groupItems as $item)
                            @php
                                $variation = trim((string) ($item->variation_name ?? ''));
                                $itemName = trim((string) ($item->item_name ?? ''));
                                $displayName = $variation !== '' ? ($itemName . ' - ' . $variation) : $itemName;
                                $addons = is_array($item->addons) ? $item->addons : [];
                                $addonNames = collect($addons)->map(function ($addon) {
                                    $name = trim((string) ($addon['name'] ?? ''));
                                    $qty = (int) ($addon['qty'] ?? 0);
                                    if ($name == '' || $qty < 1) return null;
                                    return $name . ' x' . $qty;
                                })->filter()->values()->implode(', ');
                            @endphp
                            <div class="border-bottom-dashed mb-3 pb-3">
                                <div class="orders text-dark mb-2">
                                    {{-- <p><span class="dot {{ $dotClass }}"></span>{{ $displayName }}</p> --}}
                                    <p>{{ $displayName }}</p>
                                    <p class="text-dark">&times;{{ (int) ($item->variation_qty ?? 0) }}</p>
                                </div>
                                @if ($addonNames !== '')
                                    <div class="bg-light rounded py-1 px-2">
                                        <p class="mb-0 fw-medium d-flex align-items-center text-dark"><i class="icon-badge-info me-1"></i> Notes : {{ $addonNames }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($groupStatus === 'inprogress')
                    <div class="card-footer d-flex align-items-center justify-content-between gap-2 pt-0 border-0 flex-wrap flex-xl-nowrap">
                        <a href="#" class="btn btn-outline-light w-100 js-start-done"
                            data-bs-toggle="modal"
                            data-bs-target="#cooking_start_modal"
                            data-cart-id="{{ $cart->id }}"
                            data-order-id="{{ $cart->order_id ?? $cart->id }}"
                            onclick="document.getElementById('kitchen-start-cart').value='{{ $cart->id }}';document.getElementById('kitchen-start-order').textContent='#{{ $cart->order_id ?? $cart->id }}';">
                            <i class="icon-check-check me-2"></i>
                            <span>Mark Start</span>
                        </a>
                    </div>
                @elseif ($groupStatus === 'start')
                    <div class="card-footer d-flex align-items-center justify-content-between gap-2 pt-0 border-0 flex-wrap flex-xl-nowrap">
                        <a href="#" class="btn btn-outline-light w-100 js-mark-done"
                            data-bs-toggle="modal"
                            data-bs-target="#cooking_done_modal"
                            data-cart-id="{{ $cart->id }}"
                            data-order-id="{{ $cart->order_id ?? $cart->id }}"
                            onclick="document.getElementById('kitchen-complete-cart').value='{{ $cart->id }}';document.getElementById('kitchen-complete-order').textContent='#{{ $cart->order_id ?? $cart->id }}';">
                            <i class="icon-check-check me-2"></i>
                            <span>Mark Done</span>
                        </a>
                    </div>
                @endif

            </div>
        </div>
    @endforeach
@empty
    <div class="col-12">
        <div class="alert alert-info mb-0">No kitchen orders found.</div>
    </div>
@endforelse
</div>