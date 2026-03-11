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
                            <a href="orders.html" class="d-inline-flex align-items-center"><i class="icon-list-todo me-1"></i>Orders</a>
                            <a href="kitchen.html" class="d-inline-flex align-items-center"><i class="icon-drumstick me-1"></i>Kitchen</a>
                            <a href="reservations.html" class="d-inline-flex align-items-center"><i class="icon-file-clock me-1"></i>Reservation</a>
                            <a href="table.html" class="d-inline-flex align-items-center"><i class="icon-concierge-bell me-1"></i>Table</a>
                        </div>
                       

                        <ul class="header-notification">

                             <li class="d-none d-sm-flex">
                                <a href="#" class="btn btn-sm btn-primary d-inline-flex align-items-cente" >  <i class="icon-crown me-1"></i> Plan Name</a>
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
                                            <a href="store-settings.html" class="dropdown-item">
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

                <div class="slider-wrapper mb-4 pb-4 border-bottom">
            
                    <div class="d-flex align-items-center flex-wrap gap-3 mb-4">
                            <h3 class="mb-0">Recent Orders</h3>   
                        <div class="d-flex align-items-center flex-wrap  justify-content-between gap-2 flex-fill">
                            <ul class="nav nav-tabs nav-tabs-solid border-0 align-items-center flex-wrap gap-2" role="tablist">
                                <li class="nav-item">                                             
                                    <a href="#" class="nav-link active shadow-sm" data-bs-toggle="tab" data-bs-target="#all">All Orders</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab"  data-bs-target="#dinein">Dine In</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab"  data-bs-target="#takeaway">Take Away</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab"  data-bs-target="#delivery">Delivery</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab"  data-bs-target="#table">Table</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link shadow-sm" data-bs-toggle="tab"  data-bs-target="#rooms"> Room</a>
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

                            <!-- Tab -->
                        <div class="tab-pane fade" id="rooms">

                            <div class="rooms-slider">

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

                <div id="pos-menu">
                    @include('admin.pos.menu')
                </div>
            <div class="col-lg-4">
                <div class="pos-right">

                    <!-- Title  -->
                    <div class="p-3 d-flex align-items-center justify-content-between flex-wrap border-bottom">
                        <h6 class="mb-0">Order #56998</h6>
                        <p class="mb-0">08 Oct, 2025, 12:44 PM</p> 
                    </div>

                    <!-- Tabs  -->
                    <div class="item border-bottom">
                        <!-- Tabs -->
                        <ul class="nav nav-tabs nav-tabs-solid border-0 mb-3 align-items-center justify-content-between flex-wrap gap-1 pos-tab" role="tablist">
                            <li class="nav-item flex-fill">                                             
                                <a href="#order-tab1" class="nav-link active justify-content-center shadow-sm" data-bs-toggle="tab"><i class="icon-wine"></i>Dine In</a>
                            </li>
                            <li class="nav-item flex-fill">
                                <a href="#order-tab2" class="nav-link justify-content-center shadow-sm" data-bs-toggle="tab"><i class="icon-shopping-bag"></i>Take Away</a>
                            </li>
                            <li class="nav-item flex-fill">
                                <a href="#order-tab3" class="nav-link flex-fill justify-content-center shadow-sm" data-bs-toggle="tab"><i class="icon-check-check"></i>Delivery</a>
                            </li>
                            <li class="nav-item flex-fill">
                                <a href="#order-tab4" class="nav-link flex-fill justify-content-center shadow-sm" data-bs-toggle="tab"><i class="icon-land-plot"></i>Table</a>
                            </li>
                                <li class="nav-item flex-fill">
                                <a href="#order-tab5" class="nav-link flex-fill justify-content-center shadow-sm" data-bs-toggle="tab"><i class="icon-land-plot"></i>Room</a>
                            </li>
                        </ul> 

                        <div class="tab-content">

                            <!-- TAb 1 -->
                            <div class="tab-pane show active" id="order-tab1">

                                <!-- Start row -->
                                <div class="row g-2">
                                    <div class="col-lg-5">
                                        <select class="select">
                                            <option>Waiter</option>
                                            <option>Andrew Fletcher</option>
                                            <option>Morgan Evans</option>
                                            <option>Maria Gonzalez</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="input-item d-flex align-items-center gap-2">
                                                <select class="select2">
                                                <option>Select Customer</option>
                                                <option>Sue Allen</option>
                                                <option>Frank Barrett</option>
                                                <option>Jim Vickers</option>
                                            </select>
                                            <button class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAb 2 -->
                            <div class="tab-pane show" id="order-tab2">

                                <!-- Start row -->
                                <div class="row g-2">
                                    <div class="col-lg-11">
                                        <div class="input-item d-flex align-items-center gap-2">
                                                <select class="select2">
                                                <option>Select Customer</option>
                                                <option>Sue Allen</option>
                                                <option>Frank Barrett</option>
                                                <option>Jim Vickers</option>
                                            </select>
                                            <button class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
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
                                                <select class="select2">
                                                <option>Select Customer</option>
                                                <option>Sue Allen</option>
                                                <option>Frank Barrett</option>
                                                <option>Jim Vickers</option>
                                            </select>
                                            <button class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAb 4 -->
                            <div class="tab-pane show" id="order-tab4">

                                <!-- Start row -->
                                <div class="row g-2">
                                    <div class="col-lg-5">
                                        <select class="select">
                                            <option>Table</option>
                                            <option>Table 1 </option>
                                            <option>Table 2</option>
                                            <option>Table 3</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="input-item d-flex align-items-center gap-2">
                                            <select class="select2">
                                                <option>Select Customer</option>
                                                <option>Sue Allen</option>
                                                <option>Frank Barrett</option>
                                                <option>Jim Vickers</option>
                                            </select>
                                            <button class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                                <!-- TAb 5 -->
                            <div class="tab-pane show" id="order-tab5">

                                <!-- Start row -->
                                <div class="row g-2">
                                    <div class="col-lg-5">
                                        <select class="select">
                                            <option>Room</option>
                                            <option>Room No 1 </option>
                                            <option>Room No 2</option>
                                            <option>Room No 3</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="input-item d-flex align-items-center gap-2">
                                            <select class="select2">
                                                <option>Select Customer</option>
                                                <option>Sue Allen</option>
                                                <option>Frank Barrett</option>
                                                <option>Jim Vickers</option>
                                            </select>
                                            <button class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <button class="border-0 btn btn-icon bg-transparent fs-16 text-dark" data-bs-toggle="modal" data-bs-target="#edit_customer"><i class="icon-pencil-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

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
                            <p class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0">Tax (18%)<span id="pos-cart-tax" class="fw-medium text-dark">&#8377; 0.00</span> </p>
                        </div>
                    </div>
                    <!-- Paid Item -->
                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <h5 class="mb-0">Amount to be Paid</h5>
                        <h5 id="pos-cart-total" class="mb-0">&#8377; 0.00</h5>
                    </div>

                    <!-- Order Item -->
                    <div class="p-3">
                        <a href="#" id="pos-place-order" class="btn btn-primary w-100 mb-4">Place an Order</a>
                        <!-- start row -->
                        <div class="row g-3">
                            <div class="col-sm-4">
                                <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer"></i>Print</a>
                            </div>
                            <div class="col-sm-4">
                                <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm"  data-bs-toggle="modal" data-bs-target="#view_invoices"><i class="icon-file-chart-column"></i>Invoice</a>
                            </div>
                            <div class="col-sm-4">
                                <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#draft_details"><i class="icon-files"></i>Draft</a>
                            </div>
                            <div class="col-sm-4">
                                <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x"></i>Cancel</a>
                            </div>
                            <div class="col-sm-4">
                                <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm"><i class="icon-zap"></i>Void</a>
                            </div>
                            <div class="col-sm-4">
                                <a href="#" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#transactions_details"><i class="icon-file-chart-line"></i>Tranactions</a>
                            </div>
                        </div>
                        <!-- end row -->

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
                    <p class="mb-0"> Total : <span id="pos-order-total" class="text-dark">₹ 0.00</span> </p>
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
                        <input type="text" class="form-control" placeholder="Search">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div>
                    <!-- sort by -->
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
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
                                            ₹ 34.50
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
                                        <td>₹ 78.20</td>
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
                                        <td>₹ 45.10</td>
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
                                        <td>₹ 92.80</td>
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
                                        <td>₹ 61.40</td>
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
                                        <td>₹ 57.20</td>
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
                                        <td>₹ 45.30</td>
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
                                        <td>₹ 72.60</td>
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
                                        <td>₹ 32.10</td>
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
                                        <td>₹ 40.30</td>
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
                                            ₹ 34.50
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
                                            ₹ 34.50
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
                                            ₹ 54.50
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
                                            ₹ 94.50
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
                                            ₹ 14.50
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
                                            ₹ 34.50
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
                                            ₹ 19.50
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
                                            ₹ 34.50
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
                                            ₹ 34.50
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
                                            ₹ 34.50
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

