<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\KitchenRepositoryInterface;
use App\Models\PosCart;
use App\Models\PosCartItemsDetail;
use App\Models\PosSubCart;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class KitchenController extends Controller
{
   
    protected $kitchenRepository;

    public function __construct(KitchenRepositoryInterface $kitchenRepository)
    {
        $this->middleware('check.permission:Kitchens,view')->only(['index']);
        $this->kitchenRepository = $kitchenRepository;
    }

    public function index(Request $request)
    {
        $data = $this->kitchenRepository->index($request);
        if ($request->ajax()) {
            return view('admin.kitchens.partials.list', compact('data'));
        }
        return view('admin.kitchens.index', compact('data'));
    }

    
    public function liveOrder(Request $request)
    {
        $data = $this->kitchenRepository->index($request);
        if ($request->ajax()) {
            return view('admin.kitchens.partials.list', compact('data'));
        }
        return view('admin.kitchens.live', compact('data'));
    }

    public function markDone(Request $request)
    {
        try {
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

            $cart = PosCart::with('subCarts')
                ->where('id', $cartId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$cart) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Kitchen order not found.',
                ], 404);
            }

            DB::transaction(function () use ($authUser, $cart) {

                $subCarts = PosSubCart::where('cart_id', $cart->id)->get();

                if ($subCarts->isNotEmpty()) {

                    foreach ($subCarts as $subCart) {

                        // Update sub cart
                        $subCart->update([
                            'status' => 'done',
                            'updated_at' => now(),
                            'updated_by_id' => $authUser->id,
                            'updated_by_name' => $authUser->name,
                            'updated_by_role_id' => $authUser->updated_by_role_id,
                        ]);

                        // Update items of that sub cart
                        PosCartItemsDetail::where('cart_id', $cart->id)
                            ->where('sub_cart_id', $subCart->id)
                            ->whereIn('status', ['start'])
                            ->update([
                                'status' => 'done',
                                'updated_at' => now(),
                                'updated_by_id' => $authUser->id,
                                'updated_by_name' => $authUser->name,
                                'updated_by_role_id' => $authUser->updated_by_role_id,
                            ]);
                    }
                     
                     // 🔔 NOTIFICATION: Order Done
                         $receiver_type="user";
                         if($cart->order_from=="POS"){
                             $receiver_type="pos";
                         }
                        $this->createNotification([
                            'tenant_id' => $cart->tenant_id,
                            'pos_cart_id' => $cart->id,
                            'pos_sub_cart_id' => $subCart->id,
                            'table_name' => $cart->table_no,

                            'sender_id' => $authUser->id,
                            'sender_type' => 'kitchen',

                            'receiver_type' => $receiver_type,

                            'notification_type' => 'order_done',

                            'title' => '✅ Order Ready',
                            'body'  => 'Your order is ready to serve',

                            'data' => [
                                'cart_id' => $cart->id,
                                'sub_cart_id' => $subCart->id,
                            ],
                        ]);
                }
            });

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'cart_id' => $cart->id,
                ]);
            }

            return back()->with('success', 'Kitchen order marked as completed.');

        } catch (\Exception $e) {
            Log::error('Mark Done Error: ' . $e->getMessage(), [
                'cart_id' => $request->input('cart_id'),
                'user_id' => optional(Auth::user())->id,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Something went wrong. Please try again.',
                ], 500);
            }

            return back()->with('error', 'Something went wrong.');
        }
    }

    public function markDelay(Request $request)
    {
        try {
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
                ->whereIn('status', ['inprogress','completed','delayed'])
                ->update([
                    'status' => 'delayed',
                    'updated_at' => now(), // better than date()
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

        } catch (\Exception $e) {

            // Log error for debugging
            Log::error('Mark Delay Error: ' . $e->getMessage(), [
                'cart_id' => $request->input('cart_id'),
                'user_id' => optional(Auth::user())->id,
            ]);

            return response()->json([
                'status' => 'error',
                'msg' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    public function markStart(Request $request)
    {
        try {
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

            $cart = PosCart::with('subCarts')
                ->where('id', $cartId)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$cart) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Kitchen order not found.',
                ], 404);
            }

            // Get sub carts
            $subCarts = PosSubCart::where('cart_id', $cart->id)->get();

            if ($subCarts->isNotEmpty()) {

                foreach ($subCarts as $subCart) {

                    // Update sub cart
                    $subCart->update([
                        'status' => 'start',
                        'updated_at' => now(),
                        'updated_by_id' => $authUser->id,
                        'updated_by_name' => $authUser->name,
                        'updated_by_role_id' => $authUser->updated_by_role_id,
                    ]);

                    // Update items of that sub cart
                    PosCartItemsDetail::where('cart_id', $cart->id)
                        ->where('sub_cart_id', $subCart->id)
                        ->whereIn('status', ['inprogress'])
                        ->update([
                            'status' => 'start',
                            'updated_at' => now(),
                            'updated_by_id' => $authUser->id,
                            'updated_by_name' => $authUser->name,
                            'updated_by_role_id' => $authUser->updated_by_role_id,
                        ]);


                        
                }

                // 🔔 NOTIFICATION FIRE (IMPORTANT)
                $receiver_type="user";
                    if($cart->order_from=="POS"){
                        $receiver_type="pos";
                    }
                $this->createNotification([
                    'tenant_id' => $tenantId,
                    'pos_cart_id' => $cart->id,
                    'pos_sub_cart_id' => $subCart->id,

                    'table_name' => $cart->table_no,

                    // 🔹 kitchen → user
                    'sender_id' => $authUser->id,
                    'sender_type' => 'kitchen',

                    
                    'receiver_type' => $receiver_type,

                    'notification_type' => 'order_start',

                    'title' => '🍳 Order Started',
                    'body'  => 'Your order preparation has started',

                    'data' => [
                        'cart_id' => $cart->id,
                        'sub_cart_id' => $subCart->id,
                    ],
                ]);

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 'success',
                        'cart_id' => $cart->id,
                    ]);
                }
            }

            return back()->with('success', 'Kitchen order marked as cooking start.');

        } catch (\Exception $e) {

            Log::error('Mark Cooking Start Error: ' . $e->getMessage(), [
                'cart_id' => $request->input('cart_id'),
                'user_id' => optional(Auth::user())->id,
            ]);

            return response()->json([
                'status' => 'error',
                'msg' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }



    private function createNotification($data)
    {
        return Notification::create([

            'tenant_id'        => $data['tenant_id'] ?? null,
            'pos_cart_id'      => $data['pos_cart_id'] ?? null,
            'pos_sub_cart_id'  => $data['pos_sub_cart_id'] ?? null,
            'order_id'         => $data['order_id'] ?? null,

            'table_id'   => $data['table_id'] ?? null,
            'table_name' => $data['table_name'] ?? null,

            // 🔹 sender (kitchen)
            'sender_id'   => $data['sender_id'] ?? null,
            'sender_type' => $data['sender_type'] ?? 'Kitchen',

            // 🔹 receiver (user)
            'receiver_id'   => $data['receiver_id'] ?? null,
            'receiver_type' => $data['receiver_type'] ?? 'user',

            'notification_type' => $data['notification_type'] ?? 'order_start',

            'title' => $data['title'] ?? 'Order Update',
            'body'  => $data['body'] ?? '',

            'data' => isset($data['data']) ? json_encode($data['data']) : null,

            'send_type' => 'app',
            'status'    => 'sent',
        ]);
    }

    
    public function kitchenCheck(Request $request)
    {
        try {
            $authUser = Auth::user();
            // echo "<pre>";
            // print_r($authUser);

            if (!$authUser) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Unauthorized'
                ], 401);
            }

            // 🔥 Tenant ID
            $tenantId = optional($authUser->tenant)->id;

            if (!$tenantId) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Tenant not found'
                ], 422);
            }

            $lastId = (int) $request->get('last_id', 0);

            // 🔥 Get latest notification
            $notification = Notification::where('tenant_id', $tenantId)
                ->where('receiver_type', 'kitchen')
                ->whereIn('notification_type', ['order_send','order_request'])
                ->where('id', '>', $lastId)
                ->orderBy('id', 'desc')
                ->first();

            if (!$notification) {
                return response()->json([
                    'status' => 'success',
                    'data' => null
                ]);
            }

            // 🔥 Fetch cart items
            $items = PosCartItemsDetail::where('sub_cart_id', $notification->pos_sub_cart_id)->get();

            $itemNames = [];
            $maxItems = 3;

            foreach ($items as $index => $item) {

                if ($index >= $maxItems) {
                    break; // stop after 3 items
                }

                $name = $item->item_name;

                // variation add if exists
                if (!empty($item->variation_name)) {
                    $name .= ' (' . $item->variation_name . ')';
                }

                $itemNames[] = $name;
            }

            // if more than 3 items exist, add "..."
            if ($items->count() > $maxItems) {
                $itemNames[] = '...';
            }

            // final string
            $itemsList = implode(', ', $itemNames);

            // 🔥 Merge into body
            $mergedBody = $notification->body;

            if (!empty($itemsList)) {
                $mergedBody .= ' | Items: ' . $itemsList;
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'body' => $mergedBody, // ✅ merged body
                    'type' => $notification->notification_type,
                ]
            ]);

        } catch (\Exception $e) {

            Log::error('Kitchen Notification Check Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'msg' => 'Something went wrong'
            ], 500);
        }
    }

    public function AddminCheck(Request $request)
    {
        try {
            $authUser = Auth::user();

            if (!$authUser) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Unauthorized'
                ], 401);
            }

            // 🔥 Tenant ID
            $tenantId = optional($authUser->tenant)->id;

            if (!$tenantId) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Tenant not found'
                ], 422);
            }

            $lastId = (int) $request->get('last_id', 0);

            // 🔥 Get latest notification
            $notification = Notification::where('tenant_id', $tenantId)
                ->whereIn('receiver_type', ['kichen','pos'])
                ->whereIn('notification_type', ['order_send','order_request','order_start','order_done'])
                ->where('id', '>', $lastId)
                ->orderBy('id', 'desc')
                ->first();

            if (!$notification) {
                return response()->json([
                    'status' => 'success',
                    'data' => null
                ]);
            }

            // 🔥 Fetch cart items
            $items = PosCartItemsDetail::where('sub_cart_id', $notification->pos_sub_cart_id)->get();

            $itemNames = [];
            $maxItems = 3;

            foreach ($items as $index => $item) {

                if ($index >= $maxItems) {
                    break; // stop after 3 items
                }

                $name = $item->item_name;

                // variation add if exists
                if (!empty($item->variation_name)) {
                    $name .= ' (' . $item->variation_name . ')';
                }

                $itemNames[] = $name;
            }

            // if more than 3 items exist, add "..."
            if ($items->count() > $maxItems) {
                $itemNames[] = '...';
            }

            // final string
            $itemsList = implode(', ', $itemNames);

            // 🔥 Merge into body
            $mergedBody = $notification->body;

            if (!empty($itemsList)) {
                $mergedBody .= ' | Items: ' . $itemsList;
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'body' => $mergedBody, // ✅ merged body
                    'type' => $notification->notification_type,
                ]
            ]);

        } catch (\Exception $e) {

            Log::error('Kitchen Notification Check Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'msg' => 'Something went wrong'
            ], 500);
        }
    }
    
    /**************************** END ****************************/
}
