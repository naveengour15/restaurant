<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardCtrl extends Controller
{
    public function index()
    {
        $data['totalProducts'] = 1000;
        $data['current_date'] = now()->format('Y-m-d');

        $startDate = now()->subDays(6)->startOfDay();
        $endDate = now()->endOfDay();
   

        $data['startDate'] = $startDate->toDateString();
        $data['endDate'] = $endDate->toDateString();
        
        return view('admin.dashboard.index', $data);
    }

    /************************* END OF CLASS *************************/
}
