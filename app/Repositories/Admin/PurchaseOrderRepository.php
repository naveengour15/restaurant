<?php

namespace App\Repositories\Admin;

use App\Models\CrPurchaseOrder;
use App\Models\CrPurchaseOrderItem;
use App\Models\CrSupplier;
use App\Models\CrInventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PurchaseOrderRepository implements PurchaseOrderRepositoryInterface
{
    // INDEX
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $query = CrPurchaseOrder::with('supplier')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at');

        // Supplier filter
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date filter
        if ($request->filled('order_date')) {
            $query->whereDate('order_date', $request->order_date);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $query->orderByDesc('created_at');
        } elseif ($sort == 'oldest') {
            $query->orderBy('created_at');
        } elseif ($sort == 'ascending') {
            $query->orderBy('id');
        } elseif ($sort == 'descending') {
            $query->orderByDesc('id');
        }

        $data['list'] = $query->get();

        // Filters return
        $data['filters'] = [
            'supplier_id' => $request->supplier_id,
            'status' => $request->status,
            'order_date' => $request->order_date,
            'sort' => $sort
        ];

        $data['sort_label'] = ucfirst($sort);

        // Dropdown data
        $data['suppliers'] = CrSupplier::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->get();

        $data['inventoryItems'] = CrInventoryItem::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->get();

        return $data;
    }

    // STORE
    // public function store(Request $request)
    // {
    //     $authUser = Auth::user();
    //     $tenantId = $authUser->tenant->id ?? null;

    //     $validator = Validator::make($request->all(), [
    //         'supplier_id' => 'required',
    //         'order_date' => 'required|date',
    //         'items' => 'required|array'
    //     ]);

    //     if ($validator->fails()) {
    //         return [
    //             'status' => 'error',
    //             'msg' => implode(', ', $validator->errors()->all())
    //         ];
    //     }

    //     $po = CrPurchaseOrder::create([
    //         'tenant_id' => $tenantId,
    //         'supplier_id' => $request->supplier_id,
    //         'order_date' => $request->order_date,
    //         'status' => 'pending',
    //         'updated_by_id' => $authUser->id,
    //         'updated_by_name' => $authUser->name,
    //         'updated_by_role_id' => $authUser->updated_by_role_id
    //     ]);

    //     $subTotal = 0;

    //     foreach ($request->items as $item) {

    //         $total = $item['price'] * $item['qty'];

    //         CrPurchaseOrderItem::create([
    //             'tenant_id' => $tenantId,
    //             'purchase_order_id' => $po->id,
    //             'item_id' => $item['item_id'],
    //             'price' => $item['price'],
    //             'quantity' => $item['qty'],
    //             'total_price' => $total,
    //              'updated_by_id' => $authUser->id,
    //             'updated_by_name' => $authUser->name,
    //             'updated_by_role_id' => $authUser->updated_by_role_id
    //         ]);

    //         $subTotal += $total;
    //     }

    //     $po->update([
    //         'sub_total_amount' => $subTotal,
    //         'total_amount' => $subTotal
    //     ]);

    //     return [
    //         'status' => 'success',
    //         'msg' => 'Purchase Order Created Successfully'
    //     ];
    // }

        public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required',
            'order_date' => 'required|date',
            'items' => 'required|array'
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        // CREATE PO FIRST
        $po = CrPurchaseOrder::create([
            'tenant_id' => $tenantId,
            'supplier_id' => $request->supplier_id,
            'order_date' => $request->order_date,
            'status' => 'pending',
            'tax' => $request->tax ?? 0,
            'delivery_charges' => $request->delivery_charges ?? 0,
            'other_charges' => $request->other_charges ?? 0,
            'paid_amount' => $request->paid_amount ?? 0,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        $subTotal = 0;

        foreach ($request->items as $item) {

            $total = $item['price'] * $item['qty'];

            CrPurchaseOrderItem::create([
                'tenant_id' => $tenantId,
                'purchase_order_id' => $po->id,
                'item_id' => $item['item_id'],
                'price' => $item['price'],
                'quantity' => $item['qty'],
                'total_price' => $total,
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id
            ]);

            $subTotal += $total;
        }

        // Charges
        $tax = $request->tax ?? 0;
        $delivery = $request->delivery_charges ?? 0;
        $other = $request->other_charges ?? 0;
        $paid = $request->paid_amount ?? 0;

        // Final Total
        $finalTotal = $subTotal + $tax + $delivery + $other;

        // Due Amount
        $finalTotal  = $finalTotal - $paid;

        // UPDATE PO
        $po->update([
            'sub_total_amount' => $subTotal,
            'total_amount' => $finalTotal,
            'paid_amount' => $paid,
            
        ]);

        return [
            'status' => 'success',
            'msg' => 'Purchase Order Created Successfully'
        ];
    }

 
    // EDIT
        public function edit($id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $po = CrPurchaseOrder::with('items')
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$po) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Purchase Order not found'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $po
        ]);
    }




    
    // UPDATE
    // public function update(Request $request, $id)
    // {
    //     $authUser = Auth::user();
    //     $tenantId = $authUser->tenant->id ?? null;

    //     $po = CrPurchaseOrder::where('tenant_id', $tenantId)->find($id);

    //     if (!$po) {
    //         return [
    //             'status' => 'error',
    //             'msg' => 'Purchase Order not found'
    //         ];
    //     }

    //     $po->update([
    //         'supplier_id' => $request->supplier_id,
    //         'order_date' => $request->order_date,
    //         'updated_by_id' => $authUser->id,
    //         'updated_by_name' => $authUser->name
    //     ]);

    //     // delete old items
    //     CrPurchaseOrderItem::where('purchase_order_id', $id)->delete();

    //     $subTotal = 0;

    //     foreach ($request->items as $item) {

    //         $total = $item['price'] * $item['qty'];

    //         CrPurchaseOrderItem::create([
    //             'tenant_id' => $tenantId,
    //             'purchase_order_id' => $po->id,
    //             'item_id' => $item['item_id'],
    //             'price' => $item['price'],
    //             'quantity' => $item['qty'],
    //             'total_price' => $total
    //         ]);

    //         $subTotal += $total;
    //     }

    //     $po->update([
    //         'sub_total_amount' => $subTotal,
    //         'total_amount' => $subTotal
    //     ]);

    //     return [
    //         'status' => 'success',
    //         'msg' => 'Updated Successfully'
    //     ];
    // }

        public function update(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $po = CrPurchaseOrder::where('tenant_id', $tenantId)->find($id);

        if (!$po) {
            return [
                'status' => 'error',
                'msg' => 'Purchase Order not found'
            ];
        }

        // Update main PO
        $po->update([
            'supplier_id' => $request->supplier_id,
            'order_date' => $request->order_date,
            'tax' => $request->tax ?? 0,
            'delivery_charges' => $request->delivery_charges ?? 0,
            'other_charges' => $request->other_charges ?? 0,
            'paid_amount' => $request->paid_amount ?? 0,
        'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        // Delete old items
        CrPurchaseOrderItem::where('purchase_order_id', $po->id)->delete();

        $subTotal = 0;

        foreach ($request->items as $item) {

            $total = $item['price'] * $item['qty'];

            CrPurchaseOrderItem::create([
                'tenant_id' => $tenantId,
                'purchase_order_id' => $po->id,
                'item_id' => $item['item_id'],
                'price' => $item['price'],
                'quantity' => $item['qty'],
                'total_price' => $total,
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id
            ]);

            $subTotal += $total;
        }

        $tax = $request->tax ?? 0;
        $delivery = $request->delivery_charges ?? 0;
        $other = $request->other_charges ?? 0;
        $paid = $request->paid_amount ?? 0;

        $finalTotal = $subTotal + $tax + $delivery + $other;
        $finalTotal= $finalTotal - $paid;

        $po->update([
            'sub_total_amount' => $subTotal,
            'total_amount' => $finalTotal,
            'paid_amount' => $paid
        ]);

        return [
            'status' => 'success',
            'msg' => 'Purchase Order Updated Successfully'
        ];
    }

    // DELETE
    public function destroy(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $po = CrPurchaseOrder::where('tenant_id', $tenantId)->find($id);

        if (!$po) {
            return [
                'status' => 'error',
                'msg' => 'Purchase Order not found'
            ];
        }

        $po->delete();

        return [
            'status' => 'success',
            'msg' => 'Deleted Successfully'
        ];
    }

    // STATUS UPDATE
    public function statusUpdate(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $po = CrPurchaseOrder::where('tenant_id', $tenantId)->find($id);

        if (!$po) {
            return [
                'status' => 'error',
                'msg' => 'Purchase Order not found'
            ];
        }

        $po->status = $request->status;
        $po->save();

        return [
            'status' => 'success',
            'msg' => 'Status Updated'
        ];
    }
}