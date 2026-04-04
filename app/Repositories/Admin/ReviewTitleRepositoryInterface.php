<?php

namespace App\Repositories\Admin;

interface ReviewTitleRepositoryInterface
{
    public function index($request);
    public function store($request);
    public function edit($id);
    public function update($request, $id);
    public function destroy($request, $id);
    public function toggleStatus($id);
}
