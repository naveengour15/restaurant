<?php

namespace App\Repositories\Admin;

use App\Models\CrSupplier;
use App\Models\CrInventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SupplierRepository implements SupplierRepositoryInterface
{
      

    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $query = CrSupplier::with('items')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at');

        //  Name filter (FIXED)
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        //  Contact filter (NEW)
        if ($request->filled('contact_number')) {
            $query->where('contact_number', 'like', '%' . $request->contact_number . '%');
        }

        //  Address filter (NEW)
        if ($request->filled('address')) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }

        //  Item filter
        if ($request->filled('item_id')) {
            $query->whereHas('items', function ($q) use ($request) {
                $q->where('id', $request->item_id);
            });
        }

        //  Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        //  Sorting
        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $query->orderByDesc('created_at');
        } elseif ($sort == 'oldest') {
            $query->orderBy('created_at');
        } elseif ($sort == 'ascending') {
            $query->orderBy('name');
        } elseif ($sort == 'descending') {
            $query->orderByDesc('name');
        }

        $data['list'] = $query->get();

        //  IMPORTANT (filters return back to blade)
        $data['filters'] = [
            'name' => $request->name,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            'status' => $request->status,
            'item_id' => $request->item_id,
            'sort' => $sort
        ];

        $data['sort_label'] = ucfirst($sort);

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
    // public function edit($id)
    // {
    //     $tenantId = Auth::user()->tenant->id ?? null;

    //     $supplier = CrSupplier::where('tenant_id', $tenantId)->find($id);

    //     if (!$supplier) {
    //         return [
    //             'status' => 'error',
    //             'msg' => 'Supplier not found'
    //         ];
    //     }

    //     return [
    //         'status' => 'success',
    //       'data' => [
    //     'id' => $supplier->id,
    //     'name' => $supplier->name,
    //     'contact_number' => $supplier->contact_number,
    //     'address' => $supplier->address,
    //     'items_supplied' => $supplier->items->pluck('id') // 🔥 IMPORTANT
    //   ]
    //     ];
    // }

    public function edit($id)
{
    $tenantId = Auth::user()->tenant->id ?? null;

    $supplier = CrSupplier::with('items')
        ->where('tenant_id', $tenantId)
        ->find($id);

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