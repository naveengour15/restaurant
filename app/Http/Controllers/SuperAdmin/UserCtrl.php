<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Helpers\BuildSmsHelper;
use App\Http\Controllers\Controller;
use App\Models\CrCategory;
use App\Models\EcomBrand;
use App\Models\EcomCategory;
use App\Models\EcomHomeSection;
use App\Models\EcomProduct;
use App\Models\EcomProductImage;
use App\Models\EcomSlider;
use App\Models\EcomTenant;
use App\Models\Organization;
use App\Models\User;
use App\Models\EcomSocialMediaSettings;
use App\Models\EcomSeoSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\EcomCheckoutSetting;
use GPBMetadata\Google\Api\Billing;

class UserCtrl extends Controller
{
    // public function index(Request $request)
    // {
    //     $limit=$request->input('limit', '10');
    //     $data['users']=User::orderBy('id','DESC')->with('tenant')->paginate($limit)->withQueryString();
    //     //dd($data['users']);
    //     return view('superadmin.user.index', $data);

    // }

    public function index(Request $request)
    {
        $limit = $request->input('limit', '15');
        // $data['users']=User::orderBy('id','DESC')->with('tenant')->paginate($limit)->withQueryString();
        // dd($data['users']);
       // $query = User::with('tenant')->orderBy('id', 'DESC');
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

            $tenant = EcomTenant::create($data);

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

            return redirect()->route('superadmin.users.index')->with('success', 'User successfully saved');
        } else {
            return redirect()->route('superadmin.users.index')->with('error', 'Error occurred, Please try again!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data['projects'] = [];

        $data['user'] = User::with('organization')->findOrFail($id);

        return view('superadmin.user.show', $data);
    }

    public function orders($id)
    {
        $data['user'] = User::findOrFail($id);

        return view('superadmin.user.show', $data);
    }

    public function notifications($id)
    {
        $data['user'] = User::findOrFail($id);

        return view('superadmin.user.show', $data);
    }

    public function activities($id)
    {
        $data['user'] = User::findOrFail($id);

        return view('superadmin.user.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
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
        $ecomTenant = EcomTenant::where('user_id', $id)->first();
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
                    // $img->resize(512, 512, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // });

                    // Create a date-wise folder structure for storing images

                    // $imgPath = "logos/{$imageName}";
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

            // if ($request->hasFile('favicon')) {
            //     // $file = $request->file('images');

            //     // Retrieve the file
            //     $file = $request->file('favicon');

            //     // Check if file is valid
            //     if (!$file || !$file->isValid()) {
            //     } else {

            //         $image = $request->file('favicon');
            //         $imageName = time() . '.' . $image->getClientOriginalExtension();
            //         // $imgPath = "logos/{$imageName}";
            //         $imgPath = $ecomTenant->id . "/favicon/{$imageName}";

            //         Storage::disk('s3')->putFileAs('logos', $image, $imageName, 'public');

            //         $data['favicon'] = $imgPath;
            //          $ecomTenant->save();
            //     }
            // }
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
                // $file = $request->file('images');

                // Retrieve the file
                $file = $request->file('dark_logo');

                // Check if file is valid
                if (! $file || ! $file->isValid()) {
                } else {
                    $imageName = uniqid(time(), true).'.webp';
                    $img = Image::read($file);
                    // $img->resize(512, 512, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // });

                    // Create a date-wise folder structure for storing images

                    // $imgPath = "logos/{$imageName}";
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

    public function synkStore(Request $request)
    {
        $to_tenant = EcomTenant::where('id', $request->to_tenant_id)->first();
        if (! $to_tenant) {
            return redirect()->back()->with('error', 'To Tenant not found');
        }
        $tenant = EcomTenant::where('id', $request->from_tenant_id)->first();
        if (! $tenant) {
            return redirect()->back()->with('error', 'From Tenant not found');
        }
        $sections = $tenant->sections()
            ->orderBy('type', 'asc')
            ->get();

        foreach ($sections as $section) {
            $sectionData = [
                'tenant_id' => $to_tenant->id,
                'title' => $section->title,
                'type' => $section->type,
                'display' => $section->display,
                'status' => $section->status,
                'order_number' => $section->order_number,
            ];
            $newSection = EcomHomeSection::where('tenant_id', $to_tenant->id)
                ->where('title', $section->title)
                ->where('type', $section->type)
                ->first();
            if ($newSection) {

            } else {
                // Create the section for the new tenant
                $newSection = EcomHomeSection::create($sectionData);
            }

            if ($section->type == 'category') {
                $categories = EcomCategory::where('tenant_id', $tenant->id)
                    ->where('home_section_id', $section->id)
                    ->get();

                foreach ($categories as $category) {
                    $existingCategory = EcomCategory::where('tenant_id', $to_tenant->id)
                        ->where('name', $category->name)
                        ->first();

                    if ($existingCategory) {
                        // Just update the home_section_id
                        $existingCategory->update([
                            'home_section_id' => $newSection->id ?? null,
                        ]);
                    } else {
                        // Create a new category
                        EcomCategory::create([
                            'tenant_id' => $to_tenant->id,
                            'home_section_id' => $newSection->id ?? null,
                            'name' => $category->name,
                            'slug' => Str::slug(uniqid().$category->name),
                            'photo' => $category->photo,
                            'status' => $category->status,
                            'summary' => $category->summary,
                            'demo_category_id' => $category->demo_category_id,
                        ]);

                    }
                }
            }
            if ($section->type == 'brand') {
                $brands = EcomBrand::where('tenant_id', $tenant->id)
                    ->where('home_section_id', $section->id)
                    ->get();

                //     dd($brands);

                foreach ($brands as $brand) {
                    $existingBrand = EcomBrand::where('tenant_id', $to_tenant->id)
                        ->where('name', $brand->name)
                        ->first();
                    if ($existingBrand) {
                        // Just update the home_section_id

                        $existingBrand->update([
                            'home_section_id' => $newSection->id,
                        ]);
                    } else {

                        // Create a new brand
                        EcomBrand::create([
                            'tenant_id' => $to_tenant->id,
                            'home_section_id' => $newSection->id,
                            'name' => $brand->name,
                            'slug' => Str::slug(uniqid().$brand->name),
                            'photo' => $brand->photo,
                            'status' => $brand->status,
                            'summary' => $brand->summary,
                            'demo_brand_id' => $brand->demo_brand_id,
                        ]);

                    }
                }
            }
            if ($section->type == 'slider') {

                $sliders = EcomSlider::where('tenant_id', $tenant->id)
                    ->where('home_section_id', $section->id)
                    ->get();

                foreach ($sliders as $slider) {
                    $existingSlider = EcomSlider::where('tenant_id', $to_tenant->id)
                        ->where('title', $slider->title)
                        ->first();

                    if ($existingSlider) {
                        // Update home_section_id if needed
                        $existingSlider->update([
                            'home_section_id' => $newSection->id ?? null,
                        ]);
                    } else {
                        // Create new slider
                        EcomSlider::create([
                            'tenant_id' => $to_tenant->id,
                            'home_section_id' => $newSection->id ?? null,
                            'title' => $slider->title,
                            'image' => $slider->image,
                            'type' => $slider->type,
                            'device' => $slider->device,
                            'redirect_url' => $slider->redirect_url,
                            'status' => $slider->status,
                            'position' => $slider->position,
                        ]);
                    }
                }
            }
            if ($section->type == 'product') {
                $products = EcomProduct::where('tenant_id', $tenant->id)
                    ->where('home_section_id', $section->id)
                    ->with([
                        'brand',
                        'category',
                    ])
                    ->get();

                foreach ($products as $product) {
                    $existingProduct = EcomProduct::where('tenant_id', $to_tenant->id)
                        ->where('title', $product->title)
                        ->first();

                    if ($existingProduct) {
                        // Update home_section_id if needed
                        $existingProduct->update([
                            'home_section_id' => $newSection->id ?? null,
                        ]);
                    } else {
                        // Create new product

                        $slug = uniqid().'-'.Str::slug($product->title);

                        $data = [
                            'tenant_id' => $to_tenant->id,
                            'title' => $product->title,
                            'slug' => $slug,
                            'summary' => $product->summary,
                            'description' => $product->description,
                            'photos' => $product->photos,
                            'modelno' => $product->modelno,
                            'sku' => $product->sku,
                            'isbn_upc_barcode' => $product->isbn_upc_barcode,
                            'sale_price' => $product->sale_price ?? 0,
                            'compare_price' => $product->compare_price ?? 0,
                            'buy_price' => $product->buy_price ?? 0,
                            'item_size' => $product->item_size,
                            'available_stock' => $product->available_stock,
                            'subtrack_stock' => $product->subtrack_stock,
                            'stock_status' => $product->stock_status,
                            'min_item_order' => $product->min_item_order,
                            'maximum_item_order' => $product->maximum_item_order,
                            'stock_avaliable_date' => $product->stock_avaliable_date,
                            'is_variant' => $product->is_variant,
                            'variant' => $product->variant,
                            'specifications' => $product->specifications,
                            'tags' => $product->tags,
                            'shipping_charge' => $product->shipping_charge,
                            'length' => $product->length,
                            'breadth' => $product->breadth,
                            'height' => $product->height,
                            'weight' => $product->weight,
                            'status' => $product->status,
                            'demo_product_id' => $product->demo_product_id, // Store reference
                            'home_section_id' => $newSection->id ?? null,
                        ];

                        if ($product->brand) {
                            $existingBrand = EcomBrand::where('tenant_id', $to_tenant->id)
                                ->where('name', $product->brand->name)
                                ->first();

                            if ($existingBrand) {
                                // Just update the home_section_id
                                $data['brand_id'] = $brand->id;
                            } else {
                                // Create a new brand
                                $newBrand = EcomBrand::create([
                                    'tenant_id' => $to_tenant->id,
                                    'home_section_id' => $newSection->id ?? null,
                                    'name' => $product->brand->name,
                                    'slug' => Str::slug(uniqid().$product->brand->name),
                                    'photo' => $product->brand->photo,
                                    'status' => $product->brand->status,
                                    'summary' => $product->brand->summary,
                                    'demo_brand_id' => $product->brand->demo_brand_id,
                                ]);
                                $data['brand_id'] = $newBrand->id;

                            }

                        }
                        if (! empty($product->category)) {
                            $existingCategory = EcomCategory::where('tenant_id', $to_tenant->id)
                                ->where('name', $category->name)
                                ->first();

                            if ($existingCategory) {
                                // Just update the home_section_id
                                $data['cat_id'] = $existingCategory->id;
                            } else {
                                // Create a new category
                                $newCategory = EcomCategory::create([
                                    'tenant_id' => $to_tenant->id,
                                    'home_section_id' => $newSection->id ?? null,
                                    'name' => $category->name,
                                    'slug' => Str::slug(uniqid().$category->name),
                                    'photo' => $category->photo,
                                    'status' => $category->status,
                                    'summary' => $category->summary,
                                    'demo_category_id' => $category->demo_category_id,
                                ]);
                                $data['cat_id'] = $newCategory->id;

                            }
                        }

                        // Create New Ecom Product
                        $newproduct = EcomProduct::create($data);

                        // Process Photos if Available
                        if (! empty($product->photos) && is_array($product->photos) && count($product->photos) > 0) {
                            foreach ($product->photos as $img) {
                                EcomProductImage::create([
                                    'tenant_id' => $to_tenant->id,
                                    'product_id' => $newproduct->id,
                                    'image_path' => $img['image'] ?? null,  // Ensure correct key access
                                    'thumbnail_image_path' => $img['thumbnail'] ?? null,
                                ]);
                            }
                        }

                    }
                }
            }
        }

        return redirect()->route('superadmin.users.index')->with('success', 'Synk Successfully');

    }

    public function tenantList(Request $request, $id)
    {
        $data['tenant'] = EcomTenant::findOrFail($id);

        // Search filter
        $search = $request->input('search');

        $data['users'] = EcomTenant::when($search, function ($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%');
        })
            ->orderBy('name')
            ->paginate(10); // adjust per page if needed

        $data['search'] = $search; // pass to view for form value

        return view('superadmin.user.tenantlist', $data);
    }

    public function editSeo($tenantId)
    {
        $tenant = EcomTenant::findOrFail($tenantId);
        $seoSetup = EcomSeoSetup::where('tenant_id', $tenantId)->first();

        return view('superadmin.user.seo_edit', compact('tenant', 'seoSetup'));
    }

    public function updateSeo(Request $request, $tenantId)
    {
        $request->validate([
            'seo_title' => 'nullable|string',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
        ]);

        $tenant = EcomTenant::findOrFail($tenantId);
        $tenant->update([
            'seo_title' => $request->seo_title,
            'seo_description' => $request->seo_description,
            'seo_keywords' => $request->seo_keywords,
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'SEO details updated successfully.');
    }

    public function updateSeoSetup(Request $request, $tenantId)
    {
     $rules = [
                'google_search_console' => ['nullable', function ($attr, $value, $fail) {
                    if (!$this->isValidScript($value)) {
                        $fail('Google Search Console must contain valid script or meta tag only.');
                    }
                }],
                'google_analytics_ga4' => ['nullable', function ($attr, $value, $fail) {
                    if (!$this->isValidScript($value)) {
                        $fail('Google Analytics must contain valid script only.');
                    }
                }],
                'google_tag_manager' => ['nullable', function ($attr, $value, $fail) {
                    if (!$this->isValidScript($value)) {
                        $fail('Google Tag Manager must contain valid script only.');
                    }
                }],
                'bing_webmaster_tools' => ['nullable', function ($attr, $value, $fail) {
                    if (!$this->isValidScript($value)) {
                        $fail('Bing Webmaster Tools must contain valid script or meta tag only.');
                    }
                }],
                'google_merchant_center' => ['nullable', function ($attr, $value, $fail) {
                    if (!$this->isValidScript($value)) {
                        $fail('Google Merchant Center must contain valid script only.');
                    }
                }],
                'pagespeed_insights_api' => ['nullable', function ($attr, $value, $fail) {
                    if (!$this->isValidScript($value)) {
                        $fail('PageSpeed Insights field must contain valid script only.');
                    }
                }],
            
               'robots'  => ['nullable', 'string'],
               'sitemap' => ['nullable', 'string'],
            ];
            $data = $request->validate($rules);

        
            // REQUIRED: tenant_id insert/update ke liye
            $data['tenant_id'] = $tenantId;

            EcomSeoSetup::updateOrCreate(
                ['tenant_id' => $tenantId],
                $data
            );

            return redirect()
                ->route('superadmin.users.seo.edit', $tenantId)
                ->with('success', 'SEO scripts updated successfully.');
    }

    
    private function isValidScript($value): bool
    {
        if (empty($value)) {
                return true;
         }
        $value = trim($value);
        return preg_match(
                '/<(script|meta|noscript)[\s\S]*?>[\s\S]*?<\/(script|noscript)>|<meta[^>]+>/i',
                $value
        );
    }

    public function changeStatus(Request $request, $id)
    {
        $option = $request->payment_option;

        if ($option == 'active') {
            EcomTenant::where('id', $id)->update(['payment_option' => 'active']);
        } else {
            EcomTenant::where('id', $id)->update(['payment_option' => 'inactive']);
        }

        return redirect()->back()->with('success', 'Payment option updated successfully.');
    }

    public function changeStoreStatus(Request $request, $id)
    {
        $option = $request->store_status;
        $tenant =  EcomTenant::where('id', $id)->first();
        $user =  User::where('id', $tenant->user_id)->first();
        if ($option == 'active') {
            EcomTenant::where('id', $id)->update(['store_status' => 'active']);
            BuildSmsHelper::sendStoreActivation($tenant, $user);

        } else {
            EcomTenant::where('id', $id)->update(['store_status' => 'inactive']);
            BuildSmsHelper::sendStoreDeactivation($tenant, $user);
        }

        return redirect()->back()->with('success', 'Store status updated successfully.');
    }


    public function notificationSetting($id)
    {
        $tenant = EcomTenant::findOrFail($id);
        $setting = EcomSocialMediaSettings::where('tenant_id', $id)->first();
           $checkoutSetting = EcomCheckoutSetting::where('tenant_id', $id)->first();
        return view('superadmin.user.notification_setting', compact('tenant', 'setting','checkoutSetting'));
    }

    
    public function storeMail(Request $request)
    {
        $validated = $request->validate([
            'tenant_id'            => 'required',
            'mail_host'            => 'required|string|max:255',
            'mail_port'            => 'required',
            'mail_user_name'       => 'required|string|max:255',
            'mail_password'        => 'required|string|max:255',
            'mail_encription_type' => 'required|string',
            'mail_from_name'       => 'required|string|max:255',
            'mail_limit'           => 'nullable|integer',
        ]);

        $validated['mail_limit']   = $validated['mail_limit']   ?? 0;
        try {
            DB::beginTransaction();

            $ecomTenant = EcomTenant::where('id', $validated['tenant_id'])->first();

            if (!$ecomTenant) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tenant not found'
                ], 404);
            }

            // Create first time or update later
            $mailSetting = EcomSocialMediaSettings::updateOrCreate(
                ['tenant_id' => $validated['tenant_id']], // condition
                $validated                             // data
            );

            DB::commit();

            Log::info('Mail settings saved successfully', [
                'tenant_id' => $validated['tenant_id'],
                'id' => $mailSetting->id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Mail settings saved successfully',
            ], 200);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Error saving mail settings', [
                'tenant_id' => $request->tenant_id ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while saving mail settings'
            ], 500);
        }
    }

