<body>
    <div class="main-wrapper">
        <header class="navbar-header">
            <div class="topbar-menu">
                <div class="d-flex align-items-center gap-2">

                    <a href="index.html" class="logo">

                        <!-- Logo Normal -->
                        <span class="logo-light">
                            <span class="logo-lg"><img src="{{ asset('adminAssests/img/logo.png') }}" alt="logo"></span>
                            <span class="logo-sm"><img src="{{ asset('adminAssests/img/favicon.png') }}" style="max-width: 25px;" alt=""></span>
                        </span>

                        <!-- Logo Dark -->
                        <span class="logo-dark">
                            <span class="logo-lg"><img src="{{ asset('adminAssests/img/logow.png') }}" alt="dark logo"></span>
                        </span>
                    </a>

                    <!-- Sidebar Mobile Button -->
                    <a id="mobile_btn" class="mobile-btn" href="#sidebar">
                        <i class="icon-menu fs-24"></i>
                    </a>   
                    
                    @php
                        $tenant = request()->tenant; 
                        $billing = $tenant->latestBilling;
                    @endphp
					
                    <!-- Search -->
                    @if(strtolower($tenant->latestBilling->plan_for) == "pos")
                        <div class="header-links d-lg-flex d-none">
                            @if(hasPermission('POS'))
                            <a href="{{ route('admin.pos.index') }}" class="d-inline-flex align-items-center"><i class="icon-hand-platter me-1"></i>POS</a>
                            <a href="{{ route('admin.orders.index') }}" class="d-inline-flex align-items-center"><i class="icon-list-todo me-1"></i>Orders</a>
                            @endif
                            @if(hasPermission('Kitchens'))                            
                             <a href="{{ route('admin.kitchens.index') }}" class="d-inline-flex align-items-center"><i class="icon-drumstick me-1"></i>Kitchen</a>
                            @endif
                            @if(hasPermission('Reservation'))
                            <a href="{{ route('admin.table-reservations.index') }}" class="d-inline-flex align-items-center"><i class="icon-file-clock me-1"></i>Reservation</a>
                            @endif
                            @if(hasPermission('Reservation'))                           
                            <a href="{{ route('admin.tables.index') }}" class="d-inline-flex align-items-center"><i class="icon-concierge-bell me-1"></i>Table</a>
                            @endif
                           
                        </div>
                    @elseif(strtolower($tenant->latestBilling->plan_for) == "pos-normal")
                        <div class="header-links d-lg-flex d-none">
                            <a href="{{ route('admin.orders.index') }}" class="d-inline-flex align-items-center"><i class="icon-list-todo me-1"></i>Orders</a>
                            <a href="{{ route('admin.kitchens.index') }}" class="d-inline-flex align-items-center"><i class="icon-drumstick me-1"></i>Kitchen</a>
                        </div>
                    @endif
					
                </div>

                <div class="d-flex align-items-center header-list">
                    <div class="header-item d-none d-sm-flex">

                     <div class="header-item d-none d-sm-flex">
                        <a href="#" class="btn btn-sm btn-primary d-inline-flex align-items-center">
                            <i class="icon-crown me-1"></i> 
                                @if ($billing)
                                    Plan: {{ $billing->plan_name }}
                                @else
                                @if (optional($tenant)->id)
                                    <a href="" class="badge text-bg-danger rounded-pill mb-1">Plan Expired</a>
                                @endif
                                @endif
                        </a>
                        
                    </div>
                  
                    <!-- Report Button -->
                    @if(strtolower($tenant->latestBilling->plan_for) == "pos" || strtolower($tenant->latestBilling->plan_for) == "pos-normal")
                        @if(hasPermission('Reports'))
                        <div class="header-item d-none d-sm-flex">
                            <a href="earning-report" class="topbar-link btn btn-icon" aria-label="report" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Report">
                                <i class="icon-chart-column-stacked fs-16"></i><span class="position-absolute report-badge bg-success"></span>
                            </a>
                        </div>
                        @endif
                    @endif

                    <button style="border:none; background: none;" class="btn-icon profile-icon" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Actions">
                        @if(!empty($tenant->favicon))
                            <img src="{{ Storage::disk('s3')->url($tenant->favicon) }}" style="max-height: 32px;     border-radius: 50%;" alt="img-fluid img-1">
                            @else
                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" style="max-height: 32px;     border-radius: 50%;" alt="img-fluid img-1">
                        @endif

                        </button>
                        <div class="dropdown-menu p-0 dropdown-menu-end dropdown-menu-md mt-2">
                            <div class="dropdown-header border-bottom p-3">
                                <div class="d-flex align-items-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-lg avatar-rounded border border-success">
                                            @if(!empty($tenant->logo))
                                            <img src="{{ Storage::disk('s3')->url($tenant->logo) }}" class="rounded-circle" alt="user">
                                            @else
                                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" class="rounded-circle" alt="user">
                                            @endif
                                        </div>
                                            
                                        <div class="ms-2">
                                            <h5 class="mb-1 fs-14 fw-semibold">{{$tenant->name}}</h5>
                                            <span class="d-block fs-13">{{$tenant->email}}</span>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="p-3">

                                <!-- Item-->
                                
                                @if(strtolower($tenant->latestBilling->plan_for) == "pos" && hasPermission('Store Settings'))
                                    <a href="{{ route('admin.store-settings.index') }}" class="dropdown-item">
                                        <i class="icon-warehouse me-2 fs-16 align-middle"></i>
                                        <span class="align-middle">Store Settings</span>
                                    </a>
                                @endif
                                <!-- Item-->
                                @if((strtolower($tenant->latestBilling->plan_for) == "pos") && (hasPermission('POS'))) 
                                
                                    <a href="{{ route('admin.role-permissions.index') }}" class="dropdown-item">
                                        <i class="icon-shield-ellipsis me-2 fs-16 align-middle"></i>
                                        <span class="align-middle">Roles & Permisisons</span>
                                    </a>
                                    
                                    <!-- Item-->
                                    @if(hasPermission('Staffs'))
                                    <a href="{{ route('admin.staffs.index') }}" class="dropdown-item">
                                        <i class="icon-user-pen me-2 fs-16 align-middle"></i>
                                        <span class="align-middle">Manage Staffs</span>
                                    </a>
                                    @endif
                                @endif

                            </div>
                            <div class="p-3 border-top">
                                <a href="{{ route('admin.logout') }}" class="btn btn-white btn-sm w-100">
                                    <i class="icon-log-in me-1"></i>Logout
                                </a>
                            </div>
                        
                        </div>
                    </div>
						
                </div>
            </div>
        </header>
        <!-- Topbar End -->