<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface ReportRepositoryInterface
{
    public function index(Request $request);
   // public function urlIndex(Request $request);
}