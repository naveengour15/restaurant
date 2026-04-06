<?php

namespace App\Repositories\Admin;
use App\Models\CrRolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\CrCategory;
use App\Models\CrItem;
use App\Models\CrTable;
use App\Models\CrCustomer;
use App\Models\PosCart;
use App\Models\CrItemVariation;
use App\Models\CrItemAddon;
use App\Models\PosCartItemsDetail;
use App\Models\PosSubCart;
use App\Models\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Exceptions\HttpResponseException;

class PosRepository implements PosRepositoryInterface
{
     public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $rolePermissions = CrRolePermission::where('tenant_id', $tenantId)->get();

        $data['rolePermissions'] = $rolePermissions;
        $data['list'] = $rolePermissions;

        $data['categories'] = CrCategory::withCount([
            'items as items_count' => function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId)->whereNull('deleted_at');
            }
        ])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('category_name', 'asc')
            ->get(['id', 'category_name', 'image']);

        $search = trim((string) $request->get('q', ''));
        $foodTypes = (array) $request->input('food_type', []);

        $itemsQuery = CrItem::with(['category:id,category_name', 'variations' => function($q) {
                $q->whereNull('deleted_at')->where('status', 'Active');
            }])
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active');

        if ($search !== '') {
            $itemsQuery->where('item_name', 'like', '%' . $search . '%');
        }

        if (!empty($foodTypes)) {
            $itemsQuery->whereIn('food_type', $foodTypes);
        }

        $data['items'] = $itemsQuery->orderBy('item_name', 'asc')
            ->get(['id', 'category_id', 'item_name', 'image', 'price', 'offer_price', 'food_type', 'status']);

        $data['customers'] = CrCustomer::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'mobile_number']);

        $data['tables'] = CrTable::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Available')
            ->orderBy('table_name', 'asc')
            ->get(['id', 'table_name', 'status']);


        $data['food_types'] = CrItem::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->select('food_type', DB::raw('COUNT(*) as total'))
            ->groupBy('food_type')
            ->orderBy('food_type')
            ->get();

        $data['recent_orders'] = PosCart::with(['subCarts', 'customer:id,name'])
            ->where('tenant_id', $tenantId)
            ->orderByDesc('created_at')
            ->limit(12)
            ->get(['id', 'order_id', 'order_type', 'table_no', 'customer_id', 'status', 'created_at']);

        $data['filters'] = [
            'q' => $search,
            'food_type' => $foodTypes,
        ];

        return $data;
    }

    public function itemDetails(Request $request, $item)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $itemData = CrItem::with('category')
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->findOrFail($item);

        $variations = CrItemVariation::where('item_id', $itemData->id)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->get();

        $addons = CrItemAddon::where('item_id', $itemData->id)
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->get();

        return [
            'item' => $itemData,
            'variations' => $variations,
            'addons' => $addons,
        ];
    }

    public function initializeCart(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $orderType = (string) $request->input('order_type');
        $customerId = $request->filled('customer_id') ? (int) $request->input('customer_id') : null;
        $forceNew = (bool) $request->boolean('force_new', false);

        if ($orderType === 'Table') {
            $tableMeta = $this->resolveTableMeta($request, $tenantId);
            $tableNo = (string) ($tableMeta['table_no'] ?? '');

            if ($forceNew) {
                PosCart::where('status', 'active')
                    ->where('order_type', 'Table')
                    ->where('tenant_id', $tenantId)
                    ->where('table_no', $tableNo)
                    ->update(['status' => 'inActive']);
            }

            $cart = PosCart::where('status', 'active')
                ->where('order_type', 'Table')
                ->where('tenant_id', $tenantId)
                ->where('table_no', $tableNo)
                ->latest()
                ->first();

            if ($cart && empty($cart->order_id)) {
                $cart->order_id = $this->generateCartOrderId('Table', $tableNo);
                $cart->updated_by_id = $authUser->id;
                $cart->updated_by_name = $authUser->name;
                $cart->updated_by_role_id = $authUser->updated_by_role_id;
                $cart->save();
            }

            if (!$cart) {
                $cart = PosCart::create([
                    'customer_id' => $customerId,
                    'order_type' => 'Table',
                    'table_no' => $tableNo,
                    'order_id' => $this->generateCartOrderId('Table', $tableNo),
                    'status' => 'active',
                    'tenant_id' => $tenantId,
                    'updated_by_id' => $authUser->id,
                    'updated_by_name' => $authUser->name,
                    'updated_by_role_id' => $authUser->updated_by_role_id
                ]);
            } else {
                if (empty($cart->customer_id) && !empty($customerId)) {
                    $cart->customer_id = $customerId;
                    $cart->save();
                }
            }

            return $this->cartPayload($cart);
        }

        $sessionCart = $this->getActiveCartFromSession($request);
        if (!$forceNew && $sessionCart && (string) ($sessionCart->order_type ?? '') === $orderType) {
            if (empty($sessionCart->order_id)) {
                $sessionCart->order_id = $this->generateCartOrderId($orderType, null);
            }
            if (!empty($customerId) && (int) ($sessionCart->customer_id ?? 0) !== (int) $customerId) {
                $sessionCart->customer_id = $customerId;
            }
            $sessionCart->save();

            return $this->cartPayload($sessionCart);
        }

        if ($forceNew) {
            $cart = PosCart::create([
                'customer_id' => $customerId,
                'order_type' => $orderType,
                'table_no' => null,
                'order_id' => $this->generateCartOrderId($orderType, null),
                'status' => 'active',
                'tenant_id' => $tenantId,
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id
            ]);
        } else {
            $cart = PosCart::where('status', 'active')
                ->where('order_type', $orderType)
                ->where('tenant_id', $tenantId)
                ->latest()
                ->first();

            if ($cart && empty($cart->order_id)) {
                $cart->status = 'inActive';
                $cart->save();
                $cart = null;
            }

            if (!$cart) {
                $cart = PosCart::create([
                    'customer_id' => $customerId,
                    'order_type' => $orderType,
                    'table_no' => null,
                    'order_id' => $this->generateCartOrderId($orderType, null),
                    'status' => 'active',
                    'tenant_id' => $tenantId,
                    'updated_by_id' => $authUser->id,
                    'updated_by_name' => $authUser->name,
                    'updated_by_role_id' => $authUser->updated_by_role_id
                ]);
            } elseif (!empty($customerId) && (int) ($cart->customer_id ?? 0) !== (int) $customerId) {
                $cart->customer_id = $customerId;
                $cart->save();
            }
        }

        $request->session()->put($this->posCartSessionKey(), $cart->id);

        return $this->cartPayload($cart);
    }

    public function showCart(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $orderType = trim((string) $request->input('order_type', ''));
        $hasTableId = $request->filled('table_id');

        if ($orderType === 'Table' || $hasTableId) {
            if (!$hasTableId) {
                return [
                    'cart_id' => null,
                    'pay_enabled' => false,
                    'send_to_kitchen_enabled' => false,
                    'cart' => null,
                    'items' => [],
                ];
            }

            $tableMeta = $this->resolveTableMeta($request, $tenantId);
            $tableNo = (string) ($tableMeta['table_no'] ?? '');

            $cart = PosCart::where('status', 'active')
                ->where('order_type', 'Table')
                ->where('tenant_id', $tenantId)
                ->where('table_no', $tableNo)
                ->latest()
                ->first();

            if (!$cart) {
                return [
                    'cart_id' => null,
                    'pay_enabled' => false,
                    'send_to_kitchen_enabled' => false,
                    'cart' => null,
                    'items' => [],
                ];
            }

            return $this->cartPayload($cart);
        }

        $cart = $this->getActiveCartFromSession($request);
        if (!$cart) {
            return [
                'cart_id' => null,
                'pay_enabled' => false,
                'send_to_kitchen_enabled' => false,
                'cart' => null,
                'items' => [],
            ];
        }
        return $this->cartPayload($cart);
    }

    public function activeCarts(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $cart = $this->getActiveCartFromSession($request);

        $drafts = PosCart::with('customer')
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->whereNotNull('order_id')
            ->orderByDesc('updated_at')
            ->limit(200)
            ->get();

        $totalsByCart = collect();
        if ($drafts->isNotEmpty()) {
            $totalsByCart = PosCartItemsDetail::selectRaw('cart_id, SUM(total) as subtotal, SUM(item_qty) as items_qty')
                ->whereIn('cart_id', $drafts->pluck('id')->all())
                ->groupBy('cart_id')
                ->get()
                ->keyBy('cart_id');
        }

        $taxRate = 0.18;
        $payload = $drafts->map(function (PosCart $row) use ($totalsByCart, $taxRate) {
            $subtotal = (float) optional($totalsByCart->get($row->id))->subtotal;
            $itemsQty = (int) optional($totalsByCart->get($row->id))->items_qty;
            $tax = (float) round($subtotal * $taxRate, 2);
            $total = (float) round($subtotal + $tax, 2);

            $customer = $row->customer;
            $customerName = $customer ? (string) ($customer->name ?? '') : '';
            $customerPhone = $customer ? (string) ($customer->mobile_number ?? '') : '';

            return [
                'id' => $row->id,
                'order_id' => (string) ($row->order_id ?? ''),
                'order_type' => (string) ($row->order_type ?? ''),
                'table_no' => (string) ($row->table_no ?? ''),
                'customer_id' => $row->customer_id ? (int) $row->customer_id : null,
                'customer_name' => $customerName,
                'customer_phone' => $customerPhone,
                'items_qty' => $itemsQty,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'updated_at' => optional($row->updated_at)->toIso8601String(),
                'created_at' => optional($row->created_at)->toIso8601String(),
            ];
        })->values();

        return [
            'active_cart_id' => $cart ? (int) $cart->id : null,
            'drafts' => $payload,
        ];
    }

    public function switchCart(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $cartId = (int) $request->input('cart_id');
        $cart = PosCart::where('id', $cartId)
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->first();

        if (!$cart) {
            throw new \Exception('Draft cart not found.', 404);
        }

        $request->session()->put($this->posCartSessionKey(), $cart->id);
        return $this->cartPayload($cart);
    }

    public function storeCartItems(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        $cart = $this->getOrCreateActiveCart($request);
        $lines = $request->input('lines', []);

        DB::transaction(function () use ($cart, $lines, $tenantId) {
            foreach ($lines as $line) {
                $cartKey = (string) ($line['cart_key'] ?? '');
                $qty = (int) ($line['qty'] ?? 1);

                if ($cartKey === '' || $qty < 1) {
                    continue;
                }

                $itemId = (int) ($line['item_id'] ?? 0);
                if ($itemId <= 0 || !$tenantId) {
                    continue;
                }

                $item = CrItem::where('tenant_id', $tenantId)
                    ->whereNull('deleted_at')
                    ->where('status', 'Active')
                    ->find($itemId);

                if (!$item) {
                    continue;
                }

                $row = new PosCartItemsDetail();
                $row->cart_id = $cart->id;
                $row->cart_key = $cartKey;
                $row->item_qty = $qty;

                $row->item_id = $itemId;
                $row->item_name = (string) ($item->item_name ?? ($line['name'] ?? ''));
                $row->item_image = (string) ($line['image'] ?? '');

                $sizeId = $line['size_id'] ?? null;
                $variationId = ($sizeId === null || $sizeId === '') ? null : (int) $sizeId;
                $variation = null;
                if ($variationId) {
                    $variation = CrItemVariation::where('item_id', $itemId)
                        ->whereNull('deleted_at')
                        ->where('status', 'Active')
                        ->find($variationId);
                    if (!$variation) {
                        $variationId = null;
                    }
                }

                $basePrice = (float) (($variation && $variation->price !== null) ? $variation->price : ($item->price ?? 0));
                $baseOfferPrice = (float) (($variation && $variation->offer_price !== null) ? $variation->offer_price : ($item->offer_price ?? 0));
                $effectiveBasePrice = $this->effectivePrice($basePrice, $baseOfferPrice);

                $row->variation_id = $variationId ?: null;
                $row->variation_name = $variation ? (string) ($variation->size ?? '') : '';
                $row->variation_qty = $variationId ? (int) $row->item_qty : null;
                $row->variation_price = $variationId ? (float) ($variation->price ?? 0) : null;
                $row->variation_offer_price = $variationId ? (float) ($variation->offer_price ?? 0) : null;
                $row->item_price = $basePrice;
                $row->item_offer_price = $baseOfferPrice;

                $addonsInput = $line['addons'] ?? [];
                $addonQtyMap = [];
                if (is_array($addonsInput)) {
                    foreach ($addonsInput as $addonLine) {
                        $addonId = (int) ($addonLine['id'] ?? 0);
                        $addonQty = (int) ($addonLine['qty'] ?? 0);
                        if ($addonId > 0 && $addonQty > 0) {
                            $addonQtyMap[$addonId] = ($addonQtyMap[$addonId] ?? 0) + $addonQty;
                        }
                    }
                }

                $normalizedAddons = [];
                $addonsUnitTotal = 0.0;
                if (!empty($addonQtyMap)) {
                    $addonRows = CrItemAddon::where('item_id', $itemId)
                        ->whereNull('deleted_at')
                        ->where('status', 'Active')
                        ->whereIn('id', array_keys($addonQtyMap))
                        ->get()
                        ->keyBy('id');

                    foreach ($addonQtyMap as $addonId => $addonQty) {
                        $addonRow = $addonRows->get($addonId);
                        if (!$addonRow)
                            continue;

                        $addonPrice = (float) ($addonRow->price ?? 0);
                        $addonOfferPrice = (float) ($addonRow->offer_price ?? 0);
                        $effectiveAddonPrice = $this->effectivePrice($addonPrice, $addonOfferPrice);

                        $addonsUnitTotal += $effectiveAddonPrice * $addonQty;
                        $normalizedAddons[] = [
                            'id' => (string) $addonRow->id,
                            'name' => (string) ($addonRow->name ?? ''),
                            'qty' => $addonQty,
                            'price' => (float) round($addonPrice, 2),
                            'offer_price' => (float) round($addonOfferPrice, 2),
                        ];
                    }
                }

                $row->addons = $normalizedAddons;
                $row->total = ((int) $row->item_qty) * $effectiveBasePrice + $addonsUnitTotal;
                $row->save();
            }
        });

        return $this->cartPayload($cart);
    }

    public function updateCartItemQty(Request $request, $cartItem)
    {
        $cart = $this->getOrCreateActiveCart($request);
        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            throw new \Exception('Invalid cart item.', 403);
        }

        $delta = (int) $request->input('delta', 0);
        if (!in_array($delta, [-1, 1], true)) {
            throw new \Exception('Invalid qty update.', 422);
        }

        $nextQty = max(1, (int) $cartItem->item_qty + $delta);
        $cartItem->item_qty = $nextQty;
        $cartItem->save();

        return $this->cartPayload($cart);
    }

    public function updateCartAddonQty(Request $request, $cartItem)
    {
        $cart = $this->getOrCreateActiveCart($request);
        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            throw new \Exception('Invalid cart item.', 403);
        }

        $addonId = (int) $request->input('addon_id');
        $delta = (int) $request->input('delta');

        $addons = $cartItem->addons;
        if (!is_array($addons)) {
            $addons = [];
        }

        $found = false;
        $nextAddons = [];
        foreach ($addons as $addon) {
            $id = (int) ($addon['id'] ?? 0);
            $qty = (int) ($addon['qty'] ?? 0);
            if ($id === $addonId) {
                $found = true;
                $qty = max(0, $qty + $delta);
            }

            if ($id > 0 && $qty > 0) {
                $nextAddons[] = [
                    'id' => (string) $id,
                    'name' => (string) ($addon['name'] ?? ''),
                    'qty' => $qty,
                    'price' => (float) ($addon['price'] ?? 0),
                    'offer_price' => (float) ($addon['offer_price'] ?? 0),
                ];
            }
        }

        if (!$found) {
            throw new \Exception('Addon not found on this item.', 404);
        }

        $cartItem->addons = $nextAddons;

        $itemId = (int) ($cartItem->item_id ?? 0);
        $sizeId = $cartItem->variation_id ? (int) $cartItem->variation_id : null;
        $newKey = $this->buildCartKey($itemId, $sizeId, $nextAddons);

        if ($newKey !== (string) $cartItem->cart_key) {
            $existing = PosCartItemsDetail::where('cart_id', $cart->id)
                ->where('cart_key', $newKey)
                ->where('id', '!=', $cartItem->id)
                ->first();

            if ($existing) {
                $existing->item_qty = (int) ($existing->item_qty ?? 0) + (int) ($cartItem->item_qty ?? 0);
                $existing->addons = $nextAddons;
                $existing->save();
                $cartItem->delete();
                $cartItem = $existing;
            } else {
                $cartItem->cart_key = $newKey;
                $cartItem->save();
            }
        } else {
            $cartItem->save();
        }

        $tenantId = optional(Auth::user()->tenant)->id;
        $this->refreshCartPrices(collect([$cartItem]), $tenantId);

        return $this->cartPayload($cart);
    }

    public function destroyCartItem(Request $request, $cartItem)
    {
        $cart = $this->getOrCreateActiveCart($request);

        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            throw new \Exception('Invalid cart item.', 403);
        }

        if ($cartItem->status === 'inprogress') {
            throw new \Exception('Item already sent to kitchen. Cannot remove.', 400);
        }

        $cartItem->delete();

        return $this->cartPayload($cart);
    }

    public function clearCart(Request $request)
    {
        $cart = $this->getOrCreateActiveCart($request);

        $orderType = (string) ($cart->order_type ?? '');
        if ($orderType === 'Table') {
            return $this->cartPayload($cart);
        }

        PosCartItemsDetail::where('cart_id', $cart->id)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'pending');
            })
            ->delete();

        $sessionKey = $this->posCartSessionKey();
        $authUser = Auth::user();

        if ($orderType !== '' || !empty($cart->order_id)) {
            $cart->status = 'inActive';
            $cart->updated_by_id = $authUser->id;
            $cart->updated_by_name = $authUser->name;
            $cart->updated_by_role_id = $authUser->updated_by_role_id;
            $cart->save();
        }

        $request->session()->forget($sessionKey);

        return [
            'cart_id' => null,
            'pay_enabled' => false,
            'send_to_kitchen_enabled' => false,
            'cart' => null,
            'items' => [],
        ];
    }

    public function destroyCart(Request $request, $cart)
    {
        if ((string) ($cart->status ?? '') !== 'active') {
            throw new \Exception('Draft cart not found.', 404);
        }

        $deletedId = (int) $cart->id;

        DB::transaction(function () use ($cart) {
            PosCartItemsDetail::where('cart_id', $cart->id)->delete();
            $cart->delete();
        });

        $sessionKey = $this->posCartSessionKey();
        $activeCartId = (int) $request->session()->get($sessionKey);

        if ($activeCartId === $deletedId) {
            $request->session()->forget($sessionKey);
            $newCart = $this->getOrCreateActiveCart($request);
            return array_merge(['deleted_cart_id' => $deletedId], $this->cartPayload($newCart));
        }

        return ['deleted_cart_id' => $deletedId];
    }

    public function sendToKitchen(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $cartId = $request->filled('cart_id') ? (int) $request->input('cart_id') : null;
        $cart = null;

        if ($cartId) {
            $cart = PosCart::where('id', $cartId)
                ->where('tenant_id', $tenantId)
                ->whereIn('status', ['active'])
                ->first();
        }

        if (!$cart) {
            $sessionCartId = $request->session()->get($this->posCartSessionKey());
            if ($sessionCartId) {
                $cart = PosCart::where('id', (int) $sessionCartId)
                    ->where('tenant_id', $tenantId)
                    ->whereIn('status', ['active'])
                    ->first();
            }
        }

        if (!$cart) {
            throw new \Exception('Draft cart not found.', 404);
        }

        $orderType = trim((string) ($cart->order_type ?? ''));
        if ($orderType === 'Table' && trim((string) ($cart->table_no ?? '')) === '') {
            throw new \Exception('Please select a table before sending to kitchen.', 422);
        }

        $pendingCount = PosCartItemsDetail::where('cart_id', $cart->id)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'pending');
            })
            ->count();

        if ($pendingCount <= 0) {
            throw new \Exception('No pending items found to send to kitchen.', 400);
        }

        if ($orderType === 'Table') {
            DB::transaction(function () use ($authUser, $cart) {
                $subCart = PosSubCart::create([
                    'cart_id' => (int) $cart->id,
                    'status' => 'inprogress',
                    'updated_by_id' => $authUser->id,
                    'updated_by_name' => $authUser->name,
                    'updated_by_role_id' => $authUser->updated_by_role_id,
                ]);

                PosCartItemsDetail::where('cart_id', $cart->id)
                    ->where(function ($q) {
                        $q->whereNull('status')->orWhere('status', 'pending');
                    })
                    ->update([
                        'sub_cart_id' => (int) $subCart->id,
                        'status' => 'inprogress',
                        'updated_at' => now(),
                        'updated_by_id' => $authUser->id,
                        'updated_by_name' => $authUser->name,
                        'updated_by_role_id' => $authUser->updated_by_role_id,
                    ]);

                $tableNo = $cart->table_no;
                $this->createNotification([
                    'tenant_id' => $cart->tenant_id,
                    'pos_cart_id' => $cart->id,
                    'pos_sub_cart_id' => $subCart->id,
                    'table_id' => $cart->table_id ?? null,
                    'table_name' => $tableNo,
                    'sender_type' => 'pos',
                    'receiver_type' => 'kitchen',
                    'receiver_id' => $cart->tenant_id,
                    'sender_id' => $cart->tenant_id,
                    'title' => '🍽️ New Order from ' . $tableNo,
                    'body' => 'A new order has been placed from ' . $tableNo . '. Please start preparing it.',
                    'data' => json_encode([
                        'cart_id' => $cart->id,
                        'sub_cart_id' => $subCart->id
                    ])
                ]);
            });

            return $this->cartPayload($cart);
        }

        PosCartItemsDetail::where('cart_id', $cart->id)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'pending');
            })
            ->update([
                'status' => 'inprogress',
                'updated_at' => now(),
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id
            ]);

        $request->session()->forget($this->posCartSessionKey());

        return ['cart_id' => (int) $cart->id];
    }

    public function addSubCartStore(Request $request)
    {
        $cart = $this->getOrCreateActiveCart($request);
        $authUser = Auth::user();
        $sessionKey = $this->posCartSessionKey();

        $itemsCount = PosCartItemsDetail::where('cart_id', $cart->id)->count();
        if ($itemsCount <= 0) {
            throw new \Exception('No items found in cart.', 400);
        }

        $orderType = (string) ($cart->order_type ?? '');

        $subCart = PosSubCart::create([
            'cart_id' => (int) $cart->id,
            'status' => 'inprogress',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ]);

        PosCartItemsDetail::where('cart_id', $cart->id)
            ->whereNull('sub_cart_id')
            ->update([
                'sub_cart_id' => (int) $subCart->id,
                'updated_at' => now(),
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
            ]);

        PosCartItemsDetail::where('cart_id', $cart->id)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'pending');
            })
            ->update([
                'status' => 'inprogress',
                'updated_at' => now(),
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
            ]);

        $request->session()->put($sessionKey, $cart->id);
        return $this->cartPayload($cart);
    }

    /**************************** PRIVATE HELPERS ****************************/

    private function generateCartOrderId(string $orderType, ?string $tableNo = null): string
    {
        $typeKey = '';
        switch (strtolower($orderType)) {
            case 'table': $typeKey = 'TB'; break;
            case 'take away':
            case 'takeaway': $typeKey = 'TA'; break;
            case 'delivery': $typeKey = 'D'; break;
            default: $typeKey = 'OT';
        }
        $uniqueId = strtoupper(Str::random(4));
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $storeName = $tenant->name;
        $storeCode = strtoupper(substr(preg_replace('/\s+/', '', $storeName), 0, 3));
        return $storeCode . '-' . $typeKey . '-' . $uniqueId . '-' . date('YmdHis');
    }

    private function posCartSessionKey(): string
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        return $tenantId ? ('pos_cart_id_tenant_' . $tenantId) : 'pos_cart_id';
    }

    private function resolveTableMeta(Request $request, ?int $tenantId): array
    {
        $tableId = $request->filled('table_id') ? (int) $request->input('table_id') : null;
        if (!$tableId) return ['id' => null, 'table_no' => null];

        if (!$tenantId) {
            throw new HttpResponseException(response()->json(['status' => 'error', 'msg' => 'Tenant not found.'], 404));
        }

        $table = CrTable::where('id', $tableId)->where('tenant_id', $tenantId)->first();
        if (!$table) {
            throw new HttpResponseException(response()->json(['status' => 'error', 'msg' => 'Table not found.'], 404));
        }

        return ['id' => $tableId, 'table_no' => (string) ($table->table_name ?? '')];
    }

    private function getOrCreateActiveCart(Request $request): PosCart
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        $orderType = trim((string) $request->input('order_type', ''));
        $hasTableId = $request->filled('table_id');

        if ($orderType === 'Table' || $hasTableId) {
            $tableMeta = $this->resolveTableMeta($request, $tenantId);
            if (!$tableMeta['id'] || !$tableMeta['table_no']) {
                throw new HttpResponseException(response()->json(['status' => 'error', 'msg' => 'Please select a table to start a new order.'], 422));
            }

            $cart = PosCart::where('status', 'active')
                ->where('order_type', 'Table')
                ->where('tenant_id', $tenantId)
                ->where('table_no', $tableMeta['table_no'])
                ->latest()
                ->first();

            if ($cart && empty($cart->order_id)) {
                $cart->order_id = $this->generateCartOrderId('Table', $tableMeta['table_no']);
                $cart->updated_by_id = $authUser->id;
                $cart->updated_by_name = $authUser->name;
                $cart->updated_by_role_id = $authUser->updated_by_role_id;
                $cart->save();
            }

            if (!$cart) {
                $customerId = $request->filled('customer_id') ? (int) $request->input('customer_id') : null;
                $cart = PosCart::create([
                    'customer_id' => $customerId,
                    'order_type' => 'Table',
                    'table_no' => $tableMeta['table_no'],
                    'order_id' => $this->generateCartOrderId('Table', $tableMeta['table_no']),
                    'status' => 'active',
                    'tenant_id' => $tenantId,
                    'updated_by_id' => $authUser->id,
                    'updated_by_name' => $authUser->name,
                    'updated_by_role_id' => $authUser->updated_by_role_id,
                ]);
            } else {
                $customerId = $request->filled('customer_id') ? (int) $request->input('customer_id') : null;
                if (!empty($customerId) && (int) ($cart->customer_id ?? 0) !== (int) $customerId) {
                    $cart->customer_id = $customerId;
                    $cart->save();
                }
            }
            return $cart;
        }

        $cart = $this->getActiveCartFromSession($request);
        if ($cart) return $cart;

        $sessionKey = $this->posCartSessionKey();
        if ($request->session()->has($sessionKey)) {
            $request->session()->forget($sessionKey);
        }

        throw new HttpResponseException(response()->json(['status' => 'error', 'msg' => 'Please select order type to start a new order.'], 404));
    }

    private function getActiveCartFromSession(Request $request): ?PosCart
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        if (!$tenantId) return null;

        $sessionKey = $this->posCartSessionKey();
        $cartId = $request->session()->get($sessionKey);
        if (!$cartId) return null;

        return PosCart::where('id', (int) $cartId)->where('tenant_id', $tenantId)->where('status', 'active')->first();
    }

    private function cartPayload(PosCart $cart): array
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        $items = PosCartItemsDetail::where('cart_id', $cart->id)->orderBy('id')->get();
        $this->refreshCartPrices($items, $tenantId);

        $payEnabled = $items->isNotEmpty() && $items->every(fn($row) => in_array(strtolower((string) $row->status), ['completed', 'inprogress', 'delayed']));
        $sendToKitchenEnabled = $items->isNotEmpty() && $items->contains(fn($row) => strtolower((string) $row->status) === 'pending');

        $normalized = $items->map(function ($row) {
            $addonsPerUnit = is_array($row->addons) ? $row->addons : [];
            $lineQty = (int) $row->item_qty;
            $lineTotal = (float) $row->total;
            $unitPrice = (float) round(($lineQty > 0 ? ($lineTotal / $lineQty) : $row->item_price), 2);

            $addonsForResponse = collect($addonsPerUnit)->map(fn($a) => [
                'id' => (string)($a['id'] ?? ''),
                'name' => (string)($a['name'] ?? ''),
                'qty' => max(0, (int)($a['qty'] ?? 0)),
                'price' => (float)($a['price'] ?? 0),
                'offer_price' => (float)($a['offer_price'] ?? 0),
            ])->filter(fn($a) => $a['id'] !== '' && $a['qty'] > 0)->values();

            $addonNames = $addonsForResponse->map(fn($a) => $a['name'] . ' x' . $a['qty'])->implode(', ');

            return [
                'id' => $row->id,
                'cartKey' => (string)($row->cart_key ?? $row->id),
                'item_id' => (string)$row->item_id,
                'name' => (string)$row->item_name,
                'price' => $unitPrice,
                'line_total' => $lineTotal,
                'item_price' => (float)$row->item_price,
                'item_offer_price' => $row->item_offer_price !== null ? (float)$row->item_offer_price : null,
                'image' => (string)$row->item_image,
                'qty' => $lineQty,
                'size_id' => $row->variation_id ? (string)$row->variation_id : null,
                'size_label' => (string)$row->variation_name,
                'size_price' => $row->variation_price !== null ? (float)$row->variation_price : null,
                'size_offer_price' => $row->variation_offer_price !== null ? (float)$row->variation_offer_price : null,
                'addons' => $addonsForResponse->all(),
                'addon_names' => $addonNames,
                'status' => (string)$row->status,
            ];
        })->values();

        return [
            'cart_id' => $cart->id,
            'pay_enabled' => $payEnabled,
            'send_to_kitchen_enabled' => $sendToKitchenEnabled,
            'cart' => [
                'id' => $cart->id,
                'order_id' => $cart->order_id,
                'order_type' => $cart->order_type,
                'table_no' => $cart->table_no,
                'customer_id' => $cart->customer_id,
            ],
            'items' => $normalized,
        ];
    }

    private function effectivePrice(float $price, ?float $offerPrice): float
    {
        $offer = (float) ($offerPrice ?? 0);
        return ($offer > 0 && ($price <= 0 || $offer < $price)) ? $offer : $price;
    }

    private function buildCartKey(int $itemId, ?int $sizeId, array $addons): string
    {
        $parts = [];
        foreach ($addons as $a) {
            if ((string)($a['id'] ?? '') !== '' && (int)($a['qty'] ?? 0) > 0) {
                $parts[] = $a['id'] . 'x' . $a['qty'];
            }
        }
        sort($parts, SORT_STRING);
        return $itemId . '|' . ($sizeId ?: '0') . '|' . (!empty($parts) ? implode('|', $parts) : '0');
    }

    private function refreshCartPrices($items, ?int $tenantId): void
    {
        $authUser = Auth::user();
        if (!$tenantId || !$items || (method_exists($items, 'isEmpty') && $items->isEmpty())) return;

        $itemIds = collect($items)->pluck('item_id')->filter()->unique()->values()->all();
        if (empty($itemIds)) return;

        $itemsById = CrItem::where('tenant_id', $tenantId)->whereNull('deleted_at')->whereIn('id', $itemIds)->get()->keyBy('id');
        $variationIds = collect($items)->pluck('variation_id')->filter()->unique()->values()->all();
        $variationsById = empty($variationIds) ? collect() : CrItemVariation::whereNull('deleted_at')->where('status', 'Active')->whereIn('id', $variationIds)->get()->keyBy('id');
        
        $addonIds = collect($items)->flatMap(fn($row) => array_map(fn($a) => (int)($a['id'] ?? 0), is_array($row->addons) ? $row->addons : []))->filter()->unique()->values()->all();
        $addonsById = empty($addonIds) ? collect() : CrItemAddon::whereNull('deleted_at')->where('status', 'Active')->whereIn('id', $addonIds)->get()->keyBy('id');

        foreach ($items as $row) {
            $itemId = (int) $row->item_id;
            $item = $itemsById->get($itemId);
            if (!$item) continue;

            $variationId = (int) $row->variation_id;
            $variation = ($variationId > 0) ? $variationsById->get($variationId) : null;
            if ($variation && (int)$variation->item_id !== $itemId) $variation = null;

            $basePrice = (float) (($variation && $variation->price !== null) ? $variation->price : ($item->price ?? 0));
            $baseOfferPrice = (float) (($variation && $variation->offer_price !== null) ? $variation->offer_price : ($item->offer_price ?? 0));
            $effectiveBasePrice = $this->effectivePrice($basePrice, $baseOfferPrice);

            $addonsPerUnit = is_array($row->addons) ? $row->addons : [];
            $normalizedAddons = [];
            $addonsUnitTotal = 0.0;
            foreach ($addonsPerUnit as $a) {
                $aId = (int)($a['id'] ?? 0);
                $aQty = (int)($a['qty'] ?? 0);
                $addonRow = $addonsById->get($aId);
                if ($addonRow && (int)$addonRow->item_id === $itemId) {
                    $effectiveAPrice = $this->effectivePrice((float)$addonRow->price, (float)$addonRow->offer_price);
                    $addonsUnitTotal += $effectiveAPrice * $aQty;
                    $normalizedAddons[] = [
                        'id' => (string)$addonRow->id,
                        'name' => (string)$addonRow->name,
                        'qty' => $aQty,
                        'price' => (float)round($addonRow->price, 2),
                        'offer_price' => (float)round($addonRow->offer_price, 2)
                    ];
                }
            }

            $currentTotal = ((int)$row->item_qty * $effectiveBasePrice) + $addonsUnitTotal;

            // Only update and save if values changed
            $row->item_price = $basePrice;
            $row->item_offer_price = $baseOfferPrice;
            $row->variation_id = $variation ? (int)$variation->id : null;
            $row->variation_name = $variation ? (string)$variation->size : '';
            $row->variation_price = $variation ? (float)$variation->price : null;
            $row->variation_offer_price = $variation ? (float)$variation->offer_price : null;
            $row->addons = $normalizedAddons;
            $row->total = $currentTotal;
            $row->updated_by_id = $authUser->id;
            $row->updated_by_name = $authUser->name;
            $row->updated_by_role_id = $authUser->updated_by_role_id;

            if ($row->isDirty()) {
                $row->save();
            }
        }
    }

    private function createNotification($data)
    {
        return Notification::create([
            'tenant_id' => $data['tenant_id'] ?? null,
            'pos_cart_id' => $data['pos_cart_id'] ?? null,
            'pos_sub_cart_id' => $data['pos_sub_cart_id'] ?? null,
            'order_id' => $data['order_id'] ?? null,
            'table_id' => $data['table_id'] ?? null,
            'table_name' => $data['table_name'] ?? null,
            'sender_id' => $data['sender_id'] ?? null,
            'sender_type' => $data['sender_type'] ?? 'user',
            'receiver_id' => $data['receiver_id'] ?? null,
            'receiver_type' => $data['receiver_type'] ?? 'kitchen',
            'notification_type' => $data['notification_type'] ?? 'order_send',
            'title' => $data['title'] ?? 'New Order',
            'body' => $data['body'] ?? '',
            'data' => $data['data'] ?? null,
            'send_type' => 'pos',
            'status' => 'sent',
        ]);
    }
}
