<?php

namespace App\Repositories\Admin;
use App\Models\CrGstTax;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TaxRepository implements TaxRepositoryInterface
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
        $query = CrGstTax::where('tenant_id', $tenantId)
                ->whereNull('deleted_at');

        if ($request->filled('name')) {
            $query->where('name', $request->name);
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
            $query->orderBy('name', 'asc');
        } elseif ($sort == 'descending') {
            $query->orderBy('name', 'desc');
        }

        $data['filters'] = [
            'tax_id' => $request->tax_id,
            'name' => $request->name,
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
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0'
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
            'name' => $request->name,
            'percentage' => $request->percentage,
            'status' => 'Active'
        ];

        $checkUnique = CrGstTax::where(['name' => $request->name,'status' => 'Active'])
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->first();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Tax already exist'
            ];
        }

        $tax = CrGstTax::create($data);

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_gst_taxes',
            'table_id' => $tax->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Addon saved successfully'
        ];
    }

    public function edit($id)
    {
        $tax = CrGstTax::find($id);

        if(!$tax){
            return [
                'status'=>'error',
                'msg'=>'tax not found '
            ];
        }

        return [
            'status'=>'success',
            'data'=>$tax
        ];
    }


    public function update($request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0'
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

        $tax = CrGstTax::whereNull('deleted_at')->find($id);

        if (!$tax) {
            return [
                'status' => 'error',
                'msg' => 'Tax not found'
            ];
        }

        $checkUnique = CrGstTax::where('name', $request->name)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->where('id', '!=', $id)
            ->exists();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Tax already exist'
            ];
        }

        $data = [
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'percentage' => $request->percentage
        ];

        $tax->update($data);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        // Action Log store
        $request->merge([
            'tenant_id' => $tenant?->id,
            'table_name' => 'cr_gst_taxes',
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
            'msg' => 'Tax updated successfully'
        ];
    }

    public function destroy($request, $id)
    {
        $addon = CrGstTax::find($id);

        if (!$addon) {
            return [
                'status' => 'error',
                'msg' => 'Tax not found'
            ];
        }

        $addon->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_gst_taxes',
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
            'msg' => 'Tax deleted successfully'
        ];
    }

    public function toggleStatus($id)
    {
        $details = CrGstTax::find($id);

        if (!$details) {
            return null;
        }

        // Toggle status
        $details->status = $details->status === 'Active' ? 'InActive' : 'Active';
        $details->save();

        return $details;
    }

    /**************************** END ****************************/ 
}