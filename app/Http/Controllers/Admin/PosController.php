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
use App\Models\PosOrderItemDetail;
use App\Models\PosCart;
use App\Models\PosSubCart;
use App\Models\PosCartItemsDetail;
use App\Models\CrTable;
use App\Models\CrCustomer;
use App\Models\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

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


    private function normalizeOrderVariation($variation, int $defaultQty): ?array
    {
        if (is_object($variation)) {
            $variation = (array) $variation;
        }

        if (!is_array($variation) || empty($variation)) {
            return null;
        }

        $entries = array_is_list($variation) ? $variation : [$variation];

        $normalized = collect($entries)
            ->map(function ($entry) use ($defaultQty) {
                if (is_object($entry)) {
                    $entry = (array) $entry;
                }

                if (!is_array($entry)) {
                    return null;
                }

                $id = trim((string) ($entry['id'] ?? ''));
                $name = trim((string) ($entry['name'] ?? $entry['label'] ?? ''));
                $qty = max(1, (int) ($entry['qty'] ?? $defaultQty));

                if ($id === '' && $name === '') {
                    return null;
                }

                return [
                    'id' => $id,
                    'name' => $name,
                    'qty' => $qty,
                    'price' => (float) round((float) ($entry['price'] ?? 0), 2),
                    'offer_price' => (float) round((float) ($entry['offer_price'] ?? 0), 2),
                ];
            })
            ->filter()
            ->values()
            ->all();

        return !empty($normalized) ? $normalized : null;
    }

    private function normalizeOrderAddons($addons): ?array
    {
        if (is_object($addons)) {
            $addons = (array) $addons;
        }

        if (!is_array($addons) || empty($addons)) {
            return null;
        }

        $entries = array_is_list($addons) ? $addons : [$addons];

        $normalized = collect($entries)
            ->map(function ($entry) {
                if (is_object($entry)) {
                    $entry = (array) $entry;
                }

                if (!is_array($entry)) {
                    return null;
                }

                $id = trim((string) ($entry['id'] ?? ''));
                $name = trim((string) ($entry['name'] ?? ''));
                $qty = max(0, (int) ($entry['qty'] ?? 0));

                if (($id === '' && $name === '') || $qty < 1) {
                    return null;
                }

                return [
                    'id' => $id,
                    'name' => $name,
                    'qty' => $qty,
                    'price' => (float) round((float) ($entry['price'] ?? 0), 2),
                    'offer_price' => (float) round((float) ($entry['offer_price'] ?? 0), 2),
                ];
            })
            ->filter()
            ->values()
            ->all();

        return !empty($normalized) ? $normalized : null;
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

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = optional($authUser->tenant)->id;

        $orderType  = (string) $request->input('order_type');
        $customerId = $request->filled('customer_id') ? (int) $request->input('customer_id') : null;
        $forceNew = (bool) $request->boolean('force_new', false);

        /*
        |--------------------------------------------------------------------------
        | TABLE ORDER
        |--------------------------------------------------------------------------
        */
        if ($orderType === 'Table') {
            // if (!$request->filled('table_id')) {
            //     return response()->json([
            //         'status' => 'error',
            //         'msg' => 'Please select a table to start a new order.'
            //     ], 422);
            // }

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
                // Keep the same active cart for the table; just ensure it has an order_id.
                $cart->order_id = $this->generateCartOrderId('Table', $tableNo);
                $cart->updated_by_id = $authUser->id;
                $cart->updated_by_name = $authUser->name;
                $cart->updated_by_role_id = $authUser->updated_by_role_id;
                $cart->save();
            }

            if (!$cart) {
                $cart = PosCart::create([
                    'customer_id' => $customerId,
                    'order_type'  => 'Table',
                    'table_no'    => $tableNo,
                    'order_id'    => $this->generateCartOrderId('Table', $tableNo),
                    'status'      => 'active',
                    'tenant_id'   => $tenantId,
                    'updated_by_id'  => $authUser->id,
                    'updated_by_name'  => $authUser->name,
                    'updated_by_role_id'  => $authUser->updated_by_role_id
                ]);
            } else {
                if (empty($cart->customer_id) && !empty($customerId)) {
                    $cart->customer_id = $customerId;
                    $cart->save();
                }
            }

            return response()->json(
                array_merge(['status' => 'success'], $this->cartPayload($cart))
            );
        }


        /*
        |--------------------------------------------------------------------------
        | TAKE AWAY / DELIVERY
        |--------------------------------------------------------------------------
        */

        $sessionCart = $this->getActiveCartFromSession($request);
        if (!$forceNew && $sessionCart && (string) ($sessionCart->order_type ?? '') === $orderType) {
            if (empty($sessionCart->order_id)) {
                $sessionCart->order_id = $this->generateCartOrderId($orderType, null);
            }
            if (!empty($customerId) && (int) ($sessionCart->customer_id ?? 0) !== (int) $customerId) {
                $sessionCart->customer_id = $customerId;
            }
            $sessionCart->save();

            return response()->json(
                array_merge(['status' => 'success'], $this->cartPayload($sessionCart))
            );
        }

        if ($forceNew) {
            $cart = PosCart::create([
                'customer_id' => $customerId,
                'order_type'  => $orderType,
                'table_no'    => null,
                'order_id'    => $this->generateCartOrderId($orderType, null),
                'status'      => 'active',
                'tenant_id'   => $tenantId,
                'updated_by_id'  => $authUser->id,
                'updated_by_name'  => $authUser->name,
                'updated_by_role_id'  => $authUser->updated_by_role_id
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
                    'order_type'  => $orderType,
                    'table_no'    => null,
                    'order_id'    => $this->generateCartOrderId($orderType, null),
                    'status'      => 'active',
                    'tenant_id'   => $tenantId,
                    'updated_by_id'  => $authUser->id,
                    'updated_by_name'  => $authUser->name,
                    'updated_by_role_id'  => $authUser->updated_by_role_id
                ]);
            } elseif (!empty($customerId) && (int) ($cart->customer_id ?? 0) !== (int) $customerId) {
                $cart->customer_id = $customerId;
                $cart->save();
            }
        }

        $request->session()->put($this->posCartSessionKey(), $cart->id);

        return response()->json(
            array_merge(['status' => 'success'], $this->cartPayload($cart))
        );
    }

    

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

        $uniqueId = strtoupper(Str::random(4));

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        $storeName = $tenant->name;

        // First 3 letters of store name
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
        if (!$tableId) {
            return ['id' => null, 'table_no' => null];
        }

        if (!$tenantId) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'msg' => 'Tenant not found.'
            ], 404));
        }

        $table = CrTable::where('id', $tableId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$table) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'msg' => 'Table not found.'
            ], 404));
        }

        return [
            'id' => $tableId,
            'table_no' => (string) ($table->table_name ?? ''),
        ];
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
                throw new HttpResponseException(response()->json([
                    'status' => 'error',
                    'msg' => 'Please select a table to start a new order.'
                ], 422));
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

        // Avoid inserting blank carts into `pos_carts`. Cart must be initialized via `initializeCart()`.
        $sessionKey = $this->posCartSessionKey();
        if ($request->session()->has($sessionKey)) {
            $request->session()->forget($sessionKey);
        }

        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'msg' => 'Please select order type (Take Away/Table/Delivery) to start a new order.'
        ], 404));
    }

    private function getActiveCartFromSession(Request $request): ?PosCart
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        if (!$tenantId) return null;

        $sessionKey = $this->posCartSessionKey();
        $cartId = $request->session()->get($sessionKey);
        if (!$cartId) return null;

        return PosCart::where('id', (int) $cartId)
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->first();
    }

    private function cartPayload(PosCart $cart): array
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        

        $items = PosCartItemsDetail::where('cart_id', $cart->id)->orderBy('id')->get();
        $this->refreshCartPrices($items, $tenantId);

        $payEnabled = $items->isNotEmpty() && $items->every(function (PosCartItemsDetail $row) {
            return in_array(strtolower((string) ($row->status ?? '')), ['completed', 'inprogress','delayed']);
        });

        $sendToKitchenEnabled = $items->isNotEmpty() && $items->contains(function (PosCartItemsDetail $row) {
            return strtolower((string) ($row->status ?? '')) === 'pending';
        });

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
                'status' => (string) ($row->status ?? ''),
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
        $authUser = Auth::user();
        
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
            $row->updated_by_id= $authUser->id;
            $row->updated_by_name = $authUser->name;
            $row->updated_by_role_id = $authUser->updated_by_role_id;
            $row->save();
        }
    }

    public function showCart(Request $request)
    {
        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;

        $orderType = trim((string) $request->input('order_type', ''));
        $hasTableId = $request->filled('table_id');

        if ($orderType === 'Table' || $hasTableId) {
            if (!$hasTableId) {
                return response()->json([
                    'status' => 'success',
                    'cart_id' => null,
                    'pay_enabled' => false,
                    'send_to_kitchen_enabled' => false,
                    'cart' => null,
                    'items' => [],
                ]);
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
                return response()->json([
                    'status' => 'success',
                    'cart_id' => null,
                    'pay_enabled' => false,
                    'send_to_kitchen_enabled' => false,
                    'cart' => null,
                    'items' => [],
                ]);
            }

            return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
        }

        $cart = $this->getActiveCartFromSession($request);
        if (!$cart) {
            return response()->json([
                'status' => 'success',
                'cart_id' => null,
                'pay_enabled' => false,
                'send_to_kitchen_enabled' => false,
                'cart' => null,
                'items' => [],
            ]);
        }
        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    public function activeCarts(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;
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

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = optional($authUser->tenant)->id;

        $cartId = (int) $request->input('cart_id');
        $cart = PosCart::where('id', $cartId)
            ->where('tenant_id', $tenantId)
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

                /* 
                //same item addon increase qty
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
                */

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
            return response()->json([
                'status' => 'error',
                'msg' => 'Invalid cart item.'
            ], 403);
        }

        // Prevent deleting items already sent to kitchen
        if ($cartItem->status === 'inprogress') {
            return response()->json([
                'status' => 'error',
                'msg' => 'Item already sent to kitchen. Cannot remove.'
            ], 400);
        }

        $cartItem->delete();

        return response()->json(array_merge([
            'status' => 'success'
        ], $this->cartPayload($cart)));
    }

    public function clearCart(Request $request)
    {
        $cart = $this->getOrCreateActiveCart($request);

        // For Table orders, do not clear/modify cart state on Pay & Complete.
        // Requirement: keep `pos_carts.status`, `pos_sub_carts`, and `pos_cart_items_details` unchanged.
        $orderType = (string) ($cart->order_type ?? '');
        if ($orderType === 'Table') {
            return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
        }

        // Only clear items that are not yet sent to kitchen.
        // Keep `inprogress/completed/delayed` items so kitchen can continue processing.
        PosCartItemsDetail::where('cart_id', $cart->id)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'pending');
            })
            ->delete();

        $sessionKey = $this->posCartSessionKey();

        $authUser = Auth::user();
        // For Take Away / Delivery: close the cart but do NOT auto-create a new one.
        // The next order will create a fresh cart via initializeCart().
        if ($orderType !== '' || !empty($cart->order_id)) {
            $cart->status = 'inActive';
            $cart->updated_by_id = $authUser->id;
            $cart->updated_by_name = $authUser->name;
            $cart->updated_by_role_id = $authUser->updated_by_role_id;
            $cart->save();
        }

        $request->session()->forget($sessionKey);

        return response()->json([
            'status' => 'success',
            'cart_id' => null,
            'pay_enabled' => false,
            'send_to_kitchen_enabled' => false,
            'cart' => null,
            'items' => [],
        ]);
    }

    public function destroyCart(Request $request, PosCart $cart)
    {
        if ((string) ($cart->status ?? '') !== 'active') {
            return response()->json(['status' => 'error', 'msg' => 'Draft cart not found.'], 404);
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
            return response()->json(array_merge(['status' => 'success', 'deleted_cart_id' => $deletedId], $this->cartPayload($newCart)));
        }

        return response()->json(['status' => 'success', 'deleted_cart_id' => $deletedId]);
    }

    public function sendToKitchen(Request $request)
    {
        try {
            $authUser = Auth::user();
            $tenantId = optional($authUser->tenant)->id;

            $cartId = $request->filled('cart_id') ? (int) $request->input('cart_id') : null;
            $cart = null;

            // Check cart by request cart_id
            if ($cartId) {
                $cart = PosCart::where('id', $cartId)
                    ->where('tenant_id', $tenantId)
                    ->whereIn('status', ['active'])
                    ->first();
            }

            // If not found, check session cart
            if (!$cart) {
                $sessionCartId = $request->session()->get($this->posCartSessionKey());

                if ($sessionCartId) {
                    $cart = PosCart::where('id', (int) $sessionCartId)
                        ->where('tenant_id', $tenantId)
                        ->whereIn('status', ['active'])
                        ->first();
                }
            }

            // Cart not found
            if (!$cart) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Draft cart not found.'
                ], 404);
            }

            $orderType = trim((string) ($cart->order_type ?? ''));
            if ($orderType === 'Table' && trim((string) ($cart->table_no ?? '')) === '') {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Please select a table before sending to kitchen.'
                ], 422);
            }

            // Check pending items
            $pendingCount = PosCartItemsDetail::where('cart_id', $cart->id)
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', 'pending');
                })
                ->count();

            if ($pendingCount <= 0) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'No pending items found to send to kitchen.'
                ], 400);
            }

            // For Table orders: keep the same active cart for the table.
            // Each "Send to Kitchen" creates a new sub-cart row and assigns only the new batch of items to it.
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

                        // 🔥 Table details
                        $tableNo = $cart->table_no;

                        // 🔥 NOTIFICATION CALL start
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
                            'body'  => 'A new order has been placed from ' . $tableNo . '. Please start preparing it.',

                            'data' => json_encode([
                                'cart_id' => $cart->id,
                                'sub_cart_id' => $subCart->id
                            ])
                        ]);
                        // 🔥 NOTIFICATION CALL end
                });

                // Keep the same session cart id for Table.
                return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
            }

            // Default: just update item status (legacy behavior for other order types).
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

            return response()->json([
                'status' => 'success',
                'cart_id' => (int) $cart->id,
            ]);

        } catch (\Exception $e) {

            // Log error for debugging
            Log::error('Send To Kitchen Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'status' => 'error',
                'msg' => 'Something went wrong. Please try again.',
                'error' => $e->getMessage() // remove in production if needed
            ], 500);
        }
    }

    public function addSubCartStore(Request $request)
    {
        $cart = $this->getOrCreateActiveCart($request);

        $authUser = Auth::user();
        $tenantId = optional($authUser->tenant)->id;
        $sessionKey = $this->posCartSessionKey();

        $itemsCount = PosCartItemsDetail::where('cart_id', $cart->id)->count();
        if ($itemsCount <= 0) {
            return response()->json([
                'status' => 'error',
                'msg' => 'No items found in cart.',
            ], 400);
        }

        $orderType = (string) ($cart->order_type ?? '');
        $tableNo = $cart->table_no;
        $customerId = $cart->customer_id;

        // Create a sub-cart and move items into kitchen flow.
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

        // For Take Away / Delivery: keep the same cart active (no auto new cart).
        if ($orderType !== 'Table') {
            $request->session()->put($sessionKey, $cart->id);
            return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
        }

        // Table flow can stay as-is (keep existing cart active).
        $request->session()->put($sessionKey, $cart->id);
        return response()->json(array_merge(['status' => 'success'], $this->cartPayload($cart)));
    }

    // ****************send to notification entry****************

    private function createNotification($data)
    {
        return Notification::create([

            'tenant_id' => $data['tenant_id'] ?? null,
            'pos_cart_id' => $data['pos_cart_id'] ?? null,
            'pos_sub_cart_id' => $data['pos_sub_cart_id'] ?? null,
            'order_id' => $data['order_id'] ?? null,

            'table_id' => $data['table_id'] ?? null,
            'table_name' => $data['table_name'] ?? null,

            // 🔹 Sender (User / QR)
            'sender_id' => $data['sender_id'] ?? null,
            'sender_type' => $data['sender_type'] ?? 'user',

            // 🔹 Receiver (Kitchen)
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
