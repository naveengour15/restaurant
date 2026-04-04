<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\SubCategoryRepositoryInterface;

class SubCategoryController extends Controller
{
    protected $subCategoryRepository;

    public function __construct(SubCategoryRepositoryInterface $subCategoryRepository)
    {
        $this->middleware('check.permission:Categories,view')->only(['index']); 
        $this->subCategoryRepository = $subCategoryRepository;
    }

    public function index(Request $request)
    {
        $data = $this->subCategoryRepository->index($request);
        return view('admin.sub_category.index', compact('data'));
    }
 
    public function store(Request $request)
    {
        return $this->subCategoryRepository->store($request);
    }

    public function edit($id)
    {
        $response = $this->subCategoryRepository->edit($id);

        return response()->json($response);
    }

    public function update(Request $request,$id)
    {
        return $this->subCategoryRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->subCategoryRepository->destroy($request,$id);
    }

    public function statusUpdate(Request $request, $id)
    {
        return $this->subCategoryRepository->statusUpdate($request, $id);
    }
    
    /**************************** END ****************************/
}
