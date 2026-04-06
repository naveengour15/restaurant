<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Chaloonline | Restaurant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
	<meta name="keywords" content="">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('adminAssests/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/css/bootstrap.min.css') }}">
    <script src="{{ asset('adminAssests/js/theme-script.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/lucide/lucide.css') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/simplebar/simplebar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/select2/css/select2.min.css') }}">
	<link rel="stylesheet" href="{{ asset('adminAssests/plugins/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
</head>
<style>
    .category-slider .slick-slide {
    padding: 0 10px;   /* left-right gap */
}

.category-slider {
    margin: 0 -10px;   /* outer alignment fix */
}
</style>
<body>
    <!-- Begin Wrapper -->
    <div class="main-wrapper pos-wrapper">
    @php
        $tenant = request()->tenant; 
        $billing = $tenant->latestBilling;

        $gstTax =  getGstTax();

        $taxName = null;
        $taxPercentage = null;

        if(!empty($gstTax))
        {
          $taxName = $gstTax->name;
          $taxPercentage = $gstTax->percentage;
        }
    @endphp
    
        <!-- Navbar Header -->
        <div class="header">
            <div class="container-fluid">
                <div class="header-menu">
                    <div class="header-logo">
                        <a href="{{ route('admin.dashboard') }}" class="logo-dark"> <img style="max-height:30px;" src="{{ asset('adminAssests/img/logo.png') }}" alt="logo" class="img-fluid"></a>
                        <a href="{{ route('admin.dashboard') }}" class="logo-light"> <img src="{{ asset('adminAssests/img/logow.png') }}" alt="logo" class="img-fluid"></a>
                    </div>
                    <div class="navbar-header">
                        <a href="{{ route('admin.dashboard') }}" class="toggle-btn me-2"><i class="icon-grip"></i></a>
                        
                        <!-- Search -->
                        <div class="header-links d-lg-flex d-none">
                            <a href="{{ route('admin.pos.index') }}" class="d-inline-flex align-items-center active"><i class="icon-hand-platter me-1"></i>POS</a>
                            <a href="{{ route('admin.orders.index') }}" class="d-inline-flex align-items-center"><i class="icon-list-todo me-1"></i>Orders</a>
                            <a href="{{ route('admin.kitchens.index') }}" class="d-inline-flex align-items-center"><i class="icon-drumstick me-1"></i>Kitchen</a>
                            <a href="{{ route('admin.table-reservations.index') }}" class="d-inline-flex align-items-center"><i class="icon-file-clock me-1"></i>Reservation</a>
                            <a href="{{ route('admin.tables.index') }}" class="d-inline-flex align-items-center"><i class="icon-concierge-bell me-1"></i>Table</a>
                        </div>
                       

                        <ul class="header-notification">

                             <li class="d-none d-sm-flex">
                                <a href="#" class="btn btn-sm btn-primary d-inline-flex align-items-cente" >  <i class="icon-crown me-1"></i> @if ($billing)
                                    Plan: {{ $billing->plan_name }}
                                @else
                                @if (optional($tenant)->id)
                                    <a href=""
                                        class="badge text-bg-danger rounded-pill mb-1">Plan Expired</a>
                                @endif
                                @endif</a>
                            </li>
                            <li class="d-none d-sm-flex">
                                <a href="customer-report.html" class="btn btn-icon"  data-bs-toggle="tooltip" data-bs-placement="bottom" title="Report"><i class="icon-chart-column-stacked"></i></a>
                            </li>
                            
                           
                            <li>
                                <div>
                                    <button class="btn-icon profile-icon" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                       @if(!empty($tenant->favicon))
                                         <img src="{{ Storage::disk('s3')->url($tenant->favicon) }}" alt="img-fluid img-1">
                                        @else
                                         <img src="{{ asset('adminAssests/img/placeholder-img.jpg') }}" alt="img-fluid img-1">
                                        @endif
                                    </button>
                                    <div class="dropdown-menu p-0 dropdown-menu-end dropdown-menu-md mt-2">
                                        <div class="dropdown-header border-bottom p-3">
                                            <div class="d-flex align-items-center justify-content-between gap-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-lg avatar-rounded border border-success">
                                                        @if(!empty($tenant->logo))
                                                         <img src="{{ Storage::disk('s3')->url($tenant->logo) }}" class="rounded-circle" alt="logo">
                                                         @else
                                                        <img src="{{ asset('adminAssests/img/placeholder-img.jpg') }}" class="rounded-circle" alt="logo">
                                                        @endif
                                                    </div>
                                                    <div class="ms-2">
                                                        <h5 class="mb-1 fs-14 fw-semibold">{{$tenant->name}}</h5>
                                                        <span class="d-block fs-13">{{$tenant->email}}</span>
                                                    </div>
                                                </div>
                                                {{-- <span class="badge badge-soft-success">Pro</span> --}}
                                            </div>
                                        </div>
                                        <div class="p-3">

                                            <!-- Item-->
                                            <a href="{{ route('admin.store-settings.index') }}" class="dropdown-item">
                                                <i class="icon-warehouse me-2 fs-16 align-middle"></i>
                                                <span class="align-middle">Store Settings</span>
                                            </a>

                                            <!-- Item-->
                                            <a href="role-permission.html" class="dropdown-item">
                                                <i class="icon-shield-ellipsis me-2 fs-16 align-middle"></i>
                                                <span class="align-middle">Roles & Permisisons</span>
                                            </a>

                                            <!-- Item-->
                                            <a href="audit-report.html" class="dropdown-item">
                                                <i class="icon-clock-arrow-down me-2 fs-16 align-middle"></i>
                                                <span class="align-middle">Audit Logs</span>
                                            </a>

                                            <!-- Item-->
                                            <a href="users.html" class="dropdown-item">
                                                <i class="icon-user-pen me-2 fs-16 align-middle"></i>
                                                <span class="align-middle">Manage Staffs</span>
                                            </a>

                                        </div>
                                        <div class="p-3 border-top">
                                            <a href="{{ route('admin.logout') }}" class="btn btn-white btn-sm w-100">
                                                <i class="icon-log-in me-1"></i>Logout
                                            </a>
                                        </div>
                                    
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- Navbar Header -->
 <!-- Page Start-->
