@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content">

        <!-- Page Header -->
        <div class="d-flex align-items-sm-center justify-content-between flex-sm-row flex-column flex-wrap gap-3 mb-4">
            <div>
                <h3 class="mb-0">Kitchen <a href="{{ url()->current() }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
            @php
                $currentStatus = strtolower((string) ($data['filters']['status'] ?? ''));
                $statusLink = function ($status) use ($data) {
                    return request()->fullUrlWithQuery(['status' => $status ?: null]);
                };
               
            @endphp
            <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                <!-- Item 1 -->
                {{-- <a href="{{ $statusLink('inprogress') }}" class="d-inline-flex align-items-center justify-content-between rounded-pill bg-white ps-2 pe-3 py-2 gap-3 border {{ $currentStatus === 'inprogress' ? 'border-primary' : '' }}"> --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm rounded-circle bg-gray">
                            <i class="icon-newspaper fs-14"></i>
                        </div>
                        <p class="mb-0 text-dark fw-medium">New Order</p>
                    </div>
                    <h5 class="fs-18px fw-semibold mb-0">{{ $data['summary']['new'] ?? 0 }}</h5>
                {{-- </a> --}}

                {{-- <a href="{{ $statusLink('start') }}" class="d-inline-flex align-items-center justify-content-between rounded-pill bg-white ps-2 pe-3 py-2 gap-3 border {{ $currentStatus === 'start' ? 'border-primary' : '' }}"> --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm rounded-circle bg-success">
                            <i class="icon-clock-alert fs-14"></i>
                        </div>
                        <p class="mb-0 text-dark fw-medium">Cooking Start</p>
                    </div>
                    <h5 class="fs-18px fw-semibold mb-0">{{ $data['summary']['start'] ?? 0 }}</h5>
                {{-- </a> --}}

                 <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm rounded-circle bg-success">
                            <i class="icon-clock-alert fs-14"></i>
                        </div>
                        <p class="mb-0 text-dark fw-medium">Cooking Complete</p>
                    </div>
                    <h5 class="fs-18px fw-semibold mb-0">{{ $data['summary']['done'] ?? 0 }}</h5>

            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <form method="get" class="input-group input-group-flat w-auto" id="kitchen-search-form">
                    <input type="text" name="search" class="form-control" id="kitchen-search-input" placeholder="Search" value="{{ $data['filters']['search'] ?? '' }}" autocomplete="off">
                    <button class="input-group-text" type="submit">
                        <i class="icon-search text-dark"></i>
                    </button>
                </form>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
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
                                            <span class="fs-13 fw-normal d-block mt-1">{{ $orderTypeLabel }}</span>
                                            @if ($tableNumber !== '')
                                                <span class="fs-13 fw-normal d-block">Table No : {{ $tableNumber }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <span class="badge bg-white text-center text-dark">#{{ $cart->order_id ?? $cart->id }}</span>
                                </div>
                            </div>
                            <div class="card-body border-bottom">
                                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                    <h6 class="mb-0 fw-normal fs-14">Token No : <span class="fw-semibold">{{ $cart->id }}</span></h6>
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
        <!-- end row -->

    </div>
    <!-- End Content -->  

</div>

<!-- ========================
    End Page Content
========================= -->

<!-- Start Modal  -->
<div class="modal fade" id="cooking_started_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-orange-subtle">
                        <img src="assets/img/icons/start-icon.svg" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Cooking Started</h4>
                <p class="mb-4">Vegetarian Lasagna Cooking has
                    begun in the kitchen.</p>
                <div class="d-flex justify-content-between gap-2">
                    <a href="#" class="btn btn-primary w-100" data-bs-dismiss="modal">Close</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  --> 

<!-- Start Modal  -->
<div class="modal fade" id="cooking_done_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-success-subtle">
                        <img src="{{ asset('adminAssests/img/icons/checked-img.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Cooking Completed</h4>
                <p class="mb-4">Order <span id="kitchen-complete-order" class="text-dark fw-semibold">#</span> has been completed & ready in kitchen to serve</p>
                <form method="post" action="{{ route('admin.kitchens.complete') }}" class="d-flex justify-content-between gap-2">
                    @csrf
                    <input type="hidden" name="cart_id" id="kitchen-complete-cart" value="">
                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary w-100">Mark Done</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  --> 

<!-- Start Modal  -->
<div class="modal fade" id="cooking_start_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-success-subtle">
                        <img src="{{ asset('adminAssests/img/icons/checked-img.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Cooking start</h4>
                <p class="mb-4">Order <span id="kitchen-start-order" class="text-dark fw-semibold">#</span> has been started</p>
                <form method="post" action="{{ route('admin.kitchens.start') }}" class="d-flex justify-content-between gap-2">
                    @csrf
                    <input type="hidden" name="cart_id" id="kitchen-start-cart" value="">
                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary w-100">Mark start</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  --> 

<!-- Start Modal  -->
<div class="modal fade" id="order_pause">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-info-subtle">
                        <img src="assets/img/icons/pause-icon.svg" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Order Paused</h4>
                <p class="mb-4">Order <span class="text-dark fw-semibold">#14751</span> has been paused in the kitchen</p>
                <div class="d-flex justify-content-between gap-2">
                    <a href="#" class="btn btn-primary w-100" data-bs-dismiss="modal">Close</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  --> 

@push('scripts')
<script>
(function () {
    const init = function () {
    const form = document.getElementById('kitchen-search-form');
    const input = document.getElementById('kitchen-search-input');
    const results = document.getElementById('kitchen-results');
    if (!form || !input || !results) return;

    let debounceTimer = null;
    let controller = null;

    const runSearch = function () {
        const url = new URL(form.getAttribute('action') || window.location.href, window.location.origin);
        const params = new URLSearchParams(window.location.search);
        const searchValue = input.value.trim();

        params.set(input.name, searchValue);
        if (searchValue === '') {
            params.delete(input.name);
        }

        url.search = params.toString();

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();
        input.setAttribute('aria-busy', 'true');

        fetch(url.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: controller.signal,
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Search request failed');
                }
                return response.text();
            })
            .then(function (html) {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextResults = doc.getElementById('kitchen-results');
                if (!nextResults) return;
                results.innerHTML = nextResults.innerHTML;
                window.history.replaceState({}, '', url.toString());
            })
            .catch(function (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            })
            .finally(function () {
                input.removeAttribute('aria-busy');
            });
    };

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearTimeout(debounceTimer);
        runSearch();
    });

    input.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(runSearch, 350);
    });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();


(function () {
    const init = function () {
    const modal = document.getElementById('cooking_done_modal');
    if (!modal) return;

    const cartInput = modal.querySelector('#kitchen-complete-cart');
    const orderLabel = modal.querySelector('#kitchen-complete-order');

    const fillModal = function (button) {
        if (!button) return;
        const cartId = button.getAttribute('data-cart-id');
        const orderId = button.getAttribute('data-order-id');
        if (cartInput) cartInput.value = cartId || '';
        if (orderLabel) orderLabel.textContent = orderId ? `#${orderId}` : '#';
    };

    document.querySelectorAll('.js-mark-done').forEach(function (button) {
        button.addEventListener('click', function () {
            fillModal(button);
        });
    });

    modal.addEventListener('show.bs.modal', function (event) {
        fillModal(event.relatedTarget);
    });

    const form = modal.querySelector('form');
    if (form) {
        form.addEventListener('submit', function (event) {
            if (cartInput && !cartInput.value) {
                event.preventDefault();
            }
        });
    }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();


(function () {
    const init = function () {
    const modal = document.getElementById('cooking_start_modal');
    if (!modal) return;

    const cartInput = modal.querySelector('#kitchen-start-cart');
    const orderLabel = modal.querySelector('#kitchen-start-order');

    const fillModal = function (button) {
        if (!button) return;
        const cartId = button.getAttribute('data-cart-id');
        const orderId = button.getAttribute('data-order-id');
        if (cartInput) cartInput.value = cartId || '';
        if (orderLabel) orderLabel.textContent = orderId ? `#${orderId}` : '#';
    };

    document.querySelectorAll('.js-start-done').forEach(function (button) {
        button.addEventListener('click', function () {
            fillModal(button);
        });
    });

    modal.addEventListener('show.bs.modal', function (event) {
        fillModal(event.relatedTarget);
    });

    const form = modal.querySelector('form');
    if (form) {
        form.addEventListener('submit', function (event) {
            if (cartInput && !cartInput.value) {
                event.preventDefault();
            }
        });
    }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();


</script>
@endpush

@endsection
