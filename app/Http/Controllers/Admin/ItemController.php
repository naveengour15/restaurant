<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrCategory;
use App\Models\CrSubCategory;
use App\Models\CrGstTax;
use App\Models\CrItem;
use App\Repositories\Admin\ActionLogRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;

class ItemController extends Controller
{
    protected $actionLogRepository;

    public function __construct(ActionLogRepository $actionLogRepository)
    {
        $this->middleware('check.permission:Items,view')->only(['index']);       
        $this->actionLogRepository = $actionLogRepository;
    }

    public function index()
    {

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $items = CrItem::getCrItemData('', $tenantId);

        $data['categories'] = CrCategory::getData('', $tenantId);
        $data['subcategories'] = CrSubCategory::where('status', 'Active')->whereNull('deleted_at')->get();
        $data['gstTaxes'] = CrGstTax::getCrGstTaxData('', $tenantId);

        return view('admin.items.index', compact('items', 'data'));
    }

    public function subCategories(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'exists:cr_categories,id'],
        ]);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;
        $tenantId = $tenant ? $tenant->id : null;

        $subcategories = CrSubCategory::where('status', 'Active')
            ->whereNull('deleted_at')
            ->when($tenantId, function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId);
            })
            ->where('category_id', $request->category_id)
            ->orderBy('sub_category_name', 'asc')
            ->get(['id', 'sub_category_name']);

        return response()->json($subcategories);
    }

    /*public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        $validated = $request->validate([
            'item_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cr_items', 'item_name')
                    ->where(function ($query) use ($tenant) {
                        $query->whereNull('deleted_at');
                        if ($tenant) {
                            $query->where('tenant_id', $tenant->id);
                        }
                    })
            ],
            'image' => ['nullable', 'image', 'max:5120'],
            'description' => ['nullable', 'string','max:200'],
            'price' => ['required', 'numeric', 'min:0'],
            'offer_price' => ['required', 'numeric', 'min:0'],
            'food_type' => ['required', 'in:Veg,Non-Veg,Jain'],
            'category_id' => ['required', 'exists:cr_categories,id'],
            'tax_id' => ['nullable', 'exists:cr_gst_taxes,id'],
            'cooking_time' => ['nullable'],
            'status' => ['nullable', 'in:Active,InActive'],
            'variations' => ['nullable', 'array'],
            'variations.*.size' => ['required_with:variations.*.price', 'string', 'max:255'],
            'variations.*.price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'variations.*.offer_price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'addons' => ['nullable', 'array'],
            'addons.*.name' => ['required_with:addons.*.price', 'string', 'max:255'],
            'addons.*.price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
            'addons.*.offer_price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
        ], [
            'variations.*.size.required_with' => 'Variation size is required when price is entered.',
            'variations.*.price.required_with' => 'Variation price is required when size is entered.',
            'variations.*.offer_price.required_with' => 'Variation offer price is required when size is entered.',
            'addons.*.name.required_with' => 'Add On name is required when price is entered.',
            'addons.*.price.required_with' => 'Add On price is required when name is entered.',
            'addons.*.offer_price.required_with' => 'Add On offer price is required when name is entered.',
        ]);

        if($request->hasFile('image'))
        {
            $file = $request->file('image');
            $destinationPath = public_path('items');
            if(!file_exists($destinationPath)){
                mkdir($destinationPath, 0755, true);
            }
            $extension = $file->getClientOriginalExtension();
            $fileName = time().'.'.$extension;
            $image_resize = Image::read($file->getRealPath());
            $image_resize->save($destinationPath . '/' . $fileName);
            $image = $fileName;
        }

        $item = CrItem::create([
            'item_name' => $validated['item_name'],
            'image' => $image ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'offer_price' => $validated['offer_price'],
            'food_type' => $validated['food_type'],
            'tax_id' => $validated['tax_id'] ?? null,
            'category_id' => $validated['category_id'],
            'status' => $validated['status'] ?? 'Active',
            'tenant_id' => $tenant ? $tenant->id : null,
            'cooking_time' => $validated['cooking_time'] ?? null,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id

        ]);

        $variations = $request->input('variations', []);
        if (is_array($variations)) {
            foreach ($variations as $variation) {
                $size = trim((string) ($variation['size'] ?? ''));
                $priceRaw = $variation['price'] ?? null;
                $offerPriceRaw = $variation['offer_price'] ?? null;
                $hasSize = $size !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasSize && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;

                $item->variations()->create([
                    'size' => $size,
                    'price' => $price,
                    'offer_price' => $offerPrice,
                    'status' => 'Active',
                ]);
            }
        }

        $addons = $request->input('addons', []);
        if (is_array($addons)) {
            foreach ($addons as $addon) {
                $name = trim((string) ($addon['name'] ?? ''));
                $priceRaw = $addon['price'] ?? null;
                $offerPriceRaw = $addon['offer_price'] ?? null;
                $hasName = $name !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasName && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;
                $item->addons()->create([
                    'name' => $name,
                    'price' => $price,
                    'offer_price' => $offerPrice,
                    'status' => 'Active',
                ]);
            }
        }

        if ($request->expectsJson() || $request->ajax()) {

            $request->merge([
                'table_name' => 'cr_items',
                'table_id'   => $item->id,
                'action'     => 'Create',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
                'tenant_id'=> $tenant ? $tenant->id : null
            ]);

            $this->actionLogRepository->storeActionLog($request);

            return response()->json([
                'id' => $item->id,
                'item_name' => $item->item_name,
                'price' => $item->price,
                'offer_price' => $item->offer_price,
                'description' => $item->description,
                'food_type' => $item->food_type,
                'status' => $item->status,
                'image_url' => $item->image ? asset('items/' . $item->image) : asset('adminAssests/img/items/food-01.jpg'),
            ]);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Item added successfully.');
    }*/

    public function store(Request $request)
    {
        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        $validated = $request->validate([
            'item_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cr_items', 'item_name')
                    ->where(function ($query) use ($tenant) {
                        $query->whereNull('deleted_at');
                        if ($tenant) {
                            $query->where('tenant_id', $tenant->id);
                        }
                    }),
            ],
            //'image' => ['nullable', 'image', 'max:5120'],
            'image' => ['nullable', 'image'],
            'description' => ['nullable', 'string', 'max:200'],
            // 'price' => ['required', 'numeric', 'min:0'],
            // 'offer_price' => ['required', 'numeric', 'min:0'],
            'food_type' => ['required', 'in:Veg,Non-Veg,Jain'],
            'category_id' => ['required', 'exists:cr_categories,id'],
            'sub_category_id' => ['nullable'],
            'tax_id' => ['nullable', 'exists:cr_gst_taxes,id'],
            'cooking_time' => ['nullable'],
            'status' => ['nullable', 'in:Active,InActive'],
            'variations' => ['nullable', 'array'],
            'variations.*.size' => ['required_with:variations.*.price', 'string', 'max:255'],
            'variations.*.price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'variations.*.offer_price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'addons' => ['nullable', 'array'],
            'addons.*.name' => ['required_with:addons.*.price', 'string', 'max:255'],
            'addons.*.price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
            'addons.*.offer_price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
        ], [
            'variations.*.size.required_with' => 'Variation size is required when price is entered.',
            'variations.*.price.required_with' => 'Variation price is required when size is entered.',
            'variations.*.offer_price.required_with' => 'Variation offer price is required when size is entered.',
            'addons.*.name.required_with' => 'Add On name is required when price is entered.',
            'addons.*.price.required_with' => 'Add On price is required when name is entered.',
            'addons.*.offer_price.required_with' => 'Add On offer price is required when name is entered.',
        ]);

        // if ($request->hasFile('image')) {
        //     $file = $request->file('image');
        //     $destinationPath = public_path('items');
        //     if (! file_exists($destinationPath)) {
        //         mkdir($destinationPath, 0755, true);
        //     }
        //     $extension = $file->getClientOriginalExtension();
        //     $fileName = time().'.'.$extension;
        //     $image_resize = Image::read($file->getRealPath());
        //     $image_resize->save($destinationPath.'/'.$fileName);
        //     $image = $fileName;
        // }

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            // Unique image name
            $imageName = uniqid().'.webp';

            $img = Image::read($file);
            $img->resize(300, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $img->toWebp(90);

            $imgPath = 'chalorestaurant/items/'.$imageName;

            // Upload to S3
            Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);

            // Save path in DB
            $image = $imgPath;
        }

        $item = CrItem::create([
            'item_name' => $validated['item_name'],
            'image' => $image ?? null,
            'description' => $validated['description'] ?? null,
            // 'price' => $validated['price'],
            // 'offer_price' => $validated['offer_price'],
            'food_type' => $validated['food_type'],
            'tax_id' => $validated['tax_id'] ?? null,
            'category_id' => $validated['category_id'],
            'sub_category_id' => $validated['sub_category_id'],
            'status' => $validated['status'] ?? 'Active',
            'tenant_id' => $tenant ? $tenant->id : null,
            'cooking_time' => $validated['cooking_time'] ?? null,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,

        ]);

        $variations = $request->input('variations', []);
        if (is_array($variations)) {
            foreach ($variations as $variation) {
                $size = trim((string) ($variation['size'] ?? ''));
                $priceRaw = $variation['price'] ?? null;
                $offerPriceRaw = $variation['offer_price'] ?? null;
                $hasSize = $size !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasSize && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;

                $item->variations()->create([
                    'size' => $size,
                    'price' => $price,
                    'offer_price' => $offerPrice,
                    'status' => 'Active',
                ]);
            }
        }

        $addons = $request->input('addons', []);
        if (is_array($addons)) {
            foreach ($addons as $addon) {
                $name = trim((string) ($addon['name'] ?? ''));
                $priceRaw = $addon['price'] ?? null;
                $offerPriceRaw = $addon['offer_price'] ?? null;
                $hasName = $name !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasName && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;
                $item->addons()->create([
                    'name' => $name,
                    'price' => $price,
                    'offer_price' => $offerPrice,
                    'status' => 'Active',
                ]);
            }
        }

        if ($request->expectsJson() || $request->ajax()) {

            $request->merge([
                'table_name' => 'cr_items',
                'table_id' => $item->id,
                'action' => 'Create',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
                'tenant_id' => $tenant ? $tenant->id : null,
            ]);

            $this->actionLogRepository->storeActionLog($request);

            return response()->json([
                'id' => $item->id,
                'item_name' => $item->item_name,
                // 'price' => $item->price,
                // 'offer_price' => $item->offer_price,
                'description' => $item->description,
                'food_type' => $item->food_type,
                'status' => $item->status,
                // 'image_url' => $item->image ? asset('items/'.$item->image) : asset('adminAssests/img/items/food-01.jpg'),
                 'image_url' => $item->image ,
                
               
            ]);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Item added successfully.');
    }

    public function show(Request $request, CrItem $item)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'id' => $item->id,
                'item_name' => $item->item_name,
                'description' => $item->description,
                // 'price' => $item->price,
                // 'offer_price' => $item->offer_price,
                'category_id' => $item->category_id,
                'sub_category_id' => $item->sub_category_id,
                'status' => $item->status,
                'food_type' => $item->food_type,
                'cooking_time' => $item->cooking_time,
                // 'image_url' => $item->image ? asset('items/'.$item->image) : asset('adminAssests/img/items/food-01.jpg'),
                'image_url' => $item->image 
                ? env('AWS_URL') . '/' . $item->image 
                : asset('adminAssests/img/items/food-01.jpg'),
                 
                'variations' => $item->variations()
                    ->orderBy('id')
                    ->get(['id', 'size', 'price', 'offer_price', 'status']),
                'addons' => $item->addons()
                    ->orderBy('id')
                    ->get(['id', 'name', 'price', 'offer_price', 'status']),
            ]);
        }

        return redirect()->route('admin.items.index');
    }

    /*public function update(Request $request, CrItem $item)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
            'description' => ['nullable', 'string', 'max:200'],
            'price' => ['required', 'numeric', 'min:0'],
            'offer_price' => ['required', 'numeric', 'min:0'],
            'food_type' => ['required', 'in:Veg,Non-Veg'],
            'category_id' => ['required', 'exists:cr_categories,id'],
            'tax_id' => ['nullable', 'exists:cr_gst_taxes,id'],
            'cooking_time' => ['nullable'],
            'status' => ['nullable', 'in:Active,InActive'],
            'variations' => ['nullable', 'array'],
            'variations.*.size' => ['required_with:variations.*.price', 'string', 'max:255'],
            'variations.*.price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'variations.*.offer_price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'addons' => ['nullable', 'array'],
            'addons.*.name' => ['required_with:addons.*.price', 'string', 'max:255'],
            'addons.*.price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
            'addons.*.offer_price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
        ], [
            'variations.*.size.required_with' => 'Variation size is required when price is entered.',
            'variations.*.price.required_with' => 'Variation price is required when size is entered.',
            'variations.*.offer_price.required_with' => 'Variation offer price is required when size is entered.',
            'addons.*.name.required_with' => 'Add On name is required when price is entered.',
            'addons.*.price.required_with' => 'Add On price is required when name is entered.',
            'addons.*.offer_price.required_with' => 'Add On offer price is required when name is entered.',
        ]);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $destinationPath = public_path('items');
            if (! file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $extension = $file->getClientOriginalExtension();
            $fileName = time().'.'.$extension;
            $image_resize = Image::read($file->getRealPath());
            $image_resize->save($destinationPath.'/'.$fileName);
            $image = $fileName;

            if (! empty($item->image)) {
                $oldImage = $destinationPath.'/'.$item->image;
                if (file_exists($oldImage)) {
                    @unlink($oldImage);
                }
            }
        }

        $updateData = [
            'item_name' => $validated['item_name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'offer_price' => $validated['offer_price'],
            'food_type' => $validated['food_type'],
            'category_id' => $validated['category_id'],
            'tax_id' => $validated['tax_id'] ?? null,
            'cooking_time' => $validated['cooking_time'] ?? null,
            'status' => $validated['status'] ?? $item->status,
            'tenant_id' => $tenant ? $tenant->id : null,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ];

        // Only update image if new file uploaded
        if (isset($image)) {
            $updateData['image'] = $image;
        }

        $item->update($updateData);

        $existingIds = $item->variations()->pluck('id')->all();
        $keepIds = [];
        $variations = $request->input('variations', []);
        if (is_array($variations)) {
            foreach ($variations as $variation) {
                $id = $variation['id'] ?? null;
                $size = trim((string) ($variation['size'] ?? ''));
                $priceRaw = $variation['price'] ?? null;
                $offerPriceRaw = $variation['offer_price'] ?? null;
                $hasSize = $size !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasSize && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;

                if ($id) {
                    $item->variations()->where('id', $id)->update([
                        'size' => $size,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                    ]);
                    $keepIds[] = (int) $id;
                } else {
                    $new = $item->variations()->create([
                        'size' => $size,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                        'status' => 'Active',
                    ]);
                    $keepIds[] = $new->id;
                }
            }
        }
        $deleteIds = array_diff($existingIds, $keepIds);
        if (! empty($deleteIds)) {
            $item->variations()->whereIn('id', $deleteIds)->delete();
        }

        $existingAddonIds = $item->addons()->pluck('id')->all();
        $keepAddonIds = [];
        $addons = $request->input('addons', []);
        if (is_array($addons)) {
            foreach ($addons as $addon) {
                $id = $addon['id'] ?? null;
                $name = trim((string) ($addon['name'] ?? ''));
                $priceRaw = $addon['price'] ?? null;
                $offerPriceRaw = $addon['offer_price'] ?? null;
                $hasName = $name !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasName && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;

                if ($id) {
                    $item->addons()->where('id', $id)->update([
                        'name' => $name,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                    ]);
                    $keepAddonIds[] = (int) $id;
                } else {
                    $newAddon = $item->addons()->create([
                        'name' => $name,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                        'status' => 'Active',
                    ]);
                    $keepAddonIds[] = $newAddon->id;
                }
            }
        }
        $deleteAddonIds = array_diff($existingAddonIds, $keepAddonIds);
        if (! empty($deleteAddonIds)) {
            $item->addons()->whereIn('id', $deleteAddonIds)->delete();
        }

        if ($request->expectsJson() || $request->ajax()) {
            $request->merge([
                'table_name' => 'cr_items',
                'table_id' => $item->id,
                'action' => 'Update',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
                'tenant_id' => $tenant ? $tenant->id : null,
            ]);

            $this->actionLogRepository->storeActionLog($request);

            return response()->json([
                'id' => $item->id,
                'item_name' => $item->item_name,
                'price' => $item->price,
                'offer_price' => $item->offer_price,
                'description' => $item->description,
                'food_type' => $item->food_type,
                'status' => $item->status,
                'image_url' => $item->image ? asset('items/'.$item->image) : asset('adminAssests/img/items/food-01.jpg'),
            ]);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Item updated successfully.');
    }*/

    public function update(Request $request, CrItem $item)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            //'image' => ['nullable', 'image', 'max:5120'],
            'image' => ['nullable', 'image'],
            'description' => ['nullable', 'string', 'max:200'],
            // 'price' => ['required', 'numeric', 'min:0'],
            // 'offer_price' => ['required', 'numeric', 'min:0'],
            'food_type' => ['required', 'in:Veg,Non-Veg'],
            'category_id' => ['required', 'exists:cr_categories,id'],
            'sub_category_id' => ['nullable'],
            'tax_id' => ['nullable', 'exists:cr_gst_taxes,id'],
            'cooking_time' => ['nullable'],
            'status' => ['nullable', 'in:Active,InActive'],
            'variations' => ['nullable', 'array'],
            'variations.*.size' => ['required_with:variations.*.price', 'string', 'max:255'],
            'variations.*.price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'variations.*.offer_price' => ['required_with:variations.*.size', 'numeric', 'min:0'],
            'addons' => ['nullable', 'array'],
            'addons.*.name' => ['required_with:addons.*.price', 'string', 'max:255'],
            'addons.*.price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
            'addons.*.offer_price' => ['required_with:addons.*.name', 'numeric', 'min:0'],
        ], [
            'variations.*.size.required_with' => 'Variation size is required when price is entered.',
            'variations.*.price.required_with' => 'Variation price is required when size is entered.',
            'variations.*.offer_price.required_with' => 'Variation offer price is required when size is entered.',
            'addons.*.name.required_with' => 'Add On name is required when price is entered.',
            'addons.*.price.required_with' => 'Add On price is required when name is entered.',
            'addons.*.offer_price.required_with' => 'Add On offer price is required when name is entered.',
        ]);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            // New image
            $imageName = uniqid().'.webp';

            $img = Image::read($file);
            $img->resize(300, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $img->toWebp(90);

            $imgPath = 'chalorestaurant/items/'.$imageName;

            // Upload new image
            Storage::disk('s3')->put($imgPath, (string) $img->encode(), [
                'visibility' => 'public',
                'ContentType' => 'image/webp',
            ]);

            // OLD IMAGE DELETE (IMPORTANT)
            if (! empty($item->image)) {
                Storage::disk('s3')->delete($item->image);
            }

            $image = $imgPath;
        }


        $updateData = [
            'item_name' => $validated['item_name'],
            'description' => $validated['description'] ?? null,
            // 'price' => $validated['price'],
            // 'offer_price' => $validated['offer_price'],
            'food_type' => $validated['food_type'],
            'category_id' => $validated['category_id'],
            'sub_category_id' => $validated['sub_category_id'],
            'tax_id' => $validated['tax_id'] ?? null,
            'cooking_time' => $validated['cooking_time'] ?? null,
            'status' => $validated['status'] ?? $item->status,
            'tenant_id' => $tenant ? $tenant->id : null,
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id,
        ];

        // Only update image if new file uploaded
        if (isset($image)) {
            $updateData['image'] = $image;
        }

        $item->update($updateData);

        $existingIds = $item->variations()->pluck('id')->all();
        $keepIds = [];
        $variations = $request->input('variations', []);
        if (is_array($variations)) {
            foreach ($variations as $variation) {
                $id = $variation['id'] ?? null;
                $size = trim((string) ($variation['size'] ?? ''));
                $priceRaw = $variation['price'] ?? null;
                $offerPriceRaw = $variation['offer_price'] ?? null;
                $hasSize = $size !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasSize && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;

                if ($id) {
                    $item->variations()->where('id', $id)->update([
                        'size' => $size,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                    ]);
                    $keepIds[] = (int) $id;
                } else {
                    $new = $item->variations()->create([
                        'size' => $size,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                        'status' => 'Active',
                    ]);
                    $keepIds[] = $new->id;
                }
            }
        }
        $deleteIds = array_diff($existingIds, $keepIds);
        if (! empty($deleteIds)) {
            $item->variations()->whereIn('id', $deleteIds)->delete();
        }

        $existingAddonIds = $item->addons()->pluck('id')->all();
        $keepAddonIds = [];
        $addons = $request->input('addons', []);
        if (is_array($addons)) {
            foreach ($addons as $addon) {
                $id = $addon['id'] ?? null;
                $name = trim((string) ($addon['name'] ?? ''));
                $priceRaw = $addon['price'] ?? null;
                $offerPriceRaw = $addon['offer_price'] ?? null;
                $hasName = $name !== '';
                $hasPrice = $priceRaw !== null && $priceRaw !== '';
                $hasOfferPrice = $offerPriceRaw !== null && $offerPriceRaw !== '';
                if (! $hasName && ! $hasPrice && ! $hasOfferPrice) {
                    continue;
                }
                $price = is_numeric($priceRaw) ? (float) $priceRaw : 0;
                $offerPrice = is_numeric($offerPriceRaw) ? (float) $offerPriceRaw : 0;

                if ($id) {
                    $item->addons()->where('id', $id)->update([
                        'name' => $name,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                    ]);
                    $keepAddonIds[] = (int) $id;
                } else {
                    $newAddon = $item->addons()->create([
                        'name' => $name,
                        'price' => $price,
                        'offer_price' => $offerPrice,
                        'status' => 'Active',
                    ]);
                    $keepAddonIds[] = $newAddon->id;
                }
            }
        }
        $deleteAddonIds = array_diff($existingAddonIds, $keepAddonIds);
        if (! empty($deleteAddonIds)) {
            $item->addons()->whereIn('id', $deleteAddonIds)->delete();
        }

        if ($request->expectsJson() || $request->ajax()) {
            $request->merge([
                'table_name' => 'cr_items',
                'table_id' => $item->id,
                'action' => 'Update',
                'updated_by_id' => $authUser->id,
                'updated_by_name' => $authUser->name,
                'updated_by_role_id' => $authUser->updated_by_role_id,
                'tenant_id' => $tenant ? $tenant->id : null,
            ]);

            $this->actionLogRepository->storeActionLog($request);

            return response()->json([
                'id' => $item->id,
                'item_name' => $item->item_name,
                'price' => $item->price,
                'offer_price' => $item->offer_price,
                'description' => $item->description,
                'food_type' => $item->food_type,
                'status' => $item->status,
               // 'image_url' => $item->image ? asset('items/'.$item->image) : asset('adminAssests/img/items/food-01.jpg'),
                 'image_url' => $item->image ,
            ]);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Item updated successfully.');
    }

    public function destroy(Request $request, CrItem $item)
    {
        $item->delete();

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        $request->merge([
            'table_name' => 'cr_items',
            'table_id' => $item->id,
            'action' => 'Delete',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenant ? $tenant->id : null,
        ]);

        // action log update
        $this->actionLogRepository->storeActionLog($request);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'id' => $item->id,
            ]);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Item deleted successfully.');
    }

    public function hide(Request $request, CrItem $item)
    {
        $item->update(['status' => 'InActive']);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        $request->merge([
            'table_name' => 'cr_items',
            'table_id' => $item->id,
            'action' => 'InActive',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenant ? $tenant->id : null,
        ]);

        // action log update
        $this->actionLogRepository->storeActionLog($request);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'id' => $item->id,
                'status' => $item->status,
            ]);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Item hidden successfully.');
    }

    public function showItem(Request $request, CrItem $item)
    {
        $item->update(['status' => 'Active']);

        $authUser = Auth::user();
        $tenant = $authUser->tenant;

        $request->merge([
            'table_name' => 'cr_items',
            'table_id' => $item->id,
            'action' => 'Active',
            'updated_by_id' => $authUser->id,
            'updated_by_name' => $authUser->name,
            'updated_by_role_id' => $authUser->updated_by_role_id ?? null,
            'tenant_id' => $tenant ? $tenant->id : null,
        ]);

        // action log update
        $this->actionLogRepository->storeActionLog($request);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'id' => $item->id,
                'status' => $item->status,
            ]);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Item shown successfully.');
    }

    public function statusUpdate(Request $request, $id)
    {
        $details = CrItem::find($id);

        if (!$details) {
            return back()->with('error', 'Item not found');
        }

        // toggle logic
        $details->status = $details->status === 'Active' ? 'InActive' : 'Active';
        $details->save();

        return back()->with('success', 'Status updated successfully');
    }
    
}
