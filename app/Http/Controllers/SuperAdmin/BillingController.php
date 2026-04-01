<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Tenant;
use App\Models\Billing;
use App\Models\CrPlan;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use stdClass;
class BillingController extends Controller
{
    public function create($id)
    {
        $plans  = CrPlan::all();
        $tenant = Tenant::findOrFail($id);

        return view('superadmin.userbilling.create', compact('plans', 'tenant', 'id'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'tenant_id' => 'required|integer',
                'plan_id' => 'required|exists:cr_plans,id',
                'plan_duration' => 'required|in:monthly,quarterly,annually',
                'free_notification' => 'required',
                'total_amount' => 'required',
                'payment_type' => 'required',
                'pay_to' => 'required',
            ]);

            DB::beginTransaction();

            $tenant = Tenant::findOrFail($request->tenant_id);
            $plan   = CrPlan::findOrFail($request->plan_id);

            // Duration mapping
            $durationMap = [
                'monthly' => [
                    'plan_price'  => $plan->monthly_plan_price,
                    'offer_price' => $plan->monthly_offer_price,
                    'months'      => 'monthly',
                ],
                'quarterly' => [
                    'plan_price'  => $plan->quarterly_plan_price,
                    'offer_price' => $plan->quarterly_offer_price,
                    'months'      => 'quarterly',
                ],
                'annually' => [
                    'plan_price'  => $plan->annually_plan_price,
                    'offer_price' => $plan->annually_offer_price,
                    'months'      => 'annually',
                ],
            ];

            $selectedPlan = $durationMap[$request->plan_duration] ?? $durationMap['annually'];

            $planAmount  = $selectedPlan['plan_price'];
            $offerAmount = $selectedPlan['offer_price'];
            $months      = $selectedPlan['months'];

            $payableAmount = $offerAmount ?? $planAmount;

            $startDate = Carbon::now();

            $durationDaysMap = [
                'monthly' => 30,
                'quarterly' => 90,
                'annually' => 365,
            ];

            $endDate = now()->addDays($durationDaysMap[$months] ?? 30)->toDateString();

            // Insert payment record
            $payment = Payment::create([
                'tenant_id' => $request->tenant_id,
                'plan_id'   => $plan->id,
                'contact'   => $tenant->phone,
                'status'    => 'success',
            ]);

            $data = [
                'tenant_id'        => $request->tenant_id,
                'payment_table_id' => $payment->id,
                'contact'          => $tenant->phone,
                'plan_id'          => $plan->id,
                'plan_name'        => $plan->plan_name,
                'plan_for'         => $plan->plan_for,
                'plan_duration'    => $request->plan_duration,
                'plan_amount'      => $planAmount,
                'offer_amount'     => $offerAmount,
                'payable_amount'   => $payableAmount,
                'tax'              => 0,
                'plan_start_date'  => $startDate,
                'plan_end_date'    => $endDate,
                'payment_status'   => 'paid',
                'payment_method'   => $request->payment_type,
                'pay_to'           => $request->pay_to,
                'sms'              => $plan->sms ?? 0,
                'email'            => $plan->email ?? 0,
                'whatsapp'         => $plan->whatsapp ?? 0,
                'sms_status'       => 1,
                'email_status'     => 1,
                'whatsapp_status'  => 1,
            ];

            Billing::create($data);

            DB::commit();

            Log::info('Billing created successfully', [
                'tenant_id' => $request->tenant_id,
                'plan_id'   => $plan->id,
                'payment_id'=> $payment->id
            ]);

            return redirect()
                ->route('superadmin.users.index')
                ->with('success', 'Billing Added Successfully');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Billing creation failed', [
                'error_message' => $e->getMessage(),
                'file'          => $e->getFile(),
                'line'          => $e->getLine(),
                'request_data'  => $request->all()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function createBilling()
    {
        $plans = CrPlan::all();

        return view('superadmin.userbilling.create-billing', compact('plans'));
    }

    public function storeBilling(Request $request)
    {
        try {
            // $request->validate([
            //     'contact' => 'required|digits:10|regex:/^[6-9]\d{9}$/',
            //     'plan_id' => 'required',
            //     'plan_duration' => 'required|in:free, monthly,quarterly,annually',
            //     'free_notification' => 'required',
            //     'payment_type' => 'required',
            //     'pay_to' => 'required',
            // ]);

            DB::beginTransaction();
           
            // Duration mapping
            if($request->plan_id != 4){
                $plan   = CrPlan::findOrFail($request->plan_id);
            }else {
                $plan = new stdClass();
                $plan->id    = $request->plan_id;
                $plan->plan_name = '7 days free trail';
                $plan->sms        = 0;
                $plan->whatsapp   = 0;
                $plan->free_trial = 'free trail';
                $plan->plan_for   = 'pos';
                $plan->monthly_plan_price = 0;
                $plan->monthly_offer_price = 0;
                $plan->quarterly_plan_price = 0;
                $plan->quarterly_offer_price = 0;
                $plan->annually_plan_price = 0;
                $plan->annually_offer_price = 0;

            }

            // Duration mapping
            $durationMap = [
                'free' => [
                    'plan_price'  => 0,
                    'offer_price' => 0,
                    'days'        => 7,
                ],
                'monthly' => [
                    'plan_price'  => $plan->monthly_plan_price,
                    'offer_price' => $plan->monthly_offer_price,
                    'days'        => 30,
                ],
                'quarterly' => [
                    'plan_price'  => $plan->quarterly_plan_price,
                    'offer_price' => $plan->quarterly_offer_price,
                    'days'        => 90,
                ],
                'annually' => [
                    'plan_price'  => $plan->annually_plan_price,
                    'offer_price' => $plan->annually_offer_price,
                    'days'        => 365,
                ],
            ];
            $selectedPlan = $durationMap[$request->plan_duration] ?? $durationMap['annually'];

            $startDate = Carbon::now();
            $endDate   = $startDate->copy()->addDays($selectedPlan['days'])->toDateString();

            $planAmount  = $selectedPlan['plan_price'];
            $offerAmount = $selectedPlan['offer_price'];

            $payableAmount = $offerAmount ?? $planAmount;

           $chechTenant = Tenant::where('phone',$request->contact)->first();

            $tenantId =null;
            if(!empty($chechTenant))
            {
              $tenantId =  $chechTenant->id;
            }

            // Insert payment record
            $payment = Payment::create([
                'plan_id'   => $plan->id,
                'contact'   => $request->contact,
                'status'    => 'success',
            ]);

            if($plan->plan_name == 'Free Trail') {
                $request->merge([
                    'plan_duration' => 'days'
                ]);
            }
            $data = [
                'payment_table_id' => $payment->id,
                'tenant_id'        => $tenantId,
                'contact'          => $request->contact,
                'plan_id'          => $plan->id,
                'plan_name'        => $plan->plan_name,
                'plan_for'         => $plan->plan_for,
                'plan_duration'    => $request->plan_duration,
                'plan_amount'      => $planAmount,
                'offer_amount'     => $offerAmount,
                'payable_amount'   => $payableAmount,
                'tax'              => 0,
                'plan_start_date'  => $startDate,
                'plan_end_date'    => $endDate,
                'payment_status'   => 'paid',
                'payment_method'   => $request->payment_type,
                'pay_to'           => $request->pay_to,
                'sms'              => $plan->sms ?? 0,
                'email'            => $plan->email ?? 0,
                'whatsapp'         => $plan->whatsapp ?? 0,
                'sms_status'       => 1,
                'email_status'     => 1,
                'whatsapp_status'  => 1,
            ];

            Billing::create($data);

            DB::commit();

            Log::info('Billing created successfully', [
                'contact' => $request->contact,
                'plan_id'   => $plan->id,
                'payment_id'=> $payment->id
            ]);

            return redirect()
                ->route('superadmin.billinghistory.index')
                ->with('success', 'Billing Added Successfully');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Billing creation failed', [
                'error_message' => $e->getMessage(),
                'file'          => $e->getFile(),
                'line'          => $e->getLine(),
                'request_data'  => $request->all()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }


    public function getPlanDetail(Request $request)
    {
        $plan = CrPlan::find($request->plan_id);
        $amount = 0;

        if(!empty($plan)) {

            if($request->duration == 'monthly'){
                $amount = $plan->monthly_offer_price;
            }

            elseif($request->duration == 'quarterly'){
                $amount = $plan->quarterly_offer_price;
            }

            elseif($request->duration == 'annually'){
                $amount = $plan->annually_offer_price;
            }
        }

        return response()->json([
            'amount' => $amount
        ]);
    }
    
}
