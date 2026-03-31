<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\EcomBilling;
use App\Models\CrPlan;
use App\Models\CrPlanDetail;
use App\Models\Payment;
use Illuminate\Http\Request;

class PlanCtrl extends Controller
{
    public function index()
    {
        $plans = CrPlan::latest()->paginate(10);

        return view('superadmin.plan.index', compact('plans'));
    }

    public function create()
    {
        return view('superadmin.plan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_name' => 'required|string|max:255',
            'plan_type' => 'required|in:monthly,quarterly,yearly',
            'plan_for' => 'required|in:website,menu,pos,pos-normal',
            'monthly_plan_price' => 'required|numeric',
            'monthly_offer_price' => 'required|numeric',
            'quarterly_plan_price' => 'required|numeric',
            'quarterly_offer_price' => 'required|numeric',
            'annually_plan_price' => 'required|numeric',
            'annually_offer_price' => 'required|numeric',
            'sms' => 'nullable|integer|min:0',
            'email' => 'nullable|integer|min:0',
            'whatsapp' => 'nullable|integer|min:0',

            // 'plan_services'          => 'required|array',
        ]);

        CrPlan::create([
            'plan_name' => $request->plan_name,
            'plan_type' => $request->plan_type,
            'plan_for' => $request->plan_for,
            'monthly_plan_price' => $request->monthly_plan_price,
            'monthly_offer_price' => $request->monthly_offer_price,
            'quarterly_plan_price' => $request->quarterly_plan_price,
            'quarterly_offer_price' => $request->quarterly_offer_price,
            'annually_plan_price' => $request->annually_plan_price,
            'annually_offer_price' => $request->annually_offer_price,
            'sms' => $request->sms ?? 0,
            'email' => $request->email ?? 0,
            'whatsapp' => $request->whatsapp ?? 0,

            // 'plan_services'         => $request->plan_services,

        ]);

