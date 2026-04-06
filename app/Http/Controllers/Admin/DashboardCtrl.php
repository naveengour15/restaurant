<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tenant;
use App\Models\CrCategory;
use App\Models\CrSubCategory;
use App\Models\CrItem;
use App\Models\CrItemAddon;
use App\Models\PosCart;
use App\Models\PosCartItemsDetail;
use App\Models\PosSubCart;
use App\Repositories\Admin\OrderRepositoryInterface;

class DashboardCtrl extends Controller
{
    protected $orderRepository;
    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->middleware('check.permission:Dashboard,view')->only(['index']);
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
        $data['total_categories'] = CrCategory::where('tenant_id',$tenantId)->where('status', 'Active')->whereNull('deleted_at')->count();
        $data['total_subcategories'] = CrSubCategory::where('tenant_id',$tenantId)->where('status', 'Active')->whereNull('deleted_at')->count();
        $data['total_items'] = CrItem::where('tenant_id',$tenantId)->where('status', 'Active')->whereNull('deleted_at')->count();
        $data['total_addons'] = CrItemAddon::join('cr_items', 'cr_item_addons.item_id', '=', 'cr_items.id')
                                ->where('cr_items.tenant_id', $tenantId)
                                ->where('cr_item_addons.status', 'Active')
                                ->whereNull('cr_item_addons.deleted_at')
                                ->count();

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

public function getLiveOrders()
{
  
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;



            $orders = PosSubCart::with(['cart.items'])
        ->where('status', 'pending')
        ->whereHas('cart', function($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId);
        })
            ->latest()
            ->get();

    return response()->json($orders);
}

public function acceptOrder(Request $request)
{
    $order = PosSubCart::find($request->id);

    if ($order) {

        //  1. Update sub cart
        $order->status = 'inprogress';
        $order->save();

     //Items update (FIXED)
        PosCartItemsDetail::where('cart_id', $order->cart_id)
            ->update([
                'status' => 'inprogress'
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Order accepted'
        ]);
    }

    return response()->json(['success' => false]);
}

// public function declineOrder(Request $request)
// {
//     $subCart = PosSubCart::find($request->id);

//     if ($subCart) {

//         $cartId = $subCart->cart_id;

//         PosCartItemsDetail::where('cart_id', $cartId)->delete();
//         PosSubCart::where('cart_id', $cartId)->delete();
//         PosCart::where('id', $cartId)->delete();
//     }

//     return response()->json(['success' => true]);
// }

public function declineOrder(Request $request)
{
    $subCart = PosSubCart::find($request->id);

    if ($subCart) {

        // 1. Sub cart update
        $subCart->update([
            'status' => 'rejected',
            'remark' => $request->remark
        ]);

        // 2. Items update
        PosCartItemsDetail::where('cart_id', $subCart->cart_id)
            ->update([
                'status' => 'rejected'
            ]);

        // 3. Cart update (IMPORTANT 🔥)
        PosCart::where('id', $subCart->cart_id)
            ->update([
                'status' => 'rejected'
            ]);
    }

    return response()->json(['success' => true]);
}

    /************************* END OF CLASS *************************/
}
