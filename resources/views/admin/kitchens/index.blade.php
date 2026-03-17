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
                <a href="{{ $statusLink('inprogress') }}" class="d-inline-flex align-items-center justify-content-between rounded-pill bg-white ps-2 pe-3 py-2 gap-3 border {{ $currentStatus === 'inprogress' ? 'border-primary' : '' }}">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm rounded-circle bg-gray">
                            <i class="icon-newspaper fs-14"></i>
                        </div>
                        <p class="mb-0 text-dark fw-medium">New Order</p>
                    </div>
                    <h5 class="fs-18px fw-semibold mb-0">{{ $data['summary']['new'] ?? 0 }}</h5>
                </a>

                <!-- Item 2 -->
                {{-- <a href="{{ $statusLink('in_kitchen') }}" class="d-inline-flex align-items-center justify-content-between rounded-pill bg-white ps-2 pe-3 py-2 gap-3 border {{ $currentStatus === 'in_kitchen' ? 'border-primary' : '' }}">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm rounded-circle bg-secondary">
                            <i class="icon-package-2 fs-14"></i>
                        </div>
                        <p class="mb-0 text-dark fw-medium">In Kitchen</p>
                    </div>
                    <h5 class="fs-18px fw-semibold mb-0">{{ $data['summary']['in_kitchen'] ?? 0 }}</h5>
                </a> --}}

                <!-- Item 3 -->
                <a href="{{ $statusLink('delayed') }}" class="d-inline-flex align-items-center justify-content-between rounded-pill bg-white ps-2 pe-3 py-2 gap-3 border {{ $currentStatus === 'delayed' ? 'border-primary' : '' }}">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm rounded-circle bg-danger">
                            <i class="icon-clock-alert fs-14"></i>
                        </div>
                        <p class="mb-0 text-dark fw-medium">Delayed</p>
                    </div>
                    <h5 class="fs-18px fw-semibold mb-0">{{ $data['summary']['delayed'] ?? 0 }}</h5>
                </a>

                <!-- Item 4 -->
                <a href="{{ $statusLink('completed') }}" class="d-inline-flex align-items-center justify-content-between rounded-pill bg-white ps-2 pe-3 py-2 gap-3 border {{ $currentStatus === 'completed' ? 'border-primary' : '' }}">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm rounded-circle bg-success">
                            <i class="icon-check-check fs-14"></i>
                        </div>
                        <p class="mb-0 text-dark fw-medium">Completed</p>
                    </div>
                    <h5 class="fs-18px fw-semibold mb-0">{{ $data['summary']['completed'] ?? 0 }}</h5>
                </a>
            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <form method="get" class="input-group input-group-flat w-auto">
                    <input type="text" name="search" class="form-control" placeholder="Search" value="{{ $data['filters']['search'] ?? '' }}">
                    <button class="input-group-text" type="submit">
                        <i class="icon-search text-dark"></i>
                    </button>
                </form>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
        <div class="row g-4">

            @forelse ($data['list'] as $cart)
                @php
                    $customerName = optional($cart->customer)->name ?: 'Walk in Customer';
                    $orderTypeRaw = strtolower((string) ($cart->order_type ?? ''));
                    $orderTypeLabel = $orderTypeRaw === 'table' ? 'Dine In'
                        : ($orderTypeRaw === 'take away' || $orderTypeRaw === 'takeaway' ? 'Take Away'
                        : ($orderTypeRaw === 'delivery' ? 'Delivery' : ucfirst($orderTypeRaw)));

                    $filteredItems = $cart->cartItems;
                    if ($currentStatus === 'inprogress') {
                        $filteredItems = $cart->cartItems->where('status', 'inprogress');
                    } elseif ($currentStatus === 'completed') {
                        $filteredItems = $cart->cartItems->where('status', 'completed');
                    } elseif ($currentStatus === 'delayed') {
                        $filteredItems = $cart->cartItems->where('status', 'delayed');
                    } elseif ($currentStatus === 'in_kitchen') {
                        $filteredItems = $cart->cartItems->filter(function ($item) {
                            $statusVal = strtolower((string) ($item->status ?? ''));
                            return $statusVal === '' || $statusVal === 'pending';
                        });
                    }

                    $itemStatuses = $filteredItems->pluck('status')->filter()->map(fn ($s) => strtolower((string) $s));
                    $status = 'new';
                    if ($itemStatuses->contains('delayed')) {
                        $status = 'delayed';
                    } elseif ($itemStatuses->contains('inprogress')) {
                        $status = 'inprogress';
                    } elseif ($itemStatuses->contains('completed')) {
                        $status = 'completed';
                    }

                    $headerClass = $status === 'delayed' ? 'bg-danger' : ($status === 'completed' ? 'bg-success' : ($status === 'inprogress' ? 'bg-secondary' : 'bg-gray'));
                    $dotClass = $status === 'completed' ? 'success' : ($status === 'delayed' ? 'danger' : '');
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
                                @foreach ($filteredItems->sortBy('id') as $item)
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
                                            <p><span class="dot {{ $dotClass }}"></span>{{ $displayName }}</p>
                                            <p class="text-dark">&times;{{ (int) ($item->item_qty ?? 0) }}</p>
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
                        <div class="card-footer d-flex align-items-center justify-content-between gap-2 pt-0 border-0 flex-wrap flex-xl-nowrap">
                            <a href="#" class="btn btn-outline-light w-100 js-delay-done"
                               data-bs-toggle="modal"
                               data-bs-target="#cooking_delay_modal"
                               data-cart-id="{{ $cart->id }}"
                               data-order-id="{{ $cart->order_id ?? $cart->id }}"
                               onclick="document.getElementById('kitchen-delay-cart').value='{{ $cart->id }}';document.getElementById('kitchen-delay-order').textContent='#{{ $cart->order_id ?? $cart->id }}';">
                                <i class="icon-check-check me-2"></i>
                                <span>Mark Delay</span>
                            </a>
                        </div>

                    </div>
                </div>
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

