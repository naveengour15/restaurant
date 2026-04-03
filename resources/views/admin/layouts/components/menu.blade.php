<li class="menu-title"><span>Overview</span></li>
@if(hasPermission('Dashboard'))
<li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="icon-layout-dashboard"></i><span>Dashboard</span></a></li>
@endif


@if(hasPermission('Categories'))

<li class="menu-title"><span>Food Catalog </span></li>
	{{-- <li><a href="{{ route('admin.maincategories.index') }}" class="{{ request()->routeIs('admin.maincategories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Main Categories</span></a></li> --}}
	@if(hasPermission('Categories'))
	<li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Categories</span></a></li>
	<li><a href="{{ route('admin.sub-categories.index') }}" class="{{ request()->routeIs('admin.sub-categories.index') ? 'active' : '' }}"><i class="icon-layers"></i><span>Sub Categories</span></a></li>
	<li><a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.index') ? 'active' : '' }}"><i class="icon-layout-list"></i><span>Items</span></a></li>
	@endif
@endif


@if(hasPermission('Store Settings')  || hasPermission('tax'))
	<li class="menu-title"><span>Configurations</span></li>		
	@if(hasPermission('Store Settings'))
	<li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store Settings</span></a></li>
	@endif
@endif
<li>
	<a href="{{ route('admin.billing.billing-history') }}"
	class="{{ request()->routeIs('admin.billing.billing-history') ? 'active' : '' }}"><i
	class="icon-users"></i><span>Billing History</span></a>
</li>