<div class="page-wrapper">
    <div class="content">

        <!-- start row -->
        <div class="row g-0">
            <div class="col-lg-8 pos-left">

                @php
                    $recentOrders = $data['recent_orders'] ?? collect();
                @endphp
                <div class="slider-wrapper mb-4 pb-4 border-bottom">
                    <div class="d-flex align-items-center flex-wrap gap-3 mb-4">
                        <h3 class="mb-0">Recent Orders</h3>
                        <div class="d-flex align-items-center flex-wrap justify-content-between gap-2 flex-fill">
                            <ul class="nav nav-tabs nav-tabs-solid border-0 align-items-center flex-wrap gap-2" role="tablist">
                                <li class="nav-item">
                                    <a href="#" class="nav-link active shadow-sm" data-bs-toggle="tab" data-bs-target="#all">All Orders</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab" data-bs-target="#table" data-order-type="Table">Table</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab" data-bs-target="#takeaway" data-order-type="Take Away">Take Away</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab" data-bs-target="#delivery" data-order-type="Delivery">Delivery</a>
                                </li>
                            </ul>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="slick-arrow all-prev"><i class="icon-arrow-left"></i></button>
                                <button type="button" class="slick-arrow all-next"><i class="icon-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="all">
                            @include('admin.pos.partials.recent-orders-slider', [
                                'sliderClass' => 'all-slider',
                                'orders' => $recentOrders,
                            ])
                        </div>

                        <div class="tab-pane fade" id="takeaway">
                            @include('admin.pos.partials.recent-orders-slider', [
                                'sliderClass' => 'takeaway-slider',
                                'orders' => $recentOrders->where('order_type', 'Take Away')->values(),
                            ])
                        </div>

                        <div class="tab-pane fade" id="delivery">
                            @include('admin.pos.partials.recent-orders-slider', [
                                'sliderClass' => 'delivery-slider',
                                'orders' => $recentOrders->where('order_type', 'Delivery')->values(),
                            ])
                        </div>

                        <div class="tab-pane fade" id="table">
                            @include('admin.pos.partials.recent-orders-slider', [
                                'sliderClass' => 'table-slider',
                                'orders' => $recentOrders->where('order_type', 'Table')->values(),
                            ])
                        </div>
                    </div>
                </div>

                @if(false)
                <div class="slider-wrapper mb-4 pb-4 border-bottom">
            
                    <div class="d-flex align-items-center flex-wrap gap-3 mb-4">
                            <h3 class="mb-0">Recent Orders</h3>   
                        <div class="d-flex align-items-center flex-wrap  justify-content-between gap-2 flex-fill">
                            <ul class="nav nav-tabs nav-tabs-solid border-0 align-items-center flex-wrap gap-2" role="tablist">
                                <li class="nav-item">                                             
                                    <a href="#" class="nav-link active shadow-sm" data-bs-toggle="tab" data-bs-target="#all">All Orders</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab" data-bs-target="#table" data-order-type="Table">Table</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab" data-bs-target="#takeaway" data-order-type="Take Away">Take Away</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab" data-bs-target="#delivery" data-order-type="Delivery">Delivery</a>
                                </li>
                            </ul>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="slick-arrow all-prev"><i class="icon-arrow-left"></i></button>
                                <button type="button" class="slick-arrow all-next"><i class="icon-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content">

                        <!-- Tab -->
                        <div class="tab-pane fade active show" id="all">

                            <div class="all-slider">					

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#56998</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Maria Gonzalez</h6>
                                                <p class="fs-13 mb-0">11:45 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Take Away</span>
                                                <div class="time badge bg-danger rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    -8 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-danger" style="width: 100%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>49:33</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#65698</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Liam O'Connor</h6>
                                                <p class="fs-13 mb-0 d-flex align-items-center gap-2">11:10 AM<span class="even-line"></span>Table</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-wine text-dark me-1"></i>Dine In</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    45 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 80%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>33:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#96589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Sophia Kim</h6>
                                                <p class="fs-13 mb-0">11:20 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    22 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 70%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>70:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 1 -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>			
                                
                            </div>

                        </div>

                        <!-- Tab -->
                        <div class="tab-pane fade" id="dinein">

                            <div class="dinein-slider">	

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#96589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Sophia Kim</h6>
                                                <p class="fs-13 mb-0">11:20 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-wine text-dark me-1"></i>Dine In</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    22 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 70%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>70:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#56998</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Maria Gonzalez</h6>
                                                <p class="fs-13 mb-0">11:45 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-wine text-dark me-1"></i>Dine In</span>
                                                <div class="time badge bg-danger rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    -8 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-danger" style="width: 100%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>49:33</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-wine text-dark me-1"></i>Dine In</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#65698</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Liam O'Connor</h6>
                                                <p class="fs-13 mb-0 d-flex align-items-center gap-2">11:10 AM<span class="even-line"></span>Table 1</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-wine text-dark me-1"></i>Dine In</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    45 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 80%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>33:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 1 -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-wine text-dark me-1"></i>Dine In</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>		
                                
                            </div>

                        </div>

                            <!-- Tab -->
                        <div class="tab-pane fade" id="takeaway">

                            <div class="takeaway-slider">	

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#56998</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Maria Gonzalez</h6>
                                                <p class="fs-13 mb-0">11:45 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Take Away</span>
                                                <div class="time badge bg-danger rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    -8 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-danger" style="width: 100%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>49:33</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Take Away</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 1 -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>	

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#96589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Sophia Kim</h6>
                                                <p class="fs-13 mb-0">11:20 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Take Away</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    22 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 70%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>70:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#65698</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Liam O'Connor</h6>
                                                <p class="fs-13 mb-0 d-flex align-items-center gap-2">11:10 AM<span class="even-line"></span>Table 1</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Take Away</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    45 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 80%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>33:00</p>
                                        </div>
                                    </div>
                                </div>	
                                
                            </div>

                        </div>

                        <!-- Tab -->
                        <div class="tab-pane fade" id="delivery">

                            <div class="delivery-slider">

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#65698</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Liam O'Connor</h6>
                                                <p class="fs-13 mb-0 d-flex align-items-center gap-2">11:10 AM<span class="even-line"></span>Table 1</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    45 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 80%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>33:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 1 -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>		

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#56998</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Maria Gonzalez</h6>
                                                <p class="fs-13 mb-0">11:45 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-danger rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    -8 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-danger" style="width: 100%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>49:33</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>	

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#96589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Sophia Kim</h6>
                                                <p class="fs-13 mb-0">11:20 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-check-check text-dark me-1"></i>Delivery</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    22 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 70%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>70:00</p>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>

                        </div>

                        <!-- Tab -->
                        <div class="tab-pane fade" id="table">

                            <div class="table-slider">

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#65698</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Liam O'Connor</h6>
                                                <p class="fs-13 mb-0 d-flex align-items-center gap-2">11:10 AM<span class="even-line"></span>Table 1</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-concierge-bell text-dark me-1"></i>Table</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    45 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 80%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>33:00</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 1 -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-concierge-bell text-dark me-1"></i>Table</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>		

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#56998</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Maria Gonzalez</h6>
                                                <p class="fs-13 mb-0">11:45 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-concierge-bell text-dark me-1"></i>Table</span>
                                                <div class="time badge bg-danger rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    -8 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-danger" style="width: 100%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>49:33</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#14589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">James Smith</h6>
                                                <p class="fs-13 mb-0">11:30 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-concierge-bell text-dark me-1"></i>Table</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    12 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 10%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>20:00</p>
                                        </div>
                                    </div>
                                </div>	

                                <!-- Item -->
                                <div class="slide-item">
                                    <div class="order-item">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                            <div>
                                                <p class="fs-12 mb-1">#96589</p>
                                                <h6 class="fs-14 fw-semibold mb-1">Sophia Kim</h6>
                                                <p class="fs-13 mb-0">11:20 AM</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark d-flex align-items-center mb-3"><i class="icon-concierge-bell text-dark me-1"></i>Table</span>
                                                <div class="time badge bg-success rounded-pill fs-12 fw-normal">
                                                    <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                                                    22 Mins
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="progress-item">
                                                <div class="progress-bar bg-success" style="width: 70%;"></div>
                                            </div>
                                            <p class="mb-0 fs-10 fw-normal d-flex align-items-center"><i class="icon-clock me-1"></i>70:00</p>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>

                        </div>

                      
                    </div>

                </div>

                @endif

                <div id="pos-menu">
                    @include('admin.pos.menu')
                </div>
            <div class="col-lg-4">
                <div class="pos-right">

                    <!-- Title  -->
                    <div class="p-3 d-flex align-items-center justify-content-between flex-wrap border-bottom">
                        {{-- <h6 class="mb-0">Order <span id="pos-order-ref">#-</span></h6> --}}
                        <p class="mb-0">{{ date('d M, Y h:i A') }}</p>  
                    </div>

                    <!-- Tabs  -->
                    <form id="pos-order-form">
                    <div class="item border-bottom">
                        <!-- Tabs -->
                        <ul class="nav nav-tabs nav-tabs-solid border-0 mb-3 align-items-center justify-content-between flex-wrap gap-1 pos-tab" role="tablist">
                            <li class="nav-item flex-fill">
                                <a href="#order-tab1" class="nav-link flex-fill justify-content-center shadow-sm tableorder active" data-bs-toggle="tab" data-order-type="Table"><i class="icon-land-plot"></i>Table </a>
                            </li>
                            <li class="nav-item flex-fill">
                                <a href="#order-tab2" class="nav-link justify-content-center shadow-sm" data-bs-toggle="tab" data-order-type="Take Away"><i class="icon-shopping-bag"></i>Take Away</a>
                            </li>
                           
                            <li class="nav-item flex-fill">
                                <a href="#order-tab3" class="nav-link flex-fill justify-content-center shadow-sm" data-bs-toggle="tab" data-order-type="Delivery"><i class="icon-check-check"></i>Delivery</a>
                            </li>
                        </ul> 

                        <div class="tab-content">

                            <div class="tab-pane show active" id="order-tab1">
                                <!-- tab 1 -->
                                <div class="row g-2">
                                    <div class="col-lg-5">
                                        <select id="pos-table-select" class="select" data-pos-table-select="1">
                                            <option value="">Select Table</option>
                                             @foreach(($data['tables'] ?? []) as $table)
                                                @php
                                                    $customerLabel = $table->table_name;
                                                @endphp
                                                <option value="{{ $table->id }}" >{{ $customerLabel }}</option>
                                                {{-- data-table-name="{{ $table->table_name }}" --}}
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="input-item d-flex align-items-center gap-2">
                                            <select class="select2" data-pos-customer-select="1">
                                                <option value="">Select Customer</option>
                                               @foreach(($data['customers']) as $customer)
                                                    @php
                                                        $customerLabel = $customer->name;
                                                        if (!empty($customer->mobile_number)) {
                                                            $customerLabel .= ' - ' . $customer->mobile_number;
                                                        }
                                                    @endphp
                                                    <option value="{{ $customer->id }}" data-customer-name="{{ $customer->name }}" data-customer-mobile="{{ $customer->mobile_number }}">{{ $customerLabel }}</option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button type="button" class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAb 2 -->
                            <div class="tab-pane" id="order-tab2">
                                <!-- Start row -->
                                <div class="row g-2">
                                    <div class="col-lg-11">
                                        <div class="input-item d-flex align-items-center gap-2">
                                                <select class="select2" data-pos-customer-select="1">
                                                <option value="">Select Customer</option>
                                                @foreach(($data['customers'] ?? []) as $customer)
                                                    @php
                                                        $customerLabel = $customer->name;
                                                        if (!empty($customer->mobile_number)) {
                                                            $customerLabel .= ' - ' . $customer->mobile_number;
                                                        }
                                                    @endphp
                                                    <option value="{{ $customer->id }}">{{ $customerLabel }}</option>
                                                     {{-- data-customer-name="{{ $customer->name }}" data-customer-mobile="{{ $customer->mobile_number }}" --}}
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button type="button" class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAb 3 -->
                            <div class="tab-pane show" id="order-tab3">
                                <!-- Start row -->
                                <div class="row g-2">
                                    <div class="col-lg-11">
                                        <div class="input-item d-flex align-items-center gap-2">
                                               <select class="select2" data-pos-customer-select="1">
                                                <option value="">Select Customer</option>
                                                @foreach(($data['customers'] ?? []) as $customer)
                                                    @php
                                                        $customerLabel = $customer->name;
                                                        if (!empty($customer->mobile_number)) {
                                                            $customerLabel .= ' - ' . $customer->mobile_number;
                                                        }
                                                    @endphp
                                                    <option value="{{ $customer->id }}">{{ $customerLabel }}</option>
                                                    {{-- data-customer-name="{{ $customer->name }}" data-customer-mobile="{{ $customer->mobile_number }}" --}}
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button type="button" class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    </form>

                    <!-- Ordered Item -->
                    <div class="p-3 border-bottom">
                        <div class="d-flex align-items-center justify-content-between mb-4 gap-2 flex-wrap">
                            <h6 class="mb-0">Ordered Menus</h6>
                            <p class="mb-0 d-flex align-items-center text-dark">Total Menus : <span id="pos-cart-count" class="d-flex align-items-center justify-content-center fs-14 btn btn-icon btn-xs rounded-circle border flex-shrink-0 ms-1 text-dark">0</span></p>
                        </div>

                        <div id="pos-cart-items">
                            <div class="text-center text-muted py-3">No items in cart.</div>
                        </div>

                        <div class="price-item">
                            <h6 class="mb-3">Payment Summary</h6>
                            <p class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-2">Sub Total<span id="pos-cart-subtotal" class="fw-medium text-dark">&#8377; 0.00</span> </p>
                            @if(!empty($gstTax))
                            <p class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">{{ $taxName }} ({{ $taxPercentage }}%)<span id="pos-cart-tax" class="fw-medium text-dark">&#8377; 0.00</span> </p>
                            @endif
                        </div>
                    </div>
                    <!-- Paid Item -->
                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <h5 class="mb-0">Amount to be Paid</h5>
                        <h5 id="pos-cart-total" class="mb-0">&#8377; 0.00</h5>
                    </div>

                    <!-- Order Item -->
                  <div class="p-3">

                    <!-- Main Action Buttons -->
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                          <button type="button" id="pos-new-order" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2"><i class="icon-files"></i> Draft to New Order</button>
                        </div>
                        <div class="col-6 send-to-kitchen">
                            <a href="#" id="send-to-kitchen" 
                            aria-disabled="true" tabindex="-1"
                            class="btn btn-warning w-100 d-flex align-items-center justify-content-center gap-2 disabled">
                                <i class="icon-chef-hat"></i> Send to Kitchen
                            </a>
                            {{-- <span id="send-to-kitchen-badge" class="badge bg-dark text-uppercase d-none mt-2">Needs Table</span> --}}
                        </div>

                        <div class="col-6">
                            <a href="#" id="pos-place-order" aria-disabled="true" tabindex="-1"
                            class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 disabled d-none">
                                <i class="icon-pointer me-2"></i> Pay & Complete Order
                            </a>
                        </div>
                    </div>

                    <!-- Secondary Buttons -->
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm js-pos-open-invoice">
                                <i class="icon-file-chart-column"></i> Invoice
                            </a>
                        </div>
                        {{-- <div class="col-sm-4">
                            <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm js-pos-print-receipt">
                                <i class="icon-printer"></i> Print Receipt
                            </a>
                        </div> --}}
                        <div class="col-sm-4">
                            <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm"
                            data-bs-toggle="modal" data-bs-target="#draft_details">
                                <i class="icon-files"></i> Draft
                            </a>
                        </div>
                    </div>

                </div>
                </div>
            </div>
        </div>
        <!-- end row -->

    </div>
</div>
<!-- Page Start-->

<!-- Order Modal  -->
<div class="modal fade" id="order_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-success-subtle shadow-lg">
                        <img src="{{ asset('adminAssests/img/icons/checked-img.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Order Sent to Kitchen</h4>
                <div class="d-flex align-items-center justify-content-center gap-2 mb-4">
                    <p class="mb-0"> Token No : <span id="pos-order-token" class="text-dark">-</span> </p>
                    <span class="even-line"></span>
                    <p class="mb-0"> Order ID : <span id="pos-order-id" class="text-dark">-</span> </p>
                </div>
                <div class="d-flex align-items-center justify-content-center gap-2 mb-4">
                    <p class="mb-0"> Order Type : <span id="pos-order-type" class="text-dark">-</span> </p>
                    <span class="even-line"></span>
                    <p class="mb-0"> Items : <span id="pos-order-items" class="text-dark">0</span> </p>
                </div>
                <div class="mb-4">
                    <p class="mb-0"> Total : <span id="pos-order-total" class="text-dark">&#8377; 0.00</span> </p>
                    <p class="mb-0"> Customer/Table/Room : <span id="pos-order-meta" class="text-dark">-</span> </p>
                </div>
                <div class="d-flex justify-content-between gap-2">
                    <a href="{{ route('admin.pos.index') }}" class="btn btn-light w-100">Close</a>
                    <a href="{{ route('admin.pos.index') }}" class="btn btn-primary w-100">Print Token</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  --> 

<!-- Add Note modal -->
<div class="modal fade" id="add_notes">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Add Note</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <form action="https://dreamspos.dreamstechnologies.com/food-pos/html/pos1.html">
                <div class="modal-body">                         
                    <label class="form-label">Notes<span class="text-danger"> *</span></label>
                    <textarea rows="4" class="form-control"></textarea>
                    <p class="fw-medium mb-0 mt-1">Add Minimum 200 Characters</p>
                </div>
                <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                    <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary w-100 m-0">Add Note</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Details modal -->
<div class="modal fade" id="items_details" data-details-url="{{ route('admin.pos.itemDetails', ['item' => '__ID__']) }}">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 justify-content-end">
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body p-4" id="items-details-content">
                <div class="text-center text-muted py-5">Select an item to view details.</div>
            </div>
        </div>
    </div>
</div>
<!-- Transactions Details modal -->
<div class="modal fade" id="transactions_details">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Transactions</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body p-4">

                <ul class="nav nav-tabs nav-tabs-solid border-0 mb-3 pb-3 border-bottom align-items-center flex-wrap gap-3" role="tablist">
                    <li class="nav-item">                                             
                        <a href="#order-tab15" class="nav-link active shadow-sm fw-medium d-flex  gap-2 align-items-center" data-bs-toggle="tab"><i class="icon-circle-dollar-sign"></i>Sale</a>
                    </li>
                    <li class="nav-item">
                        <a href="#order-tab16" class="nav-link shadow-sm fw-medium d-flex align-items-center gap-2" data-bs-toggle="tab"><i class="icon-file-scan"></i>Draft</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                    <div class="input-group input-group-flat w-auto">
                        <input type="text" id="pos-transactions-drafts-search" class="form-control" placeholder="Search">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div>
                    <!-- sort by -->
                    <div class="dropdown">
                        <a href="javascript:void(0);" id="pos-transactions-drafts-sort-label" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                            Sort by : Newest
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3">
                            <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Newest</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Oldest</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Ascending</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Descending</a>
                                </li>
                        </ul>
                    </div>
                </div>

                <div class="tab-content">
                    <div class="tab-pane show active" id="order-tab15">
                        <!-- table start -->
                        <div class="table-responsive table-nowrap">
                            <table class="table mb-0 border">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Ref</th>
                                        <th>Customer</th>
                                        <th>Grand Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23588</td>
                                        <td>Walk-in Customer</td>
                                        <td>
                                            &#8377; 34.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23587</td>
                                        <td>Sue Allen</td>
                                        <td>&#8377; 78.20</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23586</td>
                                        <td>Frank Barrett</td>
                                        <td>&#8377; 45.10</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23585</td>
                                        <td>Kelley Davis</td>
                                        <td>&#8377; 92.80</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23584</td>
                                        <td>Jim Vickers</td>
                                        <td>&#8377; 61.40</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23583</td>
                                        <td>Nancy Chapman</td>
                                        <td>&#8377; 57.20</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23582</td>
                                        <td>Ron Jude</td>
                                        <td>&#8377; 45.30</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            31 Oct 2025
                                        </td>
                                        <td>#23581</td>
                                        <td>Andrea Aponte</td>
                                        <td>&#8377; 72.60</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            31 Oct 2025
                                        </td>
                                        <td>#23580</td>
                                        <td>David Belcher</td>
                                        <td>&#8377; 32.10</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            31 Oct 2025
                                        </td>
                                        <td>#23579</td>
                                        <td>Julie Kangas</td>
                                        <td>&#8377; 40.30</td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-printer"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                        <!-- table end -->
                    </div>

                    <div class="tab-pane show" id="order-tab16">
                        <!-- table start -->
                        <div class="table-responsive table-nowrap">
                            <table class="table mb-0 border">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Ref</th>
                                        <th>Customer</th>
                                        <th>Grand Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            01 Dec 2025
                                        </td>
                                        <td>#23588</td>
                                        <td>Walk-in Customer</td>
                                        <td>
                                            &#8377; 34.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23588</td>
                                        <td>Walk-in Customer</td>
                                        <td>
                                            &#8377; 34.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23587</td>
                                        <td>Sue Allen</td>
                                        <td>
                                            &#8377; 54.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23586</td>
                                        <td>Frank Barrett</td>
                                        <td>
                                            &#8377; 94.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23584</td>
                                        <td>Kelley Davis</td>
                                        <td>
                                            &#8377; 14.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23588</td>
                                        <td>Walk-in Customer</td>
                                        <td>
                                            &#8377; 34.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23588</td>
                                        <td>Jim Vickers</td>
                                        <td>
                                            &#8377; 19.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23582</td>
                                        <td>Nancy Chapman</td>
                                        <td>
                                            &#8377; 34.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            31 Dec 2025
                                        </td>
                                        <td>#23579</td>
                                        <td>Ron Jude</td>
                                        <td>
                                            &#8377; 34.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            01 Nov 2025
                                        </td>
                                        <td>#23588</td>
                                        <td>Walk-in Customer</td>
                                        <td>
                                            &#8377; 34.50
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-printer"></i></a>
                                        </td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                        <!-- table end -->
                    </div>
            </div>

        </div>
    </div>
</div>
</div>

<!-- Draft Details modal -->
<div class="modal fade" id="draft_details">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">In Progress</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body p-4">

                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                    <div class="input-group input-group-flat w-auto">
                        <input type="text" id="pos-drafts-search" class="form-control" placeholder="Search">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div>

                    <!-- sort by -->
                    <div class="dropdown">
                        <a href="javascript:void(0);" id="pos-drafts-sort-label" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                            Sort by : Newest
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3">
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item js-pos-drafts-sort" data-sort="newest">Newest</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item js-pos-drafts-sort" data-sort="oldest">Oldest</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item js-pos-drafts-sort" data-sort="asc">Ascending</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item js-pos-drafts-sort" data-sort="desc">Descending</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- table start -->
                <div class="table-responsive table-nowrap">
                    <table class="table mb-0 border">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Grand Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="pos-drafts-tbody">
                        </tbody>
                    </table>
                </div>
                <!-- table end -->                              

            </div>
        </div>
    </div>      
</div>

<!-- Print details modal -->
<div class="modal fade" id="print_reciept">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Print Reciept</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body"> 
                <!-- Item 1 -->
                <div class="mb-3 pb-3 border-bottom" id="pos-receipt-info-block">
                    <h5 class="mb-3 fs-16">Order Info</h5>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Date &amp; Time <span id="pos-receipt-datetime" class="fw-medium text-dark">-</span></h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Order No <span id="pos-receipt-order-no" class="fw-medium text-dark">-</span></h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">No of Items <span id="pos-receipt-items-count" class="fw-medium text-dark">0</span></h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Order Type <span id="pos-receipt-order-type" class="fw-medium text-dark">-</span></h6>
                </div>

                <!-- Item 2 -->
                <div class="mb-3 pb-3 border-bottom" id="pos-receipt-items-block">
                    <h5 class="mb-3 fs-16">Ordered Menus</h5>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Grilled Chicken &times;1 <span class="fw-medium text-dark">&#8377; 49</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Chicken Taco &times;2 <span class="fw-medium text-dark"> &#8377; 66</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Lobster Thermidor &times;1 <span class="fw-medium text-dark"> &#8377; 76</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Grilled Chicken &times;1 <span class="fw-medium text-dark"> &#8377; 62</span> </h6>
                </div>

                <!-- Item 3 -->
                <div class="mb-3 pb-3 border-bottom" id="pos-receipt-summary-block">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total<span class="fw-medium text-dark">&#8377; 267</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Tax (10%)<span class="fw-medium text-dark"> &#8377; 268</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Service Charge <span class="fw-medium text-dark"> &#8377; 15</span> </h6>
                </div>
                <h5 class="mb-0 d-flex align-items-center justify-content-between">Total <span>&#8377; 274</span></h5>
            </div>

            <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                <button type="button" id="pos-receipt-print-btn" class="btn btn-primary w-100 m-0">Print</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Customer modal -->
<div class="modal fade" id="add_customer">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Add Customer</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <form method="post" action="{{ route('admin.customers.store') }}" id="pos-add-customer-form">
                @csrf
                <input type="hidden" name="status" value="Active">
                <div class="modal-body pt-0">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="mobile_number" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>
                        <div class="col-lg-12">
                                <div>
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" name="dob">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div>
                                    <label class="form-label">Gender</label>
                                    <select class="select" name="gender">
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                    <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary w-100 m-0">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Customer modal -->
<div class="modal fade" id="edit_customer">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Edit Customer</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <form method="post" action="" id="pos-edit-customer-form">
                @csrf
                <input type="hidden" id="pos-edit-customer-id" value="">
                <input type="hidden" name="status" id="pos-edit-customer-status" value="Active">
                <div class="modal-body pt-0">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pos-edit-customer-name" name="name" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="pos-edit-customer-mobile" name="mobile_number" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="pos-edit-customer-email" name="email">
                            </div>
                        </div>
                        <div class="col-lg-12">
                                <div>
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="pos-edit-customer-dob" name="dob">
                                </div>
                        </div>
                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Gender</label>
                                <select class="select" name="gender" id="pos-edit-customer-gender">
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                    <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary w-100 m-0">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Start Modal  -->
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                        <img src="{{ asset('adminAssests/img/icons/trash-icon.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Delete Confirmation</h4>
                <p class="mb-4" id="pos-delete-modal-message">Are you sure you want to delete?</p>
                <div class="d-flex justify-content-between gap-2">
                    <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                    <button type="button" class="btn btn-danger w-100" id="pos-delete-modal-confirm">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  --> 

<!-- View Invoices -->
<div class="modal fade" id="view_invoices">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 p-4 pb-3">
                <h5 class="modal-title">Invoice</h5>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>                                                 
                <div class="modal-body p-4 pt-1">             
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="mb-4">
                                <div class="row g-4 justify-content-between align-items-center border-bottom pb-4">
                                    <div class="col-md-6">
                                        <h6 id="pos-invoice-no" class="mb-2">-</h6>
                                        <h6>{{$tenant->name}}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-2 invoice-logo d-flex align-items-center justify-content-md-end justify-content-start">
                                            @if(!empty($tenant->logo))
                                                <img src="{{ Storage::disk('s3')->url($tenant->logo) }}"  width="130" class="img-fluid logo" alt="logo">
                                                @else
                                                <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" width="130" class="img-fluid logo" alt="logo">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="row g-4 justify-content-between align-items-center border-bottom pb-4">
                                    <div class="col-md-4">
                                        <h6 class="mb-2">Invoice From</h6>
                                        <p class="text-dark fw-semibold mb-2">{{$tenant->name}}</p>
                                        <p class="mb-2">{{$tenant->address}}</p>
                                        <p class="mb-0">Phone : {{$tenant->phone}}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-2">Bill To </h6>
                                        <p id="pos-invoice-billto" class="text-dark fw-semibold mb-2">-</p>
                                        <p id="pos-invoice-billto-meta" class="mb-2 text-muted">-</p>
                                        <p id="pos-invoice-billto-phone" class="mb-0">Phone : -</p>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center justify-content-md-center">
                                            <img src="{{ asset('adminAssests/img/invoices/paid-invoices.svg') }}" alt="paid-invoices-img">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <h6 class="mb-3">Items Details</h6>
                                <div class="table-responsive table-nowrap">
                                    <table class="table mb-0 border ">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Item Details</th>
                                                <th>Quantity</th>
                                                <th>Rate</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="pos-invoice-items">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="mb-0">
                                <div class="row g-4 justify-content-between align-items-center">
                                    <div class="col-md-6">
                                        <h6 class="mb-2">Terms and Conditions</h6>
                                        <div class="mb-4">
                                            <p class="mb-0">1. Goods once sold cannot be taken back or exchanged.</p>
                                            <p class="mb-0">2. We are not the manufacturers the company provides warranty</p>
                                        </div>
                                        <div class="px-3 py-2 bg-light">
                                            <p class="mb-0">Note : Please ensure payment is made within 7 days of invoice date.</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-6">
                                        <div class="mb-3">
                                            <div class="row align-items-center pb-3 border-bottom">
                                                <div class="col-6">
                                                    <p class="text-dark fw-semibold mb-3">Sub Total</p>
                                                    @if(!empty($gstTax))
                                                    <p class="text-dark fw-semibold mb-0">{{ $taxName }} ({{$taxPercentage}}%)</p>
                                                    @endif
                                                </div>
                                                <div class="col-6 text-end">
                                                    <p id="pos-invoice-subtotal" class="text-dark fw-semibold mb-3">-</p>
                                                    <p id="pos-invoice-tax" class="text-dark fw-semibold mb-0">-</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between algin-item-center">
                                            <h6>Total (&#8377; )</h6>
                                            <h6 id="pos-invoice-total">-</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center algin-item-center">
                        <div class="d-flex justify-content-center algin-item-center flex-wrap gap-3">
                            <button type="button" class="btn btn-white d-flex align-items-center"><i class="icon-download me-1"></i>Download PDF</button>
                            <button type="button" id="pos-invoice-print-btn" class="btn btn-white d-flex align-items-center" onclick="return handlePosInvoicePrint(event)"><i class="icon-printer me-1"></i>Print Invoice</button>
                        </div>
                    </div>
                </div>                   
        </div>
    </div>
</div>
<!-- View Invoices End -->

<!-- POS Toast -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="pos-toast" class="toast align-items-center text-bg-primary border-0" role="alert" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
            <div id="pos-toast-body" class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Pay & Complete Order modal -->
<div class="modal fade" id="pay_complete_order">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Pay & Complete Order</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body"> 
                <div class="p-3 border rounded mb-4">
                    <h3 class="text-center mb-0">Final Total : <span id="pos-pay-final-total">&#8377; 0.00</span></h3>
                </div>
                <!-- start row -->
                <div class="row g-4">
                    <div class="col-lg-6 border-end">
                        <!-- Item 1 -->
                        <div class="mb-3 pb-3 border-bottom">
                            <h5 class="mb-3 fs-16">Order Info</h5>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Order No <span id="pos-pay-order-no" class="fw-medium text-dark">-</span> </h6>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> No of Items <span id="pos-pay-items-count" class="fw-medium text-dark">0</span> </h6>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Order Type<span id="pos-pay-order-type" class="fw-medium text-dark">-</span> </h6>
                        </div>

                        <!-- Item 2 -->
                        <div class="mb-3 pb-3 border-bottom orders-list">
                            <h5 class="mb-3 fs-16">Ordered Menus</h5>
                            <div id="pos-pay-ordered-items">
                                <div class="text-muted fs-13">No items.</div>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div>
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total<span id="pos-pay-subtotal" class="fw-medium text-dark">&#8377; 0.00</span> </h6>
                            @if(!empty($gstTax))
                             <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> {{ $taxName }} ({{$taxPercentage}}%)<span id="pos-pay-tax" class="fw-medium text-dark"> &#8377; 0.00</span> </h6>
                            @endif
                            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Total<span id="pos-pay-total" class="fw-medium text-dark"> &#8377; 0.00</span> </h6>
                        </div>

                    </div>
                    <!-- end cold -->
                    <div class="col-lg-6">
                        <div>
                            <h6 class="mb-3">Payment Type</h6>   
                            <ul class="nav nav-tabs nav-tabs-solid border-0 flex-nowrap mb-4" role="tablist">
                                <li class="nav-item w-100">                                             
                                    <a href="#order-tab6" class="nav-link active d-flex align-items-center justify-content-center w-100" data-bs-toggle="tab">&#8377;  Cash</a>
                                </li>
                                <li class="nav-item w-100">
                                    <a href="#order-tab7" class="nav-link d-flex align-items-center justify-content-center w-100" data-bs-toggle="tab"><i class="icon-credit-card me-1"></i>Card</a>
                                </li>
                                <li class="nav-item w-100">
                                    <a href="#order-tab8" class="nav-link d-flex align-items-center justify-content-center w-100" data-bs-toggle="tab"><i class="icon-scan-text me-1"></i>Scan</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- Item 1 -->
                                <div class="tab-pane show active" id="order-tab6">
                                    <div class="col-6">
                                        <label class="form-label">Discount</label>
                                        <input type="number" name="discount" min="0" step="0.01" class="form-control pos-pay-discount" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Tips</label>
                                        <input type="number" min="0" step="0.01" class="form-control pos-pay-tips" name="tips_amount">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pay Amount</label>
                                        <input type="text" name="pay_amount" class="form-control pos-pay-amount"  readonly>
                                    </div>
                                    <div>
                                        <label class="form-label fw-semibold">Note</label>
                                        <textarea rows="4" class="form-control pos-pay-notes"></textarea>
                                    </div>
                                </div>
                                <!-- Item 2 -->
                                <div class="tab-pane" id="order-tab7">
                                    <div class="col-6">
                                        <label class="form-label">Discount</label>
                                        <input type="number" name="discount" min="0" step="0.01" class="form-control pos-pay-discount" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Tips</label>
                                        <input type="number" min="0" step="0.01" class="form-control pos-pay-tips" name="tips_amount">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pay Amount</label>
                                        <input type="text" name="pay_amount" class="form-control pos-pay-amount"  readonly>
                                    </div>
                                    <div class="mb-4 text-center p-4 border rounded d-flex align-items-center justify-content-center flex-column gap-2">
                                        <img src="{{ asset('adminAssests/img/icons/mobile-phone.svg') }}" alt="Mobile" class="img-fluid d-block custom-line-img-two">
                                        
                                        Tap or Swipe your card to pay
                                    </div>
                                    <div>
                                        <label class="form-label fw-semibold">Note</label>
                                        <textarea rows="4" class="form-control pos-pay-notes"></textarea>
                                    </div>
                                </div>
                                <!-- Item 3 -->
                                <div class="tab-pane" id="order-tab8">
                                   <div class="col-6">
                                        <label class="form-label">Discount</label>
                                        <input type="number" name="discount" min="0" step="0.01" class="form-control pos-pay-discount" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Tips</label>
                                        <input type="number" min="0" step="0.01" class="form-control pos-pay-tips" name="tips_amount">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pay Amount</label>
                                        <input type="text" name="pay_amount" class="form-control pos-pay-amount"  readonly>
                                    </div>
                                    <div class="mb-4 text-center p-4 border rounded d-flex align-items-center justify-content-center flex-column gap-2">
                                        <img src="{{ asset('adminAssests/img/icons/qr-img.svg') }}" alt="Mobile" class="img-fluid d-block custom-line-img-two">
                                        Scan with your UPI app to pay
                                    </div>
                                    <div>
                                        <label class="form-label fw-semibold">Note</label>
                                        <textarea rows="4" class="form-control pos-pay-notes"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>

            <div class="modal-footer d-flex align-items-center justify-content-end flex-nowrap gap-2">
                <button type="button" class="btn btn-light m-0" data-bs-dismiss="modal">Close</button>
                <button type="button" id="pos-pay-complete-btn" class="btn btn-primary m-0">Pay & Complete Order</button>
            </div>
        </div>
    </div>
</div>


    <!-- End Wrapper -->
<script src="{{ asset('adminAssests/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('adminAssests/js/bootstrap.bundle.min.js') }}"></script>    
<script src="{{ asset('adminAssests/plugins/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('adminAssests/plugins/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('adminAssests/js/moment.min.js') }}"></script>
<script src="{{ asset('adminAssests/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('adminAssests/plugins/apexchart/apexcharts.min.js') }}"></script>
<script src="{{ asset('adminAssests/plugins/apexchart/chart-data.js') }}"></script>
<script src="{{ asset('adminAssests/js/script.js') }}"></script>
<script src="{{ asset('adminAssests/js/loader.min.js') }}" ></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>


<script>
$(document).ready(function(){
  $('.all-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    arrows: true,
    dots: false,
    infinite: true,
        prevArrow: $('.all-prev'),
    nextArrow: $('.all-next'),
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
});


$(document).ready(function(){
  $('.dinein-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    arrows: true,
    dots: false,
    infinite: true,
        prevArrow: $('.all-prev'),
    nextArrow: $('.all-next'),
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
});

$(document).ready(function(){
  $('.takeaway-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    arrows: true,
    dots: false,
    infinite: true,
        prevArrow: $('.all-prev'),
    nextArrow: $('.all-next'),
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
});

$(document).ready(function(){
  $('.delivery-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    arrows: true,
    dots: false,
    infinite: true,
        prevArrow: $('.all-prev'),
    nextArrow: $('.all-next'),
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
});

$(document).ready(function(){
  $('.table-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    arrows: true,
    dots: false,
    infinite: true,
        prevArrow: $('.all-prev'),
    nextArrow: $('.all-next'),
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
});

$(document).ready(function(){
  $('.room-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    arrows: true,
    dots: false,
    infinite: true,
        prevArrow: $('.all-prev'),
    nextArrow: $('.all-next'),
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
});

$('.category-slider').slick({
  slidesToShow: 4,
  arrows: true,
  infinite: false,
    prevArrow: '.category-prev',
  nextArrow: '.category-next',
  responsive: [
    { breakpoint: 992, settings: { slidesToShow: 3 }},
    { breakpoint: 768, settings: { slidesToShow: 2 }},
    { breakpoint: 576, settings: { slidesToShow: 2 }}
  ]
});

</script>
</html>
<script>
function submitPosFilters() {
    const form = document.getElementById('pos-filters');
    const container = document.getElementById('pos-menu');
    if (!form || !container) return;

    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    const url = form.action + (params.toString() ? ('?' + params.toString()) : '');

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.html) {
                container.innerHTML = data.html;
                if (window.initCategorySlider) {
                    window.initCategorySlider();
                }
            }
        })
        .catch(() => {});
}

function moveFocusOutOfModal() {
    var target = document.getElementById('pos-place-order')
        || document.querySelector('.pos-right')
        || document.body;
    if (target && target !== document.body && !target.hasAttribute('tabindex')) {
        target.setAttribute('tabindex', '-1');
    }
    if (target && typeof target.focus === 'function') {
        target.focus();
    }
}

function cleanupPosBackdrops() {
    if (document.querySelector('.modal.show')) return;
    document.querySelectorAll('.modal-backdrop').forEach((el) => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('padding-right');
}

var lastPosModalFocus = null;

function bindQuantityControls(container) {
    if (!container) return;
    container.querySelectorAll(".quantity-control").forEach((wrap) => {
        const input = wrap.querySelector(".quantity-input");
        const addBtn = wrap.querySelector(".add-btn");
        const minusBtn = wrap.querySelector(".minus-btn");
        if (addBtn) {
            addBtn.addEventListener("click", () => {
                if (input) input.value = Number(input.value) + 1;
                recalcItemDetails(container);
            });
        }
        if (minusBtn) {
            minusBtn.addEventListener("click", () => {
                if (input && Number(input.value) > 1) input.value = Number(input.value) - 1;
                recalcItemDetails(container);
            });
        }
    });
}

function syncSizeAddonGroups(container) {
    if (!container) return;

    const sizeRows = Array.from(container.querySelectorAll('.size-tab'));
    if (!sizeRows.length) return;

    sizeRows.forEach((row) => {
        const variationId = row.getAttribute('data-variation-id') || '';
        if (!variationId) return;

        const qtyEl = row.querySelector('.size-qty');
        const rowQty = Math.max(0, Number((qtyEl && qtyEl.value) || 0));

        const addonsEl = container.querySelector(`.js-size-addons[data-variation-id="${variationId}"]`);
        if (!addonsEl) return;

        if (rowQty > 0) {
            addonsEl.classList.remove('d-none');
            addonsEl.querySelectorAll('.addon-qty').forEach((input) => input.removeAttribute('disabled'));
            addonsEl.querySelectorAll('.js-addon-plus, .js-addon-minus').forEach((btn) => btn.removeAttribute('disabled'));
        } else {
            addonsEl.classList.add('d-none');
            addonsEl.querySelectorAll('.addon-qty').forEach((input) => {
                input.value = 0;
                input.setAttribute('disabled', 'disabled');
            });
            addonsEl.querySelectorAll('.js-addon-plus, .js-addon-minus').forEach((btn) => btn.setAttribute('disabled', 'disabled'));
        }
    });
}

function collectAddonEntries(container, variationId) {
    if (!container) return [];

    const selector = variationId
        ? `.addon-qty[data-variation-id="${variationId}"]`
        : '.addon-qty:not([data-variation-id])';

    const addonInputs = Array.from(container.querySelectorAll(selector));
    return addonInputs
        .map((input) => ({
            id: input.getAttribute('data-addon-id') || '',
            name: input.getAttribute('data-addon-name') || '',
            qty: Math.max(0, Math.floor(Number(input.value || 0))),
            price: Number(input.getAttribute('data-original-price') || input.getAttribute('data-price') || 0),
            offer_price: Number(input.getAttribute('data-offer-price') || 0),
        }))
        .filter((entry) => entry.id && entry.qty > 0);
}

function effectivePrice(price, offerPrice) {
    const base = Number(price || 0);
    const offer = Number(offerPrice || 0);
    if (offer > 0 && (base <= 0 || offer < base)) return offer;
    return base;
}

function getAddonTotal(item) {
    if (!item || !Array.isArray(item.addons)) return 0;
    return item.addons.reduce((sum, addon) => {
        const qty = Math.max(0, Number(addon && addon.qty || 0));
        if (qty <= 0) return sum;
        const unit = effectivePrice(addon.price, addon.offer_price);
        return sum + (unit * qty);
    }, 0);
}

function computeCartItemUnitPrice(item) {
    const qty = Math.max(1, Number(item && item.qty || 0));
    const basePrice = Number((item && (item.size_price ?? item.item_price)) || 0);
    const offerPrice = Number((item && (item.size_offer_price ?? item.item_offer_price)) || 0);
    const hasBase = basePrice > 0 || offerPrice > 0;
    const base = hasBase ? effectivePrice(basePrice, offerPrice) : Number((item && item.price) || 0);
    const addonTotal = hasBase ? getAddonTotal(item) : 0;
    return Number((base + (qty > 0 ? (addonTotal / qty) : 0)).toFixed(2));
}

function recalcItemDetails(container) {
    if (!container) return;
    const addBtn = container.querySelector('.js-add-to-cart');
    if (!addBtn) return;

    const basePrice = Number(addBtn.getAttribute('data-base-price') || addBtn.getAttribute('data-item-price') || 0);
    const sizeRows = Array.from(container.querySelectorAll('.size-tab'));
    const hasSizes = sizeRows.length > 0;

    let total = 0;

    if (hasSizes) {
        syncSizeAddonGroups(container);

        sizeRows.forEach((row) => {
            const qtyEl = row.querySelector('.size-qty');
            const rowQty = Math.max(0, Number((qtyEl && qtyEl.value) || 0));
            if (rowQty <= 0) return;

            const rowPrice = Number(row.getAttribute('data-price') || 0);
            const variationId = row.getAttribute('data-variation-id') || '';
            const addonEntries = collectAddonEntries(container, variationId);
            const addonUnitTotal = addonEntries.reduce((sum, entry) => sum + (effectivePrice(entry.price, entry.offer_price) * entry.qty), 0);

            total += (rowPrice + addonUnitTotal) * rowQty;
        });

        const totalEl = container.querySelector('#item-details-total');
        if (totalEl) totalEl.textContent = formatMoney(total);

        addBtn.setAttribute('data-item-price', basePrice.toFixed(2));
        return;
    }

    const qtyInput = container.querySelector('.quantity-input');
    const qty = Math.max(1, Number((qtyInput && qtyInput.value) || 1));
    const addonEntries = collectAddonEntries(container, null);
    const addonUnitTotal = addonEntries.reduce((sum, entry) => sum + (effectivePrice(entry.price, entry.offer_price) * entry.qty), 0);
    const unitPrice = basePrice + addonUnitTotal;
    total = unitPrice * qty;

    const totalEl = container.querySelector('#item-details-total');
    if (totalEl) totalEl.textContent = formatMoney(total);
    addBtn.setAttribute('data-item-price', unitPrice.toFixed(2));
}
function loadItemDetails(itemId) {
    const modal = document.getElementById('items_details');
    const container = document.getElementById('items-details-content');
    if (!modal || !container) return;
    const urlTemplate = modal.getAttribute('data-details-url') || '';
    if (!urlTemplate) return;
    const url = urlTemplate.replace('__ID__', itemId);

    container.innerHTML = '<div class="text-center text-muted py-5">Loading...</div>';
    return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.html) {
                container.innerHTML = data.html;
                if (window.initUpgradeSlider) {
                    window.initUpgradeSlider();
                }
                bindQuantityControls(container);
                recalcItemDetails(container);
                return container;
            }
        })
        .catch(() => {});
}

function openItemDetailsWithQty(itemId, delta) {
    const detailsModalEl = document.getElementById('items_details');
    if (!detailsModalEl || !window.bootstrap) return;
    const detailsPromise = loadItemDetails(itemId);
    if (detailsPromise && typeof detailsPromise.then === 'function') detailsPromise.then((container) => {
        if (!container) return;
        const qtyInput = container.querySelector('.quantity-input');
        if (qtyInput) {
            const current = Number(qtyInput.value || 1);
            const next = Math.max(1, current + (delta || 0));
            qtyInput.value = next;
            recalcItemDetails(container);
        }
        const detailsModal = bootstrap.Modal.getOrCreateInstance(detailsModalEl);
        detailsModal.show();
    });
}

const POS_TAX_RATE = {{ !empty($gstTax) ? (float) $taxPercentage / 100 : 0 }};

//const POS_TAX_RATE = 0.18;

const POS_ORDER_URL = "{{ route('admin.pos.order.store') }}";
const POS_ORDER_SHOW_URL = "{{ route('admin.pos.order.show', ['order' => '__ID__']) }}";
const POS_ORDER_COMPLETE_URL = "{{ route('admin.pos.order.complete', ['order' => '__ID__']) }}";
const POS_CART_SHOW_URL = "{{ route('admin.pos.cart.show') }}";
const POS_CART_INIT_URL = "{{ route('admin.pos.cart.init') }}";
const POS_CART_ITEMS_STORE_URL = "{{ route('admin.pos.cart.items.store') }}";
const POS_CART_ITEM_QTY_URL = "{{ route('admin.pos.cart.items.qty', ['cartItem' => '__ID__']) }}";
const POS_CART_ITEM_ADDON_QTY_URL = "{{ route('admin.pos.cart.items.addonQty', ['cartItem' => '__ID__']) }}";
const POS_CART_ITEM_DELETE_URL = "{{ route('admin.pos.cart.items.destroy', ['cartItem' => '__ID__']) }}";
const POS_CART_CLEAR_URL = "{{ route('admin.pos.cart.clear') }}";
const POS_ADD_SUB_CART_URL = "{{ route('admin.pos.cart.addSubCartStore') }}";

const POS_CART_SEND_KITCHEN_URL = "{{ route('admin.pos.cart.sendToKitchen') }}";
const POS_DRAFTS_URL = "{{ route('admin.pos.carts.active') }}";
const POS_CART_SWITCH_URL = "{{ route('admin.pos.cart.switch') }}";
const POS_CART_DELETE_URL = "{{ route('admin.pos.cart.destroy', ['cart' => '__ID__']) }}";
const POS_STORE_INFO = {
    name: @json((string) ($tenant->name ?? '')),
    address: @json((string) ($tenant->address ?? '')),
    phone: @json((string) ($tenant->phone ?? '')),
};

let posCartState = { cart_id: null, cart: null, items: [], pay_enabled: false, send_to_kitchen_enabled: false };
let posDraftState = { drafts: [], activeCartId: null, sort: 'newest', query: '' };
let posSyncingInputs = 0;
let posLastOrderForPrint = null;
let posLastPaymentForPrint = null;
let posCartInitInFlight = null;
let posCartInitInFlightKey = '';
let posPendingLines = [];
let posPayCompleteInFlight = false;

function isPendingId(id) {
    return String(id || '').startsWith('pending:');
}

function pendingKeyFromId(id) {
    return String(id || '').replace(/^pending:/, '');
}

function makePendingId(cartKey) {
    return `pending:${String(cartKey || '')}`;
}

function normalizePendingItem(line) {
    const qty = Math.max(1, Number(line.qty || 0));
    const price = Number(line.price || 0);
    const basePrice = Number(line.item_price ?? line.size_price ?? price);
    return {
        id: makePendingId(line.cart_key),
        cartKey: String(line.cart_key || ''),
        item_id: String(line.item_id || ''),
        name: String(line.name || ''),
        price,
        item_price: basePrice,
        item_offer_price: line.item_offer_price ?? null,
        image: String(line.image || ''),
        qty,
        size_id: line.size_id ? String(line.size_id) : null,
        size_label: String(line.size_label || ''),
        size_price: Number(line.size_price ?? basePrice),
        size_offer_price: null,
        addons: Array.isArray(line.addons) ? line.addons : [],
        status: 'pending',
    };
}

function setPendingCartStateFromLines() {
    const items = posPendingLines.map(normalizePendingItem);
    posCartState = {
        cart_id: null,
        cart: null,
        items,
        pay_enabled: false,
        send_to_kitchen_enabled: false,
    };
    renderOrderHeader();
    renderCart();
    updatePosPayCompleteState();
    updatePosSendToKitchenState();
}

function renderOrderHeader() {
    const el = document.getElementById('pos-order-ref');
    if (!el) return;
    const orderId = posCartState && posCartState.cart ? String(posCartState.cart.order_id || '').trim() : '';
    el.textContent = orderId ? `#${orderId}` : '#-';
}

function syncPosInputsFromCart() {
    const cart = posCartState && posCartState.cart ? posCartState.cart : null;
    if (!cart) return;

    const orderType = String(cart.order_type || '').trim();
    const customerId = cart.customer_id ? String(cart.customer_id) : '';

    posSyncingInputs += 1;
    try {
        if (orderType === 'Table') {
            const tableNo = String(cart.table_no || '').trim();
            const tableSelect = document.getElementById('pos-table-select');
            if (tableSelect && tableNo) {
                const options = Array.from(tableSelect.options || []);
                const match = options.find((opt) => String(opt.getAttribute('data-table-name') || '').trim() === tableNo);
                if (match && tableSelect.value !== match.value) {
                    tableSelect.value = match.value;
                    $(tableSelect).trigger('change');
                }
            }
            const pane = document.getElementById('order-tab1');
            const custSelect = pane ? pane.querySelector('select[data-pos-customer-select="1"]') : null;
            if (custSelect && String(custSelect.value || '') !== customerId) {
                //$(custSelect).val(customerId).trigger('change');
            }
        } else if (orderType === 'Take Away') {
            const pane = document.getElementById('order-tab2');
            const custSelect = pane ? pane.querySelector('select[data-pos-customer-select="1"]') : null;
            if (custSelect && String(custSelect.value || '') !== customerId) {
                $(custSelect).val(customerId).trigger('change');
            }
        } else if (orderType === 'Delivery') {
            const pane = document.getElementById('order-tab3');
            const custSelect = pane ? pane.querySelector('select[data-pos-customer-select="1"]') : null;
            if (custSelect && String(custSelect.value || '') !== customerId) {
                $(custSelect).val(customerId).trigger('change');
            }
        }
    } finally {
        posSyncingInputs = Math.max(0, posSyncingInputs - 1);
    }
}

function updatePosPayCompleteState() {
    const btn = document.getElementById('pos-place-order');
    if (!btn) return;

    const cartType = posCartState && posCartState.cart ? String(posCartState.cart.order_type || '').trim() : '';
    const orderType = cartType || getActiveOrderTypeForCart();
    const hide = orderType === 'Table';
    if (hide) {
        btn.classList.add('d-none');
        btn.classList.add('disabled');
        btn.setAttribute('aria-disabled', 'true');
        btn.setAttribute('tabindex', '-1');
        return;
    }
    btn.classList.remove('d-none');
    const forceEnabled = orderType === 'Take Away' || orderType === 'Delivery';
    const enabled = forceEnabled || !!(posCartState && posCartState.pay_enabled);
    if (enabled) {
        btn.classList.remove('disabled');
        btn.removeAttribute('aria-disabled');
        btn.removeAttribute('tabindex');
        return;
    }

    btn.classList.add('disabled');
    btn.setAttribute('aria-disabled', 'true');
    btn.setAttribute('tabindex', '-1');
}

function updatePosSendToKitchenState() {
    const btn = document.getElementById('send-to-kitchen');
    const wrap = document.querySelector('.send-to-kitchen');
    const badge = document.getElementById('send-to-kitchen-badge');
    if (!btn) return;

    const cartType = posCartState && posCartState.cart ? String(posCartState.cart.order_type || '').trim() : '';
    const orderType = cartType || getActiveOrderTypeForCart();
    const hide = orderType === 'Take Away' || orderType === 'Delivery';
    if (wrap) {
        if (hide) wrap.classList.add('d-none');
        else wrap.classList.remove('d-none');
    }
    if (hide) {
        if (badge) badge.classList.add('d-none');
        return;
    }

    const tableMeta = getSelectedTableMeta();
    const hasTable = orderType === 'Table' && tableMeta && tableMeta.id;
    const hasPending = orderType === 'Table' && !hasTable && posPendingLines.length > 0;
    const enabled = hasPending || !!(posCartState && posCartState.send_to_kitchen_enabled);
    if (badge) {
        if (hasPending && !hasTable) badge.classList.remove('d-none');
        else badge.classList.add('d-none');
    }
    if (enabled) {
        btn.classList.remove('disabled');
        btn.removeAttribute('aria-disabled');
        btn.removeAttribute('tabindex');
        return;
    }

    btn.classList.add('disabled');
    btn.setAttribute('aria-disabled', 'true');
    btn.setAttribute('tabindex', '-1');
}

function setPosCartState(data) {
    posCartState = {
        cart_id: data && data.cart_id ? data.cart_id : null,
        cart: data && data.cart ? data.cart : null,
        items: data && Array.isArray(data.items) ? data.items : [],
        pay_enabled: !!(data && data.pay_enabled),
        send_to_kitchen_enabled: !!(data && data.send_to_kitchen_enabled),
    };
    if (posCartState && posCartState.cart && posCartState.cart.order_type) {
        activateOrderTypeTab(posCartState.cart.order_type);
    }
    renderOrderHeader();
    syncPosInputsFromCart();
    renderCart();
    updatePosPayCompleteState();
    updatePosSendToKitchenState();
}

function showPosMessage(type, message) {
    if (!message) return;
    if (type === 'error') {
        alert(message);
        return;
    }
    console.log(message);
}

function showPosToast(message, variant) {
    if (!message) return;
    const toastEl = document.getElementById('pos-toast');
    const bodyEl = document.getElementById('pos-toast-body');
    if (!toastEl || !bodyEl || !window.bootstrap) {
        showPosMessage('success', message);
        return;
    }

    bodyEl.textContent = message;

    toastEl.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-primary', 'text-bg-dark');
    const tone = variant || 'primary';
    toastEl.classList.add(tone === 'success' ? 'text-bg-success' : (tone === 'danger' ? 'text-bg-danger' : (tone === 'dark' ? 'text-bg-dark' : 'text-bg-primary')));

    const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 1600 });
    toast.show();
}

function getCsrfToken() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    let csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
    if (!csrf) {
        const xsrf = getCookieValue('XSRF-TOKEN');
        csrf = xsrf ? decodeURIComponent(xsrf) : '';
    }
    return csrf || '';
}

function posApiFetch(url, options) {
    const opts = options || {};
    const method = (opts.method || 'GET').toUpperCase();
    const csrf = getCsrfToken();
    const headers = Object.assign({ 'X-Requested-With': 'XMLHttpRequest' }, opts.headers || {});

    if (method !== 'GET') {
        headers['X-CSRF-TOKEN'] = csrf;
        headers['X-XSRF-TOKEN'] = csrf;
    }

    return fetch(url, Object.assign({}, opts, { method, headers, credentials: 'same-origin' }));
}

function fetchPosCart() {
    const orderType = getActiveOrderTypeForCart();
    const tableMeta = getSelectedTableMeta();
    if (orderType === 'Table' && !(tableMeta && tableMeta.id) && posPendingLines.length) {
        setPendingCartStateFromLines();
        return Promise.resolve(true);
    }
    let url = POS_CART_SHOW_URL;
    if (orderType === 'Table') {
        const qs = new URLSearchParams({ order_type: 'Table' });
        if (tableMeta && tableMeta.id) {
            qs.set('table_id', String(tableMeta.id));
        }
        url += (url.includes('?') ? '&' : '?') + qs.toString();
    }
    return posApiFetch(url)
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                const activeType = getActiveOrderTypeForCart();
                const hasItems = data && Array.isArray(data.items) && data.items.length > 0;
                const hasCart = !!(data && data.cart);
                if ((activeType === 'Take Away' || activeType === 'Delivery') && (!hasCart || !hasItems)) {
                    resetPosOrderSelections();
                }
            }
        })
        .catch(() => {});
}

