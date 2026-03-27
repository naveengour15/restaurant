<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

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

        return view('superadmin.users.index', compact('data','users'));
    }
    

    public function create()
    {
       // $data['organizations'] = Organization::orderBy('id', 'DESC')->get();
        $data['allusers'] = User::all();

        return view('superadmin.users.create', $data);

    }

    public function store(Request $request)
    {
        $data   = $this->userRepository->store($request);    
        return redirect()->route('superadmin.users.index')->with($data['status'], $data['msg']);
    }

    public function edit($id)
    {
        $data   = $this->userRepository->edit($id);        
        return view('superadmin.users.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data   = $this->userRepository->update($request, $id);    
        return redirect()->route('superadmin.users.index')->with($data['status'], $data['msg']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data   = $this->userRepository->destroy($id);    
        return redirect()->route('superadmin.users.index')->with($data['status'], $data['msg']);
    }
   

    
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data   = $this->userRepository->show($id);  
        return view('superadmin.users.show', $data);
    }

   
}
