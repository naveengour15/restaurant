<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface PurchaseOrderRepositoryInterface
{
    public function index(Request $request);
    public function getSuppliers(Request $request);
   
}