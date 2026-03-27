<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Tenant;

use App\Repositories\Admin\OrderRepositoryInterface;


class DashboardCtrl extends Controller
{

    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function index()
    {
       $authUser = Auth::user();
       $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        
        $data['totalProducts'] = 1000;
        $data['current_date'] = now()->format('Y-m-d');

        $startDate = now()->subDays(6)->startOfDay();
        $endDate = now()->endOfDay();

   

        $data['startDate'] = $startDate->toDateString();
        $data['endDate'] = $endDate->toDateString();
        
        $data = $this->orderRepository->countOrder($startDate, $endDate);
        $data['online_status'] = Tenant::where('id', $tenantId)->pluck('online_status')->first() ;
    
        return view('admin.dashboard.index', $data );
    }

    
    public function updateOnlineStatus(Request $request)
    {
        if ($request->ajax()) {
            $status = $request->get('online_status');
            $authUser = Auth::user();
            $tenant = $authUser->tenant;
            $tenantId = $tenant ? $tenant->id : null;

            if ($authUser) {

                Tenant::where('id', $tenantId)->update(['online_status' => $status]);
             

                return response()->json([
                    'success' => true,
                    'message' => 'Status updated successfully',
                    'status' => $status
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid request'
        ], 400);
    }

    public function getRevenueData(Request $request)
    {        
        $startDate = now()->format('Y-m-d');

        $type = $request->type ?? 'weekly';
        $data = $this->orderRepository->getRevenueData($startDate, $type);      
        return response()->json($data);
    }

    /************************* END OF CLASS *************************/
}
