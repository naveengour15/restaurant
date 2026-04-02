<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\ItemAddonRepositoryInterface;

class ItemAddonController extends Controller
{
    protected $itemAddonRepository;

    public function __construct(ItemAddonRepositoryInterface $itemAddonRepository)
    {
        $this->middleware('check.permission:Items,view')->only(['index']);       
        $this->itemAddonRepository = $itemAddonRepository;
    }

    public function index(Request $request)
    {
        $data = $this->itemAddonRepository->index($request);
        return view('admin.items_addons.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->itemAddonRepository->store($request);
    }

    public function edit($id)
    {
        $response = $this->itemAddonRepository->edit($id);

        return response()->json($response);
    }

    public function update(Request $request,$id)
    {
        return $this->itemAddonRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->itemAddonRepository->destroy($request,$id);
    }

    public function getByItem(Request $request)
    {
        $response = $this->itemAddonRepository->getByItem($request);
        return response()->json($response);
    }

    public function statusUpdate(Request $request, $id)
    {
        $response = $this->itemAddonRepository->statusUpdate($id);

        if ($response['status'] == 'error') {
            return back()->with('error', $response['msg']);
        }

        return back()->with('success', $response['msg']);
    }
       
    /**************************** END ****************************/
}
