<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;

interface TableRepositoryInterface
{
    public function index(Request $request);
    public function store(Request $request);
    public function edit($id);
    public function update(Request $request, $id);
    public function destroy(Request $request, $id);
    public function downloadQr($id);
    
}