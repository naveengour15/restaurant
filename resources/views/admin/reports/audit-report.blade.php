@extends('admin.layouts.app')
@section('content')

 <div class="page-wrapper">

<!-- Start Content -->
<div class="content">

    <!-- Page Header -->
    <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
        <div class="flex-grow-1">
            <h3 class="mb-0">Reports <a href="{{ route('admin.audit.report') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
    <ul class="nav nav-tabs nav-bordered nav-bordered-primary mb-4" role="tablist">
        <li class="nav-item">                                             
            <a href="{{ route('admin.reports.index') }}" class="nav-link d-flex align-items-center"><i class="icon-badge-dollar-sign me-2"></i>Earning Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.order.report') }}" class="nav-link d-flex align-items-center"><i class="icon-list-todo me-2"></i>Order Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.sales.report') }}" class="nav-link d-flex align-items-center"><i class="icon-shopping-bag me-2"></i>Sales Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.customer.report') }}" class="nav-link d-flex align-items-center"><i class="icon-users me-2"></i>Customer Report</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.audit.report') }}" class="nav-link d-flex align-items-center {{ request()->routeIs('admin.audit.report') ? 'active' : '' }}"><i class="icon-hourglass me-2"></i>Audit Logs</a>
        </li>
         <li class="nav-item">
            <a href="{{ route('admin.table.report') }}" class="nav-link d-flex align-items-center"><i class="icon-hourglass me-2"></i>Table Report</a>
        </li>
    </ul>  


    
    <!-- Tabs -->

    <!-- card start -->
      <div class="card mb-0">
        <div class="card-body schedule-timeline">
                   @foreach($data as $data)
                    <div class="flex-fill">
                        <div class="p-3">
                            <p class="fw-medium text-dark mb-1">
                                {{ $data->table_name }} {{ $data->action }} by
                                {{ $data->updated_by_name ?? 'N/A' }} ({{ $data->role->name ?? 'N/A' }})  {{ $data->table_name !== "pos_orders" ? "in Inventory" : "at POS Terminal" }}
                            </p>
                            <span>{{ $data->created_at->format('d M Y \a\t h:i A') }}</span>
                        </div>
                    </div>
                    @endforeach

       </div>
    </div>
    <!-- card start -->
                    
</div>
<!-- End Content -->  

</div>



@endsection