function formatDraftDateTime(isoString) {
    if (!isoString) return '';
    try {
        const dt = new Date(isoString);
        return dt.toLocaleString('en-IN', {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true,
        });
    } catch {
        return '';
    }
}

function draftSearchText(draft) {
    if (!draft) return '';
    const parts = [
        draft.order_id,
        draft.order_type,
        draft.table_no,
        draft.customer_name,
        draft.customer_phone,
    ].filter(Boolean);
    return parts.join(' ').toLowerCase();
}

function getFilteredSortedDrafts() {
    const drafts = Array.isArray(posDraftState.drafts) ? posDraftState.drafts.slice() : [];
    const query = String(posDraftState.query || '').trim().toLowerCase();

    let filtered = drafts;
    if (query) {
        filtered = drafts.filter((d) => draftSearchText(d).includes(query));
    }

    const sort = String(posDraftState.sort || 'newest');
    const byUpdated = (a, b) => {
        const ta = a && a.updated_at ? Date.parse(a.updated_at) : 0;
        const tb = b && b.updated_at ? Date.parse(b.updated_at) : 0;
        return ta - tb;
    };

    if (sort === 'oldest') filtered.sort(byUpdated);
    else if (sort === 'newest') filtered.sort((a, b) => byUpdated(b, a));
    else if (sort === 'asc') filtered.sort((a, b) => Number(a.total || 0) - Number(b.total || 0));
    else if (sort === 'desc') filtered.sort((a, b) => Number(b.total || 0) - Number(a.total || 0));

    return filtered;
}

