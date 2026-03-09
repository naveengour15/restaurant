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
					
                    <!-- Search -->
					<div class="header-links d-lg-flex d-none">
                        <a href="pos.html" class="d-inline-flex align-items-center"><i class="icon-hand-platter me-1"></i>POS</a>
                        <a href="orders.html" class="d-inline-flex align-items-center"><i class="icon-list-todo me-1"></i>Orders</a>
                        <a href="kitchen.html" class="d-inline-flex align-items-center"><i class="icon-drumstick me-1"></i>Kitchen</a>
                        <a href="reservations.html" class="d-inline-flex align-items-center"><i class="icon-file-clock me-1"></i>Reservation</a>
                        <a href="table.html" class="d-inline-flex align-items-center"><i class="icon-concierge-bell me-1"></i>Table</a>
					</div>
					
                </div>

                <div class="d-flex align-items-center header-list">

    
                    <div class="header-item d-none d-sm-flex">
                        <a href="#" class="btn btn-sm btn-primary d-inline-flex align-items-center">
                            <i class="icon-crown me-1"></i> Plan Name
                        </a>
                    </div>


                    <!-- Report Button -->
                    <div class="header-item d-none d-sm-flex">
                        <a href="earning-report.html" class="topbar-link btn btn-icon" aria-label="report" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Report">
                            <i class="icon-chart-column-stacked fs-16"></i><span class="position-absolute report-badge bg-success"></span>
                        </a>
                    </div>

                
						
                </div>
            </div>
        </header>
        <!-- Topbar End -->