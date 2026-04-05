<?php

namespace App\Repositories\Admin;

use App\Models\CrFloor;
use App\Models\CrTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use Illuminate\Support\Facades\Storage;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;

class TableRepository implements TableRepositoryInterface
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

        $query = CrTable::with('floor')
                        ->with('tenant')
                        ->whereNull('deleted_at')
                        ->where('tenant_id', $tenantId); 

        if ($request->filled('floor_id')) {
            $query->where('floor_id', $request->floor_id);
        }

        if ($request->filled('status') && in_array($request->status, ['Available', 'Booked'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('table_name', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhere('table_capacity', 'like', '%' . $search . '%')
                    ->orWhereHas('floor', function ($floorQuery) use ($search) {
                        $floorQuery->where('floor_name', 'like', '%' . $search . '%');
                    });
            });
        }
        
        $query->orderBy('created_at', 'desc');

        $data['filters'] = [
            'search' => $request->search,
            'floor_id' => $request->floor_id,
            'status' => $request->status,
        ];

        $data['floors'] = CrFloor::whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->orderBy('floor_name', 'asc')
            ->get(['id', 'floor_name']);

        $data['list'] = $query->get();

        return $data;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_name' => 'required|string|max:255',
            'floor_id' => 'required|exists:cr_floors,id',
            'table_capacity' => 'required|integer|min:1',
            'no_of_guests' => 'nullable|integer|min:1',
            'occupancy_minutes' => 'nullable|integer|min:1',
            'status' => 'required|in:Available,Booked',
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

        $exists = CrTable::where('table_name', $request->table_name)
            ->where('floor_id', $request->floor_id)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->first();

        if ($exists) {
            return [
                'status' => 'error',
                'msg' => 'Table already exist on selected floor'
            ];
        }

        $table = CrTable::create([
            'table_name' => $request->table_name,
            'floor_id' => $request->floor_id,
            'table_capacity' => $request->table_capacity,
            'no_of_guests' => $request->no_of_guests,
            'occupancy_minutes' => $request->occupancy_minutes,
            'status' => $request->status,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        //Generate qr code
        $qrData = $this->generateQr($tenant, $table->id);

        CrTable::where('id',$table->id)->update(['qrcode' => $qrData['qr_image_url']]);

        $request->merge([
            'table_name' => 'cr_tables',
            'table_id' => $table->id,
            'action' => 'Create',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Table saved successfully'
        ];
    }

    public function edit($id)
    {
        $table = CrTable::with('floor')->find($id);

        if (!$table) {
            return [
                'status' => 'error',
                'msg' => 'Table not found'
            ];
        }

        return [
            'status' => 'success',
            'data' => $table
        ];
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'table_name' => 'required|string|max:255',
            'floor_id' => 'required|exists:cr_floors,id',
            'table_capacity' => 'required|integer|min:1',
            'no_of_guests' => 'nullable|integer|min:1',
            'occupancy_minutes' => 'nullable|integer|min:1',
            'status' => 'required|in:Available,Booked',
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

        $table = CrTable::find($id);

        if (!$table) {
            return [
                'status' => 'error',
                'msg' => 'Table not found'
            ];
        }

        $checkUnique = CrTable::where('table_name', $request->table_name)
            ->where('floor_id', $request->floor_id)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('id', '!=', $id)
            ->exists();

        if ($checkUnique) {
            return [
                'status' => 'error',
                'msg' => 'Table already exist on selected floor'
            ];
        }

        // Generate QR Code (SVG)
        $qrData = $this->generateQr($tenant, $id);

        $table->update([
            'table_name' => $request->table_name,
            'floor_id' => $request->floor_id,
            'table_capacity' => $request->table_capacity,
            'no_of_guests' => $request->no_of_guests,
            'occupancy_minutes' => $request->occupancy_minutes,
            'status' => $request->status,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'qrcode' => $qrData['qr_image_url']
        ]);

        $request->merge([
            'table_name' => 'cr_tables',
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
            'msg' => 'Table updated successfully'
        ];
    }

    public function destroy(Request $request, $id)
    {
        $table = CrTable::find($id);

        if (!$table) {
            return [
                'status' => 'error',
                'msg' => 'Table not found'
            ];
        }

        $table->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $request->merge([
            'table_name' => 'cr_tables',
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
            'msg' => 'Table deleted successfully'
        ];
    }


    public function generateQr1($tenant, $tableId)
    {
        $tenantId = $tenant ? $tenant->id : null;
        // $url = config('app.url') . '?tenant_id=' . $tenantId . '&table_id=' . $tableId . '&qrmenu=Home';
        $url = url('/?tenant_id=' . $tenantId . '&table_id=' . $tableId . '&qrmenu=true');

        // QR Renderer
        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // Generate QR SVG
        $qrCode = $writer->writeString($url);

        // File name & path
        $fileName = 'qrcodes/tenant_' . $tenantId . '/table_' . $tableId . '.svg';
        $filePath = public_path($fileName);

        // Ensure directory exists
        $directory = dirname($filePath);
        if (!\File::exists($directory)) {
            \File::makeDirectory($directory, 0755, true);
        }

        // Delete old file if exists
        if (\File::exists($filePath)) {
            \File::delete($filePath);
        }

        // Save new file
        \File::put($filePath, $qrCode);

        $fullUrl = asset($fileName);

        return [
            'qr_image_url' => $fullUrl,
            'qr_scan_url'  => $url,
            'path'         => $filePath
        ];
    }


    public function generateQr($tenant, $tableId)
    {
        $tenantId = $tenant?->id ?? 'guest';

        // Build URL safely
        $url = url('/?' . http_build_query([
            'tenant_id' => $tenantId,
            'table_id'  => $tableId,
            'qrmenu'    => 'true',
        ]));

        // $data = [
        //     'slug' => $tenant->slug,
        //     'menu' => 'qrmenu', 
        //     'table_id' => $tableId
        // ];
      
        // $encrypted = Crypt::encryptString(json_encode($data));
        // $url = url('/?data=' . urlencode($encrypted));

        
        // QR Renderer (SVG)
        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // Generate QR SVG string
        $qrCode = $writer->writeString($url);

        // S3 file path
       
        $filePath = "chalorestaurant/qrcodes/tenant_{$tenantId}/table_{$tableId}.svg";

        $disk = Storage::disk('s3');

        // Optional: overwrite without deleting first (S3 handles overwrite)
        $disk->put($filePath, $qrCode, [
            'visibility'  => 'public',
            'ContentType' => 'image/svg+xml',
        ]);

        return [
            'qr_image_url' => $disk->url($filePath),
            'qr_scan_url'  => $url,
            'path'         => $filePath,
        ];
    }

    public function downloadQr($id)
    {
        $table = CrTable::findOrFail($id);

        if (empty($table->qrcode)) {
            return back()->with('error', 'QR not found');
        }

        // Extract file name (handles full URL or wrong data)
        $fileName = basename($table->qrcode);

        // Correct full path
        $path = public_path('qrcodes/' . $fileName);

        if (!file_exists($path)) {
            return back()->with('error', 'File not found');
        }

        return response()->download($path, $fileName);
    }
    
    /**************************** END ****************************/ 
}
