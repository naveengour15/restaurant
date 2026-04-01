<?php

namespace App\Repositories\SuperAdmin;

use App\Models\WebEnquiry;
use App\Models\Billing;
use App\Models\CrRole;
use App\Models\User;
use App\Models\Tenant;
use App\Models\CrCategory;
use App\Models\Theme;
use App\Models\CrRolePermission;
use App\Models\CrStaffRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Admin\ActionLogRepository;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Log;

class UserRepository implements UserRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
        $this->modules = DB::table('modules')
                    ->where('pannel', 'Admin')
                    ->orderBy('id', 'asc')
                    ->pluck('name');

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

        $limit = $request->input('limit', '15');

        $query = User::with('tenant')
            ->orderBy('id', 'DESC');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('mobile_number', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhereHas('tenant', function ($subQuery) use ($search) {
                        $subQuery->where('name', 'like', '%'.$search.'%')
                            ->orWhere('domain', 'like', '%'.$search.'%')
                            ->orWhere('sub_domain', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%')
                            ->orWhere('phone', 'like', '%'.$search.'%')
                            ->orWhere('id', 'like', '%'.$search.'%');
                    });
            });
        }

        $data['users'] = $query->paginate($limit)->withQueryString();

        return $data;
    }

    public function store(Request $request)
    {
       
        $validated = $request->validate([
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile_number' => 'required|unique:users,mobile_number',

            'business_name' => 'required|string|max:255',
            'business_email' => 'required|email|unique:tenants,email',
            'business_phone' => 'required|string|max:15',
            'domain' => 'required|string|unique:tenants,domain',
            'sub_domain' => 'required|string|unique:tenants,sub_domain',
            'pan_number' => 'nullable|string|max:100',
            'gstin' => 'nullable|string|max:15',
            'is_gst' => 'boolean',
            'address' => 'nullable|string',
            'landmark' => 'nullable|string',
            'pincode' => 'nullable|string|max:10',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
            'css_theme' => 'nullable|array',
            
            'theme' => 'nullable|string',
            'qr_theme' => 'nullable|string',
            'menu_theme' => 'nullable|string',
            'website_color_theme' => 'nullable|string',

        ]);

        $data = $request->all();

        if (! empty($request->user_password)) {
            $data['password'] = Hash::make($request->user_password);
        }

        $user = User::create($data);
        if ($user) {

            $data = [
                'user_id' => $user->id,
                'name' => $validated['business_name'],
                'slug' => $validated['sub_domain'],
                'domain' => $validated['domain'],
                'sub_domain' => $validated['sub_domain'],
                'email' => $validated['business_email'],
                'phone' => $validated['business_phone'],
                'pan_number' => $validated['pan_number'],
                'gstin' => $validated['gstin'],
                'is_gst' => $validated['is_gst'],
                'address' => $validated['address'],
                'landmark' => $validated['landmark'],
                'pincode' => $validated['pincode'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'status' => $validated['status'],
                'css_theme' => $validated['css_theme'] ?? null,
                'theme' => $validated['theme'] ?? 'webapp',
                'qr_theme' => $request->input('qr_theme') ?? 'qrmenu',
                'menu_theme' => $validated['menu_theme'] ?? '',
                'website_color_theme' =>  $request->input('website_color_theme'),
                   'system_type' => $request->input('system_type'),
            ];

            $tenant = Tenant::create($data);
            
            $userdata['tenant_id'] = $tenant->id;
            $user->update($userdata);
            
            if ($request->hasFile('qrcodeimage')) {
                // $file = $request->file('images');

                // Retrieve the file
                $file = $request->file('qrcodeimage');

                // Check if file is valid
                if (! $file || ! $file->isValid()) {

                } else {
                    $imageName = uniqid(time(), true).'.webp';
                    $img = Image::read($file);
                    $img->resize(512, 512, function ($constraint) {
                        $constraint->aspectRatio();
                    });

                    // Create a date-wise folder structure for storing images

                    $imgPath = $tenant->id."/qrcode/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), 'public');

                    $data['qr_code'] = $imgPath;
                    $tenant->update($data);
                }

            }
            // EcomTenant::create($data);

             return [
                'status' => 'success',
                'msg' =>  'Member successfully saved'
                ];
        } else {
            return [
                'status' => 'error',
                'msg' =>  'Error occurred, Please try again!'
                ];
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        
        $data['projects'] = [];
        // $data['user'] = User::with(['tenant.latestBilling', 'organization'])->findOrFail($id);
       
        $data['user'] = User::findOrFail($id);
        $tenantId = $data['user']->tenant->id ?? null;
        
        $data['categories'] = CrCategory::with(['items'])
        ->where('tenant_id', $tenantId)
        ->get();
        return  $data;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
      
        $data['user'] = $user;
       
        $tenant = Tenant::where('user_id', $id)->first();
        if (! $tenant) {
            Tenant::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,

            ]);
        }
        $data['tenant'] = Tenant::where('user_id', $id)->first();

        $activeThemes = Theme::where('status', 'active')
                     ->where('theme_type', 'webapp')
                     ->pluck('name', 'id');  // id => name

        $qractiveThemes = Theme::where('status', 'active')
                     ->where('theme_type', 'qrmenu')
                     ->pluck('name', 'id');  // id => name
        $menuThemes = Theme::where('status', 'active')
                     ->where('theme_type', 'generalmenu')
                     ->pluck('name', 'id');  // id => name

        $data['activeThemes'] = $activeThemes;
        $data['qractiveThemes'] = $qractiveThemes;
        $data['menuThemes'] = $menuThemes;
      
        return $data;
        
    }


    public function update(Request $request, $id)
    {
        $tenant = Tenant::where('user_id', $id)->first();

        $validated = $request->validate([
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'mobile_number' => 'nullable|unique:users,mobile_number,'.$id,

            'business_name' => 'required|string|max:255',
            'domain' => 'nullable|string|unique:tenants,domain,'.$tenant->id,
            'sub_domain' => 'nullable|string|unique:tenants,sub_domain,'.$tenant->id,
            'business_email' => 'required|email|unique:tenants,email,'.$tenant->id,
            'business_phone' => 'nullable|string|max:15',
            'pan_number' => 'nullable|string|max:100',
            'gstin' => 'nullable|string|max:15',
            'is_gst' => 'boolean',
            'address' => 'nullable|string',
            'landmark' => 'nullable|string',
            'pincode' => 'nullable|string|max:10',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
            'css_theme' => 'nullable|array',
            'theme' => 'nullable|string',
            'qr_theme' => 'nullable|string',
            'menu_theme' => 'nullable|string',
            'website_color_theme' => 'nullable|string',

        ]);

        $user = User::find($id);
        $data = $request->all();
        if (! empty($request->user_password)) {
            $data['password'] = Hash::make($request->user_password);
        }

        $status = $user->update($data);
        if ($status) {
            $this->createStaffRoleAndPermissionSet($tenant->id);

            $data = [
                'user_id' => $user->id,
                'name' => $validated['business_name'],
                'slug' => $validated['sub_domain'],
                'domain' => $validated['domain'],
                'sub_domain' => $validated['sub_domain'],
                'email' => $validated['business_email'],
                'phone' => $validated['business_phone'],
                'pan_number' => $validated['pan_number'],
                'gstin' => $validated['gstin'],
                'is_gst' => $validated['is_gst'],
                'address' => $validated['address'],
                'landmark' => $validated['landmark'],
                'pincode' => $validated['pincode'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'status' => $validated['status'],
                'css_theme' => $validated['css_theme'],
                'theme' => $validated['theme'] ?? 'webapp',
                'qr_theme' => $validated['qr_theme'] ?? 'qrmenu',
                'menu_theme' => $validated['menu_theme'] ?? 'generalmenu',
                'website_color_theme' =>  $request->input('website_color_theme'),
                 'system_type' => $request->input('system_type'),
            ];

            if ($request->hasFile('qrcodeimage')) {
               
                // Retrieve the file
                $file = $request->file('qrcodeimage');

                // Check if file is valid
                if (! $file || ! $file->isValid()) {

                } else {
                    $imageName = uniqid(time(), true).'.webp';
                    $img = Image::read($file);
                    $img->resize(512, 512, function ($constraint) {
                        $constraint->aspectRatio();
                    });

                    // Create a date-wise folder structure for storing images

                    $imgPath = $tenant->id."/qrcode/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), 'public');

                    $data['qr_code'] = $imgPath;
                }

            }

            // ✅ Process & Upload Image
            if ($request->hasFile('images')) {
              
                // Retrieve the file
                $file = $request->file('images');

                // Check if file is valid
                if (! $file || ! $file->isValid()) {
                } else {
                    $imageName = uniqid(time(), true).'.webp';
                    $img = Image::read($file);
                    
                    // Create a date-wise folder structure for storing images

                    $imgPath = $tenant->id."/logo/{$imageName}";

                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                        'visibility' => 'public',
                        'ContentType' => 'image/webp',
                    ]);

                    $data['logo'] = $imgPath;
                    $tenant->save();
                }
            }
            if ($request->hasFile('favicon')) {
              
                // Retrieve the file
                $file = $request->file('favicon');

                // Check if file is valid
                if (! $file || ! $file->isValid()) {
                } else {

                    $image = $request->file('favicon');
                    $imageName = time().'.'.$image->getClientOriginalExtension();
                    $imgPath = "logos/{$imageName}";

                    Storage::disk('s3')->putFileAs('logos', $image, $imageName, 'public');

                    $data['favicon'] = $imgPath;
                    $tenant->save();
                }
            }

            if ($request->hasFile('dark_logo')) {
               
                // Retrieve the file
                $file = $request->file('dark_logo');

                // Check if file is valid
                if (! $file || ! $file->isValid()) {
                } else {
                    $imageName = uniqid(time(), true).'.webp';
                    $img = Image::read($file);
                   
                    // Create a date-wise folder structure for storing images

                    $imgPath = $tenant->id."/dark_logo/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), 'public');

                    $data['dark_logo'] = $imgPath;
                    $tenant->save();
                }
            }

            $tenant->update($data);

            return [
                'status' => 'success',
                'msg' =>  'Member successfully saved'
                ];
        } else {
            return [
                'status' => 'error',
                'msg' =>  'Error occurred, Please try again!'
                ];
        }
    }


    public function destroy($id)
    {
        $row = User::findOrFail($id);
        
        $status = $row->delete();

        if ($status) {
            $tenant = Tenant::where('user_id', $id)->firstOrFail();
            $tenant->delete();
             return [
                'status' => 'success',
                'msg' =>  'Member successfully deleted'
                ];
        } else {
            return [
                'status' => 'error',
                'msg' =>  'Error occurred, Please try again!'
                ];
        }
    }

    public function createStaffRoleAndPermissionSet($tenantId)
    {
        $role = CrStaffRole::where('tenant_id', $tenantId)
            ->where('name', 'Admin')
            ->whereNull('deleted_at')
            ->first();

            // If role not exists → create
            if (empty($role)) {
                $role = CrStaffRole::create([
                    'tenant_id' => $tenantId,
                    'name' => 'Admin',
                    'status' => 'Active'
                ]);

                // Now assign full permissions
            $modules = $this->modules;
            $permissionColumns = $this->permissionColumns;

            foreach ($modules as $moduleName) {
                $payload = [];

                // Give ALL permissions (1)
                foreach ($permissionColumns as $column) {
                    $payload[$column] = 1;
                }

                $payload['tenant_id'] = $tenantId;
                $payload['role_id'] = $role->id;
                $payload['module_name'] = $moduleName;

                CrRolePermission::updateOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'role_id' => $role->id,
                        'module_name' => $moduleName,
                        'deleted_at' => null,
                    ],
                    $payload
                );
            }
        }

    
    }
   
    
}
