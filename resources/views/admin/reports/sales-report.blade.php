@extends('admin.layouts.app')
@section('content')

 <div class="page-wrapper">

<!-- Start Content -->
<div class="content">

    <!-- Page Header -->
    <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
        <div class="flex-grow-1">
            <h3 class="mb-0">Reports <a href="{{ route('admin.sales.report') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
                        <a href="#" class="dropdown-item rounded" id="salesExport">Export as Excel</a>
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
            <a href="{{ route('admin.order.report') }}" class="nav-link d-flex align-items-center"><i class="icon-list-todo me-2"></i>Order Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.sales.report') }}" class="nav-link d-flex align-items-center {{ request()->routeIs('admin.sales.report') ? 'active' : '' }}"><i class="icon-shopping-bag me-2"></i>Sales Report</a>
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
            
           <form id="filterForm" method="GET" action="{{ route('admin.sales.report') }}">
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
                                <label class="form-label">Category</label>
                                <select name="category" id="category" class="form-select">
                                    <option value=""> Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category }}" 
                                        {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                                </select>
                            </div>
                        </div>
                    
                        <div class="report-filter">
                            <div class="mb-3">
                                    <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                            </div> 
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
                                <th>S.No</th>
                                <th>Date</th>
                                <th>Main Category</th>
                                <th>Category</th>
                                <th>Items Sold</th>
                                <th>Total Orders</th>
                                <th>Grand Total</th>
                                <th>Payment Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($data['list'] as $item)
                                <tr> 
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item['date'])->format('d-m-Y') }}</td>
                                    <td>{{ $item['main_category'] ?? '-' }}</td>
                                    <td>{{ $item['category'] ?? '-' }}</td>
                                    <td>{{ $item['items_sold'] }}</td>
                                    <td>{{ $item['total_orders'] }}</td>
                                    <td>{{ number_format($item['grand_total'], 2) }}</td>
                                    <td>
                                        <span class="badge {{ str_contains($item['status'], 'Delivered') ? 'bg-success' : 'bg-danger' }}">
                                            {{ $item['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
             
          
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
    
    $('#salesExport').on('click', function(e) {
        e.preventDefault(); 

      
        if (!validateDates()) {
            return;
        }

        
        let baseUrl = "{{ route('admin.sales.export') }}";

        let params = $('#filterForm').serialize();
      
        let finalUrl = baseUrl + '?' + params;

        console.log(finalUrl);

        window.location.href = finalUrl;
    });

});
</script>

@endsection