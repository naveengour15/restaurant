<?php

namespace App\Http\Controllers\Admin;

use App\Models\CrCategory;
use App\Models\CrMainCategory;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\ActionLogRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;

class CategoryController extends Controller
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

        $query = CrCategory::with('tenant','main_category')->withCount(['items as total_items'])->where('tenant_id', $tenantId)->whereNull('deleted_at');

        if ($request->filled('category_id')) {
            $query->where('id', $request->category_id);
        }

        if ($request->filled('status') && in_array($request->status, ['Active', 'InActive'])) {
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
            $query->orderBy('category_name', 'asc');
        } elseif ($sort === 'descending') {
            $query->orderBy('category_name', 'desc');
        }

        $data['filters'] = [
            'category_id' => $request->category_id,
            'status' => $request->status,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);

        $data['filter_categories'] = CrCategory::orderBy('category_name', 'asc')
            ->where('tenant_id', $tenantId)->whereNull('deleted_at')
            ->get(['id', 'category_name']);

         $data['main_category'] = CrMainCategory::orderBy('name', 'asc')
            ->where('tenant_id', $tenantId)->whereNull('deleted_at')
            ->get(['id', 'name']);

        // Removed pagination here
        $data['list'] = $query->get();

        return view('admin.category.index', compact('data'));
    }

    // public function store(Request $request)
    // {

    //     $validator = Validator::make($request->all(), [
    //         'category_name' => 'required'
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

    //     $checkUnique = CrCategory::where(['category_name'=>$request['category_name'],'status'=>'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

    //     if(!empty($checkUnique)){
    //         $response['status']='error';
    //         $response['msg']='Category already exist';
    //         return $response;
    //     }

    //     // Prepare data array
    //     $data = [];
    //     $data['category_name'] = $request->input('category_name');
    //     $data['tenant_id'] = $tenantId;
    //     $data['updated_by_id'] = $authUser->id;
    //     $data['updated_by_name'] = $authUser->name;
    //     $data['updated_by_role_id'] = $authUser->updated_by_role_id;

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
    //         $destinationPath = public_path('categories');
    //         if(!file_exists($destinationPath)){
    //             mkdir($destinationPath, 0755, true);
    //         }
    //         $extension = $file->getClientOriginalExtension();
    //         $fileName = time().'.'.$extension;
    //         $image_resize = Image::read($file->getRealPath());
    //         $image_resize->save($destinationPath . '/' . $fileName);
    //         $data['image'] = $fileName;
    //     }

    //     $category_id = CrCategory::saveData($data);

    //     if (!$category_id) {
    //         return [
    //             'status' => 'error',
    //             'msg' => 'Please try again'
    //         ];
    //     }

    //    //S3 Server upload image code

    //  /*  if ($request->hasFile('image')) {

    //         $validator = Validator::make(
    //             $request->all(),
    //             [
    //                 'image' => 'required|image|mimes:jpg,png,gif,jpeg|max:5120'
    //             ],
    //             [
    //                 'image.mimes' => 'Images must have format (JPEG, PNG, JPG, GIF)',
    //                 'image.max' => 'Image size must not be greater than 5 MB'
    //             ]
    //         );

    //         if ($validator->fails()) {
    //             return [
    //                 'status' => 'error',
    //                 'msg' => $validator->errors()->first()
    //             ];
    //         }

    //         // if ($request->hasFile('image')) {
    //         //     $imagePath = $request->file('image')
    //         //         ->store('categories', 's3', ['visibility' => 'public']);
    //         // }

    //         // Upload image to S3
    //         $imagePath = Storage::disk('s3')->url(
    //             $request->file('image')->store('categories', 's3', ['visibility' => 'public'])
    //         );

    //         Log::info('Category Image Uploaded', [
    //             'image' => $imagePath,
    //             'category_id' => $category_id,
    //         ]);

    //         // Update category image
    //         CrCategory::updateData($category_id, $imagePath);
    //     }  */

    //     $request->merge([
    //         'table_name' => 'cr_categories',
    //         'table_id'   => $category_id,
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
            'category_name' => 'required',
            'main_category_id' => 'required',        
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

        $checkUnique = CrCategory::where(['category_name' => $request['category_name'], 'status' => 'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

        if (! empty($checkUnique)) {
            $response['status'] = 'error';
            $response['msg'] = 'Category already exist';

            return $response;
        }

        // Prepare data array
        $data = [];
        $data['category_name'] = $request->input('category_name');
        $data['main_category_id'] = $request->input('main_category_id');
        $data['tenant_id'] = $tenantId;
        $data['updated_by_id'] = $authUser->id;
        $data['updated_by_name'] = $authUser->name;
        $data['updated_by_role_id'] = $authUser->updated_by_role_id;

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

            // Unique name
            $imageName = uniqid(time(), true).'.webp';

            // Resize + convert
            $img = Image::read($file);
            $img->resize(200, 200, function ($constraint) {
                $constraint->aspectRatio();
            });

            // $img->toWebp(90);

            $imgPath = "chalorestaurant/categories/{$imageName}";

            $img->toWebp(quality: 90);
            // Upload to S3
            Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);

            // Save path in DB
            $data['image'] = $imgPath;
        }

        $category_id = CrCategory::saveData($data);

        if (! $category_id) {
            return [
                'status' => 'error',
                'msg' => 'Please try again',
            ];
        }

        $request->merge([
            'table_name' => 'cr_categories',
            'table_id' => $category_id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId,
        ]);

        $this->actionLogRepository->storeActionLog($request);

        if ($category_id) {
            $response['status'] = 'success';
            $response['msg'] = 'Category saved successfully';
        } else {
            $response['status'] = 'error';
            $response['msg'] = 'Please try again';
        }

        return $response;
    }

    public function show() {}

    public function edit($id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $detail = CrCategory::find($id);
        if (empty($detail)) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Category not found',
            ]);
        }

        $main_category = CrMainCategory::orderBy('name', 'asc')
            ->where('tenant_id', $tenantId)->whereNull('deleted_at')
            ->get(['id', 'name']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $detail->id,
                'category_name' => $detail->category_name,
                'image' => $detail->image,
                'status' => $detail->status,
                'main_category_id' => $detail->main_category_id
            ]
        ]);
    }

    // public function update(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'category_name' => 'required',
    //         'status' => 'required|in:Active,InActive'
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

    //     $category = CrCategory::find($id);
    //     if (empty($category)) {
    //         $response['status'] = 'error';
    //         $response['msg'] = 'Category not found';
    //         return $response;
    //     }

    //     $checkUnique = CrCategory::where(['category_name'=>$request['category_name'],'status'=>'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

    //     if(!empty($checkUnique) && $id!=$checkUnique->id){
    //         $response['status']='error';
    //         $response['msg']='Category already exist';
    //         return $response;
    //     }

    //     $data = [];
    //     $data['category_name'] = $request->input('category_name');
    //     $data['status'] = $request->input('status');
    //     $data['updated_by_id'] = $authUser->id;
    //     $data['updated_by_name'] = $authUser->name;
    //     $data['updated_by_role_id'] = $authUser->updated_by_role_id;
    //     $data['tenant_id'] = $tenantId;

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
    //         $destinationPath = public_path('categories');
    //         if(!file_exists($destinationPath)){
    //             mkdir($destinationPath, 0755, true);
    //         }
    //         $extension = $file->getClientOriginalExtension();
    //         $fileName = time().'.'.$extension;
    //         $image_resize = Image::read($file->getRealPath());
    //         $image_resize->save($destinationPath . '/' . $fileName);
    //         $data['image'] = $fileName;

    //         if (!empty($category->image)) {
    //             $oldImage = $destinationPath . '/' . $category->image;
    //             if (file_exists($oldImage)) {
    //                 @unlink($oldImage);
    //             }
    //         }
    //     }

    //     // S3 Server upload image code

    //   /*  if ($request->hasFile('image'))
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

    //         $imagePath = $category->image;

    //         // if ($imagePath && Storage::disk('s3')->exists($imagePath)) {
    //         //     Storage::disk('s3')->delete($imagePath);
    //         // }

    //                     dd(Storage::disk('s3')->put('test.txt','hello'));

    //                 $path = Storage::disk('s3')->putFile(
    //             'categories',
    //             $request->file('image'),
    //             'public'
    //         );

    //         dd($path);
    //         // $imagePath = Storage::disk('s3')->url(
    //         //     $request->file('image')->store('categories', 's3', ['visibility' => 'public'])
    //         // );

    //         print_R($path);die;

    //         Log::info('Category Image Uploaded', [
    //             'image' => $imagePath,
    //             'category_id' => $id,
    //         ]);

    //         $imagePath = $request->file('image')
    //             ->store('categories', 's3', ['visibility' => 'public']);

    //        $data['image'] = $imagePath;

    //     } */

    //     $update_data = CrCategory::updateData($id, $data);

    //     if($update_data)
    //     {
    //         $request->merge([
    //             'table_name' => 'cr_categories',
    //             'table_id'   => $id,
    //             'action'     => 'Update',
    //             'updated_by_id' => $authUser->id,
    //             'updated_by_name' => $authUser->name,
    //             'updated_by_role_id' => $authUser->updated_by_role_id,
    //             'tenant_id'=> $tenantId
    //         ]);

    //         //action log update
    //         $this->actionLogRepository->storeActionLog($request);

    //         $response['status']='success';
    //         $response['msg']='Category updated successfully';
    //     }else{
    //         $response['status']='error';
    //         $response['msg']='Please try again';
    //     }
    //     return $response;
    // }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required',
            'main_category_id' => 'required',
            'status' => 'required|in:Active,InActive'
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

        $category = CrCategory::find($id);
        if (empty($category)) {
            $response['status'] = 'error';
            $response['msg'] = 'Category not found';

            return $response;
        }

        $checkUnique = CrCategory::where(['category_name' => $request['category_name'], 'status' => 'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

        if (! empty($checkUnique) && $id != $checkUnique->id) {
            $response['status'] = 'error';
            $response['msg'] = 'Category already exist';

            return $response;
        }

        $data = [];
        $data['category_name'] = $request->input('category_name');
        $data['main_category_id'] = $request->input('main_category_id');
        $data['status'] = $request->input('status');
        $data['updated_by_id'] = $authUser->id;
        $data['updated_by_name'] = $authUser->name;
        $data['updated_by_role_id'] = $authUser->updated_by_role_id;
        $data['tenant_id'] = $tenantId;

        // $data = [];
        // $data['category_name'] = $request->input('category_name');
        // $data['status'] = $request->input('status');
        // $data['updated_by_id'] = $authUser->id;
        // $data['updated_by_name'] = $authUser->name;
        // $data['updated_by_role_id'] = $authUser->updated_by_role_id;
        // $data['tenant_id'] = $tenantId;

         //  Update basic data
        $data = [
            'category_name' => $request->category_name,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId,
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

            if (! $file || ! $file->isValid()) {
                return [
                    'status' => 'error',
                    'msg' => 'Uploaded image is invalid',
                ];
            }

            // Delete old image from S3
            // if (! empty($category->image) && Storage::disk('s3')->exists($category->image)) {
            //     Storage::disk('s3')->delete($category->image);
            // }

            // New image
            $imageName = uniqid(time(), true).'.webp';

            $img = Image::read($file);
            $img->resize(200, 200, function ($constraint) {
                $constraint->aspectRatio();
            });

            $img->toWebp(90);

            $imgPath = "chalorestaurant/categories/{$imageName}";

            Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);

             //  OLD IMAGE DELETE (important)
            if (! empty($category->image)) {
                $oldPath = str_replace(env('AWS_URL').'/', '', $category->image);
                Storage::disk('s3')->delete($oldPath);
            }

            $data['image'] = $imgPath;
        }

        $update_data = CrCategory::updateData($id, $data);

        if ($update_data) {
            $request->merge([
                'table_name' => 'cr_categories',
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
            $response['msg'] = 'Category updated successfully';
        } else {
            $response['status'] = 'error';
            $response['msg'] = 'Please try again';
        }

        return $response;
    }

    public function destroy(Request $request, $id)
    {
        $delete_data = CrCategory::deleteData($id);
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        if ($delete_data) {

            $request->merge([
                'table_name' => 'cr_categories',
                'table_id' => $id,
                'action' => 'Delete',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
                'tenant_id' => $tenantId,
            ]);

            // action log update
            $this->actionLogRepository->storeActionLog($request);

            return back()->with('success', 'Category deleted successfully');
        } else {
            return back()->with('error', 'Please try again');
        }
    }

    // class end
}
