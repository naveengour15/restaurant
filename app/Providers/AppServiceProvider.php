<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Admin\ActionLogRepositoryInterface;
use App\Repositories\Admin\ActionLogRepository;
use App\Repositories\Admin\CouponRepository;
use App\Repositories\Admin\CouponRepositoryInterface;
use App\Repositories\Admin\ItemAddonRepositoryInterface;
use App\Repositories\Admin\ItemAddonRepository;
use App\Repositories\Admin\TableRepository;
use App\Repositories\Admin\TableRepositoryInterface;
use App\Repositories\Admin\CustomerRepository;
use App\Repositories\Admin\CustomerRepositoryInterface;
use App\Repositories\Admin\StaffRepository;
use App\Repositories\Admin\StaffRepositoryInterface;
use App\Repositories\Admin\RolePermissionRepository;
use App\Repositories\Admin\RolePermissionRepositoryInterface;
use App\Repositories\Admin\PosRepositoryInterface;
use App\Repositories\Admin\PosRepository;
use App\Repositories\Admin\InvoiceRepository;
use App\Repositories\Admin\InvoiceRepositoryInterface;
use App\Repositories\Admin\OrderRepository;
use App\Repositories\Admin\OrderRepositoryInterface;
use App\Repositories\Admin\TaxRepository;
use App\Repositories\Admin\TaxRepositoryInterface;
use App\Repositories\Admin\KitchenRepository;
use App\Repositories\Admin\KitchenRepositoryInterface;
use App\Repositories\Admin\TableReservationRepository;
use App\Repositories\Admin\TableReservationRepositoryInterface;
use App\Repositories\Admin\StoreSettingRepository;
use App\Repositories\Admin\StoreSettingRepositoryInterface;

use App\Repositories\Admin\ReportRepository;
use App\Repositories\Admin\ReportRepositoryInterface;

use App\Repositories\Admin\MainCategoryRepository;
use App\Repositories\Admin\MainCategoryRepositoryInterface;

use App\Repositories\SuperAdmin\WebEnquiryRepository;
use App\Repositories\SuperAdmin\WebEnquiryRepositoryInterface;

use App\Repositories\QrTheme\QrRepositoryInterface;
use App\Repositories\QrTheme\QrRepository;

use App\Repositories\SuperAdmin\UserRepository;
use App\Repositories\SuperAdmin\UserRepositoryInterface;

use App\Repositories\Admin\SubCategoryRepository;
use App\Repositories\Admin\SubCategoryRepositoryInterface;

use App\Repositories\Admin\FloorsRepository;
use App\Repositories\Admin\FloorsRepositoryInterface;

use App\Repositories\Admin\HomeBannerRepository;
use App\Repositories\Admin\HomeBannerRepositoryInterface;

use App\Repositories\Admin\BannerRepository;
use App\Repositories\Admin\BannerRepositoryInterface;
use App\Repositories\Admin\InventoryCategoryRepository;
use App\Repositories\Admin\InventoryCategoryRepositoryInterface;

use App\Repositories\SuperAdmin\ThemeRepository;
use App\Repositories\SuperAdmin\ThemeRepositoryInterface;
use App\Repositories\Admin\InventoryItemRepository;
use App\Repositories\Admin\InventoryItemRepositoryInterface;

use App\Repositories\Admin\SupplierRepository;
use App\Repositories\Admin\SupplierRepositoryInterface;
use App\Repositories\Admin\InventoryStockRepositoryInterface;
use App\Repositories\Admin\InventoryStockRepository;

use App\Repositories\Admin\PurchaseOrderRepositoryInterface;
use App\Repositories\Admin\PurchaseOrderRepository;
use App\Repositories\SuperAdmin\ModuleRepository;
use App\Repositories\SuperAdmin\ModuleRepositoryInterface;

use App\Repositories\Admin\HomeSectionRepositoryInterface;
use App\Repositories\Admin\HomeSectionRepository;

