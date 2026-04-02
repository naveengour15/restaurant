<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\RolePermissionRepositoryInterface;

class RolePermissionController extends Controller
{
    protected $rolePermissionRepository;

    public function __construct(RolePermissionRepositoryInterface $rolePermissionRepository)
    {
        $this->middleware('check.permission:POS,view')->only(['index']);   
        $this->rolePermissionRepository = $rolePermissionRepository;
    }

    public function index(Request $request)
    {
        $data = $this->rolePermissionRepository->index($request);
        return view('admin.role_permissions.index', compact('data'));
    }

    public function update(Request $request)
    {
        $this->rolePermissionRepository->update($request);
        return redirect()->back()->with('success', 'Permissions updated successfully.');
    }

    public function storeRole(Request $request)
    {
        $result = $this->rolePermissionRepository->storeRole($request);
        if ($result['status'] === 'error') {
            return redirect()->back()->with('error', $result['message']);
        }
        return redirect()->back()->with('success', $result['message']);
    }

    public function destroyRole(Request $request, $id)
    {
        $result = $this->rolePermissionRepository->destroyRole($request, $id);
        if ($result['status'] === 'error') {
            return redirect()->back()->with('error', $result['message']);
        }
        return redirect()->back()->with('success', $result['message']);
    }

    public function staffStore(Request $request)
    {
        return $this->rolePermissionRepository->staffStore($request);
    }

    /**************************** END ****************************/
}
