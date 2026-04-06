<?php

namespace App\Repositories\Admin;
use App\Models\PosOrder;
use App\Models\CrCategory;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $list->transform(function ($order) {

            $discount = $order->transactions->sum('discount');

            if ($discount > 0) {
                $order->display_amount = $order->subtotal; // before discount
            } else {
                $order->display_amount = $order->total; // no discount
            }

            return $order;
        });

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

    public function orderReport(Request $request)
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

        if ($request->filled('customer')) {
            $query->where('customer_name', $request->customer);
        }

        if ($request->filled('payment_method')) {
            $query->whereHas('transactions', function ($q) use ($request) {
                $q->whereIn('payment_method', (array)$request->payment_method);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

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

       
        $list->transform(function ($order) {

                $discount = $order->transactions->sum('discount');

                if ($discount > 0) {
                    $order->display_amount = $order->subtotal; // before discount
                    $order->discount_amount = $discount;
                    $order->final_amount = $order->total - $discount;
                } else {
                    $order->display_amount = $order->total;
                    $order->discount_amount = 0;
                    $order->final_amount = $order->total;
                }

                return $order;
        });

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
    
    public function salesReport(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $query = PosOrder::with(['itemsDetails.category.main_category','transactions', 'orderItems'])
            ->where('tenant_id', $tenantId);

        // Date filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay();
            $end   = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay();
        } else {
            $start = Carbon::today()->startOfDay();
            $end   = Carbon::today()->endOfDay();
        }

        $query->whereBetween('created_at', [$start, $end]);

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('itemsDetails.category', function ($q) use ($request) {
                $q->where('category_name', $request->category);
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }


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
                $query->orderBy('id', 'asc');
                break;
            case 'descending':
                $query->orderBy('id', 'desc');
                break;
        }

        $orders = $query->get();

       
        $categoryOrderCounts = $orders->groupBy(function ($order) {
            return $order->itemsDetails
                ->pluck('category.category_name')
                ->first(); // first category in the order
        })->map->count();

        $categories = CrCategory::select('id', 'category_name')->get();

        // Map orders for table
        $list = $orders->map(function ($order) use ($categoryOrderCounts) {

            $mainCategories = $order->orderItems
                ->map(function ($item) {
                    //return optional($item->item->category->main_category)->name;
                    return data_get($item, 'item.category.main_category.name');
                })
                ->filter()
                ->unique()
                ->implode(', ');

            $categories = $order->orderItems
                ->pluck('item_name')
                ->filter()
                ->unique()
                ->implode(', ');
                
            $itemsSold = $order->orderItems->sum('item_qty');

            $grandTotal = $order->total - $order->transactions->sum('discount');

            
            $totalOrdersForCategory = $categoryOrderCounts[$order->itemsDetails->pluck('category.category_name')->first()] ?? 0;

            return [
                'date' => $order->created_at,
                'main_category' => $mainCategories,
                'category' => $categories,
                'items_sold' => $itemsSold,
                'total_orders' => $totalOrdersForCategory,
                'grand_total' => $grandTotal,
                'status' => $order->status,
            ];
        });

        return [
            'list' => $list,
            'sort_label' => ucfirst($sort),
        ];
    }
    
    
    public function customerReport(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $query = PosOrder::with(['orderItems', 'transactions', 'customer'])
            ->where('tenant_id', $tenantId);

        // Filters
        if ($request->filled('customer')) {
            $query->where('customer_name', $request->customer);
        }

        // Date filter (defaults to today)
        $start = $request->filled('start_date') 
                    ? Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay() 
                    : Carbon::today()->startOfDay();
        $end = $request->filled('end_date') 
                    ? Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay() 
                    : Carbon::today()->endOfDay();
        
        $query->whereBetween('order_date', [$start, $end]);

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'newest':
                $query->orderBy('order_date', 'desc'); break;
            case 'oldest':
                $query->orderBy('order_date', 'asc'); break;
            case 'ascending':
                $query->orderBy('customer_name', 'asc'); break;
            case 'descending':
                $query->orderBy('customer_name', 'desc'); break;
            default:
                $query->orderBy('order_date', 'desc'); break;
        }

        $orders = $query->get();

        $grouped = $orders->groupBy(fn($order) => optional($order->customer)->id ?? 'unknown');

        $report = [];
        foreach ($grouped as $customerId => $orderList) {
            $customerName = $orderList->first()->customer_name ?? '-';
            $report[] = [
                'customer_id' => $customerId,
                'customer_name' => $customerName,
                'total_orders' => $orderList->count(),
                'items_sold' => $orderList->sum(fn($order) => $order->orderItems->sum('item_qty')),
                'grand_total' => $orderList->sum(fn($order) => $order->total - $order->transactions->sum('discount')),
                'order_dates' => $orderList->pluck('order_date')
                                    ->map(fn($d) => Carbon::parse($d)->format('d-m-Y'))
                                    ->unique()
                                    ->join(', '),
            ];
        }
        
        return [
            'list' => $report,
            'filters' => [
                'customer' => $request->customer ?? null,
                'status' => $request->status ?? null,
                'start_date' => $request->start_date ?? Carbon::today()->format('Y-m-d'),
                'end_date' => $request->end_date ?? Carbon::today()->format('Y-m-d'),
                'sort' => $sort,
            ],
            'sort_label' => ucfirst($sort),
        ];
    }
    
    public function auditReport(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
            
        return ActionLog::with('role')
                        ->where('tenant_id', $tenantId)
                        ->orderBy('created_at', 'desc')
                        ->get();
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
            ->pluck('payment_method', 'payment_method') 
            ->unique();
    }

    public function getCategories()
    {
        $tenantId = optional(Auth::user()->tenant)->id;

        return CrCategory::where('tenant_id', $tenantId)
            ->pluck('category_name', 'category_name')
            ->unique();
    }
       

    public function tableReport(Request $request)
    {

        // echo"<pre>";print_r($request->all());die; 
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $query = PosOrder::with(['orderItems', 'transactions', 'customer'])
            ->where('tenant_id', $tenantId)->get();

        // Filters
        if ($request->filled('table')) {
            $query->where('table_name', $request->table);
        }

        // Date filter (defaults to today)
        $start = $request->filled('start_date') 
                    ? Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay() 
                    : Carbon::today()->startOfDay();
        $end = $request->filled('end_date') 
                    ? Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay() 
                    : Carbon::today()->endOfDay();
        
        $query->whereBetween('order_date', [$start, $end]);

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'newest':
                $query->orderBy('order_date', 'desc'); break;
            case 'oldest':
                $query->orderBy('order_date', 'asc'); break;
            case 'ascending':
                $query->orderBy('table_name', 'asc'); break;
            case 'descending':
                $query->orderBy('table_name', 'desc'); break;
            default:
                $query->orderBy('order_date', 'desc'); break;
        }

        $orders = $query->get();

        $grouped = $orders->groupBy(fn($order) => optional($order->customer)->id ?? 'unknown');

        $report = [];
        foreach ($grouped as $customerId => $orderList) {
            $tableName = $orderList->first()->table_name ?? '-';
            $report[] = [
                'customer_id' => $customerId,
                'table_name' => $tableName,
                'total_orders' => $orderList->count(),
                'items_sold' => $orderList->sum(fn($order) => $order->orderItems->sum('item_qty')),
                'grand_total' => $orderList->sum(fn($order) => $order->total - $order->transactions->sum('discount')),
                'order_dates' => $orderList->pluck('order_date')
                                    ->map(fn($d) => Carbon::parse($d)->format('d-m-Y'))
                                    ->unique()
                                    ->join(', '),
            ];
        }
        
        return [
            'list' => $report,
            'filters' => [
                'table' => $request->table ?? null,
                'status' => $request->status ?? null,
                'start_date' => $request->start_date ?? Carbon::today()->format('Y-m-d'),
                'end_date' => $request->end_date ?? Carbon::today()->format('Y-m-d'),
                'sort' => $sort,
            ],
            'sort_label' => ucfirst($sort),
        ];
    }
    /**************************** END ****************************/ 
}
