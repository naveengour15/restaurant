<?php

namespace App\Repositories\Admin;

use App\Models\CrInventoryStock;
use App\Models\CrSupplier;
use App\Models\CrInventoryItem;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;

class InventoryStockRepository implements InventoryStockRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

     //  INDEX
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $authUser->tenant->id ?? null;

        $stock = CrInventoryStock::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();
        $suppliers = CrSupplier::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

            // echo"<pre>";print_r($suppliers);echo"</pre>";die;
        $inventoryItems = CrInventoryItem::where('tenant_id', $tenantId)
                    ->whereNull('deleted_at')
                    ->get();
        
        $collection = collect($stock);

        //  Search
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $collection = $collection->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->name), $search);
            });
        }

        if ($request->filled('name')) {
            $collection = $collection->where('name', $request->name);
        }

        //  Status Filter
        if ($request->filled('status')) {
            $collection = $collection->where('status', $request->status);
        }

        //  Sorting
        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $collection = $collection->sortByDesc('created_at');
        } elseif ($sort == 'oldest') {
            $collection = $collection->sortBy('created_at');
        } elseif ($sort == 'ascending') {
            $collection = $collection->sortBy('name');
        } elseif ($sort == 'descending') {
            $collection = $collection->sortByDesc('name');
        }

            $data['filters'] = [
            'search' => $request->search,
            'status' => $request->status,
            'name' => $request->name,
            'sort' => $sort,
        ];

         $data['sort_label'] = ucfirst($sort);
         $data['list'] = $collection->values();
         $data['suppliers'] = $suppliers;
         $data['inventoryItems'] = $inventoryItems;
         
        $data['filter_stock'] =  CrInventoryStock::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->get();

            return $data;
    }


     //  STORE
    public function store(Request $request)
    {

//    echo"<pre>";print_r($request->all());die;
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        // $validator = Validator::make($request->all(), [
        //     'name' => 'required|string|max:255'
        // ]);

        // if ($validator->fails()) {
        //     return [
        //         'status' => 'error',
        //         'msg' => implode(', ', $validator->errors()->all())
        //     ];
        // }


        CrInventoryStock::create([
            'tenant_id' => $tenantId,
            'purchase_id' => $request->purchase_id,
            'date' => $request->date,
            'purchase_id' => $request->purchase_id,
            'item_name' => $request->item_name,
            'supplier' => $request->supplier,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'total_cost' => $request->total_cost,
            'status' => 'active',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        return [
            'status' => 'success',
            'msg' => 'Inventory Stock Added Successfully'
        ];
    }


        //  STATUS UPDATE
    public function statusUpdate(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $stock = CrInventoryStock::where('tenant_id', $tenantId)->find($id);

        if (!$stock) {
            return [
                'status' => 'error',
                'msg' => 'Inventory Stock not found'
            ];
        }

       
        $stock->status = ( $stock->status == 'active') ? 'inactive' : 'active';
        $stock->save();

        return [
            'status' => 'success',
            'msg' => 'Status Updated'
        ];
    }

    /****************** END ****************/ 
}