<!-- Transactions Details modal -->
<div class="modal fade" id="draft_details">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Draft</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body p-4">

                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                    <div class="input-group input-group-flat w-auto">
                        <input type="text" class="form-control" placeholder="Search">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div>

                    <!-- sort by -->
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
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
                                    ₹ 34.50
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
                                    ₹ 34.50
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
                                    ₹ 54.50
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
                                    ₹ 94.50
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
                                    ₹ 14.50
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
                                    ₹ 34.50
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
                                    ₹ 19.50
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
                                    ₹ 34.50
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
                                    ₹ 34.50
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
                                    ₹ 34.50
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
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Grilled Chicken ×1 <span class="fw-medium text-dark">₹ 49</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Chicken Taco ×2 <span class="fw-medium text-dark"> ₹ 66</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Lobster Thermidor ×1 <span class="fw-medium text-dark"> ₹ 76</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Grilled Chicken ×1 <span class="fw-medium text-dark"> ₹ 62</span> </h6>
                </div>

                <!-- Item 3 -->
                <div class="mb-3 pb-3 border-bottom">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total<span class="fw-medium text-dark">₹ 267</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Tax (10%)<span class="fw-medium text-dark"> ₹ 268</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Service Charge <span class="fw-medium text-dark"> ₹ 15</span> </h6>
                </div>
                <h5 class="mb-0 d-flex align-items-center justify-content-between">Total <span>₹ 274</span></h5>
            </div>

            <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary w-100 m-0">Print</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Customer modal -->
