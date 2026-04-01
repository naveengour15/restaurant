<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\TaxRepositoryInterface;

class TaxController extends Controller
{
    protected $taxRepository;

    public function __construct(TaxRepositoryInterface $taxRepository)
    {
        $this->middleware('check.permission:Tax,view')->only(['index']);   
        $this->taxRepository = $taxRepository;
    }

    public function index(Request $request)
    {
        $data = $this->taxRepository->index($request);
        return view('admin.tax.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->taxRepository->store($request);
    }

    public function edit($id)
    {
        $response = $this->taxRepository->edit($id);

        return response()->json($response);
    }

    public function update(Request $request,$id)
    {
        return $this->taxRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->taxRepository->destroy($request,$id);
    }

    public function getByItem(Request $request)
    {
        $response = $this->taxRepository->getByItem($request);
        return response()->json($response);
    }


    public function statusUpdate(Request $request, $id)
    {
        $details = $this->taxRepository->toggleStatus($id);

        if (!$details) {
            return back()->with('error', 'Tax not found');
        }

        return back()->with('success', 'Status updated successfully');
    }

}
