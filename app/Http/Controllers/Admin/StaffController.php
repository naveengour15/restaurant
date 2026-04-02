<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\StaffRepositoryInterface;

class StaffController extends Controller
{
    protected $staffRepository;

    public function __construct(StaffRepositoryInterface $staffRepository)
    {
        $this->middleware('check.permission:Staffs,view')->only(['index']); 
        $this->staffRepository = $staffRepository;
    }

    public function index(Request $request)
    {
        $data = $this->staffRepository->index($request);
        return view('admin.staffs.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->staffRepository->store($request);
    }

    public function edit($id)
    {
        return response()->json($this->staffRepository->edit($id));
    }

    public function update(Request $request,$id)
    {
        return $this->staffRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->staffRepository->destroy($request,$id);
    }

    public function statusUpdate(Request $request, $id)
    {
        return $this->staffRepository->statusUpdate($request, $id);
    }
   
    /**************************** END ****************************/ 
}
