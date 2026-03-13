<?php

namespace App\Repositories\Admin;

use App\Models\CrStaff;
use App\Models\CrRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;

class StaffRepository implements StaffRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Base query
        $staffs = CrStaff::with(['tenant','role'])
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->get(); // fetch data first

        $collection = collect($staffs);

        // Search Filter
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $collection = $collection->filter(function ($staff) use ($search) {
                return str_contains(strtolower($staff->first_name), $search) ||
                    str_contains(strtolower($staff->last_name), $search) ||
                    str_contains(strtolower($staff->email), $search);
            });
        }

        // Status Filter
        if ($request->filled('status') && in_array($request->status, ['Active','InActive'])) {
            $collection = $collection->where('status', $request->status);
        }

        // Roles Filter
        if ($request->filled('roles')) {
            $collection = $collection->whereIn('role_id', $request->roles);
        }

        // Staff Filter
        if ($request->filled('staffs')) {
            $collection = $collection->whereIn('id', $request->staffs);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $collection = $collection->sortByDesc('created_at');
        } elseif ($sort == 'oldest') {
            $collection = $collection->sortBy('created_at');
        } elseif ($sort == 'ascending') {
            $collection = $collection->sortBy('first_name');
        } elseif ($sort == 'descending') {
            $collection = $collection->sortByDesc('first_name');
        }

        $data['filters'] = [
            'search' => $request->search,
            'status' => $request->status,
            'sort'   => $sort,
            'roles'  => $request->roles,
            'staffs' => $request->staffs
        ];

        $data['sort_label'] = ucfirst($sort);

        $data['list'] = $collection->values();
        $data['staffs'] = $staffs;

        $data['roles'] = CrRole::where('tenant_id', $tenantId)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->get();

        return $data;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'role_id' => 'required|exists:cr_roles,id',
            'mobile_number' => 'required|digits:10|unique:cr_staffs,mobile_number,NULL,id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:cr_staffs,email,NULL,id,deleted_at,NULL',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'dob'   => 'nullable|date',
            'gender' => 'nullable|in:Male,Female',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,InActive',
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

        $imageData = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $destinationPath = public_path('staffs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $imageResize = Image::read($file->getRealPath());
            $imageResize->save($destinationPath . '/' . $fileName);
            $imageData = [$fileName];
        }

        $staff = CrStaff::create([
            'tenant_id' => $tenantId,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'mobile_number' => $request->mobile_number,
            'role_id' => $request->role_id,
            'email' => $request->email,
            'image' => $imageData,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'address' => $request->address,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        

        $request->merge([
            'table_name' => 'cr_staffs',
            'table_id' => $staff->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Customer saved successfully'
        ];
    }

    public function edit($id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $staff = CrStaff::with(['tenant:id,name'])
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$staff) {
            return [
                'status' => 'error',
                'msg' => 'Staff not found'
            ];
        }

        $storeSortName = substr($staff->tenant->name ?? '', 0, 4);

        return [
            'status' => 'success',
            'data' => [
                'id' => $staff->id,
                'first_name' => $staff->first_name,
                'last_name' => $staff->last_name,
                'mobile_number' => $staff->mobile_number,
                'role_id' => $staff->role_id,
                'role_name' => $staff->role ? $staff->role->name : null,
                'email' => $staff->email,
                'image' => $staff->image,
                'dob' => $staff->dob ? date('Y-m-d', strtotime($staff->dob)) : null,
                'gender' => $staff->gender,
                'address' => $staff->address,
                'status' => $staff->status,
                'created_at' => $staff->created_at ? $staff->created_at->format('Y-m-d H:i:s') : null,
                'staff_code' => '#' . strtoupper($storeSortName) . str_pad($staff->id, 4, '0', STR_PAD_LEFT),
            ]
        ];
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'mobile_number' => 'required|string|digits:10|unique:cr_staffs,mobile_number,' . $id . ',id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:cr_staffs,email,' . $id . ',id,deleted_at,NULL',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'role_id' => 'required|exists:cr_roles,id',
            // 'dob' => 'nullable|date',
            // 'gender' => 'nullable|in:Male,Female',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,InActive',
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

        $staff = CrStaff::where('tenant_id', $tenantId)->find($id);
        if (!$staff) {
            return [
                'status' => 'error',
                'msg' => 'Staff not found'
            ];
        }

        $updateData = [
            'tenant_id' => $tenantId,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'role_id' => $request->role_id,
            // 'dob' => $request->dob,
            // 'gender' => $request->gender,
            'address' => $request->address,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ];

        if ($request->hasFile('image')) 
        {
            $file = $request->file('image');
            $destinationPath = public_path('staffs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $imageResize = Image::read($file->getRealPath());
            $imageResize->save($destinationPath . '/' . $fileName);
            $updateData['image'] = [$fileName];

            $oldImage = is_array($staff->image) ? ($staff->image[0] ?? null) : null;
            if ($oldImage) {
                $oldPath = $destinationPath . '/' . $oldImage;
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }

        $staff->update($updateData);

        $request->merge([
            'table_name' => 'cr_staffs',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Staff updated successfully'
        ];
    }

    public function destroy(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $staff = CrStaff::where('tenant_id', $tenantId)->find($id);
        if (!$staff) {
            return [
                'status' => 'error',
                'msg' => 'Staff not found'
            ];
        }

        $oldImage = is_array($staff->image) ? ($staff->image[0] ?? null) : null;
        if ($oldImage) {
            $oldPath = public_path('staffs/' . $oldImage);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $staff->delete();

        $request->merge([
            'table_name' => 'cr_staffs',
            'table_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Staff deleted successfully'
        ];
    }
}
