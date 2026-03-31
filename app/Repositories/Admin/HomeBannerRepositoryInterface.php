<?php

namespace App\Repositories\Admin;
use Illuminate\Http\Request;
use App\Models\ActionLog;

interface HomeBannerRepositoryInterface
{
    
    // public function index(Request $request);
    // public function store(Request $request);
    // public function edit($id);
    // public function update(Request $request, $id);
    // public function delete(Request $request, $id);
    // public function getSubCategories($category_id);
    // public function statusUpdate(Request $request, $id);

    public function index(Request $request);
    public function store(Request $request);
    public function edit($id);
    public function update(Request $request, $id);
    public function delete(Request $request, $id);
    public function statusUpdate(Request $request, $id);
     public function getCategoryTime(Request $request, $id);


    

}