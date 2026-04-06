<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\ReportRepositoryInterface;

class ReportController extends Controller
{
   
    protected $reportRepository;

    public function __construct(ReportRepositoryInterface $reportRepository)
    {
        $this->middleware('check.permission:Reports,view')->only(['index']);   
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

    public function orderReport(Request $request)
    {
        $hasFilters = $request->start_date || $request->end_date || $request->customer || $request->payment_method;

        if ($hasFilters && $request->get('reset')) {
            return redirect()->route('admin.reports.order-report');
        }

        $data = $this->reportRepository->orderReport($request);
        $customers = $this->reportRepository->getCustomers(); 
        $paymentMethods = $this->reportRepository->getPaymentMethods();


        return view('admin.reports.order-report', compact('data', 'customers', 'paymentMethods'));
    

    }

     public function salesReport(Request $request)
    {
        $hasFilters = $request->start_date || $request->end_date || $request->customer || $request->payment_method;

        if ($hasFilters && $request->get('reset')) {
            return redirect()->route('admin.reports.sales-report');
        }

        $data = $this->reportRepository->salesReport($request);
        // echo "<pre>";
        // print_r($data);
        // die;
        $categories = $this->reportRepository->getCategories();

        return view('admin.reports.sales-report', compact('data', 'categories'));
    

    }

    public function customerReport(Request $request)
    {
        $hasFilters = $request->start_date || $request->end_date || $request->customer || $request->payment_method;

        if ($hasFilters && $request->get('reset')) {
            return redirect()->route('admin.reports.customer-report');
        }

        $data = $this->reportRepository->customerReport($request);
        $customers = $this->reportRepository->getCustomers(); 
        

        return view('admin.reports.customer-report', compact('data', 'customers'));
    

    }

    public function auditReport(Request $request)
    {
        $hasFilters = $request->start_date || $request->end_date || $request->customer || $request->payment_method;

        if ($hasFilters && $request->get('reset')) {
            return redirect()->route('admin.reports.audit-report');
        }

        $data = $this->reportRepository->auditReport($request);
        
        return view('admin.reports.audit-report', compact('data'));
    }

      public function tableReport(Request $request)
    {
        $hasFilters = $request->start_date || $request->end_date || $request->customer || $request->payment_method;

        if ($hasFilters && $request->get('reset')) {
            return redirect()->route('admin.reports.customer-report');
        }

        $data = $this->reportRepository->customerReport($request);
        $customers = $this->reportRepository->getCustomers(); 
        

        return view('admin.reports.customer-report', compact('data', 'customers'));
    

    }
   
    /**************************** END ****************************/
}
