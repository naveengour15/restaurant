<?php

namespace App\Repositories\Admin;

use App\Models\PosOrder;
use App\Models\PosOrderItemDetail;
use App\Models\OrderTransaction;
use App\Models\CrStaff;
use App\Models\CrRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Laravel\Facades\Image;
use Carbon\Carbon;

class ReportRepository implements ReportRepositoryInterface
{
    

 public function index(Request $request)
{
    $authUser = Auth::user();
    $tenantId = optional($authUser->tenant)->id;

    $query = PosOrder::with(['transactions', 'orderItems'])
        ->where('tenant_id', $tenantId);

        if ($request->filled('start_date') && $request->filled('end_date')) {
        $start = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay();
        $end   = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay();
        $query->whereBetween('order_date', [$start, $end]);
        }

    // Customer filter
    if ($request->filled('customer')) {
        $query->where('customer_name', $request->customer);
    }

    // Payment method filter
    if ($request->filled('payment_method')) {
        $query->whereHas('transactions', function ($q) use ($request) {
            $q->whereIn('payment_method', (array)$request->payment_method);
        });
    }

    // Sorting
    $sort = $request->get('sort', 'newest');
    if (!in_array($sort, ['newest', 'oldest', 'ascending', 'descending'])) {
        $sort = 'newest';
    }

    switch ($sort) {
        case 'newest':
            $query->orderBy('order_date', 'desc');
            break;
        case 'oldest':
            $query->orderBy('order_date', 'asc');
            break;
        case 'ascending':
            $query->orderBy('customer_name', 'asc');
            break;
        case 'descending':
            $query->orderBy('customer_name', 'desc');
            break;
    }

    $list = $query->get();

    $filters = [
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'customer' => $request->customer,
        'payment_method' => $request->payment_method,
        'sort' => $sort,
    ];

    return [
        'list' => $list,
        'filters' => $filters,
        'sort_label' => ucfirst($sort),
    ];
}
    
    public function getCustomers()
    {
        $tenantId = optional(Auth::user()->tenant)->id;

        return PosOrder::where('tenant_id', $tenantId)
            ->pluck('customer_name', 'customer_name')
            ->unique();
    }

      public function getPaymentMethods()
    {
        $tenantId = optional(Auth::user()->tenant)->id;

        return \App\Models\OrderTransaction::whereHas('posOrder', function($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })
            ->pluck('payment_method', 'payment_method') // key and value are same
            ->unique();
    }

    
}
