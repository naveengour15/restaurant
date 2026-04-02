<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\InventoryCategoryRepositoryInterface;

class InventoryCategoryController extends Controller
{
    protected $inventorycategoryRepository;

    public function __construct(InventoryCategoryRepositoryInterface $inventorycategoryRepository)
    {
        $this->inventorycategoryRepository = $inventorycategoryRepository;
    }

    public function index(Request $request)
    {
        $data = $this->inventorycategoryRepository->index($request);
        return view('admin.inventory.index', compact('data'));
    }

    public function store(Request $request)
    {
        $response = $this->inventorycategoryRepository->store($request);
        return response()->json($response);
    }

    public function edit($id)
    {
        return response()->json($this->inventorycategoryRepository->edit($id));
    }

    public function update(Request $request, $id)
    {
        return response()->json($this->inventorycategoryRepository->update($request, $id));
    }

    public function destroy(Request $request, $id)
    {
        $this->inventorycategoryRepository->destroy($request, $id);
        return redirect()->back();
    }

    public function statusUpdate(Request $request, $id)
    {
        $this->inventorycategoryRepository->statusUpdate($request, $id);
        return back();
    }

    /**************************** END ****************************/
}
