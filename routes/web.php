<?php

use App\Http\Controllers\Web\HomeCtrl;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\DomainVerify;
use App\Models\Tenant;
use Illuminate\Support\Facades\Artisan;


//All clear
Route::get('all-clear', function() {
    $exitCode = Artisan::call('cache:clear');
    //$exitCode = Artisan::call('route:cache');
	$exitCode = Artisan::call('route:clear');
    $exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('view:clear');
	$exitCode = Artisan::call('optimize:clear');
    echo 'done';
});

$host = request()->getHost();
$qrmenu = request()->input('qrmenu');
       
if ((!$qrmenu) && ($host === 'localhost' || $host === 'chalorestaurant.chaloonline.in')) {
    
    Route::prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
 
    Route::prefix('superadmin')->name('superadmin.')->group(base_path('routes/superadmin.php'));

} else {
    
    Route::middleware([DomainVerify::class])->group(function () {
         
        $tenantId = request()->input('tenant_id');
        if(!empty($tenantId)){
           $tenant = Tenant::find($tenantId); 
        } else{
            $host = request()->getHost();
            $subdomain = explode('.', $host)[0] ?? null;

            // Direct DB access to tenant
            $tenant = Tenant::where('domain', $subdomain)->first() ?? Tenant::where('sub_domain', $subdomain)->first();
        }
        // Fallback if tenant not found
        if (! $tenant) {
            abort(404, 'Tenant not found');
        }

      
        if (request()->has('qrmenu') )
        { 
            require base_path('routes/theme/qrmenu.php');
            // require base_path('routes/theme/' . $tenant->qr_theme . '.php');
            // require base_path('routes/theme/qrmenu1.php');
        }elseif (request()->has('generalmenu'))
        {
            require base_path('routes/theme/generalmenu.php');
        }
        else{
            require base_path('routes/theme/webapp.php');
        }
    });

}


