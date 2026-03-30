<?php

namespace App\Repositories\Admin;

use App\Models\HomeBanner;
use App\Models\CrCategory;
use App\Models\CrSubCategory;
use App\Models\CrItem;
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
        $tenantId = optional($authUser->tenant)->id;

        $query = HomeBanner::with(['category', 'subCategories', 'items'])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at');

        // Filters
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');

        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'ascending':
                $query->orderBy('name', 'asc');
                break;
            case 'descending':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        return [
            'filters' => [
                'category_id' => $request->category_id,
                'status' => $request->status,
                'sort' => $sort,
            ],
            'sort_label' => ucfirst($sort),
            'filter_home_banners' => HomeBanner::where('tenant_id', $tenantId)
                ->whereNull('deleted_at')
                ->orderBy('name')
                ->get(['id', 'name']),
            'categories' => CrCategory::where('tenant_id', $tenantId)->get(),
            'subCategories' => CrSubCategory::where('tenant_id', $tenantId)->get(),
            'items' => CrItem::where('tenant_id', $tenantId)->get(),
            'list' => $query->get(),
        ];
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'category_id' => 'required',
            
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => $validator->errors()->first()
            ];
        }

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        // Unique check
        $exists = HomeBanner::where('name', $request->name)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->exists();

        if ($exists) {
            return [
                'status' => 'error',
                'msg' => 'Home Banner already exists'
            ];
        }

        $homeBanner = HomeBanner::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'item_id' => $request->item_id,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        // Image Upload
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
            $homeBanner->update(['image' => $imagePath]);
        }

        // Log
        $this->actionLogRepository->storeHomeBannerActionLog(new Request([
            'table_name' => 'home_banners',
            'table_id' => $homeBanner->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId,
        ]));

        return [
            'status' => 'success',
            'msg' => 'Home Banner saved successfully'
        ];
    }

    /**
     * EDIT
     */
    public function edit($id)
    {
        $detail = HomeBanner::find($id);

        if (!$detail) {
            return [
                'status' => 'error',
                'msg' => 'Home Banner not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => [
                'id' => $detail->id,
                'name' => $detail->name,
                'category_id' => $detail->category_id,
                'sub_category_id' => $detail->sub_category_id,
                'item_id' => $detail->item_id,
                'image' => $detail->image,
                'status' => $detail->status,
            ]
        ];
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'category_id' => 'required',
            'status' => 'required|in:Active,InActive',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => $validator->errors()->first()
            ];
        }

        $homeBanner = HomeBanner::find($id);

        if (!$homeBanner) {
            return [
                'status' => 'error',
                'msg' => 'Home Banner not found'
            ];
        }

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $data = [
            'name' => $request->name,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'item_id' => $request->item_id,
            'status' => $request->status,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ];

        // Image update
        if ($request->hasFile('image')) {

            // delete old
            if ($homeBanner->image) {
                Storage::disk('s3')->delete($homeBanner->image);
            }

            $data['image'] = $this->uploadImage($request->file('image'));
        }

        $homeBanner->update($data);

        // Log
        $this->actionLogRepository->storeHomeBannerActionLog(new Request([
            'table_name' => 'home_banners',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId,
        ]));

        return [
            'status' => 'success',
            'msg' => 'Home Banner updated successfully'
        ];
    }

    /**
     * DELETE
     */
    public function destroy(Request $request, $id)
    {
        $homeBanner = HomeBanner::find($id);

        if (!$homeBanner) {
            return back()->with('error', 'Not found');
        }

        if ($homeBanner->image) {
            Storage::disk('s3')->delete($homeBanner->image);
        }

        $homeBanner->delete();

        return back()->with('success', 'Deleted successfully');
    }

    /**
     * IMAGE UPLOAD HELPER
     */
    private function uploadImage($file)
    {
        $imageName = uniqid() . '.webp';

        $img = Image::read($file)
            ->resize(300, 300, function ($constraint) {
                $constraint->aspectRatio();
            })
            ->toWebp(90);

        $path = "chalorestaurant/home_banners/" . $imageName;

        Storage::disk('s3')->put($path, (string) $img->encode(), [
            'visibility' => 'public',
            'ContentType' => 'image/webp',
        ]);

        return $path;
    }

        public function getSubCategories($category_id)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        return CrSubCategory::where('tenant_id', $tenantId)
            ->where('category_id', $category_id)
            ->get();
    }
        public function statusUpdate(Request $request, $id)
            {
                $category = HomeBanner::find($id);

                if (!$category) {
                    return back()->with('error', 'Category not found');
                }

                // toggle logic
                $category->status = $category->status === 'Active' ? 'InActive' : 'Active';
                $category->save();

                return back()->with('success', 'Status updated successfully');
            }
   
}