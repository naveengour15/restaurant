<?php

namespace App\Repositories\Admin;
use App\Models\Tenant;
use App\Models\State;
use App\Models\City;
use App\Models\CrTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Storage;

class StoreSettingRepository implements StoreSettingRepositoryInterface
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
        $tenantDetails = Tenant::find($tenantId);
        
        $data['tenant'] = $tenantDetails;


        $data['states'] = State::where('country_id', 101)
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);


        $data['cities'] = [];
        if (!empty($tenantDetails->city)) {
            $data['cities'] = City::where('name', $tenantDetails->city)
                ->where('status', 'active')
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);
        }


        return $data;
    }

    public function update(Request $request, $id)
    {
       
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required',
            'email' => 'required|email',
            'address' => 'required|string|max:1000',
            'address1' => 'nullable|string|max:1000',
            'state' => 'required',
            'city' => 'required',
            'pincode' => 'required|string|max:10',
            'open_time' => 'nullable',
            'close_time' => 'nullable',
            'off_day' => 'nullable|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'dark_logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'qr_code' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120'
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

        $tenantUpdate = Tenant::find($id);

        if (!$tenantUpdate) {
            return [
                'status' => 'error',
                'msg' => 'Store not found'
            ];
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'address1' => $request->address1,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'off_day' => $request->off_day
        ];

        if ($request->boolean('remove_dark_logo')) {
            $this->deleteLocalFile($tenantUpdate->dark_logo);
            $updateData['dark_logo'] = null;
        }
        if ($request->boolean('remove_logo')) {
            $this->deleteLocalFile($tenantUpdate->logo);
            $updateData['logo'] = null;
        }
        if ($request->boolean('remove_favicon')) {
            $this->deleteLocalFile($tenantUpdate->favicon);
            $updateData['favicon'] = null;
        }
        if ($request->boolean('remove_qr_code')) {
            $this->deleteLocalFile($tenantUpdate->qr_code);
            $updateData['qr_code'] = null;
        }

        $darkLogoPath = $this->uploadStoreImage($request, 'dark_logo', 'dark_logo', $tenantUpdate->dark_logo);
        
        if ($darkLogoPath) {
            $updateData['dark_logo'] = $darkLogoPath;
        }

        $logoPath = $this->uploadStoreImage($request, 'logo', 'logo', $tenantUpdate->logo);
        if ($logoPath) {
            $updateData['logo'] = $logoPath;
        }

        $faviconPath = $this->uploadStoreImage($request, 'favicon', 'favicon', $tenantUpdate->favicon);
        if ($faviconPath) {
            $updateData['favicon'] = $faviconPath;
        }

        $qrCodePath = $this->uploadStoreImage($request, 'qr_code', 'qr_code', $tenantUpdate->qr_code);
        if ($qrCodePath) {
            $updateData['qr_code'] = $qrCodePath;
        }

        $tenantUpdate->update($updateData);

        $request->merge([
            'table_name' => 'tenants',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);

        return [
            'status' => 'success',
            'msg' => 'Store settings updated successfully'
        ];
    }

    protected function uploadStoreImageLocal(Request $request, string $field, string $prefix, ?string $oldPath): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        if (!$file || !$file->isValid()) {
            return null;
        }

        $destinationPath = public_path('store-settings');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $fileName = $prefix . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;

        $imageResize = Image::read($file->getRealPath());
        $imageResize->save($destinationPath . '/' . $fileName);

        $this->deleteLocalFile($oldPath);

        return 'store-settings/' . $fileName;
    }

    protected function deleteLocalFile(?string $path): void
    {
        if (!$path) {
            return;
        }
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
    }

    protected function uploadStoreImage(Request $request, string $field, string $prefix, ?string $oldPath): ?string
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        if (!$request->hasFile($field)) {
            return $oldPath; // better than null
        }

        $file = $request->file($field);

        if (!$file->isValid()) {
            return $oldPath;
        }

        $imageName = uniqid(time(), true) . '.webp';

        $img = Image::read($file)->toWebp(quality: 90);

        $imgPath = "{$tenantId}/{$field}/{$imageName}";

        Storage::disk('s3')->put($imgPath, (string) $img, 'public');

        return $imgPath;
    }

    public function downloadQr($id)
    {
        $table = CrTable::findOrFail($id);

        if (!$table->qrcode) {
            return back()->with('error', 'QR not found');
        }

        $path = storage_path('app/public/'.$table->qrcode);

        return response()->download($path);
    }

    /**************************** END ****************************/ 
}
