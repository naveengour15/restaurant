<?php
 
namespace App\Repositories\Admin;
 

use Illuminate\Http\Request;
 
interface  BannerRepositoryInterface
{
    
 public function index(Request $request);
    public function store(Request $request);
    public function edit($id);
    public function update(Request $request, $id);
    public function delete(Request $request, $id);
    public function statusUpdate(Request $request, $id);
     public function getCategoryTime(Request $request, $id);
}
 