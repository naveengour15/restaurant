<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface RolePermissionRepositoryInterface
{
    public function index(Request $request);
    public function update(Request $request);
    public function storeRole(Request $request);
    public function staffStore(Request $request);
    
}

