<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PosOrder;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Repositories\Admin\ReportRepositoryInterface;

class ReportController extends Controller
{
   
    protected $reportRepository;

    public function __construct(ReportRepositoryInterface $reportRepository)
    {
        $this->reportRepository = $reportRepository;
    }

        public function index(Request $request)
        {
            $hasFilters = $request->start_date || $request->end_date || $request->customer || $request->payment_method;

            if ($hasFilters && $request->get('reset')) {
                return redirect()->route('admin.reports.index');
            }

            $data = $this->reportRepository->index($request);
            $customers = $this->reportRepository->getCustomers(); 
            $paymentMethods = $this->reportRepository->getPaymentMethods();

            return view('admin.reports.index', compact('data', 'customers', 'paymentMethods'));
        }
    
   
   
}
