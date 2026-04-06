@extends('admin.layouts.app')
@section('content')

 <div class="page-wrapper">

<!-- Start Content -->
<div class="content">

    <!-- Page Header -->
    <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
        <div class="flex-grow-1">
            <h3 class="mb-0">Reports <a href="{{ route('admin.order.report') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
                        <a href="#" class="dropdown-item rounded" id="orderExport">Export as Excel</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <!-- Tabs -->
    <ul class="nav nav-tabs nav-bordered nav-bordered-primary mb-4" role="tablist">
        <li class="nav-item">                                             
            <a href="{{ route('admin.reports.index') }}" class="nav-link d-flex align-items-center"><i class="icon-badge-dollar-sign me-2"></i>Earning Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.order.report') }}" class="nav-link d-flex align-items-center {{ request()->routeIs('admin.order.report') ? 'active' : '' }}"><i class="icon-list-todo me-2"></i>Order Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.sales.report') }}" class="nav-link d-flex align-items-center"><i class="icon-shopping-bag me-2"></i>Sales Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.customer.report') }}" class="nav-link d-flex align-items-center"><i class="icon-users me-2"></i>Customer Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.audit.report') }}" class="nav-link d-flex align-items-center"><i class="icon-hourglass me-2"></i>Audit Logs</a>
        </li>

         <li class="nav-item">
            <a href="{{ route('admin.table.report') }}" class="nav-link d-flex align-items-center"><i class="icon-hourglass me-2"></i>Table Report</a>
        </li>
    </ul>  


    
    <!-- Tabs -->

    <!-- card start -->
    <div class="card mb-0">
        <div class="card-body">
            <form id="filterForm" method="GET" action="{{ route('admin.order.report') }}">
                <div class="row g-2 align-items-end border-bottom pb-3 mb-3">

                    <div class="col-md-2">
                        <label class="form-label small">Start Date</label>
                        <input type="date" name="start_date" id="start_date"
                            class="form-control form-control-sm"
                            value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small">End Date</label>
                        <input type="date" name="end_date" id="end_date"
                            class="form-control form-control-sm"
                            value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small">Customer</label>
                        <select name="customer" class="form-select form-select-sm">
                            <option value="">Customer</option>
                            @foreach($customers as $name)
                                <option value="{{ $name }}" {{ request('customer') == $name ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small">Payment</label>
                        <select name="payment_method" class="form-select form-select-sm">
                            <option value="">Payment</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" {{ request('payment_method') == $method ? 'selected' : '' }}>
                                    {{ ucfirst($method) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Status</option>
                            <option value="Delivered" {{ request('status') == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>

                    <!-- Wrap buttons in one col -->
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                    </div>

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
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Token No</th>
                            <th>Type</th>
                            <th>Menus</th>
                            <th>Grand Total</th>
                            <th>Order Status</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach ($data as $item) --}}
                         @forelse($data['list'] as $item)
                          
                     <tr>
                        <td>{{ $item->id ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->order_date)->format('d-m-Y') }}</td>
                        <td>{{ $item->customer_name ?? '-' }}</td>
                        <td>{{ $item->token_no ?? '-' }}</td>
                        <td>{{ $item->order_type ?? '-' }}</td>
                        <td>{{ $item->orderItems->count() ?? 0 }}</td>
                        
                         <td>{{ number_format($item->display_amount, 2) }}</td>
                        <td>
                            <span class="badge badge-soft-success">
                                {{ $item->transactions->first()->payment_status ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-soft-{{ $item->status == 'Delivered' ? 'success' : 'danger' }}">
                                {{ $item->status ?? '-' }}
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

    function validateDates() {
        let startDate = $('#start_date').val();
        let endDate = $('#end_date').val();

        if (startDate && !endDate) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Please select End Date!',
            });
            return false;
        }

        if (!startDate && endDate) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Please select Start Date!',
            });
            return false;
        }

        return true;
    }

    $('#filterForm').on('submit', function(e) {
        if (!validateDates()) {
            e.preventDefault();
        }
    });
    
    $('#orderExport').on('click', function(e) {
        e.preventDefault(); 

      
        if (!validateDates()) {
            return;
        }

        
        let baseUrl = "{{ route('admin.orders.export') }}";

        let params = $('#filterForm').serialize();
      
        let finalUrl = baseUrl + '?' + params;

        console.log(finalUrl);

        window.location.href = finalUrl;
    });

});
</script>



@endsection