<?php

namespace App\Repositories\SuperAdmin;
use Illuminate\Support\Facades\Auth;
use App\Models\Module;
use Illuminate\Http\Request;
use App\Models\Tenant;


class ModuleRepository implements ModuleRepositoryInterface
{

    public function index(Request $request)
{
    $query = Module::orderBy('created_at', 'desc');

    if ($request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    return $query->paginate($request->input('limit', 10));
}

   public function store(Request $request)
    {
        $authUser = Auth::user();

        $data = $request->validate([
            'name' => 'required', 
        ]);

        // Check if module already exists
        if (Module::where('name', $request->name)->exists()) {
            return response()->json([
                'status' => 'exists',
                'message' => 'Module already exists!'
            ]);
        }

        // Prepare data
        $data['pannel'] = 'Admin';
        $data['updated_by_id'] = $authUser->id;
        $data['updated_by_name'] = $authUser->name;

        // Create module
        $module = Module::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Module created successfully!',
            'data' => $module
        ]);
    }

      public function statusUpdate(Request $request, $id)
    {
        $module = Module::find($id);

        if (!$module) {
            return [
                'status' => 'error',
                'msg' => 'Module not found'
            ];
        }

        // Toggle status
        $module->status = ($module->status == 'active') ? 'inactive' : 'active';
        $module->save();

        return [
            'status' => 'success',
            'msg' => 'Status updated successfully'
        ];
    }


    public function destroy($id)
    {
        $module = Module::find($id);

        if (!$module) {
            return [
                'status' => 'error',
                'msg' => 'Module not found'
            ];
        }

        $module->delete(); 

        return [
            'status' => 'success',
            'msg' => 'Module deleted successfully'
        ];
    }


}