<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\InvoiceRepositoryInterface;

class InvoiceController extends Controller
{
   
    protected $invoiceRepository;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository)
    {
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
   
}
