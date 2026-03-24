<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PosOrder;
use Barryvdh\DomPDF\Facade\Pdf;

// use App\Repositories\Admin\ReportRepositoryInterface;

class ReportController extends Controller
{
   
    protected $reportRepository;

    // public function __construct(ReportRepositoryInterface $reportRepository)
    // {
    //     $this->reportRepository = $reportRepository;
    // }

    public function index(Request $request)
    {
       // $data = $this->staffRepository->index($request);
        return view('admin.reports.index');
    }
   
}
