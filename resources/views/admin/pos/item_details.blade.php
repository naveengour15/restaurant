<div class="row g-4">
    <!-- Item Image -->
    <div class="col-lg-6">
        <div class="items-img p-3 border rounded bg-light text-center">
            <img src="{{ $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png') }}"
                 alt="food"
                 class="img-fluid img-1">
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
                    <div class="size-tab d-flex align-items-center border rounded p-2 gap-3"
                         data-price="{{ $variation->price ?? 0 }}"
                         data-variation-id="{{ $variation->id }}"
                         data-size="{{ $variation->size }}">

                        <div class="fw-medium" style="min-width:60px">
                            {{ $variation->size }}
                        </div>

                        <div class="fw-medium text-primary">
                            ₹ {{ number_format($variation->price ?? 0, 2) }}
                        </div>

                        <div class="ms-auto quantity-control d-flex align-items-center gap-1">

                            <button type="button"
                                class="btn btn-sm btn-light js-size-minus"
                                data-variation-id="{{ $variation->id }}">
                                -
                            </button>

                            <input type="text"
                                class="form-control form-control-sm text-center size-qty"
                                value="0"
                                style="width:45px"
                                data-variation-id="{{ $variation->id }}"
                                data-price="{{ $variation->price ?? 0 }}">

                            <button type="button"
                                class="btn btn-sm btn-light js-size-plus"
                                data-variation-id="{{ $variation->id }}">
                                +
                            </button>

                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
            @endif


            <!-- Addons -->
            @if ($addons->isNotEmpty())
            <div class="mb-4 pb-4 border-bottom">

                <h6 class="fw-semibold mb-3">Add-ons & Upgrades</h6>

                <div class="upgrade-slider">

                    @foreach ($addons as $addon)
                    <div class="slider-item">

                        <div class="d-flex align-items-center gap-2 border rounded p-2 addon-item">

                            <div class="avatar rounded-circle border overflow-hidden">
                                <img src="{{ $addon->image ? asset('addons/' . $addon->image) : asset('adminAssests/imgfood/food-1.png') }}"
                                     alt="food"
                                     class="img-fluid">
                            </div>

                            <div>
                                <p class="fw-medium mb-0">{{ $addon->name }}</p>
                                <small class="text-primary">
                                    ₹ {{ number_format($addon->price ?? 0, 2) }}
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
                                    data-price="{{ $addon->price ?? 0 }}"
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
                $basePrice = $item->net_price ?? $item->price ?? 0;
                $itemImage = $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png');
            @endphp

            <div>

                <h5 class="mb-4 d-flex justify-content-between">
                    Total
                    <span id="item-details-total">
                        ₹ {{ number_format($basePrice, 2) }}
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
                       data-item-image="{{ $itemImage }}"
                       data-base-price="{{ $basePrice }}">

                        <i class="icon-shopping-bag"></i>
                        Add to Cart

                    </a>

                </div>

            </div>

        </div>
    </div>
</div>