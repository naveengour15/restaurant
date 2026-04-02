<?php

namespace App\Repositories\Admin;

use App\Models\PosCart;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KitchenRepository implements KitchenRepositoryInterface
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        $today = now()->toDateString();

        $query = PosCart::with(['tenant', 'customer','cartItems' => function ($q) {
            $q->whereIn('status', ['inprogress', 'start']);
        }])->where('tenant_id', $tenantId)->whereDate('created_at', $today);

        // Optional polling filter: only return carts updated after the given timestamp
        $sinceInput = $request->input('since');
        if (!empty($sinceInput)) {
            try {
                $sinceAt = Carbon::parse($sinceInput);
                $query->where('updated_at', '>', $sinceAt);
            } catch (\Exception $e) {
                // Ignore invalid timestamps and return full results
            }
        }

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('order_type', 'like', "%{$search}%")
                    ->orWhere('table_no', 'like', "%{$search}%")
                    ->orWhere('order_id', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('cartItems', function ($itemQuery) use ($search) {
                        $itemQuery->where(function ($q) use ($search) {
                            $q->where('item_name', 'like', "%{$search}%")
                            ->orWhere('variation_name', 'like', "%{$search}%");
                        });
                    });
            });
        }

        // Order Type Filter
        $orderType = strtolower(trim((string) $request->input('order_type', '')));
        if ($orderType !== '') {
            $normalizedOrderType = match ($orderType) {
                'table', 'dine_in', 'dinein' => 'table',
                'take_away', 'takeaway', 'take away' => 'take away',
                'delivery' => 'delivery',
                default => $orderType,
            };

            $query->whereRaw('LOWER(order_type) = ?', [$normalizedOrderType]);
        }

        // Status Filter
        $status = strtolower((string) $request->input('status', ''));
        if ($status !== '') {
            $query->whereHas('cartItems', function ($itemQuery) use ($status) {
                if ($status === 'new' || $status === 'inprogress') {
                    $itemQuery->where('status', 'inprogress');
                } elseif ($status === 'in_kitchen' || $status === 'pending') {
                    $itemQuery->where(function ($q) {
                        $q->whereNull('status')->orWhere('status', 'pending');
                    });
                } else {
                    $itemQuery->where('status', $status);
                }
            });
        } else {
            $query->whereHas('cartItems', function ($itemQuery) {
                $itemQuery->where(function ($q) {
                    //$q->whereIn('status', ['inprogress', 'delayed', 'completed', 'pending'])
                    $q->whereIn('status', ['inprogress', 'start'])
                        ->orWhereNull('status');
                });
            });
        }

        // Sorting
        //$query->orderByDesc('created_at');
        //$query->orderByRaw("status = 'inprogress' DESC");
        $query->withCount([
            'cartItems as inprogress_count' => function ($q) {
                $q->where('status', 'inprogress');
            }
        ]);

        $query->orderByDesc('inprogress_count')
       ->orderByDesc('created_at');

        $data['filters'] = [
            'search' => $request->search,
            'customer_id' => $request->customer_id,
            'order_type' => $request->order_type,
            'status' => $request->status
        ];

        $summaryBase = PosCart::where('tenant_id', $tenantId)
            ->whereDate('created_at', $today);

        $data['last_updated_at'] = (clone $summaryBase)->max('updated_at');

        $data['summary'] = [
            'new' => (clone $summaryBase)->whereHas('cartItems', function ($q) {
                $q->where('status', 'inprogress');
            })->count(),
            'done' => (clone $summaryBase)->whereHas('cartItems', function ($q) {
                $q->where(function ($s) {
                    $s->whereNull('status')->orWhere('status', 'done');
                });
            })->count(),
            'start' => (clone $summaryBase)->whereHas('cartItems', function ($q) {
                $q->where('status', 'start');
            })->count(),
            'delayed' => (clone $summaryBase)->whereHas('cartItems', function ($q) {
                $q->where('status', 'delayed');
            })->count(),
            'completed' => (clone $summaryBase)->whereHas('cartItems', function ($q) {
                $q->where('status', 'completed');
            })->count(),
        ];

        $data['list'] = $query->get();

        return $data;
    }
    
    /**************************** END ****************************/ 
}
