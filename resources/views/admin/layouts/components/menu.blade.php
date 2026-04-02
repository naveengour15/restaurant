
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
						
									    <li class="menu-title"><span>Overview</span></li>
									    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="icon-layout-dashboard"></i><span>Dashboard</span></a></li>
										<li class="menu-title"><span>Food Catalog </span></li>
										<li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Categories</span></a></li>
										<li><a href="{{ route('admin.sub-categories.index') }}" class="{{ request()->routeIs('admin.sub-categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Sub Categories</span></a></li>
										<li><a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.index') ? 'active' : '' }}"><i class="icon-layout-list"></i><span>Items</span></a></li>
										<li><a href="{{ route('admin.addons.index') }}" class="{{ request()->routeIs('admin.addons.index') ? 'active' : '' }}"><i class="icon-text-select"></i><span>Addons</span></a></li>
										<li class="menu-title"><span>Configurations</span></li>
									    <li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store Settings</span></a></li>