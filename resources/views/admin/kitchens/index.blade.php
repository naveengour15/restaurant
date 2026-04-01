@extends('admin.layouts.app')
@include('admin.layouts.notificationOrder')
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
                // $currentStatus = strtolower((string) ($data['filters']['status'] ?? ''));
                // $statusLink = function ($status) use ($data) {
                //     return request()->fullUrlWithQuery(['status' => $status ?: null]);
                // };
               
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
        <div id="kitchen-results">
            @include('admin.kitchens.partials.list')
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
                        <img src="{{ asset('adminAssests/img/icons/start-icon.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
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
                        <img src="{{ asset('adminAssests/img/icons/pause-icon.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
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
$(document).ready(function () {

    let controller = null;

    function fetchKitchenData() {
        const results = document.getElementById('kitchen-results');
        if (!results) return;

        //const url = new URL(window.location.href);
        const url = "{{route('admin.kitchens.index')}}";

        // Abort previous request
        if (controller) controller.abort();
        controller = new AbortController();

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            signal: controller.signal
        })
        .then(response => response.text())
        .then(html => {
            results.innerHTML = html;
        })
        .catch(error => {
            if (error.name !== 'AbortError') {
                console.error('Error:', error);
            }
        });
    }

    // First load immediately (optional but recommended)
    fetchKitchenData();

    // Auto refresh every 5 seconds
    setInterval(fetchKitchenData, 5000);

});

</script>

@endpush

@endsection
