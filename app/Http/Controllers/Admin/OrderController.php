<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\OrderRepositoryInterface;
use App\Exports\OrderReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EarningReportExport;
use App\Exports\SalesReportExport;
use App\Exports\CustomerReportExport;


class OrderController extends Controller
{
    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->middleware('check.permission:POS,view')->only(['index']);           
        $this->orderRepository = $orderRepository;
    }

    public function index(Request $request)
    {
        $data = $this->orderRepository->index($request);
        return view('admin.orders.index', compact('data'));
    }

    public function storeOrder(Request $request)
    {
        return $this->orderRepository->storeOrder($request);
    }

    public function show(Request $request, int $order)
    {
        return $this->orderRepository->showOrder($request, $order);
    }

    public function complete(Request $request, int $order)
    {
        return $this->orderRepository->completeOrder($request, $order);
    }

    public function updateStatus(Request $request, int $order)
    {
        return $this->orderRepository->updateStatus($request, $order);
    }
   
    public function export(Request $request)
    {
        return $this->orderRepository->export($request);
    }

    public function exportEarningReport(Request $request)
    { 
        return $this->orderRepository->exportEarningReport($request);
    }

    public function exportSalesReport(Request $request)
    {
        return $this->orderRepository->exportSalesReport($request);
    }

    public function exportCustomerReport(Request $request)
    {
        return $this->orderRepository->exportCustomerReport($request);
    }
}


