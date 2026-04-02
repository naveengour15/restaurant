<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\BannerRepositoryInterface;

class BannerController extends Controller
{
    protected $bannerRepository;

    public function __construct(BannerRepositoryInterface $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    public function index(Request $request)
    {
        $data = $this->bannerRepository->index($request);
        return view('admin.banner.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->bannerRepository->store($request);
    }

    public function edit($id)
    {
        return $this->bannerRepository->edit($id);
    }

    public function update(Request $request, $id)
    {
        return $this->bannerRepository->update($request, $id);
    }

    public function delete(Request $request,$id)
    {
        return $this->bannerRepository->delete($request,$id);
    }

        public function statusUpdate(Request $request, $id)
    {
        return $this->bannerRepository->statusUpdate($request, $id);
    }

    public function getCategoryTime(Request $request, $id)
    {
        return $this->bannerRepository->getCategoryTime($request, $id);
    }
  
    /**************************** END ****************************/
}
