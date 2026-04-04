<?php

namespace App\Repositories\Admin;
use App\Models\CrReviewTitle;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ReviewTitleRepository implements ReviewTitleRepositoryInterface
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
        $query = CrReviewTitle::where('tenant_id', $tenantId)
                ->whereNull('deleted_at');

        if ($request->filled('title')) {
            $query->where('title', 'like', '%'.$request->title.'%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status') && in_array($request->status, ['active','inactive'])) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort == 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort == 'ascending') {
            $query->orderBy('title', 'asc');
        } elseif ($sort == 'descending') {
            $query->orderBy('title', 'desc');
        }

        $data['filters'] = [
            'title' => $request->title,
            'type' => $request->type,
            'status' => $request->status,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);

        $data['list'] = $query->select('*')->get();

        return $data;
    }

    public function store($request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:255'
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
            'tenant_id' => $tenantId,
            'title' => $request->title,
            'type' => $request->type,
            'status' => 'active',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ];

        $checkUnique = CrReviewTitle::where(['title' => $request->title,'status' => 'active'])
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->first();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Review title already exist'
            ];
        }

        $reviewTitle = CrReviewTitle::create($data);

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_review_titles',
            'table_id' => $reviewTitle->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Review title saved successfully'
        ];
    }

    public function edit($id)
    {
        $reviewTitle = CrReviewTitle::find($id);

        if(!$reviewTitle){
            return [
                'status'=>'error',
                'msg'=>'Review title not found'
            ];
        }

        return [
            'status'=>'success',
            'data'=>$reviewTitle
        ];
    }


    public function update($request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:255'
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

        $reviewTitle = CrReviewTitle::whereNull('deleted_at')->find($id);

        if (!$reviewTitle) {
            return [
                'status' => 'error',
                'msg' => 'Review title not found'
            ];
        }

        $checkUnique = CrReviewTitle::where('title', $request->title)
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->where('id', '!=', $id)
            ->exists();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Review title already exist'
            ];
        }

        $data = [
            'tenant_id' => $tenantId,
            'title' => $request->title,
            'type' => $request->type,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ];

        $reviewTitle->update($data);

        // Action Log store
        $request->merge([
            'tenant_id' => $tenant?->id,
            'table_name' => 'cr_review_titles',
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
            'msg' => 'Review title updated successfully'
        ];
    }

    public function destroy($request, $id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $reviewTitle = CrReviewTitle::whereNull('deleted_at')->find($id);

        if (!$reviewTitle) {
            return [
                'status' => 'error',
                'msg' => 'Review title not found'
            ];
        }

        $reviewTitle->delete();

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_review_titles',
            'table_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Review title deleted successfully'
        ];
    }

    public function toggleStatus($id)
    {
        $authUser = Auth::user();
        $reviewTitle = CrReviewTitle::whereNull('deleted_at')->find($id);

        if (!$reviewTitle) {
            return null;
        }

        $newStatus = $reviewTitle->status === 'active' ? 'inactive' : 'active';
        $reviewTitle->update([
            'status' => $newStatus,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        return $reviewTitle;
    }
}
