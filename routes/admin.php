<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardCtrl;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ItemAddonController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\TaxController;
use App\Http\Controllers\Admin\KitchenController;
use App\Http\Controllers\Admin\TableReservationController;
use App\Http\Controllers\Admin\StoreSettingController;
use App\Http\Controllers\Admin\MainCategoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\FloorsController;
use App\Http\Controllers\Admin\HomeBannerController;
use App\Http\Controllers\Admin\InventoryCategoryController;
use App\Http\Controllers\Admin\InventoryStockCtrl;
use App\Http\Controllers\Admin\InventoryItemController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\PlanBillingController;
use App\Http\Controllers\Admin\ReviewTitleController;
use App\Http\Controllers\Admin\BdmController;

use App\Http\Middleware\TenantVerify;

Route::middleware(['web'])->group(function () {
  
  Route::get('/', [AuthController::class, 'login']);
  
  Route::get('/login', [AuthController::class, 'login'])->name('login');
  Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');

  Route::middleware(TenantVerify::class)->group(function () {

    Route::middleware(['auth:web', \App\Http\Middleware\CheckSystemAccess::class])->group(function () {
  
      Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    
        Route::get('/dashboard', [DashboardCtrl::class, 'index'])->name('dashboard');
        Route::get('/revenue-data', [DashboardCtrl::class, 'getRevenueData'])->name('revenue-data'); 
        Route::post('/update-online-status', [DashboardCtrl::class, 'updateOnlineStatus'])->name('update-online-status');
        Route::get('/live-orders', [DashboardCtrl::class, 'getLiveOrders'])->name('live-orders');
        Route::post('/accept-order', [DashboardCtrl::class, 'acceptOrder'])->name('accept-order');
        Route::post('/decline-order', [DashboardCtrl::class, 'declineOrder'])->name('decline-order');
        // Category Routes
        Route::get('category', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('category/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::post('category/store', [CategoryController::class, 'store'])->name('categories.store');
        Route::post('category/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::post('category/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('category/status/{id}', [CategoryController::class, 'statusUpdate'])->name('categories.status.update');
      
  

        // Item Routes
        Route::get('items', [ItemController::class, 'index'])->name('items.index');
        Route::get('items/sub-categories', [ItemController::class, 'subCategories'])->name('items.subCategories');
        Route::get('items/{item}', [ItemController::class, 'show'])->name('items.show');
        Route::post('items', [ItemController::class, 'store'])->name('items.store');
        Route::post('items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::post('items/{item}/delete', [ItemController::class, 'destroy'])->name('items.destroy');
        Route::post('items/{item}/hide', [ItemController::class, 'hide'])->name('items.hide');
        Route::post('items/{item}/show', [ItemController::class, 'showItem'])->name('items.showItem');
        Route::post('items/status-update/{id}', [ItemController::class, 'statusUpdate'])->name('items.status.update');

        //Item Addons
        Route::get('addons', [ItemAddonController::class, 'index'])->name('addons.index');
        Route::get('addons/by-item', [ItemAddonController::class, 'getByItem'])->name('addons.byItem');
        Route::get('addons/edit/{id}', [ItemAddonController::class, 'edit'])->name('addons.edit');
        Route::post('addons/store', [ItemAddonController::class, 'store'])->name('addons.store');
        Route::post('addons/update/{id}', [ItemAddonController::class, 'update'])->name('addons.update');
        Route::post('addons/delete/{id}', [ItemAddonController::class, 'destroy'])->name('addons.destroy');
        Route::post('addons/status/{id}', [ItemAddonController::class, 'statusUpdate'])->name('addons.status.update');
        Route::get('/get-addons/{item_id}', [ItemAddonController::class, 'getAddons']);
      

        //Coupons
        Route::get('coupons', [CouponController::class, 'index'])->name('coupons.index');
        Route::get('coupons/edit/{id}', [CouponController::class, 'edit'])->name('coupons.edit');
        Route::post('coupons/store', [CouponController::class, 'store'])->name('coupons.store');
        Route::post('coupons/update/{id}', [CouponController::class, 'update'])->name('coupons.update');
        Route::post('coupons/delete/{id}', [CouponController::class, 'destroy'])->name('coupons.destroy');
        Route::post('coupons/status/{id}', [CouponController::class, 'statusUpdate'])->name('coupons.status');

        //Tables
        Route::get('tables', [TableController::class, 'index'])->name('tables.index');
        Route::get('tables/edit/{id}', [TableController::class, 'edit'])->name('tables.edit');
        Route::post('tables/store', [TableController::class, 'store'])->name('tables.store');
        Route::post('tables/update/{id}', [TableController::class, 'update'])->name('tables.update');
        Route::post('tables/delete/{id}', [TableController::class, 'destroy'])->name('tables.destroy');
        Route::get('tables/qrcode/{id}', [TableController::class, 'downloadQr']);

        //Customers
        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
        Route::get('customers/edit/{id}', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::post('customers/store', [CustomerController::class, 'store'])->name('customers.store');
        Route::post('customers/update/{id}', [CustomerController::class, 'update'])->name('customers.update');
        Route::post('customers/delete/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        Route::get('get-states/{country_id}', [CustomerController::class, 'getStates']);
        Route::get('get-cities/{state_id}', [CustomerController::class, 'getCities']);
        Route::post('customers/status/{id}', [CustomerController::class, 'statusUpdate'])->name('customers.status');
        
        // BDM
        Route::get('bdm', [BdmController::class, 'index'])->name('bdm.index');         

        //Staffs
        Route::get('staffs', [StaffController::class, 'index'])->name('staffs.index');
        Route::get('staffs/edit/{id}', [StaffController::class, 'edit'])->name('staffs.edit');
        Route::post('staffs/store', [StaffController::class, 'store'])->name('staffs.store');
        Route::post('staffs/update/{id}', [StaffController::class, 'update'])->name('staffs.update');
        Route::post('staffs/delete/{id}', [StaffController::class, 'destroy'])->name('staffs.destroy');
        Route::post('staffs/status/{id}', [StaffController::class, 'statusUpdate'])->name('staffs.status.update');

        // Role Permissions
        Route::get('role-permissions', [RolePermissionController::class, 'index'])->name('role-permissions.index');
        Route::post('role-permissions', [RolePermissionController::class, 'update'])->name('role-permissions.update');
        Route::post('role-permissions/roles', [RolePermissionController::class, 'storeRole'])->name('role-permissions.roles.store');
        Route::post('role-permissions/roles/delete/{id}', [RolePermissionController::class, 'destroyRole'])->name('role-permissions.roles.destroy');
        Route::post('staff-role', [RolePermissionController::class, 'staffStore'])->name('role-permissions.staff-role.staffStore');

        


        Route::get('pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('pos/item/{item}', [PosController::class, 'itemDetails'])->name('pos.itemDetails');
        
        // POS Cart 
        Route::get('pos/cart', [PosController::class, 'showCart'])->name('pos.cart.show');
        Route::post('pos/cart/init', [PosController::class, 'initializeCart'])->name('pos.cart.init');
        Route::get('pos/carts/active', [PosController::class, 'activeCarts'])->name('pos.carts.active');
        Route::post('pos/cart/switch', [PosController::class, 'switchCart'])->name('pos.cart.switch');
        Route::post('pos/cart/items', [PosController::class, 'storeCartItems'])->name('pos.cart.items.store');
        Route::post('pos/cart/items/{cartItem}/qty', [PosController::class, 'updateCartItemQty'])->name('pos.cart.items.qty');
        Route::post('pos/cart/items/{cartItem}/addon-qty', [PosController::class, 'updateCartAddonQty'])->name('pos.cart.items.addonQty');
        Route::delete('pos/cart/items/{cartItem}', [PosController::class, 'destroyCartItem'])->name('pos.cart.items.destroy');
        Route::post('pos/cart/clear', [PosController::class, 'clearCart'])->name('pos.cart.clear');
        Route::post('pos/cart/send-to-kitchen', [PosController::class, 'sendToKitchen'])->name('pos.cart.sendToKitchen');
        Route::delete('pos/cart/{cart}', [PosController::class, 'destroyCart'])->name('pos.cart.destroy');

        Route::post('pos/cart/addSubCartStore', [PosController::class, 'addSubCartStore'])->name('pos.cart.addSubCartStore');

        //Invoice
        Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoice-details/{id}', [InvoiceController::class, 'invoiceDetails'])->name('invoices.invoiceDetails');
        Route::get('/order-invoice/pdf/{id}', [InvoiceController::class, 'downloadInvoice']);
        Route::get('/order-print/pdf/{id}', [InvoiceController::class, 'downloadPrint']);

        
        //Orders
        Route::post('pos/order', [OrderController::class, 'storeOrder'])->name('pos.order.store');
        Route::get('pos/order/{order}', [OrderController::class, 'show'])->name('pos.order.show');
        Route::post('pos/order/{order}/complete', [OrderController::class, 'complete'])->name('pos.order.complete');
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status.update');

        Route::get('syncTableCartOrders/{cartId}', function ($cartId) {
          return app(\App\Repositories\Admin\OrderRepositoryInterface::class)
            ->syncTableCartOrders($cartId);
        })->name('orders.syncTableCartOrders');

        

        //Tax setting
        Route::get('tax-settings', [TaxController::class, 'index'])->name('tax-settings.index');
        Route::get('tax-settings/edit/{id}', [TaxController::class, 'edit'])->name('tax-settings.edit');
        // Route::post('tax-settings/store', [TaxController::class, 'store'])->name('tax-settings.store');
        Route::post('tax-settings/update/{id}', [TaxController::class, 'update'])->name('tax-settings.update');
        // Route::post('tax-settings/delete/{id}', [TaxController::class, 'destroy'])->name('tax-settings.destroy');
        Route::post('tax-settings/status/{id}', [TaxController::class, 'statusUpdate'])->name('tax-settings.status.update');
        //Kitchens
       Route::get('live-order', [KitchenController::class, 'liveOrder'])->name('live-order.index');
       
        Route::get('kitchens', [KitchenController::class, 'index'])->name('kitchens.index');
        Route::get('kitchens-details/{id}', [KitchenController::class, 'kitchenDetails'])->name('kitchens.kitchenDetails');
        Route::post('kitchens/complete', [KitchenController::class, 'markDone'])->name('kitchens.complete');
        Route::post('kitchens/delay', [KitchenController::class, 'markDelay'])->name('kitchens.delay');
        Route::post('kitchens/start', [KitchenController::class, 'markStart'])->name('kitchens.start');

        Route::get('/kitchen/notification/check', [KitchenController::class, 'kitchenCheck'])
    ->name('kitchen.notification.check');
    Route::get('/kitchen/notification/adminCheck', [KitchenController::class, 'AddminCheck'])
    ->name('kitchen.notification.admincheck');

        //Table Reservations
        Route::get('table-reservations', [TableReservationController::class, 'index'])->name('table-reservations.index');
        Route::get('table-reservations/edit/{id}', [TableReservationController::class, 'edit'])->name('table-reservations.edit');
        Route::post('table-reservations/store', [TableReservationController::class, 'store'])->name('table-reservations.store');
        Route::post('table-reservations/update/{id}', [TableReservationController::class, 'update'])->name('table-reservations.update');
        Route::post('table-reservations/delete/{id}', [TableReservationController::class, 'destroy'])->name('table-reservations.destroy');

        //Store Settings
        Route::get('store-settings', [StoreSettingController::class, 'index'])->name('store-settings.index');
        Route::post('store-settings/update/{id}', [StoreSettingController::class, 'update'])->name('store-settings.update');
        Route::get('/getcities/{state}', [StoreSettingController::class, 'getCity']);

        //Main Category
        Route::get('main-category', [MainCategoryController::class, 'index'])->name('maincategories.index');
        Route::get('main-category/edit/{id}', [MainCategoryController::class, 'edit'])->name('maincategories.edit');
        Route::post('main-category/store', [MainCategoryController::class, 'store'])->name('maincategories.store');
        Route::post('main-category/update/{id}', [MainCategoryController::class, 'update'])->name('maincategories.update');
        Route::post('main-category/delete/{id}', [MainCategoryController::class, 'destroy'])->name('maincategories.destroy');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        
        Route::get('/earning-report', [ReportController::class, 'index'])->name('earning.report');
        Route::get('/order-report', [ReportController::class, 'orderReport'])->name('order.report');
        Route::get('/sales-report', [ReportController::class, 'salesReport'])->name('sales.report');
        Route::get('/customer-report', [ReportController::class, 'customerReport'])->name('customer.report');
        Route::get('/audit-report', [ReportController::class, 'auditReport'])->name('audit.report');

        //Sub Category
        Route::get('sub-categories', [SubCategoryController::class, 'index'])->name('sub-categories.index');
        Route::get('sub-categories/edit/{id}', [SubCategoryController::class, 'edit'])->name('sub-categories.edit');
        Route::post('sub-categories/store', [SubCategoryController::class, 'store'])->name('sub-categories.store');
        Route::post('sub-categories/update/{id}', [SubCategoryController::class, 'update'])->name('sub-categories.update');
        Route::post('sub-categories/delete/{id}', [SubCategoryController::class, 'destroy'])->name('sub-categories.destroy');
        Route::post('sub-categories/status/{id}', [SubCategoryController::class, 'statusUpdate'])->name('sub-categories.status.update');
      

        // Route::get('floors', [FloorsController::class, 'index'])->name('floors.index');
      
      Route::get('/earning-report', [ReportController::class, 'index'])->name('earning.report');
      Route::get('/order-report', [ReportController::class, 'orderReport'])->name('order.report');
      Route::get('/sales-report', [ReportController::class, 'salesReport'])->name('sales.report');
      Route::get('/customer-report', [ReportController::class, 'customerReport'])->name('customer.report');
      Route::get('/audit-report', [ReportController::class, 'auditReport'])->name('audit.report');
      Route::get('/table-report', [ReportController::class, 'tableReport'])->name('table.report');
      //Exports Reports routes
      Route::get('/export-orders', [OrderController::class, 'export'])->name('orders.export');
      Route::get('/export-earning', [OrderController::class, 'exportEarningReport'])->name('earning.export');
      Route::get('/export-sales', [OrderController::class, 'exportSalesReport'])->name('sales.export');
      Route::get('/export-customer', [OrderController::class, 'exportCustomerReport'])->name('customer.export');
      

      
      //Sub Category
      Route::get('sub-categories', [SubCategoryController::class, 'index'])->name('sub-categories.index');
      Route::get('sub-categories/edit/{id}', [SubCategoryController::class, 'edit'])->name('sub-categories.edit');
      Route::post('sub-categories/store', [SubCategoryController::class, 'store'])->name('sub-categories.store');
      Route::post('sub-categories/update/{id}', [SubCategoryController::class, 'update'])->name('sub-categories.update');
      Route::post('sub-categories/delete/{id}', [SubCategoryController::class, 'destroy'])->name('sub-categories.destroy');
     

      Route::get('floors', [FloorsController::class, 'index'])->name('floors.index');
      Route::get('floors/edit/{id}', [FloorsController::class, 'edit'])->name('floors.edit');
      Route::post('floors/store', [FloorsController::class, 'store'])->name('floors.store');
      Route::post('floors/update/{id}', [FloorsController::class, 'update'])->name('floors.update');
      Route::post('floors/delete/{id}', [FloorsController::class, 'destroy'])->name('floors.destroy');
      Route::get('admin/floors/show/{id}', [FloorsController::class, 'show'])->name('floors.show');

      Route::get('/home-banners', [HomeBannerController::class, 'index'])->name('home_banners.index');
      Route::post('/home-banners/store', [HomeBannerController::class, 'store'])->name('home_banners.store');
      Route::get('/home-banners/edit/{id}', [HomeBannerController::class, 'edit'])->name('home_banners.edit');
      Route::post('/home-banners/update/{id}', [HomeBannerController::class, 'update'])->name('home_banners.update');
      Route::post('/home-banners/delete/{id}', [HomeBannerController::class, 'delete']) ->name('home_banners.delete');
      Route::post('home-banners/status-update/{id}', [HomeBannerController::class, 'statusUpdate'])->name('home_banners.status.update');
    
      
      Route::get('/banner', [BannerController::class, 'index'])->name('banner.index');
      Route::post('/banner/store', [BannerController::class, 'store'])->name('banner.store');
      Route::get('/banner/edit/{id}', [BannerController::class, 'edit'])->name('banner.edit');
      Route::post('/banner/update/{id}', [BannerController::class, 'update'])->name('banner.update');
      Route::post('/banner/delete/{id}', [BannerController::class, 'delete']) ->name('banner.delete');
      Route::post('banner/status-update/{id}', [BannerController::class, 'statusUpdate'])->name('admin.banner.status.update');
      Route::get('/category/time/{id}', [BannerController::class, 'getCategoryTime']);    

      // Inventory Category Routes
      Route::get('inventory', [InventoryCategoryController::class, 'index'])->name('inventory.index');
      Route::get('inventory/edit/{id}', [InventoryCategoryController::class, 'edit'])->name('inventory.edit');
      Route::post('inventory/store', [InventoryCategoryController::class, 'store'])->name('inventory.store');
      Route::post('inventory/update/{id}', [InventoryCategoryController::class, 'update'])->name('inventory.update');
      Route::post('inventory/delete/{id}', [InventoryCategoryController::class, 'destroy'])->name('inventory.destroy');
      Route::post('inventory/status/{id}', [InventoryCategoryController::class, 'statusUpdate'])->name('inventory.status.update');

      // Inventory Item Routes
       Route::get('inventoryitem', [InventoryItemController::class, 'index'])->name('inventory-items.index');
       Route::get('inventoryitem/edit/{id}', [InventoryItemController::class, 'edit'])->name('inventory-items.edit');
       Route::post('inventoryitem/store', [InventoryItemController::class, 'store'])->name('inventory-items.store');
       Route::post('inventoryitem/update/{id}', [InventoryItemController::class, 'update'])->name('inventory-items.update');
       Route::post('inventoryitem/delete/{id}', [InventoryItemController::class, 'destroy'])->name('inventory-items.destroy');
       Route::post('inventoryitem/status/{id}', [InventoryItemController::class, 'statusUpdate'])->name('inventory-items.status.update');
     
       // Supplier Routes
      Route::get('supplier', [SupplierController::class, 'index'])->name('supplier.index');
      Route::get('supplier/edit/{id}', [SupplierController::class, 'edit'])->name('supplier.edit');
      Route::post('supplier/store', [SupplierController::class, 'store'])->name('supplier.store');
      Route::post('supplier/update/{id}', [SupplierController::class, 'update'])->name('supplier.update');
      Route::post('supplier/delete/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
      Route::post('supplier/status/{id}', [SupplierController::class, 'statusUpdate'])->name('supplier.status.update');
      // Inventory Stock Routes
      
      Route::get('/stock', [InventoryStockCtrl::class, 'index'])->name('stock.index');
      Route::get('/outstock', [InventoryStockCtrl::class, 'outStockindex'])->name('outstock.index');
      Route::post('/stock/store', [InventoryStockCtrl::class, 'store'])->name('stock.store');
      Route::post('/outstock/store', [InventoryStockCtrl::class, 'outStockstore'])->name('outstock.store');
      // Route::post('inventory/stock/status/{id}', [InventoryStockCtrl::class, 'statusUpdate'])->name('inventory.stock.status.update');
      
          // Purchase Order Routes
    Route::get('purchase-order', [PurchaseOrderController::class, 'index'])->name('purchase.index');
    Route::get('purchase-order/edit/{id}', [PurchaseOrderController::class, 'edit'])->name('purchase.edit');
    Route::post('purchase-order/store', [PurchaseOrderController::class, 'store'])->name('purchase.store');
    Route::post('purchase-order/update/{id}', [PurchaseOrderController::class, 'update'])->name('purchase.update');
    Route::post('purchase-order/delete/{id}', [PurchaseOrderController::class, 'destroy'])->name('purchase.destroy');
    Route::post('purchase-order/status/{id}', [PurchaseOrderController::class, 'statusUpdate'])->name('purchase.status.update');
        
  // Home Sections Routes
        Route::get('home-sections', [HomeSectionController::class, 'index'])->name('home-sections.index');
        Route::get('home-sections/edit/{id}', [HomeSectionController::class, 'edit'])->name('home-sections.edit');
        Route::post('home-sections/store', [HomeSectionController::class, 'store'])->name('home-sections.store');
        Route::post('home-sections/update/{id}', [HomeSectionController::class, 'update'])->name('home-sections.update');
        Route::post('home-sections/delete/{id}', [HomeSectionController::class, 'destroy'])->name('home-sections.destroy');
        Route::post('home-sections/status-update/{id}', [HomeSectionController::class, 'statusUpdate'])->name('home-sections.status.update');
        Route::get('home-sections/view/{type}{id}', [HomeSectionController::class, 'view'])->name('home-sections.view');
       
        Route::post('home-sections/update-details', [HomeSectionController::class, 'updateItems'])
            ->name('home-sections.update.details');
        

       
    });

    Route::get('billing-history', [PlanBillingController::class, 'billingHistory'])->name('billing.billing-history');


     //Review Titles
        Route::get('review-titles', [ReviewTitleController::class, 'index'])->name('review-titles.index');
        Route::get('review-titles/edit/{id}', [ReviewTitleController::class, 'edit'])->name('review-titles.edit');
        Route::post('review-titles/store', [ReviewTitleController::class, 'store'])->name('review-titles.store');
        Route::post('review-titles/update/{id}', [ReviewTitleController::class, 'update'])->name('review-titles.update');
        Route::post('review-titles/delete/{id}', [ReviewTitleController::class, 'destroy'])->name('review-titles.destroy');
        Route::post('review-titles/status/{id}', [ReviewTitleController::class, 'statusUpdate'])->name('review-titles.status.update');
      
  });
  
});
