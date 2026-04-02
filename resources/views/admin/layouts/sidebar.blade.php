<!-- Two Col Sidebar -->
		<div class="two-col-sidebar" id="two-col-sidebar">
			<div class="sidebar sidebar-twocol">
		            @php
					  $tenant = request()->tenant; 
				   @endphp
				<div class="sidebar-right">
					<div class="sidebar-logo mb-3">
						<div class="dropdown">
							<a href="javascript:void(0);" class="d-inline-flex align-items-center fw-medium"  data-bs-toggle="dropdown">
								<div class="avatar avatar-xs avatar-rounded me-1">
									@if(!empty($tenant->favicon))
									  <img src="{{ Storage::disk('s3')->url($tenant->favicon) }}" class="img-fluid" alt="store">
									@else
									  <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" class="img-fluid" alt="store">
									@endif
                                </div>
                               {{$tenant->name}}<i class="icon-chevrons-up-down ms-2"></i>
							</a>
							{{-- <ul class="dropdown-menu p-3 mt-3">
								<li>
									<a class="dropdown-item d-flex align-items-center" href="javascript:void(0);">
                                        <div class="avatar avatar-xs avatar-rounded me-2">
                                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" alt="store" class="img-fluid">
                                        </div>
                                        Chalo 2
                                    </a>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="javascript:void(0);">
                                        <div class="avatar avatar-xs avatar-rounded me-2">
                                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" alt="store" class="img-fluid">
                                        </div>
                                        Chalo 3
                                    </a>
								</li>
								<li>
									<a class="dropdown-item d-flex align-items-center" href="javascript:void(0);">
                                        <div class="avatar avatar-xs avatar-rounded me-2">
                                            <img src="{{ asset('adminAssests/img/chalologo.jpg') }}" alt="store" class="img-fluid">
                                        </div>
                                       Chalo 4
                                    </a>
								</li>
							</ul> --}}
						</div>                       

                        <!-- Sidebar Toggle Button -->
                        <button class="sidenav-toggle-btn btn border-0 p-0" id="toggle_btn"> 
                            <i class="icon-panel-right-open fs-16"></i>
                        </button>

                        <!-- Sidebar Close Button -->
                        <button class="sidebar-close">
                            <i class="icon-x align-middle"></i>
                        </button>
					</div>
					<div class="sidebar-scroll">
						<div class="tab-content" id="tab-content">
							<div class="tab-pane fade show active" id="dashboard">
								<ul>
									
								@if((strtolower($tenant->system_type) == "pos") )
									
									<li class="menu-title"><span>Overview</span></li>
									@if(hasPermission('Dashboard'))
									<li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="icon-layout-dashboard"></i><span>Dashboard</span></a></li>
									@endif
									@if(hasPermission('POS'))
									<li><a href="{{ route('admin.pos.index') }}" class="{{ request()->routeIs('admin.pos.index') ? 'active' : '' }}"><i class="icon-combine"></i><span>POS</span></a></li>
									<li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.index') ? 'active' : '' }}"><i class="icon-list-todo"></i><span>Orders</span></a></li>
									@endif
									@if(hasPermission('Kitchens'))
									<li><a href="{{ route('admin.kitchens.index') }}" class="{{ request()->routeIs('admin.kitchens.index') ? 'active' : '' }}"><i class="icon-drumstick"></i><span>Kitchen</span></a></li>
									@endif
									@if(hasPermission('Reservation'))
									<li><a href="{{ route('admin.table-reservations.index') }}" class="{{ request()->routeIs('admin.table-reservations') ? 'active' : '' }}"><i class="icon-file-clock"></i><span>Reservation</span></a></li>
									@endif

									@if(hasPermission('Categories') || hasPermission('Items')
									|| hasPermission('Addons') || hasPermission('Coupons'))

									<li class="menu-title"><span>Food Catalog </span></li>

										{{-- <li><a href="{{ route('admin.maincategories.index') }}" class="{{ request()->routeIs('admin.maincategories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Main Categories</span></a></li> --}}
										@if(hasPermission('Categories'))
										<li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Categories</span></a></li>
										@endif
										@if(hasPermission('Items'))
										<li><a href="{{ route('admin.sub-categories.index') }}" class="{{ request()->routeIs('admin.sub-categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Sub Categories</span></a></li>
										<li><a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.index') ? 'active' : '' }}"><i class="icon-layout-list"></i><span>Items</span></a></li>
										@endif
										@if(hasPermission('Addons'))
										<li><a href="{{ route('admin.addons.index') }}" class="{{ request()->routeIs('admin.addons.index') ? 'active' : '' }}"><i class="icon-text-select"></i><span>Addons</span></a></li>
										@endif
										@if(hasPermission('Coupons'))
										<li><a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.index') ? 'active' : '' }}"><i class="icon-badge-percent"></i><span>Coupons</span></a></li>
										@endif
										<li><a href="{{ route('admin.home-sections.index') }}" class="{{ request()->routeIs('admin.home-sections.index') ? 'active' : '' }}"><i class="icon-text-select"></i><span>Home Sections</span></a></li>
										
										
									@endif
									
									@if(hasPermission('Tables') || hasPermission('Customers')|| hasPermission('Invoices') )
										<li class="menu-title"><span>Analytics</span></li>
										@if(hasPermission('Tables'))
										<li><a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.index') ? 'active' : '' }}"><i class="icon-concierge-bell"></i><span>Tables</span></a></li>
										@endif
										@if(hasPermission('Customers'))
										<li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.index') ? 'active' : '' }}"><i class="icon-user-round"></i><span>Customers</span></a></li>
										@endif
										@if(hasPermission('Invoices'))
										<li><a href="{{ route('admin.invoices.index') }}" class="{{ request()->routeIs('admin.invoices.index') ? 'active' : '' }}"><i class="icon-file-spreadsheet"></i><span>Invoices</span></a></li>
										@endif
										{{-- <li><a href="payments.html"><i class="icon-badge-dollar-sign"></i><span>Payments</span></a></li> --}}
									@endif

									@if(hasPermission('Staffs') || hasPermission('POS')
									|| hasPermission('Reports'))
										<li class="menu-title"><span>Team Control</span></li>
										@if(hasPermission('Staffs'))
										<li><a href="{{ route('admin.staffs.index') }}" class="{{ request()->routeIs('admin.staffs.index') ? 'active' : '' }}"><i class="icon-users"></i><span>Staffs</span></a></li>
										@endif	
										@if(hasPermission('POS'))
										<li><a href="{{ route('admin.role-permissions.index') }}" class="{{ request()->routeIs('admin.role-permissions.index') ? 'active' : '' }}"><i class="icon-shield"></i><span>Permissions</span></a></li>
										@endif
										@if(hasPermission('Reports'))
										<li><a href="{{ route('admin.reports.index') }}"  class="{{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"><i class="icon-file-spreadsheet"></i><span>Reports</span></a></li>
										@endif
									
									@endif

									{{-- @if(hasPermission('Inventory')) --}}
										<li class="menu-title"><span>Inventory System</span></li>
							
										
										<li><a href="{{ route('admin.inventory.index') }}" class="{{ request()->routeIs('admin.inventory.index') ? 'active' : '' }}"><i class="icon-users"></i><span>Inventory Category</span></a></li>
										<li><a href="{{ route('admin.inventory-items.index') }}" class="{{ request()->routeIs('admin.inventory-items.index') ? 'active' : '' }}"><i class="icon-box"></i><span>Inventory Items</span></a></li>
                                              <li><a href="{{ route('admin.supplier.index') }}" class="{{ request()->routeIs('admin.supplier.index') ? 'active' : '' }}"><i class="icon-box"></i><span>Supplier Management</span></a></li>

										<li><a href="{{ route('admin.stock.index') }}" class="{{ request()->routeIs('admin.stock.index') ? 'active' : '' }}"><i class="icon-users"></i><span>Stock</span></a></li>
										

									{{-- @endif --}}




									@if(hasPermission('Store Settings')  || hasPermission('tax'))
									
										<li class="menu-title"><span>Configurations</span></li>		
										@if(hasPermission('Store Settings'))
										<li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store Settings</span></a></li>
										@endif
										@if(hasPermission('tax'))
										<li><a href="{{ route('admin.tax-settings.index') }}"><i class="icon-diamond-percent"></i><span>Tax</span></a></li>
										@endif
									@endif
									
									<li class="menu-title"><span>Analytics</span></li>
									@if(hasPermission('Banner'))
										<li><a href="{{ route('admin.banner.index') }}" class="{{ request()->routeIs('admin.banner.index') ? 'active' : '' }}"><i class="icon-badge-percent"></i><span>Banners</span></a></li>
									@endif
									@if(hasPermission('Home Banner'))
									<li><a href="{{ route('admin.home_banners.index') }}" class="{{ request()->routeIs('admin.home_banners.index') ? 'active' : '' }}"><i class="icon-concierge-bell"></i><span>Home Banners</span></a></li>
									@endif
									@if(hasPermission('Floors'))
									<li><a href="{{ route('admin.floors.index') }}" class="{{ request()->routeIs('admin.floors.index') ? 'active' : '' }}"><i class="icon-concierge-bell"></i><span>Floor</span></a></li>
									@endif
									{{-- <li><a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.index') ? 'active' : '' }}"><i class="icon-concierge-bell"></i><span>Tables</span></a></li>
									<li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.index') ? 'active' : '' }}"><i class="icon-user-round"></i><span>Customers</span></a></li>
									<li><a href="{{ route('admin.invoices.index') }}" class="{{ request()->routeIs('admin.invoices.index') ? 'active' : '' }}"><i class="icon-file-spreadsheet"></i><span>Invoices</span></a></li>
									 <li><a href="payments.html"><i class="icon-badge-dollar-sign"></i><span>Payments</span></a></li> 
							
									<li class="menu-title"><span>Team Control</span></li>
									<li><a href="{{ route('admin.staffs.index') }}" class="{{ request()->routeIs('admin.staffs.index') ? 'active' : '' }}"><i class="icon-users"></i><span>Staffs</span></a></li>
									<li><a href="{{ route('admin.role-permissions.index') }}" class="{{ request()->routeIs('admin.role-permissions.index') ? 'active' : '' }}"><i class="icon-shield"></i><span>Permissions</span></a></li>
									<li><a href="{{ route('admin.reports.index') }}"  class="{{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"><i class="icon-file-spreadsheet"></i><span>Reports</span></a></li>
						
									<li class="menu-title"><span>Configurations</span></li>
									<li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store Settings</span></a></li>
									<li><a href="{{ route('admin.tax-settings.index') }}"><i class="icon-diamond-percent"></i><span>Tax</span></a></li> --}}
									{{-- <li><a href="print-settings.html"><i class="icon-printer"></i><span>Print</span></a></li> --}}
									{{-- <li><a href="payment-settings.html"><i class="icon-circle-dollar-sign"></i><span>Payment Types</span></a></li> --}}
									{{-- <li><a href="delivery-settings.html"><i class="icon-bike"></i><span>Delivery</span></a></li> --}}
									{{-- <li><a href="notifications-settings.html"><i class="icon-bell"></i><span>Notifications</span></a></li> --}}
								
								@elseif(strtolower($tenant->system_type) == "pos-normal")
									<li class="menu-title"><span>Overview</span></li>
									@if(hasPermission('Dashboard'))
									<li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="icon-layout-dashboard"></i><span>Dashboard</span></a></li>
									@endif
									@if(hasPermission('POS'))
									<li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.index') ? 'active' : '' }}"><i class="icon-list-todo"></i><span>Orders</span></a></li>
									@endif
									@if(hasPermission('Kitchens'))
									<li><a href="{{ route('admin.kitchens.index') }}" class="{{ request()->routeIs('admin.kitchens.index') ? 'active' : '' }}"><i class="icon-drumstick"></i><span>Kitchen</span></a></li>
									@endif

									@if(hasPermission('Categories') || hasPermission('Items')
									|| hasPermission('Addons') || hasPermission('Coupons'))

									<li class="menu-title"><span>Food Catalog </span></li>

										@if(hasPermission('Categories'))
										<li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Categories</span></a></li>
										@endif
										@if(hasPermission('Items'))
										<li><a href="{{ route('admin.sub-categories.index') }}" class="{{ request()->routeIs('admin.sub-categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Sub Categories</span></a></li>
										<li><a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.index') ? 'active' : '' }}"><i class="icon-layout-list"></i><span>Items</span></a></li>
										@endif
										
										
										
									@endif
									
									@if(hasPermission('Tables') || hasPermission('Customers')|| hasPermission('Invoices') )
										<li class="menu-title"><span>Analytics</span></li>
										@if(hasPermission('Customers'))
										<li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.index') ? 'active' : '' }}"><i class="icon-user-round"></i><span>Customers</span></a></li>
										@endif
										@endif
										{{-- <li><a href="payments.html"><i class="icon-badge-dollar-sign"></i><span>Payments</span></a></li> --}}
									@endif

									@if(hasPermission('Staffs') || hasPermission('POS')
									|| hasPermission('Reports'))
										<li class="menu-title"><span>Team Control</span></li>
										
										@if(hasPermission('POS'))
										<li><a href="{{ route('admin.role-permissions.index') }}" class="{{ request()->routeIs('admin.role-permissions.index') ? 'active' : '' }}"><i class="icon-shield"></i><span>Permissions</span></a></li>
										@endif
										@if(hasPermission('Reports'))
										<li><a href="{{ route('admin.reports.index') }}"  class="{{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"><i class="icon-file-spreadsheet"></i><span>Reports</span></a></li>
										@endif
									
									@endif


									@if(hasPermission('Store Settings')  || hasPermission('tax'))
										<li class="menu-title"><span>Configurations</span></li>		
										@if(hasPermission('Store Settings'))
										<li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store Settings</span></a></li>
									@endif

								    @elseif(strtolower($tenant->system_type) == "menu")
									    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="icon-layout-dashboard"></i><span>Dashboard</span></a></li>
										<li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.index') ? 'active' : '' }}"><i class="icon-list-todo"></i><span>Orders</span></a></li>
										<li><a href="{{ route('admin.kitchens.index') }}" class="{{ request()->routeIs('admin.kitchens.index') ? 'active' : '' }}"><i class="icon-drumstick"></i><span>Kitchen</span></a></li>

										<li class="menu-title"><span>Team Control</span></li>
										<li><a href="{{ route('admin.reports.index') }}"  class="{{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"><i class="icon-file-spreadsheet"></i><span>Reports</span></a></li>
									 
										<li class="menu-title"><span>Food Catalog </span></li>
									    <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Categories</span></a></li>
										<li><a href="{{ route('admin.sub-categories.index') }}" class="{{ request()->routeIs('admin.sub-categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Sub Categories</span></a></li>
										<li><a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.index') ? 'active' : '' }}"><i class="icon-layout-list"></i><span>Items</span></a></li>
										<li class="menu-title"><span>Analytics</span></li>
										<li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.index') ? 'active' : '' }}"><i class="icon-user-round"></i><span>Customers</span></a></li>
										<li class="menu-title"><span>Configurations</span></li>
									    <li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store Settings</span></a></li>
									@elseif(strtolower($tenant->system_type) == "menu")
									    <li class="menu-title"><span>Overview</span></li>
									    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="icon-layout-dashboard"></i><span>Dashboard</span></a></li>
										<li class="menu-title"><span>Food Catalog </span></li>
										<li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Categories</span></a></li>
										<li><a href="{{ route('admin.sub-categories.index') }}" class="{{ request()->routeIs('admin.sub-categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Sub Categories</span></a></li>
										<li><a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.index') ? 'active' : '' }}"><i class="icon-layout-list"></i><span>Items</span></a></li>
										<li><a href="{{ route('admin.addons.index') }}" class="{{ request()->routeIs('admin.addons.index') ? 'active' : '' }}"><i class="icon-text-select"></i><span>Addons</span></a></li>
										<li><a href="{{ route('admin.home-sections.index') }}" class="{{ request()->routeIs('admin.home-sections.index') ? 'active' : '' }}"><i class="icon-text-select"></i><span>Home Sections</span></a></li>
										<li class="menu-title"><span>Configurations</span></li>
									    <li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store Settings</span></a></li>
									@endif
									<li><a href="{{ route('admin.logout') }}"> <i class="icon-log-out"></i> <span> Sign out</span></a></li>
									
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Two Col Sidebar -->