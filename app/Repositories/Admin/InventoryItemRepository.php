<?php

namespace App\Repositories\Admin;
use App\Models\CrInventoryItem;
use App\Models\CrInventoryCategory;
use App\Models\CrSupplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class InventoryItemRepository implements InventoryItemRepositoryInterface
{
    //  INDEX
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $items = CrInventoryItem::with('category')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

        $collection = collect($items);

        //  Search
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $collection = $collection->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->item_name), $search);
            });
        }

        //  Name Filter
        if ($request->filled('name')) {
            $collection = $collection->where('item_name', $request->name);
        }

        // Category filter
        if ($request->filled('category_id')) {
            $collection = $collection->where('category_id', $request->category_id);
        }

        if ($request->filled('unit')) {
            $collection = $collection->where('unit', $request->unit);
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
            $collection = $collection->sortBy('item_name');
        } elseif ($sort == 'descending') {
            $collection = $collection->sortByDesc('item_name');
        }

        $data['filters'] = [
            'search' => $request->search,
            'status' => $request->status,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit' => $request->unit,
            'sort' => $sort
        ];

      
        $data['sort_label'] = ucfirst($sort);
        $data['list'] = $collection->values();

        $data['suppliers'] = CrSupplier::where('tenant_id', $tenantId)
        ->whereNull('deleted_at')
        ->where('status', 'active')
        ->get();

        //  Category filter dropdown
        $data['filter_categories'] = CrInventoryCategory::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->get();

        return $data;
    }

    // STORE
    public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $validator = Validator::make($request->all(), [
            'item_name' => 'required|string|max:255',
            'category_id' => 'required',
            'unit' => 'required',
            'cost_price' => 'required|numeric',
             'selling_price' => 'nullable|numeric',
            'minimum_stock_level' => 'nullable|integer',
            'current_stock' => 'nullable|integer',
            'supplier_id' => 'nullable|exists:cr_suppliers,id',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        CrInventoryItem::create([
            'tenant_id' => $tenantId,
            'category_id' => $request->category_id,
            'item_name' => $request->item_name,
            'unit' => $request->unit,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'minimum_stock_level' => $request->minimum_stock_level,
            'current_stock' => $request->current_stock,
            'supplier_id' => $request->supplier_id,
            'status' => 'active',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        return [
            'status' => 'success',
            'msg' => 'Inventory Item Added Successfully'
        ];
    }

    //  EDIT
    public function edit($id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $item = CrInventoryItem::where('tenant_id', $tenantId)->find($id);

        if (!$item) {
            return [
                'status' => 'error',
                'msg' => 'Item not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => $item
        ];
    }

    //  UPDATE
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $item = CrInventoryItem::where('tenant_id', $tenantId)->find($id);

        if (!$item) {
            return [
                'status' => 'error',
                'msg' => 'Item not found'
            ];
        }

        $validator = Validator::make($request->all(), [
            'item_name' => 'required|string|max:255',
             'category_id' => 'required',
            'unit' => 'required',
            'cost_price' => 'required|numeric',
            'selling_price' => 'nullable|numeric',
            'minimum_stock_level' => 'nullable|integer',
            'current_stock' => 'nullable|integer',
            'supplier_id' => 'nullable|exists:cr_suppliers,id',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $item->update([
            'item_name' => $request->item_name,
            'category_id' => $request->category_id,
            'unit' => $request->unit,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'minimum_stock_level' => $request->minimum_stock_level,
            'current_stock' => $request->current_stock,
            'supplier_id' => $request->supplier_id,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        return [
            'status' => 'success',
            'msg' => 'Updated Successfully'
        ];
    }

    //  DELETE
    public function destroy(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $item = CrInventoryItem::where('tenant_id', $tenantId)->find($id);

        if (!$item) {
            return [
                'status' => 'error',
                'msg' => 'Item not found'
            ];
        }

        $item->delete();

        return [
            'status' => 'success',
            'msg' => 'Deleted Successfully'
        ];
    }

    //  STATUS UPDATE (AJAX)
    public function statusUpdate(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $item = CrInventoryItem::where('tenant_id', $tenantId)->find($id);

        if (!$item) {
            return [
                'status' => 'error',
                'msg' => 'Item not found'
            ];
        }

        $item->status = ($item->status == 'active') ? 'inactive' : 'active';
        $item->save();

        return [
            'status' => 'success',
            'msg' => 'Status Updated'
        ];
    }

    /**************************** END ****************************/ 
}