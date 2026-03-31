<?php

namespace App\Repositories\SuperAdmin;

use Illuminate\Http\Request;

interface ThemeRepositoryInterface
{
    public function index(Request $request);
    public function store(Request $request);
    public function update(Request $request, int $id);
    public function edit($id);
}