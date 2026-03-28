<?php

namespace App\Repositories\Admin;

use App\Models\CrCategory;
use App\Models\CrCoupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CouponRepository implements CouponRepositoryInterface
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

        $query = CrCoupon::with('category')->with('tenant')->whereNull('deleted_at')->where('tenant_id', $tenantId);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status') && in_array($request->status, ['Active','InActive','Expired'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('discount_type') && in_array($request->discount_type, ['Percentage','Fixed Amount'])) {
            $query->where('discount_type', $request->discount_type);
        }

        $sort = $request->get('sort', 'newest');

        if ($sort == 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort == 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort == 'ascending') {
            $query->orderBy('coupon_code', 'asc');
        } elseif ($sort == 'descending') {
            $query->orderBy('coupon_code', 'desc');
        }

        $data['filters'] = [
            'category_id' => $request->category_id,
            'status' => $request->status,
            'discount_type' => $request->discount_type,
            'sort' => $sort,
        ];

        $data['sort_label'] = ucfirst($sort);

        $data['filter_categories'] = CrCategory::whereNull('deleted_at')
                                    ->where('tenant_id', $tenantId)
                                    ->orderBy('category_name','asc')
                                    ->get(['id','category_name'])
                                    ->unique('category_name')
                                    ->values();


        $data['categories'] = $data['filter_categories'];

        $data['list'] = $query->get();

        CrCoupon::whereDate('expiry_date', '<', date('Y-m-d'))
        ->where('status', '!=', 'Expired')
        ->update(['status' => 'Expired']);

        return $data;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'coupon_code' => 'required|string|max:100',
            'category_id' => 'required|exists:cr_categories,id',
            'discount_type' => 'required|in:Percentage,Fixed Amount',
            'discount_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date|after_or_equal:today',
            'expiry_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'msg' => $validator->errors()->first()
            ];
        }

        $authUser = Auth::user();
        $tenant   = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $startDate = $this->normalizeDate($request->start_date);
        $expiryDate = $this->normalizeDate($request->expiry_date);

        $exists = CrCoupon::where('coupon_code',$request->coupon_code)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->first();

        if ($exists) {
            return [
                'status'=>'error',
                'msg'=>'Coupon code already exist'
            ];
        }

        $coupon = CrCoupon::create([
            'coupon_code'=>$request->coupon_code,
            'category_id'=>$request->category_id,
            'discount_type'=>$request->discount_type,
            'discount_amount'=>$request->discount_amount,
            'start_date'=>$startDate,
            'expiry_date'=>$expiryDate,
            'status'=>'Active',
            'tenant_id'=>$tenantId,
            'updated_by_id'=>$authUser->id,
            'updated_by_name'=>$authUser->name,
            'updated_by_role_id'=>$authUser->updated_by_role_id
        ]);

        // Action Log store
        $request->merge([
            'table_name'=>'cr_coupons',
            'table_id'=>$coupon->id,
            'action'=>'Create',
            'updated_by_id'=>$authUser->id,
            'updated_by_name'=>$authUser->name,
            'updated_by_role_id'=>$authUser->updated_by_role_id,
            'tenant_id'=>$tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status'=>'success',
            'msg'=>'Coupon saved successfully'
        ];
    }

    public function edit($id)
    {
        $coupon = CrCoupon::with('category')->find($id);

        if(!$coupon){
            return [
                'status'=>'error',
                'msg'=>'Coupon not found'
            ];
        }

        return [
            'status'=>'success',
            'data'=>$coupon
        ];
    }

   
    public function update($request, $id)
    {
        $validator = Validator::make($request->all(), [
            'coupon_code' => 'required|string|max:100',
            'category_id' => 'required|exists:cr_categories,id',
            'discount_type' => 'required|in:Percentage,Fixed Amount',
            'discount_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            // 'status' => 'required|in:Active,InActive,Expired'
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

        $coupon = CrCoupon::find($id);

        if (!$coupon) {
            return [
                'status' => 'error',
                'msg' => 'Coupon not found'
            ];
        }

        $checkUnique = CrCoupon::where('coupon_code', $request->coupon_code)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->first();

        if ($checkUnique && (int)$checkUnique->id !== (int)$id) {
            return [
                'status' => 'error',
                'msg' => 'Coupon code already exist'
            ];
        }

        $startDate = $this->normalizeDate($request->start_date);
        $expiryDate = $this->normalizeDate($request->expiry_date);

        // if($expiryDate < date('Y-m-d')){
        //    $status = 'Expired';
        // }else{
        //    $status = $request->status;
        // }

        $coupon->update([
            'coupon_code' => $request->coupon_code,
            'category_id' => $request->category_id,
            'discount_type' => $request->discount_type,
            'discount_amount' => $request->discount_amount,
            'start_date' => $startDate,
            'expiry_date' => $expiryDate,
            // 'status' => $status,
            'tenant_id' => $tenantId,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id
        ]);

        // Action Log store
        $request->merge([
            'table_name' => 'cr_coupons',
            'table_id' => $id,
            'action' => 'Update',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Coupon updated successfully'
        ];
    }

    public function destroy($request, $id)
    {
        $coupon = CrCoupon::find($id);

        if (!$coupon) {
            return [
                'status' => 'error',
                'msg' => 'Coupon not found'
            ];
        }

        $coupon->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        // Action Log store
        $request->merge([
            'table_name' => 'cr_coupons',
            'table_id' => $id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenantId
        ]);

        $this->actionLogRepository->storeActionLog($request);
        // End Action Log store

        return [
            'status' => 'success',
            'msg' => 'Coupon deleted successfully'
        ];
    }

    private function normalizeDate($value)
    {
        if(empty($value)){
            return null;
        }

        if(strpos($value,'/')!==false){
            return Carbon::createFromFormat('d/m/Y',$value)->format('Y-m-d');
        }

        return Carbon::parse($value)->format('Y-m-d');
    }

    public function statusUpdate(Request $request, $id)
{
    $coupon = CrCoupon::find($id);

    if (!$coupon) {
        return [
            'status' => 'error',
            'msg' => 'Coupon not found'
        ];
    }

    // Agar expired hai to change allow nahi
    if ($coupon->status === 'Expired') {
        return [
            'status' => 'error',
            'msg' => 'Expired coupon cannot be updated'
        ];
    }

    // Toggle Active <-> InActive
    $coupon->status = $coupon->status === 'Active' ? 'InActive' : 'Active';
    $coupon->save();

    return [
        'status' => 'success',
        'msg' => 'Status updated successfully'
    ];
}
}