<?php

namespace App\Repositories\Admin;

use App\Models\CrInventoryStock;
use App\Models\CrSupplier;
use App\Models\CrInventoryItem;
use App\Models\Unit;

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

        $stock = CrInventoryStock::with(['usedUnit'])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

        $suppliers = CrSupplier::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

            
        $inventoryItems = CrInventoryItem::where('tenant_id', $tenantId)
                    ->whereNull('deleted_at')
                    ->get();
        
        $collection = collect($stock);
       
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $collection = $collection->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->item_name), $search);
            });
        }

        if ($request->filled('item_id')) {
            $collection = $collection->where('item_id', $request->item_id);
        }

        if ($request->filled('used_unit_id')) {
            $collection = $collection->where('used_unit_id', $request->used_unit_id);
        }

        //  Status Filter
        if ($request->filled('status')) {
            $collection = $collection->where('status', $request->status);
        }

         if ($request->filled('used_for')) {
            $collection = $collection->where('used_for', $request->used_for);
        }
        //  Sorting
        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $collection = $collection->sortByDesc('created_at');
        } elseif ($sort == 'oldest') {
            $collection = $collection->sortBy('created_at');
        } elseif ($sort == 'ascending') {
            $collection = $collection->sortBy('item_id');
        } elseif ($sort == 'descending') {
            $collection = $collection->sortByDesc('item_id');
        }

        $data['filters'] = [
            'search' => $request->search,
            'status' => $request->status,
            'item_id' => $request->item_id,
            'used_unit_id' => $request->used_unit_id, 
            'used_for' => $request->used_for, 
            'sort' => $sort,
        ];

         $data['sort_label'] = ucfirst($sort);
         $data['list'] = $collection->values();
         $data['suppliers'] = $suppliers;
         $data['inventoryItems'] = $inventoryItems;
        
         $data['filter_inventoryItems'] =  CrInventoryItem::get();
      

            $data['stock'] = CrInventoryStock::with(['supplier', 'item'])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

            

           $data['units'] = Unit::select('id', 'name')->get();
                     

            return $data;
    }


     //  STORE
     public function store(Request $request)
    {
       
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;


        CrInventoryStock::create([
            'tenant_id' => $tenantId,
            'purchase_id' => $request->purchase_id,
            'date' => $request->date,
            'supplier_id' => $request->supplier_id, // updated
            'item_id' => $request->item_id,         // updated
            'unit_id' => $request->unit_id,         // updated
            'quantity' => $request->quantity,
            'price' => $request->price,
            'total_cost' => $request->total_cost,
            'status' => 'in',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        return [
            'status' => 'success',
            'msg' => 'Inventory Stock Added Successfully'
        ];
    }



     public function outStockindex(Request $request)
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

            $stock = CrInventoryStock::with(['supplier', 'item'])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

            return $data;
    }


      public function outStockstore(Request $request)
    {
     
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;


        CrInventoryStock::create([
            'tenant_id' => $tenantId,
            'date' => $request->date,
            'quantity_used' => $request->quantity_used, // updated
            'item_id' => $request->item_id,         // updated
            'used_for' => $request->used_for,
            'used_unit_id' => $request->used_unit_id,
            'status' => 'out',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        return [
            'status' => 'success',
            'msg' => 'Inventory Stock Added Successfully'
        ];
    }

     public function statusUpdate(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $stock = CrInventoryStock::where('tenant_id', $tenantId)->find($id);

        if (!$stock) {
            return [
                'status' => 'error',
                'msg' => 'stock not found'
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