<div class="modal fade" id="add_customer">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Add  Customer</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <form action="https://dreamspos.dreamstechnologies.com/food-pos/html/pos1.html">
                <div class="modal-body pt-0"> 
                
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Customer Name <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Phone <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label">Date of Birth<span class="text-danger ms-1">*</span></label>
                            <div class="input-group w-auto input-group-flat">
                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d/m/Y" placeholder="dd/mm/yyyy">
                                <span class="input-group-text">
                                    <i class="icon-calendar-fold"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label">Gender<span class="text-danger"> *</span></label>
                            <select class="select">
                                <option>Select</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Otherwise</option>
                            </select>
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
                <h4 class="modal-title">Edit  Customer</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <form action="https://dreamspos.dreamstechnologies.com/food-pos/html/pos1.html">
                <div class="modal-body pt-0"> 
                
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Customer Name <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" value="Steave Rogers">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Phone <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" value="+123456 87485">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" value="suppoert@gmail.com">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label">Date of Birth<span class="text-danger ms-1">*</span></label>
                            <div class="input-group w-auto input-group-flat">
                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="d/m/Y" value="10/05/2025">
                                <span class="input-group-text">
                                    <i class="icon-calendar-fold"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label">Gender<span class="text-danger"> *</span></label>
                            <select class="select">
                                <option>Select</option>
                                <option selected>Male</option>
                                <option>Female</option>
                                <option>Otherwise</option>
                            </select>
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
                        <img src="{{ asset('adminAssests/img/icons/trash-icon.sv') }}" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Delete Confirmation</h4>
                <p class="mb-4">Are you sure you want to delete?</p>
                <div class="d-flex justify-content-between gap-2">
                    <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                    <a href="{{ route('admin.pos.index') }}" class="btn btn-danger w-100">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal  --> 

