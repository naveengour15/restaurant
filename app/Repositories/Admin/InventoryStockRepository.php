<?php

namespace App\Repositories\Admin;

use App\Models\CrInventoryStockIn;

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

        $categories = CrInventoryStockIn::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->get();

        $collection = collect($categories);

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
            'sort' => $sort
        ];

         $data['sort_label'] = ucfirst($sort);
         $data['list'] = $collection->values();

         
        $data['filter_categories'] =  CrInventoryStockIn::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->get();

            return $data;
    }

    /****************** END ****************/ 
}