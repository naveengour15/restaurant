<?php

namespace App\Repositories\SuperAdmin;

use Illuminate\Http\Request;

interface WebEnquiryRepositoryInterface
{
    public function show($id);
    public function createWebStore($id);
    public function webInquiries(Request $request);
    public function updateInquiryStatus(Request $request,$id);
    
    
}