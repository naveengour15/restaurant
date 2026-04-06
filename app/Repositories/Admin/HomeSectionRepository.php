<?php

namespace App\Repositories\Admin;
use App\Models\CrHomeSection;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\CrCategory;
use App\Models\CrSubCategory;
use App\Models\CrItem;

class HomeSectionRepository implements HomeSectionRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

        public function index($request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $query = CrHomeSection::query()
            ->whereNull('deleted_at');
            
        $data['titleOptions'] = CrHomeSection::whereNull('deleted_at')
            ->pluck('title', 'title'); // [value => label]

        $data['typeOptions'] = CrHomeSection::whereNull('deleted_at')
            ->pluck('type', 'type');
        
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
            if ($request->filled('addon_name')) {
                $query->where('cr_item_addons.name', $request->addon_name);
            }

            if ($request->filled('status') && in_array($request->status, ['Active','InActive'])) {
                $query->where('cr_item_addons.status', $request->status);
            }

            $sort = $request->get('cr_item_addons.sort', 'newest');

            if ($sort == 'newest') {
                $query->orderBy('cr_item_addons.created_at', 'desc');
            } elseif ($sort == 'oldest') {
                $query->orderBy('cr_item_addons.created_at', 'asc');
            } elseif ($sort == 'ascending') {
                $query->orderBy('cr_item_addons.name', 'asc');
            } elseif ($sort == 'descending') {
                $query->orderBy('cr_item_addons.name', 'desc');
            }

            $data['filters'] = [
                'item_id' => $request->item_id,
                'addon_name' => $request->addon_name,
                'status' => $request->status,
                'sort' => $sort,
            ];

            $data['sort_label'] = ucfirst($sort);
            return $data;
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('display')) {
            $query->where('display', $request->display);
        }

        if ($request->filled('status') && in_array($request->status, ['Active', 'InActive'])) {
            $query->where('status', $request->status);
        }

        
        $sort = $request->get('sort', 'newest');

        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'ascending':
                $query->orderBy('title', 'asc');
                break;
            case 'descending':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        
        $data['list'] = $query->select([
            'id',
            'title',
            'type',
            'display',
            'order_number',
            'status',
            'created_at'
        ])->get();

        $data['filters'] = [
            'title' => $request->title,
            'type' => $request->type,
            'display' => $request->display,
            'status' => $request->status,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);

        return $data;
    }

    public function store($request)
    {
        //  Validation
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'display' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            $valErrors = '';
            foreach ($validator->messages()->getMessages() as $messages) {
                foreach ($messages as $message) {
                    $valErrors .= $message . ', ';
                }
            }

            return [
                'status' => 'error',
                'msg' => rtrim($valErrors, ', ')
            ];
        }

        // Auth & Tenant
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $lastOrderNumber = CrHomeSection::where('tenant_id', $tenantId)
        ->max('order_number');

        
        $newOrderNumber = $lastOrderNumber ? $lastOrderNumber + 1 : 1;

        //  Check unique title per tenant
        $checkUnique = CrHomeSection::where('title', $request->title)
            ->where('status', 'Active')
            ->where('tenant_id', $tenantId)
            ->first();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Home Section with this title already exists'
            ];
        }

        //  Prepare data
        $data = [
            'tenant_id' => $tenantId,
            'title' => $request->title,
            'type' => $request->type,
            'display' => $request->display,
            'order_number' => $newOrderNumber,
            'status' => 'Active',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->role_id,

        ];

        // Create Home Section
        $homeSection = CrHomeSection::create($data);

        // Action Log
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_home_sections',
            'table_id' => $homeSection->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);

        //  Return success
        return [
            'status' => 'success',
            'msg' => 'Home Section created successfully',
            'data' => [
                'id' => $homeSection->id,
                'title' => $homeSection->title,
                'type' => $homeSection->type,
                'display' => $homeSection->display,
                'order_number' => $homeSection->order_number,
                'status' => $homeSection->status,
                
            ]
        ];
    }
    
    public function getByItem($request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $query = CrHomeSection::join('cr_items', 'cr_items.id', '=', 'cr_item_addons.item_id')
            ->whereNull('cr_item_addons.deleted_at')
            ->where('cr_items.tenant_id', $tenantId);

        if ($request->filled('item_id')) {
            $query->where('cr_item_addons.item_id', $request->item_id);
        }

        $addons = $query->orderBy('cr_item_addons.name', 'asc')
            ->select('cr_item_addons.*')
            ->pluck('cr_item_addons.name')
            ->unique()
            ->values()
            ->toArray();

        return [
            'status' => 'success',
            'data' => $addons
        ];
    }

    public function edit($id)
    {
        $homeSection = CrHomeSection::find($id);

        if(!$homeSection){
            return [
                'status'=>'error',
                'msg'=>'homeSection not found '
            ];
        }

        return [
            'status'=>'success',
            'data'=>$homeSection
        ];
    }



    public function update($request, $id)
    {
       
        $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'order_number' => 'required|integer|unique:cr_home_sections,order_number',
        ], [
            'order_number.unique' => 'This order number already exists.',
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

        // Find the home section addon
        $homeSection = CrHomeSection::whereNull('deleted_at')->find($id);

        if (!$homeSection) {
            return [
                'status' => 'error',
                'msg' => 'Home Section not found'
            ];
        }

          

        // Optional: check uniqueness of title within this tenant
        $checkUnique = CrHomeSection::where('title', $request->title)
            ->where('id', '!=', $id)
            ->whereNull('deleted_at')
            ->exists();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Title already exists'
            ];
        }

        // Prepare data for update
        $data = [
            'title' => $request->title,
            'type' => $request->type,
            'display' => $request->display,
            'order_number' => $request->order_number,
            'status' => $request->status,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->role_id,
        ];

      
        // Update the home section
        $homeSection->update($data);

        // Action Log store
        $request->merge([
            'tenant_id' => $tenant?->id,
            'table_name' => 'home_sections',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Home Section updated successfully'
        ];
    }

    public function destroy($request, $id)
    {
        $homeSection = CrHomeSection::find($id);

        if (!$homeSection) {
            return [
                'status' => 'error',
                'msg' => 'homeSection not found'
            ];
        }

        $homeSection->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_item_addons',
            'table_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Home Section deleted successfully'
        ];
    }

    public function statusUpdate(Request $request, $id)
    {
        $homeSection = CrHomeSection::find($id);

        if (!$homeSection) {
            return [
                'status' => 'error',
                'msg' => 'Home Section not found'
            ];
        }

        // toggle
        $homeSection->status = $homeSection->status === 'Active' ? 'InActive' : 'Active';
        $homeSection->save();

        return [
            'status' => 'success',
            'msg' => 'Status updated successfully'
        ];
    }


        public function view(Request $request, $type, $id)
        {
           
            $data = [];

            $type = strtolower($type);
            $data['id'] = strtolower($id);
           
           
            $query = CrItem::with(['category', 'subCategory']);

            //  Category
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Subcategory
            if ($request->filled('subcategory_id')) {
                $query->where('sub_category_id', $request->subcategory_id);
            }

            //  Item Name (search)
            if ($request->filled('item_id')) {
                $query->where('id', $request->item_id);
            }

           
            $sort = $request->get('sort', 'newest');

            if ($sort == 'newest') {
                $query->orderBy('created_at', 'desc');
            } elseif ($sort == 'oldest') {
                $query->orderBy('created_at', 'asc');
            } elseif ($sort == 'ascending') {
                $query->orderBy('item_name', 'asc');
            } elseif ($sort == 'descending') {
                $query->orderBy('item_name', 'desc');
            }

         
            $data['list'] = $query->get();

            
            $data['filters'] = [
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'item_id' => $request->item_id,
                'sort' => $sort,
            ];

            $data['sort_label'] = ucfirst($sort);

            // Dropdown data
            $data['categories'] = CrCategory::pluck('category_name', 'id');
            $data['subcategories'] = CrSubCategory::pluck('sub_category_name', 'id');
            $data['items'] = CrItem::pluck('item_name', 'id');
            return $data;
        }
        public function updateItems(Request $request)
        {
        //    echo"<pre>"; print_r($request->all());die;
            $ids = $request->selected_items ?? [];
            $homeSectionId = $request->home_section_id;

            if (empty($ids)) {
                return [
                    'status' => 'error',
                    'msg' => 'No items selected'
                ];
            }

            CrItem::where('home_section_id', $homeSectionId)
                ->update(['home_section_id' => null]);

           
            CrItem::whereIn('id', $ids)
                ->update(['home_section_id' => $homeSectionId]);

            return [
                'status' => 'success',
                'msg' => 'Home section updated successfully'
            ];
        }



 
    /**************************** END ****************************/ 
}