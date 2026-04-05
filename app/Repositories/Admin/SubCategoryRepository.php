<?php

namespace App\Repositories\Admin;
use App\Models\CrCategory;
use App\Models\CrSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SubCategoryRepository implements SubCategoryRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $query = CrSubCategory::with(['tenant', 'category'])->where('tenant_id', $tenantId)->whereNull('deleted_at');

        if ($request->filled('category_id')) {
            $query->where('id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'newest');
        if (! in_array($sort, ['newest', 'oldest', 'ascending', 'descending'])) {
            $sort = 'newest';
        }

        if ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'ascending') {
            $query->orderBy('sub_category_name', 'asc');
        } elseif ($sort === 'descending') {
            $query->orderBy('sub_category_name', 'desc');
        }

        $data['filters'] = [
            'category_id' => $request->category_id,
            'tenant_id' => $tenantId,
            'status' => $request->status,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);

        $data['filter_sub_categories'] = CrSubCategory::orderBy('sub_category_name', 'asc')
            ->where('tenant_id', $tenantId)->whereNull('deleted_at')
            ->get(['id', 'sub_category_name']);

        $data['category'] = CrCategory::with('tenant')
                    ->where('tenant_id', $tenantId)
                    ->select('id', 'category_name')
                    ->get()->whereNull('deleted_at');

        // Removed pagination here
        $data['list'] = $query->get();

        return $data;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'sub_category_name' => 'required',
        ]);

        $response = [];
        if ($validator->fails()) {
            $valErrors = '';
            foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                foreach ($messages as $message) {
                    $valErrors .= $message.', ';
                }
            }

            $response['status'] = 'error';
            $response['msg'] = rtrim($valErrors, ', ');

            return $response;
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $checkUnique = CrSubCategory::where(['sub_category_name' => $request['sub_category_name'], 'status' => 'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

        if (! empty($checkUnique)) {
            $response['status'] = 'error';
            $response['msg'] = 'Category already exist';

            return $response;
        }

        $category = CrSubCategory::create([
            'category_id' => $request->category_id,
            'sub_category_name' => $request->sub_category_name,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        if (! $category) {
            return [
                'status' => 'error',
                'msg' => 'Please try again',
            ];
        }

        $request->merge([
            'table_name' => 'cr_sub_categories',
            'table_id' => $category->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId,
        ]);

        $this->actionLogRepository->storeActionLog($request);

        if ($category) {
            $response['status'] = 'success';
            $response['msg'] = 'Category saved successfully';
        } else {
            $response['status'] = 'error';
            $response['msg'] = 'Please try again';
        }

        return $response;
    }

    public function edit($id)
    {
        $detail = CrSubCategory::find($id);

        if (empty($detail)) {
            return [
                'status' => 'error',
                'msg' => 'Sub Category not found',
            ];
        }

        return [
            'status' => 'success',
            'data' => [
                'id' => $detail->id,
                'category_id' => $detail->category_id,
                'sub_category_name' => $detail->sub_category_name,
                'status' => $detail->status,
            ],
        ];
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [            
            'category_id' => 'required',
            'sub_category_name' => 'required'
        ]);

        $response = [];
        if ($validator->fails()) {
            $valErrors = '';
            foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                foreach ($messages as $message) {
                    $valErrors .= $message.', ';
                }
            }

            $response['status'] = 'error';
            $response['msg'] = rtrim($valErrors, ', ');

            return $response;
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $category = CrSubCategory::find($id);
        if (empty($category)) {
            $response['status'] = 'error';
            $response['msg'] = 'Sub Category not found';

            return $response;
        }

        $checkUnique = CrSubCategory::where(['sub_category_name' => $request['sub_category_name'], 'status' => 'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

        if (! empty($checkUnique) && $id != $checkUnique->id) {
            $response['status'] = 'error';
            $response['msg'] = 'Sub Category already exist';

            return $response;
        }

        //  Update basic data
        $data = [
            'category_id' => $request->category_id,
            'sub_category_name' => $request->sub_category_name, 
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ];

        $update_data = $category->update($data);

        if ($update_data) {
            $request->merge([
                'table_name' => 'cr_sub_categories',
                'table_id' => $id,
                'action' => 'Update',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
                'tenant_id' => $tenantId,
            ]);

            // action log update
            $this->actionLogRepository->storeActionLog($request);

            $response['status'] = 'success';
            $response['msg'] = 'Sub Category updated successfully';
        } else {
            $response['status'] = 'error';
            $response['msg'] = 'Please try again';
        }

        return $response;
    }

    public function destroy(Request $request, $id)
    {
        $delete_data = CrSubCategory::destroy($id);
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        if ($delete_data) {

            $request->merge([
                'table_name' => 'cr_sub_categories',
                'table_id' => $id,
                'action' => 'Delete',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
                'tenant_id' => $tenantId,
            ]);

            // action log update
            $this->actionLogRepository->storeActionLog($request);

            return back()->with('success', ' Record deleted successfully');
        } else {
            return back()->with('error', 'Please try again');
        }
    }

    public function statusUpdate(Request $request, $id)
    {
        $details = CrSubCategory::find($id);

        if (!$details) {
            return [
                'status' => 'error',
                'msg' => 'Record not found'
            ];
        }

        // Toggle status
        $details->status = ($details->status == 'Active') ? 'InActive' : 'Active';
        $details->save();

        return back()->with('success', 'Status updated successfully');
    }

    /**************************** END ****************************/ 
}
