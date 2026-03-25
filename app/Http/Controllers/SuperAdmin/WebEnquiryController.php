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


    public function webInquiries(Request $request)
    {
        $data = $this->webEnquiryRepository->webInquiries($request);
        $webInquiries = $data['webInquiries'];
        $search = $data['search'];

        return view('superadmin.webenquiries.index', compact('search','webInquiries'));
    }

    public function createWebStore($id)
    {
        return $this->webEnquiryRepository->createWebStore($id);
    }

    public function show($id)
    {
        $inquiry = $this->webEnquiryRepository->show($id);
        return view('superadmin.webenquiries.show', compact('inquiry'));
    }

    public function deleteInquiry($id)
    {
        return $this->webEnquiryRepository->deleteInquiry($id);
    }

    public function updateInquiryStatus(Request $request, $id)
    {
        return $this->webEnquiryRepository->updateInquiryStatus($request,$id);
    }


   
}
