<?php

namespace App\Repositories\Admin;
use App\Models\CrInventoryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class InventoryCategoryRepository implements InventoryCategoryRepositoryInterface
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

        $categories = CrInventoryCategory::where('tenant_id', $tenantId)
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

         
        $data['filter_categories'] =  CrInventoryCategory::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->get();

            return $data;
    }

    //  STORE
    public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        CrInventoryCategory::create([
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'status' => 'active',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        return [
            'status' => 'success',
            'msg' => 'Inventory Category Added Successfully'
        ];
    }

    //  EDIT
    public function edit($id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $category = CrInventoryCategory::where('tenant_id', $tenantId)->find($id);

        if (!$category) {
            return [
                'status' => 'error',
                'msg' => 'Category not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => $category
        ];
    }

    //  UPDATE
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $category = CrInventoryCategory::where('tenant_id', $tenantId)->find($id);

        if (!$category) {
            return [
                'status' => 'error',
                'msg' => 'Category not found'
            ];
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $category->update([
            'name' => $request->name,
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

        $category = CrInventoryCategory::where('tenant_id', $tenantId)->find($id);

        if (!$category) {
            return [
                'status' => 'error',
                'msg' => 'Category not found'
            ];
        }

        $category->delete();

        return [
            'status' => 'success',
            'msg' => 'Deleted Successfully'
        ];
    }

    //  STATUS UPDATE
    public function statusUpdate(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant->id ?? null;

        $category = CrInventoryCategory::where('tenant_id', $tenantId)->find($id);

        if (!$category) {
            return [
                'status' => 'error',
                'msg' => 'Category not found'
            ];
        }

        $category->status = ( $category->status == 'active') ? 'inactive' : 'active';
        $category->save();

        return [
            'status' => 'success',
            'msg' => 'Status Updated'
        ];
    }
   
    /**************************** END ****************************/ 
}
