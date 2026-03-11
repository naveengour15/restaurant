<div class="row g-4">
    <div class="col-lg-6">
        <div class="items-img p-3 border rounded bg-light">
            <img src="{{ $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png') }}" alt="food" class="img-fluid img-1">
        </div>
    </div>
    <div class="col-lg-6">
        <div class="items-content">
            <h4 class="mb-2">{{ $item->item_name }}</h4>
            @if (!empty($item->description))
                <p class="mb-3">{{ $item->description }}</p>
            @endif

            @if ($variations->isNotEmpty())
                <div class="items-info mb-4 pb-4 border-bottom">
                    <h6 class="fw-semibold mb-3">Sizes</h6>
                    <div class="d-flex align-items-center flex-wrap gap-2 size-group">
                        @foreach ($variations as $variation)
                            <div class="size-tab">
                                <button class="tag d-flex align-items-center justify-content-between gap-3 js-size-option"
                                        data-price="{{ $variation->price ?? 0 }}"
                                        data-variation-id="{{ $variation->id }}"
                                        data-size="{{ $variation->size }}">
                                    {{ $variation->size }} <span>&#8377; {{ number_format($variation->price ?? 0, 2) }}</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($addons->isNotEmpty())
                <div class="mb-4 pb-4 border-bottom">
                    <h6 class="fw-semibold mb-3">Add-ons & Upgrades</h6>
                    <div class="upgrade-slider">
                        @foreach ($addons as $addon)
                            <div class="slider-item">
                                <div class="d-flex align-items-center gap-2 border p-2 rounded addon-item">
                                    <div class="avatar rounded-circle border">
                                        <img src="{{ $addon->image ? asset('addons/' . $addon->image) : asset('adminAssests/imgfood/food-1.png') }}" alt="food" class="img-fluid img-1">
                                    </div>
                                    <div>
                                        <p class="fw-medium mb-1 text-dark">{{ $addon->name }}</p>
                                        <p class="mb-0 fw-medium">&#8377; {{ number_format($addon->price ?? 0, 2) }}</p>
                                    </div>
                                    <div class="ms-auto">
                                        <input type="checkbox" class="form-check-input js-addon-option"
                                               data-price="{{ $addon->price ?? 0 }}"
                                               data-addon-id="{{ $addon->id }}"
                                               data-addon-name="{{ $addon->name }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @php
                $basePrice = $item->net_price ?? $item->price ?? 0;
                $itemImage = $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png');
            @endphp
            <div>
                <h5 class="mb-4 d-flex align-items-center justify-content-between">
                    Total <span id="item-details-total">&#8377; {{ number_format($basePrice, 2) }}</span>
                </h5>
                <div class="d-flex align-items-center gap-3">
                    <div class="quantity-control">
                        <button type="button" class="minus-btn"><i class="icon-minus"></i></button>
                        <input type="text" class="quantity-input" value="1" aria-label="Quantity">
                        <button type="button" class="add-btn"><i class="icon-plus"></i></button>
                    </div>
                    <a href="#" class="btn btn-primary w-100 d-flex align-items-center gap-2 js-add-to-cart"
                       data-item-id="{{ $item->id }}"
                       data-item-name="{{ $item->item_name }}"
                       data-item-price="{{ $basePrice }}"
                       data-item-image="{{ $itemImage }}"
                       data-base-price="{{ $basePrice }}">
                        <i class="icon-shopping-bag"></i> Add to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
