<?php


namespace App\Http\Controllers\QrMenu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class HomeCtrl extends Controller
{
    public function index(Request $request)
    {
    
        $title = 'Restaurants';

        return view('qrtheme.'.$request->tenant->qr_theme.'.home', compact('title'));
    }

  public function allCategories(Request $request)
{ 
   
    //  echo "Tenant ID: ";
    // print_r($request->tenant->id);

    // echo "<br>Table ID: ";
    // print_r($request->table_id);

    // echo "<br>QR Menu: ";
    // print_r($request->qrmenu);

    // die;
     $title = 'All-categories';

    return view('qrtheme.'.$request->tenant->qr_theme.'.allcategories', compact('title'));
}
    
}
