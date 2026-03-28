    <!-- Menu Item -->
    @php
        $categories = $data['categories'] ?? collect();
        $items = $data['items'] ?? collect();
        $itemsByCategory = $items->groupBy('category_id');
        $allItemsCount = $items->count();
        $filters = $data['filters'] ?? ['q' => '', 'food_type' => []];
        $selectedFoodTypes = $filters['food_type'] ?? [];
        $hasFoodTypeFilter = !empty($selectedFoodTypes);
        $foodTypeOptions = ($data['food_types'] ?? collect())
            ->mapWithKeys(function ($row) {
                $type = (string) ($row->food_type ?? '');
                $dotClass = $type === 'Veg' ? 'success' : ($type === 'Non-Veg' ? '' : 'warning');
                return [$type => ['dot' => $dotClass, 'total' => (int) ($row->total ?? 0)]];
            })
            ->filter(function ($value, $key) {
                return $key !== '';
            });
        $foodTypeOrder = ['Veg', 'Non-Veg', 'Jain'];
        $foodTypeOptions = collect($foodTypeOrder)
            ->filter(fn ($type) => $foodTypeOptions->has($type))
            ->mapWithKeys(fn ($type) => [$type => $foodTypeOptions->get($type)]);
    @endphp
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h5 class="mb-0 me-2">Menu Categories</h5>
        </div>
        <form method="GET" action="{{ route('admin.pos.index') }}" class="d-flex align-items-center gap-2 flex-wrap flex-fill" id="pos-filters">
            <div class="d-flex align-items-center gap-2 flex-wrap orders-list">
                @foreach ($foodTypeOptions as $type => $meta)
                    @php
                        $isChecked = $hasFoodTypeFilter
                            ? in_array($type, $selectedFoodTypes, true)
                            : $loop->first;
                    @endphp
                    <label class="d-flex align-items-center fs-14 text-dark">
                        <input class="form-check-input m-0 me-2 js-food-type" type="radio" name="food_type" value="{{ $type }}" @checked($isChecked)>
                        <span class="dot {{ $meta['dot'] }} me-1"></span>
                        {{ $type }}
                    </label>
                @endforeach
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">
                <div class="page-search">
                    <input type="search" id="pos-filters-search" name="q" class="form-control form-control-sm pe-4" placeholder="Search" value="{{ $filters['q'] ?? '' }}">
                    <i class="icon-search fs-14"></i>
                </div>
                <a href="{{ route('admin.pos.index') }}" class="btn btn-icon btn-sm btn-outline-white rounded-circle" aria-label="clear filters"><i class="icon-refresh-ccw"></i></a>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="slick-arrow category-prev"><i class="icon-arrow-left"></i></button>
                    <button type="button" class="slick-arrow category-next"><i class="icon-arrow-right"></i></button>
                </div>
            </div>
        </form>
    </div>

    <!-- Category Slider -->
    <ul class="nav nav-tabs nav-tabs-solid category-tab border-0 category-slider mb-4" role="tablist">
        <li class="nav-item">                                             
            <a href="#all-menu" class="nav-link active shadow" data-bs-toggle="tab">
                <div class="avatar avatar-lg rounded-circle flex-shrink-0">
                    <img src="{{ asset('adminAssests/img/food/food-1.png') }}" alt="food" class="img-fluid">
                </div>
                <div>
                    <h6 class="fs-14 fw-semibold mb-1">All Menus</h6>
                    <p class="text-body fw-normal mb-0">{{ $allItemsCount }} Menus</p>
                </div>
            </a>
        </li>
        @foreach ($categories as $category)
            <li class="nav-item">
                <a href="#category-{{ $category->id }}" class="nav-link shadow-sm" data-bs-toggle="tab">
                    <div class="avatar avatar-lg rounded-circle flex-shrink-0">
                        
                        {{-- <img src="{{ $category->image ? asset('categories/' . $category->image) : asset('adminAssests/imgfood/food-1.png') }}" alt="food" class="img-fluid"> --}}
              <img src="{{ $category->image ? Storage::disk('s3')->url($category->image) : asset('adminAssests/imgfood/food-1.png') }}" alt="food" class="img-fluid">
                    </div>
                    <div>
                        <h6 class="fs-14 fw-semibold mb-1">{{ $category->category_name }}</h6>
                        <p class="text-body fw-normal mb-0">{{ $category->items_count ?? 0 }} Menus</p>
                    </div>
                </a>
            </li>
        @endforeach
    </ul> 

    <div class="tab-content">
        <!-- Tab Item -->
        <div class="tab-pane fade show active" id="all-menu">
            <div class="row g-3">
                @if ($items->isEmpty())
                    <div class="col-12">
                        <div class="bg-white rounded border p-3 text-center text-muted">No items found.</div>
                    </div>
                @else
                    @foreach ($items as $item)
                        @php

                            $categoryName = $item->category->category_name ?? 'Uncategorized';
                           // $imageSrc = $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png');
                             $imageSrc = $item->image ? Storage::disk('s3')->url($item->image): asset('adminAssests/imgfood/food-1.png');
                            $isVeg = $item->food_type === 'Veg';
                            $isNonVeg = $item->food_type === 'Non-Veg';
                            $dotClass = $isVeg ? 'text-success' : ($isNonVeg ? 'text-danger' : 'text-warning');
                            // $price = $item->price ?? $item->offer_price ?? 0;
                            // $netPrice = $item->offer_price ?? $item->price ?? 0;

                            $price = $item->variations->first()->price ?? $item->variations->first()->offer_price ?? 0;
                            $netPrice = $item->variations->first()->offer_price ?? $item->variations->first()->price ?? 0;

                            


                            //  <div class="quantity-control">
                            //                 <button type="button" class="minus-btn js-item-quick-add" data-item-id="{{ $item->id }}" data-delta="-1"><i class="icon-minus"></i></button>
                            //                 <input type="text" class="quantity-input" value="1" aria-label="Quantity">
                            //                 <button type="button" class="minus-btn js-item-quick-add" data-item-id="{{ $item->id }}" data-delta="1"><i class="icon-plus"></i></button>
                            //             </div>

                        @endphp
                        <div class="col-xl-3 col-md-4 col-sm-6">
                            <div class="bg-white rounded border p-2">
                                <div class="food-items position-relative mb-2">
                            <a href="#" class="js-item-details" data-item-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#items_details">
                                <img src="{{ $imageSrc }}" alt="item" class="img-fluid w-100 rounded">
                            </a>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <p class="fs-12 mb-0">{{ $categoryName }}</p>
                                        <div>
                                            <span class="d-flex align-items-center"><i class="icon-square-dot {{ $dotClass }} me-1"></i>{{ $item->food_type }}</span>
                                        </div>
                                    </div>
                                    <h6 class="fs-14 fw-semibold text-truncate mb-2">
                                        <a href="#" class="js-item-details" data-item-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#items_details">{{ $item->item_name }}</a>
                                    </h6>
                                    <div class="d-flex align-items-center justify-content-between flex gap-2">
                                        <p class="mb-0 text-dark">
                                            @if ($netPrice < $price)
                                                <span class="text-body text-decoration-line-through">&#8377; {{ number_format($price, 2) }}</span>
                                                &#8377; {{ number_format($netPrice, 2) }}
                                            @else
                                                &#8377; {{ number_format($price, 2) }}
                                            @endif
                                        </p>

                                    @if(!empty($item->variations[0]))
                                        <a href="#" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 js-item-quick-add" data-item-id="{{ $item->id }}" data-delta="-1" style="margin-left: 50px;">
                                            <i class="icon-shopping-bag"></i> 
                                             AddtoCart
                                        </a>
                                    @else

                                        @php
                                        $itemPrice = (float) ($item->price ?? 0);
                                        $itemOfferPrice = (float) ($item->offer_price ?? 0);
                                        $itemHasOffer = $itemOfferPrice > 0 && ($itemPrice <= 0 || $itemOfferPrice < $itemPrice);
                                        $basePrice = $itemHasOffer ? $itemOfferPrice : $itemPrice;
                                        $itemImage = $item->image ? asset('items/' . $item->image) : asset('adminAssests/img/food/food-1.png');
                                        @endphp
                                        <a href="#"
                                            class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 js-add-to-cart"
                                            data-item-id="{{ $item->id }}"
                                            data-item-name="{{ $item->item_name }}"
                                            data-item-price="{{ $basePrice }}"
                                            data-item-offer-price="{{ $itemOfferPrice }}"
                                            data-item-image="{{ $itemImage }}"
                                            data-base-price="{{ $basePrice }}" style="margin-left: 50px;">
                                            <i class="icon-shopping-bag"></i>AddtoCart</a>
                                    @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
        @foreach ($categories as $category)
            @php
                $categoryItems = $itemsByCategory->get($category->id, collect());
            @endphp
            <div class="tab-pane fade" id="category-{{ $category->id }}">
                <div class="row g-3">
                    @if ($categoryItems->isEmpty())
                        <div class="col-12">
                            <div class="bg-white rounded border p-3 text-center text-muted">
                                No items found for {{ $category->category_name }}.
                            </div>
                        </div>
                    @else

                    
                                               {{-- @if($row->image)
                                                    {{-- <img src="{{ asset('categories/'.$row->image) }}" alt="category" class="img-fluid"> --
                                                        <img src="{{ Storage::disk('s3')->url($row->image) }}" alt="category" class="img-fluid">
                                                @else
                                                    <img src="{{ asset('adminAssests/img/category/category-01.png') }}" alt="category" class="img-fluid">
                                                @endif   --}}

                                    <div class="col-12 mb-3">
                                        <img 
                                            src="{{ $category->image 
                                                ? Storage::disk('s3')->url($category->image) 
                                                : asset('adminAssests/img/category/category-01.png') }}" 
                                            alt="category" 
                                            class="img-fluid">
                                    </div>

                                                @foreach ($categoryItems as $item)
                            @php
                               // $imageSrc = $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png');
                             //   $imageSrc = $item->image ? Storage::disk('s3')->url($item->image) : asset('adminAssests/imgfood/food-1.png');
                                
                                $isVeg = $item->food_type === 'Veg';
                                $isNonVeg = $item->food_type === 'Non-Veg';
                                $dotClass = $isVeg ? 'text-success' : ($isNonVeg ? 'text-danger' : 'text-warning');
                                // $price = $item->price ?? 0;
                                // $netPrice = $item->offer_price ?? 0;

                                $addonPrice = (float) ($item->price ?? 0);
                                $addonOfferPrice = (float) ($item->offer_price ?? 0);
                                $addonEffectivePrice = $addonOfferPrice > 0 ? $addonOfferPrice : $addonPrice;
                                $addonHasOffer = $addonOfferPrice > 0 && $addonPrice > 0 && $addonOfferPrice < $addonPrice;
                          
                                  $itemImage = $item->image ? Storage::disk('s3')->url($item->image):asset('adminAssests/imgfood/food-1.png');
                            @endphp
                            <div class="col-xl-3 col-md-4 col-sm-6">
                                <div class="bg-white rounded border p-2">
                                    <div class="food-items position-relative mb-2">
                                        <a href="#" class="js-item-details" data-item-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#items_details">
                                            {{-- <img src="{{ $imageSrc }}" alt="item" class="img-fluid w-100 rounded"> --}}
                                            {{-- <img src="{{ Storage::disk('s3')->url($item->image) }}" alt="item" class="img-fluid w-100 rounded"> --}}
                                            
                                            {{-- @php
                                                $imagePath = str_replace('chalorestaurant/', '', $item->image);
                                            @endphp

                                            <img src="{{ $item->image ? Storage::disk('s3')->url($imagePath) : asset('adminAssests/imgfood/food-1.png') }}" 
                                                alt="category" 
                                                class="img-fluid"> --}}

                                                 <img src="{{ $itemImage }}"  alt="item" class="img-fluid w-100 rounded">

                                            
                                        </a>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <p class="fs-12 mb-0">{{ $category->category_name }}</p>
                                            <div>
                                                <span class="d-flex align-items-center"><i class="icon-square-dot {{ $dotClass }} me-1"></i>{{ $item->food_type }}</span>
                                            </div>
                                        </div>
                                        <h6 class="fs-14 fw-semibold text-truncate mb-2">
                                            <a href="#" class="js-item-details" data-item-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#items_details">{{ $item->item_name }}</a>
                                        </h6>
                                        <div class="d-flex align-items-center justify-content-between flex gap-2">
                                            <p class="mb-0 fw-medium">
                                                @if ($addonHasOffer)
                                                    <span class="text-body text-decoration-line-through me-1">&#8377; {{ number_format($addonPrice, 2) }}</span>
                                                    &#8377; {{ number_format($addonOfferPrice, 2) }}
                                                @else
                                                    &#8377; {{ number_format($addonEffectivePrice, 2) }}
                                                @endif
                                            </p>

                                            <div class="quantity-control">
                                                <button type="button" class="minus-btn js-item-quick-add" data-item-id="{{ $item->id }}" data-delta="-1"><i class="icon-minus"></i></button>
                                                <input type="text" class="quantity-input" value="1" aria-label="Quantity">
                                                <button type="button" class="add-btn js-item-quick-add" data-item-id="{{ $item->id }}" data-delta="1"><i class="icon-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        @endforeach


    </div>

</div>
