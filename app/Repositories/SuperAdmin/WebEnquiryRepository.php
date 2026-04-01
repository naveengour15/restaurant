<?php

namespace App\Repositories\SuperAdmin;

use App\Models\WebEnquiry;
use App\Models\Billing;
use App\Models\CrStaffRole;
use App\Models\CrRolePermission;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Admin\ActionLogRepository;
use Illuminate\Support\Str;
use Carbon\Carbon;

class WebEnquiryRepository implements WebEnquiryRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
        $this->modules = DB::table('modules')
                    ->where('pannel', 'Admin')
                    ->orderBy('id', 'asc')
                    ->pluck('name');

        $this->permissionColumns = [
            'view',
            'add',
            'edit',
            'delete',
            'import',
            'export',
        ];
    }

    public function webEnquiries(Request $request)
    {

        $search = $request->input('search');

        $webEnquiries = WebEnquiry::query();
         
        if ($search) {
            $webEnquiries->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('name', 'like', '%'.$search.'%')
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('gstin', 'like', '%'.$search.'%')
                    ->orWhere('pincode', 'like', '%'.$search.'%')
                    ->orWhere('state', 'like', '%'.$search.'%')
                    ->orWhere('instagram_id', 'like', '%'.$search.'%')
                    ->orWhere('facebook_id', 'like', '%'.$search.'%')
                    ->orWhere('system_type', 'like', '%'.$search.'%')
                    ->orWhere('domain', 'like', '%'.$search.'%');
            });
        }

        $data['webEnquiries'] = $webEnquiries->orderBy('id', 'desc')->paginate(10);

        $data['search'] = $search;

        return $data;
    }


    public function createWebStore($id)
    {
        $enquiry = WebEnquiry::find($id);

        // Validate enquiry
        if (! $enquiry) {
            return back()->with('error', 'Enquiry not found.');
        }
        
        $tempPassword = 'Admin@00';
        // Prepare user data
        $userData = [
            'name' => $enquiry->name,
            'email' => $enquiry->google_email,
            'mobile_number' => $enquiry->phone,
            'password' => Hash::make($tempPassword),
        ];


        $systemTypeAllow = ['pos','pos-normal','menu'];

        $system_type = strtolower($enquiry->system_type);

        if (empty($enquiry->name)) {
            return back()->with('error', 'Name is required.');
        }

        if (empty($enquiry->restaurant_name))
        {
            return back()->with('error', 'Restaurant Name is required.');
        }

        if (empty($enquiry->google_email))
        {
            return back()->with('error', 'Email is required.');
        }

        if (empty($enquiry->phone))
        {
            return back()->with('error', 'Mobile Number is required.');
        }

        if (empty($enquiry->system_type))
        {
            return back()->with('error', 'System type is required.');
        }

        if (!in_array($system_type, $systemTypeAllow)) {
            return back()->with('error', 'Invalid system type.');
        }

        // Validate duplicate user
        if ($this->checkUserExists($userData['email'], $userData['mobile_number'])) {
            return back()->with('error', 'User with this email or phone already exists.');
        }
 
        DB::beginTransaction();
 
        try {
            // Create user
            $user = User::create($userData);

            $tenantData = [
                'user_id' => $user->id,
                'name' => $enquiry->restaurant_name,
                'slug' => $this->generateUniqueSlug(trim($enquiry->restaurant_name)),
                'email' => $enquiry->google_email,
                'phone' => $enquiry->phone,
                'pan_number' => $enquiry->pan_number,
                'gstin' => $enquiry->gstin,
                'is_gst' => ! empty($enquiry->gstin),
                'address' => $enquiry->address,
                'pincode' => $enquiry->pincode,
                'city' => $enquiry->city,
                'state' => $enquiry->state,
                'system_type' => $enquiry->system_type,
                'status' => 1,
                'store_status' => 'active',
                'theme'      => 'webapp',
                'menu_theme' => 'generalmenu',
                'website_color_theme'  =>$enquiry->website_color_theme,
            ];

            if($system_type=="pos")
            {
                if(!empty($enquiry->website_theme_name))
                {
                    $tenantData['qr_theme'] = $enquiry->website_theme_name;
                }else{
                    $tenantData['qr_theme'] = 'qrmenu';
                }

            }else{
                if(!empty($enquiry->website_theme_name))
                {
                    $tenantData['qr_theme'] = $enquiry->website_theme_name;
                }else{
                    $tenantData['qr_theme'] = null;
                }
            }

            // Create tenant
            $tenant =Tenant::create($tenantData);
            
            $this->updateOrCreateBilling($tenant->id, $enquiry);
           
            // updated inquiry
            $enquiry->update(['inquiry_status' => 'completed']);
 
            // Update billing if already paid
            $this->updateBilling($tenant->id, $enquiry);
            $this->createStaffRoleAndPermissionSet($tenant->id);

            DB::commit();
 
           /* BuildEmailHelper::sendStoreLiveMail([
                'customer_id' => $user->id,
                'notification_type_id' => $user->id,
                'tenant_id' => $tenant->id,
                'name' => $enquiry->name,
                'email' => $enquiry->google_email,
                'password' => $tempPassword,
                'store_url' => route('ecom-login'),
                'dashboard_url' => route('ecom-login'),
            ]);  */
 
           // BuildSmsHelper::sendStoreCreated($user->id, $tenant->id, $tenant->phone);
 
            return back()->with('success', 'Web store created successfully for enquiry ID: '.$id);
   
        } catch (\Exception $e) {
            DB::rollBack();
 
            return back()->with('error', 'Failed to create web store: '.$e->getMessage());
        }
    }

    private function updateOrCreateBilling($tenantId, $enquiry)
    {
        $contact = $enquiry->phone;
        $system_type = $enquiry->system_type;
        $startDate = Carbon::now();
        $billing = Billing::where('contact', $contact)->first();
       
        // CASE 1: Billing already exists
        if ($billing) {
 
            // plan_duration example: monthly / quarterly / yearly
            switch (strtolower($billing->plan_duration)) {
                case 'free':
                    $endDate = $startDate->copy()->addDays(7)->toDateString();
                    break;
                case 'monthly':
                    $endDate = $startDate->copy()->addMonth()->toDateString();
                    break;
 
                case 'quarterly':
                    $endDate = $startDate->copy()->addMonths(3)->toDateString();
                    break;
 
                case 'yearly':
                    $endDate = $startDate->copy()->addYear()->toDateString();
                    break;
 
                default:
                    return;
 
            }
 
            $billing->update([
                'tenant_id' => $tenantId,
                'plan_start_date' => $startDate,
                'plan_end_date' => $endDate,
            ]);
 
        }
        // CASE 2: No billing found → Free Trial
        else {
 
            Billing::create([
                'tenant_id' => $tenantId,
                'contact' => $contact,
                'plan_for'=>$system_type,
                'plan_id' => 0,
                'plan_name' => 'Free Trial',
                'plan_duration' => '7 days',
                'plan_amount' => 0,
                'offer_amount' => 0,
                'payable_amount' => 0,
                'payment_status' => 'paid',
                'email_status' => 'active',
                'email' => 5000,
                'tax' => 0,
                'payment_table_id' => null,
                'payment_method' => 'trial',
                'plan_start_date' => $startDate,
                'plan_end_date' => $startDate->copy()->addDays(6),
                'free_notification' => 1,
            ]);
        }
    }

    public function updateBilling($tenantId, $enquiry)
    {
        $billing = Billing::where('contact', $enquiry->phone)->first();
 
        if (! $billing) {
            return;
        }
 
        //  FREE TRIAL KO SKIP KARO
        if (strtolower($billing->plan_name) === 'free trial') {
            return;
        }
 
        $map = [
            'days' => 7,
            'monthly' => 30,
            'quarterly' => 90,
            'yearly' => 365,
            'annually' => 365,
        ];
 
        $days = $map[strtolower($billing->plan_duration)] ?? 7;
 
        $billing->update([
            'tenant_id' => $tenantId,
            'plan_start_date' => now(),
            'plan_end_date' => now()->addDays($days),
        ]);
    }

    public function show($id)
    {
        $enquiry = WebEnquiry::findOrFail($id);
        return $enquiry;
    }

    private function checkUserExists($email, $phone)
    {
        return User::where('email', $email)
            ->orWhere('mobile_number', $phone)
            ->exists();
    }

    public function deleteEnquiry($id)
    {
        $inquiry = WebEnquiry::findOrFail($id);
        $inquiry->delete();
        return back()->with('success', 'Inquiry deleted successfully.');
    }


    public function updateInquiryStatus(Request $request, $id)
    {
        $request->validate([
            'inquiry_status' => 'required|in:pending,completed',
        ]);

        $enquiry = WebEnquiry::findOrFail($id);
        $enquiry->inquiry_status = $request->inquiry_status;
        $enquiry->save();

        return back()->with('success', 'Enquiry status updated successfully.');
    }

    public function generateUniqueSlug($name) 
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        // Check if the slug already exists in the database
        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }


    public function createStaffRoleAndPermissionSet($tenantId)
    {
        $role = CrStaffRole::where('tenant_id', $tenantId)
            ->where('name', 'Admin')
            ->whereNull('deleted_at')
            ->first();

            // If role not exists → create
            if (empty($role)) {
                $role = CrStaffRole::create([
                    'tenant_id' => $tenantId,
                    'name' => 'Admin',
                    'status' => 'Active'
                ]);

                // Now assign full permissions
            $modules = $this->modules;
            $permissionColumns = $this->permissionColumns;

            foreach ($modules as $moduleName) {
                $payload = [];

                // Give ALL permissions (1)
                foreach ($permissionColumns as $column) {
                    $payload[$column] = 1;
                }

                $payload['tenant_id'] = $tenantId;
                $payload['role_id'] = $role->id;
                $payload['module_name'] = $moduleName;

                CrRolePermission::updateOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'role_id' => $role->id,
                        'module_name' => $moduleName,
                        'deleted_at' => null,
                    ],
                    $payload
                );
            }
        }

    
    }


    
}
