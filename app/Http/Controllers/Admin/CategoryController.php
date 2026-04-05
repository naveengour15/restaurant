<?php

namespace App\Http\Controllers\Admin;
use App\Models\CrCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\CategoryRepositoryInterface;

class CategoryController extends Controller
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->middleware('check.permission:Categories,view')->only(['index']);
        $this->categoryRepository = $categoryRepository;
    }

    public function index(Request $request)
    {
        $data = $this->categoryRepository->index($request);
        return view('admin.category.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->categoryRepository->store($request);
    }

    public function edit($id)
    {
        return $this->categoryRepository->edit($id);
    }

    public function update(Request $request, $id)
    {
        return $this->categoryRepository->update($request, $id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->categoryRepository->destroy($request,$id);
    }

    public function statusUpdate(Request $request, $id)
    {
        return $this->categoryRepository->statusUpdate($request,$id);
    }
   
    /**************************** END ****************************/
}
