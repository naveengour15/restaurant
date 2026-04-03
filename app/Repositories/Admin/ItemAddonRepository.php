<?php

namespace App\Repositories\Admin;
use App\Models\CrItem;
use App\Models\CrItemAddon;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Auth;

class ItemAddonRepository implements ItemAddonRepositoryInterface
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
        $query = CrItemAddon::join('cr_items', 'cr_items.id', '=', 'cr_item_addons.item_id')
                ->where('cr_items.tenant_id', $tenantId)
                ->whereNull('cr_item_addons.deleted_at');

        if ($request->filled('item_id')) {
            $query->where('cr_item_addons.item_id', $request->item_id);
        }

        if ($request->filled('addon_name')) {
            $query->where('cr_item_addons.name', $request->addon_name);
        }

        if ($request->filled('status') && in_array($request->status, ['Active','InActive'])) {
            $query->where('cr_item_addons.status', $request->status);
        }

        // $sort = $request->get('cr_item_addons.sort', 'newest');

          $sort = $request->get('sort', 'newest');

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

        $data['items'] = CrItem::whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->orderBy('item_name','asc')
            ->get(['id','item_name','image']);

        $data['list'] = $query->select('cr_item_addons.*')->get();

        $addonRecords = CrItemAddon::join('cr_items', 'cr_items.id', '=', 'cr_item_addons.item_id')
            ->whereNull('cr_item_addons.deleted_at')
            ->where('cr_items.tenant_id', $tenantId)
            ->orderBy('cr_item_addons.name', 'asc')
            ->get(['cr_item_addons.id', 'cr_item_addons.item_id', 'cr_item_addons.name']);

        $data['addons'] = $addonRecords->pluck('cr_item_addons.name')->unique()->values()->toArray();

        $data['addon_options'] = $addonRecords->pluck('cr_item_addons.name')
            ->unique()
            ->values()
            ->map(function ($name) {
                return ['name' => $name];
            })->toArray();

        $data['addons_by_item'] = $addonRecords->groupBy('cr_item_addons.item_id')
            ->map(function ($addons) {
                return $addons->pluck('cr_item_addons.name')
                    ->unique()
                    ->values()
                    ->map(function ($name) {
                        return ['name' => $name];
                    })->toArray();
            })->toArray();

        return $data;
    }

    public function store($request)
    {
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|exists:cr_items,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'offer_price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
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

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $data = [
            'item_id' => $request->item_id,
            'name' => $request->name,
            'price' => $request->price,
            'offer_price' => $request->offer_price,
            'description' => $request->description,
            'status' => 'Active'
        ];

        $checkUnique = CrItemAddon::join('cr_items', 'cr_items.id', '=', 'cr_item_addons.item_id')
            ->where([
                'cr_item_addons.name' => $request->name,
                'cr_item_addons.item_id' => $request->item_id,
                'cr_item_addons.status' => 'Active'
            ])
            ->whereNull('cr_item_addons.deleted_at')
            ->where('cr_items.tenant_id', $tenantId)
            ->first();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Addon item already exist'
            ];
        }

        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $destinationPath = public_path('addons');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '.' . $extension;

            $image_resize = Image::read($file->getRealPath());
            $image_resize->save($destinationPath . '/' . $fileName);

            $data['image'] = $fileName;
        }

        $addon = CrItemAddon::create($data);

        // Action Log store
        $request->merge([
            'tenant_id' => $tenantId,
            'table_name' => 'cr_item_addons',
            'table_id' => $addon->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        $addon->load('item');

        return [
            'status' => 'success',
            'msg' => 'Addon saved successfully',
            'data' => [
                'id' => $addon->id,
                'item_id' => $addon->item_id,
                'item_name' => optional($addon->item)->item_name,
                'name' => $addon->name,
                'price' => $addon->price,
                'offer_price' => $addon->offer_price,
                'status' => $addon->status
            ]
        ];
    }

    public function getByItem($request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $query = CrItemAddon::join('cr_items', 'cr_items.id', '=', 'cr_item_addons.item_id')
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
        $addon = CrItemAddon::find($id);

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
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|exists:cr_items,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'offer_price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            // 'status' => 'required|in:Active,InActive',
            'image' => 'nullable|image|mimes:jpg,png,gif,jpeg|max:5120'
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

        $addon = CrItemAddon::whereNull('deleted_at')->find($id);

        if (!$addon) {
            return [
                'status' => 'error',
                'msg' => 'Addon not found'
            ];
        }

        $checkUnique = CrItemAddon::join('cr_items', 'cr_items.id', '=', 'cr_item_addons.item_id')
            ->where('cr_item_addons.name', $request->name)
            ->where('cr_item_addons.item_id', $request->item_id)
            ->where('cr_item_addons.status', 'Active')
            ->whereNull('cr_item_addons.deleted_at')
            ->where('cr_items.tenant_id', $tenantId)
            ->where('cr_item_addons.id', '!=', $id)
            ->exists();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Addon item already exist'
            ];
        }

        $data = [
            'item_id' => $request->item_id,
            'name' => $request->name,
            'price' => $request->price,
            'offer_price' => $request->offer_price,
            'description' => $request->description,
            // 'status' => $request->status
        ];

        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $destinationPath = public_path('addons');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $fileName = time().'.'.$file->getClientOriginalExtension();

            $image = Image::read($file->getRealPath());
            $image->save($destinationPath.'/'.$fileName);

            $data['image'] = $fileName;

            if ($addon->image) {
                $oldImage = $destinationPath.'/'.$addon->image;

                if (file_exists($oldImage)) {
                    @unlink($oldImage);
                }
            }
        }

        $addon->update($data);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        // Action Log store
        $request->merge([
            'tenant_id' => $tenant?->id,
            'table_name' => 'cr_item_addons',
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
            'msg' => 'Addon updated successfully'
        ];
    }

    public function destroy($request, $id)
    {
        $addon = CrItemAddon::find($id);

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

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Addon deleted successfully'
        ];
    }

    public function statusUpdate($id)
    {
        $addon = CrItemAddon::find($id);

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