function renderDraftTable() {
    const tbody = document.getElementById('pos-drafts-tbody');
    if (!tbody) return;

    const drafts = getFilteredSortedDrafts();
    if (!drafts.length) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">No active drafts.</td></tr>';
        return;
    }

    const activeId = posDraftState.activeCartId ? Number(posDraftState.activeCartId) : null;
    tbody.innerHTML = drafts.map((d) => {
        const id = Number(d.id || 0);
        const ref = d.order_id ? `#${String(d.order_id)}` : '#-';
        const dateText = formatDraftDateTime(d.updated_at || d.created_at);
        const orderType = String(d.order_type || '').trim();
        const tableNo = String(d.table_no || '').trim();
        const customerName = String(d.customer_name || '').trim();
        const customerPhone = String(d.customer_phone || '').trim();

        let customerLabel = customerName || (customerPhone ? customerPhone : 'Walk-in Customer');
        if (orderType === 'Table') {
            const parts = [];
            if (tableNo) parts.push(`Table: ${tableNo}`);
            if (customerName) parts.push(`Customer: ${customerName}`);
            customerLabel = parts.length ? parts.join(' / ') : (tableNo ? `Table: ${tableNo}` : 'Table');
        } else if (orderType === 'Take Away' || orderType === 'Delivery') {
            const parts = [];
            if (customerName) parts.push(customerName);
            if (customerPhone) parts.push(customerPhone);
            customerLabel = parts.length ? parts.join(' - ') : 'Walk-in Customer';
        }

        const total = Number(d.total || 0);
        const isActive = activeId && id === activeId;
        const trClass = isActive ? 'table-primary' : '';

        return `
            <tr class="${trClass}">
                <td>${escapeHtml(dateText || '-')}</td>
                <td>${escapeHtml(ref)}</td>
                <td>
                    ${escapeHtml(customerLabel)}
                    ${orderType ? `<div class="text-muted fs-12">${escapeHtml(orderType)}</div>` : ''}
                </td>
                <td>${escapeHtml(formatMoneyPlain(total))}</td>
                <td>
                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle me-2 js-pos-draft-edit" data-cart-id="${escapeHtml(String(id))}" title="Edit"><i class="icon-pencil-line"></i></a>
                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle js-pos-draft-delete" data-cart-id="${escapeHtml(String(id))}" data-order-id="${escapeHtml(String(d.order_id || ''))}" title="Delete"><i class="icon-trash-2"></i></a>
                </td>
            </tr>
        `;
    }).join('');
}

function fetchPosDrafts() {
    const tbody = document.getElementById('pos-drafts-tbody');
    if (tbody) tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Loadingâ€¦</td></tr>';

    return posApiFetch(POS_DRAFTS_URL)
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                posDraftState.drafts = Array.isArray(data.drafts) ? data.drafts : [];
                posDraftState.activeCartId = data.active_cart_id ? Number(data.active_cart_id) : null;
                renderDraftTable();
                return true;
            }
            return false;
        })
        .catch(() => false);
}

function switchToDraftCart(cartId) {
    const id = Number(cartId || 0);
    if (!id) return Promise.resolve(false);

    posSyncingInputs += 1;
    return posApiFetch(POS_CART_SWITCH_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cart_id: id }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                if (data.cart && data.cart.order_type) {
                    activateOrderTypeTab(data.cart.order_type);
                }
                posDraftState.activeCartId = (data.cart && data.cart.id) ? Number(data.cart.id) : id;

                const modalEl = document.getElementById('draft_details');
                if (modalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                }

                const ref = data.cart && data.cart.order_id ? `#${data.cart.order_id}` : '#-';
                //showPosToast(`Loaded draft ${ref}`, 'success');
                return true;
            }

            if (data && data.msg) showPosMessage('error', data.msg);
            return false;
        })
        .catch(() => false)
        .finally(() => {
            posSyncingInputs = Math.max(0, posSyncingInputs - 1);
        });
}

let posDeleteModalHandler = null;

function setDeleteModalMessage(message) {
    const msgEl = document.getElementById('pos-delete-modal-message');
    if (msgEl) msgEl.textContent = message || 'Are you sure you want to delete?';
}

function openDeleteModal(options) {
    const modalEl = document.getElementById('delete_modal');
    if (!modalEl || !window.bootstrap) return;

    const message = options && options.message ? options.message : 'Are you sure you want to delete?';
    setDeleteModalMessage(message);
    posDeleteModalHandler = (options && typeof options.onConfirm === 'function') ? options.onConfirm : null;

    bootstrap.Modal.getOrCreateInstance(modalEl).show();
}

function deleteDraftCart(cartId) {
    const id = Number(cartId || 0);
    if (!id) return Promise.resolve(false);

    const url = POS_CART_DELETE_URL.replace('__ID__', id);
    return posApiFetch(url, { method: 'DELETE' })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                if (data.cart) {
                    setPosCartState(data);
                }
                fetchPosDrafts();
                return true;
            }
            if (data && data.msg) showPosMessage('error', data.msg);
            return false;
        })
        .catch(() => false);
}

function getActiveOrderPaneElement() {
    const activeTabLink = document.querySelector('.pos-right .pos-tab a.nav-link.active');
    if (activeTabLink) {
        const targetAttr = activeTabLink.dataset.bsTarget || activeTabLink.getAttribute('href');
        const targetSelector = targetAttr ? String(targetAttr).trim() : '';
        if (targetSelector) {
            const pane = document.querySelector(targetSelector);
            if (pane) return pane;
        }
    }
    return (
        document.querySelector('.pos-right .tab-content .tab-pane.active') ||
        document.querySelector('.pos-right .tab-content .tab-pane.show') ||
        document.querySelector('.pos-right .tab-pane')
    );
}

function getActiveOrderTypeForCart() {
    const activePane = getActiveOrderPaneElement();
    if (activePane) {
        if (activePane.id === 'order-tab1') return 'Table';
        if (activePane.id === 'order-tab2') return 'Take Away';
        if (activePane.id === 'order-tab3') return 'Delivery';
    }
    return 'Table';
}

function activateOrderTypeTab(orderType) {
    const type = String(orderType || '').trim();
    const targetPane = type === 'Delivery' ? '#order-tab3' : (type === 'Take Away' ? '#order-tab2' : '#order-tab1');
    const link = document.querySelector(`.pos-right .pos-tab a[data-bs-toggle="tab"][href="${targetPane}"]`);
    if (!link || !window.bootstrap) return;
    try {
        const tab = bootstrap.Tab.getOrCreateInstance(link);
        tab.show();
    } catch {}
}

let posSyncingTabs = false;

function findRecentOrderTabLink(type) {
    const links = document.querySelectorAll('.slider-wrapper .nav-tabs a[data-order-type]');
    for (const link of links) {
        if (String(link.getAttribute('data-order-type') || '').trim() === type) return link;
    }
    return null;
}

function showBootstrapTab(link) {
    if (!link || !window.bootstrap) return;
    try {
        const tab = bootstrap.Tab.getOrCreateInstance(link);
        tab.show();
    } catch {}
}

document.addEventListener('shown.bs.tab', function (event) {
    const link = event && event.target ? event.target : null;
    if (!link || posSyncingTabs) return;

    if (link.closest('.pos-right .pos-tab')) {
        const type = String(link.getAttribute('data-order-type') || '').trim();
        if (!type) return;
        updatePosPayCompleteState();
        updatePosSendToKitchenState();
        const recentLink = findRecentOrderTabLink(type);
        if (!recentLink || recentLink.classList.contains('active')) return;
        posSyncingTabs = true;
        showBootstrapTab(recentLink);
        posSyncingTabs = false;
        return;
    }

});

function getActiveCustomerIdForCart() {
    const activePane = getActiveOrderPaneElement();
    const selectEl = activePane
        ? activePane.querySelector('select[data-pos-customer-select="1"]')
        : document.querySelector('select[data-pos-customer-select="1"]');
    const val = selectEl ? String(selectEl.value || '').trim() : '';
    return val ? Number(val) : null;
}

function getSelectedTableMeta() {
    const selectEl = document.getElementById('pos-table-select');
    if (!selectEl) return { id: null, name: null };
    const id = String(selectEl.value || '').trim();
    const opt = selectEl.options && selectEl.selectedIndex >= 0 ? selectEl.options[selectEl.selectedIndex] : null;
    const nameFromAttr = opt ? String(opt.getAttribute('data-table-name') || '').trim() : '';
    const nameFromText = opt ? String(opt.textContent || '').trim() : '';
    const name = nameFromAttr || nameFromText || '';
    return { id: id ? Number(id) : null, name: name || null };
}

function ensurePosCartInitialized(opts) {
    const options = opts || {};
    const confirm = !!options.confirm;
    const forceNew = !!options.force_new;
    const orderType = getActiveOrderTypeForCart();
    const customerId = getActiveCustomerIdForCart();
    const tableMeta = getSelectedTableMeta();
    const hasTableSelection = !!tableMeta.id;

   /* if (orderType === 'Table' && !hasTableSelection) {
        if (confirm) {
            showPosToast('Please select a table first.', 'danger');
        }
        return Promise.resolve(false);
    } */

    const initKey = `${String(orderType || '')}|${String(customerId || '')}|${String((orderType === 'Table' && hasTableSelection) ? tableMeta.id : '')}|${forceNew ? 'new' : ''}`;

    const current = posCartState && posCartState.cart ? posCartState.cart : null;
    const currentOrderId = current ? String(current.order_id || '').trim() : '';
    const currentType = current ? String(current.order_type || '').trim() : '';
    const currentTableNo = current ? String(current.table_no || '').trim() : '';
    const currentCustomerId = current && current.customer_id ? Number(current.customer_id) : null;

    const needsInit =
        forceNew ||
        !currentOrderId ||
        currentType !== orderType ||
        (orderType === 'Table' && hasTableSelection && (!currentTableNo || (tableMeta.name && currentTableNo !== tableMeta.name))) ||
        (orderType !== 'Table' && !!customerId && currentCustomerId !== customerId) ||
        (orderType !== 'Table' && !customerId && !!currentCustomerId) ||
        (orderType === 'Table' && !currentCustomerId && !!customerId);

    if (!needsInit) return Promise.resolve(true);

    if (posCartInitInFlight && posCartInitInFlightKey === initKey) {
        return posCartInitInFlight;
    }

    const payload = {
        order_type: orderType,
        customer_id: customerId,
    };
    if (orderType === 'Table' && hasTableSelection) payload.table_id = tableMeta.id;
    if (forceNew) payload.force_new = true;

    posCartInitInFlightKey = initKey;
    posCartInitInFlight = posApiFetch(POS_CART_INIT_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                if (orderType === 'Table' && posPendingLines.length) {
                    const pending = posPendingLines.slice();
                    return addPosCartLines(pending).then((ok) => {
                        if (ok) {
                            posPendingLines = [];
                        }
                        return ok;
                    });
                }
                /* if (confirm && data.cart && data.cart.order_id) {
                    const ref = `#${data.cart.order_id}`;
                    if (data.cart.order_type === 'Table' && data.cart.table_no) {
                        showPosToast(`Cart ready ${ref} (Table: ${data.cart.table_no})`, 'success');
                    } else if ((data.cart.order_type === 'Take Away' || data.cart.order_type === 'Delivery') && data.cart.customer_id) {
                        showPosToast(`Cart ready ${ref} (${data.cart.order_type})`, 'success');
                    } else {
                        showPosToast(`Cart ready ${ref}`, 'success');
                    }
                } */
                return true;
            }
            showPosMessage('error', (data && data.msg) || 'Unable to initialize cart.');
            return false;
        })
        .catch(() => {
            showPosMessage('error', 'Unable to initialize cart.');
            return false;
        })
        .finally(() => {
            posCartInitInFlight = null;
            posCartInitInFlightKey = '';
        });
}

function resetPosOrderSelections() {
    try {
        posSyncingInputs += 1;
        const customerSelects = document.querySelectorAll('.pos-right select[data-pos-customer-select="1"]');
        customerSelects.forEach((selectEl) => {
            if (!selectEl) return;
            $(selectEl).val('').trigger('change');
        });
        const tableSelect = document.getElementById('pos-table-select');
        if (tableSelect) {
            $(tableSelect).val('').trigger('change');
        }
    } finally {
        posSyncingInputs = Math.max(0, (posSyncingInputs || 0) - 1);
    }
}

function startFreshPosOrder(opts) {
    resetPosOrderSelections();
    const options = Object.assign({ confirm: false, force_new: true }, opts || {});
    return ensurePosCartInitialized(options);
}

function addPosCartLines(lines) {
    const orderType = getActiveOrderTypeForCart();
    const tableMeta = getSelectedTableMeta();
    if (orderType === 'Table' && !(tableMeta && tableMeta.id)) {
        (lines || []).forEach((line) => {
            const cartKey = String(line.cart_key || '');
            if (!cartKey) return;
            const existing = posPendingLines.find((row) => String(row.cart_key || '') === cartKey);
            if (existing) {
                existing.qty = Math.max(1, Number(existing.qty || 0) + Number(line.qty || 0));
            } else {
                posPendingLines.push(Object.assign({}, line));
            }
        });
        setPendingCartStateFromLines();
        return Promise.resolve(true);
    }
    return posApiFetch(POS_CART_ITEMS_STORE_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            lines: lines || [],
            order_type: orderType,
            table_id: orderType === 'Table' ? (tableMeta ? tableMeta.id : null) : null,
        }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                return true;
            }
            if (data && data.msg) showPosMessage('error', data.msg);
            return false;
        })
        .catch(() => false);
}

function updatePosCartItemQty(itemId, delta) {
    if (isPendingId(itemId)) {
        const key = pendingKeyFromId(itemId);
        const pending = posPendingLines.find((row) => String(row.cart_key || '') === key);
        if (!pending) return Promise.resolve(false);
        const nextQty = Math.max(1, Number(pending.qty || 0) + Number(delta || 0));
        pending.qty = nextQty;
        setPendingCartStateFromLines();
        return Promise.resolve(true);
    }
    const url = POS_CART_ITEM_QTY_URL.replace('__ID__', itemId);
    const orderType = getActiveOrderTypeForCart();
    const tableMeta = getSelectedTableMeta();
    return posApiFetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            delta,
            order_type: orderType,
            table_id: orderType === 'Table' ? (tableMeta ? tableMeta.id : null) : null,
        }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                return true;
            }
            if (data && data.msg) showPosMessage('error', data.msg);
            return false;
        })
        .catch(() => false);
}

function updatePosCartAddonQty(itemId, addonId, delta) {
    if (isPendingId(itemId)) {
        const key = pendingKeyFromId(itemId);
        const pending = posPendingLines.find((row) => String(row.cart_key || '') === key);
        if (!pending) return Promise.resolve(false);
        const addons = Array.isArray(pending.addons) ? pending.addons : [];
        const addonKey = String(addonId || '');
        let found = false;
        const nextAddons = addons.map((addon) => {
            if (String(addon.id || '') !== addonKey) return addon;
            found = true;
            const nextQty = Math.max(0, Number(addon.qty || 0) + Number(delta || 0));
            return Object.assign({}, addon, { qty: nextQty });
        }).filter((addon) => Math.max(0, Number(addon.qty || 0)) > 0);

        if (!found) return Promise.resolve(false);

        pending.addons = nextAddons;
        const newKey = buildCartKey(Number(pending.item_id || 0), pending.size_id || '', nextAddons);
        if (newKey !== String(pending.cart_key || '')) {
            const existing = posPendingLines.find((row) => String(row.cart_key || '') === newKey);
            if (existing && existing !== pending) {
                existing.qty = Math.max(1, Number(existing.qty || 0) + Number(pending.qty || 0));
                posPendingLines = posPendingLines.filter((row) => row !== pending);
            } else {
                pending.cart_key = newKey;
            }
        }
        setPendingCartStateFromLines();
        return Promise.resolve(true);
    }
    const url = POS_CART_ITEM_ADDON_QTY_URL.replace('__ID__', itemId);
    const orderType = getActiveOrderTypeForCart();
    const tableMeta = getSelectedTableMeta();
    return posApiFetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            addon_id: addonId,
            delta,
            order_type: orderType,
            table_id: orderType === 'Table' ? (tableMeta ? tableMeta.id : null) : null,
        }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                return true;
            }
            if (data && data.msg) showPosMessage('error', data.msg);
            return false;
        })
        .catch(() => false);
}