<!-- Print details modal -->
<div class="modal fade" id="print_order">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Print Reciept</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body"> 
                <!-- Item 1 -->
                <div class="mb-3 pb-3 border-bottom">
                    <h5 class="mb-3 fs-16">Order Info</h5>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Date & Time <span class="fw-medium text-dark">25/11/2025 - 08:45 PM</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Order No <span class="fw-medium text-dark"> #54654</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Token No <span class="fw-medium text-dark"> 20</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> No of Items <span class="fw-medium text-dark"> 4</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Order Type<span class="fw-medium text-dark"> Dine In (TabIe 4) </span> </h6>
                </div>

                <!-- Item 2 -->
                <div class="mb-3 pb-3 border-bottom">
                    <h5 class="mb-3 fs-16">Ordered Menus</h5>
                    <h6 class="fs-14 fw-normal d-flex align-items-start justify-content-between mb-3 flex-column gap-2">Grilled Chicken Ã—1 
                        <div class="bg-light rounded py-1 px-2">
                            <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy,  With extra Pepperoni</p>
                        </div>
                    </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-start justify-content-between mb-3 flex-column gap-2"> Chicken Taco Ã—2 
                    </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-start justify-content-between mb-3 flex-column gap-2"> Lobster Thermidor Ã—1 
                        <div class="bg-light rounded py-1 px-2">
                            <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy, Remove Scalp</p>
                        </div> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Grilled Chicken Ã—1 </h6>
                </div>

                <!-- Item 3 -->
                <div class="mb-3 pb-3 border-bottom">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total<span class="fw-medium text-dark">$267</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Tax (10%)<span class="fw-medium text-dark"> $268</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Service Charge <span class="fw-medium text-dark"> $15</span> </h6>
                </div>
                <h5 class="mb-0 d-flex align-items-center justify-content-between">Total <span>$274</span></h5>
            </div>

            <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary w-100 m-0">Print</button>
            </div>
        </div>
    </div>
</div>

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
<div class="modal fade" id="cooking_delay_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-success-subtle">
                        <img src="{{ asset('adminAssests/img/icons/checked-img.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Cooking Delayed</h4>
                <p class="mb-4">Order <span id="kitchen-delay-order" class="text-dark fw-semibold">#</span> has been deleyed</p>
                <form method="post" action="{{ route('admin.kitchens.delay') }}" class="d-flex justify-content-between gap-2">
                    @csrf
                    <input type="hidden" name="cart_id" id="kitchen-delay-cart" value="">
                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary w-100">Mark Delay</button>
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
    const modal = document.getElementById('cooking_delay_modal');
    if (!modal) return;

    const cartInput = modal.querySelector('#kitchen-delay-cart');
    const orderLabel = modal.querySelector('#kitchen-delay-order');

    const fillModal = function (button) {
        if (!button) return;
        const cartId = button.getAttribute('data-cart-id');
        const orderId = button.getAttribute('data-order-id');
        if (cartInput) cartInput.value = cartId || '';
        if (orderLabel) orderLabel.textContent = orderId ? `#${orderId}` : '#';
    };

    document.querySelectorAll('.js-delay-done').forEach(function (button) {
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

// setInterval(function () {
//     $('.kitchen-details').each(function () {
//         let container = $(this);

//         container.load(window.location.href + ' .kitchen-details > *');
//     });
// }, 3000);
</script>
@endpush

@endsection


