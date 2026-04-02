<?php

namespace App\Repositories\Admin;

use App\Models\CrStaff;
use App\Models\CrStaffRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Laravel\Facades\Image;

use Illuminate\Support\Facades\Storage;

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

        $data['roles'] = CrStaffRole::where('tenant_id', $tenantId)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->get();

        return $data;
    }

    /*public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'role_id' => 'required|exists:cr_roles,id',
            'mobile_number' => 'required|digits:10|unique:cr_staffs,mobile_number,NULL,id,deleted_at,NULL|unique:users,mobile_number',
            'email' => 'required|email|max:255|unique:cr_staffs,email,NULL,id,deleted_at,NULL|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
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

        $staff = DB::transaction(function () use ($request, $tenantId, $authUser, $imageData) {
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

            $this->syncStaffLoginUser($staff, $request, $tenantId, $authUser);

            return $staff;
        });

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
            'msg' => 'Staff saved successfully. Login created successfully.'
        ];
    }*/

     public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'role_id' => 'required|exists:cr_roles,id',
            'mobile_number' => 'required|digits:10|unique:cr_staffs,mobile_number,NULL,id,deleted_at,NULL|unique:users,mobile_number',
            'email' => 'required|email|max:255|unique:cr_staffs,email,NULL,id,deleted_at,NULL|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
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

        $imagePath = null;

     if ($request->hasFile('image')) {

        $file = $request->file('image');

        if (!$file->isValid()) {
            return [
                'status' => 'error',
                'msg' => 'Invalid image file'
            ];
        }

        // Unique name
        $imageName = uniqid(time(), true) . '.webp';

        // Resize + convert
        $img = Image::read($file);
        $img->resize(200, 200, function ($constraint) {
            $constraint->aspectRatio();
        });

        $img->toWebp(90);

        // S3 path
        $imagePath = "chalorestaurant/staffs/{$imageName}";

        Storage::disk('s3')->put($imagePath, (string) $img->encode(), [
            'visibility' => 'public',
            'ContentType' => 'image/webp',
        ]);
     }

        $staff = DB::transaction(function () use ($request, $tenantId, $authUser,$imagePath) {
            $staff = CrStaff::create([
                'tenant_id' => $tenantId,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'mobile_number' => $request->mobile_number,
                'role_id' => $request->role_id,
                'email' => $request->email,
                'image' => $imagePath ? [$imagePath] : null,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'address' => $request->address,
                'status' => $request->status,
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id
            ]);

            $this->syncStaffLoginUser($staff, $request, $tenantId, $authUser);

            return $staff;
        });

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
            'msg' => 'Staff saved successfully. Login created successfully.'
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

    /*public function update(Request $request, $id)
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

        $loginUser = $this->resolveStaffLoginUser($staff, $tenantId);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'mobile_number' => 'required|string|digits:10|unique:cr_staffs,mobile_number,' . $id . ',id,deleted_at,NULL|unique:users,mobile_number,' . ($loginUser->id ?? 'NULL') . ',id',
            'email' => 'required|email|max:255|unique:cr_staffs,email,' . $id . ',id,deleted_at,NULL|unique:users,email,' . ($loginUser->id ?? 'NULL') . ',id',
            'password' => 'nullable|string|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'role_id' => 'required|exists:cr_roles,id',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,InActive',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $updateData = [
            'tenant_id' => $tenantId,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'role_id' => $request->role_id,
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

        DB::transaction(function () use ($staff, $updateData, $request, $tenantId, $authUser, $loginUser) {
            $staff->update($updateData);
            $this->syncStaffLoginUser($staff->fresh(), $request, $tenantId, $authUser, $loginUser);
        });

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
    }*/

    public function update(Request $request, $id)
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

        $loginUser = $this->resolveStaffLoginUser($staff, $tenantId);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'mobile_number' => 'required|string|digits:10|unique:cr_staffs,mobile_number,' . $id . ',id,deleted_at,NULL|unique:users,mobile_number,' . ($loginUser->id ?? 'NULL') . ',id',
            'email' => 'required|email|max:255|unique:cr_staffs,email,' . $id . ',id,deleted_at,NULL|unique:users,email,' . ($loginUser->id ?? 'NULL') . ',id',
            'password' => 'nullable|string|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'role_id' => 'required|exists:cr_roles,id',
            'address' => 'nullable|string|max:1000',
            // 'status' => 'required|in:Active,InActive',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $updateData = [
            'tenant_id' => $tenantId,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'address' => $request->address,
            // 'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ];

            //  IMAGE UPDATE (S3)
     if ($request->hasFile('image')) {

        $file = $request->file('image');

        if (!$file->isValid()) {
            return [
                'status' => 'error',
                'msg' => 'Invalid image file'
            ];
        }


        // OLD IMAGE DELETE
        // $oldImage = is_array($staff->image) ? ($staff->image[0] ?? null) : null;

        // if ($oldImage && Storage::disk('s3')->exists($oldImage)) {
        //     Storage::disk('s3')->delete($oldImage);
        // }

        // NEW IMAGE UPLOAD
        $imageName = uniqid(time(), true) . '.webp';

        $img = Image::read($file);
        $img->resize(200, 200, function ($constraint) {
            $constraint->aspectRatio();
        });

        $img->toWebp(90);

        $imagePath = "chalorestaurant/staffs/{$imageName}";

        Storage::disk('s3')->put($imagePath, (string) $img->encode(), [
            'visibility' => 'public',
            'ContentType' => 'image/webp',
        ]);

         $oldImage = is_array($staff->image)
            ? ($staff->image[0] ?? null)
            : $staff->image;

        if ($oldImage) {
            try {
                Storage::disk('s3')->delete($oldImage);
            } catch (\Exception $e) {
                // ignore error
            }
        }

        $updateData['image'] = [$imagePath];
     }


        DB::transaction(function () use ($staff, $updateData, $request, $tenantId, $authUser, $loginUser) {
            $staff->update($updateData);
            $this->syncStaffLoginUser($staff->fresh(), $request, $tenantId, $authUser, $loginUser);
        });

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

        $loginUser = $this->resolveStaffLoginUser($staff, $tenantId);

        $oldImage = is_array($staff->image) ? ($staff->image[0] ?? null) : null;
        if ($oldImage) {
            $oldPath = public_path('staffs/' . $oldImage);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        DB::transaction(function () use ($staff, $loginUser, $tenantId) {
            $staff->delete();

            if ($loginUser && (int) ($loginUser->org_id ?? 0) === (int) $tenantId) {
                $loginUser->delete();
            }
        });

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

     public function statusUpdate(Request $request, $id)
{
    $authUser = Auth::user();
    $tenantId = $authUser->tenant->id ?? null;

    $staff = CrStaff::where('tenant_id', $tenantId)->find($id);

    if (!$staff) {
        return back()->with('error', 'Staff not found');
    }

    // Toggle logic
    $staff->status = $staff->status === 'Active' ? 'InActive' : 'Active';
    $staff->save();

    return back()->with('success', 'Status updated successfully');
}

    private function syncStaffLoginUser(CrStaff $staff, Request $request, ?int $tenantId, $authUser, ?User $user = null): User
    {
        $user = $user ?: $this->resolveStaffLoginUser($staff, $tenantId);
        if (!$user) {
            $user = new User();
        }

        $firstName = trim((string) ($request->first_name ?? $staff->first_name ?? ''));
        $lastName = trim((string) ($request->last_name ?? $staff->last_name ?? ''));
        $displayName = trim($firstName . ' ' . $lastName);
        if ($displayName === '') {
            $displayName = $firstName ?: ($staff->email ?: $staff->mobile_number ?: 'Staff');
        }

        $email = trim((string) ($request->email ?? $staff->email ?? ''));
        $mobileNumber = trim((string) ($request->mobile_number ?? $staff->mobile_number ?? ''));
        $user->tenant_id = $tenantId;
        $user->role_id = ($request->role_id ?? $staff->role_id ?? '');
        $user->name = $displayName;
        $user->email = $email !== '' ? $email : null;
        $user->mobile_number = $mobileNumber !== '' ? $mobileNumber : null;
        $user->username = $this->generateUniqueUsername($email, $mobileNumber, $displayName, $user->id ?: null);
        $user->org_id = $tenantId;
        $user->updated_by_id = $authUser->id ?? null;
        $user->updated_by_name = $authUser->name ?? null;
        $user->updated_by_role_id = $authUser->updated_by_role_id ?? null;

        $rawPassword = trim((string) $request->input('password', ''));
        if ($rawPassword !== '') {
            $user->password = $rawPassword;
        } elseif (!$user->exists || empty($user->password)) {
            $user->password = $mobileNumber;
        }

        $user->save();

        return $user;
    }

    private function resolveStaffLoginUser(CrStaff $staff, ?int $tenantId): ?User
    {
        $email = trim((string) ($staff->email ?? ''));
        $mobileNumber = trim((string) ($staff->mobile_number ?? ''));

        $query = User::query();
        if ($tenantId) {
            $query->where('org_id', $tenantId);
        }

        return $query
            ->where(function ($builder) use ($email, $mobileNumber) {
                if ($email !== '') {
                    $builder->orWhere('email', $email);
                }
                if ($mobileNumber !== '') {
                    $builder->orWhere('mobile_number', $mobileNumber);
                }
            })
            ->orderBy('id')
            ->first();
    }

    private function generateUniqueUsername(string $email = '', string $mobileNumber = '', string $displayName = '', ?int $ignoreUserId = null): string
    {
        $base = '';
        if ($email !== '') {
            $base = strstr($email, '@', true) ?: $email;
        } elseif ($mobileNumber !== '') {
            $base = 'staff' . preg_replace('/\D+/', '', $mobileNumber);
        } else {
            $base = preg_replace('/[^a-z0-9]+/i', '', strtolower($displayName));
        }

        $base = trim((string) $base);
        if ($base === '') {
            $base = 'staffuser';
        }

        $username = $base;
        $suffix = 1;

        while (User::where('username', $username)
            ->when($ignoreUserId, fn ($query) => $query->where('id', '!=', $ignoreUserId))
            ->exists()) {
            $username = $base . $suffix;
            $suffix++;
        }

        return $username;
    }

   
}
