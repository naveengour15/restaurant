<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\InventoryItemRepositoryInterface;

class InventoryItemController extends Controller
{
   protected  $inventoryitemRepository;

    public function __construct(InventoryItemRepositoryInterface $inventoryitemRepository)
    {
        $this->inventoryitemRepository = $inventoryitemRepository;
    }

    public function index(Request $request)
    {
     
          $data =$this->inventoryitemRepository->index($request);
          return view('admin.inventory.inventory_item', compact('data'));
    }

  
    public function store(Request $request)
    {
         $response = $this->inventoryitemRepository->store($request);
        
        return response()->json($response);
    }

    public function edit($id)
    {
      return response()->json($this->inventoryitemRepository->edit($id));
    }

    public function update(Request $request, $id)
    {
        return response()->json($this->inventoryitemRepository->update($request, $id));
    }

    public function destroy(Request $request, $id)
    {
       $this->inventoryitemRepository->destroy($request, $id);
        return redirect()->back();
    }

    //  AJAX Status Update
    public function statusUpdate(Request $request, $id)
    {
        $this->inventoryitemRepository->statusUpdate($request, $id);
       return back();
    }
   
    /**************************** END ****************************/
}
