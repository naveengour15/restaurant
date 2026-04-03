<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\PlanBillingRepositoryInterface;

class PlanBillingController extends Controller
{
    protected $planBillingRepository;

    public function __construct(PlanBillingRepositoryInterface $planBillingRepository)
    {
        $this->planBillingRepository = $planBillingRepository;
    }

    public function billingHistory  (Request $request)
    {
        $data = $this->planBillingRepository->billingHistory($request);
        return view('admin.billings.index', compact('data'));
    }
 
  
    
    /**************************** END ****************************/
}