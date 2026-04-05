<?php

namespace App\Repositories\Admin;
use Illuminate\Http\Request;

interface HomeSectionRepositoryInterface
{
    public function index(Request $request);
    public function getByItem(Request $request);
    public function store(Request $request);
    public function edit($id);
    public function update(Request $request, $id);
    public function destroy(Request $request, $id);
    public function statusUpdate(Request $request, $id);
    public function view(Request $request,$type , $id);
    public function updateItems(Request $request);
    
    
}



