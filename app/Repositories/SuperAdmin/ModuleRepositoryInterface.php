<?php

namespace App\Repositories\SuperAdmin;

use Illuminate\Http\Request;

interface ModuleRepositoryInterface
{
    public function index(Request $request);
    public function store(Request $request);
    public function statusUpdate(Request $request, $id);
    public function destroy($id);
}