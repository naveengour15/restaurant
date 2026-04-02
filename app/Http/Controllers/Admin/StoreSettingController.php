<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\StoreSettingRepositoryInterface;
use App\Models\City;

class StoreSettingController extends Controller
{
    protected $storeRepository;

    public function __construct(StoreSettingRepositoryInterface $storeRepository)
    {
        $this->middleware('check.permission:Store Settings,view')->only(['index']); 
        $this->storeRepository = $storeRepository;
    }

    public function index(Request $request)
    {
        $data = $this->storeRepository->index($request);
        return view('admin.store_settings.index', compact('data'));
    }

    public function update(Request $request,$id)
    {
        return $this->storeRepository->update($request,$id);
    }

   
    public function getCity($state)
    {
        $cities = City::where('state_id', $state)
                        ->where('status', 'active')
                        ->orderBy('name', 'asc')
                        ->get();

        $options = '<option value="">Select City</option>';

        foreach ($cities as $c) {
            $options .= '<option value="'.$c->name.'">'.$c->name.'</option>';
        }

        return response($options);
    }

    /**************************** END ****************************/
}