    public function storeWhatsapp(Request $request)
    {
        $validated = $request->validate([
            'tenant_id'                => 'required',
            'whatsapp_api_url'         => 'required|string|max:255',
            'whatsapp_api_key'         => 'required|string',
            'whatsapp_bussiness_number'=> 'required|string|max:255',
            'whatsapp_phone_id'        => 'required|string|max:255',
            'whatsapp_limit'           => 'nullable|integer',
        ]);

        $validated['whatsapp_limit']   = $validated['whatsapp_limit']   ?? 0;

        try {
            DB::beginTransaction();

            $ecomTenant = EcomTenant::where('id', $validated['tenant_id'])->first();

            if (!$ecomTenant) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tenant not found'
                ], 404);
            }

            // Create first time or update later
            $mailSetting = EcomSocialMediaSettings::updateOrCreate(
                ['tenant_id' => $validated['tenant_id']], // condition
                $validated                             // data
            );

            DB::commit();

            Log::info('Whatsapp settings saved successfully', [
                'tenant_id' => $validated['tenant_id'],
                'id' => $mailSetting->id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Whatsapp settings saved successfully',
            ], 200);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Error saving whatsapp settings', [
                'tenant_id' => $request->tenant_id ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while saving whatsapp settings'
            ], 500);
        }
    }

    
    public function storeSMS(Request $request)
    {
        $validated = $request->validate([
            'tenant_id'       => 'required',
            'sms_api_key'     => 'required|string',
            'sms_sender_id'   => 'required|string|max:255',
            'sms_entity_id'   => 'required|string|max:255',
            'sms_template_id' => 'required|string|max:255',

            'sms_route'       => 'nullable|integer',
            'sms_channel'     => 'nullable|integer',
            'sms_dcs'         => 'nullable|integer',
            'flash_sms'       => 'nullable|integer',
            'sms_limit'       => 'nullable|integer',
        ]);

        // Set defaults
        $validated['sms_route']   = $validated['sms_route']   ?? 8;
        $validated['sms_channel'] = $validated['sms_channel'] ?? 2;
        $validated['sms_dcs']     = $validated['sms_dcs']     ?? 0;
        $validated['flash_sms']   = $validated['flash_sms']   ?? 0;
        $validated['sms_limit']   = $validated['sms_limit']   ?? 0;

        try {
            DB::beginTransaction();

            $ecomTenant = EcomTenant::where('id', $validated['tenant_id'])->first();

            if (!$ecomTenant) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tenant not found'
                ], 404);
            }

            // Create first time or update later
            $mailSetting = EcomSocialMediaSettings::updateOrCreate(
                ['tenant_id' => $validated['tenant_id']], // condition
                $validated                             // data
            );

            DB::commit();

            Log::info('Sms settings saved successfully', [
                'tenant_id' => $validated['tenant_id'],
                'id' => $mailSetting->id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Sms settings saved successfully',
            ], 200);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Error saving sms settings', [
                'tenant_id' => $request->tenant_id ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while saving sms settings'
            ], 500);
        }
    }
    
    public function storeGatewayCharges(Request $request)
    {
        $validated = $request->validate([
            'tenant_id'       => 'required',
            'gateway_charges' => 'required',
        ]);

        try {
            DB::beginTransaction();

            $ecomTenant = EcomTenant::where('id', $validated['tenant_id'])->first();

            if (!$ecomTenant) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tenant not found'
                ], 404);
            }
            // Create first time or update later
            $mailSetting = EcomSocialMediaSettings::updateOrCreate(
                ['tenant_id' => $validated['tenant_id']], // condition
                $validated                             // data
            );

            DB::commit();

            Log::info('Gateway settings saved successfully', [
                'tenant_id' => $validated['tenant_id'],
                'id' => $mailSetting->id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Gateway settings saved successfully',
            ], 200);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Error saving gateway settings', [
                'tenant_id' => $request->tenant_id ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while saving gateway settings'
            ], 500);
        }
    }



   public function updateStatus(Request $request, $tenantId)
    {
        $request->validate([
            'type' => 'required|in:mail,whatsapp,sms,gateway',
            'status' => 'required|in:active,inactive',
        ]);

        $setting = EcomSocialMediaSettings::firstOrCreate(
            ['tenant_id' => $tenantId]
        );

        switch ($request->type) {
            case 'mail':
                $setting->mail_status = $request->status;
                break;

            case 'whatsapp':
                $setting->whatsapp_status = $request->status;
                break;

            case 'sms':
                $setting->sms_status = $request->status;
                break;

            // case 'gateway':
            //     $setting->gateway_charges_status = $request->status;
            //     break;
        }

        $setting->save();

        return back()->with('success', ucfirst($request->type).' status updated');
    }


    

public function updateCheckoutSetting(Request $request, $tenantId)
{
    $request->validate([
        'field' => 'required',
        'status' => 'required|in:active,inactive',
    ]);

    $setting = EcomCheckoutSetting::firstOrCreate(
        ['tenant_id' => $tenantId],
        []
    );

    $setting->update([
        $request->field => $request->status
    ]);

    return back()->with('success', 'Checkout option updated');
}


    // <------ end ------>

}
