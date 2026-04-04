<?php

namespace App\Repositories\Admin;
use Illuminate\Http\Request;

interface PlanBillingRepositoryInterface
{
    public function billingHistory(Request $request);
}