function removePosCartItem(itemId) {
    if (isPendingId(itemId)) {
        const key = pendingKeyFromId(itemId);
        posPendingLines = posPendingLines.filter((row) => String(row.cart_key || '') !== key);
        setPendingCartStateFromLines();
        return Promise.resolve(true);
    }
    const orderType = getActiveOrderTypeForCart();
    const tableMeta = getSelectedTableMeta();
    let url = POS_CART_ITEM_DELETE_URL.replace('__ID__', itemId);
    if (orderType === 'Table' && tableMeta && tableMeta.id) {
        const qs = new URLSearchParams({
            order_type: 'Table',
            table_id: String(tableMeta.id),
        });
        url += (url.includes('?') ? '&' : '?') + qs.toString();
    }
    return posApiFetch(url, { method: 'DELETE' })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                return true;
            }
            if (data && data.msg) showPosMessage('error', data.msg);
            return false;
        })
        .catch(() => false);
}

function clearPosCart(options) {
    const opts = options || {};
    const orderType = String(opts.order_type || getActiveOrderTypeForCart() || '').trim() || 'Table';
    const tableMeta = (orderType === 'Table' && opts.table_id)
        ? { id: Number(opts.table_id) || null, name: null }
        : getSelectedTableMeta();
    if (orderType === 'Table' && !(tableMeta && tableMeta.id)) {
        posPendingLines = [];
        setPendingCartStateFromLines();
        return Promise.resolve(true);
    }
    return posApiFetch(POS_CART_CLEAR_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            order_type: orderType,
            table_id: orderType === 'Table' ? (tableMeta ? tableMeta.id : null) : null,
        }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                return true;
            }
            return false;
        })
        .catch(() => false);
}

function addPosSubCart(meta) {
    const payload = Object.assign({}, meta || {});
    if (!payload.cart_id) {
        const cartId = (posCartState && posCartState.cart && posCartState.cart.id) ? posCartState.cart.id : (posCartState ? posCartState.cart_id : null);
        if (cartId) payload.cart_id = cartId;
    }
    if (!payload.order_type) {
        payload.order_type = getActiveOrderTypeForCart();
    }
    return posApiFetch(POS_ADD_SUB_CART_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                setPosCartState(data);
                return true;
            }
            return false;
        })
        .catch(() => false);
}

function sendCartToKitchen() {
    const cartType = posCartState && posCartState.cart ? String(posCartState.cart.order_type || '').trim() : '';
    const meta = getActiveOrderMeta();
    const orderType = cartType || String(meta.orderType || '').trim();

    if (orderType === 'Table' && !meta.tableId) {
        showPosToast('Please select a table before sending to kitchen.', 'danger');
        return Promise.resolve(false);
    }

    return ensurePosCartInitialized({ confirm: false }).then((ready) => {
        if (!ready) return false;
        return posApiFetch(POS_CART_SEND_KITCHEN_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                cart_id: posCartState && posCartState.cart_id ? posCartState.cart_id : null,
            }),
        })
            .then((res) => res.json())
            .then((data) => {
                if (data && data.status === 'success') {
                    showPosToast('Sent to kitchen', 'success');
                    if (data && data.cart_id && data.cart) {
                        setPosCartState(data);
                    } else {
                        fetchPosCart();
                    }
                    // Refresh to reflect latest kitchen state and clear any stale UI.
                    setTimeout(() => {
                        window.location.reload();
                    }, 300);
                    return true;
                }
                if (data && data.msg) showPosMessage('error', data.msg);
                return false;
            })
            .catch(() => false);
    });
}

function buildAddonKey(addonEntries) {
    if (!Array.isArray(addonEntries) || !addonEntries.length) return '0';

    const parts = addonEntries
        .map((entry) => {
            if (entry && typeof entry === 'object') {
                const id = entry.id || '';
                const qty = Number(entry.qty || 0);
                if (!id || qty <= 0) return '';
                return `${String(id)}x${String(qty)}`;
            }
            const id = String(entry || '');
            return id ? id : '';
        })
        .filter(Boolean)
        .sort();

    return parts.length ? parts.join('-') : '0';
}

function buildCartKey(itemId, sizeId, addonEntries) {
    const sizePart = sizeId ? String(sizeId) : '0';
    const addonPart = buildAddonKey(addonEntries);
    return `${itemId}|${sizePart}|${addonPart}`;
}

function formatMoney(value) {
    return `\u20B9 ${Number(value).toFixed(2)}`;
}

function formatMoneyPlain(value) {
    const amount = Number(value);
    const safe = Number.isFinite(amount) ? amount : 0;
    return `\u20B9 ${safe.toFixed(2)}`;
}

function formatPriceWithOfferHtml(price, offer) {
    const base = Number(price || 0);
    const off = Number(offer || 0);
    const hasOffer = off > 0 && (base <= 0 || off < base);
    if (!hasOffer) return formatMoneyPlain(base);
    return `<span class="text-decoration-line-through me-1">${formatMoneyPlain(base)}</span><span class="text-danger">${formatMoneyPlain(off)}</span>`;
}

function formatPriceWithOfferText(price, offer) {
    const base = Number(price || 0);
    const off = Number(offer || 0);
    const hasOffer = off > 0 && (base <= 0 || off < base);
    return hasOffer ? `${formatMoneyPlain(base)} -> ${formatMoneyPlain(off)}` : formatMoneyPlain(base);
}

function escapeHtml(text) {
    const str = String(text ?? '');
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatReceiptDateTime(date) {
    try {
        const dt = date instanceof Date ? date : new Date();
        return dt.toLocaleString('en-IN', {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true,
        });
    } catch {
        return '';
    }
}

function getActiveCustomerPhone() {
    try {
        const activePane = getActiveOrderPaneElement();
        const selectEl = activePane ? activePane.querySelector('select[data-pos-customer-select="1"]') : null;
        const opt = selectEl && selectEl.options && selectEl.selectedIndex >= 0 ? selectEl.options[selectEl.selectedIndex] : null;
        return opt ? String(opt.getAttribute('data-customer-mobile') || '').trim() : '';
    } catch {
        return '';
    }
}

function getInvoiceItemDetailText(item, separator = ' / ') {
    const detailParts = [];

    if (item.size_label) {
        const sizePrice = Number(item.size_price ?? item.item_price ?? 0);
        const sizeOffer = Number(item.size_offer_price ?? item.item_offer_price ?? 0);
        detailParts.push(`Size: ${item.size_label} ${formatPriceWithOfferText(sizePrice, sizeOffer)}`);
    }

    if (Array.isArray(item.addons) && item.addons.length) {
        const addonLine = item.addons.map((addon) => {
            const name = String(addon.name || '');
            const qty = Math.max(0, Number(addon.qty || 0));
            return `${name} x${qty} ${formatPriceWithOfferText(addon.price, addon.offer_price)}`;
        }).join(', ');
        detailParts.push(`Addons: ${addonLine}`);
    } else if (item.addon_names) {
        detailParts.push(`Addons: ${item.addon_names}`);
    }

    return detailParts.join(separator);
}

function buildInvoicePrintMarkup() {
    const data = buildReceiptData();
    const meta = (typeof getActiveOrderMeta === 'function') ? getActiveOrderMeta() : {};
    const customerName = meta.customerName ? String(meta.customerName).trim() : 'Walk-in Customer';
    const customerPhone = getActiveCustomerPhone() || '-';
    const storeName = String(POS_STORE_INFO.name || 'Restaurant').trim() || 'Restaurant';
    const storeAddress = String(POS_STORE_INFO.address || '').trim();
    const storePhone = String(POS_STORE_INFO.phone || '').trim();

    const rows = data.items.map((item, idx) => {
        const qty = Number(item.qty) || 0;
        const unit = computeCartItemUnitPrice(item);
        const amount = unit * qty;
        const detailText = getInvoiceItemDetailText(item, ' / ');
        const detailHtml = detailText ? `<div class="muted">${escapeHtml(detailText)}</div>` : '';

        return `
            <tr>
                <td>${idx + 1}</td>
                <td>${escapeHtml(item.name || 'Item')}${detailHtml}</td>
                <td class="text-right">${qty}</td>
                <td class="text-right">${escapeHtml(formatMoneyPlain(unit))}</td>
                <td class="text-right">${escapeHtml(formatMoneyPlain(amount))}</td>
            </tr>
        `;
    }).join('');

    return `
  <div class="pos-print-sheet">
    <div class="header">
    <div>
      <div class="title">Invoice</div>
      <div class="muted">Invoice: ${escapeHtml(data.orderId ? ('#INV-' + data.orderId) : '-')}</div>
      <div class="muted">Date: ${escapeHtml(formatReceiptDateTime(data.datetime) || '-')}</div>
      <div class="muted">${escapeHtml(data.orderTypeLabel || '-')}</div>
    </div>
    <div class="text-right">
      <div class="store-name">${escapeHtml(storeName)}</div>
      ${storeAddress ? `<div class="muted">${escapeHtml(storeAddress)}</div>` : ''}
      <div class="muted">Phone: ${escapeHtml(storePhone || '-')}</div>
    </div>
    </div>

    <div class="section-grid">
      <div class="section">
      <h4>Invoice From</h4>
      <p><strong>${escapeHtml(storeName)}</strong></p>
      ${storeAddress ? `<p>${escapeHtml(storeAddress)}</p>` : '<p>-</p>'}
      <p>Phone: ${escapeHtml(storePhone || '-')}</p>
      </div>
      <div class="section">
      <h4>Bill To</h4>
      <p><strong>${escapeHtml(customerName)}</strong></p>
      <p>${escapeHtml(data.orderTypeLabel || '-')}</p>
      <p>Phone: ${escapeHtml(customerPhone)}</p>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th style="width: 40px;">#</th>
          <th>Item Details</th>
          <th class="text-right" style="width: 70px;">Qty</th>
          <th class="text-right" style="width: 100px;">Rate</th>
          <th class="text-right" style="width: 110px;">Amount</th>
        </tr>
      </thead>
      <tbody>
        ${rows}
      </tbody>
    </table>

    <div class="summary">
      <div class="summary-row"><span>Sub Total</span><strong>${escapeHtml(formatMoneyPlain(data.subtotal))}</strong></div>
      @if(!empty($gstTax))
      <div class="summary-row"><span>{{ $taxName }} ({{$taxPercentage}}%)</span><strong>${escapeHtml(formatMoneyPlain(data.tax))}</strong></div>
      @endif
      <div class="summary-row summary-total"><span>Total</span><strong>${escapeHtml(formatMoneyPlain(data.total))}</strong></div>
    </div>

    <div class="terms">
      <h4>Terms and Conditions</h4>
      <p>1. Goods once sold cannot be taken back or exchanged.</p>
      <p>2. We are not the manufacturers the company provides warranty.</p>
      <p>Note: Please ensure payment is made within 7 days of invoice date.</p>
    </div>
  </div>
`;
}

function cleanupInvoicePrintMode() {
    document.body.classList.remove('pos-printing-invoice');

    const styleEl = document.getElementById('pos-invoice-print-style');
    if (styleEl && styleEl.parentNode) {
        styleEl.parentNode.removeChild(styleEl);
    }

    const containerEl = document.getElementById('pos-invoice-print-container');
    if (containerEl && containerEl.parentNode) {
        containerEl.parentNode.removeChild(containerEl);
    }

    window.onafterprint = null;
}

function buildInvoicePrintDocument() {
    return `
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Invoice</title>
  <style>
    @page { size: A4; margin: 14mm; }
    body { font-family: Arial, sans-serif; font-size: 12px; color: #222; margin: 0; padding: 0; }
    .pos-print-sheet .header { display: flex; justify-content: space-between; gap: 24px; align-items: flex-start; margin-bottom: 18px; }
    .pos-print-sheet .title { font-size: 24px; font-weight: 700; margin: 0 0 6px; }
    .pos-print-sheet .store-name { font-size: 18px; font-weight: 700; margin: 0 0 6px; }
    .pos-print-sheet .muted { color: #666; font-size: 11px; margin-top: 4px; }
    .pos-print-sheet .section-grid { display: flex; justify-content: space-between; gap: 20px; margin: 18px 0; }
    .pos-print-sheet .section { flex: 1; }
    .pos-print-sheet .section h4,
    .pos-print-sheet .terms h4 { font-size: 13px; margin: 0 0 8px; }
    .pos-print-sheet .section p,
    .pos-print-sheet .terms p { margin: 0 0 6px; line-height: 1.45; }
    .pos-print-sheet table { width: 100%; border-collapse: collapse; margin-top: 14px; }
    .pos-print-sheet th,
    .pos-print-sheet td { border: 1px solid #d9d9d9; padding: 8px; vertical-align: top; }
    .pos-print-sheet th { background: #f5f5f5; text-align: left; }
    .pos-print-sheet .text-right { text-align: right; }
    .pos-print-sheet .summary { width: 280px; margin-left: auto; margin-top: 18px; }
    .pos-print-sheet .summary-row { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; }
    .pos-print-sheet .summary-total { font-weight: 700; font-size: 14px; border-top: 1px solid #d9d9d9; margin-top: 6px; padding-top: 10px; }
    .pos-print-sheet .terms { margin-top: 22px; }
  </style>
</head>
<body>${buildInvoicePrintMarkup()}</body>
</html>`;
}

function openInvoicePrintPopupWindow() {
    const popup = window.open('', '_blank', 'width=960,height=720');
    if (!popup) {
        return false;
    }

    popup.document.open();
    popup.document.write(buildInvoicePrintDocument());
    popup.document.close();
    popup.focus();

    setTimeout(() => {
        popup.print();
    }, 250);

    return true;
}

function buildReceiptData() {
    const cart = (posCartState && Array.isArray(posCartState.items)) ? posCartState.items : [];
    const cartMeta = (posCartState && posCartState.cart) ? posCartState.cart : null;
    const meta = (typeof getActiveOrderMeta === 'function') ? getActiveOrderMeta() : {};

    const orderId = cartMeta ? String(cartMeta.order_id || '').trim() : '';
    const orderType = cartMeta ? String(cartMeta.order_type || '').trim() : (meta.orderType || '');
    const tableNo = cartMeta ? String(cartMeta.table_no || '').trim() : (meta.tableName || '');
    const customerName = meta.customerName ? String(meta.customerName).trim() : '';

    const discount = posLastPaymentForPrint ? Math.max(0, Number(posLastPaymentForPrint.discount || 0)) : 0;
    const tips = posLastPaymentForPrint ? Math.max(0, Number(posLastPaymentForPrint.tips || 0)) : 0;
    const roundAmount = (value) => Number(Number(value || 0).toFixed(2));

    if (posLastOrderForPrint && posLastOrderForPrint.id && (!cart.length || !orderId)) {
        const order = posLastOrderForPrint;
        const rawItems = Array.isArray(order.items) ? order.items : [];
        const normalizedItems = rawItems.map((item) => {
            const qty = Math.max(1, Number(item.item_qty || item.qty || 0));
            const base = Number(item.price || 0);
            const offer = Number(item.offer_price || 0);
            const unit = offer > 0 ? offer : base;

            let addons = item.addons ?? null;
            if (typeof addons === 'string') {
                try { addons = JSON.parse(addons); } catch { addons = []; }
            }
            if (!Array.isArray(addons)) addons = [];

            return {
                name: String(item.item_name || item.name || 'Item'),
                qty,
                price: unit,
                item_price: base,
                item_offer_price: offer > 0 ? offer : null,
                size_label: String(item.variation_name || '').trim(),
                size_price: item.variation_price !== null ? Number(item.variation_price) : null,
                size_offer_price: item.variation_offer_price !== null ? Number(item.variation_offer_price) : null,
                addons,
                addon_names: '',
            };
        });

        const dt = (() => {
            const raw = order.order_date || order.created_at || null;
            if (!raw) return new Date();
            const parsed = new Date(raw);
            return Number.isNaN(parsed.getTime()) ? new Date() : parsed;
        })();

        return {
            datetime: dt,
            orderId: String(order.id),
            orderType: String(order.order_type || '').trim(),
            orderTypeLabel: getOrderTypeLabel(order),
            itemsCount: Number(order.items_count) || normalizedItems.reduce((sum, it) => sum + (Number(it.qty) || 0), 0),
            items: normalizedItems,
            subtotal: Number(order.subtotal) || 0,
            tax: Number(order.tax) || 0,
            total: Number(order.total) || 0,
            discount,
            tips,
            payable_total: roundAmount((Number(order.total) || 0) - discount),
        };
    }

    const itemsCount = cart.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
    const subtotal = cart.reduce((sum, item) => sum + (computeCartItemUnitPrice(item) * (Number(item.qty) || 0)), 0);
    const tax = subtotal * POS_TAX_RATE;
    const total = subtotal + tax;
    const payableTotal = roundAmount(total - discount);

    const orderTypeLabel = (() => {
        if (orderType === 'Table') {
            const parts = [];
            if (tableNo) parts.push(`Table: ${tableNo}`);
            if (customerName) parts.push(`Customer: ${customerName}`);
            return parts.length ? `Table (${parts.join(' / ')})` : 'Table';
        }
        if (orderType === 'Take Away' || orderType === 'Delivery') {
            return customerName ? `${orderType} (Customer: ${customerName})` : orderType;
        }
        return orderType || '-';
    })();

    return {
        datetime: new Date(),
        orderId,
        orderType,
        orderTypeLabel,
        itemsCount,
        items: cart,
        subtotal,
        tax,
        total,
        discount,
        tips,
        payable_total: payableTotal,
    };
}

function populateReceiptModal() {
    const modalEl = document.getElementById('print_reciept');
    if (!modalEl) return;

    const data = buildReceiptData();

    const dtEl = modalEl.querySelector('#pos-receipt-datetime');
    const orderNoEl = modalEl.querySelector('#pos-receipt-order-no');
    const countEl = modalEl.querySelector('#pos-receipt-items-count');
    const typeEl = modalEl.querySelector('#pos-receipt-order-type');

    if (dtEl) dtEl.textContent = formatReceiptDateTime(data.datetime) || '-';
    if (orderNoEl) orderNoEl.textContent = data.orderId ? `#${data.orderId}` : '-';
    if (countEl) countEl.textContent = String(data.itemsCount || 0);
    if (typeEl) typeEl.textContent = data.orderTypeLabel || '-';

    const itemsBlock = modalEl.querySelector('#pos-receipt-items-block');
    if (itemsBlock) {
        if (!data.items || !data.items.length) {
            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="text-center text-muted py-2">No items in cart.</div>
            `;
        } else {
            const linesHtml = data.items.map((item, idx) => {
                const name = escapeHtml(item.name || 'Item');
                const qty = Number(item.qty) || 0;
                const lineTotal = computeCartItemUnitPrice(item) * qty;

                const detailParts = [];
                if (item.size_label) {
                    const sizePrice = Number(item.size_price ?? item.item_price ?? 0);
                    const sizeOffer = Number(item.size_offer_price ?? item.item_offer_price ?? 0);
                    const sizePriceHtml = formatPriceWithOfferHtml(sizePrice, sizeOffer);
                    detailParts.push(`Size: ${escapeHtml(item.size_label)} ${sizePriceHtml}`);
                }
                if (Array.isArray(item.addons) && item.addons.length) {
                    const addonLine = item.addons.map((addon) => {
                        const name = escapeHtml(addon.name || '');
                        const qty = Math.max(0, Number(addon.qty || 0));
                        const priceHtml = formatPriceWithOfferHtml(addon.price, addon.offer_price);
                        return `${name} x${qty} ${priceHtml}`;
                    }).join(', ');
                    detailParts.push(`Addons: ${addonLine}`);
                } else if (item.addon_names) {
                    detailParts.push(`Addons: ${escapeHtml(item.addon_names)}`);
                }
                const detail = detailParts.length ? `<div class="fs-12 text-muted">${detailParts.join(' â€¢ ')}</div>` : '';

                return `
                    <div class="d-flex align-items-start justify-content-between gap-2 ${idx === data.items.length - 1 ? '' : 'pb-2 border-bottom'}">
                        <div class="flex-grow-1">
                            <div class="fs-14 fw-normal">${name} &times;${qty}</div>
                            ${detail}
                        </div>
                        <div class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(lineTotal))}</div>
                    </div>
                `;
            }).join('');

            itemsBlock.innerHTML = `
                <h5 class="mb-3 fs-16">Ordered Menus</h5>
                <div class="d-flex flex-column gap-2">${linesHtml}</div>
            `;
        }
    }

    const summaryBlock = modalEl.querySelector('#pos-receipt-summary-block');
    if (summaryBlock) {
        const discount = Math.max(0, Number(data.discount || 0));
        const tips = Math.max(0, Number(data.tips || 0));
        const hasDiscount = discount > 0 || !!posLastPaymentForPrint;
        const hasTips = tips > 0 || !!posLastPaymentForPrint;

        summaryBlock.innerHTML = `
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.subtotal))}</span></h6>
            <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasDiscount || hasTips ? 'mb-3' : 'mb-0'}">Tax (18%) <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(data.tax))}</span></h6>
            ${hasDiscount ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between ${hasTips ? 'mb-3' : 'mb-0'}">Discount <span class="fw-medium text-dark">- ${escapeHtml(formatMoneyPlain(discount))}</span></h6>` : ''}
            ${hasTips ? `<h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Tips <span class="fw-medium text-dark">${escapeHtml(formatMoneyPlain(tips))}</span></h6>` : ''}
        `;
    }

    const totalSpan = modalEl.querySelector('.modal-body h5.mb-0 span');
    if (totalSpan) totalSpan.textContent = formatMoneyPlain(data.payable_total ?? data.total);
}

function openReceiptPrintWindow(preopenedWin) {
    const data = buildReceiptData();
    if (!data.items || !data.items.length) {
        showPosMessage('error', 'No items in cart.');
        if (preopenedWin && !preopenedWin.closed) {
            try { preopenedWin.close(); } catch {}
        }
        return;
    }

    const discount = Math.max(0, Number(data.discount || 0));
    const tips = Math.max(0, Number(data.tips || 0));
    const payableTotal = Number(data.payable_total ?? data.total ?? 0);
    const hasDiscount = discount > 0 || !!posLastPaymentForPrint;
    const hasTips = tips > 0 || !!posLastPaymentForPrint;

    const lines = data.items.map((item) => {
        const qty = Number(item.qty) || 0;
        const unit = computeCartItemUnitPrice(item);
        const lineTotal = unit * qty;
        const detailParts = [];
        if (item.size_label) {
            const sizePrice = Number(item.size_price ?? item.item_price ?? 0);
            const sizeOffer = Number(item.size_offer_price ?? item.item_offer_price ?? 0);
            detailParts.push(`Size: ${item.size_label} ${formatPriceWithOfferText(sizePrice, sizeOffer)}`);
        }
        if (Array.isArray(item.addons) && item.addons.length) {
            const addonLine = item.addons.map((addon) => {
                const name = String(addon.name || '');
                const qty = Math.max(0, Number(addon.qty || 0));
                return `${name} x${qty} ${formatPriceWithOfferText(addon.price, addon.offer_price)}`;
            }).join(', ');
            detailParts.push(`Addons: ${addonLine}`);
        } else if (item.addon_names) {
            detailParts.push(`Addons: ${item.addon_names}`);
        }
        const detail = detailParts.length ? `<div class="muted">${escapeHtml(detailParts.join(' / '))}</div>` : '';

        return `
            <div class="row">
                <div class="left">
                    <div><strong>${escapeHtml(item.name || 'Item')}</strong> &times;${qty}</div>
                    ${detail}
                </div>
                <div class="right">${escapeHtml(formatMoneyPlain(lineTotal))}</div>
            </div>
        `;
    }).join('');

    const html = `
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Receipt</title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 12px; }
    .center { text-align: center; }
    .muted { color: #666; font-size: 11px; margin-top: 2px; }
    .hr { border-top: 1px dashed #999; margin: 10px 0; }
    .row { display: flex; justify-content: space-between; gap: 10px; margin: 6px 0; }
    .left { flex: 1; }
    .right { white-space: nowrap; text-align: right; }
    .totals { margin-top: 8px; }
    .totals .row { margin: 4px 0; }
  </style>
</head>
<body>
  <div class="center">
    <div><strong>Receipt</strong></div>
    <div class="muted">${escapeHtml(formatReceiptDateTime(data.datetime) || '')}</div>
    <div class="muted">Order: ${escapeHtml(data.orderId ? ('#' + data.orderId) : '-')}</div>
    <div class="muted">${escapeHtml(data.orderTypeLabel || '')}</div>
  </div>
  <div class="hr"></div>
  ${lines}
  <div class="hr"></div>
  <div class="totals">
  <div class="row"><div class="left">Sub Total</div><div class="right">${escapeHtml(formatMoneyPlain(data.subtotal))}</div></div>
  <div class="row"><div class="left">Tax (18%)</div><div class="right">${escapeHtml(formatMoneyPlain(data.tax))}</div></div>
  ${hasDiscount ? `<div class="row"><div class="left">Discount</div><div class="right">- ${escapeHtml(formatMoneyPlain(discount))}</div></div>` : ''}
  ${hasTips ? `<div class="row"><div class="left">Tips</div><div class="right">${escapeHtml(formatMoneyPlain(tips))}</div></div>` : ''}
  <div class="row"><div class="left"><strong>Total</strong></div><div class="right"><strong>${escapeHtml(formatMoneyPlain(payableTotal))}</strong></div></div>
  </div>
</body>
</html>`;

    const win = (preopenedWin && !preopenedWin.closed) ? preopenedWin : window.open('', '_blank', 'width=420,height=700');
    if (!win) {
        showPosMessage('error', 'Popup blocked. Please allow popups to print.');
        return;
    }
    win.document.open();
    win.document.write(html);
    win.document.close();
    win.focus();
    setTimeout(() => {
        win.print();
        win.close();
    }, 250);
}

function populateInvoiceModal() {
    const modalEl = document.getElementById('view_invoices');
    if (!modalEl) return;

    const data = buildReceiptData();

    const invoiceNoEl = modalEl.querySelector('#pos-invoice-no');
    if (invoiceNoEl) {
        invoiceNoEl.textContent = data.orderId ? `#INV-${data.orderId}` : '-';
    }

    const meta = (typeof getActiveOrderMeta === 'function') ? getActiveOrderMeta() : {};

    const billToEl = modalEl.querySelector('#pos-invoice-billto');
    const billToMetaEl = modalEl.querySelector('#pos-invoice-billto-meta');
    const billToPhoneEl = modalEl.querySelector('#pos-invoice-billto-phone');

    const customerName = meta.customerName ? String(meta.customerName).trim() : '';
    const orderTypeLabel = data.orderTypeLabel ? String(data.orderTypeLabel).trim() : '';

    const phone = getActiveCustomerPhone();

    if (billToEl) billToEl.textContent = customerName || 'Walk-in Customer';
    if (billToMetaEl) billToMetaEl.textContent = orderTypeLabel || '-';
    if (billToPhoneEl) billToPhoneEl.textContent = `Phone : ${phone || '-'}`;

    const tbody = modalEl.querySelector('#pos-invoice-items');
    if (tbody) {
        if (!data.items || !data.items.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-3">No items in cart.</td></tr>`;
        } else {
            tbody.innerHTML = data.items.map((item, idx) => {
                const qty = Number(item.qty) || 0;
                const unit = computeCartItemUnitPrice(item);
                const amount = unit * qty;

                const detailParts = [];
                if (item.size_label) {
                    const sizePrice = Number(item.size_price ?? item.item_price ?? 0);
                    const sizeOffer = Number(item.size_offer_price ?? item.item_offer_price ?? 0);
                    const sizePriceHtml = formatPriceWithOfferHtml(sizePrice, sizeOffer);
                    detailParts.push(`Size: ${escapeHtml(item.size_label)} ${sizePriceHtml}`);
                }
                if (Array.isArray(item.addons) && item.addons.length) {
                    const addonLine = item.addons.map((addon) => {
                        const name = escapeHtml(addon.name || '');
                        const qty = Math.max(0, Number(addon.qty || 0));
                        const priceHtml = formatPriceWithOfferHtml(addon.price, addon.offer_price);
                        return `${name} x${qty} ${priceHtml}`;
                    }).join(', ');
                    detailParts.push(`Addons: ${addonLine}`);
                } else if (item.addon_names) {
                    detailParts.push(`Addons: ${escapeHtml(item.addon_names)}`);
                }
                const detail = detailParts.length ? `<div class="fs-12 text-muted">${detailParts.join(' â€¢ ')}</div>` : '';

                return `
                    <tr>
                        <td>${idx + 1}</td>
                        <td>${escapeHtml(item.name || 'Item')}${detail}</td>
                        <td>${qty}</td>
                        <td>${escapeHtml(formatMoneyPlain(unit))}</td>
                        <td>${escapeHtml(formatMoneyPlain(amount))}</td>
                    </tr>
                `;
            }).join('');
        }
    }

    const subtotalEl = modalEl.querySelector('#pos-invoice-subtotal');
    const taxEl = modalEl.querySelector('#pos-invoice-tax');
    const totalEl = modalEl.querySelector('#pos-invoice-total');

    if (subtotalEl) subtotalEl.textContent = formatMoneyPlain(data.subtotal);
    if (taxEl) taxEl.textContent = formatMoneyPlain(data.tax);
    if (totalEl) totalEl.textContent = formatMoneyPlain(data.total);
}

