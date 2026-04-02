<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\PurchaseOrderRepositoryInterface;

class PurchaseOrderController extends Controller
{
    protected $repo;

    public function __construct(PurchaseOrderRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
        $data = $this->repo->index($request);
        return view('admin.inventory.purchase_order', compact('data'));
    }

    public function store(Request $request)
    {
        return response()->json($this->repo->store($request));
    }

    public function edit($id)
    {
        return response()->json($this->repo->edit($id));
          
    }

    public function update(Request $request, $id)
    {
        return response()->json($this->repo->update($request, $id));
      
    }

    public function destroy(Request $request, $id)
    {
     
        $this->repo->destroy($request, $id);
        return redirect()->back();
    }

     public function statusUpdate(Request $request, $id)
    {
        $this->repo->statusUpdate($request, $id);
       return back();
    }

    /**************************** END ****************************/
}