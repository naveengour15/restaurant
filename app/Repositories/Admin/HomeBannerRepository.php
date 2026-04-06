<?php

namespace App\Repositories\Admin;
use App\Models\HomeBanner;
use App\Models\CrCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;

class HomeBannerRepository implements HomeBannerRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    /**
     * LIST
     */
    public function index(Request $request)
    {
       
         $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        // Base query
        $banners = HomeBanner::with('category')
          ->where('tenant_id', $tenantId)
            ->get(); 

        $collection = collect($banners);

        //  SEARCH (banner name + category name)
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $collection = $collection->filter(function ($banner) use ($search) {
                return str_contains(strtolower($banner->name), $search) ||
                    ($banner->category && str_contains(strtolower($banner->category->category_name), $search));
            });
        }

        // STATUS FILTER
        if ($request->filled('status') && in_array($request->status, ['active','inactive'])) {
            $collection = $collection->where('status', $request->status);
        }

        //  CATEGORY FILTER
        if ($request->filled('category_id')) {
            $collection = $collection->where('category_id', $request->category_id);
        }

        if ($request->filled('end_time')) {
            $collection = $collection->where('end_time', $request->end_time);
        }

        //  SORTING
        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $collection = $collection->sortByDesc('created_at');
        } elseif ($sort == 'oldest') {
            $collection = $collection->sortBy('created_at');
        } elseif ($sort == 'ascending') {
            $collection = $collection->sortBy('name');
        } elseif ($sort == 'descending') {
            $collection = $collection->sortByDesc('name');
        }

        //  FILTER DATA (UI ke liye)
        $data['filters'] = [
            'search' => $request->search,
            'status' => $request->status,
            'category_id' => $request->category_id,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'sort' => $sort
        ];

        $data['sort_label'] = ucfirst($sort);

        // FINAL LIST
        $data['list'] = $collection->values();

        // CATEGORY DROPDOWN
       
        $data['categories'] = CrCategory::where('tenant_id', $tenantId)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->get();

            $data['filter_categories'] = CrCategory::where('tenant_id', $tenantId)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->get();
                    
        return $data;
    }

  

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'image' => 'image'
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => $validator->errors()->first()
            ];
        }

        $authUser = Auth::user();

        //  FIX: tenant relation use karo
        $tenantId = optional($authUser->tenant)->id;

        if (!$tenantId) {
            return [
                'status' => 'error',
                'msg' => 'Tenant not found'
            ];
        }

        $data = [];
        $data['name'] = $request->name;
        $data['category_id'] = $request->category_id;
       

        // FIXED
        $data['tenant_id'] = $tenantId;

        $data['updated_by_id'] = $authUser->id;
        $data['updated_by_name'] = $authUser->name;
        $data['updated_by_role_id'] = $authUser->updated_by_role_id;

        // optional but recommended
        $data['status'] = 'active';

        // Image Upload
        // if ($request->hasFile('image')) {
        //     $file = $request->file('image');

        //     $imageName = uniqid().'.webp';

        //     $img = Image::read($file);
        //     $img->resize(300, 200, function ($constraint) {
        //         $constraint->aspectRatio();
        //     });

        //     $img->toWebp(90);

        //     $path = "chalorestaurant/banners/".$imageName;

        //     Storage::disk('s3')->put($path, (string) $img->encode(), [
        //         'visibility' => 'public',
        //         'ContentType' => 'image/webp',
        //     ]);

        //     $data['image'] = $path;
        // }
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // Generate a unique file name with the original extension
            $imageName = uniqid() . '.' . $file->getClientOriginalExtension();

            // Define path where the file will be stored
            $path = "chalorestaurant/banners/" . $imageName;

            // Upload the file to S3 as-is
            Storage::disk('s3')->putFileAs(
                'chalorestaurant/banners',
                $file,
                $imageName,
                [
                    'visibility' => 'public',
                    'ContentType' => $file->getMimeType(),
                ]
            );

            // Save the path to the database
            $data['image'] = $path;
        }

        HomeBanner::create($data);

        return [
            'status' => 'success',
            'msg' => 'Banner created successfully'
        ];
    }
	
	
    public function edit($id)
    {
        $banner = HomeBanner::find($id);

        if (!$banner) {
            return [
                'status' => 'error',
                'msg' => 'Banner not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => $banner
        ];
    }

    public function update(Request $request, $id)
    {
        $banner = HomeBanner::find($id);

        if (!$banner) {
            return [
                'status' => 'error',
                'msg' => 'Banner not found'
            ];
        }

        $banner->name = $request->name;
        $banner->category_id = $request->category_id;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $imageName = uniqid().'.webp';

            $img = Image::read($file);
            $img->resize(300, 200, function ($constraint) {
                $constraint->aspectRatio();
            });

            $img->toWebp(90);

            $path = "chalorestaurant/home-banners/".$imageName;

            Storage::disk('s3')->put($path, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);

            $banner->image = $path;
        }

        $banner->save();

        return [
            'status' => 'success',
            'msg' => 'Banner updated successfully'
        ];
    }

    public function delete(Request $request, $id)
    {
        HomeBanner::find($id)?->delete();

        return [
            'status' => 'success',
            'msg' => 'Deleted successfully'
        ];
    }


  
        public function statusUpdate(Request $request, $id)
        {
            $banner = HomeBanner::find($id);

            if (!$banner) {
                return [
                    'status' => 'error',
                    'msg' => 'Banner not found'
                ];
            }

            // ENUM ke according toggle
            $banner->status = ($banner->status == 'Active') ? 'InActive' : 'Active';
            $banner->save();

            return [
                'status' => 'success',
                'msg' => 'Status updated successfully',
                'new_status' => $banner->status
            ];
        }
    /**************************** END ****************************/    
}