<?php

namespace App\Repositories\SuperAdmin;

use Illuminate\Http\Request;

interface UserRepositoryInterface
{
    public function index(Request $request);
}