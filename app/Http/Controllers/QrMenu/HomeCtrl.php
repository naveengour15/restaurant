<?php


namespace App\Http\Controllers\QrMenu;
use App\Repositories\QrTheme\QrRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Models\PosCart;
use App\Models\PosCartItemsDetail;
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

    public function loadCart(Request $request)
    {
        if($request->ajax()){
            // Get tenant id and table_no from request or session
            $tenantId = $request->tenant->id ?? null;  // current tenant
            $tableNo = $request->table_no ?? session('table_no'); // table number

            if (!$tenantId || !$tableNo) {
                return response()->json(['error' => 'Tenant or Table not found'], 404);
            }

            // Fetch the cart for this tenant and table
            $cart = PosCart::where('tenant_id', $tenantId)
                            ->where('table_no', $tableNo)
                            ->where('status', 'Active') // optional: only active carts
                            ->first();

            $items = $cart ? $cart->items()->with('product')->get() : collect();

            // Load the Blade view
            return view('qrtheme.'.request()->tenant->qr_theme.'.components.cartHome', [
                'items' => $items
            ]);
        }

        abort(404);
    }

    
    

  
}
