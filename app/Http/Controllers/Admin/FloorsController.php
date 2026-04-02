<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\FloorsRepositoryInterface;

class FloorsController extends Controller
{
    
    protected $floorsRepository;
 
    public function __construct(FloorsRepositoryInterface $floorsRepository)
    {
        $this->middleware('check.permission:Tables,view')->only(['index']);       
        $this->floorsRepository = $floorsRepository;
    }

    public function index(Request $request)
    {
        $data = $this->floorsRepository->index($request);
        return view('admin.floors.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->floorsRepository->store($request);
    }

    public function edit($id)
    {
        return response()->json($this->floorsRepository->edit($id));
    }

    public function update(Request $request,$id)
    {
        return $this->floorsRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->floorsRepository->destroy($request,$id);
    }

    public function show($id)
    {
        return $this->floorsRepository->show($id);
    }
    
    /**************************** END ****************************/
}
