<?php

namespace App\Repositories\Admin;

use App\Models\CrCustomer;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Storage;


class CustomerRepository implements CustomerRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $query = CrCustomer::with('tenant')->whereNull('deleted_at')->where('tenant_id', $tenantId);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', '%' . $search . '%')
                    ->orWhere('mobile_number', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status') && in_array($request->status, ['Active', 'InActive'])) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort == 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort == 'ascending') {
            $query->orderBy('name', 'asc');
        } elseif ($sort == 'descending') {
            $query->orderBy('name', 'desc');
        } else {
            $sort = 'newest';
            $query->orderBy('created_at', 'desc');
        }

        $data['filters'] = [
            'search' => $request->search,
            'status' => $request->status,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);
        $data['list'] = $query->get();
        $data['countries'] = Country::where('id',"101")->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return $data;
    }

    /*public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|string|digits:10|unique:cr_customers,mobile_number,NULL,id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:cr_customers,email,NULL,id,deleted_at,NULL',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'dob'   => 'nullable|date',
            'gender' => 'nullable|in:Male,Female',
            'country_id' => 'nullable|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,InActive',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $imageData = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $destinationPath = public_path('customers');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $imageResize = Image::read($file->getRealPath());
            $imageResize->save($destinationPath . '/' . $fileName);
            $imageData = [$fileName];
        }

        $customer = CrCustomer::create([
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'image' => $imageData,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
            'address' => $request->address,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        $request->merge([
            'table_name' => 'cr_customers',
            'table_id' => $customer->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Customer saved successfully',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'mobile_number' => $customer->mobile_number,
                'email' => $customer->email,
                'status' => $customer->status,
            ]
        ];
    }*/


     public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|string|digits:10|unique:cr_customers,mobile_number,NULL,id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:cr_customers,email,NULL,id,deleted_at,NULL',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'dob'   => 'nullable|date',
            'gender' => 'nullable|in:Male,Female',
            'country_id' => 'nullable|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,InActive',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $imagePath = null;

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            if (!$file->isValid()) {
                return [
                    'status' => 'error',
                    'msg' => 'Invalid image file'
                ];
            }

            // Unique name
            $imageName = uniqid(time(), true) . '.webp';

            // Resize + convert
            $img = Image::read($file);
            $img->resize(200, 200, function ($constraint) {
                $constraint->aspectRatio();
            });

            $img->toWebp(90);

            // S3 path
            $imagePath = "chalorestaurant/customers/{$imageName}";

            Storage::disk('s3')->put($imagePath, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);
        }

        $customer = CrCustomer::create([
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'image' => $imagePath ? [$imagePath] : null,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
            'address' => $request->address,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

      
        $request->merge([
            'table_name' => 'cr_customers',
            'table_id' => $customer->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Customer saved successfully',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'mobile_number' => $customer->mobile_number,
                'email' => $customer->email,
                'status' => $customer->status,
            ]
        ];
    }

    public function search(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $term = trim((string) $request->get('term', $request->get('q', '')));
        $page = max(1, (int) $request->get('page', 1));
        $perPage = 20;

        $query = CrCustomer::where('tenant_id', $tenantId)
            ->whereNull('deleted_at');

        if ($term !== '') {
            $query->where(function ($subQuery) use ($term) {
                $subQuery->where('name', 'like', '%' . $term . '%')
                    ->orWhere('mobile_number', 'like', '%' . $term . '%')
                    ->orWhere('email', 'like', '%' . $term . '%');
            });
        }

        $total = (clone $query)->count();
        $customers = $query->orderBy('name', 'asc')
            ->forPage($page, $perPage)
            ->get(['id', 'name', 'mobile_number']);

        $results = $customers->map(function ($customer) {
            $label = $customer->name;
            if ($customer->mobile_number) {
                $label .= ' (' . $customer->mobile_number . ')';
            }
            return [
                'id' => $customer->id,
                'text' => $label,
                'name' => $customer->name,
                'mobile_number' => $customer->mobile_number,
            ];
        })->values();

        return [
            'results' => $results,
            'pagination' => [
                'more' => ($page * $perPage) < $total,
            ],
        ];
    }

    public function edit($id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $customer = CrCustomer::with(['tenant:id,name'])->with(['country:id,name', 'state:id,name', 'city:id,name'])
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$customer) {
            return [
                'status' => 'error',
                'msg' => 'Customer not found'
            ];
        }

        $storeSortName = substr($customer->tenant->name ?? '', 0, 4);

        return [
            'status' => 'success',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'mobile_number' => $customer->mobile_number,
                'email' => $customer->email,
                'image' => $customer->image,
                'dob' => $customer->dob ? date('Y-m-d', strtotime($customer->dob)) : null,
                'gender' => $customer->gender,
                'country_id' => $customer->country_id,
                'state_id' => $customer->state_id,
                'city_id' => $customer->city_id,
                'address' => $customer->address,
                'status' => $customer->status,
                'created_at' => $customer->created_at ? $customer->created_at->format('Y-m-d H:i:s') : null,
                'country_name' => optional($customer->country)->name,
                'state_name' => optional($customer->state)->name,
                'city_name' => optional($customer->city)->name,
                'customer_code' => '#' . strtoupper($storeSortName) . str_pad($customer->id, 4, '0', STR_PAD_LEFT),
            ]
        ];
    }

   /* public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|string|digits:10|unique:cr_customers,mobile_number,' . $id . ',id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:cr_customers,email,' . $id . ',id,deleted_at,NULL',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female',
            'country_id' => 'nullable|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,InActive',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $customer = CrCustomer::where('tenant_id', $tenantId)->find($id);
        if (!$customer) {
            return [
                'status' => 'error',
                'msg' => 'Customer not found'
            ];
        }

        $updateData = [
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
            'address' => $request->address,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $destinationPath = public_path('customers');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $imageResize = Image::read($file->getRealPath());
            $imageResize->save($destinationPath . '/' . $fileName);
            $updateData['image'] = [$fileName];

            $oldImage = is_array($customer->image) ? ($customer->image[0] ?? null) : null;
            if ($oldImage) {
                $oldPath = $destinationPath . '/' . $oldImage;
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }

        $customer->update($updateData);

        $request->merge([
            'table_name' => 'cr_customers',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Customer updated successfully',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'mobile_number' => $customer->mobile_number,
                'email' => $customer->email,
                'status' => $customer->status,
            ]
        ];
    }*/


    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|string|digits:10|unique:cr_customers,mobile_number,' . $id . ',id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:cr_customers,email,' . $id . ',id,deleted_at,NULL',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female',
            'country_id' => 'nullable|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'address' => 'nullable|string|max:1000',
            // 'status' => 'required|in:Active,InActive',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => implode(', ', $validator->errors()->all())
            ];
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $customer = CrCustomer::where('tenant_id', $tenantId)->find($id);
        if (!$customer) {
            return [
                'status' => 'error',
                'msg' => 'Customer not found'
            ];
        }

        $updateData = [
            'tenant_id' => $tenantId,
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'email' => $request->email,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
            'address' => $request->address,
            // 'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ];

             // IMAGE UPDATE LOGIC
      if ($request->hasFile('image')) {

        $file = $request->file('image');

        if (!$file->isValid()) {
            return [
                'status' => 'error',
                'msg' => 'Invalid image file'
            ];
        }

        // Unique file name
        $imageName = uniqid(time(), true) . '.webp';

        // Resize & convert
        $img = Image::read($file);
        $img->resize(200, 200, function ($constraint) {
            $constraint->aspectRatio();
        });

        $img->toWebp(90);

        // Path
        $imagePath = "chalorestaurant/customers/{$imageName}";

        // Upload to S3
        Storage::disk('s3')->put($imagePath, (string) $img->encode(), [
            'visibility' => 'public',
            'ContentType' => 'image/webp',
        ]);

        //  DELETE OLD IMAGE (IMPORTANT)
        $oldImage = is_array($customer->image)
            ? ($customer->image[0] ?? null)
            : $customer->image;

        if ($oldImage) {
            try {
                Storage::disk('s3')->delete($oldImage);
            } catch (\Exception $e) {
                // ignore error
            }
        }

        // Save new image
        $updateData['image'] = [$imagePath];
     }

        $customer->update($updateData);

        $request->merge([
            'table_name' => 'cr_customers',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Customer updated successfully',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'mobile_number' => $customer->mobile_number,
                'email' => $customer->email,
                // 'status' => $customer->status,
            ]
        ];
    }

    public function destroy(Request $request, $id)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $customer = CrCustomer::where('tenant_id', $tenantId)->find($id);
        if (!$customer) {
            return [
                'status' => 'error',
                'msg' => 'Customer not found'
            ];
        }

        $oldImage = is_array($customer->image) ? ($customer->image[0] ?? null) : null;
        if ($oldImage) {
            $oldPath = public_path('customers/' . $oldImage);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $customer->delete();

        $request->merge([
            'table_name' => 'cr_customers',
            'table_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Customer deleted successfully'
        ];
    }

    public function statusUpdate(Request $request, $id)
{
    $authUser = Auth::user();
    $tenantId = $authUser->tenant->id ?? null;

    $customer = CrCustomer::where('tenant_id', $tenantId)->find($id);

    if (!$customer) {
        return [
            'status' => 'error',
            'msg' => 'Customer not found'
        ];
    }

    // Toggle logic
    $customer->status = $customer->status === 'Active' ? 'InActive' : 'Active';
    $customer->save();

    return [
        'status' => 'success',
        'msg' => 'Status updated successfully'
    ];
}
}
