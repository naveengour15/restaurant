<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface  InventoryStockRepositoryInterface
{
    public function index(Request $request);
    public function store(Request $request);
    public function outStockindex(Request $request);
    public function outStockstore(Request $request);
    public function statusUpdate(Request $request, $id); 

}