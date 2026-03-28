<?php

namespace App\Repositories\Admin;
use Illuminate\Http\Request;

interface InvoiceRepositoryInterface
{
    public function index(Request $request);
    public function details(int $id);
}



