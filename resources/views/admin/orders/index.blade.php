@extends('admin.layouts.app')

@section('content')
@php
    $orders = $data['orders'] ?? collect();
    if (!($orders instanceof \Illuminate\Support\Collection)) {
        $orders = collect($orders);
    }

    $filters = $data['filters'] ?? ['q' => ''];
    $searchValue = (string) ($filters['q'] ?? '');
    $dateFrom = (string) ($filters['date_from'] ?? '');
    $dateTo = (string) ($filters['date_to'] ?? '');

    $normalizeStatus = static function ($status) {
        return strtolower(trim((string) $status));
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
                <a href="{{ route('admin.pos.index') }}" class="btn btn-primary d-inline-flex align-items-center">
                    <i class="icon-circle-plus me-1"></i>Add New
                </a>
            </div>
        </div>

        <div class="row orders-list-four">
            <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">Confirmed</span>
                                <h4 class="mb-0">{{ $confirmedCount }}</h4>
                            </div>
                            <div class="avatar bg-soft-secondary fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-bookmark-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">Pending</span>
                                <h4 class="mb-0">{{ $pendingCount }}</h4>
                            </div>
                            <div class="avatar bg-soft-primary fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-circle-arrow-out-down-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">Processing</span>
                                <h4 class="mb-0">{{ $processingCount }}</h4>
                            </div>
                            <div class="avatar bg-soft-orange fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-loader"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">Out For Delivery</span>
                                <h4 class="mb-0">{{ $outForDeliveryCount }}</h4>
                            </div>
                            <div class="avatar bg-soft-purple fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-bike"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <span class="fs-13 fw-medium mb-1 d-block">Delivered</span>
                                <h4 class="mb-0">{{ $deliveredCount }}</h4>
                            </div>
                            <div class="avatar badge-soft-success fs-20 rounded-circle flex-shrink-0">
                                <i class="icon-send"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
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
                    <a href="#order-tab1" class="nav-link active" data-bs-toggle="tab">All Orders ({{ $orders->count() }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab2" class="nav-link" data-bs-toggle="tab">Pending ({{ $pendingOrders->count() }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab3" class="nav-link" data-bs-toggle="tab">In Progress ({{ $processingOrders->count() }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab4" class="nav-link" data-bs-toggle="tab">Completed ({{ $completedOrders->count() }})</a>
                </li>
                <li class="nav-item">
                    <a href="#order-tab5" class="nav-link" data-bs-toggle="tab">Cancelled ({{ $cancelledOrders->count() }})</a>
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
                </div>
                <input type="hidden" name="date_from" value="{{ $dateFrom }}">
                <input type="hidden" name="date_to" value="{{ $dateTo }}">
            </form>
        </div>

        <div class="tab-content">
            <div class="tab-pane show active" id="order-tab1">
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
            </div>

            <div class="tab-pane show" id="order-tab2">
                <div class="row">
                    @forelse($pendingOrders as $order)
                        @include('admin.orders.partials.order-card', ['order' => $order])
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">No pending orders.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="tab-pane show" id="order-tab3">
                <div class="row">
                    @forelse($processingOrders as $order)
                        @include('admin.orders.partials.order-card', ['order' => $order])
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">No in-progress orders.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="tab-pane show" id="order-tab4">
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

            <div class="tab-pane show" id="order-tab5">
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
@endsection

@push('scripts')
<script>

    
(function () {
var $searchInput = $('#searchInput');
var $searchForm = $('#ordersFilterForm');
var debounceTimer = null;

$searchInput.on('input', function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(function () {
        $searchForm.trigger('submit');
    }, 400);
});
})();




// $(function () {
//     const $picker = $('.daterangepick');
//     if (!$picker.length || !window.moment) {
//         return;
//     }

//     const $form = $('#ordersFilterForm');
//     const $from = $form.find('input[name="date_from"]');
//     const $to = $form.find('input[name="date_to"]');
//     const initialFrom = $from.val() ? moment($from.val(), 'YYYY-MM-DD') : null;
//     const initialTo = $to.val() ? moment($to.val(), 'YYYY-MM-DD') : null;
//     const pickerInstance = $picker.data('daterangepicker');

//     function updateLabel(start, end) {
//         $picker.find('.reportrange-picker').text(`${start.format('D MMM YY')} - ${end.format('D MMM YY')}`);
//     }

//     if (pickerInstance) {
//         if (initialFrom && initialTo) {
//             pickerInstance.setStartDate(initialFrom);
//             pickerInstance.setEndDate(initialTo);
//             updateLabel(initialFrom, initialTo);
//         } else {
//             updateLabel(pickerInstance.startDate, pickerInstance.endDate);
//         }
//     }

//     $picker.on('apply.daterangepicker', function (ev, picker) {
//         $from.val(picker.startDate.format('YYYY-MM-DD'));
//         $to.val(picker.endDate.format('YYYY-MM-DD'));
//         updateLabel(picker.startDate, picker.endDate);
//         $form.trigger('submit');
//     });

//     $picker.on('cancel.daterangepicker', function () {
//         $from.val('');
//         $to.val('');
//         $form.trigger('submit');
//     });
// });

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
</script>
@endpush
