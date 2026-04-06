
<div class="row g-4">
    <!-- Item Image -->
    @php
    $itemImage = $item->image
        ? Storage::disk('s3')->url($item->image)
        : asset('adminAssests/img/food/food-1.png');
@endphp
    <div class="col-lg-6">
        <div class="items-img p-3 border rounded bg-light text-center">
             <img src="{{ $itemImage }}" alt="food" class="img-fluid img-1">
        </div>
    </div>

    <!-- Item Content -->
    <div class="col-lg-6">
        <div class="items-content">

            <h4 class="mb-2">{{ $item->item_name }}</h4>

            @if (!empty($item->description))
                <p class="mb-3 text-muted">{{ $item->description }}</p>
            @endif

            <!-- Sizes -->
            @if ($variations->isNotEmpty())
                <div class="items-info mb-4 pb-4 border-bottom">
                    <h6 class="fw-semibold mb-3">Sizes</h6>

                    <div class="size-group d-flex flex-column gap-2">
                        @foreach ($variations as $variation)
                            @php
                                $variationPrice = (float) ($variation->price ?? 0);
                                $variationOfferPrice = (float) ($variation->offer_price ?? 0);
                                $variationHasOffer = $variationOfferPrice > 0 && ($variationPrice <= 0 || $variationOfferPrice < $variationPrice);
                                $variationEffectivePrice = $variationHasOffer ? $variationOfferPrice : $variationPrice;
                            @endphp
                            <div class="border rounded p-2">

                                <div class="size-tab d-flex align-items-center gap-3"
                                     data-price="{{ $variationEffectivePrice }}"
                                     data-original-price="{{ $variationPrice }}"
                                     data-offer-price="{{ $variationOfferPrice }}"
                                     data-variation-id="{{ $variation->id }}"
                                     data-size="{{ $variation->size }}">

                                    <div class="fw-medium" style="min-width:60px">
                                        {{ $variation->size }}
                                    </div>

                                    <div class="fw-medium text-primary">
                                        @if ($variationHasOffer)
                                            <span class="text-body text-decoration-line-through me-1">&#8377; {{ number_format($variationPrice, 2) }}</span>
                                            <span class="text-danger">&#8377; {{ number_format($variationOfferPrice, 2) }}</span>
                                        @else
                                            &#8377; {{ number_format($variationEffectivePrice, 2) }}
                                        @endif
                                    </div>

                                    <div class="ms-auto quantity-control-new d-flex align-items-center gap-1">

                                        <button type="button"
                                                class="btn btn-sm btn-light js-size-minus"
                                                data-variation-id="{{ $variation->id }}">
                                            -
                                        </button>

                                        <input type="text"
                                               class="form-control form-control-sm text-center size-qty"
                                               value="{{ $loop->first ? 1 : 0 }}"
                                               style="width:45px"
                                               data-variation-id="{{ $variation->id }}"
                                               data-price="{{ $variationEffectivePrice }}"
                                               data-original-price="{{ $variationPrice }}"
                                               data-offer-price="{{ $variationOfferPrice }}">

                                        <button type="button" class="btn btn-sm btn-light js-size-plus" data-variation-id="{{ $variation->id }}">+
                                        </button>

                                    </div>
                                </div>

                                @if ($addons->isNotEmpty())
                                    <div class="mt-3 d-none js-size-addons" data-variation-id="{{ $variation->id }}">
                                        <p class="mb-2 fs-14 fw-semibold text-muted">Add-ons for {{ $variation->size }}</p>

                                        <div class="d-flex flex-column gap-2">
                                            @foreach ($addons as $addon)
                                                @php
                                                    $addonPrice = (float) ($addon->price ?? 0);
                                                    $addonOfferPrice = (float) ($addon->offer_price ?? 0);
                                                    $addonHasOffer = $addonOfferPrice > 0 && ($addonPrice <= 0 || $addonOfferPrice < $addonPrice);
                                                    $addonEffectivePrice = $addonHasOffer ? $addonOfferPrice : $addonPrice;
                                                @endphp
                                                <div class="d-flex align-items-center gap-2 border rounded p-2 addon-item">

                                                    <div class="avatar rounded-circle border overflow-hidden">
                                                        <img src="{{ $addon->image ? asset('addons/' . $addon->image) : asset('adminAssests/img/food/food-1.png') }}"
                                                             alt="food"
                                                             class="img-fluid">
                                                    </div>

                                                    <div>
                                                        <p class="fw-medium mb-0">{{ $addon->name }}</p>
                                                        <small class="text-primary">
                                                            @if ($addonHasOffer)
                                                                <span class="text-body text-decoration-line-through me-1">&#8377; {{ number_format($addonPrice, 2) }}</span>
                                                                <span class="text-danger">&#8377; {{ number_format($addonOfferPrice, 2) }}</span>
                                                            @else
                                                                &#8377; {{ number_format($addonEffectivePrice, 2) }}
                                                            @endif
                                                        </small>
                                                    </div>

                                                    <div class="ms-auto quantity-control-new d-flex align-items-center gap-1">

                                                        <button type="button"
                                                                class="btn btn-sm btn-light js-addon-minus"
                                                                data-addon-id="{{ $addon->id }}"
                                                                data-variation-id="{{ $variation->id }}"
                                                                disabled>
                                                            -
                                                        </button>

                                                        <input type="text"
                                                               class="form-control form-control-sm text-center addon-qty"
                                                               value="0"
                                                               style="width:45px"
                                                               data-addon-id="{{ $addon->id }}"
                                                                data-variation-id="{{ $variation->id }}"
                                                               data-price="{{ $addonEffectivePrice }}"
                                                               data-original-price="{{ $addonPrice }}"
                                                               data-offer-price="{{ $addonOfferPrice }}"
                                                               data-addon-name="{{ $addon->name }}"
                                                                disabled>

                                                        <button type="button"
                                                                class="btn btn-sm btn-light js-addon-plus"
                                                                data-addon-id="{{ $addon->id }}"
                                                                data-variation-id="{{ $variation->id }}"
                                                                disabled>
                                                            +
                                                        </button>

                                                    </div>

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Addons -->
            @if ($addons->isNotEmpty() && $variations->isEmpty())
                <div class="mb-4 pb-4 border-bottom">

                    <h6 class="fw-semibold mb-3">Add-ons & Upgrades</h6>

                    <div class="upgrade-slider">

                        @foreach ($addons as $addon)
                            @php
                                $addonPrice = (float) ($addon->price ?? 0);
                                $addonOfferPrice = (float) ($addon->offer_price ?? 0);
                                $addonHasOffer = $addonOfferPrice > 0 && ($addonPrice <= 0 || $addonOfferPrice < $addonPrice);
                                $addonEffectivePrice = $addonHasOffer ? $addonOfferPrice : $addonPrice;
                            @endphp
                            <div class="slider-item">

                                <div class="d-flex align-items-center gap-2 border rounded p-2 addon-item">

                                    <div class="avatar rounded-circle border overflow-hidden">
                                        <img src="{{ $addon->image ? asset('addons/' . $addon->image) : asset('adminAssests/img/food/food-1.png') }}"
                                             alt="food"
                                             class="img-fluid">
                                    </div>

                                    <div>
                                        <p class="fw-medium mb-0">{{ $addon->name }}</p>
                                        <small class="text-primary">
                                            @if ($addonHasOffer)
                                                <span class="text-body text-decoration-line-through me-1">&#8377; {{ number_format($addonPrice, 2) }}</span>
                                                <span class="text-danger">&#8377; {{ number_format($addonOfferPrice, 2) }}</span>
                                            @else
                                                &#8377; {{ number_format($addonEffectivePrice, 2) }}
                                            @endif
                                        </small>
                                    </div>

                                    <div class="ms-auto quantity-control d-flex align-items-center gap-1">

                                        <button type="button"
                                                class="btn btn-sm btn-light js-addon-minus"
                                                data-addon-id="{{ $addon->id }}">
                                            -
                                        </button>

                                        <input type="text"
                                               class="form-control form-control-sm text-center addon-qty"
                                               value="0"
                                               style="width:45px"
                                               data-addon-id="{{ $addon->id }}"
                                               data-price="{{ $addonEffectivePrice }}"
                                               data-original-price="{{ $addonPrice }}"
                                               data-offer-price="{{ $addonOfferPrice }}"
                                               data-addon-name="{{ $addon->name }}">

                                        <button type="button"
                                                class="btn btn-sm btn-light js-addon-plus"
                                                data-addon-id="{{ $addon->id }}">
                                            +
                                        </button>

                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>
            @endif

            <!-- Total -->
            @php
                $itemPrice = (float) ($item->price ?? 0);
                $itemOfferPrice = (float) ($item->offer_price ?? 0);
                $itemHasOffer = $itemOfferPrice > 0 && ($itemPrice <= 0 || $itemOfferPrice < $itemPrice);
                $basePrice = $itemHasOffer ? $itemOfferPrice : $itemPrice;

                if ($variations->isNotEmpty()) {
                    $firstVariation = $variations->first();
                    $firstVariationPrice = (float) ($firstVariation->price ?? 0);
                    $firstVariationOfferPrice = (float) ($firstVariation->offer_price ?? 0);
                    $firstVariationHasOffer = $firstVariationOfferPrice > 0 && ($firstVariationPrice <= 0 || $firstVariationOfferPrice < $firstVariationPrice);
                    $basePrice = $firstVariationHasOffer ? $firstVariationOfferPrice : $firstVariationPrice;
                }
               
                 $itemImage = $item->image ? Storage::disk('s3')->url($item->image) : asset('adminAssests/img/food/food-1.png');
            @endphp

            <div>

                <h5 class="mb-4 d-flex justify-content-between">
                    Total
                    <span id="item-details-total">
                        &#8377; {{ number_format($basePrice, 2) }}
                    </span>
                </h5>

                <div class="d-flex align-items-center gap-3">

                    @if ($variations->isEmpty())
                        <div class="quantity-control d-flex align-items-center">

                            <button type="button" class="btn btn-light minus-btn">
                                <i class="icon-minus"></i>
                            </button>

                            <input type="text"
                                   class="form-control text-center quantity-input"
                                   value="1"
                                   style="width:50px">

                            <button type="button" class="btn btn-light add-btn">
                                <i class="icon-plus"></i>
                            </button>

                        </div>
                    @endif

                    <a href="#"
                       class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 js-add-to-cart"
                       data-item-id="{{ $item->id }}"
                       data-item-name="{{ $item->item_name }}"
                       data-item-price="{{ $basePrice }}"
                       data-item-offer-price="{{ $itemOfferPrice }}"
                       data-item-image="{{ $itemImage }}"
                       data-base-price="{{ $basePrice }}" style="margin-left: 50px;">

                        <i class="icon-shopping-bag"></i>
                        Add to Cart

                    </a>

                </div>

            </div>

        </div>
    </div>
</div>
