<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface StoreSettingRepositoryInterface
{
    public function index(Request $request);
    public function update(Request $request, $id);
}