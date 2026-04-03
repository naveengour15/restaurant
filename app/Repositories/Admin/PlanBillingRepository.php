<?php

namespace App\Repositories\Admin;
use App\Models\Billing;
use Illuminate\Support\Facades\Auth;

class PlanBillingRepository implements PlanBillingRepositoryInterface
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function billingHistory($request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;


        $search = $request->input('search');

        $billinghistory = Billing::with('tenant')->where('tenant_id', $tenantId)
            ->when($search, function ($query) use ($search) {
                $query->whereHas('tenant', function ($tenantQuery) use ($search) {
                    $tenantQuery->where('name', 'like', '%'.$search.'%');
                })
                ->orWhere('contact', 'like', '%'.$search.'%')
                ->orWhere('plan_name', 'like', '%'.$search.'%')
                ->orWhere('plan_amount', 'like', '%'.$search.'%');
            })
            ->orderBy('id', 'desc')
            ->get();
        $data['billing'] = $billinghistory;

        return $data;
    }

   
    /**************************** END ****************************/ 
}