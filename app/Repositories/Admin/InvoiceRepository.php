<?php

namespace App\Repositories\Admin;

use App\Models\PosOrder;
use App\Models\CrCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Laravel\Facades\Image;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $query = PosOrder::with(['tenant', 'customer'])
            ->where('tenant_id', $tenantId);

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('order_type', 'like', '%' . $search . '%')
                    ->orWhere('table_name', 'like', '%' . $search . '%')
                    ->orWhere('room_name', 'like', '%' . $search . '%');
            });
        }

        // Customer Filter
        if ($request->filled('customer_id')) {
            $query->where('customer_id', (int) $request->customer_id);
        }

        // Order Type Filter
        if ($request->filled('order_type')) {
            $types = $request->order_type;
            $types = is_array($types) ? $types : [$types];
            $types = array_values(array_filter(array_map('trim', $types)));
            if (!empty($types)) {
                $query->whereIn('order_type', $types);
            }
        }

        // Date Range Filter
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('order_date', [
                $request->date_from,
                $request->date_to
            ]);
        }

        // Status Filter
        if ($request->filled('status') && in_array($request->status, ['Pending', 'Paid', 'UnPaid', 'Unpaid'])) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        

        if ($sort == 'newest') {
            $query->orderByDesc('created_at');
        } elseif ($sort == 'oldest') {
            $query->orderBy('created_at');
        } elseif ($sort == 'ascending') {
            $query->orderBy('token_no');
        } elseif ($sort == 'descending') {
            $query->orderByDesc('token_no');
        }

        $data['filters'] = [
            'search' => $request->search,
            'customer_id' => $request->customer_id,
            'order_type' => $request->order_type,
            'status' => $request->status,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
            'sort' => $sort,
        ];

        $sortLabels = [
            'newest' => 'Newest',
            'oldest' => 'Oldest',
            'ascending' => 'Ascending',
            'descending' => 'Descending',
        ];
        $data['sort_label'] = $sortLabels[$sort] ?? 'Newest';

        $data['list'] = $query->get();
        $data['orders'] = $data['list'];
        $data['customers'] = CrCustomer::where('tenant_id', $tenantId)->orderBy('name')->get();
        $data['order_types'] = PosOrder::where('tenant_id', $tenantId)
            ->whereNotNull('order_type')
            ->distinct()
            ->orderBy('order_type')
            ->pluck('order_type')
            ->values();

        return $data;
    }

    public function details(int $id)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $order = PosOrder::with(['tenant', 'customer', 'items','orderItems'])
            ->where('tenant_id', $tenantId)
            ->findOrFail($id);

        $items = $order->items ?? collect();

        $data = [
            'order' => $order,
            'items' => $items,
            'tenant' => $tenant,
        ];

        return $data;
    }

    
}