function openInvoicePrintWindow() {
    const data = buildReceiptData();
    if (!data.items || !data.items.length) {
        showPosMessage('error', 'No items in cart.');
        return;
    }

    cleanupInvoicePrintMode();

    const styleEl = document.createElement('style');
    styleEl.id = 'pos-invoice-print-style';
    styleEl.textContent = `
        @page { size: A4; margin: 14mm; }
        #pos-invoice-print-container { display: none; }
        @media print {
            body.pos-printing-invoice > * { display: none !important; }
            body.pos-printing-invoice #pos-invoice-print-container { display: block !important; }
            body.pos-printing-invoice {
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container {
                position: static !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #222 !important;
                font-family: Arial, sans-serif !important;
                font-size: 12px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .header {
                display: flex !important;
                justify-content: space-between !important;
                gap: 24px !important;
                align-items: flex-start !important;
                margin-bottom: 18px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .title {
                font-size: 24px !important;
                font-weight: 700 !important;
                margin: 0 0 6px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .store-name {
                font-size: 18px !important;
                font-weight: 700 !important;
                margin: 0 0 6px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .muted {
                color: #666 !important;
                font-size: 11px !important;
                margin-top: 4px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .section-grid {
                display: flex !important;
                justify-content: space-between !important;
                gap: 20px !important;
                margin: 18px 0 !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .section {
                flex: 1 !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .section h4,
            body.pos-printing-invoice #pos-invoice-print-container .terms h4 {
                font-size: 13px !important;
                margin: 0 0 8px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .section p,
            body.pos-printing-invoice #pos-invoice-print-container .terms p {
                margin: 0 0 6px !important;
                line-height: 1.45 !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container table {
                width: 100% !important;
                border-collapse: collapse !important;
                margin-top: 14px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container th,
            body.pos-printing-invoice #pos-invoice-print-container td {
                border: 1px solid #d9d9d9 !important;
                padding: 8px !important;
                vertical-align: top !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container th {
                background: #f5f5f5 !important;
                text-align: left !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .text-right {
                text-align: right !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .summary {
                width: 280px !important;
                margin-left: auto !important;
                margin-top: 18px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .summary-row {
                display: flex !important;
                justify-content: space-between !important;
                gap: 12px !important;
                padding: 6px 0 !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .summary-total {
                font-weight: 700 !important;
                font-size: 14px !important;
                border-top: 1px solid #d9d9d9 !important;
                margin-top: 6px !important;
                padding-top: 10px !important;
            }
            body.pos-printing-invoice #pos-invoice-print-container .terms {
                margin-top: 22px !important;
            }
        }
    `;

    const containerEl = document.createElement('div');
    containerEl.id = 'pos-invoice-print-container';
    containerEl.innerHTML = buildInvoicePrintMarkup();

    document.head.appendChild(styleEl);
    document.body.appendChild(containerEl);
    document.body.classList.add('pos-printing-invoice');

    window.onafterprint = cleanupInvoicePrintMode;

    window.print();
    setTimeout(cleanupInvoicePrintMode, 1500);
}

function handlePosInvoicePrint(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    try {
        populateInvoiceModal();

        const data = buildReceiptData();
        if (!data.items || !data.items.length) {
            showPosMessage('error', 'No items in cart.');
            return false;
        }

        const opened = openInvoicePrintPopupWindow();
        if (!opened) {
            openInvoicePrintWindow();
        }
    } catch (error) {
        console.error('Invoice print failed:', error);
        alert((error && error.message) ? error.message : 'Invoice print failed.');
    }

    return false;
}

function getCookieValue(name) {
    const cookies = document.cookie ? document.cookie.split(';') : [];
    for (let i = 0; i < cookies.length; i++) {
        const part = cookies[i].trim();
        if (part.startsWith(name + '=')) {
            return part.substring(name.length + 1);
        }
    }
    return '';
}

