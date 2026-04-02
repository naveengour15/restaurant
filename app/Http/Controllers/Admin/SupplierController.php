<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\SupplierRepositoryInterface;

class SupplierController extends Controller
{
    protected $supplierRepo;

    public function __construct(SupplierRepositoryInterface $supplierRepo)
    {
        $this->supplierRepo = $supplierRepo;
    }

    public function index(Request $request)
    {
        $data = $this->supplierRepo->index($request);
        return view('admin.inventory.supplier', compact('data'));
    }

    public function store(Request $request)
    {
        
          $response = $this->supplierRepo->store($request);
        return response()->json($response);
    }

    public function edit($id)
    {
        return response()->json($this->supplierRepo->edit($id));
    }

    public function update(Request $request, $id)
    {
        return response()->json($this->supplierRepo->update($request, $id));
    }

    public function destroy(Request $request, $id)
    {
    
        $this->supplierRepo->destroy($request, $id);
        return redirect()->back();
    }

    public function statusUpdate(Request $request, $id)
    {

        $this->supplierRepo->statusUpdate($request, $id);
        return back();
    }

    /**************************** END ****************************/
}