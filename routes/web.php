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


if ($host === 'localhost' || $host === 'chalorestaurant.chaloonline.in') {
    
    Route::prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
 
    Route::prefix('superadmin')->name('superadmin.')->group(base_path('routes/superadmin.php'));

} else {
    
    Route::middleware([DomainVerify::class])->group(function () {

        $tenant = request()->tenant;

        $host = request()->getHost();
        $subdomain = explode('.', $host)[0] ?? null;

        // Direct DB access to tenant
        $tenant = Tenant::where('domain', $subdomain)->first() ?? Tenant::where('sub_domain', $subdomain)->first();

        // Fallback if tenant not found
        if (! $tenant) {
            abort(404, 'Tenant not found');
        }

        

        if (request()->has('qrmenu'))
        {
            
            require base_path('routes/qrtheme/qrmenu.php');
        }else{
            require base_path('routes/webtheme/webapp.php');
        }


        
        // if (in_array($te require base_path('routes/themeroutes/webapp5.php');
        // } else {nant->theme, ['webapp5', 'webapp6'])) {
        //    
        //     require base_path('routes/themeroutes/webapp.php');
        // }
    });

}


