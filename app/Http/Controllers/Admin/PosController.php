<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Admin\PosRepositoryInterface;
use App\Models\CrItem;
use App\Models\CrItemVariation;
use App\Models\CrItemAddon;
use Illuminate\Support\Facades\Auth;
use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\PosCart;
use App\Models\PosCartItemsDetail;
use App\Models\CrTable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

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

        $html = view('admin.pos.item_details', [
            'item' => $itemData,
            'variations' => $variations,
            'addons' => $addons,
        ])->render();

        return response()->json(['html' => $html]);
    }

    public function storeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.name' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'tax' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string'],
            'waiter_name' => ['nullable', 'string'],
            'table_name' => ['nullable', 'string'],
            'room_name' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;
        $today = Carbon::today()->toDateString();

        $lastToken = PosOrder::where('tenant_id', $tenantId)
            ->whereDate('order_date', $today)
            ->max('token_no');
        $tokenNo = $lastToken ? ($lastToken + 1) : 1;

        $order = PosOrder::create([
            'tenant_id' => $tenantId,
            'user_id' => $authUser->id,
            'order_type' => $request->order_type,
            'customer_name' => $request->customer_name,
            'waiter_name' => $request->waiter_name,
            'table_name' => $request->table_name,
            'room_name' => $request->room_name,
            'order_date' => $today,
            'token_no' => $tokenNo,
            'items_count' => count($request->items),
            'subtotal' => $request->subtotal,
            'tax' => $request->tax,
            'total' => $request->total,
            'status' => $request->input('status', 'Pending'),
            'notes' => $request->notes,
            'meta' => $request->input('meta'),
        ]);

        $items = [];
        foreach ($request->items as $item) {
            $variation = $item['variation'] ?? null;
            if (is_array($variation) || is_object($variation)) {
                $variation = json_encode($variation);
            }

            $addons = $item['addons'] ?? null;
            if (is_array($addons) || is_object($addons)) {
                $addons = json_encode($addons);
            }

            $items[] = [
                'order_id' => $order->id,
                'item_id' => $item['id'],
                'item_name' => $item['name'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['price'] * $item['qty'],
                'variation' => $variation,
                'addons' => $addons,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        PosOrderItem::insert($items);

        return response()->json([
            'status' => 'success',
            'order_id' => $order->id,
            'token_no' => $order->token_no,
            'order_type' => $order->order_type,
            'items_count' => $order->items_count,
            'total' => $order->total,
            'customer_name' => $order->customer_name,
            'table_name' => $order->table_name,
            'room_name' => $order->room_name,
        ]);
    }

    
    public function initializeCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => ['required', 'string', 'in:Table,Take Away,Delivery'],
            'table_id' => ['required_if:order_type,Table', 'integer'],
            'customer_id' => ['required_if:order_type,Take Away,Delivery', 'nullable', 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $orderType = (string) $request->input('order_type');
        $customerId = $request->filled('customer_id') ? (int) $request->input('customer_id') : null;

        if ($orderType === 'Table') {
            $tableId = (int) $request->input('table_id');
            $table = CrTable::where('id', $tableId)
                ->where('tenant_id', $tenantId)
                ->firstOrFail();
            $tableNo = (string) ($table->table_name ?? '');

            // Table behavior: one active cart per table (do not overwrite existing cart details).
            $cart = PosCart::where('status', 'active')
                ->where('order_type', 'Table')
                ->where('table_no', $tableNo)
                ->orderByDesc('id')
                ->first();

            if ($cart && empty($cart->order_id)) {
                $cart->status = 'InActive';
                $cart->save();
                $cart = null;
            }

            if (!$cart) {
                $cart = PosCart::create([
                    'customer_id' => $customerId,
                    'order_type' => 'Table',
                    'table_no' => $tableNo,
                    'order_id' => $this->generateCartOrderId('Table', $tableNo),
                    'status' => 'active',
                ]);
            } else {
                // Set customer once (do not overwrite if already set).
                if (empty($cart->customer_id) && !empty($customerId)) {
                    $cart->customer_id = $customerId;
                    $cart->save();
                }
            }

            $request->session()->put($this->posCartSessionKey(), $cart->id);
            return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
        }

        // Take Away / Delivery behavior: one active cart per customer per order type.
        $cart = PosCart::where('status', 'active')
            ->where('order_type', $orderType)
            ->where('customer_id', $customerId)
            ->orderByDesc('id')
            ->first();

        if ($cart && empty($cart->order_id)) {
            $cart->status = 'InActive';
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
            ]);
        }

        $request->session()->put($this->posCartSessionKey(), $cart->id);
        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    /* private function generateCartOrderId(string $orderType, ?string $tableNo = null): string
    {
        $typeKey = strtoupper(str_replace(' ', '', $orderType));
        if ($orderType === 'Table' && $tableNo) {
            $typeKey = 'T' . preg_replace('/\\s+/', '', strtoupper($tableNo));
        }
        $suffix = strtoupper(substr(uniqid(), -4));
        return 'ORD-' . $typeKey . '-' . date('YmdHis') . '-' . $suffix;
    } */

    private function generateCartOrderId(string $orderType, ?string $tableNo = null): string
    {
        $typeKey = '';

        switch (strtolower($orderType)) {
            case 'table':
                $typeKey = 'TB';
                break;

            case 'take away':
            case 'takeaway':
                $typeKey = 'TA';
                break;

            case 'delivery':
                $typeKey = 'D';
                break;

            default:
                $typeKey = 'OT';
        }

        return 'ORD-' . $typeKey . '-' . date('YmdHis');
    }

    private function posCartSessionKey(): string
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        return $tenantId ? ('pos_cart_id_tenant_' . $tenantId) : 'pos_cart_id';
    }

    private function getOrCreateActiveCart(Request $request): PosCart
    {
        $sessionKey = $this->posCartSessionKey();
        $cartId = $request->session()->get($sessionKey);

        if ($cartId) {
            $cart = PosCart::where('id', $cartId)->where('status', 'active')->first();
            if ($cart) return $cart;
        }

        $cart = PosCart::create([
            'customer_id' => null,
            'order_type' => null,
            'table_no' => null,
            'order_id' => null,
            'status' => 'active',
        ]);

        $request->session()->put($sessionKey, $cart->id);
        return $cart;
    }

    private function cartPayload(PosCart $cart): array
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $items = PosCartItemsDetail::where('cart_id', $cart->id)->orderBy('id')->get();
        $this->refreshCartPrices($items, $tenantId);

        $normalized = $items->map(function (PosCartItemsDetail $row) {
            $addonsPerUnit = $row->addons;
            if (!is_array($addonsPerUnit)) {
                $addonsPerUnit = [];
            }

            $addonsUnitTotal = collect($addonsPerUnit)->reduce(function ($sum, $addon) {
                $price = (float) ($addon['price'] ?? 0);
                $offer = (float) ($addon['offer_price'] ?? 0);
                $qty = (int) ($addon['qty'] ?? 0);
                $effective = $this->effectivePrice($price, $offer);
                return $sum + ($effective * $qty);
            }, 0.0);

            $basePrice = (float) ($row->item_price ?? 0);
            $baseOfferPrice = $row->item_offer_price !== null ? (float) $row->item_offer_price : 0.0;
            $lineQty = (int) ($row->item_qty ?? 0);
            $effectiveBase = $this->effectivePrice($basePrice, $baseOfferPrice);
            $unitPrice = (float) round($effectiveBase + ($lineQty > 0 ? ($addonsUnitTotal / $lineQty) : 0), 2);

            $addonsForResponse = collect($addonsPerUnit)
                ->map(function ($addon) {
                    $name = (string) ($addon['name'] ?? '');
                    $qty = (int) ($addon['qty'] ?? 0);
                    $price = (float) ($addon['price'] ?? 0);

                    return [
                        'id' => (string) ($addon['id'] ?? ''),
                        'name' => $name,
                        'qty' => max(0, $qty),
                        'price' => $price,
                        'offer_price' => (float) ($addon['offer_price'] ?? 0),
                    ];
                })
                ->filter(fn ($addon) => (string) ($addon['id'] ?? '') !== '' && (int) ($addon['qty'] ?? 0) > 0)
                ->values();

            $addonNames = $addonsForResponse
                ->map(function ($addon) {
                    $name = (string) ($addon['name'] ?? '');
                    $qty = (int) ($addon['qty'] ?? 0);
                    return ($name !== '' && $qty > 0) ? ($name . ' x' . $qty) : null;
                })
                ->filter()
                ->values()
                ->implode(', ');

            return [
                'id' => $row->id,
                'cartKey' => (string) ($row->cart_key ?? $row->id),
                'item_id' => (string) ($row->item_id ?? ''),
                'name' => (string) ($row->item_name ?? ''),
                'price' => $unitPrice,
                'item_price' => $basePrice,
                'item_offer_price' => $row->item_offer_price !== null ? (float) $row->item_offer_price : null,
                'image' => (string) ($row->item_image ?? ''),
                'qty' => $lineQty,
                'size_id' => $row->variation_id ? (string) $row->variation_id : null,
                'size_label' => (string) ($row->variation_name ?? ''),
                'size_price' => $row->variation_price !== null ? (float) $row->variation_price : null,
                'size_offer_price' => $row->variation_offer_price !== null ? (float) $row->variation_offer_price : null,
                'addons' => $addonsForResponse->all(),
                'addon_names' => $addonNames,
            ];
        })->values();

        return [
            'cart_id' => $cart->id,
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
        if ($offer > 0 && ($price <= 0 || $offer < $price)) {
            return $offer;
        }
        return $price;
    }

    private function buildCartKey(int $itemId, ?int $sizeId, array $addons): string
    {
        $sizePart = $sizeId ? (string) $sizeId : '0';
        $parts = [];
        foreach ($addons as $addon) {
            $addonId = (string) ($addon['id'] ?? '');
            $qty = (int) ($addon['qty'] ?? 0);
            if ($addonId !== '' && $qty > 0) {
                $parts[] = $addonId . 'x' . $qty;
            }
        }
        if (!empty($parts)) {
            sort($parts, SORT_STRING);
        }
        $addonPart = !empty($parts) ? implode('|', $parts) : '0';
        return $itemId . '|' . $sizePart . '|' . $addonPart;
    }

    private function refreshCartPrices($items, ?int $tenantId): void
    {
        if (!$tenantId) return;
        if (!$items || (method_exists($items, 'isEmpty') && $items->isEmpty())) return;

        $itemIds = collect($items)->pluck('item_id')->filter()->unique()->values()->all();
        if (empty($itemIds)) return;

        $itemsById = CrItem::where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->whereIn('id', $itemIds)
            ->get()
            ->keyBy('id');

        $variationIds = collect($items)->pluck('variation_id')->filter()->unique()->values()->all();
        $variationsById = empty($variationIds)
            ? collect()
            : CrItemVariation::whereNull('deleted_at')
                ->where('status', 'Active')
                ->whereIn('id', $variationIds)
                ->get()
                ->keyBy('id');

        $addonIds = collect($items)->flatMap(function (PosCartItemsDetail $row) {
            $addons = $row->addons;
            if (!is_array($addons)) return [];
            return array_map(static fn ($a) => (int) ($a['id'] ?? 0), $addons);
        })->filter()->unique()->values()->all();

        $addonsById = empty($addonIds)
            ? collect()
            : CrItemAddon::whereNull('deleted_at')
                ->where('status', 'Active')
                ->whereIn('id', $addonIds)
                ->get()
                ->keyBy('id');

        foreach ($items as $row) {
            if (!$row instanceof PosCartItemsDetail) continue;

            $itemId = (int) ($row->item_id ?? 0);
            if ($itemId <= 0) continue;
            $item = $itemsById->get($itemId);
            if (!$item) continue;

            $variation = null;
            $variationId = (int) ($row->variation_id ?? 0);
            if ($variationId > 0) {
                $candidate = $variationsById->get($variationId);
                if ($candidate && (int) $candidate->item_id === $itemId) {
                    $variation = $candidate;
                } else {
                    $variationId = 0;
                }
            }

            $basePrice = (float) (($variation && $variation->price !== null) ? $variation->price : ($item->price ?? 0));
            $baseOfferPrice = (float) (($variation && $variation->offer_price !== null) ? $variation->offer_price : ($item->offer_price ?? 0));
            $effectiveBasePrice = $this->effectivePrice($basePrice, $baseOfferPrice);

            $addonsPerUnit = $row->addons;
            if (!is_array($addonsPerUnit)) {
                $addonsPerUnit = [];
            }

            $normalizedAddons = [];
            $addonsUnitTotal = 0.0;
            foreach ($addonsPerUnit as $addonLine) {
                $addonId = (int) ($addonLine['id'] ?? 0);
                $addonQty = (int) ($addonLine['qty'] ?? 0);
                if ($addonId <= 0 || $addonQty <= 0) continue;

                $addonRow = $addonsById->get($addonId);
                if (!$addonRow || (int) $addonRow->item_id !== $itemId) continue;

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

            $lineQty = (int) ($row->item_qty ?? 0);
            $unitPrice = (float) round($effectiveBasePrice + ($lineQty > 0 ? ($addonsUnitTotal / $lineQty) : 0), 2);

            $row->item_price = $basePrice;
            $row->item_offer_price = $baseOfferPrice;
            $row->variation_id = $variation ? (int) $variation->id : null;
            $row->variation_name = $variation ? (string) ($variation->size ?? '') : '';
            $row->variation_price = $variation ? (float) ($variation->price ?? 0) : null;
            $row->variation_offer_price = $variation ? (float) ($variation->offer_price ?? 0) : null;
            $row->addons = $normalizedAddons;
            $row->total = ((int) ($row->item_qty ?? 0)) * $effectiveBasePrice + $addonsUnitTotal;
            $row->save();
        }
    }

    public function showCart(Request $request)
    {
        $cart = $this->getOrCreateActiveCart($request);
        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    public function activeCarts(Request $request)
    {
        $cart = $this->getOrCreateActiveCart($request);

        $drafts = PosCart::with('customer')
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

        return response()->json([
            'status' => 'success',
            'active_cart_id' => $cart ? (int) $cart->id : null,
            'drafts' => $payload,
        ]);
    }

    public function switchCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_id' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
        }

        $cartId = (int) $request->input('cart_id');
        $cart = PosCart::where('id', $cartId)
            ->where('status', 'active')
            ->first();

        if (!$cart) {
            return response()->json(['status' => 'error', 'msg' => 'Draft cart not found.'], 404);
        }

        $request->session()->put($this->posCartSessionKey(), $cart->id);
        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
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

                $row = PosCartItemsDetail::where('cart_id', $cart->id)
                    ->where('cart_key', $cartKey)
                    ->first();

                if ($row) {
                    $row->item_qty = (int) ($row->item_qty ?? 0) + $qty;
                } else {
                    $row = new PosCartItemsDetail();
                    $row->cart_id = $cart->id;
                    $row->cart_key = $cartKey;
                    $row->item_qty = $qty;
                }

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
                        if (!$addonRow) continue;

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

                $lineQty = (int) ($row->item_qty ?? 0);
                $unitPrice = (float) round($effectiveBasePrice + ($lineQty > 0 ? ($addonsUnitTotal / $lineQty) : 0), 2);
                $row->addons = $normalizedAddons;
                $row->total = ((int) $row->item_qty) * $effectiveBasePrice + $addonsUnitTotal;
                $row->save();
            }
        });

        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    public function updateCartItemQty(Request $request, PosCartItemsDetail $cartItem)
    {
        $cart = $this->getOrCreateActiveCart($request);
        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            return response()->json(['status' => 'error', 'msg' => 'Invalid cart item.'], 403);
        }

        $delta = (int) $request->input('delta', 0);
        if (!in_array($delta, [-1, 1], true)) {
            return response()->json(['status' => 'error', 'msg' => 'Invalid qty update.'], 422);
        }

        $nextQty = max(1, (int) $cartItem->item_qty + $delta);
        $cartItem->item_qty = $nextQty;
        $cartItem->save();

        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    public function updateCartAddonQty(Request $request, PosCartItemsDetail $cartItem)
    {
        $cart = $this->getOrCreateActiveCart($request);
        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            return response()->json(['status' => 'error', 'msg' => 'Invalid cart item.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'addon_id' => ['required', 'integer', 'min:1'],
            'delta' => ['required', 'integer', 'in:-1,1'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'msg' => $validator->errors()->first()], 422);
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
            return response()->json(['status' => 'error', 'msg' => 'Addon not found on this item.'], 404);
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

        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    public function destroyCartItem(Request $request, PosCartItemsDetail $cartItem)
    {
        $cart = $this->getOrCreateActiveCart($request);
        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            return response()->json(['status' => 'error', 'msg' => 'Invalid cart item.'], 403);
        }

        $cartItem->delete();

        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    public function clearCart(Request $request)
    {
        $cart = $this->getOrCreateActiveCart($request);
        PosCartItemsDetail::where('cart_id', $cart->id)->delete();
        $sessionKey = $this->posCartSessionKey();

        $orderType = (string) ($cart->order_type ?? '');
        $tableNo = $cart->table_no;
        $customerId = $cart->customer_id;

        // If this cart is initialized, close it and start a fresh active cart for the same context.
        if ($orderType !== '' || !empty($cart->order_id)) {
            $cart->status = 'InActive';
            $cart->save();

            $newCart = PosCart::create([
                'customer_id' => $customerId,
                'order_type' => $orderType !== '' ? $orderType : null,
                'table_no' => $orderType === 'Table' ? $tableNo : null,
                'order_id' => $orderType !== '' ? $this->generateCartOrderId($orderType, $orderType === 'Table' ? $tableNo : null) : null,
                'status' => 'active',
            ]);

            $request->session()->put($sessionKey, $newCart->id);
            return response()->json(array_merge(['status' => 'success'], $this->cartPayload($newCart)));
        }

        // Otherwise, just keep the existing empty cart.
        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }
   
}
