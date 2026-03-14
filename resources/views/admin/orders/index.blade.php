@extends('admin.layouts.app')
@section('content')

 <div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">Orders <a href="#" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
                    </div>
                    <div class="gap-2 d-flex align-items-center flex-wrap">
                        <div class="daterangepick custom-date form-control w-auto d-flex align-items-center justify-content-between">
                            <i class="icon-calendar-fold text-dark fs-14 me-2"></i>
                           <span class="reportrange-picker"></span> 
                        </div>
                        <a href="pos.html" class="btn btn-primary d-inline-flex align-items-center"><i class="icon-circle-plus me-1"></i>Add New</a>
                    </div>
				</div>
				<!-- End Page Header -->

                <!-- Start row -->
                <div class="row orders-list-four">
                    <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <span class="fs-13 fw-medium mb-1 d-block">Confirmed</span>
                                        <h4 class="mb-0">98</h4>         
                                    </div>
                                    <div class="avatar bg-soft-secondary fs-20 rounded-circle flex-shrink-0">
                                        <i class="icon-bookmark-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <span class="fs-13 fw-medium mb-1 d-block">Pending</span>
                                        <h4 class="mb-0">32</h4>         
                                    </div>
                                    <div class="avatar bg-soft-primary fs-20 rounded-circle flex-shrink-0">
                                        <i class="icon-circle-arrow-out-down-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <span class="fs-13 fw-medium mb-1 d-block">Processing</span>
                                        <h4 class="mb-0">66</h4>         
                                    </div>
                                    <div class="avatar bg-soft-orange fs-20 rounded-circle flex-shrink-0">
                                        <i class="icon-loader"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <span class="fs-13 fw-medium mb-1 d-block">Out For Delivery</span>
                                        <h4 class="mb-0">45</h4>         
                                    </div>
                                    <div class="avatar bg-soft-purple fs-20 rounded-circle flex-shrink-0">
                                        <i class="icon-bike"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <span class="fs-13 fw-medium mb-1 d-block">Delivered</span>
                                        <h4 class="mb-0">69</h4>         
                                    </div>
                                    <div class="avatar badge-soft-success fs-20 rounded-circle flex-shrink-0">
                                        <i class="icon-send"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-xxl-2 col-lg-4 col-md-4 col-sm-6">
                        <div class="card">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div>
                                        <span class="fs-13 fw-medium mb-1 d-block">Cancelled</span>
                                        <h4 class="mb-0">18</h4>         
                                    </div>
                                    <div class="avatar bg-soft-danger fs-20 rounded-circle flex-shrink-0">
                                        <i class="icon-user-x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- End row -->

                <!-- Start Tabs -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pb-4 mb-4 border-bottom">
                    <ul class="nav nav-tabs nav-tabs-solid border-0" role="tablist">
                        <li class="nav-item">                                             
                            <a href="#order-tab1" class="nav-link active" data-bs-toggle="tab">All Orders (48)</a>
                        </li>
                        <li class="nav-item">
                            <a href="#order-tab2" class="nav-link" data-bs-toggle="tab">Pending (12)</a>
                        </li>
                        <li class="nav-item">
                            <a href="#order-tab3" class="nav-link" data-bs-toggle="tab">In Progress (12)</a>
                        </li>
                        <li class="nav-item">
                            <a href="#order-tab4" class="nav-link" data-bs-toggle="tab">Completed (22)</a>
                        </li>
                        <li class="nav-item">
                            <a href="#order-tab5" class="nav-link" data-bs-toggle="tab">Cancelled (2)</a>
                        </li>
                    </ul>  
                
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        
                        <div class="input-group input-group-flat w-auto">
                            <input type="text" class="form-control" placeholder="Search">
                            <span class="input-group-text">
                                <i class="icon-search text-dark"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- End Tabs -->

                <div class="tab-content">

                    <!-- TAb 1 -->
                    <div class="tab-pane show active" id="order-tab1">
                        <!-- Start row -->
                        <div class="row">

                            <!-- Item 1 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#56998</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Dine In <span class="text-light">|</span> Table No : 3</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 24</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 06:24 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Chicken </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot"></span>Chicken Taco - Medium</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Lobster Thermidor</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Caesar Salad</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Pumpkin Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57001</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Take Away</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 25</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 06:55 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Vegan Burger </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Sweet Potato Fries</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Chocolate Lava Cake</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Caesar Salad</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Pumpkin Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57002</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Delivery</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 26</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:00 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Margherita Pizza </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Pasta Primavera</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Grilled Salmon Steak</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Cheese Burst Pizza</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Chicken Noodle Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 4 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57004</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Take Away</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 28</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:30 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Margherita Pizza </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×2</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Caesar Salad</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Corn Pizza</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Shrimp Tom Yum</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Tomato Basil Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-purple mb-0">Paid</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 5 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57003</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Dine In <span class="text-light">|</span> Table No : 7</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 27</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:15 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Steak Frites</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Mushroom Risotto</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Tiramisu</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Quinoa Salad</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Lemon Mint Juice</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 6 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57005 </a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Dine In <span class="text-light">|</span> Table No : 9</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 29</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:25 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Lobster Pasta</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot"></span>Garlic Bread</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Chicken Taco</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Garlic Butter Shrimp</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Cheese Burst Pizza</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-purple mb-0">Paid</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- End row -->
                    </div>

                    <!-- TAb 2 -->
                    <div class="tab-pane show" id="order-tab2">
                        <!-- Start row -->
                        <div class="row">

                            <!-- Item 1 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#56998</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Dine In <span class="text-light">|</span> Table No : 3</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 24</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 06:24 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Chicken </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot"></span>Chicken Taco - Medium</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Lobster Thermidor</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Caesar Salad</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Pumpkin Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57001</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Take Away</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 25</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 06:55 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Vegan Burger </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Sweet Potato Fries</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Chocolate Lava Cake</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Caesar Salad</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Tomato Basil Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57002</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Delivery</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 26</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:00 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Chicken </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot"></span>Chicken Noodle</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Salmon Steak</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Cheese Burst Pizza</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Chicken Noodle Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End row -->
                    </div>

                    <!-- TAb 3 -->
                    <div class="tab-pane show" id="order-tab3">
                        <!-- Start row -->
                        <div class="row">

                            <!-- Item 2 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57001</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Take Away</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 25</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 06:55 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Vegan Burger </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Sweet Potato Fries</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Chocolate Lava Cake</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Caesar Salad</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Pumpkin Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57002</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Delivery</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 26</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:00 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Chicken </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot"></span>Chicken Noodle</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Salmon Steak</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Cheese Burst Pizza</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Chicken Noodle Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End row -->
                    </div>

                    <!-- TAb 4 -->
                    <div class="tab-pane show" id="order-tab4">
                        <!-- Start row -->
                        <div class="row">

                            <!-- Item 2 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57001</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Take Away</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 25</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 06:55 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Vegan Burger </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Sweet Potato Fries</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Chocolate Lava Cake</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Caesar Salad</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Pumpkin Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57002</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Delivery</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 26</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:00 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Chicken Noodle Soup </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot"></span>Grilled Chicken</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Salmon Steak</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Grilled Burst Chiken</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Chicken Noodle</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 6 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57005 </a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Dine In <span class="text-light">|</span> Table No : 9</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 29</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:25 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Shrimp Tom Yum</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Garlic Bread</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Quinoa Salad</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Garlic Butter Shrimp</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Cheese Burst Pizza</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-purple mb-0">Paid</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End row -->
                    </div>

                    <!-- TAb 5 -->
                    <div class="tab-pane show" id="order-tab5">
                        <!-- Start row -->
                        <div class="row">

                            <!-- Item 3 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57002</a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Delivery</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 26</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:00 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Chicken Taco </p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot"></span>Chicken Soup</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot"></span>Grilled Salmon Steak</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Chicken Noodle</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot"></span>Chicken Noodle Soup</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-success mb-0">Billed</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 6 -->
                            <div class="col-xxl-4 col-xl-6 col-md-6 d-flex">
                                <!-- Start card -->
                                <div class="card flex-fill">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="avatar avatar-lg bg-primary rounded-circle">
                                                    <i class="icon-shopping-bag"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fs-14 fw-semibold"><a href="#" data-bs-toggle="offcanvas" data-bs-target="#view_details">#57005 </a></h6>
                                                    <p class="mb-0 d-flex align-items-center gap-2">Dine In <span class="text-light">|</span> Table No : 9</p>
                                                </div>
                                            </div>
                                            <div class="dropstart">
                                                <button class="btn btn-sm btn-icon btn-white rounded-circle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                                                    <i class="icon-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu p-3">
                                                    <li>
                                                        <a href="pos.html" class="dropdown-item rounded d-flex align-items-center"><i class="icon-pencil-line me-2"></i>Edit Order</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded d-flex align-items-center"><i class="icon-check-check me-2"></i>CompIete</a>
                                                    </li>  
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-x me-2"></i>Cancel</a>
                                                    </li>                                      
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#pay_complete_order"><i class="icon-pointer me-2"></i>Pay & CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#print_reciept"><i class="icon-printer me-2"></i>Print Receipt</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <p class="mb-0 fs-14 fw-semibold text-dark"><span class="fw-normal">Token No :</span> 29</p>
                                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 07:25 PM</h6>
                                        </div>
                                        <div class="mb-3 pb-3 border-bottom">
                                            <div class="orders-list">
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Lobster Pasta</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="orders text-dark mb-2">
                                                    <p><span class="dot success"></span>Garlic Bread</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="bg-light rounded py-1 px-2 mb-3">
                                                    <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy</p>
                                                </div>
                                                <div class="orders text-dark mb-3">
                                                    <p><span class="dot success"></span>Chicken Taco</p>
                                                    <span class="line"></span>
                                                    <p class="text-dark">×1</p>
                                                </div>
                                                <div class="more-menu">
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Garlic Butter Shrimp</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                    <div class="orders text-dark mb-3">
                                                        <p><span class="dot success"></span>Cheese Burst Pizza</p>
                                                        <span class="line"></span>
                                                        <p class="text-dark">×1</p>
                                                    </div>
                                                </div>
                                                <div class="view-all mt-1">
                                                    <button class="fw-semibold fs-14 mb-0 text-primary viewall-button">+2 More Items</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                            <p class="badge badge-soft-purple mb-0">Paid</p>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                    Pending
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Pending</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Preparing</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Served</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">Delivered</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CompIete</a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="dropdown-item rounded">CanceI</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End row -->
                    </div>

                </div>

                <!-- Pagination start -->
                <nav class="pagination-nav">
                    <ul class="pagination justify-content-center">
                        <li class="page-item">
                            <a class="page-link d-flex align-items-center" href="javascript:void(0);" aria-label="Previous">
                                <span aria-hidden="true" class="me-1"><i class="icon-chevron-left"></i></span>
                                Pre
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
                        <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                        <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                        <li class="page-item">
                            <a class="page-link d-flex align-items-center" href="javascript:void(0);" aria-label="Previous">
                                Next
                                <span aria-hidden="true" class="ms-1"><i class="icon-chevron-right"></i></span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- Pagination end -->
                                
            </div>
            <!-- End Content -->  

        </div>

        <!-- ========================
			End Page Content
		========================= -->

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
                            <h3 class="text-center mb-0">Final Total : ₹ 274</h3>
                        </div>
                        <!-- start row -->
                        <div class="row g-4">
                            <div class="col-lg-6 border-end">
                                <!-- Item 1 -->
                                <div class="mb-3 pb-3 border-bottom">
                                    <h5 class="mb-3 fs-16">Order Info</h5>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Order No <span class="fw-medium text-dark"> #54654</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> No of Items <span class="fw-medium text-dark"> 4</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Order Type<span class="fw-medium text-dark"> Dine In (TabIe 4) </span> </h6>
                                </div>

                                <!-- Item 2 -->
                                <div class="mb-3 pb-3 border-bottom orders-list">
                                    <h5 class="mb-3 fs-16">Ordered Menus</h5>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 orders-two">Grilled Chicken ×1 <span class="line"></span><span class="fw-medium text-dark">₹ 49</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 orders-two"> Chicken Taco ×2 <span class="line"></span><span class="fw-medium text-dark"> ₹ 66</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 orders-two"> Lobster Thermidor ×1 <span class="line"></span><span class="fw-medium text-dark"> ₹ 76</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0 orders-two"> Grilled Chicken ×1 <span class="line"></span><span class="fw-medium text-dark"> ₹ 62</span> </h6>
                                </div>

                                <!-- Item 3 -->
                                <div>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total<span class="fw-medium text-dark">₹ 267</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Tax (10%)<span class="fw-medium text-dark"> ₹ 268</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Discount (15%)<span class="fw-medium text-dark"> ₹ 26.7</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Service Charge <span class="fw-medium text-dark"> ₹ 15</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Coupon (FIRSTORDER) <span class="fw-medium text-danger"> -₹ 45</span> </h6>
                                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Tip <span class="fw-medium text-dark"> ₹ 20</span> </h6>
                                </div>

                            </div>
                            <!-- end cold -->
                            <div class="col-lg-6">
                                <div>
                                    <h6 class="mb-3">Payment Type</h6>   
                                    <ul class="nav nav-tabs nav-tabs-solid border-0 flex-nowrap mb-4" role="tablist">
                                        <li class="nav-item w-100">                                             
                                            <a href="#order-tab6" class="nav-link active d-flex align-items-center justify-content-center w-100" data-bs-toggle="tab">₹  Cash</a>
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
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Discount <span class="line"></span> <a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#calculator"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Tips <span class="line"></span><a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_tips_calci"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Coupon <span class="line"></span><a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-4">
                                                        <label class="form-label">Given Amount<span class="text-danger"> *</span></label>
                                                        <input type="text" class="form-control" value="300">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-4">
                                                        <label class="form-label">Balance<span class="text-danger"> *</span></label>
                                                        <input type="text" class="form-control" value="26">
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label fw-semibold">Note</label>
                                                <textarea rows="4" class="form-control"></textarea>
                                            </div>
                                        </div>
                                        <!-- Item 2 -->
                                        <div class="tab-pane" id="order-tab7">
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Discount <span class="line"></span> <a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#calculator"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Tips <span class="line"></span><a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_tips_calci"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Coupon <span class="line"></span><a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="mb-4 text-center p-4 border rounded d-flex align-items-center justify-content-center flex-column gap-2">
                                                <img src="assets/img/icons/mobile-phone.svg" alt="Mobile" class="img-fluid d-block custom-line-img-two">
                                                Tap or Swipe your card to pay
                                            </div>
                                            <div>
                                                <label class="form-label fw-semibold">Note</label>
                                                <textarea rows="4" class="form-control"></textarea>
                                            </div>
                                        </div>
                                        <!-- Item 3 -->
                                        <div class="tab-pane" id="order-tab8">
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Discount <span class="line"></span> <a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#calculator"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Tips <span class="line"></span><a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_tips_calci"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4 fw-medium text-dark">Coupon <span class="line"></span><a href="#" class="btn btn-sm btn-outline-light d-flex align-items-center"><i class="icon-plus me-1"></i>Add</a> </div>
                                            <div class="mb-4 text-center p-4 border rounded d-flex align-items-center justify-content-center flex-column gap-2">
                                                <img src="assets/img/icons/qr-img.svg" alt="Mobile" class="img-fluid d-block custom-line-img-two">
                                                Scan with your UPI app to pay
                                            </div>
                                            <div>
                                                <label class="form-label fw-semibold">Note</label>
                                                <textarea rows="4" class="form-control"></textarea>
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
                        <button type="button" class="btn btn-primary m-0">Pay & Complete Order</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- start offcanvas -->
        <div class="offcanvas offcanvas-offset offcanvas-end" tabindex="-1"  id="view_details">
            <div class="offcanvas-header d-block border-bottom">
                <div class="d-flex align-items-center justify-content-between">
                <h4 class="title mb-0">Order : #22154</h4>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button></div>
            </div>
            <div class="offcanvas-body">

                <!-- Item 1 -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                            <h6 class="mb-0">Order Status</h6>
                            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-1"><i class="icon-clock fs-14"></i> 06:24 PM</h6>
                        </div>
                        <div class="orders-list-two">
                            <!-- start row -->
                            <div class="row g-3">
                                <div class="col-sm-4">
                                    <div class="status-item text-center">
                                        <div class="avatar bg-primary rounded-circle mb-2">
                                            <i class="icon-check"></i>
                                        </div>
                                        <p class="mb-0">Accepted</p>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="status-item text-center">
                                        <div class="avatar bg-warning rounded-circle mb-2">
                                            <i class="icon-cooking-pot"></i>
                                        </div>
                                        <p class="mb-0">In Kitchen</p>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="status-item text-center">
                                        <div class="avatar bg-light rounded-circle mb-2 text-dark">
                                            <i class="icon-flag"></i>
                                        </div>
                                        <p class="mb-0">Completed</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="mb-4 pb-4 border-bottom">
                    <h5 class="mb-3 fs-16">Order Info</h5>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 text-body">Date & Time <span class="fw-medium text-dark">25/11/2025 - 08:45 PM</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 text-body"> Order No <span class="fw-medium text-dark"> #54654</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 text-body"> Token No <span class="fw-medium text-dark"> 20</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3 text-body"> No of Items <span class="fw-medium text-dark"> 4</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0 text-body"> Order Type<span class="fw-medium text-dark"> Dine In (TabIe 4) </span> </h6>
                </div>

                <!-- Item 3 -->
                <div class="mb-4 pb-4 border-bottom orders-list-three">
                    <h5 class="mb-3 fs-16">Items</h5>
                    <div class="status-item mb-4 d-flex align-items-center justify-content-start gap-2">
                        <div class="avatar bg-success rounded-circle flex-shrink-0">
                            <i class="icon-flag"></i>
                        </div>
                        <div>
                            <p class="d-flex align-items-center gap-2 mb-2 text-dark fw-medium">Margherita Pizza <span>x1</span></p>
                            <div class="bg-light rounded py-1 px-2">
                                <p class="mb-0 fw-medium d-flex align-items-center text-dark"> <i class="icon-badge-info me-1"></i> Notes : Extra Spicy,  With extra Pepperoni</p>
                            </div>
                        </div>
                    </div>

                    <div class="status-item mb-4 d-flex align-items-center justify-content-start gap-2">
                        <div class="avatar bg-warning rounded-circle flex-shrink-0">
                            <i class="icon-cooking-pot"></i>
                        </div>
                        <p class="d-flex align-items-center gap-2 mb-0 text-dark fw-medium">Pasta Primavera <span>x1</span></p>
                    </div>

                    <div class="status-item d-flex align-items-center justify-content-start gap-2">
                        <div class="avatar bg-warning rounded-circle flex-shrink-0">
                            <i class="icon-cooking-pot"></i>
                        </div>
                        <p class="d-flex align-items-center gap-2 mb-0 text-dark fw-medium">Chocolate Lava Cake <span>x2</span></p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="mb-4 pb-4 border-bottom">
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3">Sub Total<span class="fw-medium text-dark">₹ 267</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-3"> Tax (10%)<span class="fw-medium text-dark"> ₹ 268</span> </h6>
                    <h6 class="fs-14 fw-normal d-flex align-items-center justify-content-between mb-0"> Service Charge <span class="fw-medium text-dark"> ₹ 15</span> </h6>
                </div>
                <h5 class="mb-0 d-flex align-items-center justify-content-between">Total <span>₹ 274</span></h5>

            </div>
        </div>
        <!-- End Wrapper -->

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
                        <div class="d-flex justify-content-between gap-2">
                            <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                            <a href="orders.html" class="btn btn-danger w-100">Delete</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Modal  --> 

        <!-- Calculator -->
		<div class="modal fade pos-modal calci" id="calculator" tabindex="-1"  aria-hidden="true">
			<div class="modal-dialog modal-md modal-dialog-centered" role="document">
				<div class="modal-content">
                     <div class="modal-header border-0">
                        <h4 class="modal-title">Add Discount</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
					<div class="modal-body py-0">
						<div class="calculator-wrap">
							<div>						
								<div>
                                    <label class="form-label">Amount<span class="text-danger"> *</span></label>
									<input class="input form-control" type="text" placeholder="Amount or %" readonly>
								</div>
							</div>
							<div class="calculator-body d-flex justify-content-between">
								<div class="text-center">
									<button class="btn btn-clear" onclick="if (!window.__cfRLUnblockHandlers) return false; clr()" >C</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('7')" >7</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('4')" >4</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('1')" >1</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis(',')" >,</button>
								</div>
								<div class="text-center">
									<button class="btn btn-expression" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('')" >÷</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('8')" >8</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('5')" >5</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('2')" >2</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('00')" >00</button>									
								</div>
								<div class="text-center">
									<button class="btn btn-expression" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('%')" >%</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('9')" >9</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('6')" >6</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('3')" >3</button>
									<button class="btn btn-number" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('.')" >.</button>									
								</div>
								<div class="text-center">
									<button class="btn btn-clear" onclick="if (!window.__cfRLUnblockHandlers) return false; back()" ><i class="icon-arrow-left"></i></button>
									<button class="btn btn-expression" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('*')" >x</button>
									<button class="btn btn-expression" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('-')" >-</button>
									<button class="btn btn-expression" onclick="if (!window.__cfRLUnblockHandlers) return false; dis('+')" >+</button>
									<button class="btn btn-clear" onclick="if (!window.__cfRLUnblockHandlers) return false; solve()" >=</button>									
								</div>
							</div>							
						</div>
					</div>
                    <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                        <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary w-100 m-0">Submit</button>
                    </div>
				</div>
			</div>
		</div>
		<!-- /Calculator -->


@endsection