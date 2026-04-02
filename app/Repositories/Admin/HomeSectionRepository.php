<?php

namespace App\Repositories\Admin;
use App\Models\CrHomeSection;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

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

<<<<<<< HEAD
    // 🔍 Filters
    if ($request->filled('title')) {
        $query->where('title', 'like', '%' . $request->title . '%');
=======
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
>>>>>>> bfd04d9ece48f856ea041c7be3bcb9ab1a22c49e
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

    // 🔃 Sorting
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

    // 📦 Data return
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
    // 1️⃣ Validation
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'type' => 'required|string|max:100',
        'display' => 'required|string|max:50',
        'order_number' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpg,png,gif,jpeg|max:5120'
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

    // 2️⃣ Auth & Tenant
    $authUser = Auth::user();
    $tenant = $authUser->tenant;
    $tenantId = $tenant ? $tenant->id : null;

    // 3️⃣ Prepare data
    $data = [
        'title' => $request->title,
        'type' => $request->type,
        'display' => $request->display,
        'order_number' => $request->order_number,
        'status' => 'Active'
    ];

    

    // 5️⃣ Check unique title per tenant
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

    // 6️⃣ Create Home Section
    $homeSection = CrHomeSection::create(array_merge($data, ['tenant_id' => $tenantId]));

    // 7️⃣ Action Log
    $request->merge([
        'tenant_id' => $tenantId,
        'table_name' => 'cr_home_sections',
        'table_id' => $homeSection->id,
        'action' => 'Create',
        'updated_by_id' => $authUser->id,
        'updated_by_name' => $authUser->name,
        'updated_by_role_id' => $authUser->role_id,
    ]);

    $this->actionLogRepository->storeHomeSectionActionLog($request);

    // 8️⃣ Return success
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
        $addon = CrHomeSection::find($id);

        if(!$addon){
            return [
                'status'=>'error',
                'msg'=>'Addon not found '
            ];
        }

        return [
            'status'=>'success',
            'data'=>$addon
        ];
    }


        public function update($request, $id)
    {
        // Validation according to your edit form
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'display' => 'required|string|max:255',
            'order_number' => 'required|numeric|min:0',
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

        // Find the home section addon
        $addon = CrHomeSection::whereNull('deleted_at')->find($id);

        if (!$addon) {
            return [
                'status' => 'error',
                'msg' => 'Addon not found'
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
        ];

      
        // Update the addon
        $addon->update($data);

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

        $this->actionLogRepository->storeHomeSectionActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Home Section updated successfully'
        ];
    }

    public function destroy($request, $id)
    {
        $addon = CrHomeSection::find($id);

        if (!$addon) {
            return [
                'status' => 'error',
                'msg' => 'Addon not found'
            ];
        }

        $addon->delete();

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

        $this->actionLogRepository->storeHomeSectionActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Addon deleted successfully'
        ];
    }

    public function statusUpdate(Request $request, $id)
    {
        $addon = CrHomeSection::find($id);

        if (!$addon) {
            return [
                'status' => 'error',
                'msg' => 'Addon not found'
            ];
        }

        // toggle
        $addon->status = $addon->status === 'Active' ? 'InActive' : 'Active';
        $addon->save();

        return [
            'status' => 'success',
            'msg' => 'Status updated successfully'
        ];
    }
    /**************************** END ****************************/ 
}