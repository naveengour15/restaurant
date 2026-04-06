<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\BdmRepositoryInterface;

class BdmController extends Controller
{
    protected $bdmRepository;

    public function __construct(BdmRepositoryInterface $bdmRepository)
    {
        $this->bdmRepository = $bdmRepository;
    }

    public function index(Request $request)
    {
        $data = $this->bdmRepository->index($request);
        print_R($data);die;
        return view('admin.bdm.index', compact('data'));
    }
  
    /**************************** END ****************************/
}
