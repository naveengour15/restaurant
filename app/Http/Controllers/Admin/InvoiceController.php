<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PosOrder;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Repositories\Admin\InvoiceRepositoryInterface;

class InvoiceController extends Controller
{
   
    protected $invoiceRepository;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository)
    {
        $this->middleware('check.permission:Invoices,view')->only(['index']);
        $this->invoiceRepository = $invoiceRepository;
    }

    public function index(Request $request)
    {
        $data = $this->invoiceRepository->index($request);
        return view('admin.invoices.index', compact('data'));
    }

    public function invoiceDetails($id)
    {
        $data = $this->invoiceRepository->details((int) $id);
        return view('admin.invoices.invoice-details', compact('data'));
    }


    public function downloadInvoice($id)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;

        $order = PosOrder::with(['tenant', 'customer', 'items'])
            ->where('tenant_id', $tenant->id)
            ->findOrFail($id);

        $items = $order->items ?? collect();

        $pdf = Pdf::loadView('admin.pdf.invoice', [
            'invoiceId' => $order->invoice_id ?? 'INV000'.$order->id,
            'tenant' => $order->tenant,
            'order' => $order,
            'customer' => $order->customer,
            'orderDate' => $order->created_at,
            'status' => $order->status,
            'items' => $items,
            'subtotal' => $order->subtotal ?? 0,
            'taxHalf' => ($order->tax ?? 0) / 2,
            'fulltax' => $order->tax ?? 0,
            'total' => $order->total ?? 0,
        ]);

        return $pdf->download('order-invoice.pdf');
    }

    public function downloadPrint($id)
    {
        $authUser = Auth::user();
        $tenant   = $authUser->tenant;

        $order = PosOrder::with(['tenant', 'customer', 'items','transactions'])
            ->where('tenant_id', $tenant->id)
            ->findOrFail($id);


        $items = $order->items ?? collect();

        $pdf = Pdf::loadView('admin.pdf.order-print', [
            'invoiceId' => $order->invoice_id ?? 'INV000'.$order->id,
            'tenant' => $order->tenant,
            'order' => $order,
            'customer' => $order->customer,
            'orderDate' => $order->created_at,
            'status' => $order->status,
            'items' => $items,
            'subtotal' => $order->subtotal ?? 0,
            'taxHalf' => ($order->tax ?? 0) / 2,
            'fulltax' => $order->tax ?? 0,
            'total' => $order->total ?? 0,
            'discount' => $order->transactions->first()->discount ?? 0,
            'pay_amount' => $order->transactions->first()->pay_amount ?? 0
        ]);

        return $pdf->download('order-print.pdf');
    }
   
    /**************************** END ****************************/
}