use App\Repositories\Admin\PlanBillingRepositoryInterface;
use App\Repositories\Admin\PlanBillingRepository;

use App\Repositories\Admin\CategoryRepositoryInterface;
use App\Repositories\Admin\CategoryRepository;
use App\Repositories\Admin\ReviewTitleRepositoryInterface;
use App\Repositories\Admin\ReviewTitleRepository;

use App\Repositories\Admin\BdmRepository;
use App\Repositories\Admin\BdmRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ActionLogRepositoryInterface::class,
            ActionLogRepository::class
        );
        
        $this->app->bind(
            CouponRepositoryInterface::class,
            CouponRepository::class
        );

        $this->app->bind(
            ItemAddonRepositoryInterface::class,
            ItemAddonRepository::class
        );

        $this->app->bind(
            TableRepositoryInterface::class,
            TableRepository::class
        );

        $this->app->bind(
            CustomerRepositoryInterface::class,
            CustomerRepository::class
        );

        $this->app->bind(
            StaffRepositoryInterface::class,
            StaffRepository::class
        );

        $this->app->bind(
            RolePermissionRepositoryInterface::class,
            RolePermissionRepository::class
        );

        $this->app->bind(
            PosRepositoryInterface::class,
            PosRepository::class
        );

        $this->app->bind(
            InvoiceRepositoryInterface::class,
            InvoiceRepository::class
        );

        $this->app->bind(
            OrderRepositoryInterface::class,
            OrderRepository::class
        );

        $this->app->bind(
            TaxRepositoryInterface::class,
            TaxRepository::class
        );

        $this->app->bind(
            KitchenRepositoryInterface::class,
            KitchenRepository::class
        );

        $this->app->bind(
            TableReservationRepositoryInterface::class,
            TableReservationRepository::class
        );

        $this->app->bind(
            StoreSettingRepositoryInterface::class,
            StoreSettingRepository::class
        );

         $this->app->bind(
            ReportRepositoryInterface::class,
            ReportRepository::class
          );   

        $this->app->bind(
            QrRepositoryInterface::class,
            QrRepository::class
        );
        
        $this->app->bind(
            MainCategoryRepositoryInterface::class,
            MainCategoryRepository::class
        );

        $this->app->bind(
            WebEnquiryRepositoryInterface::class,
            WebEnquiryRepository::class
        );

        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        $this->app->bind(
            SubCategoryRepositoryInterface::class,
            SubCategoryRepository::class
        );

        $this->app->bind(
            FloorsRepositoryInterface::class,
            FloorsRepository::class
        );

        $this->app->bind(
            HomeBannerRepositoryInterface::class,
            HomeBannerRepository::class
        );
          $this->app->bind(
            BannerRepositoryInterface::class,
            BannerRepository::class
        );

        $this->app->bind(
        InventoryCategoryRepositoryInterface::class,
        InventoryCategoryRepository::class
       );
        
        $this->app->bind(
            ThemeRepositoryInterface::class,
            ThemeRepository::class
        );

        
        $this->app->bind(
        InventoryItemRepositoryInterface::class,
        InventoryItemRepository::class
       );

         $this->app->bind(
          SupplierRepositoryInterface::class,
          SupplierRepository::class
         );
            $this->app->bind(
            InventoryStockRepositoryInterface::class,
            InventoryStockRepository::class
        );

          $this->app->bind(
            PurchaseOrderRepositoryInterface::class,
            PurchaseOrderRepository::class
        );


         $this->app->bind(
            ModuleRepositoryInterface::class,
            ModuleRepository::class
        );

        $this->app->bind(
            HomeSectionRepositoryInterface::class,
            HomeSectionRepository::class
        );

        $this->app->bind(
            PlanBillingRepositoryInterface::class,
            PlanBillingRepository::class
        );

        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryRepository::class
        );

        $this->app->bind(
            ReviewTitleRepositoryInterface::class,
            ReviewTitleRepository::class
        );

        $this->app->bind(
            BdmRepositoryInterface::class,
            BdmRepository::class
        );

        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
