<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\TableRepositoryInterface;

class TableController extends Controller
{
    protected $tableRepository;

    public function __construct(TableRepositoryInterface $tableRepository)
    {
        $this->middleware('check.permission:Tables,view')->only(['index']);   
        $this->tableRepository = $tableRepository;
    }

    public function index(Request $request)
    {
        $data = $this->tableRepository->index($request);
        return view('admin.tables.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->tableRepository->store($request);
    }

    public function edit($id)
    {
        return response()->json($this->tableRepository->edit($id));
    }

    public function update(Request $request,$id)
    {
        return $this->tableRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->tableRepository->destroy($request,$id);
    }

    public function downloadQr($id)
    {
        return $this->tableRepository->downloadQr($id);
    }
    
        
    /**************************** END ****************************/
}
