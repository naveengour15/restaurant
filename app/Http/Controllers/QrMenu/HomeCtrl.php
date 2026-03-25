<?php


namespace App\Http\Controllers\QrMenu;
use App\Repositories\QrTheme\QrRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class HomeCtrl extends Controller
{
    protected $qrRepository;

    public function __construct(QrRepositoryInterface $qrRepository)
    {
        $this->qrRepository = $qrRepository;
    }

    public function index(Request $request)
    {
        $data = $this->qrRepository->index($request);

        // If it's an AJAX request (for category click), return partial
        if ($request->ajax()) {
            $itemHtml = view(
                'qrtheme.' . $request->tenant->qr_theme . '.partials.items',
                compact('data')
            )->render();

            return response()->json(['itemHtml' => $itemHtml]);
        }

        // Normal page load with filters
        return view(
            'qrtheme.' . $request->tenant->qr_theme . '.home',
            compact('data')
        );
    }

    
    

  
}
