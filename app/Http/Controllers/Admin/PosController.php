<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Admin\PosRepositoryInterface;
use App\Models\PosCartItemsDetail;
use App\Models\PosCart;
use Illuminate\Support\Facades\Validator;

class PosController extends Controller
{
    protected $posRepository;

    public function __construct(PosRepositoryInterface $posRepository)
    {
        $this->posRepository = $posRepository;
    }

    public function index(Request $request)
    {
        $data = $this->posRepository->index($request);
        if ($request->ajax()) {
            $html = view('admin.pos.menu', compact('data'))->render();
            return response()->json(['html' => $html]);
        }
        return view('admin.pos.index', compact('data'));
    }

    public function itemDetails(Request $request, $item)
    {
        try {
            $data = $this->posRepository->itemDetails($request, $item);
            $html = view('admin.pos.item_details', $data)->render();
            return response()->json(['html' => $html]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 404);
        }
    }



    public function initializeCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => ['required', 'string', 'in:Table,Take Away,Delivery'],
            'table_id' => ['nullable', 'integer', 'min:1'],
            'customer_id' => ['nullable', 'integer'],
            'force_new' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'msg' => $validator->errors()->first()
            ], 422);
        }

        try {
            $payload = $this->posRepository->initializeCart($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 400);
        }
    }




    public function showCart(Request $request)
    {
        try {
            $payload = $this->posRepository->showCart($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 400);
        }
    }

    public function activeCarts(Request $request)
    {
        try {
            $payload = $this->posRepository->activeCarts($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 400);
        }
    }

    public function switchCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_id' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        try {
            $payload = $this->posRepository->switchCart($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 404);
        }
    }

    public function storeCartItems(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.cart_key' => ['required', 'string', 'max:255'],
            'lines.*.item_id' => ['required', 'integer'],
            'lines.*.name' => ['required', 'string', 'max:255'],
            'lines.*.qty' => ['required', 'integer', 'min:1'],
            'lines.*.price' => ['required', 'numeric', 'min:0'],
            'lines.*.item_offer_price' => ['nullable', 'numeric', 'min:0'],
            'lines.*.image' => ['nullable', 'string', 'max:1000'],
            'lines.*.size_id' => ['nullable'],
            'lines.*.size_label' => ['nullable', 'string', 'max:255'],
            'lines.*.addons' => ['nullable', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        try {
            $payload = $this->posRepository->storeCartItems($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 400);
        }
    }

    public function updateCartItemQty(Request $request, PosCartItemsDetail $cartItem)
    {
        try {
            $payload = $this->posRepository->updateCartItemQty($request, $cartItem);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 400;
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], is_numeric($code) && $code >= 400 && $code < 600 ? $code : 400);
        }
    }

    public function updateCartAddonQty(Request $request, PosCartItemsDetail $cartItem)
    {
        $validator = Validator::make($request->all(), [
            'addon_id' => ['required', 'integer', 'min:1'],
            'delta' => ['required', 'integer', 'in:-1,1'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        try {
            $payload = $this->posRepository->updateCartAddonQty($request, $cartItem);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 400;
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], is_numeric($code) && $code >= 400 && $code < 600 ? $code : 400);
        }
    }

    public function destroyCartItem(Request $request, PosCartItemsDetail $cartItem)
    {
        try {
            $payload = $this->posRepository->destroyCartItem($request, $cartItem);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 400;
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], is_numeric($code) && $code >= 400 && $code < 600 ? $code : 400);
        }
    }

    public function clearCart(Request $request)
    {
        try {
            $payload = $this->posRepository->clearCart($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 400);
        }
    }

    public function destroyCart(Request $request, PosCart $cart)
    {
        try {
            $payload = $this->posRepository->destroyCart($request, $cart);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], 404);
        }
    }

    public function sendToKitchen(Request $request)
    {
        try {
            $payload = $this->posRepository->sendToKitchen($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 400;
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], is_numeric($code) && $code >= 400 && $code < 600 ? $code : 400);
        }
    }

    public function addSubCartStore(Request $request)
    {
        try {
            $payload = $this->posRepository->addSubCartStore($request);
            return response()->json(array_merge(['status' => 'success'], $payload));
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 400;
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()], is_numeric($code) && $code >= 400 && $code < 600 ? $code : 400);
        }
    }

}
