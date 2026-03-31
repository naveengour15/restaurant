<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface FloorsRepositoryInterface
{
    public function index(Request $request);
    public function show(Request $request,$id);
    public function store(Request $request);
    public function edit($id);
    public function update(Request $request, $id);
    public function destroy(Request $request, $id);
   
    
}