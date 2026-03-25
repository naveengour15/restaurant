<?php

namespace App\Repositories\Admin;

use App\Models\CrMainCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;

class MainCategoryRepository implements MainCategoryRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $query = CrMainCategory::with('tenant')->withCount(['items as total_items'])->where('tenant_id', $tenantId)->whereNull('deleted_at');

        if ($request->filled('category_id')) {
            $query->where('id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'newest');
        if (! in_array($sort, ['newest', 'oldest', 'ascending', 'descending'])) {
            $sort = 'newest';
        }

        if ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'ascending') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'descending') {
            $query->orderBy('name', 'desc');
        }

        $data['filters'] = [
            'category_id' => $request->category_id,
            'status' => $request->status,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);

        $data['filter_categories'] = CrMainCategory::orderBy('name', 'asc')
            ->where('tenant_id', $tenantId)->whereNull('deleted_at')
            ->get(['id', 'name']);

        // Removed pagination here
        $data['list'] = $query->get();

        return $data;
    }

    //   public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required'
    //     ]);

    //     $response = array();
    //     if ($validator->fails()) {
    //         $valErrors = '';
    //         foreach ($validator->messages()->getMessages() as $field_name => $messages)
    //         {
    //             foreach($messages AS $message) {
    //                 $valErrors .= $message.', ';
    //             }
    //         }

    //         $response['status']='error';
    //         $response['msg']=rtrim($valErrors,', ');
    //         return $response;
    //     }

    //     $authUser = Auth::user();
    //     $tenant = $authUser->tenant;
    //     $tenantId = $tenant ? $tenant->id : null;

    //     $checkUnique = CrMainCategory::where(['name'=>$request['name'],'status'=>'active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

    //     if(!empty($checkUnique)){
    //         $response['status']='error';
    //         $response['msg']='Category already exist';
    //         return $response;
    //     }

    //     // Prepare data array
    //     $data = [];
    //     $data['name'] = $request->input('name');
    //     $data['tenant_id'] = $tenantId;
    //     $data['updated_by_id'] = $authUser->id;
    //     $data['updated_by_name'] = $authUser->name;
    //     $data['updated_by_role_id'] = $authUser->updated_by_role_id;
    //     $data['start_time'] = $request->start_time ?? null;
    //     $data[ 'end_time'] = $request->end_time ?? null;

    //     if($request->hasFile('image'))
    //     {
    //         $validator = Validator::make($request->all(), [
    //             'image' => 'required|image|mimes:jpg,png,gif,jpeg|max:5120'
    //         ],[
    //             'image.mimes' => 'Images must have format (JPEG, PNG, JPG, GIF)',
    //             'image.max' => 'Image size not greater than 5 MB'
    //         ]);

    //         if($validator->fails()){
    //             $response['status'] = 'error';
    //             $response['msg'] = $validator->errors()->first();
    //             return $response;
    //         }

    //         $file = $request->file('image');
    //         $destinationPath = public_path('main_category');
    //         if(!file_exists($destinationPath)){
    //             mkdir($destinationPath, 0755, true);
    //         }
    //         $extension = $file->getClientOriginalExtension();
    //         $fileName = time().'.'.$extension;
    //         $image_resize = Image::read($file->getRealPath());
    //         $image_resize->save($destinationPath . '/' . $fileName);
    //         $data['image'] = $fileName;
    //     }

    //     $category_id = CrMainCategory::create($data);

    //     if (!$category_id) {
    //         return [
    //             'status' => 'error',
    //             'msg' => 'Please try again'
    //         ];
    //     }

    //     $request->merge([
    //         'table_name' => 'main_category',
    //         'table_id' => $category_id->id,
    //         'action'     => 'Create',
    //         'updated_by_id' => $authUser->id,
    //         'updated_by_name' => $authUser->name,
    //         'updated_by_role_id' => $authUser->updated_by_role_id,
    //         'tenant_id'=> $tenantId
    //     ]);

    //     $this->actionLogRepository->storeActionLog($request);

    //     if($category_id)
    //     {
    //         $response['status']='success';
    //         $response['msg']='Category saved successfully';
    //     }else{
    //         $response['status']='error';
    //         $response['msg']='Please try again';
    //     }
    //     return $response;
    // }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $response = [];
        if ($validator->fails()) {
            $valErrors = '';
            foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                foreach ($messages as $message) {
                    $valErrors .= $message.', ';
                }
            }

            $response['status'] = 'error';
            $response['msg'] = rtrim($valErrors, ', ');

            return $response;
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $checkUnique = CrMainCategory::where(['name' => $request['name'], 'status' => 'active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

        if (! empty($checkUnique)) {
            $response['status'] = 'error';
            $response['msg'] = 'Category already exist';

            return $response;
        }

        $category = CrMainCategory::create([
            'name' => $request->name,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'start_time' => $request->start_time ?? null,
            'end_time' => $request->end_time ?? null,
        ]);

        if (! $category) {
            return [
                'status' => 'error',
                'msg' => 'Please try again',
            ];
        }
        // 4️ Handle image upload if exists
        if ($request->hasFile('image')) {

            $validator = Validator::make($request->all(), [
                'image' => 'required|image|mimes:jpg,png,gif,jpeg|max:5120',
            ], [
                'image.mimes' => 'Images must have format (JPEG, PNG, JPG, GIF)',
                'image.max' => 'Image size not greater than 5 MB',
            ]);

            if ($validator->fails()) {
                $response['status'] = 'error';
                $response['msg'] = $validator->errors()->first();

                return $response;
            }
            $file = $request->file('image');

            if (! $file || ! $file->isValid()) {
                return [
                    'status' => 'error',
                    'msg' => 'Uploaded image is invalid',
                ];
            }

            // Process image with Intervention Image
            $imageName = uniqid(time(), true).'.webp';
            $img = Image::read($file);
            $img->resize(200, 200, function ($constraint) {
                $constraint->aspectRatio();
            });

            $imgPath = "chalorestaurant/maincategory/{$imageName}";

            $img->toWebp(quality: 90);

            // Store on S3
            Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);

            $category->image = $imgPath;
            $category->save();
        }

        $request->merge([
            'table_name' => 'main_category',
            // 'table_id' => $category_id->id,
            'table_id' => $category->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId,
        ]);

        $this->actionLogRepository->storeActionLog($request);

        if ($category) {
            $response['status'] = 'success';
            $response['msg'] = 'Category saved successfully';
        } else {
            $response['status'] = 'error';
            $response['msg'] = 'Please try again';
        }

        return $response;
    }

    public function edit($id)
    {
        $detail = CrMainCategory::find($id);

        if (empty($detail)) {
            return [
                'status' => 'error',
                'msg' => 'Category not found',
            ];
        }

        return [
            'status' => 'success',
            'data' => [
                'id' => $detail->id,
                'name' => $detail->name,
                'image' => $detail->image,
                'status' => $detail->status,
            ],
        ];
    }

    // public function update(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'status' => 'required|in:active,inactive',
    //     ]);

    //     $response = [];
    //     if ($validator->fails()) {
    //         $valErrors = '';
    //         foreach ($validator->messages()->getMessages() as $field_name => $messages) {
    //             foreach ($messages as $message) {
    //                 $valErrors .= $message.', ';
    //             }
    //         }

    //         $response['status'] = 'error';
    //         $response['msg'] = rtrim($valErrors, ', ');

    //         return $response;
    //     }

    //     $authUser = Auth::user();
    //     $tenant = $authUser->tenant;
    //     $tenantId = $tenant ? $tenant->id : null;

    //     $category = CrMainCategory::find($id);
    //     if (empty($category)) {
    //         $response['status'] = 'error';
    //         $response['msg'] = 'Main Category not found';

    //         return $response;
    //     }

    //     $checkUnique = CrMainCategory::where(['name' => $request['name'], 'status' => 'active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

    //     if (! empty($checkUnique) && $id != $checkUnique->id) {
    //         $response['status'] = 'error';
    //         $response['msg'] = 'Main Category already exist';

    //         return $response;
    //     }

    //     $data = [];
    //     $data['name'] = $request->input('name');
    //     $data['status'] = $request->input('status');
    //     $data['updated_by_id'] = $authUser->id;
    //     $data['updated_by_name'] = $authUser->name;
    //     $data['updated_by_role_id'] = $authUser->updated_by_role_id;
    //     $data['tenant_id'] = $tenantId;
    //     $data['start_time'] = $request->start_time ?? null;
    //     $data['end_time'] = $request->end_time ?? null;

    //     if ($request->hasFile('image')) {
    //         $validator = Validator::make($request->all(), [
    //             'image' => 'required|image|mimes:jpg,png,gif,jpeg|max:5120',
    //         ], [
    //             'image.mimes' => 'Images must have format (JPEG, PNG, JPG, GIF)',
    //             'image.max' => 'Image size not greater than 5 MB',
    //         ]);

    //         if ($validator->fails()) {
    //             $response['status'] = 'error';
    //             $response['msg'] = $validator->errors()->first();

    //             return $response;
    //         }

    //         $file = $request->file('image');
    //         $destinationPath = public_path('main_category');
    //         if (! file_exists($destinationPath)) {
    //             mkdir($destinationPath, 0755, true);
    //         }
    //         $extension = $file->getClientOriginalExtension();
    //         $fileName = time().'.'.$extension;
    //         $image_resize = Image::read($file->getRealPath());
    //         $image_resize->save($destinationPath.'/'.$fileName);
    //         $data['image'] = $fileName;

    //         if (! empty($category->image)) {
    //             $oldImage = $destinationPath.'/'.$category->image;
    //             if (file_exists($oldImage)) {
    //                 @unlink($oldImage);
    //             }
    //         }
    //     }

    //     $update_data = $category->update($data);

    //     if ($update_data) {
    //         $request->merge([
    //             'table_name' => 'main_category',
    //             'table_id' => $id,
    //             'action' => 'Update',
    //             'updated_by_id' => $authUser->id,
    //             'updated_by_name' => $authUser->name,
    //             'updated_by_role_id' => $authUser->updated_by_role_id,
    //             'tenant_id' => $tenantId,
    //         ]);

    //         // action log update
    //         $this->actionLogRepository->storeActionLog($request);

    //         $response['status'] = 'success';
    //         $response['msg'] = 'Main Category updated successfully';
    //     } else {
    //         $response['status'] = 'error';
    //         $response['msg'] = 'Please try again';
    //     }

    //     return $response;
    // }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        $response = [];
        if ($validator->fails()) {
            $valErrors = '';
            foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                foreach ($messages as $message) {
                    $valErrors .= $message.', ';
                }
            }

            $response['status'] = 'error';
            $response['msg'] = rtrim($valErrors, ', ');

            return $response;
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $category = CrMainCategory::find($id);
        if (empty($category)) {
            $response['status'] = 'error';
            $response['msg'] = 'Main Category not found';

            return $response;
        }

        $checkUnique = CrMainCategory::where(['name' => $request['name'], 'status' => 'active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

        if (! empty($checkUnique) && $id != $checkUnique->id) {
            $response['status'] = 'error';
            $response['msg'] = 'Main Category already exist';

            return $response;
        }

        //  Update basic data
        $data = [
            'name' => $request->name,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId,
            'start_time' => $request->start_time ?? null,
            'end_time' => $request->end_time ?? null,
        ];

        if ($request->hasFile('image')) {
            $validator = Validator::make($request->all(), [
                'image' => 'required|image|mimes:jpg,png,gif,jpeg|max:5120',
            ], [
                'image.mimes' => 'Images must have format (JPEG, PNG, JPG, GIF)',
                'image.max' => 'Image size not greater than 5 MB',
            ]);

            if ($validator->fails()) {
                $response['status'] = 'error';
                $response['msg'] = $validator->errors()->first();

                return $response;
            }

            $file = $request->file('image');
            //  New image name
            $imageName = uniqid().'.webp';

            $img = Image::read($file);
            $img->resize(200, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $img->toWebp(90);

            $imgPath = 'chalorestaurant/maincategory/'.$imageName;

            //  Upload to S3
            Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);

            //  OLD IMAGE DELETE (important)
            if (! empty($category->image)) {
                $oldPath = str_replace(env('AWS_URL').'/', '', $category->image);
                Storage::disk('s3')->delete($oldPath);
            }

            //  Save new URL
            $data['image'] = $imgPath;

        }

        $update_data = $category->update($data);

        if ($update_data) {
            $request->merge([
                'table_name' => 'main_category',
                'table_id' => $id,
                'action' => 'Update',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
                'tenant_id' => $tenantId,
            ]);

            // action log update
            $this->actionLogRepository->storeActionLog($request);

            $response['status'] = 'success';
            $response['msg'] = 'Main Category updated successfully';
        } else {
            $response['status'] = 'error';
            $response['msg'] = 'Please try again';
        }

        return $response;
    }

    public function destroy(Request $request, $id)
    {

        $delete_data = CrMainCategory::destroy($id);
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        if ($delete_data) {

            $request->merge([
                'table_name' => 'main_category',
                'table_id' => $id,
                'action' => 'Delete',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
                'tenant_id' => $tenantId,
            ]);

            // action log update
            $this->actionLogRepository->storeActionLog($request);

            return back()->with('success', ' Main Category deleted successfully');
        } else {
            return back()->with('error', 'Please try again');
        }
    }
}
