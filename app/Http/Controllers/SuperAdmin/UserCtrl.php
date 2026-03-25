<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class UserCtrl extends Controller
{

    public function index(Request $request)
    {
        $limit = $request->input('limit', '15');
      
        $query = User::with('tenant.latestBilling')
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

        return view('superadmin.user.index', $data);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['organizations'] = Organization::orderBy('id', 'DESC')->get();
        $data['allusers'] = User::all();

        return view('superadmin.user.create', $data);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile_number' => 'required|unique:users,mobile_number',

            'business_name' => 'required|string|max:255',
            'business_email' => 'required|email|unique:ecom_tenants,email',
            'business_phone' => 'required|string|max:15',
            'domain' => 'required|string|unique:ecom_tenants,domain',
            'sub_domain' => 'required|string|unique:ecom_tenants,sub_domain',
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
                'css_theme' => $validated['css_theme'],
            ];

            $tenant = Tenant::create($data);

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
                    $tenant->update($data);
                }

            }
           

            return redirect()->route('superadmin.users.index')->with('success', 'User successfully saved');
        } else {
            return redirect()->route('superadmin.users.index')->with('error', 'Error occurred, Please try again!');
        }
    }

    public function show($id)
    {
        $data['projects'] = [];

        $data['user'] = User::with('organization')->findOrFail($id);

        return view('superadmin.user.show', $data);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $data['user'] = $user;
        $data['organizations'] = Organization::orderBy('id', 'DESC')->get();

        //   $data['allusers']=User::whereNotIn('id',[$id])->get();
        $tenant = EcomTenant::where('user_id', $id)->first();
        if (! $tenant) {
            EcomTenant::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->name,
                'phone' => $user->phone,

            ]);
        }
        $data['tenant'] = EcomTenant::where('user_id', $id)->first();

        return view('superadmin.user.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $ecomTenant = Tenant::where('user_id', $id)->first();
        $validated = $request->validate([
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'mobile_number' => 'nullable|unique:users,mobile_number,'.$id,

            'business_name' => 'required|string|max:255',
            'domain' => 'nullable|string|unique:ecom_tenants,domain,'.$ecomTenant->id,
            'sub_domain' => 'nullable|string|unique:ecom_tenants,sub_domain,'.$ecomTenant->id,
            'business_email' => 'required|email|unique:ecom_tenants,email,'.$ecomTenant->id,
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

        ]);

        $user = User::find($id);

        $data = $request->all();
        if (! empty($request->user_password)) {
            $data['password'] = Hash::make($request->user_password);
        }

        // $status=$user->fill($data)->save();
        $status = $user->update($data);
        if ($status) {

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
                'theme' => $validated['theme'],

            ];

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

                    $imgPath = $ecomTenant->id."/qrcode/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), 'public');

                    $data['qr_code'] = $imgPath;
                }

            }

            // ✅ Process & Upload Image
            if ($request->hasFile('images')) {
                // $file = $request->file('images');

                // Retrieve the file
                $file = $request->file('images');

                // Check if file is valid
                if (! $file || ! $file->isValid()) {
                } else {
                    $imageName = uniqid(time(), true).'.webp';
                    $img = Image::read($file);
                   
                    $imgPath = $ecomTenant->id."/logo/{$imageName}";

                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                        'visibility' => 'public',
                        'ContentType' => 'image/webp',
                    ]);

                    $data['logo'] = $imgPath;
                    $ecomTenant->save();
                }
            }

          
            if ($request->hasFile('favicon')) {
                // $file = $request->file('images');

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
                    $ecomTenant->save();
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

                    $imgPath = $ecomTenant->id."/dark_logo/{$imageName}";
                    // Store the file on S3
                    $img->toWebp(quality: 90);
                    Storage::disk('s3')->put($imgPath, (string) $img->encode(), 'public');

                    $data['dark_logo'] = $imgPath;
                    $ecomTenant->save();
                }
            }

            $ecomTenant->update($data);

            return redirect()->route('superadmin.users.index')->with('success', 'Member successfully saved');
        } else {
            return redirect()->route('superadmin.users.index')->with('error', 'Error occurred, Please try again!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $row = User::findOrFail($id);
        $status = $row->delete();
        if ($status) {

            return redirect()->route('superadmin.users.index')->with('error', 'Member successfully deleted');
        } else {
            return redirect()->route('superadmin.users.index')->with('error', 'Error occurred, Please try again!');
        }
    }

   

    // <------ end ------>

}
