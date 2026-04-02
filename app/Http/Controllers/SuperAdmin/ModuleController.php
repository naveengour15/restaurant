<?php

namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\SuperAdmin\ModuleRepositoryInterface;

class ModuleController extends Controller
{
    protected $moduleRepo;

    public function __construct(ModuleRepositoryInterface $moduleRepo)
    {
        $this->moduleRepo = $moduleRepo;
    }

    public function index(Request $request)
    {
       $modules = $this->moduleRepo->index($request);
        return view('superadmin.module.index', compact('modules'));
    }

    public function store(Request $request)
    {
        return $this->moduleRepo->store($request);
    }

       public function statusUpdate(Request $request, $id)
    {
        return $this->moduleRepo->statusUpdate($request, $id);
    }
}