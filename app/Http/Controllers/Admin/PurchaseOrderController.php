<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PosOrder;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Repositories\Admin\PurchaseOrderRepositoryInterface;

class PurchaseOrderController extends Controller
{
   
    protected $purchaseOrderRepository;

    public function __construct(PurchaseOrderRepositoryInterface $purchaseOrderRepository)
    {
        $this->middleware('check.permission:Reports,view')->only(['index']);   
        $this->purchaseOrderRepository = $purchaseOrderRepository;
    }

    public function index(Request $request)
    {
        $hasFilters = $request->start_date || $request->end_date || $request->customer || $request->payment_method;

        if ($hasFilters && $request->get('reset')) {
            return redirect()->route('admin.inventory.purchase_order.index');
        }

        $data = $this->purchaseOrderRepository->index($request);
      //  $customers = $this->purchaseOrderRepository->getSuppliers(); 

        return view('admin.inventory.purchase_order.index', compact('data', 'customers', 'paymentMethods'));
    }

    /************************ END ************************/ 
}