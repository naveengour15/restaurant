<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\CouponRepositoryInterface;

class CouponController extends Controller
{
    protected $couponRepository;

    public function __construct(CouponRepositoryInterface $couponRepository)
    {
        $this->middleware('check.permission:Coupons,view')->only(['index']);
        $this->couponRepository = $couponRepository;
    }

    public function index(Request $request)
    {
        $data = $this->couponRepository->index($request);
        return view('admin.coupons.index', compact('data'));
    }

    public function store(Request $request)
    {
        return $this->couponRepository->store($request);
    }

    public function edit($id)
    {
        return response()->json($this->couponRepository->edit($id));
    }

    public function update(Request $request,$id)
    {
        return $this->couponRepository->update($request,$id);
    }

    public function destroy(Request $request,$id)
    {
        return $this->couponRepository->destroy($request,$id);
    }

        public function statusUpdate(Request $request, $id)
    {
        return $this->couponRepository->statusUpdate($request, $id);
    }

    /**************************** END ****************************/
}
