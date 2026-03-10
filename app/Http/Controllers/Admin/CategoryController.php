<?php
namespace App\Http\Controllers\Admin;

use App\Models\CrCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Admin\ActionLogRepository;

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

        $query = CrCategory::with('tenant')->withCount(['items as total_items'])->where('tenant_id', $tenantId)->whereNull('deleted_at');

        if ($request->filled('category_id')) {
            $query->where('id', $request->category_id);
        }

        if ($request->filled('status') && in_array($request->status, ['Active', 'InActive'])) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'newest');
        if (!in_array($sort, ['newest', 'oldest', 'ascending', 'descending'])) {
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

        // Removed pagination here
        $data['list'] = $query->get();

        return view('admin.category.index', compact('data'));
    }

   
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'category_name' => 'required'         
        ]);
        
        $response = array();
        if ($validator->fails()) {
            $valErrors = '';
            foreach ($validator->messages()->getMessages() as $field_name => $messages)
            {
                foreach($messages AS $message) {
                    $valErrors .= $message.', ';
                }
            }

            $response['status']='error';
            $response['msg']=rtrim($valErrors,', ');
            return $response; 
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $checkUnique = CrCategory::where(['category_name'=>$request['category_name'],'status'=>'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();

        if(!empty($checkUnique)){
            $response['status']='error';
            $response['msg']='Category already exist';
            return $response; 
        }

        // Prepare data array
        $data = [];
        $data['category_name'] = $request->input('category_name');
        $data['tenant_id'] = $tenantId;
        $data['updated_by_id'] = $authUser->id;
        $data['updated_by_name'] = $authUser->name;
        $data['updated_by_role_id'] = $authUser->updated_by_role_id;

         
       /* if($request->hasFile('image'))
        {
            $validator = Validator::make($request->all(), [
                'image' => 'required|image|mimes:jpg,png,gif,jpeg|max:5120'
            ],[
                'image.mimes' => 'Images must have format (JPEG, PNG, JPG, GIF)',
                'image.max' => 'Image size not greater than 5 MB'
            ]);

            if($validator->fails()){
                $response['status'] = 'error';
                $response['msg'] = $validator->errors()->first();
                return $response;
            }

            $file = $request->file('image');
            $destinationPath = public_path('categories');
            if(!file_exists($destinationPath)){
                mkdir($destinationPath, 0755, true);
            }
            $extension = $file->getClientOriginalExtension();
            $fileName = time().'.'.$extension;
            $image_resize = Image::read($file->getRealPath());
            $image_resize->save($destinationPath . '/' . $fileName);
            $data['image'] = $fileName;
        }  */

      
        $category_id = CrCategory::saveData($data);

        if (!$category_id) {
            return [
                'status' => 'error',
                'msg' => 'Please try again'
            ];
        }

       
       //S3 Server upload image code
       
       if ($request->hasFile('image')) 
        {
            $files = $request->file('image');
            $photos=[];
            foreach ($files as $file)
            {
                $imageName = uniqid(time(), true) . '.webp';
                $img = Image::read($file);
                // $img->resize(1680, 1680, function ($constraint) {
                //     $constraint->aspectRatio();
                // });
                $img->resize(null, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
                // Create a date-wise folder structure for storing images
                $imgPath = "categories/{$imageName}";
                // Store the file on S3
                $img->toWebp(quality: 100);
                Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                    'visibility' => 'public',
                    'ContentType' => 'image/webp'
                ]);

                $thumbnail = Image::read($file);
                $thumbnail->resize(200, 200, function ($constraint) {
                    $constraint->aspectRatio();
                });
                // Create a date-wise folder structure for storing images
                $thumbnailImgPath = "categories/thumbnail/{$imageName}";
                // Store the file on S3
                $thumbnail->toWebp(quality: 100);
                Storage::disk('s3')->put($thumbnailImgPath, (string) $thumbnail->encode(),[
                    'visibility' => 'public',
                    'ContentType' => 'image/webp'
                ]);

                // $image=[
                //     'category_id' => $category_id,
                //     'image_path' => $imgPath,
                //     'thumbnail_image_path' => $thumbnailImgPath
                // ];
                // DemoProductImage::create($image);

                $photos[]=[
                    "image"=>$imgPath,
                    "thumbnail"=>$thumbnailImgPath
                ];
            }

           $imageData['image'] = $photos;

           CrCategory::updateData($category_id, $imageData);

        } 

        $request->merge([
            'table_name' => 'cr_categories',
            'table_id'   => $category_id,
            'action'     => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id'=> $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        if($category_id)
        {
            $response['status']='success';
            $response['msg']='Category saved successfully';
        }else{
            $response['status']='error';
            $response['msg']='Please try again';
        }
        return $response;
    }

    
    public function show()
    {
        
    }

    
    public function edit($id)
    {
        $detail = CrCategory::find($id);
        if (empty($detail)) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Category not found'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $detail->id,
                'category_name' => $detail->category_name,
                'image' => $detail->image,
                'status' => $detail->status,
            ]
        ]);
    }

  
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required',
            'status' => 'required|in:Active,InActive'
        ]);

        $response = array();
        if ($validator->fails()) {
            $valErrors = '';
            foreach ($validator->messages()->getMessages() as $field_name => $messages)
            {
                foreach($messages AS $message) {
                    $valErrors .= $message.', ';
                }
            }

            $response['status']='error';
            $response['msg']=rtrim($valErrors,', ');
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

        $checkUnique = CrCategory::where(['category_name'=>$request['category_name'],'status'=>'Active'])->where('tenant_id', $tenantId)->whereNull('deleted_at')->first();
        
        if(!empty($checkUnique) && $id!=$checkUnique->id){
            $response['status']='error';
            $response['msg']='Category already exist';
            return $response; 
        }

        $data = [];
        $data['category_name'] = $request->input('category_name');
        $data['status'] = $request->input('status');
        $data['updated_by_id'] = $authUser->id;
        $data['updated_by_name'] = $authUser->name;
        $data['updated_by_role_id'] = $authUser->updated_by_role_id;
        $data['tenant_id'] = $tenantId;

      /*  if($request->hasFile('image'))
        {
            $validator = Validator::make($request->all(), [
                'image' => 'required|image|mimes:jpg,png,gif,jpeg|max:5120'
            ],[
                'image.mimes' => 'Images must have format (JPEG, PNG, JPG, GIF)',
                'image.max' => 'Image size not greater than 5 MB'
            ]);

            if($validator->fails()){
                $response['status'] = 'error';
                $response['msg'] = $validator->errors()->first();
                return $response;
            }

            $file = $request->file('image');
            $destinationPath = public_path('categories');
            if(!file_exists($destinationPath)){
                mkdir($destinationPath, 0755, true);
            }
            $extension = $file->getClientOriginalExtension();
            $fileName = time().'.'.$extension;
            $image_resize = Image::read($file->getRealPath());
            $image_resize->save($destinationPath . '/' . $fileName);
            $data['image'] = $fileName;

            if (!empty($category->image)) {
                $oldImage = $destinationPath . '/' . $category->image;
                if (file_exists($oldImage)) {
                    @unlink($oldImage);
                }
            }
        }  */

      
        // S3 Server upload image code

        if ($request->hasFile('image')) 
        {
            $files = $request->file('image');
            $photos=[];
            foreach ($files as $file)
            {
                $imageName = uniqid(time(), true) . '.webp';
                $img = Image::read($file);
                // $img->resize(1680, 1680, function ($constraint) {
                //     $constraint->aspectRatio();
                // });
                $img->resize(null, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
                // Create a date-wise folder structure for storing images
                $imgPath = "categories/{$imageName}";
                // Store the file on S3
                $img->toWebp(quality: 100);
                Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                    'visibility' => 'public',
                    'ContentType' => 'image/webp'
                ]);

                $thumbnail = Image::read($file);
                $thumbnail->resize(200, 200, function ($constraint) {
                    $constraint->aspectRatio();
                });
                // Create a date-wise folder structure for storing images
                $thumbnailImgPath = "categories/thumbnail/{$imageName}";
                // Store the file on S3
                $thumbnail->toWebp(quality: 100);
                Storage::disk('s3')->put($thumbnailImgPath, (string) $thumbnail->encode(),[
                    'visibility' => 'public',
                    'ContentType' => 'image/webp'
                ]);

                $photos[]=[
                    "image"=>$imgPath,
                    "thumbnail"=>$thumbnailImgPath
                ];
            }

            // $image=[
                //     'category_id' => $category_id,
                //     'image_path' => $imgPath,
                //     'thumbnail_image_path' => $thumbnailImgPath
                // ];
                // DemoProductImage::create($image);

           $data['image'] = $photos;

        }

        $update_data = CrCategory::updateData($id, $data);
        
        if($update_data)
        {
            $request->merge([
                'table_name' => 'cr_categories',
                'table_id'   => $id,
                'action'     => 'Update',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
                'tenant_id'=> $tenantId
            ]);

            //action log update
            $this->actionLogRepository->storeActionLog($request);

            $response['status']='success';
            $response['msg']='Category updated successfully';
        }else{
            $response['status']='error';
            $response['msg']='Please try again';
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
                'table_name'        => 'cr_categories',
                'table_id'          => $id,
                'action'            => 'Delete',
                'updated_by_id'     => $authUser->id,
                'updated_by_name'   => $authUser->name,
                'updated_by_role_id'=> $authUser->updated_by_role_id ?? null,
                'tenant_id'         => $tenantId
            ]);


            // action log update
            $this->actionLogRepository->storeActionLog($request);

            return back()->with('success', 'Category deleted successfully');
        } else {
            return back()->with('error', 'Please try again');
        }
    }

    

    //class end
}
