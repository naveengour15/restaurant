<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\HomeSectionRepositoryInterface;

class HomeSectionController extends Controller
{
    protected $homeSectionRepository;

    public function __construct(HomeSectionRepositoryInterface $homeSectionRepository)
    {
               
        $this->homeSectionRepository = $homeSectionRepository;
    }

    public function index(Request $request)
    {
        $data = $this->homeSectionRepository->index($request);
        return view('admin.home_section.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->homeSectionRepository->store($request);
    }

    public function edit($id)
    {
        $response = $this->homeSectionRepository->edit($id);

        return response()->json($response);
    }

    public function update(Request $request,$id)
    {
        return $this->homeSectionRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->homeSectionRepository->destroy($request,$id);
    }

    public function getByItem(Request $request)
    {
        $response = $this->homeSectionRepository->getByItem($request);
        return response()->json($response);
    }

//     public function statusUpdate(Request $request, $id)
// {
//     $response = $this->homeSectionRepository->statusUpdate($id);

//     if ($response['status'] == 'error') {
//         return back()->with('error', $response['msg']);
//     }

//     return back()->with('success', $response['msg']);
// }

    public function statusUpdate(Request $request, $id)
    {
<<<<<<< HEAD
        return $this->homeSectionRepository->statusUpdate($request, $id);
    }
=======
        $response = $this->homeSectionRepository->statusUpdate($id);

        if ($response['status'] == 'error') {
            return back()->with('error', $response['msg']);
        }

        return back()->with('success', $response['msg']);
    }

    /**************************** END ****************************/
>>>>>>> bfd04d9ece48f856ea041c7be3bcb9ab1a22c49e
}
