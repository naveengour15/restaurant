@extends('admin.layouts.app')
@section('content')
    <div class="page-wrapper">

        <!-- Start Content -->
        <div class="content pb-0">
            @php
                $tenant = request()->tenant;
            @endphp

            <!-- Page Header -->
            <div class="d-flex align-items-center flex-wrap gap-3 mb-4">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Dashboard <a href="javascript:void(0);"
                            class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a>
                    </h3>
                </div>
                <div class="gap-2 d-flex align-items-center flex-wrap">


                    <div class="form-check form-switch">
                        <input class="form-check-input" id="onoffstatus" type="checkbox" name="online_status"
                            value=" {{ $online_status == 'online' ? 'Online' : 'Offline' }}"
                            {{ $online_status == 'online' ? 'checked' : '' }}>
                        <label class="form-check-label {{ $online_status == 'online' ? 'text-success' : 'text-danger' }}"
                            for="onoffstatus">
                            {{ $online_status == 'online' ? 'Online' : 'Offline' }}
                        </label>
                    </div>


                    @if (strtolower($tenant->latestBilling->plan_for) == 'pos')
                        <a href="#" class="btn btn-white d-inline-flex align-items-center"><i
                                class="icon-folder-sync me-2"></i>Sync Data</a>
                        <div class="dropdown">
                            <a href="javascript:void(0);"
                                class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                                data-bs-toggle="dropdown">
                                <i class="icon-upload me-2"></i>Export
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded">Export as PDF</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded">Export as Excel</a>
                                </li>
                            </ul>
                        </div>
                    @endif

                    <div
                        class="daterangepick custom-date form-control w-auto d-flex align-items-center justify-content-between">
                        <i class="icon-calendar-fold text-dark fs-14 me-2"></i>
                        <span class="reportrange-picker"></span>
                    </div>
                </div>
            </div>
            <!-- End Page Header -->
            @if (strtolower($tenant->latestBilling->plan_for) == 'menu')
                <div class="row">
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card z-1 w-100 overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="d-inline-flex align-items-center mb-2">{{ $total_categories }}</h4>
                                        <p class="mb-0">Total Categories</p>
                                    </div>
                                    <div
                                        class="avatar avatar-lg avatar-rounded bg-purple count-icon border-end border-purple border-2">
                                        <i class="icon-layers"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card z-1 w-100 overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="d-inline-flex align-items-center mb-2">{{ $total_subcategories }}</h4>
                                        <p class="mb-0">Total Sub Categories</p>
                                    </div>
                                    <div
                                        class="avatar avatar-lg avatar-rounded bg-purple count-icon border-end border-purple border-2">
                                        <i class="icon-layers"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card z-1 w-100 overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="d-inline-flex align-items-center mb-2">{{ $total_items }}</h4>
                                        <p class="mb-0">Total Items</p>
                                    </div>
                                    <div
                                        class="avatar avatar-lg avatar-rounded bg-purple count-icon border-end border-purple border-2">
                                        <i class="icon-layers"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card z-1 w-100 overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="d-inline-flex align-items-center mb-2">{{ $total_addons }}</h4>
                                        <p class="mb-0">Total Addons</p>
                                    </div>
                                    <div
                                        class="avatar avatar-lg avatar-rounded bg-purple count-icon border-end border-purple border-2">
                                        <i class="icon-layers"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endif


            @if (strtolower($tenant->latestBilling->plan_for) == 'pos' ||
                    strtolower($tenant->latestBilling->plan_for) == 'pos-normal')
                <div class="row">
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card z-1 w-100 overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="d-inline-flex align-items-center mb-2">{{ $total_orders }}<span
                                                class="badge badge-sm bg-success text-white rounded-pill ms-2">+12.5%</span>
                                        </h4>
                                        <p class="mb-0">Total Orders</p>
                                    </div>
                                    <div
                                        class="avatar avatar-lg avatar-rounded bg-purple count-icon border-end border-purple border-2">
                                        <i class="icon-box fs-24"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
            @endif
            @if (strtolower($tenant->latestBilling->plan_for) == 'pos')
                <div class="col-xl-3 col-md-6 d-flex">
                    <div class="card z-1 w-100 overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="d-inline-flex align-items-center mb-2">₹ {{ $total_sales }}<span
                                            class="badge badge-sm bg-success text-white rounded-pill ms-2">+12.5%</span>
                                    </h4>
                                    <p class="mb-0">Total Sales</p>
                                </div>
                                <div
                                    class="avatar avatar-lg avatar-rounded bg-primary count-icon border-end border-primary border-2">
                                    <i class="icon-badge-dollar-sign fs-24"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex">
                    <div class="card z-1 w-100 overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="d-inline-flex align-items-center mb-2">₹ {{ $average_value }} <span
                                            class="badge badge-sm bg-danger text-white rounded-pill ms-2">-8.5%</span></h4>
                                    <p class="mb-0">Average Value</p>
                                </div>
                                <div
                                    class="avatar avatar-lg avatar-rounded bg-orange count-icon border-end border-orange border-2">
                                    <i class="icon-diamond-percent fs-24"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex">
                    <div class="card z-1 w-100 overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="d-inline-flex align-items-center mb-2">{{ $total_reservation }}<span
                                            class="badge badge-sm bg-success text-white rounded-pill ms-2">+12.5%</span>
                                    </h4>
                                    <p class="mb-0">Reservations</p>
                                </div>
                                <div
                                    class="avatar avatar-lg avatar-rounded bg-success count-icon border-end border-success border-2">
                                    <i class="icon-calendar-fold fs-24"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
        </div>
        @endif


        @if (strtolower($tenant->latestBilling->plan_for) == 'pos' ||
                strtolower($tenant->latestBilling->plan_for) == 'pos-normal')
            <div class="row">

                <div class="col-xxl-8 col-xl-7 col-lg-12 d-flex">
                    <div class="card flex-fill w-100">
                        <div class="card-body pb-0">
                            <div
                                class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i
                                            class="icon-dollar-sign"></i></div>
                                    <h5 class="mb-0">Total Revenue</h5>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="btn btn-sm btn-white dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
                                        Weekly
                                    </a>
                                    <ul class="dropdown-menu p-3">
                                        <li>
                                            <a href="javascript:void(0);" class="dropdown-item">Weekly</a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);" class="dropdown-item">Monthly</a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);" class="dropdown-item">Yearly</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary me-2">
                                        <i class="icon-arrow-up fs-20"></i>
                                    </div>
                                    <div>
                                        <p class="mb-1">Total Revenue</p>
                                        <h4 class="mb-0 total_revenue">₹ 0</h4>
                                    </div>
                                </div>
                                <p class="d-inline-flex align-items-center mb-0"><i
                                        class="icon-square text-primary me-1"></i>Revenue</p>
                            </div>
                            <div id="revenue-chart"></div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-xl-5 col-lg-12 d-flex">
                    <div class="card flex-fill w-100">
                        <div class="card-body">
                            <div
                                class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i
                                            class="icon-donut"></i></div>
                                    <h5 class="mb-0">Top Selling Item</h5>
                                </div>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="btn btn-sm btn-white dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
                                        All
                                    </a>
                                    <ul class="dropdown-menu p-3">
                                        <li>
                                            <a href="javascript:void(0);" class="dropdown-item">All</a>
                                        </li>
                                        @foreach ($items as $item)
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item"
                                                    data-id="{{ $item->id }}">{{ $item->item_name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            @if (count($max_order_items) > 0)
                                @foreach ($max_order_items as $item)
                                    @if ($loop->first)
                                        {{-- Most Ordered Highlight --}}
                                        <div
                                            class="badge badge-soft-success text-start d-flex align-items-center text-wrap px-3 py-2 mb-3">
                                            <img src="{{ asset('adminAssests/img/items/food-01.jpg') }}" alt="icon"
                                                class="img-fluid me-2" style="width:50px">
                                            Most Ordered : {{ $item->item->item_name ?? 'N/A' }}
                                        </div>
                                    @endif

                                    {{-- All Items List --}}
                                    <div class="d-flex align-items-center border rounded p-2 mb-3">
                                        <a href="#" class="avatar avatar-lg avatar-rounded me-2">
                                            <img src="{{ asset('adminAssests/img/items/food-01.jpg') }}" alt="food"
                                                class="img-fluid">
                                        </a>
                                        <div>
                                            <h6 class="fs-14 fw-semibold mb-1">
                                                <a href="#">
                                                    <span class="text-body">#{{ $loop->iteration }}</span>
                                                    {{ $item->item->item_name ?? 'N/A' }}
                                                </a>
                                            </h6>
                                            <p class="fs-13 mb-0">
                                                No of Orders : {{ $item->total_qty }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center text-muted">
                                    No data found
                                </div>
                            @endif
                            {{-- <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fs-14 fw-semibold mb-0"><span class="text-body">#3</span> Grilled Chicken</h6>
                        <div class="d-flex align-items-center gap-4 w-50">
                            <div class="progress-stacked progress-sm w-100">
                                <div class="progress-bar bg-secondary" role="progressbar" style="width: 70%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="fs-14 text-dark fw-medium mb-0">175</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fs-14 fw-semibold mb-0"><span class="text-body">#4</span> Lemon Mint Juice</h6>
                        <div class="d-flex align-items-center gap-4 w-50">
                            <div class="progress-stacked progress-sm w-100">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 55%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="fs-14 text-dark fw-medium mb-0">160</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-0">
                        <h6 class="fs-14 fw-semibold mb-0"><span class="text-body">#5</span> Chicken Taco</h6>
                        <div class="d-flex align-items-center gap-4 w-50">
                            <div class="progress-stacked progress-sm w-100">
                                <div class="progress-bar bg-purple" role="progressbar" style="width: 35%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="fs-14 text-dark fw-medium mb-0">120</p>
                        </div>
                    </div> --}}
                        </div>
                    </div>
                </div>


           
            </div>
        @endif


        {{--     
    <div class="row">

        <div class="col-lg-6 col-xxl-4 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i class="icon-croissant"></i></div>
                            <h5 class="mb-0">Category Statistics</h5>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="btn btn-sm btn-white dropdown-toggle" data-bs-toggle="dropdown"  aria-haspopup="false" aria-expanded="false">
                                Weekly
                            </a>					
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Weekly</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Monthly</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Yearly</a>
                                </li>
                            </ul>
                        </div>		
                    </div>
                    <div id="category-chart"></div>

                    <div class="d-flex align-items-center justify-content-between border-bottom p-2">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-sm avatar-rounded bg-primary me-2">
                                <i class="icon-shopping-bag"></i>
                            </span>
                            <h6 class="fs-14 fw-medium mb-0">Take Away</h6>
                        </div>
                        <p class="fw-medium mb-0">4898 Orders</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between border-bottom p-2">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-sm avatar-rounded bg-secondary me-2">
                                <i class="icon-wine"></i>
                            </span>
                            <h6 class="fs-14 fw-medium mb-0">Reservation</h6>
                        </div>
                        <p class="fw-medium mb-0">4587 Orders</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-2 pb-0">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-sm avatar-rounded bg-success me-2">
                                <i class="icon-check-check"></i>
                            </span>
                            <h6 class="fs-14 fw-medium mb-0">Delivery</h6>
                        </div>
                        <p class="fw-medium mb-0">3565 Orders</p>
                    </div>
                </div> 
            </div> 
        </div> 

        <div class="col-lg-6 col-xxl-4 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-body"> 
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i class="icon-shopping-cart"></i></div>
                            <h5 class="mb-0">Active Orders</h5>
                        </div>
                        <a href="orders.html" class="btn btn-sm btn-white">Add New</a>			
                    </div>                            
                    <div class="d-flex align-items-sm-center justify-content-between gap-2 flex-column flex-sm-row mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-rounded me-2">
                                <img src="assets/img/user.jpg" alt="customer" class="img-fluid">
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fs-14 fw-semibold mb-1">Maria Gonzalez</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <p class="mb-0">Dine In</p>
                                    <span class="even-line"></span>
                                    <p class="mb-0">Table No : 3</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-purple">In Kitchen</span>
                        </div>
                    </div>                           
                    <div class="d-flex align-items-sm-center justify-content-between gap-2 flex-column flex-sm-row mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-rounded me-2">
                                <img src="assets/img/user.jpg" alt="customer" class="img-fluid">
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fs-14 fw-semibold mb-1">Andrew Fletcher</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <p class="mb-0">Reservation</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-danger">Cancelled</span>
                        </div>
                    </div>                           
                    <div class="d-flex align-items-sm-center justify-content-between gap-2 flex-column flex-sm-row mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-rounded me-2">
                                <img src="assets/img/user.jpg" alt="customer" class="img-fluid">
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fs-14 fw-semibold mb-1">Morgan Evans</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <p class="mb-0">Take Away</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-orange">Served</span>
                        </div>
                    </div>                           
                    <div class="d-flex align-items-sm-center justify-content-between gap-2 flex-column flex-sm-row mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-rounded bg-light border me-2">
                                <i class="icon-users-round fs-16 text-dark "></i>
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fs-14 fw-semibold mb-1">Walk in Customer</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <p class="mb-0">Dine In</p>
                                    <span class="even-line"></span>
                                    <p class="mb-0">Table No : 3</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-purple">In Kitchen</span>
                        </div>
                    </div>                           
                    <div class="d-flex align-items-sm-center justify-content-between gap-2 flex-column flex-sm-row mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-rounded bg-light border me-2">
                                <i class="icon-users-round fs-16 text-dark "></i>
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fs-14 fw-semibold mb-1">Walk in Customer</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <p class="mb-0">Reservation</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-danger">Cancelled</span>
                        </div>
                    </div>
                    <a href="orders.html" class="btn btn-sm btn-secondary w-100">View All</a>
                </div> 
            </div> 
        </div> 

        <div class="col-lg-12 col-xxl-4 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i class="icon-chart-column-stacked"></i></div>
                            <h5 class="mb-0">Sales Performance</h5>
                        </div>
                        <a href="sales-report.html" class="btn btn-sm btn-white">View All</a>				
                    </div>
                    <div id="sales-chart" class="mb-xl-4 mb-3"></div>
                    <div class="d-flex align-items-center justify-content-between border rounded position-relative p-2 position-relative p-2 z-1 overflow-hidden mb-3">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-md avatar-rounded bg-indigo me-2">
                                <i class="icon-shopping-bag fs-16"></i>
                            </span>
                            <div>
                                <p class="mb-1">Total Orders</p>
                                <h6 class="mb-0">6589</h6>
                            </div>
                        </div>
                        <span class="badge bg-success text-white rounded-pill">+6%</span>
                        <img src="assets/img/bg/sale-bg.png" alt="bg" class="img-fluid z-n1 position-absolute start-0 top-0 custom-line-img">
                    </div>
                    <div class="d-flex align-items-center justify-content-between border rounded position-relative p-2 z-1 overflow-hidden mb-0">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-md avatar-rounded bg-success me-2">
                                <i class="icon-shield-check fs-16"></i>
                            </span>
                            <div>
                                <p class="mb-1">Total Sales</p>
                                <h6 class="mb-0">₹ 56589</h6>
                            </div>
                        </div>
                        <span class="badge bg-success text-white rounded-pill">+12%</span>
                        <img src="assets/img/bg/sale-bg.png" alt="bg" class="img-fluid z-n1 position-absolute start-0 top-0 custom-line-img">
                    </div>
                </div> 
            </div> 
        </div> 

    </div>
    
    <div class="row">

        <div class="col-xxl-4 col-lg-12 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-body pb-1">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i class="icon-file-clock"></i></div>
                            <h5 class="mb-0">Reservations</h5>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="btn btn-sm btn-white dropdown-toggle" data-bs-toggle="dropdown"  aria-haspopup="false" aria-expanded="false">
                                All Orders
                            </a>					
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">All Orders</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Pending</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">In Progress</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Completed</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Cancelled</a>
                                </li>
                            </ul>
                        </div>		
                    </div>
                    <div class="d-flex align-items-sm-center flex-column flex-sm-row gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 flex-fill">
                            <div class="bg-dark reservation-date rounded p-2 text-center flex-shrink-0">
                                <p class="text-white fw-semibold mb-0 position-relative">Nov 08 <span class="fs-13 fw-normal d-block mt-1">2025</span></p>
                            </div>
                            <div>
                                <h6 class="mb-2 fw-semibold">Elijah Thoms</h6>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <p class="d-flex align-items-center mb-0"><i class="icon-clock me-1 text-dark me-1"></i>10:45</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-sofa me-1 text-dark me-1"></i>2</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-users-round me-1 text-dark me-1"></i>2</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-success">Booked</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-sm-center flex-column flex-sm-row gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 flex-fill">
                            <div class="bg-dark reservation-date rounded p-2 text-center flex-shrink-0">
                                <p class="text-white fw-semibold mb-0 position-relative">Nov 12 <span class="fs-13 fw-normal d-block mt-1">2025</span></p>
                            </div>
                            <div>
                                <h6 class="mb-2 fw-semibold">Liam O'Connor</h6>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <p class="d-flex align-items-center mb-0"><i class="icon-clock me-1 text-dark me-1"></i>10:45</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-sofa me-1 text-dark me-1"></i>4</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-users-round me-1 text-dark me-1"></i>5</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-success">Booked</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-sm-center flex-column flex-sm-row gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 flex-fill">
                            <div class="bg-dark reservation-date rounded p-2 text-center flex-shrink-0">
                                <p class="text-white fw-semibold mb-0 position-relative">Nov 06 <span class="fs-13 fw-normal d-block mt-1">2025</span></p>
                            </div>
                            <div>
                                <h6 class="mb-2 fw-semibold">Michael Cate</h6>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <p class="d-flex align-items-center mb-0"><i class="icon-clock me-1 text-dark me-1"></i>10:45</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-sofa me-1 text-dark me-1"></i>8</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-users-round me-1 text-dark me-1"></i>6</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-success">Booked</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-sm-center flex-column flex-sm-row gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 flex-fill">
                            <div class="bg-dark reservation-date rounded p-2 text-center flex-shrink-0">
                                <p class="text-white fw-semibold mb-0 position-relative">Nov 04 <span class="fs-13 fw-normal d-block mt-1">2025</span></p>
                            </div>
                            <div>
                                <h6 class="mb-2 fw-semibold">James Smith</h6>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <p class="d-flex align-items-center mb-0"><i class="icon-clock me-1 text-dark me-1"></i>10:45</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-sofa me-1 text-dark me-1"></i>8</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-users-round me-1 text-dark me-1"></i>5</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-purple">Paid</span>
                        </div>
                    </div>
                        <div class="d-flex align-items-sm-center flex-column flex-sm-row gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 flex-fill">
                            <div class="bg-dark reservation-date rounded p-2 text-center flex-shrink-0">
                                <p class="text-white fw-semibold mb-0 position-relative">Nov 02 <span class="fs-13 fw-normal d-block mt-1">2025</span></p>
                            </div>
                            <div>
                                <h6 class="mb-2 text-truncate fw-semibold">Walk in Customer</h6>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <p class="d-flex align-items-center mb-0"><i class="icon-clock me-1 text-dark me-1"></i>10:45</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-sofa me-1 text-dark me-1"></i>2</p>
                                    <span class="even-line"></span>
                                    <p class="d-flex align-items-center mb-0"><i class="icon-users-round me-1 text-dark me-1"></i>5</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge badge-soft-danger">Cancelled</span>
                        </div>
                    </div>
                    
                </div> 
            </div> 
        </div> 

        <div class="col-xxl-4 col-lg-6 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i class="icon-concierge-bell"></i></div>
                            <h5 class="mb-0">Tables Available</h5>
                        </div>
                        <a href="table.html" class="btn btn-sm btn-white">View All</a>				
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6 d-flex">
                            <div class="border p-3 rounded w-100 d-flex align-items-center justify-content-center">
                                <div class="position-relative text-center">
                                    <img src="assets/img/tables/tables-17.svg" alt="reservation" class="img-fluid custom-line-img">
                                    <div class="position-absolute top-50 start-50 w-100 translate-middle text-center">
                                        <h6 class="fs-12 fw-semibold mb-1">Table 01</h6>
                                        <p class="fs-12 mb-0">Guests : 6</p>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        
                        <div class="col-sm-6 d-flex">
                            <div class="border p-3 rounded w-100 d-flex align-items-center justify-content-center">
                                <div class="position-relative text-center">
                                    <img src="assets/img/tables/tables-18.svg" alt="reservation" class="img-fluid custom-line-img">
                                    <div class="position-absolute top-50 start-50 w-100 translate-middle text-center">
                                        <h6 class="fs-12 fw-semibold mb-1">Table 02</h6>
                                        <p class="fs-12 mb-0">Guests : 6</p>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        
                        <div class="col-sm-6 d-flex">
                            <div class="border p-3 rounded w-100 d-flex align-items-center justify-content-center">
                                <div class="position-relative text-center">
                                    <img src="assets/img/tables/tables-19.svg" alt="reservation" class="img-fluid custom-line-img">
                                    <div class="position-absolute top-50 start-50 w-100 translate-middle text-center">
                                        <h6 class="fs-12 fw-semibold mb-1">Table 03</h6>
                                        <p class="fs-12 mb-0">Guests : 1</p>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        
                        <div class="col-sm-6 d-flex">
                            <div class="border p-3 rounded w-100 d-flex align-items-center justify-content-center">
                                <div class="position-relative text-center">
                                    <img src="assets/img/tables/tables-17.svg" alt="reservation" class="img-fluid custom-line-img">
                                    <div class="position-absolute top-50 start-50 w-100 translate-middle text-center">
                                        <h6 class="fs-12 fw-semibold mb-1">Table 04</h6>
                                        <p class="fs-12 mb-0">Guests : 6</p>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="col-sm-6 d-flex">
                            <div class="border p-3 rounded w-100 d-flex align-items-center justify-content-center">
                                <div class="position-relative text-center">
                                    <img src="assets/img/tables/tables-18.svg" alt="reservation" class="img-fluid custom-line-img">
                                    <div class="position-absolute top-50 start-50 w-100 translate-middle text-center">
                                        <h6 class="fs-12 fw-semibold mb-1">Table 05</h6>
                                        <p class="fs-12 mb-0">Guests : 6</p>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="col-sm-6 d-flex">
                            <div class="border p-3 rounded w-100 d-flex align-items-center justify-content-center">
                                <div class="position-relative text-center">
                                    <img src="assets/img/tables/tables-19.svg" alt="reservation" class="img-fluid custom-line-img">
                                    <div class="position-absolute top-50 start-50 w-100 translate-middle text-center">
                                        <h6 class="fs-12 fw-semibold mb-1">Table 06</h6>
                                        <p class="fs-12 mb-0">Guests : 14</p>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>

                </div> 
            </div> 
        </div> 

        <div class="col-xxl-4 col-lg-6 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xs shadow border text-dark fs-14 me-2"><i class="icon-bell"></i></div>
                            <h5 class="mb-0">Notifications</h5>
                        </div>
                    </div>
                    <h6 class="mb-3">Today</h6>
                    <div class="log-wrap">
                        <div class="position-relative log-item">
                            <div class="d-flex gap-2 flex-sm-row flex-column mb-3">
                                <span class="avatar avatar-rounded flex-shrink-0 position-relative z-2 badge-soft-primary border border-primary">
                                    <i class="icon-cooking-pot fs-16"></i>
                                </span>
                                <div class="w-100 overflow-hidden">
                                    <p class="text-truncate mb-1">New order from <span class="text-dark fw-medium">Table #12</span>  (3 items) </p>
                                    <p class="mb-0 fs-13 d-inline-flex align-items-center"><i class="icon-clock me-1"></i>20 min ago</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-sm-row flex-column mb-3">
                                <span class="avatar avatar-rounded flex-shrink-0 position-relative z-2 badge-soft-orange border border-orange">
                                    <i class="icon-shopping-cart"></i>
                                </span>
                                <div class="w-100 overflow-hidden">
                                    <p class="text-truncate mb-1">New order from <span class="text-dark fw-medium">Table #12</span>  (3 items) </p>
                                    <p class="mb-0 fs-13 d-inline-flex align-items-center"><i class="icon-clock me-1"></i>20 min ago</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-sm-row flex-column mb-3">
                                <span class="avatar avatar-rounded flex-shrink-0 position-relative z-2 badge-soft-success border border-success">
                                    <i class="icon-badge-dollar-sign fs-16"></i>
                                </span>
                                <div class="w-100 overflow-hidden">
                                    <p class="text-truncate mb-1">New order from <span class="text-dark fw-medium">Table #12</span>  (3 items) </p>
                                    <p class="mb-0 fs-13 d-inline-flex align-items-center"><i class="icon-clock me-1"></i>20 min ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h6 class="mb-3">Yesterday</h6>
                    <div class="log-wrap">
                        <div class="position-relative log-item">
                            <div class="d-flex gap-2 flex-sm-row flex-column mb-3">
                                <span class="avatar avatar-rounded flex-shrink-0 position-relative z-2 badge-soft-indigo border border-indigo">
                                    <i class="icon-calendar-fold fs-16"></i>
                                </span>
                                <div class="w-100 overflow-hidden">
                                    <p class="text-truncate mb-1">New order from <span class="text-dark fw-medium">Table #12</span>  (3 items) </p>
                                    <p class="mb-0 fs-13 d-inline-flex align-items-center"><i class="icon-clock me-1"></i>40 Hrs Ago</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-sm-row flex-column mb-0">
                                <span class="avatar avatar-rounded flex-shrink-0 position-relative z-2 badge-soft-danger border border-danger">
                                    <i class="icon-info fs-16"></i>
                                </span>
                                <div class="w-100 overflow-hidden">
                                    <p class="text-truncate mb-1">Low stock: Cheese <span class="text-dark fw-medium">(5 units left).</span></p>
                                    <p class="mb-0 fs-13 d-inline-flex align-items-center"><i class="icon-clock me-1"></i>40 Hrs Ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div> 
        </div> 

    </div> --}}

              <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Live Orders</h5>
                
                </div>

                <div class="card-body" id="live-orders">
                    <p class="text-muted">Loading...</p>
                </div>
                </div>

             
             
                <div class="modal fade" id="declineModal">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Reject Order</h5>
                            </div>
                            <div class="modal-body">
                                <label>Remark (Optional)</label>
                                <textarea id="decline_remark" class="form-control" placeholder="Enter remark (optional)"></textarea>

                                <input type="hidden" id="decline_order_id">
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button class="btn btn-danger" id="confirm-decline">OK</button>
                            </div>
                        </div>
                    </div>
                </div>

                

    </div>
    <!-- End Content -->
@endsection


@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://www.gstatic.com/charts/loader.js"></script>

    <!-- Moment.js (REQUIRED) -->
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <!-- DateRangePicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <!-- DateRangePicker JS -->
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        function loadRevenueChart(type = 'weekly') {
            let url = "{{ route('admin.revenue-data') }}" + "?type=" + type;

            fetch(url)
                .then(res => res.json())
                .then(res => {

                    var options = {
                        series: [{
                            name: 'Revenue',
                            data: res.data
                        }],
                        chart: {
                            height: 220,
                            type: 'bar',
                            toolbar: {
                                show: false
                            }
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                dataLabels: {
                                    position: 'top'
                                }
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            formatter: function(val) {
                                return "₹ " + val.toLocaleString();
                            },
                            offsetY: -20
                        },
                        xaxis: {
                            categories: res.labels
                        },
                        yaxis: {
                            labels: {
                                formatter: function(val) {
                                    return "₹ " + val.toLocaleString();;
                                }
                            }
                        },
                        colors: ['#0D76E1']
                    };
                    console.log(res.total_revenue);
                    $('.total_revenue').html("₹ " + res.total_revenue);
                    document.querySelector("#revenue-chart").innerHTML = "";
                    var chart = new ApexCharts(document.querySelector("#revenue-chart"), options);
                    chart.render();
                });
        }

        loadRevenueChart('weekly');

        $('.dropdown-item').click(function() {
            let type = $(this).text().toLowerCase();
            loadRevenueChart(type);
        });

        $('#onoffstatus').on('change', function() {
            let isChecked = $(this).is(':checked');
            let status = isChecked ? 'online' : 'offline';

            let label = $(this).next('label');

            if (isChecked) {
                label.text('Online')
                    .removeClass('text-danger')
                    .addClass('text-success');
            } else {
                label.text('Offline')
                    .removeClass('text-success')
                    .addClass('text-danger');
            }

            $.ajax({
                url: "{{ route('admin.update-online-status') }}",
                type: 'POST',
                data: {
                    online_status: status,
                    ajax: true,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    console.log(res);
                }
            });
        });

       

      //  LIVE ORDERS

        function loadOrders() {
            fetch("{{ route('admin.live-orders') }}")
            .then(res => res.json())
            .then(data => {

                let html = '';

                if(data.length === 0){
                    html = `<p class="text-center text-muted">No Orders</p>`;
                }

                //  YE WALA PART REPLACE HOGA
                data.forEach(order => {
                    let itemsHtml = '';

                    if(order.cart && order.cart.items){
                        order.cart.items.forEach(item => {
                            itemsHtml += `<li>${item.item_name} (x${item.item_qty})  - ₹${item.total}</li>`;
                        });
                    }

                    html += `
                        <div class="border rounded p-3 mb-3">
                            <h6>Order #${order.id}</h6>
                            <p>Status: ${order.status}</p>

                            <ul>${itemsHtml}</ul>

                            <button class="btn btn-success btn-sm accept-order" data-id="${order.id}">
                                Accept
                            </button>

                            <button class="btn btn-danger btn-sm decline-order" data-id="${order.id}">
                                Decline
                            </button>
                        </div>
                    `;
                });

                

        

                document.getElementById('live-orders').innerHTML = html;
            });
        }

        //  Auto refresh every 5 sec
        setInterval(loadOrders, 5000);
        loadOrders();


        //  ACCEPT
        $(document).on('click', '.accept-order', function() {
            let id = $(this).data('id');

            $.post("{{ route('admin.accept-order') }}", {
                id: id,
                _token: "{{ csrf_token() }}"
            }, function(res) {
                if(res.success){
                    loadOrders();
                }
            });
        });


        //  DECLINE

        $(document).on('click', '.decline-order', function() {
        let id = $(this).data('id');

        $('#decline_order_id').val(id); // hidden input me id set
        $('#declineModal').modal('show'); // popup open
     });

        $(document).on('click', '#confirm-decline', function() {

            let id = $('#decline_order_id').val();
            let remark = $('#decline_remark').val(); // optional

            $.post("{{ route('admin.decline-order') }}", {
                id: id,
                remark: remark,
                _token: "{{ csrf_token() }}"
            }, function(res) {
                if(res.success){
                    $('#declineModal').modal('hide'); // close modal
                    $('#decline_remark').val(''); // reset
                    loadOrders(); // refresh
                }
            });

        });

    </script>
@endpush
