 
{{--  *************Overview************************** --}}
 <li class="menu-title"><span>Overview</span></li>

 @if (hasPermission('Dashboard'))
 <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i
 class="icon-layout-dashboard"></i><span>Dashboard</span></a></li>
 @endif
 @if (hasPermission('POS'))
 <li><a href="{{ route('admin.pos.index') }}" class="{{ request()->routeIs('admin.pos.index') ? 'active' : '' }}"><i
 class="icon-combine"></i><span>POS</span></a></li>
 <li><a href="{{ route('admin.orders.index') }}"
 class="{{ request()->routeIs('admin.orders.index') ? 'active' : '' }}"><i
 class="icon-list-todo"></i><span>Orders</span></a></li>
 @endif
 @if (hasPermission('Kitchens'))
 <li><a href="{{ route('admin.live-order.index') }}"
 class="{{ request()->routeIs('admin.live-order.index') ? 'active' : '' }}"><i
 class="icon-drumstick"></i><span>Live-Order</span></a></li>


 <li><a href="{{ route('admin.kitchens.index') }}"
 class="{{ request()->routeIs('admin.kitchens.index') ? 'active' : '' }}"><i
 class="icon-drumstick"></i><span>Kitchen</span></a></li>
 @endif
 @if (hasPermission('Customers'))
 <li><a href="{{ route('admin.customers.index') }}"
 class="{{ request()->routeIs('admin.customers.index') ? 'active' : '' }}"><i
 class="icon-user-round"></i><span>Customers</span></a></li>
 @endif


{{--  *************Food Catalog **************************--}}
 @if (hasPermission('Categories') || hasPermission('Items') || hasPermission('Addons'))

		<li class="menu-title"><span>Food Catalog </span></li>


		@if (hasPermission('Categories'))
		<li><a href="{{ route('admin.categories.index') }}"
		class="{{ request()->routeIs('admin.categories.index') ? 'active' : '' }}"><i
		class="icon-layers"></i><span>Categories</span></a></li>
		@endif
		@if (hasPermission('Items'))
		<li><a href="{{ route('admin.sub-categories.index') }}"
		class="{{ request()->routeIs('admin.sub-categories.index') ? 'active' : '' }}"><i
		class="icon-layers"></i><span>Sub Categories</span></a></li>
		<li><a href="{{ route('admin.items.index') }}"
		class="{{ request()->routeIs('admin.items.index') ? 'active' : '' }}"><i
		class="icon-layout-list"></i><span>Items</span></a></li>
		@endif
		@if (hasPermission('Addons'))
		<li><a href="{{ route('admin.addons.index') }}"
		class="{{ request()->routeIs('admin.addons.index') ? 'active' : '' }}"><i
		class="icon-text-select"></i><span>Addons</span></a></li>
		@endif



 @endif



{{--  *************Table Setup **************************--}}
		{{-- <li class="menu-title"><span>Table Setup </span></li>

 @if (hasPermission('Floors')  || hasPermission('Tables') || hasPermission('Reservation'))
 <li><a href="{{ route('admin.floors.index') }}"
 class="{{ request()->routeIs('admin.floors.index') ? 'active' : '' }}"><i
 class="icon-concierge-bell"></i><span>Floor</span></a></li>
 @endif
	@if (hasPermission('Tables'))
		<li><a href="{{ route('admin.tables.index') }}"
		class="{{ request()->routeIs('admin.tables.index') ? 'active' : '' }}"><i
		class="icon-concierge-bell"></i><span>Tables</span></a></li>
		@endif

		 @if (hasPermission('Reservation'))
 <li><a href="{{ route('admin.table-reservations.index') }}"
 class="{{ request()->routeIs('admin.table-reservations') ? 'active' : '' }}"><i
 class="icon-file-clock"></i><span>Reservation</span></a></li>
 @endif --}}

 <li class="menu-item">
    <a href="javascript:void(0);" class="menu-toggle">
        <i class="icon-concierge-bell"></i>
        <span>Table Setup</span>
    </a>

    <ul class="submenu">
        @if (hasPermission('Floors'))
        <li>
            <a href="{{ route('admin.floors.index') }}">Floor</a>
        </li>
        @endif

        @if (hasPermission('Tables'))
        <li>
            <a href="{{ route('admin.tables.index') }}">Tables</a>
        </li>
        @endif

        @if (hasPermission('Reservation'))
        <li>
            <a href="{{ route('admin.table-reservations.index') }}">Reservation</a>
        </li>
        @endif
    </ul>
</li>


{{--  *************Offer Management**************************--}}


