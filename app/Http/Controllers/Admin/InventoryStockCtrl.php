<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\InventoryStockRepositoryInterface;

class InventoryStockCtrl extends Controller
{
    protected $inventoryStockRepository;

    public function __construct(InventoryStockRepositoryInterface $inventoryStockRepository)
    {
        $this->inventoryStockRepository = $inventoryStockRepository;
    }

    public function index(Request $request)
    {
        $data = $this->inventoryStockRepository->index($request);
        return view('admin.stock.index', compact('data'));
    }

      public function store(Request $request)
    {
        $response = $this->inventoryStockRepository->store($request);
        return response()->json($response);
    }

      public function outStockstore(Request $request)
    {
        $response = $this->inventoryStockRepository->outStockstore($request);
        return response()->json($response);
    }

    public function statusUpdate(Request $request, $id)
    {
        $this->inventoryStockRepository->statusUpdate($request, $id);
        return back();
    } 
      
    /**************************** END ****************************/
}