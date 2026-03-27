@extends('admin.layouts.app')
@section('content')

 <div class="page-wrapper">

<!-- Start Content -->
<div class="content">

    <!-- Page Header -->
    <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
        <div class="flex-grow-1">
            <h3 class="mb-0">Reports <a href="{{ route('admin.reports.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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

    <!-- Tabs -->
    {{-- <ul class="nav nav-tabs nav-bordered nav-bordered-primary mb-4" role="tablist">
        <li class="nav-item">                                             
            <a href="earning-report.html" class="nav-link d-flex align-items-center active"><i class="icon-badge-dollar-sign me-2"></i>Earning Report</a>
        </li>
        <li class="nav-item">
            <a href="order-report.html" class="nav-link d-flex align-items-center"><i class="icon-list-todo me-2"></i>Order Report</a>
        </li>
        <li class="nav-item">
            <a href="sales-report.html" class="nav-link d-flex align-items-center"><i class="icon-shopping-bag me-2"></i>Sales Report</a>
        </li>
        <li class="nav-item">
            <a href="customer-report.html" class="nav-link d-flex align-items-center"><i class="icon-users me-2"></i>Customer Report</a>
        </li>
        <li class="nav-item">
            <a href="audit-report.html" class="nav-link d-flex align-items-center"><i class="icon-hourglass me-2"></i>Audit Logs</a>
        </li>
    </ul>   --}}

                <ul class="nav nav-tabs nav-bordered nav-bordered-primary mb-4">
                    <li class="nav-item">                                             
                        <a href="javascript:void(0)" 
                        data-url="{{ route('admin.reports.index') }}" 
                        data-route="earning-report"
                        class="nav-link d-flex align-items-center first-tab">
                            <i class="icon-badge-dollar-sign me-2"></i>Earning Report
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="javascript:void(0)" 
                        data-url="{{ route('admin.order.report') }}" 
                        data-route="order-report"
                        class="nav-link d-flex align-items-center">
                            <i class="icon-list-todo me-2"></i>Order Report
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="javascript:void(0)" 
                        data-url="{{ route('admin.sales.report') }}" 
                        data-route="sales-report"
                        class="nav-link d-flex align-items-center">
                            <i class="icon-shopping-bag me-2"></i>Sales Report
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="javascript:void(0)" 
                        data-url="{{ route('admin.customer.report') }}" 
                        data-route="customer-report"
                        class="nav-link d-flex align-items-center">
                            <i class="icon-users me-2"></i>Customer Report
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="javascript:void(0)" 
                        data-url="{{ route('admin.audit.report') }}" 
                        data-route="audit-report"
                        class="nav-link d-flex align-items-center">
                            <i class="icon-hourglass me-2"></i>Audit Logs
                        </a>
                    </li>
                </ul>

                <div id="tab-content"></div>
    <!-- Tabs -->

    <!-- card start -->
    <div class="card mb-0">
        <div class="card-body">
            
         <form id="filterForm" method="GET" action="{{ route('admin.reports.index') }}">
            <div class="border-bottom earning-report-filter-wrap">
                <div class="mb-3">
                    <label class="form-label">Start Date<span class="text-danger ms-1"></span></label>
                        <input type="date" 
                            name="start_date"
                            id="start_date"
                            class="form-control"
                            data-provider="flatpickr"
                            data-date-format="d/m/Y"
                            placeholder="dd/mm/yyyy"
                            value="{{ request('start_date') ?? '' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">End Date<span class="text-danger ms-1"></span></label>
                    <input type="date" 
                        class="form-control" 
                        name="end_date"
                        id="end_date"
                        data-provider="flatpickr"
                        data-date-format="d/m/Y"
                        placeholder="dd/mm/yyyy"
                        value="{{ request('end_date') ?? '' }}">
                </div><!-- end col -->
              
                <div class="report-filter">
                    <div class="mb-3">
                        <label class="form-label">Customer<span class="text-danger ms-1"></span></label>
                        <select name="customer" id="customer" class="form-select">
                            <option value=""> Select Customer</option>
                            @foreach($customers as $name)
                                <option value="{{ $name }}" @if(request('customer') == $name) selected @endif>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="report-filter">
                    <div class="mb-3">
                        <label class="form-label">Payment Method<span class="text-danger ms-1"></span></label>
                        <select name="payment_method" id="payment_method" class="form-select">
                            <option value="">Select Payment Method </option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" @if(request('payment_method') == $method) selected @endif>
                                    {{ ucfirst($method) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="report-filter">
                        <button type="submit" class="btn btn-primary ">Submit</button>
                </div> <!-- end col -->
            </div>

          </form>

            <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                <div class="search-input">
                    <span class="btn-searchset"><i class="icon-search fs-14"></i></span>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">

                    <!-- sort by -->
                    <div class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                        Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end p-3">
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" 
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">
                                            Newest
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest</a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'ascending' ? 'active' : '' }}">Ascending</a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'descending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'descending' ? 'active' : '' }}">Descending</a>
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
                            <th>Transaction ID</th>
                            <th>Order Date</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Payment Method</th>
                            <th>Grand Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach ($data as $item) --}}
                         @forelse($data['list'] as $item)
                          
                     <tr>
                        <td>{{ $item->transactions->first()?->id ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->order_date)->format('d-m-Y') }}</td>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->customer_name ?? '-' }}</td>
                        <td>{{ $item->order_type ?? '-' }}</td>
                        <td>{{ $item->transactions->first()->payment_method ?? '-' }}</td>
                        <td class="fw-medium text-dark">{{ $item->total }}</td>
                        <td>
                            <span class="badge badge-soft-success">
                                {{ $item->transactions->first()->payment_status ?? '-' }}
                            </span>
                        </td>
                    </tr>
                          
                        @endforeach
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
$(document).ready(function() {
    $('#filterForm').on('submit', function(e) {
        var startDate = $('#start_date').val();
        var endDate = $('#end_date').val();

        if (startDate && !endDate) {
            e.preventDefault(); // stop form submission
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Please select End Date!',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        }
    });
});
</script>


<script>
 $(document).ready(function () {
    // Remove active from all tabs
    $('.nav-link').removeClass('active');
    
    // Add active to the first-tab
    $('.first-tab').addClass('active');
    
    // Trigger click on the first-tab to load content
    $('.first-tab').trigger('click');

    // Your existing click handler
    $('.nav-link').click(function (e) {
        e.preventDefault();

        $('.nav-link').removeClass('active');
        $(this).addClass('active');

        let url = $(this).data('url');
        $('#tab-content').load(url);
    });
});


    </script>
@endsection