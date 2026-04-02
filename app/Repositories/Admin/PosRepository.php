<?php

namespace App\Repositories\Admin;

use App\Models\CrRolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use App\Models\CrCategory;
use App\Models\CrItem;
use App\Models\CrTable;
use App\Models\CrCustomer;
use App\Models\PosOrder;
use App\Models\PosCart;
use App\Models\PosCartItemsDetail;

class PosRepository implements PosRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Base query
        $rolePermissions = CrRolePermission::with(['tenant','role'])
            ->where('tenant_id', $tenantId)
            ->get(); 

        $collection = collect($rolePermissions);
        $data['list'] = $collection->values();
        $data['rolePermissions'] = $rolePermissions;

        $data['categories'] = CrCategory::withCount(['items as items_count' => function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId)->whereNull('deleted_at');
            }])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('category_name', 'asc')
            ->get();

        $search = trim((string) $request->get('q', ''));
        $foodTypes = $request->input('food_type', []);
        if (!is_array($foodTypes)) {
            $foodTypes = [$foodTypes];
        }

        $itemsQuery = CrItem::with('category','variations')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active');

        if ($search !== '') {
            $itemsQuery->where('item_name', 'like', '%' . $search . '%');
        }

        if (!empty($foodTypes)) {
            $itemsQuery->whereIn('food_type', $foodTypes);
        }

        $data['items'] = $itemsQuery->orderBy('item_name', 'asc')->get();

        $data['customers'] = CrCustomer::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'mobile_number']);

        $data['tables'] = CrTable::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Available')
            ->orderBy('table_name', 'asc')
            ->get();


        $data['food_types'] = CrItem::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->select('food_type', DB::raw('COUNT(*) as total'))
            ->groupBy('food_type')
            ->orderBy('food_type')
            ->get();

        // $data['recent_orders'] = PosOrder::with('customer')
        //     ->where('tenant_id', $tenantId)
        //     ->orderByDesc('created_at')
        //     ->limit(12)
        //     ->get();

         $data['recent_orders'] = PosCart::with('subCarts','customer')
            ->where('tenant_id', $tenantId)
            ->orderByDesc('created_at')
            ->limit(12)
            ->get();

            

        $data['filters'] = [
            'q' => $search,
            'food_type' => $foodTypes,
        ];

        return $data;
    }
    
}
