<?php

namespace App\Repositories\Admin;

use App\Models\CrFloor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use Illuminate\Support\Facades\Storage;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\File;

class floorsRepository implements FloorsRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

        public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = $authUser->tenant->id ?? null;

        $query = CrFloor::where('tenant_id', $tenantId);

        if ($request->filled('floor_id')) {
            $query->where('id', $request->floor_id);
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
            $query->orderBy('floor_name', 'asc');
        } elseif ($sort === 'descending') {
            $query->orderBy('floor_name', 'desc');
        }

        $floors = $query->get();


        return [
            'list' => $floors,
            'floors' => $floors,   
            'filters' => $request->all(), 
            'sort_label' => 'Newest'
        ];
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'floor_name' => 'required|string|max:255',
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

        $exists = CrFloor::where('floor_name', $request->floor_name)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->first();

        if ($exists) {
            return [
                'status' => 'error',
                'msg' => 'Floor already exists'
            ];
        }

        $floor = CrFloor::create([
            'floor_name' => $request->floor_name,
            'floor_description' => $request->floor_description,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        //Generate qr code
        

        $request->merge([
            'floor_name' => 'cr_floors',
            'floor_id' => $floor->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeFloorActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Floor saved successfully'
        ];
    }

    public function edit($id)
    {
        $floor = CrFloor::find($id);

        if (!$floor) {
            return [
                'status' => 'error',
                'msg' => 'Floor not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => $floor
        ];
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'floor_name' => 'required|string|max:255',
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

        $floor = CrFloor::find($id);

        if (!$floor) {
            return [
                'status' => 'error',
                'msg' => 'Floor not found'
            ];
        }

        $checkUnique = CrFloor::where('floor_name', $request->floor_name)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('id', '!=', $id)
            ->exists();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Floor already exists'
            ];
        }

    
        $floor->update([
            'floor_name' => $request->floor_name,
            'floor_description' => $request->floor_description,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            
        ]);

        $request->merge([
            'floor_name' => 'cr_floors',
            'floor_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeFloorActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Floor updated successfully'
        ];
    }

    public function destroy(Request $request, $id)
    {
        $floor = CrFloor::find($id);

        if (!$floor) {
            return [
                'status' => 'error',
                'msg' => 'Floor not found'
            ];
        }

        $floor->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $request->merge([
            'floor_name' => 'cr_floors',
            'floor_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeFloorActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Floor deleted successfully'
        ];
    }

    public function show(Request $request,$id)
    {

        $floor = CrFloor::find($id);
        echo "<pre>"; print_r($request->all());die;

        if (!$floor) {
            return [
                'status' => 'error',
                'msg' => 'Floor not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => $floor
        ];
    }
    
    
}
