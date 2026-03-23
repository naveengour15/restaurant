<?php


namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class HomeCtrl extends Controller
{
    public function index(Request $request)
    {
         $title = 'Landing Page';

        return view('webtheme.'.$request->tenant->theme.'.home', compact('title'));
    }
    
}
