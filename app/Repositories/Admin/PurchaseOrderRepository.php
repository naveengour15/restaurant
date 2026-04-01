<?php

namespace App\Repositories\Admin;

use App\Models\CrStaff;
use App\Models\CrRole;

use App\Models\CrSupplier;
use App\Models\CrPurchaseOrder;
use App\Models\CrPurchaseOrderItem;
use App\Models\CrInventoryCategory;
use App\Models\CrInventoryItem;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PurchaseOrderRepository implements PurchaseOrderRepositoryInterface
{
    

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $list = CrPurchaseOrder::with('items', 'supplier')
            ->where('tenant_id', $tenantId)->get();


        return [
            'list' => $list,
            'filters' => $filters,
            'sort_label' => ucfirst($sort),
        ];
    }

    public function getSuppliers(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        return CrSupplier::where('tenant_id', $tenantId)
        ->orderBy('name', 'asc')
        ->get();

    }

    /*********************** END ***********************/ 
}