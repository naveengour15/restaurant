<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\SuperAdmin\WebEnquiryRepositoryInterface;

class WebEnquiryController extends Controller
{
    protected $webEnquiryRepository;

    public function __construct(WebEnquiryRepositoryInterface $webEnquiryRepository)
    {
        $this->webEnquiryRepository = $webEnquiryRepository;
    }


    public function webEnquiries(Request $request)
    {
        $data = $this->webEnquiryRepository->webEnquiries($request);
        $webEnquiries = $data['webEnquiries'];
        $search = $data['search'];

        return view('superadmin.webenquiries.index', compact('search','webEnquiries'));
    }

    public function createWebStore($id)
    {
        return $this->webEnquiryRepository->createWebStore($id);
    }

    public function show($id)
    {
        $enquiry = $this->webEnquiryRepository->show($id);
        return view('superadmin.webenquiries.show', compact('enquiry'));
    }

    public function deleteEnquiry($id)
    {
        return $this->webEnquiryRepository->deleteEnquiry($id);
    }

    public function updateInquiryStatus(Request $request, $id)
    {
        return $this->webEnquiryRepository->updateInquiryStatus($request,$id);
    }


   
}
