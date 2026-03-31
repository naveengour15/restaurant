<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\HomeBannerRepositoryInterface;

class HomeBannerController extends Controller
{
    
 protected $homeBannerRepository;
 public function __construct(HomeBannerRepositoryInterface $homeBannerRepository)
    {
        $this->homeBannerRepository = $homeBannerRepository;
    }

    
    public function index(Request $request)
    {
        $data = $this->homeBannerRepository->index($request);
        return view('admin.home_banners.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->homeBannerRepository->store($request);
    }

    public function edit($id)
    {
        return $this->homeBannerRepository->edit($id);
    }

    public function update(Request $request, $id)
    {
        return $this->homeBannerRepository->update($request, $id);
    }

   
     public function delete(Request $request,$id)
    {
        return $this->homeBannerRepository->delete($request,$id);
    }

        public function statusUpdate(Request $request, $id)
    {
        return $this->homeBannerRepository->statusUpdate($request, $id);
    }

   

     public function getCategoryTime(Request $request, $id)
    {
        return $this->homeBannerRepository->getCategoryTime($request, $id);
    }
  

    // public function __construct(HomeBannerRepositoryInterface $homeBannerRepository)
    // {
    //     $this->homeBannerRepository = $homeBannerRepository;
    // }

    // public function index(Request $request)
    // {
    //     $data = $this->homeBannerRepository->index($request);
    //     return view('admin.home_banners.index', compact('data'));
    // }

    // public function store(Request $request)
    // {
    //     return $this->homeBannerRepository->store($request);
    // }

    // public function edit($id)
    // {
    //     return response()->json($this->homeBannerRepository->edit($id));
    // }

    // public function update(Request $request,$id)
    // {
    //     return $this->homeBannerRepository->update($request,$id);
    // }

    // public function delete(Request $request,$id)
    // {
    //     return $this->homeBannerRepository->delete($request,$id);
    // }

    // public function show($id)
    // {
    //     return $this->homeBannerRepository->show($id);
    // }
    
    //  public function getSubCategories($category_id)
    // {
    //     $data = $this->homeBannerRepository->getSubCategories($category_id);

    //     return response()->json($data);
    // }

    // public function statusUpdate(Request $request, $id)
    // {
    //     return $this->homeBannerRepository->statusUpdate($request, $id);
    // }

}
   

