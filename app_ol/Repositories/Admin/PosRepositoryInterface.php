<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface PosRepositoryInterface
{
    public function index(Request $request);
}

