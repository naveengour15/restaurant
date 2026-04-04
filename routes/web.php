<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\DomainVerify;
use App\Models\Tenant;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;


/**
 * ======================================
 * CLEAR CACHE (PROTECTED IN REAL USE)
 * ======================================
 */
Route::get('all-clear', function () {
    Artisan::call('optimize:clear');
    return 'Application cache cleared';
});

/**
 * ======================================
 * ADMIN & SUPERADMIN ROUTES
 * ======================================
 */
$host   = request()->getHost();
$qrmenu = request()->input('qrmenu');

// Allow admin only on main domains (no QR access)
if (!$qrmenu && in_array($host, ['localhost', 'chalorestaurant.chaloonline.in'])) {

    Route::prefix('admin')
        ->name('admin.')
        ->group(base_path('routes/admin.php'));

    Route::prefix('superadmin')
        ->name('superadmin.')
        ->group(base_path('routes/superadmin.php'));

} else {
    
     /**
     * ======================================
     * TENANT ROUTES (MULTI-TENANT)
     * ======================================
     */
    
    Route::middleware([DomainVerify::class])->group(function () {
         
        $qrmenu = $generalmenu = null;
        
        if (request()->has('data')) {
            $encrypted = request()->query('data');            
            
            $decrypted = json_decode(Crypt::decryptString($encrypted), true);
            print_R($decrypted);die;
            $slug = $decrypted['slug'] ?? null;
            $menu = $decrypted['menu'] ?? null;
            
            $tenant = Tenant::where('slug', $slug)
                ->where('status', 'active')
                ->where('store_status', 'active')
                ->first();
            if($menu == 'qrmenu'){
                $qrmenu  = $menu;
            } elseif($menu == 'generalmenu'){
                $generalmenu = $menu;
            }   
        } else {
            $tenantId = request()->input('tenant_id');
           
            if (request()->has('qrmenu')) {
                $qrmenu  = request()->input('qrmenu');
            }
            if (request()->has('generalmenu')) {
                $generalmenu = request()->input('generalmenu');
            }
            
            if(!empty($tenantId)){
                $tenant = Tenant::find($tenantId); 
            } else{
                $host = request()->getHost();
                $subdomain = explode('.', $host)[0] ?? null;

                // Direct DB access to tenant
                $tenant = Tenant::where('domain', $subdomain)->first() ?? Tenant::where('sub_domain', $subdomain)->first();
            }
        }
        // Fallback if tenant not found
        if (! $tenant) {
            
            echo 'outside 404';die;
            abort(404, 'Tenant not found 2');
        }

      
        if ($qrmenu)
        { 
            require base_path('routes/theme/qrmenu.php');
            //require base_path('routes/theme/' . $tenant->qr_theme . '.php');
            
        }elseif ($generalmenu)
        {
            require base_path('routes/theme/generalmenu.php');
        }
        else{
            require base_path('routes/theme/webapp.php');
        }
    });

}


