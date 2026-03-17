<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\KitchenRepositoryInterface;
use App\Models\PosCart;
use App\Models\PosCartItemsDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KitchenController extends Controller
{
   
    protected $kitchenRepository;

    public function __construct(KitchenRepositoryInterface $kitchenRepository)
    {
        $this->kitchenRepository = $kitchenRepository;
    }

    public function index(Request $request)
    {
        $data = $this->kitchenRepository->index($request);
        return view('admin.kitchens.index', compact('data'));
    }

    public function markDone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_id' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'msg' => $validator->errors()->first(),
            ], 422);
        }

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        $cartId = (int) $request->input('cart_id');

        $cart = PosCart::where('id', $cartId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$cart) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Kitchen order not found.',
            ], 404);
        }

        PosCartItemsDetail::where('cart_id', $cart->id)->where('status','inprogress')->update([
            'status' => 'completed',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'cart_id' => $cart->id,
            ]);
        }

        return back()->with('success', 'Kitchen order marked as completed.');
    }

    public function markDelay(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_id' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'msg' => $validator->errors()->first(),
            ], 422);
        }

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        $cartId = (int) $request->input('cart_id');

        $cart = PosCart::where('id', $cartId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$cart) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Kitchen order not found.',
            ], 404);
        }

        PosCartItemsDetail::where('cart_id', $cart->id)
        ->where('status','inprogress')->update([
            'status' => 'delayed',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'cart_id' => $cart->id,
            ]);
        }

        return back()->with('success', 'Kitchen order marked as delayed.');
    }
   
}
