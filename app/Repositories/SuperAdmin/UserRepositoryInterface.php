<?php

namespace App\Repositories\SuperAdmin;

use Illuminate\Http\Request;

interface UserRepositoryInterface
{
    public function index(Request $request);
    public function store(Request $request);
    public function edit($id);
    public function update(Request $request, $id);
    public function destroy($id);
    public function show($id);
    

}