function renderCart() {
    const cart = (posCartState && Array.isArray(posCartState.items)) ? posCartState.items : [];
    const visibleCart = cart.filter((item) => {
        const status = String(item && item.status ? item.status : '').trim().toLowerCase();
        return !status || status === 'pending';
    });
    const itemsEl = document.getElementById('pos-cart-items');
    const countEl = document.getElementById('pos-cart-count');
    const subtotalEl = document.getElementById('pos-cart-subtotal');
    const taxEl = document.getElementById('pos-cart-tax');
    const totalEl = document.getElementById('pos-cart-total');

    if (countEl) countEl.textContent = visibleCart.reduce((sum, item) => sum + item.qty, 0);

    let subtotal = 0;
    if (itemsEl) {
        if (!visibleCart.length) {
            itemsEl.innerHTML = '<div class="text-center text-muted py-3">No pending items in cart.</div>';
        } else {
            const html = visibleCart.map((item) => {
                const unitPrice = computeCartItemUnitPrice(item);
                const lineTotal = unitPrice * item.qty;
                subtotal += lineTotal;
                const detailParts = [];
                if (item.size_label) {
                    const sizePrice = Number(item.size_price ?? item.item_price ?? 0);
                    const sizeOffer = Number(item.size_offer_price ?? item.item_offer_price ?? 0);
                    const hasSizeOffer = sizeOffer > 0 && (sizePrice <= 0 || sizeOffer < sizePrice);
                    const sizePriceHtml = hasSizeOffer
                        ? `<span class="text-decoration-line-through me-1">${formatMoney(sizePrice)}</span><span class="text-danger">${formatMoney(sizeOffer)}</span>`
                        : `${formatMoney(sizePrice)}`;
                    detailParts.push(`Size: ${escapeHtml(item.size_label)} ${sizePriceHtml}`);
                }
                const detailHtml = detailParts.length
                    ? `<p class="mb-1 fs-12 text-muted">${detailParts.join(' â€¢ ')}</p>`
                    : '';
                const addonHtml = Array.isArray(item.addons) && item.addons.length
                    ? `
                        <div class="d-flex flex-column gap-1 mt-1">
                            ${item.addons.map((addon) => {
                                const totalQty = Number(addon.qty || 0);
                                const perUnitQty = Math.max(0, totalQty);
                                return `
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        ${(() => {
                                            const addonPrice = Number(addon.price || 0);
                                            const addonOffer = Number(addon.offer_price || 0);
                                            const hasAddonOffer = addonOffer > 0 && (addonPrice <= 0 || addonOffer < addonPrice);
                                            const addonPriceHtml = hasAddonOffer
                                                ? `<span class="text-decoration-line-through me-1">${formatMoney(addonPrice)}</span><span class="text-danger">${formatMoney(addonOffer)}</span>`
                                                : `${formatMoney(addonPrice)}`;
                                            return `<small class="text-muted text-truncate">Addon: ${escapeHtml(addon.name || '')} ${addonPriceHtml}</small>`;
                                        })()}
                                        <div class="quantity-control">
                                            <button type="button" class="minus-btn js-cart-addon-qty" data-id="${item.id}" data-addon-id="${escapeHtml(String(addon.id || ''))}" data-delta="-1"><i class="icon-minus"></i></button>
                                            <input type="text" class="quantity-input" value="${perUnitQty}" aria-label="Addon Quantity" readonly>
                                            <button type="button" class="add-btn js-cart-addon-qty" data-id="${item.id}" data-addon-id="${escapeHtml(String(addon.id || ''))}" data-delta="1"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    `
                    : '';
                return `
                <div class="menu-item p-2 rounded border shadow mb-3" data-id="${item.id}">
                    <div class="d-flex align-items-center justify-content-between flex-wrap flex-xl-nowrap gap-2">
                        <div class="d-flex align-items-center overflow-hidden">
                            <div class="avatar avatar-lg flex-shrink-0 me-2">
                                <img src="${item.image}" alt="food-img" class="img-fluid rounded">
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="mb-1 fs-14 fw-semibold text-truncate mb-2">${item.name}</h6>
                                ${detailHtml}
                                ${addonHtml}
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <div class="quantity-control">
                                <button type="button" class="minus-btn js-cart-qty" data-id="${item.id}" data-delta="-1"><i class="icon-minus"></i></button>
                                <input type="text" class="quantity-input" value="${item.qty}" aria-label="Quantity" readonly>
                                <button type="button" class="add-btn js-cart-qty" data-id="${item.id}" data-delta="1"><i class="icon-plus"></i></button>
                            </div>
                            <a href="#" class="btn btn-xs btn-icon fs-12 btn-light close-icon rounded-circle js-cart-remove" data-id="${item.id}"><i class="icon-x"></i></a>
                        </div>
                    </div>
                    <div class="pt-2 mt-2 border-top">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="text-center">
                                <span class="fs-12 mb-1 d-block fw-medium text-dark">Item Rate</span>
                                <p class="mb-0 fs-14 fw-normal">${formatMoney(unitPrice)}</p>
                            </div>
                            <div class="text-center">
                                <span class="fs-12 mb-1 d-block fw-medium text-dark">Amount</span>
                                <p class="mb-0 fs-14 fw-normal">${formatMoney(lineTotal)}</p>
                            </div>
                            <div class="text-center">
                                <span class="fs-12 mb-1 d-block fw-medium text-dark">Total</span>
                                <p class="mb-0 fs-14 fw-semibold text-dark">${formatMoney(lineTotal)}</p>
                            </div>
                        </div>
                    </div>
                </div>
                `;
            }).join('');
            itemsEl.innerHTML = html;
        }
    }

    const tax = subtotal * POS_TAX_RATE;
    const total = subtotal + tax;

    if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);
    if (taxEl) taxEl.textContent = formatMoney(tax);
    if (totalEl) totalEl.textContent = formatMoney(total);
}

function getActiveOrderMeta() {
    const activeTab = document.querySelector('.pos-right .tab-pane.show.active');
    const activeLink = document.querySelector('.pos-right .pos-tab .nav-link.active');
    const orderType = activeLink
        ? String(activeLink.getAttribute('data-order-type') || activeLink.textContent || '').trim()
        : 'Table';

    let waiterName = null;
    let customerId = null;
    let customerName = null;
    let tableId = null;
    let tableName = null;
    let roomName = null;

    if (activeTab) {
        const selects = activeTab.querySelectorAll('select');

        const getSelectedOption = (selectEl) => {
            if (!selectEl || !selectEl.options || selectEl.selectedIndex < 0) return null;
            return selectEl.options[selectEl.selectedIndex];
        };

        if (orderType === 'Take Away' || orderType === 'Delivery') {
            const customerSelect = selects[0] || null;
            const rawCustomer = customerSelect ? String(customerSelect.value || '').trim() : '';
            customerId = rawCustomer ? Number(rawCustomer) : null;
            const opt = getSelectedOption(customerSelect);
            customerName = opt ? String(opt.getAttribute('data-customer-name') || opt.textContent || '').trim() : null;

            if(customerName=="Select Customer")
            {
             customerName =null;
            }

        } else if (orderType === 'Table') {
            const tableSelect = selects[0] || null;
            const rawTable = tableSelect ? String(tableSelect.value || '').trim() : '';
            tableId = rawTable ? Number(rawTable) : null;
            const tableOpt = getSelectedOption(tableSelect);
            tableName = tableOpt ? String(tableOpt.getAttribute('data-table-name') || tableOpt.textContent || '').trim() : null;

            const customerSelect = selects[1] || null;
            const rawCustomer = customerSelect ? String(customerSelect.value || '').trim() : '';
            customerId = rawCustomer ? Number(rawCustomer) : null;
            const custOpt = getSelectedOption(customerSelect);
            customerName = custOpt ? String(custOpt.getAttribute('data-customer-name') || custOpt.textContent || '').trim() : null;

            if(customerName=="Select Customer")
            {
             customerName =null;
            }

        } else if (orderType === 'Room') {
            const roomSelect = selects[0] || null;
            roomName = roomSelect ? (String(roomSelect.value || '').trim() || null) : null;
            const customerSelect = selects[1] || null;
            const rawCustomer = customerSelect ? String(customerSelect.value || '').trim() : '';
            customerId = rawCustomer ? Number(rawCustomer) : null;
            const custOpt = getSelectedOption(customerSelect);
            customerName = custOpt ? String(custOpt.getAttribute('data-customer-name') || custOpt.textContent || '').trim() : null;

            if(customerName=="Select Customer")
            {
             customerName =null;
            }
        }
    }

    return { orderType, waiterName, customerId, customerName, tableId, tableName, roomName };
}

function getOrderTypeLabel(order) {
    const base = String((order && order.order_type) || '-').trim() || '-';
    const tableName = String((order && order.table_name) || '').trim();
    const roomName = String((order && order.room_name) || '').trim();
    const customerName = String((order && order.customer_name) || '').trim();

    const meta = tableName || roomName || '';
    if (meta) return `${base} (${meta})`;
    if (customerName && base !== '-') return `${base} (${customerName})`;
    return base;
}

function renderPayCompleteModal(order) {
    const modalEl = document.getElementById('pay_complete_order');
    const finalEl = document.getElementById('pos-pay-final-total');
    const orderNoEl = document.getElementById('pos-pay-order-no');
    const itemsCountEl = document.getElementById('pos-pay-items-count');
    const orderTypeEl = document.getElementById('pos-pay-order-type');
    const payCompleteBtn = document.getElementById('pos-pay-complete-btn');
    const itemsWrap = document.getElementById('pos-pay-ordered-items');
    const subtotalEl = document.getElementById('pos-pay-subtotal');
    const taxEl = document.getElementById('pos-pay-tax');
    const totalEl = document.getElementById('pos-pay-total');
    const discountEls = modalEl ? modalEl.querySelectorAll('.pos-pay-discount') : [];
    const tipsEls = modalEl ? modalEl.querySelectorAll('.pos-pay-tips') : [];
    const payAmountEls = modalEl ? modalEl.querySelectorAll('.pos-pay-amount') : [];
    const notesEls = modalEl ? modalEl.querySelectorAll('.pos-pay-notes') : [];

    const items = Array.isArray(order && order.items) ? order.items : [];
    const itemsCount = Number(order && order.items_count) || items.length || 0;
    const subtotal = Number(order && order.subtotal) || 0;
    const tax = Number(order && order.tax) || 0;
    const total = Number(order && order.total) || 0;

    posLastOrderForPrint = order || null;

    if (modalEl) {
        modalEl.dataset.orderId = order && order.id ? String(order.id) : '';
        modalEl.dataset.total = String(total);
    }

    if (finalEl) finalEl.textContent = formatMoney(total);
    if (orderNoEl) orderNoEl.textContent = order && order.id ? `#${order.id}` : '-';
    if (itemsCountEl) itemsCountEl.textContent = itemsCount;
    if (orderTypeEl) orderTypeEl.textContent = getOrderTypeLabel(order);
    if (payCompleteBtn) {
        const currentType = String((order && order.order_type) || '').trim();
        if (currentType === 'Table') {
            payCompleteBtn.classList.add('d-none');
        } else {
            payCompleteBtn.classList.remove('d-none');
        }
    }

    if (itemsWrap) {
        itemsWrap.innerHTML = '';
        if (!items.length) {
            itemsWrap.innerHTML = '<div class=\"text-muted fs-13\">No items.</div>';
        } else {
            items.forEach((item, index) => {
                const name = escapeHtml(String(item.item_name || item.name || 'Item'));
                const qty = Math.max(1, Number(item.item_qty || item.qty || 0));
                const unit = Number(item.offer_price || 0) > 0 ? Number(item.offer_price) : Number(item.price || 0);
                const lineTotal = Number(item.line_total || (unit * qty));
                const detailParts = [];

                const variationName = String(item.variation_name || '').trim();
                const variationQty = Number(item.variation_qty || 0);
                const variationPrice = item.variation_price !== null ? Number(item.variation_price) : null;
                const variationOffer = item.variation_offer_price !== null ? Number(item.variation_offer_price) : null;
                if (variationName) {
                    const variationPriceHtml = formatPriceWithOfferHtml(variationPrice || 0, variationOffer || 0);
                    const vQty = variationQty > 0 ? variationQty : qty;
                    detailParts.push(`Size: ${escapeHtml(variationName)} ×${vQty} ${variationPriceHtml}`);
                }

                if (Array.isArray(item.addons) && item.addons.length) {
                    const addonsText = item.addons
                        .filter((addon) => String(addon.name || '').trim())
                        .map((addon) => {
                            const addonName = escapeHtml(String(addon.name || '').trim());
                            const addonQty = Math.max(0, Number(addon.qty || 0));
                            const addonPrice = Number(addon.price || 0);
                            const addonOffer = Number(addon.offer_price || 0);
                            const priceHtml = formatPriceWithOfferHtml(addonPrice, addonOffer);
                            return `${addonName} ×${addonQty} ${priceHtml}`;
                        })
                        .filter(Boolean)
                        .join(', ');
                    if (addonsText) detailParts.push(`Addons: ${addonsText}`);
                }
                const row = document.createElement('h6');
                row.className = 'fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 orders-two';
                row.innerHTML = `${name} ×${qty} <span class=\"line\"></span><span class=\"fw-medium text-dark\">${escapeHtml(formatMoneyPlain(lineTotal))}</span>`;
                itemsWrap.appendChild(row);
                if (detailParts.length) {
                    const detailsEl = document.createElement('div');
                    detailsEl.className = 'text-muted fs-12 mb-2';
                    detailsEl.innerHTML = detailParts.join('<br>');
                    itemsWrap.appendChild(detailsEl);
                }
                if (index === items.length - 1) {
                    row.classList.remove('mb-3');
                }
            });
        }
    }

    if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);
    if (taxEl) taxEl.textContent = formatMoney(tax);
    if (totalEl) totalEl.textContent = formatMoney(total);

    discountEls.forEach((el) => { el.value = '0'; });
    tipsEls.forEach((el) => { el.value = '0'; });
    payAmountEls.forEach((el) => { el.value = Number(total).toFixed(2); });
    notesEls.forEach((el) => { el.value = ''; });
}

function fetchOrderDetails(orderId) {
    const url = POS_ORDER_SHOW_URL.replace('__ID__', encodeURIComponent(String(orderId || '')));
    return posApiFetch(url).then((res) => res.json());
}

function recalcPayAmounts() {
    const modalEl = document.getElementById('pay_complete_order');
    if (!modalEl) return;
    const total = Number(modalEl.dataset.total || 0);
    const fields = getActivePaymentFields();
    const discountEl = fields.discountEl;
    const tipsEl = fields.tipsEl;
    const payAmountEl = fields.payAmountEl;

    const discount = discountEl ? Math.max(0, Number(discountEl.value || 0)) : 0;
    const tips = tipsEl ? Math.max(0, Number(tipsEl.value || 0)) : 0;
    const payAmount = Math.max(0, Number((total - discount).toFixed(2)));

    if (payAmountEl) payAmountEl.value = payAmount.toFixed(2);
}

function getActivePaymentPane() {
    return document.querySelector('#pay_complete_order .tab-pane.active') || null;
}

function getActivePaymentFields() {
    const pane = getActivePaymentPane();
    if (!pane) {
        return { pane: null, discountEl: null, tipsEl: null, payAmountEl: null, notesEl: null };
    }
    return {
        pane,
        discountEl: pane.querySelector('.pos-pay-discount'),
        tipsEl: pane.querySelector('.pos-pay-tips'),
        payAmountEl: pane.querySelector('.pos-pay-amount'),
        notesEl: pane.querySelector('.pos-pay-notes'),
    };
}

function getActivePaymentMethod() {
    const pane = getActivePaymentPane();
    const id = pane ? String(pane.getAttribute('id') || '').trim() : '';
    if (id === 'order-tab7') return 'card';
    if (id === 'order-tab8') return 'upi';
    return 'cash';
}

function getActivePaymentNotes() {
    const fields = getActivePaymentFields();
    const textarea = fields.notesEl;
    return textarea ? String(textarea.value || '').trim() : '';
}

function completeOrderTransaction() {
    if (posPayCompleteInFlight) return;
    const modalEl = document.getElementById('pay_complete_order');
    const orderId = modalEl ? String(modalEl.dataset.orderId || '').trim() : '';
    const total = modalEl ? Number(modalEl.dataset.total || 0) : 0;
    const fields = getActivePaymentFields();
    const discountEl = fields.discountEl;
    const tipsEl = fields.tipsEl;
    const payAmountEl = fields.payAmountEl;
    const discount = discountEl ? Math.max(0, Number(discountEl.value || 0)) : 0;
    const tips = tipsEl ? Math.max(0, Number(tipsEl.value || 0)) : 0;
    const payAmount = payAmountEl ? Math.max(0, Number(payAmountEl.value || 0)) : Math.max(0, Number((total - discount).toFixed(2)));

    if (!orderId) {
        showPosToast('Order not found for payment.', 'danger');
        return;
    }

    const payload = {
        payment_method: getActivePaymentMethod(),
        payment_status: 'paid',
        discount,
        tips_amount: tips,
        pay_amount: payAmount,
        notes: getActivePaymentNotes(),
    };

    const btn = document.getElementById('pos-pay-complete-btn');
    if (btn) btn.disabled = true;
    posPayCompleteInFlight = true;

    const url = POS_ORDER_COMPLETE_URL.replace('__ID__', encodeURIComponent(orderId));
    posApiFetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                posLastPaymentForPrint = { discount, tips, pay_amount: payAmount };
                showPosToast('Payment completed successfully.', 'success');
                if (modalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                }
                const lastType = posLastOrderForPrint ? String(posLastOrderForPrint.order_type || '').trim() : '';
                if (lastType === 'Take Away' || lastType === 'Delivery') {
                    clearPosCart({ order_type: lastType }).finally(() => {
                        resetPosOrderSelections();
                        fetchPosCart();
                    });
                } else {
                    fetchPosCart();
                }
                return;
            }
            showPosToast((data && data.msg) || 'Unable to complete payment.', 'danger');
        })
        .catch(() => {
            showPosToast('Unable to complete payment.', 'danger');
        })
        .finally(() => {
            if (btn) btn.disabled = false;
            posPayCompleteInFlight = false;
        });
}

function placeOrder() {
    const cart = (posCartState && Array.isArray(posCartState.items)) ? posCartState.items : [];
    if (!cart.length) return;

    const subtotal = cart.reduce((sum, item) => sum + (computeCartItemUnitPrice(item) * (Number(item.qty) || 0)), 0);
    const tax = subtotal * POS_TAX_RATE;
    const total = subtotal + tax;
    const meta = getActiveOrderMeta();
    const cartMeta = (posCartState && posCartState.cart) ? posCartState.cart : null;
    const orderType = String(meta.orderType || (cartMeta ? cartMeta.order_type : '')).trim();

    if (!orderType) {
        showPosToast('Please select an order type before placing the order.', 'danger');
        return;
    }

    if (orderType === 'Table' && !meta.tableId) {
        showPosToast('Please select a table before placing the order.', 'danger');
        return;
    }

    if(orderType=="Table" )
    {
        if (!(posCartState && posCartState.pay_enabled)) {
        showPosToast('Please wait until all items are completed in kitchen before Pay & Complete Order.', 'danger');
        return;
        }

    }
    

    function roundOrderAmount(value) {
        return Number(Number(value || 0).toFixed(2));
    }

    function buildOrderItemPayload(item) {
        const qty = Math.max(1, Number(item.qty || 0));
        const basePrice = Number(item.item_price ?? 0);
        const image = String(item.image || item.item_image || '');
        const addonOriginalTotal = Array.isArray(item.addons)
            ? item.addons.reduce((sum, addon) => sum + (Number(addon.price || 0) * Math.max(0, Number(addon.qty || 0))), 0)
            : 0;
        const unitOriginalPrice = roundOrderAmount(basePrice + (qty > 0 ? (addonOriginalTotal / qty) : 0));
        const unitEffectivePrice = roundOrderAmount(computeCartItemUnitPrice(item));
        const hasOfferPrice = unitEffectivePrice > 0 && (unitOriginalPrice <= 0 || unitEffectivePrice < unitOriginalPrice);

        return {
            id: Number(item.item_id),
            name: item.name,
            image,
            qty,
            price: unitOriginalPrice,
            offer_price: hasOfferPrice ? unitEffectivePrice : 0,
            variation: item.size_id ? [{
                id: String(item.size_id),
                name: item.size_label || '',
                qty,
                price: roundOrderAmount(item.size_price ?? basePrice),
                offer_price: roundOrderAmount(item.size_offer_price ?? 0),
            }] : null,
            addons: Array.isArray(item.addons) && item.addons.length
                ? item.addons.map((addon) => ({
                    id: String(addon.id || ''),
                    name: addon.name || '',
                    qty: Math.max(0, Number(addon.qty || 0)),
                    price: roundOrderAmount(addon.price || 0),
                    offer_price: roundOrderAmount(addon.offer_price || 0),
                }))
                : null,
        };
    }

    const payload = {
        order_type: orderType,
        customer_id: meta.customerId,
        customer_name: meta.customerName,
        waiter_name: meta.waiterName,
        table_name: meta.tableName,
        room_name: meta.roomName,
        subtotal,
        tax,
        total,
        meta: {
            cart_id: cartMeta && cartMeta.id ? cartMeta.id : (posCartState ? posCartState.cart_id : null),
            cart_order_id: cartMeta ? (cartMeta.order_id || null) : null,
            customer_id: meta.customerId,
            table_id: meta.tableId,
        },
        items: cart.map((c) => buildOrderItemPayload(c)),
    };

    const csrfMeta = document.querySelector('meta[name=\"csrf-token\"]');
    let csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
    if (!csrf) {
        const xsrf = getCookieValue('XSRF-TOKEN');
        csrf = xsrf ? decodeURIComponent(xsrf) : '';
    }
    payload._token = csrf || undefined;
    fetch(POS_ORDER_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrf || '',
            'X-XSRF-TOKEN': csrf || '',
        },
        credentials: 'same-origin',
        body: JSON.stringify(payload),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data && data.status === 'success') {
                const orderId = data.order_id;
                const cartId = (posCartState && posCartState.cart && posCartState.cart.id) ? posCartState.cart.id : (posCartState ? posCartState.cart_id : null);
                addPosSubCart({ cart_id: cartId, order_id: orderId || null, order_type: orderType });
                if (orderId) {
                    fetchOrderDetails(orderId)
                        .then((detail) => {
                            if (detail && detail.status === 'success' && detail.order) {
                                renderPayCompleteModal(detail.order);
                                const payModalEl = document.getElementById('pay_complete_order');
                                if (payModalEl && window.bootstrap) {
                                    const modal = bootstrap.Modal.getOrCreateInstance(payModalEl);
                                    modal.show();
                                }
                                return;
                            }
                            showPosToast((detail && detail.msg) || 'Unable to load order details', 'danger');
                        })
                        .catch(() => {
                            showPosToast('Unable to load order details', 'danger');
                        });
                }
            }
        })
        .catch(() => {});
}

let posFiltersSearchTimer = null;

document.addEventListener('change', function (event) {
    if (event.target && event.target.classList.contains('js-food-type')) {
        submitPosFilters();
    }
    if (event.target && (event.target.classList.contains('size-qty') || event.target.classList.contains('addon-qty'))) {
        if (event.target.classList.contains('size-qty')) {
            const input = event.target;
            const raw = Number(input.value || 0);
            const normalized = Number.isFinite(raw) ? Math.max(0, Math.floor(raw)) : 0;
            input.value = normalized;
        }
        if (event.target.classList.contains('addon-qty')) {
            const input = event.target;
            const raw = Number(input.value || 0);
            const normalized = Number.isFinite(raw) ? Math.max(0, Math.floor(raw)) : 0;
            input.value = normalized;
        }
        const modalContent = document.getElementById('items-details-content');
        recalcItemDetails(modalContent);
    }
});

document.addEventListener('input', function (event) {
    if (event.target && (event.target.classList.contains('pos-pay-discount') || event.target.classList.contains('pos-pay-tips'))) {
        recalcPayAmounts();
    }
    if (event.target && event.target.id === 'pos-drafts-search') {
        posDraftState.query = String(event.target.value || '');
        renderDraftTable();
    }
    if (event.target && event.target.id === 'pos-filters-search') {
        if (posFiltersSearchTimer) {
            clearTimeout(posFiltersSearchTimer);
        }
        posFiltersSearchTimer = setTimeout(() => {
            submitPosFilters();
        }, 300);
    }
});

