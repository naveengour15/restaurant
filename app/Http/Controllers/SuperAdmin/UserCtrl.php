<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Theme;
use App\Models\Tenant;

use App\Repositories\SuperAdmin\UserRepositoryInterface;

class UserCtrl extends Controller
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

        $activeThemes = Theme::where('status', 'active')
                     ->where('theme_type', 'webapp')
                     ->pluck('name', 'id');  // id => name

        $qractiveThemes = Theme::where('status', 'active')
                     ->where('theme_type', 'qrmenu')
                     ->pluck('name', 'id');  // id => name
        $menuThemes = Theme::where('status', 'active')
                     ->where('theme_type', 'generalmenu')
                     ->pluck('name', 'id');  // id => name

        $data['activeThemes'] = $activeThemes;
        $data['qractiveThemes'] = $qractiveThemes;
        $data['menuThemes'] = $menuThemes;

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


    public function changeStatus(Request $request, $id)
    {
        $option = $request->payment_option;

        if ($option == 'active') {
            Tenant::where('id', $id)->update(['payment_option' => 'active']);
        } else {
            Tenant::where('id', $id)->update(['payment_option' => 'inactive']);
        }

        return redirect()->back()->with('success', 'Payment option updated successfully.');
    }

    public function changeStoreStatus(Request $request, $id)
    {
        $option = $request->store_status;
        $tenant =  Tenant::where('id', $id)->first();
        $user =  User::where('id', $tenant->user_id)->first();
        if ($option == 'active') {
            Tenant::where('id', $id)->update(['store_status' => 'active']);
           // BuildSmsHelper::sendStoreActivation($tenant, $user);

        } else {
            Tenant::where('id', $id)->update(['store_status' => 'inactive']);
           // BuildSmsHelper::sendStoreDeactivation($tenant, $user);
        }

        return redirect()->back()->with('success', 'Store status updated successfully.');
    }

    public function tenantList(Request $request, $id)
    {
        $data['tenant'] = Tenant::findOrFail($id);

        // Search filter
        $search = $request->input('search');

        $data['users'] = Tenant::when($search, function ($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%');
        })
            ->orderBy('name')
            ->paginate(10); // adjust per page if needed

        $data['search'] = $search; // pass to view for form value

        return view('superadmin.users.tenantlist', $data);
    }

    
   
}
