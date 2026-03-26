<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\SuperAdmin\UserRepositoryInterface;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }


    public function index(Request $request)
    {
        $data   = $this->userRepository->index($request);
        $users  = $data['users'];
        $search = $data['search'];

        return view('superadmin.users.index', compact('search','users'));
    }

   

   
}
