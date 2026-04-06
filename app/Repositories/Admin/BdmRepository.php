<?php

namespace App\Repositories\Admin;
use App\Models\chaloonline\EmployeeRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BdmRepository  implements BdmRepositoryInterface
{
    public function index(Request $request)
    {
        // Base query
        return EmployeeRegistration::with('departmentObj', 'EcomRole')->get(); 
    }
    /**************************** END ****************************/  
}