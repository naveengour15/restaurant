<?php

namespace App\Repositories\Admin;

use App\Models\CrItem;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Auth;

class SubCategoryRepository implements SubCategoryRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index($request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        $query = SubCategory::where('tenant_id', $tenantId)->whereNull('deleted_at');

        if ($request->filled('sub_category_name')) {
            $query->where('sub_category_name', $request->sub_category_name);
        }

        if ($request->filled('status') && in_array($request->status, ['Active','InActive'])) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort == 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort == 'ascending') {
            $query->orderBy('sub_category_name', 'asc');
        } elseif ($sort == 'descending') {
            $query->orderBy('sub_category_name', 'desc');
        }

        $data['filters'] = [
            'sub_category_name' => $request->sub_category_name,
            'status' => $request->status,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);
        $data['list'] = $query->get();

        return $data;
    }

    public function store($request)
    {
        $validator = Validator::make($request->all(), [
            'sub_category_name' => 'required'
        ]);

        if ($validator->fails()) {

            $valErrors = '';

            foreach ($validator->messages()->getMessages() as $messages) {
                foreach ($messages as $message) {
                    $valErrors .= $message . ', ';
                }
            }

            return [
                'status' => 'error',
                'msg' => rtrim($valErrors, ', ')
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $data = [
            'sub_category_name' => $request->sub_category_name,
            'status' => 'Active'
        ];

        $checkUnique = SubCategory::where(['sub_category_name' => $request->sub_category_name,'status' => 'Active'])
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->first();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'sub category already exist'
            ];
        }

        $sub_category = SubCategory::create($data);

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_sub_categories',
            'table_id' => $sub_category->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Addon saved successfully',
            'data' => [
                'id' => $sub_category->id,
                'sub_category_name' => $sub_category->sub_category_name,
                'status' => $sub_category->status
            ]
        ];
    }


    public function edit($id)
    {
        $subCategory = SubCategory::find($id);

        if(!$subCategory){
            return [
                'status'=>'error',
                'msg'=>'Sub category not found '
            ];
        }

        return [
            'status'=>'success',
            'data'=>$subCategory
        ];
    }


    public function update($request, $id)
    {
        $validator = Validator::make($request->all(), [
            'sub_category_name' => 'required|string|max:255',
            'status' => 'required|in:Active,InActive'
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $subcategory = SubCategory::whereNull('deleted_at')->find($id);

        if (!$subcategory) {
            return [
                'status' => 'error',
                'msg' => 'Sub category not found'
            ];
        }

        $checkUnique = SubCategory::where('status', 'Active')
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->where('id', '!=', $id)
            ->exists();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'sub category already exist'
            ];
        }

        $data = [
            'sub_category_name' => $request->sub_category_name,
            'status' => $request->status
        ];

        $sub_category->update($data);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        // Action Log store
        $request->merge([
            'tenant_id' => $tenant?->id,
            'table_name' => 'cr_item_addons',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Sub category updated successfully'
        ];
    }

    public function destroy($request, $id)
    {
        $subcategory = SubCategory::find($id);

        if (!$addon) {
            return [
                'status' => 'error',
                'msg' => 'subcategory not found'
            ];
        }

        $subcategory->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_item_addons',
            'table_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Sub category deleted successfully'
        ];
    }

}