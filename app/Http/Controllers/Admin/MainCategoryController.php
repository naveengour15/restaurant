<?php
namespace App\Http\Controllers\Admin;

use App\Models\CrMainCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Admin\MainCategoryRepositoryInterface;

class MainCategoryController extends Controller
{
   protected $mainCategoryRepository;

    public function __construct(MainCategoryRepositoryInterface $mainCategoryRepository)
    {
        $this->middleware('check.permission:Categories,view')->only(['index']);           
        $this->mainCategoryRepository = $mainCategoryRepository;
    }

    public function index(Request $request)
    {
        $data = $this->mainCategoryRepository->index($request);
        return view('admin.maincategory.index', compact('data'));
    }

      public function store(Request $request)
    {
        return $this->mainCategoryRepository->store($request);
    }

     public function edit($id)
    {
        return response()->json($this->mainCategoryRepository->edit($id));
    }

    public function update(Request $request,$id)
    {
        return $this->mainCategoryRepository->update($request,$id);
    }

        public function destroy(Request $request,$id)
    {
        return $this->mainCategoryRepository->destroy($request,$id);
    }
    

    //class end
}