<!-- Start Modal  -->
<div class="modal fade" id="item_view">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <span class="avatar avatar-xxl rounded-circle bg-success-subtle">
                        <img src="{{ asset('adminAssests/img/icons/checked-img.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                    </span>
                </div>
                <h4 class="mb-1">Item Added</h4>
                <p id="pos-cart-toast" class="mb-0">Item Added to the cart</p>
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
                                        <h6 class="mb-2">#INV5465</h6>
                                        <h6>DreamsPOS</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-2 invoice-logo d-flex align-items-center justify-content-md-end justify-content-start">
                                            <img src="{{ asset('adminAssests/img/logo.svg') }}" width="130" class="img-fluid logo" alt="logo">
                                            <img src="{{ asset('adminAssests/iimg/logo-white.svg') }}" width="130" class="img-fluid logo-white d-none" alt="logo">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="row g-4 justify-content-between align-items-center border-bottom pb-4">
                                    <div class="col-md-4">
                                        <h6 class="mb-2">Invoice From</h6>
                                        <p class="text-dark fw-semibold mb-2">DreamsPOS</p>
                                        <p class="mb-2">15 Hodges Mews, High Wycombe HP12 3JL,United Kingdom</p>
                                        <p class="mb-0">Phone : +1 45659 96566</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-2">Bill To </h6>
                                        <p class="text-dark fw-semibold mb-2">Andrew Fletcher</p>
                                        <p class="mb-2">1147 Rohan Drive Suite,Burlington, VT / 8202115 United Kingdom</p>
                                        <p class="mb-0">Phone : +1 45659 96566</p>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center justify-content-md-center">
                                            <img src="{{ asset('adminAssests/iimg/invoices/paid-invoices.sv') }}" alt="paid-invoices-img">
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
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>Grilled Salmon Steak</td>
                                                <td>2</td>
                                                <td>₹ 200.00</td>
                                                <td>₹ 396.00</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Crispy Bacon Bits</td>
                                                <td>1</td>
                                                <td>₹ 350.00</td>
                                                <td>₹ 365.75</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Side Fries</td>
                                                <td>1</td>
                                                <td>₹ 399.00</td>
                                                <td>₹ 398.90</td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>Lemon Wedge</td>
                                                <td>4</td>
                                                <td>₹ 100.00</td>
                                                <td>₹ 396.00</td>
                                            </tr>
                                            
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
                                                    <p class="text-dark fw-semibold mb-3">Amount</p>
                                                    <p class="text-dark fw-semibold mb-3">CGST (9%)</p>
                                                    <p class="text-dark fw-semibold mb-3">SGST (9%)</p>
                                                    <p class="text-dark fw-semibold mb-0">Discount (25%)</p>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <p class="text-dark fw-semibold mb-3">₹ 1,793.12</p>
                                                    <p class="text-dark fw-semibold mb-3">₹ 18</p>
                                                    <p class="text-dark fw-semibold mb-3">₹ 18</p>
                                                    <p class="text-danger fw-semibold mb-0">- ₹ 18</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between algin-item-center">
                                            <h6>Total (₹ )</h6>
                                            <h6>₹ 1,972.43</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center algin-item-center">
                        <div class="d-flex justify-content-center algin-item-center flex-wrap gap-3">
                            <button type="button" class="btn btn-white d-flex align-items-center"><i class="icon-download me-1"></i>Download PDF</button>
                            <button type="button" class="btn btn-white d-flex align-items-center"><i class="icon-printer me-1"></i>Print Invoice</button>
                        </div>
                    </div>
                </div>                   
        </div>
    </div>
</div>
<!-- View Invoices End -->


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
{{-- <script src="{{ asset('adminAssests/js/loader.min.js') }}" ></script> --}}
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

