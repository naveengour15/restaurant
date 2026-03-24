@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content">

        <!-- Page Header -->
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Invoices <a href="{{ route('admin.invoices.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="icon-upload me-1"></i>Export
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li>
                            <a href="#" class="dropdown-item rounded">Export as PDF</a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item rounded">Export as Excel</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- card start -->
        <div class="card mb-0">
            <div class="card-body">
                <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                    <div class="search-input">
                        <span class="btn-searchset"><i class="icon-search fs-14"></i></span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">      
                        
                        <!-- filter -->
                        <a href="#" class="btn btn-white d-inline-flex align-items-center" data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas" aria-controls="filter-offcanvas">
                            <i class="icon-funnel me-2"></i>Filter
                        </a>

                        
                        <!-- sort by -->
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" class="dropdown-item">Newest</a>
                                </li>
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" class="dropdown-item">Oldest</a>
                                </li>
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending']) }}" class="dropdown-item">Ascending</a>
                                </li>
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'descending']) }}" class="dropdown-item">Descending</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- table start -->
                <div class="table-responsive table-nowrap">
                    <table class="table mb-0 border datatable">
                        <thead>
                            <tr>
                                <th>Invoice ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Order Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($data['list'] ?? []) as $order)
                                @php
                                    $invoiceId = $order->id ? ('#INV' . str_pad($order->id, 4, '0', STR_PAD_LEFT)) : '#INV-';
                                    $customerName = $order->customer_name
                                        ?: (optional($order->customer)->name ?? '-');
                                    $orderDate = $order->order_date ?? $order->created_at;
                                    $status = (string) ($order->status ?? '');
                                    $pstatus = optional($order->transactions->first())->payment_status ?? 'unpaid';
                                    $statusKey = strtolower($status);
                                    $statusClass = $statusKey === 'paid'
                                        ? 'badge-soft-success'
                                        : (in_array($statusKey, ['unpaid', 'pending'], true) ? 'badge-soft-warning' : 'badge-soft-secondary');
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ url('admin/invoice-details/'.$order->id) }}">{{ $invoiceId }}</a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="avatar avatar-sm avatar-rounded flex-shrink-0 me-2">
                                                <img src="{{ asset('adminAssests/img/placeholder-img.jpg') }}" alt="customer" class="img-fluid">
                                            </a>
                                            <h6 class="fs-14 fw-normal mb-0"><a href="#">{{ $customerName }}</a></h6>
                                        </div>
                                    </td>
                                    <td>{{ $orderDate ? \Carbon\Carbon::parse($orderDate)->format('d M Y') : '-' }}</td>
                                    <td>{{ $order->order_type ?? '-' }}</td>
                                    <td>&#8377; {{ number_format((float) ($order->total ?? 0), 2) }}</td>
                                    <td>
                                        <span class="badge {{ $statusClass }}">{{ $status ?: 'Unknown' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $statusClass }}">{{ $pstatus ?: 'Unknown' }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ url('admin/order-invoice/pdf/'.$order->id) }}" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-download"></i></a>
                                        <a href="{{ url('admin/invoice-details/'.$order->id) }}" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- table end -->
            </div>

        </div>
        <!-- card start -->
                        
    </div>
    <!-- End Content -->  

</div>

<!-- ========================
    End Page Content
========================= -->

<!-- Start Modal  -->
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                        <img src="assets/img/icons/trash-icon.svg" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Delete Confirmation</h4>
                <p class="mb-4">Are you sure you want to delete?</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                    <a href="invoices.html" class="btn btn-danger w-100">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  -->     

<!-- Start Filter -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
    <div class="offcanvas-header pb-0">
        <div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
            <h4 class="offcanvas-title mb-0">Filter</h4>
            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
        </div>
    </div>
    <div class="offcanvas-body d-flex flex-column pt-3">
    <form method="GET" action="{{ route('admin.invoices.index') }}" class="d-flex flex-column flex-grow-1">
        <div>
            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select class="select" name="customer_id">
                    <option value="">Select</option>
                    @foreach(($data['customers'] ?? []) as $customer)
                        @php
                            $customerLabel = $customer->name;
                            if (!empty($customer->mobile_number)) {
                                $customerLabel .= ' - ' . $customer->mobile_number;
                            }
                        @endphp
                        <option value="{{ $customer->id }}" {{ (string)($data['filters']['customer_id'] ?? '') === (string)$customer->id ? 'selected' : '' }}>{{ $customerLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Order Type</label>
                <select class="select" name="order_type">
                    <option value="">Select</option>
                    @foreach(($data['order_types'] ?? []) as $type)
                        <option value="{{ $type }}" {{ (string)($data['filters']['order_type'] ?? '') === (string)$type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date Range</label>
                <div class="daterangepick custom-date form-control w-auto d-flex align-items-center justify-content-between">
                    <span class="reportrange-picker"></span>
                    <i class="icon-calendar-fold text-gray-5 fs-14 text-end"></i>
                </div>
                <input type="hidden" name="date_from" value="{{ $data['filters']['date_from'] ?? '' }}">
                <input type="hidden" name="date_to" value="{{ $data['filters']['date_to'] ?? '' }}">
            </div>


            <div class="mb-3">
                <label class="form-label">Status</label>
                <select class="select" name="status">
                    <option value="">Select</option>
                    <option value="Paid" {{ ($data['filters']['status'] ?? '') === 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option value="UnPaid" {{ ($data['filters']['status'] ?? '') === 'UnPaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="Pending" {{ ($data['filters']['status'] ?? '') === 'Pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 mt-auto border-0">
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-light w-100">Reset</a>
            <button type="submit" class="btn btn-primary w-100">Apply</button>
        </div>
    </form>
</div>
</div>
<!-- End Filter -->


@endsection

@push('scripts')
<script>
$(function () {
    const $picker = $('.daterangepick');
    if (!$picker.length || !window.moment) return;

    const $from = $('input[name="date_from"]');
    const $to = $('input[name="date_to"]');
    const initialFrom = $from.val() ? moment($from.val(), 'YYYY-MM-DD') : moment().subtract(29, 'days');
    const initialTo = $to.val() ? moment($to.val(), 'YYYY-MM-DD') : moment();

    function updateLabel(start, end) {
        $picker.find('.reportrange-picker').text(`${start.format('D MMM YY')} - ${end.format('D MMM YY')}`);
    }

    $picker.daterangepicker({
        startDate: initialFrom,
        endDate: initialTo,
        autoUpdateInput: false,
        locale: { cancelLabel: 'Clear' }
    }, function (start, end) {
        updateLabel(start, end);
    });

    updateLabel(initialFrom, initialTo);

    $picker.on('apply.daterangepicker', function (ev, picker) {
        $from.val(picker.startDate.format('YYYY-MM-DD'));
        $to.val(picker.endDate.format('YYYY-MM-DD'));
        updateLabel(picker.startDate, picker.endDate);
    });

    $picker.on('cancel.daterangepicker', function () {
        $from.val('');
        $to.val('');
        $picker.find('.reportrange-picker').text('Select range');
    });
});
</script>
@endpush


