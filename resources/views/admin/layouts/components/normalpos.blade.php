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
										
										
										<li><a href="{{ route('admin.home-sections.index') }}" class="{{ request()->routeIs('admin.home-sections.index') ? 'active' : '' }}"><i class="icon-text-select"></i><span>Home Sections</span></a></li>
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