function recalcItemDetails(container) {
    if (!container) return;
    const addBtn = container.querySelector('.js-add-to-cart');
    if (!addBtn) return;

    const sizeButtons = container.querySelectorAll('.js-size-option');
    if (sizeButtons.length && !container.querySelector('.js-size-option.active')) {
        sizeButtons[0].classList.add('active');
        const sizeWrap = sizeButtons[0].closest('.size-tab');
        if (sizeWrap) sizeWrap.classList.add('active');
    }

    const qtyInput = container.querySelector('.quantity-input');
    const qty = Math.max(1, Number((qtyInput && qtyInput.value) || 1));
    let basePrice = Number(addBtn.getAttribute('data-base-price') || addBtn.getAttribute('data-item-price') || 0);

    const activeSize = container.querySelector('.js-size-option.active');
    if (activeSize) {
        basePrice = Number(activeSize.getAttribute('data-price') || basePrice);
    }

    let addonsTotal = 0;
    container.querySelectorAll('.js-addon-option:checked').forEach((checkbox) => {
        addonsTotal += Number(checkbox.getAttribute('data-price') || 0);
    });

    const total = (basePrice + addonsTotal) * qty;
    const totalEl = container.querySelector('#item-details-total');
    if (totalEl) totalEl.textContent = formatMoney(total);

    addBtn.setAttribute('data-item-price', (basePrice + addonsTotal).toFixed(2));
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

const POS_CART_KEY = 'pos_cart';
const POS_TAX_RATE = 0.18;
const POS_ORDER_URL = "{{ request()->getBaseUrl() }}/admin/pos/order";

function buildCartKey(itemId, sizeId, addonIds) {
    const sizePart = sizeId ? String(sizeId) : '0';
    const addonPart = (addonIds || []).map(String).sort().join('-') || '0';
    return `${itemId}|${sizePart}|${addonPart}`;
}

function normalizeCartItem(item) {
    const normalized = Object.assign({}, item);
    normalized.item_id = normalized.item_id || normalized.id;
    normalized.cartKey = normalized.cartKey || String(normalized.id || normalized.item_id || '');
    return normalized;
}

function getCart() {
    try {
        const raw = localStorage.getItem(POS_CART_KEY);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed.map(normalizeCartItem) : [];
    } catch (e) {
        return [];
    }
}

function saveCart(cart) {
    localStorage.setItem(POS_CART_KEY, JSON.stringify(cart));
}

function formatMoney(value) {
    return `₹ ${Number(value).toFixed(2)}`;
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
    const cart = getCart();
    const itemsEl = document.getElementById('pos-cart-items');
    const countEl = document.getElementById('pos-cart-count');
    const subtotalEl = document.getElementById('pos-cart-subtotal');
    const taxEl = document.getElementById('pos-cart-tax');
    const totalEl = document.getElementById('pos-cart-total');

    if (countEl) countEl.textContent = cart.reduce((sum, item) => sum + item.qty, 0);

    let subtotal = 0;
    if (itemsEl) {
        if (!cart.length) {
            itemsEl.innerHTML = '<div class="text-center text-muted py-3">No items in cart.</div>';
        } else {
            const html = cart.map((item) => {
                const lineTotal = item.price * item.qty;
                subtotal += lineTotal;
                const detailParts = [];
                if (item.size_label) {
                    detailParts.push(`Size: ${item.size_label}`);
                }
                if (item.addon_names) {
                    detailParts.push(`Addons: ${item.addon_names}`);
                }
                const detailHtml = detailParts.length
                    ? `<p class="mb-1 fs-12 text-muted">${detailParts.join(' • ')}</p>`
                    : '';
                return `
                <div class="menu-item p-2 rounded border shadow mb-3" data-id="${item.cartKey}">
                    <div class="d-flex align-items-center justify-content-between flex-wrap flex-xl-nowrap gap-2">
                        <div class="d-flex align-items-center overflow-hidden">
                            <div class="avatar avatar-lg flex-shrink-0 me-2">
                                <img src="${item.image}" alt="food-img" class="img-fluid rounded">
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="mb-1 fs-14 fw-semibold text-truncate mb-2">${item.name}</h6>
                                ${detailHtml}
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <div class="quantity-control">
                                <button type="button" class="minus-btn js-cart-qty" data-id="${item.cartKey}" data-delta="-1"><i class="icon-minus"></i></button>
                                <input type="text" class="quantity-input" value="${item.qty}" aria-label="Quantity" readonly>
                                <button type="button" class="add-btn js-cart-qty" data-id="${item.cartKey}" data-delta="1"><i class="icon-plus"></i></button>
                            </div>
                            <a href="#" class="btn btn-xs btn-icon fs-12 btn-light close-icon rounded-circle js-cart-remove" data-id="${item.cartKey}"><i class="icon-x"></i></a>
                        </div>
                    </div>
                    <div class="pt-2 mt-2 border-top">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="text-center">
                                <span class="fs-12 mb-1 d-block fw-medium text-dark">Item Rate</span>
                                <p class="mb-0 fs-14 fw-normal">${formatMoney(item.price)}</p>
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
    const orderType = activeLink ? activeLink.textContent.trim() : 'Dine In';

    let waiter = null;
    let customer = null;
    let tableName = null;
    let roomName = null;

    if (activeTab) {
        const selects = activeTab.querySelectorAll('select');
        if (orderType === 'Dine In') {
            waiter = (selects[0] && selects[0].value) || null;
            customer = (selects[1] && selects[1].value) || null;
        } else if (orderType === 'Take Away' || orderType === 'Delivery') {
            customer = (selects[0] && selects[0].value) || null;
        } else if (orderType === 'Table') {
            tableName = (selects[0] && selects[0].value) || null;
            customer = (selects[1] && selects[1].value) || null;
        } else if (orderType === 'Room') {
            roomName = (selects[0] && selects[0].value) || null;
            customer = (selects[1] && selects[1].value) || null;
        }
    }

    return { orderType, waiter, customer, tableName, roomName };
}

function placeOrder() {
    const cart = getCart();
    if (!cart.length) return;

    const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    const tax = subtotal * POS_TAX_RATE;
    const total = subtotal + tax;
    const meta = getActiveOrderMeta();

    const payload = {
        order_type: meta.orderType,
        customer_name: meta.customer,
        waiter_name: meta.waiter,
        table_name: meta.tableName,
        room_name: meta.roomName,
        subtotal,
        tax,
        total,
        items: cart.map((c) => ({
            id: Number(c.item_id),
            name: c.name,
            qty: c.qty,
            price: c.price,
        })),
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
                localStorage.removeItem(POS_CART_KEY);
                renderCart();
                const idEl = document.getElementById('pos-order-id');
                const tokenEl = document.getElementById('pos-order-token');
                const typeEl = document.getElementById('pos-order-type');
                const itemsEl = document.getElementById('pos-order-items');
                const totalEl = document.getElementById('pos-order-total');
                const metaEl = document.getElementById('pos-order-meta');

                if (idEl) idEl.textContent = `#${data.order_id}`;
                if (tokenEl) tokenEl.textContent = data.token_no ?? '-';
                if (typeEl) typeEl.textContent = data.order_type ?? '-';
                if (itemsEl) itemsEl.textContent = data.items_count ?? 0;
                if (totalEl) totalEl.textContent = formatMoney(data.total ?? 0);
                if (metaEl) {
                    const parts = [data.customer_name, data.table_name, data.room_name].filter(Boolean);
                    metaEl.textContent = parts.length ? parts.join(' / ') : '-';
                }
                const orderModalEl = document.getElementById('order_modal');
                if (orderModalEl && window.bootstrap) {
                    const modal = bootstrap.Modal.getOrCreateInstance(orderModalEl);
                    modal.show();
                }
            }
        })
        .catch(() => {});
}

document.addEventListener('change', function (event) {
    if (event.target && event.target.classList.contains('js-food-type')) {
        submitPosFilters();
    }
    if (event.target && event.target.classList.contains('js-addon-option')) {
        const modalContent = document.getElementById('items-details-content');
        recalcItemDetails(modalContent);
    }
});

document.addEventListener('click', function (event) {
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

    const sizeBtn = event.target.closest('.js-size-option');
    if (sizeBtn) {
        event.preventDefault();
        const group = sizeBtn.closest('.size-group');
        if (group) {
            group.querySelectorAll('.js-size-option').forEach((btn) => btn.classList.remove('active'));
            group.querySelectorAll('.size-tab').forEach((wrap) => wrap.classList.remove('active'));
        }
        sizeBtn.classList.add('active');
        const sizeWrap = sizeBtn.closest('.size-tab');
        if (sizeWrap) sizeWrap.classList.add('active');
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
        const image = addToCart.getAttribute('data-item-image') || '';
        const container = addToCart.closest('.items-content');
        const qtyInput = container ? container.querySelector('.quantity-input') : null;
        const qty = Math.max(1, Number((qtyInput && qtyInput.value) || 1));

        if (itemId) {
            const cart = getCart();
            const activeSize = container ? container.querySelector('.js-size-option.active') : null;
            const sizeId = activeSize ? activeSize.getAttribute('data-variation-id') : '';
            const sizeLabel = activeSize ? activeSize.getAttribute('data-size') : '';
            const addonChecks = container ? Array.from(container.querySelectorAll('.js-addon-option:checked')) : [];
            const addonIds = addonChecks.map((cb) => cb.getAttribute('data-addon-id') || '').filter(Boolean);
            const addonNames = addonChecks.map((cb) => cb.getAttribute('data-addon-name') || '').filter(Boolean);
            const cartKey = buildCartKey(itemId, sizeId, addonIds);
            const existing = cart.find((c) => String(c.cartKey) === String(cartKey));
            if (existing) {
                existing.qty += qty;
            } else {
                cart.push({
                    cartKey,
                    item_id: itemId,
                    name,
                    price,
                    image,
                    qty,
                    size_id: sizeId || null,
                    size_label: sizeLabel || '',
                    addon_ids: addonIds,
                    addon_names: addonNames.join(', '),
                });
            }
            saveCart(cart);
            renderCart();

            const toastText = document.getElementById('pos-cart-toast');
            if (toastText) toastText.textContent = `${name} Added to the cart`;
            const toastModal = document.getElementById('item_view');
            if (toastModal && window.bootstrap) {
                if (detailsModalEl) {
                    const detailsModal = bootstrap.Modal.getOrCreateInstance(detailsModalEl);
                    detailsModal.hide();
                }
                const modal = bootstrap.Modal.getOrCreateInstance(toastModal);
                setTimeout(() => {
                    modal.show();
                    setTimeout(() => modal.hide(), 1200);
                }, 150);
            }
        }
    }

    const removeBtn = event.target.closest('.js-cart-remove');
    if (removeBtn) {
        event.preventDefault();
        const id = removeBtn.getAttribute('data-id');
        const cart = getCart().filter((c) => String(c.cartKey) !== String(id));
        saveCart(cart);
        renderCart();
    }

    const qtyBtn = event.target.closest('.js-cart-qty');
    if (qtyBtn) {
        event.preventDefault();
        const id = qtyBtn.getAttribute('data-id');
        const delta = Number(qtyBtn.getAttribute('data-delta') || 0);
        const cart = getCart();
        const item = cart.find((c) => String(c.cartKey) === String(id));
        if (item) {
            item.qty = Math.max(1, item.qty + delta);
            saveCart(cart);
            renderCart();
        }
    }

    const placeOrderBtn = event.target.closest('#pos-place-order');
    if (placeOrderBtn) {
        event.preventDefault();
        placeOrder();
    }
});

document.addEventListener('submit', function (event) {
    if (event.target && event.target.id === 'pos-filters') {
        event.preventDefault();
        submitPosFilters();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    renderCart();
});

document.addEventListener('show.bs.modal', function (event) {
    const modal = event.target;
    if (modal && modal.id === 'items_details') {
        lastPosModalFocus = document.activeElement;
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
});
</script>
</div>














