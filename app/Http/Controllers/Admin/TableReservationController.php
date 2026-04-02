<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\TableReservationRepositoryInterface;

class TableReservationController extends Controller
{
    protected $tableReservation;

    public function __construct(TableReservationRepositoryInterface $tableReservation)
    {
        $this->middleware('check.permission:Tables,view')->only(['index']);   
        $this->tableReservation = $tableReservation;
    }

    public function index(Request $request)
    {
        $data = $this->tableReservation->index($request);
        return view('admin.table_reservations.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->tableReservation->store($request);
    }

    public function edit($id)
    {
        $response = $this->tableReservation->edit($id);
        return response()->json($response);
    }

    public function update(Request $request,$id)
    {
        return $this->tableReservation->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->tableReservation->destroy($request,$id);
    }

        
    /**************************** END ****************************/
}