        return redirect()->route('superadmin.plan.index')->with('success', 'Plan created successfully');
    }

    public function edit($id)
    {
        $plan = CrPlan::findOrFail($id);

        return view('superadmin.plan.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'plan_name' => 'required|string|max:255',
            'plan_type' => 'required|in:monthly,quarterly,yearly',
            'plan_for' => 'required|in:website,menu,pos,pos-normal',
            'monthly_plan_price' => 'required|numeric',
            'monthly_offer_price' => 'required|numeric',
            'quarterly_plan_price' => 'required|numeric',
            'quarterly_offer_price' => 'required|numeric',
            'annually_plan_price' => 'required|numeric',
            'annually_offer_price' => 'required|numeric',
            'sms' => 'nullable|integer|min:0',
            'email' => 'nullable|integer|min:0',
           'whatsapp' => 'nullable|integer|min:0',

            // 'plan_services'          => 'required|array',
        ]);

        $plan = CrPlan::findOrFail($id);
        $plan->update([
            'plan_name' => $request->plan_name,
            'plan_type' => $request->plan_type,
            'plan_for' => $request->plan_for,
            'monthly_plan_price' => $request->monthly_plan_price,
            'monthly_offer_price' => $request->monthly_offer_price,
            'quarterly_plan_price' => $request->quarterly_plan_price,
            'quarterly_offer_price' => $request->quarterly_offer_price,
            'annually_plan_price' => $request->annually_plan_price,
            'annually_offer_price' => $request->annually_offer_price,
            'sms' => $request->sms ?? 0,
            'email' => $request->email ?? 0,
            'whatsapp' => $request->whatsapp ?? 0,
            // 'plan_services'         => $request->plan_services,
            // 'plan_amount'           => $request->monthly_plan_price, // fallback
        ]);

        return redirect()->route('superadmin.plan.index')->with('success', 'Plan updated successfully');
    }

    public function destroy($id)
    {
        $plan = CrPlan::findOrFail($id);
        $plan->delete();

        return redirect()->route('superadmin.plan.index')->with('success', 'Plan deleted successfully');
    }

    public function billingHistory(Request $request)
    {
        $search = $request->input('search');

        $billinghistory = EcomBilling::with('tenant')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('tenant', function ($tenantQuery) use ($search) {
                    $tenantQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%');
                })
                    ->orWhere('plan_name', 'like', '%'.$search.'%')
                    ->orWhere('plan_type', 'like', '%'.$search.'%')
                    ->orWhere('plan_amount', 'like', '%'.$search.'%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        $billinghistory = $billinghistory->appends(['search' => $search]);

        return view('superadmin.billinghistory.index', compact('billinghistory'));
    }

    //     public function planDetails()
    // {
    //     $websitePlans = CrPlanDetail::where('plan_detail_type', 'website')->get();
    //     $videoPlans   = CrPlanDetail::where('plan_detail_type', 'video')->get();
    //     $plans        = CrPlan::all();

    //     return view('superadmin.plan.plandetails', compact('websitePlans', 'videoPlans', 'plans'));
    // }

    public function planDetails()
    {
        $websitePlans = CrPlanDetail::where('plan_detail_type', 'website')->get();
        $videoPlans = CrPlanDetail::where('plan_detail_type', 'video')->get();
        // $plans        = CrPlan::all();
        $plansWebsite = CrPlan::where('plan_for', 'website')->get();
        $plansVideo = CrPlan::where('plan_for', 'video')->get();

        return view('superadmin.plan.plandetails', compact('websitePlans', 'videoPlans', 'plansWebsite', 'plansVideo'
        ));
    }

    public function storePlanDetails(Request $request)
    {
        $request->validate([
            'plan_detail_type' => 'required|in:website,menu,pos,pos-normal',
            'keypoints' => 'required|array',
            'keypoints.*' => 'required|string|max:255',
            'plan_detail' => 'required|array',
        ]);

        // Only get plans for the selected type
        $plans = CrPlan::where('plan_for', $request->plan_detail_type)->pluck('id')->toArray();

        foreach ($request->keypoints as $rowIndex => $keypoint) {
            $details = [];

            foreach ($plans as $planIndex => $planId) {
                $details[] = [
                    'id' => (string) $planId,
                    'description' => $request->plan_detail[$planIndex][$rowIndex] ?? '',
                ];
            }

            CrPlanDetail::create([
                'keypoint' => $keypoint,
                'plan_detail_type' => $request->plan_detail_type,
                'plan_detail' => $details,
            ]);
        }

        return redirect()->back()->with('success', 'Plan Details saved successfully');
    }

    //  Edit / Update
    public function updatePlanDetails(Request $request, $id)
    {
        $request->validate([
            'keypoint' => 'required|string|max:255',
            'plan_detail' => 'required|array',
        ]);

        $planDetails = CrPlanDetail::findOrFail($id);
        $planDetails->update([
            'keypoint' => $request->keypoint,
            'plan_detail' => $request->plan_detail,
        ]);

        return redirect()->back()->with('success', 'Plan Detail updated successfully');
    }

    //  Delete
    public function deletePlanDetails($id)
    {
        $planDetails = CrPlanDetail::findOrFail($id);
        $planDetails->delete();

        return redirect()->back()->with('success', 'Plan Detail deleted successfully');
    }

    public function paymentHistory(Request $request)
    {
        $search = $request->input('search');

        $payments = Payment::with('billing')   // Payment ke saath billing
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_id', 'like', '%'.$search.'%')
                        ->orWhere('payment_id', 'like', '%'.$search.'%')
                        ->orWhere('status', 'like', '%'.$search.'%');
                })
                    ->orWhereHas('billing', function ($q) use ($search) {
                        $q->where('plan_name', 'like', '%'.$search.'%')
                            ->orWhere('plan_for', 'like', '%'.$search.'%')
                            ->orWhere('plan_duration', 'like', '%'.$search.'%')
                            ->orWhere('plan_amount', 'like', '%'.$search.'%')
                            ->orWhere('payable_amount', 'like', '%'.$search.'%');
                    });
            })
            ->orderBy('id', 'desc')
            ->paginate($request->get('limit', 10));

        return view('superadmin.paymenthistory.index', compact('payments'));
    }
}
