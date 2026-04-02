<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login()
    {        
        return view('admin.auth.login');
    }

    // public function authenticate(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->withInput();
    //     }

    //     $remember = $request->has('remember');
    //     $credentials = $request->only('email', 'password');

    //     if (Auth::guard('web')->attempt($credentials, true)) {
    //         return redirect()->route('admin.dashboard');
    //     }

    //     return back()->withErrors(['credential_error' => 'Invalid credentials'])->onlyInput('email');
    // }

    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
  
        $credentials = $request->only('email', 'password');
       
        if (Auth::guard('web')->attempt($credentials, true)) {

            $user = Auth::user();
        
            // ✅ Get Role
            $role = DB::table('cr_staff_roles')->where('id', $user->role_id)->first();
            $permissions = [];
           
            // ✅ SUPER ADMIN
            if (!empty($role) && $role->name === 'Admin') {
                $modules = DB::table('modules')
                    ->where('pannel', 'Admin')
                    ->orderBy('id', 'asc')
                    ->pluck('name'); // ✅ better than get()

                $permissions = [];

                foreach ($modules as $module) {
                    $permissions[$module] = [
                        'view'   => 1,
                        'add'    => 1,
                        'edit'   => 1,
                        'delete' => 1,
                        'import' => 1,
                        'export' => 1,
                    ];
                }

            } else {

                // ✅ Normal Role Permissions from DB
                $permissionsRaw = DB::table('cr_role_permissions')
                    ->where('role_id', $user->role_id)
                    ->where('view', 1)
                    ->select('module_name', 'view', 'add', 'edit', 'delete', 'import', 'export')
                    ->get();
                  
                  
                foreach ($permissionsRaw as $perm) {
                    $permissions[$perm->module_name] = [
                        'view'   => $perm->view,
                        'add'    => $perm->add,
                        'edit'   => $perm->edit,
                        'delete' => $perm->delete,
                        'import' => $perm->import,
                        'export' => $perm->export,
                    ];
                }
            }

           
            // ✅ Store in session
            session([
                'tenant_id' => $user->tenant_id ?? null,
                'role_name' => $role->name ?? null,
                'permissions' => $permissions,
            ]);

            
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['credential_error' => 'Invalid credentials'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
    
    /**************************** END ****************************/
}
