<?php

namespace App\Repositories\SuperAdmin;

use Illuminate\Http\Request;

interface WebEnquiryRepositoryInterface
{
    public function webEnquiries(Request $request);
    public function createWebStore($id);
    public function show($id);
    public function deleteEnquiry($id);
    public function updateInquiryStatus(Request $request,$id); 
}