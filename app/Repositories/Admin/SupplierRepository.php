<?php

namespace App\Repositories\Admin;

use App\Models\CrSupplier;
use App\Models\CrInventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SupplierRepository implements SupplierRepositoryInterface
{
        // INDEX
        public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $suppliers = CrSupplier::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

        $collection = collect($suppliers);

        //  Search
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $collection = $collection->filter(function ($supplier) use ($search) {
                return str_contains(strtolower($supplier->name), $search);
            });
        }

        //  Name Filter
        if ($request->filled('name')) {
            $collection = $collection->where('name', $request->name);
        }

        //  Contact Filter
        if ($request->filled('contact_number')) {
            $collection = $collection->where('contact_number', $request->contact_number);
        }

        // Items Supplied Filter (optional - JSON search)
        if ($request->filled('item_id')) {
            $collection = $collection->filter(function ($supplier) use ($request) {
                return is_array($supplier->items_supplied) && in_array($request->item_id, $supplier->items_supplied);
            });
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

        // Filters data
        $data['filters'] = [
            'search' => $request->search,
            'name' => $request->name,
            'contact_number' => $request->contact_number,
            'status' => $request->status,
            'item_id' => $request->item_id,
            'sort' => $sort
        ];

        $data['sort_label'] = ucfirst($sort);
        $data['list'] = $collection->values();

        // Items dropdown (for filter + form)
        $data['items'] = CrInventoryItem::where('tenant_id', $tenantId)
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
            'name' => 'required|string|max:255',
            'contact_number' => 'nullable|digits:10',
     
            'address' => 'nullable|string',
            // 'items_supplied' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $supplier = CrSupplier::create([
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            // 'items_supplied' => $request->items_supplied ?? [],
            'status' => 'active',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);


        if ($request->items_supplied) {
            $supplier->items()->sync($request->items_supplied);
        }

        return [
            'status' => 'success',
            'msg' => 'Supplier Added Successfully'
        ];
    }

    // EDIT
    public function edit($id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $supplier = CrSupplier::where('tenant_id', $tenantId)->find($id);

        if (!$supplier) {
            return [
                'status' => 'error',
                'msg' => 'Supplier not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => $supplier
        ];
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $supplier = CrSupplier::where('tenant_id', $tenantId)->find($id);

        if (!$supplier) {
            return [
                'status' => 'error',
                'msg' => 'Supplier not found'
            ];
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            // 'items_supplied' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $supplier->update([
            'name' => $request->name,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            // 'items_supplied' => $request->items_supplied ?? [],
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        $supplier->items()->sync($request->items_supplied ?? []);

        return [
            'status' => 'success',
            'msg' => 'Updated Successfully'
        ];
    }

    // DELETE
    public function destroy(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $supplier = CrSupplier::where('tenant_id', $tenantId)->find($id);

        if (!$supplier) {
            return [
                'status' => 'error',
                'msg' => 'Supplier not found'
            ];
        }

        $supplier->delete();

        return [
            'status' => 'success',
            'msg' => 'Deleted Successfully'
        ];
    }

    // STATUS UPDATE
    public function statusUpdate(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $supplier = CrSupplier::where('tenant_id', $tenantId)->find($id);

        if (!$supplier) {
            return [
                'status' => 'error',
                'msg' => 'Supplier not found'
            ];
        }

        $supplier->status = ($supplier->status == 'active') ? 'inactive' : 'active';
        $supplier->save();

        return [
            'status' => 'success',
            'msg' => 'Status Updated'
        ];
    }
}