<?php

namespace App\Repositories\Admin;

use App\Models\CrRolePermission;
use App\Models\CrRole;
use App\Models\CrStaffRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;

class RolePermissionRepository implements RolePermissionRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
        $this->modules = DB::table('modules')
                    ->where('pannel', 'Admin')
                    ->orderBy('id', 'asc')
                    ->pluck('name');

        $this->permissionColumnsWithName = [
            'view'   => 'View',
            'add'    => 'Add',
            'edit'   => 'Edit',
            'delete' => 'Delete',
            'import' => 'Import',
            'export' => 'Export',
        ];

        $this->permissionColumns = [
            'view',
            'add',
            'edit',
            'delete',
            'import',
            'export',
        ];

    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Base query
        $rolePermissions = CrRolePermission::with(['tenant','role'])
            ->where('tenant_id', $tenantId)
            ->get(); 

        $collection = collect($rolePermissions);
        $data['list'] = $collection->values();
        $data['rolePermissions'] = $rolePermissions;

        $data['roles'] = CrRole::with(['permissions' => function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->whereNull('deleted_at');
        }])
        ->where('status', 'Active')
        ->whereNull('deleted_at')
        ->get();

        $data['staff_roles'] = CrStaffRole::with(['permissions' => function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->whereNull('deleted_at');
        }])
        ->where('tenant_id', $tenantId)
        ->where('status', 'Active')
        ->whereNull('deleted_at')
        ->get();

        $data['modules'] = $this->modules;

        $data['permissionColumns'] = $this->permissionColumnsWithName;

        return $data;
    }

    public function update(Request $request)
    {
        $authUser = Auth::user();

        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $validated = Validator::make($request->all(), [
            'role_id' => 'required|integer',
            'permissions' => 'array'
        ])->validate();

        $roleId = (int) $validated['role_id'];

        $role = CrStaffRole::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('id', $roleId)
            ->firstOrFail();

        $modules = $this->modules;

        $permissionColumns = $this->permissionColumns;

        $inputPermissions = $request->input('permissions', []);

        DB::transaction(function () use (
            $modules,
            $permissionColumns,
            $inputPermissions,
            $tenantId,
            $roleId,
            $authUser
        ) {
            foreach ($modules as $moduleName) {
                $moduleInput = $inputPermissions[$moduleName] ?? [];
                $payload = [];

                foreach ($permissionColumns as $column) {
                    $payload[$column] = isset($moduleInput[$column]) ? 1 : 0;
                }

                $payload['tenant_id'] = $tenantId;
                $payload['role_id'] = $roleId;
                $payload['module_name'] = $moduleName;
                $payload['updated_by_id'] = $authUser->id ?? null;
                $payload['updated_by_name'] = $authUser->name ?? null;
                $payload['updated_by_role_id'] = $authUser->updated_by_role_id ?? null;

                CrRolePermission::updateOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'role_id' => $roleId,
                        'module_name' => $moduleName,
                        'deleted_at' => null,
                    ],
                    $payload
                );
            }
        });

    }

    public function storeRole(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
        ])->validate();

        $roleName = trim($validated['name']);

        $exists = CrRole::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->whereRaw('LOWER(name) = ?', [strtolower($roleName)])
            ->exists();

        if ($exists) {
            return [
                'status' => 'error',
                'message' => 'Role already exists.',
            ];
        }

        CrRole::create([
            'tenant_id' => $tenantId,
            'name' => $roleName,
            'status' => 'Active',
        ]);

        return [
            'status' => 'success',
            'message' => 'Role added successfully.',
        ];
    }
    
    public function destroyMainRole(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $role = CrRole::where('tenant_id', $tenantId)->find($id);

        if (!$role) {
            return [
                'status' => 'error',
                'message' => 'Role not found.',
            ];
        }

        if ($role->staffs()->exists()) {
            return [
                'status' => 'error',
                'message' => 'This role is assigned to staff. Please reassign staff before deleting the role.',
            ];
        }

        DB::transaction(function () use ($tenantId, $role) {
            CrRolePermission::where('tenant_id', $tenantId)
                ->where('role_id', $role->id)
                ->delete();

            $role->delete();
        });

        // Action Log store
        $request->merge([
            'table_name' => 'cr_roles',
            'table_id' => $role->id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'message' => 'Role deleted successfully.',
        ];
    }

    public function destroyRole(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $role = CrStaffRole::where('tenant_id', $tenantId)->find($id);

        if (!$role) {
            return [
                'status' => 'error',
                'message' => 'Role not found.',
            ];
        }

        // if ($role->permissions()->exists()) {
        //     return [
        //         'status' => 'error',
        //         'message' => 'This role is assigned to staff. Please reassign staff before deleting the role.',
        //     ];
        // }

        DB::transaction(function () use ($tenantId, $role) {
            CrRolePermission::where('tenant_id', $tenantId)
                ->where('role_id', $role->id)
                ->delete();

            $role->delete();
        });

        // Action Log store
        $request->merge([
            'table_name' => 'cr_roles',
            'table_id' => $role->id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'message' => 'Role deleted successfully.',
        ];
    }

    public function staffStore(Request $request)
    {
        $request->validate([
            'name' => 'required|array'
        ]);

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        // Remove duplicate values from request
        $names = array_unique($request->name);

        // Get already existing names from DB
        $existingNames = CrStaffRole::where('tenant_id', $tenantId)
            ->whereIn('name', $names)
            ->pluck('name')
            ->toArray();

        $data = [];

        foreach ($names as $name) {
            if (in_array($name, $existingNames)) {
                continue;
            }

            $data[] = [
                'tenant_id' => $tenantId,
                'name' => $name,
                'updated_by_id' => $authUser->id ?? null,
                'updated_by_name' => $authUser->name ?? null,
                'updated_by_role' => $authUser->updated_by_role_id ?? null,
                'created_at' => now(),
                'updated_at' => null,
            ];
        }

        if (empty($data)) {
            return redirect()->back()->with('error', 'Staff Role already exist.');
        }

        // Insert only if data exists
        if (!empty($data)) {
            CrStaffRole::insert($data);
        }

        return redirect()->back()->with('success', 'Staff Role created successfully');
    }

   
    
}