document.addEventListener('click', function (event) {
    const deleteConfirmBtn = event.target.closest('#pos-delete-modal-confirm');
    if (deleteConfirmBtn) {
        event.preventDefault();
        const handler = posDeleteModalHandler;
        posDeleteModalHandler = null;
        if (typeof handler === 'function') {
            const result = handler();
            if (result && typeof result.finally === 'function') {
                result.finally(() => {
                    const modalEl = document.getElementById('delete_modal');
                    if (modalEl && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                });
                return;
            }
        }
        const modalEl = document.getElementById('delete_modal');
        if (modalEl && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        return;
    }

    const draftEditBtn = event.target.closest('.js-pos-draft-edit');
    if (draftEditBtn) {
        event.preventDefault();
        const cartId = draftEditBtn.getAttribute('data-cart-id');
        switchToDraftCart(cartId);
        return;
    }

    const sortBtn = event.target.closest('.js-pos-drafts-sort');
    if (sortBtn) {
        event.preventDefault();
        posDraftState.sort = String(sortBtn.getAttribute('data-sort') || 'newest');
        const labelEl = document.getElementById('pos-drafts-sort-label');
        if (labelEl) {
            const map = { newest: 'Newest', oldest: 'Oldest', asc: 'Ascending', desc: 'Descending' };
            const text = map[posDraftState.sort] || 'Newest';
            labelEl.textContent = `Sort by : ${text}`;
        }
        renderDraftTable();
        return;
    }

    const draftDeleteBtn = event.target.closest('.js-pos-draft-delete');
    if (draftDeleteBtn) {
        event.preventDefault();
        const cartId = draftDeleteBtn.getAttribute('data-cart-id');
        const orderId = draftDeleteBtn.getAttribute('data-order-id');
        const label = orderId ? `#${orderId}` : 'this draft';
        openDeleteModal({
            message: `Delete ${label}? This will remove the draft and its items.`,
            onConfirm: () => deleteDraftCart(cartId).then((ok) => {
                if (ok) showPosToast(`Deleted ${label}`, 'success');
            }),
        });
        return;
    }

    const receiptOpenBtn = event.target.closest('.js-pos-print-receipt');
    if (receiptOpenBtn) {
        event.preventDefault();
        ensurePosCartInitialized().then((ready) => {
            if (!ready) return;
            populateReceiptModal();
            const modalEl = document.getElementById('print_reciept');
            if (modalEl && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
        return;
    }

    const receiptPrintBtn = event.target.closest('#pos-receipt-print-btn');
    if (receiptPrintBtn) {
        event.preventDefault();
        populateReceiptModal();
        openReceiptPrintWindow();
        return;
    }

    const invoiceOpenBtn = event.target.closest('.js-pos-open-invoice');
    if (invoiceOpenBtn) {
        event.preventDefault();
        ensurePosCartInitialized().then((ready) => {
            if (!ready) return;
            populateInvoiceModal();
            const modalEl = document.getElementById('view_invoices');
            if (modalEl && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
        return;
    }

    const invoicePrintBtn = event.target.closest('#pos-invoice-print-btn');
    if (invoicePrintBtn) {
        event.preventDefault();
        populateInvoiceModal();
        openInvoicePrintWindow();
        return;
    }

    const trigger = event.target.closest('.js-item-details');
    if (trigger) {
        const itemId = trigger.getAttribute('data-item-id');
        if (itemId) {
            loadItemDetails(itemId);
        }
    }

    const quickBtn = event.target.closest('.js-item-quick-add');
    if (quickBtn) {
        event.preventDefault();
        const itemId = quickBtn.getAttribute('data-item-id');
        const delta = Number(quickBtn.getAttribute('data-delta') || 0);
        if (itemId) {
            openItemDetailsWithQty(itemId, delta);
        }
    }

    const sizePlus = event.target.closest('.js-size-plus');
    if (sizePlus) {
        event.preventDefault();
        const row = sizePlus.closest('.size-tab');
        if (row) {
            const input = row.querySelector('.size-qty');
            if (input) input.value = Math.max(0, Number(input.value || 0) + 1);
        }
        const modalContent = document.getElementById('items-details-content');
        recalcItemDetails(modalContent);
    }

    const sizeMinus = event.target.closest('.js-size-minus');
    if (sizeMinus) {
        event.preventDefault();
        const row = sizeMinus.closest('.size-tab');
        if (row) {
            const input = row.querySelector('.size-qty');
            if (input) input.value = Math.max(0, Number(input.value || 0) - 1);
        }
        const modalContent = document.getElementById('items-details-content');
        recalcItemDetails(modalContent);
    }

    const addonPlus = event.target.closest('.js-addon-plus');
    if (addonPlus) {
        event.preventDefault();
        const row = addonPlus.closest('.addon-item');
        if (row) {
            const input = row.querySelector('.addon-qty');
            if (input) input.value = Math.max(0, Number(input.value || 0) + 1);
        }
        const modalContent = document.getElementById('items-details-content');
        recalcItemDetails(modalContent);
    }

    const addonMinus = event.target.closest('.js-addon-minus');
    if (addonMinus) {
        event.preventDefault();
        const row = addonMinus.closest('.addon-item');
        if (row) {
            const input = row.querySelector('.addon-qty');
            if (input) input.value = Math.max(0, Number(input.value || 0) - 1);
        }
        const modalContent = document.getElementById('items-details-content');
        recalcItemDetails(modalContent);
    }

    const addToCart = event.target.closest('.js-add-to-cart');
    if (addToCart) {
        event.preventDefault();
        const detailsModalEl = document.getElementById('items_details');
        if (detailsModalEl && detailsModalEl.contains(document.activeElement)) {
            document.activeElement.blur();
            moveFocusOutOfModal();
        }
        const itemId = addToCart.getAttribute('data-item-id');
        const name = addToCart.getAttribute('data-item-name');
        const price = Number(addToCart.getAttribute('data-item-price') || 0);
        const itemOfferPrice = Number(addToCart.getAttribute('data-item-offer-price') || 0);
        const image = addToCart.getAttribute('data-item-image') || '';
        const container = addToCart.closest('.items-content');
        const sizeRows = container ? Array.from(container.querySelectorAll('.size-tab')) : [];
        const hasSizes = sizeRows.length > 0;
        const qtyInput = container ? container.querySelector('.quantity-input') : null;
        const qty = hasSizes
            ? sizeRows.reduce((sum, row) => {
                const qtyEl = row.querySelector('.size-qty');
                return sum + Math.max(0, Number((qtyEl && qtyEl.value) || 0));
            }, 0)
            : Math.max(1, Number((qtyInput && qtyInput.value) || 1));

        if (itemId) {
            const lines = [];

            if (hasSizes) {
                if (qty <= 0) {
                    showPosMessage('error', 'Please select a size quantity.');
                    return;
                }
                if (container) syncSizeAddonGroups(container);
                sizeRows.forEach((row) => {
                    const qtyEl = row.querySelector('.size-qty');
                    const rowQty = Math.max(0, Number((qtyEl && qtyEl.value) || 0));
                    if (rowQty <= 0) return;
                    const rowPrice = Number(row.getAttribute('data-price') || 0);
                    const sizeId = row.getAttribute('data-variation-id') || '';
                    const sizeLabel = row.getAttribute('data-size') || '';
                    const addonEntries = collectAddonEntries(container, sizeId);
                    const addonUnitTotal = addonEntries.reduce((sum, entry) => sum + (effectivePrice(entry.price, entry.offer_price) * entry.qty), 0);
                    const linePrice = rowPrice + addonUnitTotal;
                    const cartKey = buildCartKey(itemId, sizeId, addonEntries);

                lines.push({
                    cart_key: cartKey,
                    item_id: Number(itemId),
                    name,
                    price: Number(linePrice.toFixed(2)),
                    item_offer_price: null,
                    image,
                    qty: rowQty,
                    size_id: sizeId || null,
                    size_label: sizeLabel || '',
                    size_price: Number(rowPrice.toFixed(2)),
                    addons: addonEntries,
                });
            });
        } else {
            const addonEntries = collectAddonEntries(container, null);
            const cartKey = buildCartKey(itemId, '', addonEntries);
            const addonUnitTotal = addonEntries.reduce((sum, entry) => sum + (effectivePrice(entry.price, entry.offer_price) * entry.qty), 0);
            const baseEffective = effectivePrice(price, itemOfferPrice);
            const linePrice = baseEffective + addonUnitTotal;

            lines.push({
                cart_key: cartKey,
                item_id: Number(itemId),
                name,
                price: Number(linePrice.toFixed(2)),
                item_price: Number(price.toFixed(2)),
                item_offer_price: Number(itemOfferPrice.toFixed(2)),
                image,
                qty,
                size_id: null,
                size_label: '',
                addons: addonEntries,
            });
            }

            if (!lines.length) return;
            const activeType = getActiveOrderTypeForCart();
            const tableMeta = getSelectedTableMeta();
            const needsInit = !(activeType === 'Table' && !(tableMeta && tableMeta.id));
            const initPromise = needsInit ? ensurePosCartInitialized() : Promise.resolve(true);
            initPromise.then((ready) => {
                if (!ready) return;
                addPosCartLines(lines).then((ok) => {
                    if (!ok) return;

                    if (detailsModalEl && window.bootstrap) {
                        const detailsModal = bootstrap.Modal.getOrCreateInstance(detailsModalEl);
                        detailsModal.hide();
                    }
                    showPosToast(`${name} Added to the cart`, 'success');
                });
            });
        }
    }

    const removeBtn = event.target.closest('.js-cart-remove');
    if (removeBtn) {
        event.preventDefault();
        const id = removeBtn.getAttribute('data-id');
        removePosCartItem(id);
    }

    const qtyBtn = event.target.closest('.js-cart-qty');
    if (qtyBtn) {
        event.preventDefault();
        const id = qtyBtn.getAttribute('data-id');
        const delta = Number(qtyBtn.getAttribute('data-delta') || 0);
        updatePosCartItemQty(id, delta);
    }

    const addonQtyBtn = event.target.closest('.js-cart-addon-qty');
    if (addonQtyBtn) {
        event.preventDefault();
        const id = addonQtyBtn.getAttribute('data-id');
        const addonId = addonQtyBtn.getAttribute('data-addon-id');
        const delta = Number(addonQtyBtn.getAttribute('data-delta') || 0);
        if (id && addonId) {
            updatePosCartAddonQty(id, addonId, delta);
        }
    }

    const placeOrderBtn = event.target.closest('#pos-place-order');
    if (placeOrderBtn) {
        event.preventDefault();
        if (placeOrderBtn.classList.contains('disabled') || placeOrderBtn.getAttribute('aria-disabled') === 'true') {
            return;
        }
        placeOrder();
    }

    const sendKitchenBtn = event.target.closest('#send-to-kitchen');
    if (sendKitchenBtn) {
        event.preventDefault();
        if (sendKitchenBtn.classList.contains('disabled') || sendKitchenBtn.getAttribute('aria-disabled') === 'true') {
            return;
        }
        sendCartToKitchen();
    }

    const payCompleteBtn = event.target.closest('#pos-pay-complete-btn');
    if (payCompleteBtn) {
        event.preventDefault();
        completeOrderTransaction();
    }
});

// Recalculate pay amount when switching payment tabs in the Pay & Complete Order modal.
document.addEventListener('click', function (event) {
    const tab = event.target ? event.target.closest('#pay_complete_order [data-bs-toggle="tab"]') : null;
    if (!tab) return;
    // Schedule after click to let bootstrap handle the tab switch state.
    setTimeout(() => {
        recalcPayAmounts();
    }, 0);
});

document.addEventListener('shown.bs.tab', function (event) {
    const tab = event.target;
    if (!tab) return;
    if (!tab.closest('#pay_complete_order')) return;
    recalcPayAmounts();
});

document.addEventListener('submit', function (event) {
    if (event.target && event.target.id === 'pos-filters') {
        event.preventDefault();
        submitPosFilters();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    fetchPosCart();
});

document.addEventListener('show.bs.modal', function (event) {
    const modal = event.target;
    if (modal && modal.id === 'items_details') {
        lastPosModalFocus = document.activeElement;
    }
    if (modal && modal.id === 'draft_details') {
        const searchEl = document.getElementById('pos-drafts-search');
        posDraftState.query = searchEl ? String(searchEl.value || '') : '';
        fetchPosDrafts();
    }
    if (modal && modal.id === 'delete_modal') {
        const trigger = event.relatedTarget;
        if (trigger) {
            const message = trigger.getAttribute('data-delete-message');
            const action = trigger.getAttribute('data-delete-action');
            const href = trigger.getAttribute('data-delete-href');
            setDeleteModalMessage(message || 'Are you sure you want to delete?');
            if (action === 'navigate' && href) {
                posDeleteModalHandler = () => {
                    window.location.href = href;
                };
            }
        }
    }
});

document.addEventListener('hide.bs.modal', function (event) {
    const modal = event.target;
    if (modal && modal.id === 'items_details') {
        if (modal.contains(document.activeElement)) {
            moveFocusOutOfModal();
        }
    }
});

document.addEventListener('hidden.bs.modal', function (event) {
    const modal = event.target;
    if (modal && modal.id === 'items_details') {
        if (lastPosModalFocus && typeof lastPosModalFocus.focus === 'function') {
            lastPosModalFocus.focus();
        } else {
            moveFocusOutOfModal();
        }
        lastPosModalFocus = null;
    }
    if (modal && modal.id === 'item_view') {
        cleanupPosBackdrops();
    }
    if (modal && modal.id === 'delete_modal') {
        posDeleteModalHandler = null;
    }
});



</script>
<script>
$(document).ready(function () {
    $('.pos-right .pos-tab a[data-bs-toggle="tab"]').on('click', function () {
        if (typeof posSyncingInputs !== 'undefined' && posSyncingInputs) return;
        setTimeout(() => ensurePosCartInitialized({ confirm: true }), 0);
    });

    $('.pos-right .pos-tab a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
        if (typeof posSyncingInputs !== 'undefined' && posSyncingInputs) return;
        ensurePosCartInitialized({ confirm: true });
    });

    $('#pos-table-select').on('change', function () {
        if (typeof posSyncingInputs !== 'undefined' && posSyncingInputs) return;
        ensurePosCartInitialized({ confirm: true });
    });

    $(document).on('change', '.pos-right select[data-pos-customer-select="1"]', function () {
        if (typeof posSyncingInputs !== 'undefined' && posSyncingInputs) return;
        ensurePosCartInitialized({ confirm: true });
    });

    $('#pos-new-order').on('click', function (event) {
        event.preventDefault();

        // Start a fresh order: clear previously selected customer/table without triggering init twice.
        try {
            posSyncingInputs += 1;
            const customerSelects = document.querySelectorAll('.pos-right select[data-pos-customer-select="1"]');
            customerSelects.forEach((selectEl) => {
                if (!selectEl) return;
                $(selectEl).val('').trigger('change');
            });
            const tableSelect = document.getElementById('pos-table-select');
            if (tableSelect) {
                $(tableSelect).val('').trigger('change');
            }
        } finally {
            posSyncingInputs = Math.max(0, (posSyncingInputs || 0) - 1);
        }

        ensurePosCartInitialized({ confirm: true, force_new: true }).then((ok) => {
            if (ok) {
                showPosToast('New order started.', 'success');
                fetchPosDrafts();
            }
        });
    });

});
</script>
<script>
(function () {
    if (typeof window.jQuery === 'undefined') return;

    function findOptionByValue(selectEl, value) {
        if (!selectEl || !selectEl.options) return null;
        for (let i = 0; i < selectEl.options.length; i++) {
            const opt = selectEl.options[i];
            if (String(opt.value) === String(value)) return opt;
        }
        return null;
    }

    function getActiveCustomerSelectEl() {
        const activePane = getActiveOrderPaneElement();
        if (activePane) {
            const within = activePane.querySelector('select[data-pos-customer-select="1"]');
            if (within) return within;
        }
        return document.querySelector('select[data-pos-customer-select="1"]');
    }

    function getAllCustomerSelectEls() {
        return Array.from(document.querySelectorAll('select[data-pos-customer-select="1"]'));
    }

    function buildCustomerLabel(customer) {
        const name = String((customer && customer.name) || '').trim();
        const mobile = String((customer && customer.mobile_number) || '').trim();
        if (!name) return mobile || '';
        return mobile ? `${name} - ${mobile}` : name;
    }

    function upsertCustomerOption(customer, selectActive) {
        const id = String((customer && customer.id) || '').trim();
        if (!id) return;

        const label = buildCustomerLabel(customer);
        const selects = getAllCustomerSelectEls();
        const activeSelect = selectActive ? getActiveCustomerSelectEl() : null;

        selects.forEach((selectEl) => {
            if (!selectEl) return;
            let optionEl = findOptionByValue(selectEl, id);
            if (!optionEl) {
                optionEl = new Option(label, id, false, false);
                selectEl.add(optionEl);
            } else {
                optionEl.textContent = label;
            }
            optionEl.dataset.customerName = (customer && customer.name) || '';
            optionEl.dataset.customerMobile = (customer && customer.mobile_number) || '';

            const isCurrentSelection = String(selectEl.value || '') === id;
            if (selectActive && activeSelect && selectEl === activeSelect) {
                $(selectEl).val(id).trigger('change');
                return;
            }

            if (isCurrentSelection) {
                $(selectEl).trigger('change');
            } else {
                $(selectEl).trigger('change.select2');
            }
        });
    }

    function hideModal(modalId) {
        const el = document.getElementById(modalId);
        if (!el || !window.bootstrap) return;
        bootstrap.Modal.getOrCreateInstance(el).hide();
    }

    const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';
    const editUrlTemplate = "{{ route('admin.customers.edit', ['id' => '__ID__']) }}";
    const updateUrlTemplate = "{{ route('admin.customers.update', ['id' => '__ID__']) }}";

    const addForm = document.getElementById('pos-add-customer-form');
    if (addForm) {
        $(document).on('submit', '#pos-add-customer-form', function (e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action');
            if (!action) return;

            const $submitBtn = $form.find('button[type="submit"]');
            $submitBtn.prop('disabled', true);

            const formData = new FormData(addForm);
            $.ajax({
                url: action,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : undefined,
                dataType: 'json',
            })
                .done(function (response) {
                    if (response && response.status === 'success' && response.data) {
                        upsertCustomerOption(response.data, true);
                        hideModal('add_customer');
                        addForm.reset();
                        const customerName = String((response.data && response.data.name) || '').trim();
                        showPosToast(
                            (response && response.msg) || (customerName ? `${customerName} added successfully.` : 'Customer added successfully.'),
                            'success'
                        );
                    } else {
                        showPosToast((response && response.msg) || 'Unable to save customer', 'danger');
                    }
                })
                .fail(function (xhr) {
                    showPosToast((xhr && xhr.responseJSON && xhr.responseJSON.msg) || 'Unable to save customer', 'danger');
                })
                .always(function () {
                    $submitBtn.prop('disabled', false);
                });
        });

        $('#add_customer').on('hidden.bs.modal', function () {
            addForm.reset();
        });
    }

    const editForm = document.getElementById('pos-edit-customer-form');
    if (editForm) {
        const editModalEl = document.getElementById('edit_customer');
        if (editModalEl) {
            editModalEl.addEventListener('show.bs.modal', function (event) {
                const selectEl = getActiveCustomerSelectEl();
                const selectedId = String((selectEl && selectEl.value) || '').trim();
                if (!selectedId) {
                    showPosToast('Please select a customer first', 'danger');
                    event.preventDefault();
                    return;
                }

                const selectedOption = findOptionByValue(selectEl, selectedId);
                if (selectedOption) {
                    $('#pos-edit-customer-name').val(selectedOption.dataset.customerName || '');
                    $('#pos-edit-customer-mobile').val(selectedOption.dataset.customerMobile || '');
                    $('#pos-edit-customer-email').val('');
                    $('#pos-edit-customer-dob').val('');
                    $('#pos-edit-customer-gender').val('');
                }

                $('#pos-edit-customer-id').val(selectedId);
                editForm.setAttribute('action', updateUrlTemplate.replace('__ID__', encodeURIComponent(selectedId)));

                $.ajax({
                    url: editUrlTemplate.replace('__ID__', encodeURIComponent(selectedId)),
                    method: 'GET',
                    dataType: 'json',
                })
                    .done(function (response) {
                        if (response && response.status === 'success' && response.data) {
                            const data = response.data;
                            $('#pos-edit-customer-id').val(data.id || selectedId);
                            $('#pos-edit-customer-name').val(data.name || '');
                            $('#pos-edit-customer-mobile').val(data.mobile_number || '');
                            $('#pos-edit-customer-email').val(data.email || '');
                            $('#pos-edit-customer-dob').val(data.dob || '');
                            $('#pos-edit-customer-gender').val(data.gender || '');
                            $('#pos-edit-customer-status').val(data.status || 'Active');
                            editForm.setAttribute('action', updateUrlTemplate.replace('__ID__', encodeURIComponent(data.id || selectedId)));
                        } else {
                            showPosToast((response && response.msg) || 'Unable to load customer', 'danger');
                            setTimeout(function () {
                                hideModal('edit_customer');
                            }, 0);
                        }
                    })
                    .fail(function () {
                        showPosToast('Unable to load customer', 'danger');
                        setTimeout(function () {
                            hideModal('edit_customer');
                        }, 0);
                    });
            });

            $('#edit_customer').on('hidden.bs.modal', function () {
                editForm.reset();
                editForm.setAttribute('action', '');
                $('#pos-edit-customer-id').val('');
                $('#pos-edit-customer-status').val('Active');
            });
        }

        $(document).on('submit', '#pos-edit-customer-form', function (e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action');
            const customerId = String($('#pos-edit-customer-id').val() || '').trim();
            // if (!action || !customerId) {
            //     alert('Please select a customer first');
            //     return;
            // }

            const $submitBtn = $form.find('button[type="submit"]');
            $submitBtn.prop('disabled', true);

            const formData = new FormData(editForm);
            $.ajax({
                url: action,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : undefined,
                dataType: 'json',
            })
                .done(function (response) {
                    if (response && response.status === 'success' && response.data) {
                        upsertCustomerOption(response.data, true);
                        hideModal('edit_customer');
                        const customerName = String((response.data && response.data.name) || '').trim();
                        showPosToast(
                            (response && response.msg) || (customerName ? `${customerName} updated successfully.` : 'Customer updated successfully.'),
                            'success'
                        );
                    } else {
                        showPosToast((response && response.msg) || 'Unable to update customer', 'danger');
                    }
                })
                .fail(function (xhr) {
                    showPosToast((xhr && xhr.responseJSON && xhr.responseJSON.msg) || 'Unable to update customer', 'danger');
                })
                .always(function () {
                    $submitBtn.prop('disabled', false);
                });
        });
    }
})();
</script>
</div>
