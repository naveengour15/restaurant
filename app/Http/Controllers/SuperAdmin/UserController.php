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

        return view('superadmin.users.index', compact('data','users'));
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
   

   
}