<li class="menu-title"><span>QR Menu Settings</span></li>
<li><a href="{{ route('admin.home-sections.index') }}"
		class="{{ request()->routeIs('admin.home-sections.index') ? 'active' : '' }}"><i
		class="icon-text-select"></i><span>Home Sections</span></a></li>

  @if (hasPermission('Coupons'))
 <li><a href="{{ route('admin.coupons.index') }}"
 class="{{ request()->routeIs('admin.coupons.index') ? 'active' : '' }}"><i
 class="icon-badge-percent"></i><span>Coupons</span></a></li>
 @endif

 @if (hasPermission('Banner'))
 <li><a href="{{ route('admin.banner.index') }}"
 class="{{ request()->routeIs('admin.banner.index') ? 'active' : '' }}"><i
 class="icon-badge-percent"></i><span>Banners</span></a></li>
 @endif
 @if (hasPermission('Home Banner'))
 <li><a href="{{ route('admin.home_banners.index') }}"
 class="{{ request()->routeIs('admin.home_banners.index') ? 'active' : '' }}"><i
 class="icon-concierge-bell"></i><span>Home Banners</span></a></li>
 @endif
 



{{--  *************Inventory System**************************--}}

 <li class="menu-title"><span>Inventory Setup</span></li>


 <li><a href="{{ route('admin.inventory.index') }}"
 class="{{ request()->routeIs('admin.inventory.index') ? 'active' : '' }}"><i
 class="icon-users"></i><span>Inv Category</span></a></li>
  <li><a href="{{ route('admin.supplier.index') }}"
 class="{{ request()->routeIs('admin.supplier.index') ? 'active' : '' }}"><i
 class="icon-box"></i><span>Inv Supplier </span></a></li>
 <li><a href="{{ route('admin.inventory-items.index') }}"
 class="{{ request()->routeIs('admin.inventory-items.index') ? 'active' : '' }}"><i
 class="icon-box"></i><span>Inv Items</span></a></li>

 <li><a href="{{ route('admin.stock.index') }}"
 class="{{ request()->routeIs('admin.stock.index') ? 'active' : '' }}"><i
 class="icon-users"></i><span>Inv Stock</span></a></li>
 <li><a href="{{ route('admin.purchase.index') }}"
 class="{{ request()->routeIs('admin.purchase.index') ? 'active' : '' }}"><i
 class="icon-users"></i><span>Inv Purchase Order</span></a></li>


{{--  *************Analytics**************************--}}
 @if (hasPermission('Invoices') || hasPermission('Reports'))
		<li class="menu-title"><span>Analytics</span></li>
	

		@if (hasPermission('Invoices'))
		<li><a href="{{ route('admin.invoices.index') }}"
		class="{{ request()->routeIs('admin.invoices.index') ? 'active' : '' }}"><i
		class="icon-file-spreadsheet"></i><span>Invoices</span></a></li>
		@endif
		@if (hasPermission('Reports'))
			<li><a href="{{ route('admin.reports.index') }}"
			class="{{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"><i
			class="icon-file-spreadsheet"></i><span>Reports</span></a></li>
			@endif
		

 @endif



{{--  *************Restaurant & Staff Settings**************************--}}

 @if (hasPermission('Store Settings') || hasPermission('tax')|| hasPermission('tax') || hasPermission('Staffs') || hasPermission('POS'))

		<li class="menu-title"><span>Restaurant & Staff Settings</span></li>
		@if (hasPermission('Store Settings'))
		<li><a href="{{ route('admin.store-settings.index') }}"><i class="icon-warehouse"></i><span>Store
		Settings</span></a></li>
		@endif
		<li>
			<a href="{{ route('admin.billing.billing-history') }}"
			class="{{ request()->routeIs('admin.billing.billing-history') ? 'active' : '' }}"><i
			class="icon-users"></i><span>Billing History</span></a>
		</li>
		@if (hasPermission('Staffs'))
			<li><a href="{{ route('admin.bdm.index') }}"
			class="{{ request()->routeIs('admin.bdm.index') ? 'active' : '' }}"><i
			class="icon-users"></i><span>BDM</span></a></li>
		@endif

		@if (hasPermission('Staffs'))
			<li><a href="{{ route('admin.staffs.index') }}"
			class="{{ request()->routeIs('admin.staffs.index') ? 'active' : '' }}"><i
			class="icon-users"></i><span>Staffs</span></a></li>
			@endif
			@if (hasPermission('POS'))
			<li><a href="{{ route('admin.role-permissions.index') }}"
			class="{{ request()->routeIs('admin.role-permissions.index') ? 'active' : '' }}"><i
			class="icon-shield"></i><span>Permissions</span></a></li>
			@endif
		@if (hasPermission('tax'))
		<li><a href="{{ route('admin.tax-settings.index') }}"><i class="icon-diamond-percent"></i><span>Tax</span></a>
		</li>
		@endif
		@if (hasPermission('Review Titles'))
		<li><a href="{{ route('admin.review-titles.index') }}"
		class="{{ request()->routeIs('admin.review-titles.index') ? 'active' : '' }}"><i
		class="icon-star"></i><span>Review Titles</span></a></li>
		@endif
 @endif
 

