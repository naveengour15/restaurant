@extends('admin.layouts.app')
@section('content')
    <div class="page-wrapper">

        <!-- Start Content -->
        <div class="content">
            @if (session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mb-3">{{ session('error') }}</div>
            @endif
            <div id="itemPageSuccess" class="alert alert-success mb-3 d-none"></div>
            <div id="itemDeleteSuccess" class="alert alert-success mb-3 d-none"></div>

            <!-- Page Header -->
            <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Items<a href="{{ route('admin.items.index') }}"
                            class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a>
                    </h3>
                </div>
                <div class="gap-2 d-flex align-items-center flex-wrap">
                    {{-- <div class="input-group input-group-flat w-auto">
                        <input type="text" id="itemSearchInput" class="form-control" placeholder="Search">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div> --}}
                    <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal"
                        data-bs-target="#add_item"><i class="icon-circle-plus me-1"></i>Add New</a>
                </div>
            </div>
            <!-- End Page Header -->
            


  <!-- table start -->
                    <div class="table-responsive table-nowrap">
                            <table class="table mb-0 border datatable">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Item Name</th>
                                        {{-- <th>Price</th> --}}
                                        <th>Category</th>
                                        <th>Sub Category</th>
                                        <th>Food Type</th>
                                        <th>Variations</th>
                                        <th>Addons</th>
                                        {{-- <th>Tax</th> --}}
                                        <th>Cooking Time</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                              @forelse ($items as $item)
                                        <tr>
                                        <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm avatar-rounded flex-shrink-0 me-2">
                                            @if ($item->image)
                                                <img src="{{ Storage::disk('s3')->url($item->image) }}" alt="item"
                                            class="img-fluid mb-3 w-100 rounded">
                                            @else
                                                <img src="{{ asset('adminAssests/img/items/food-01.jpg') }}" alt="item"
                                                    class="img-fluid mb-3 w-100 rounded">
                                            @endif
                                            </div>
                                        </div>
                                        </td>
                                        <td>{{ $item->item_name }}</td>
                                        {{-- <td>
                                        @php
                                            $firstVariation = $item->variations->first() ?? null;
                                            $displayPrice = $item->price;
                                            if ($firstVariation) {
                                                $displayPrice = ($firstVariation->offer_price > 0)
                                                    ? $firstVariation->offer_price
                                                    : $firstVariation->price;
                                            }
                                        @endphp
                                            &#8377; {{ $displayPrice }}</td> --}}
                                        <td>{{$item->category_name}}</td>
                                        <td>{{$item->sub_category_name}}</td>
                                        <td>
                                            <span class="d-flex align-items-center">
                                            <i class="icon-square-dot {{ ($item->food_type ?? 'Veg') === 'Non-Veg' ? 'text-danger' : 'text-success' }} me-1"></i>{{ $item->food_type ?? 'Veg' }}
                                        </span>
                                        </td>
                                         <th> 
                                            @php
                                                $variationsDetails = $item->variations;
                                            @endphp

                                            @foreach($variationsDetails as $variations)
                                                <p style="margin-bottom: 2px;">
                                                     {{ $variations->size }}:-  <del style="color:#a2a2a2; margin-right: 5px;">₹{{ $variations->price }}</del>  ₹{{ $variations->offer_price }}
                                                </p>
                                            @endforeach
                                        </th>
                                        <th> 
                                            @php
                                                $addonsdetails = $item->addons;
                                            @endphp

                                            @foreach($item->addons as $value)
                                                <p  style="margin-bottom: 2px;">
                                                    {{ $value->name }} :-  <del style="color:#a2a2a2; margin-right: 5px;"> ₹{{ $value->price }}</del>   Offer Price: ₹{{ $value->offer_price }}
                                                </p>
                                            @endforeach
                                            
                                        </th>
                                        <td>{{$item->cooking_time}} Min</td>
                                      
                                        <td>
                                            <form action="{{ route('admin.items.status.update', $item->id) }}" method="POST">
                                                @csrf
                                        
                                                <div class="form-check form-switch">
                                                    <input 
                                                        class="form-check-input" 
                                                        type="checkbox" 
                                                        {{ $item->status == 'Active' ? 'checked' : '' }}
                                                        onchange="this.form.submit()"
                                                    >
                                        
                                                    <label class="form-check-label 
                                                        {{ $item->status == 'Active' ? 'text-success' : 'text-danger' }}">
                                                        
                                                        {{ $item->status }}
                                                    </label>
                                                </div>
                                            </form>
                                        </td>
                                   
                                        <td>
                                        <a href="#" class="dropdown-item js-view-item btn btn-icon btn-sm btn-white rounded-circle me-2 "
                                                data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                data-bs-target="#items_details"><i class="icon-eye"></i></a>
                                        <a href="#" class="dropdown-item js-edit-item btn btn-icon btn-sm btn-white rounded-circle me-2"
                                                data-id="{{ $item->id }}" data-name="{{ $item->item_name }}"
                                                data-price="{{ $item->price }}" data-net="{{ $item->offer_price }}"
                                                data-category="{{ $item->category_id }}" data-sub-category="{{ $item->sub_category_id }}" data-status="{{ $item->status }}"
                                                data-food-type="{{ $item->food_type }}"
                                                data-image="{{ $item->image ? asset($item->image) : asset('assets/img/items/food-01.jpg') }}"
                                                data-description="{{ $item->description }}" data-bs-toggle="modal"
                                                data-bs-target="#edit_item"><i class="icon-pencil-line"></i></a>
                                       <a href="#" class="dropdown-item js-delete-item btn btn-icon btn-sm btn-white rounded-circle me-2"
                                                data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                data-bs-target="#delete_item"><i class="icon-trash-2 text-danger"></i></a>
                                       
                                        {{-- <a href="#"
                                                class="dropdown-item js-hide-item {{ ($item->status ?? 'Active') === 'InActive' ? 'd-none' : '' }}"
                                                data-id="{{ $item->id }}" data-status="{{ $item->status }}"
                                                data-bs-toggle="modal" data-bs-target="#hide_item"><i
                                                    class="icon-eye-off me-2"></i>Hide Item</a>
                                       <a href="#"
                                                class="dropdown-item js-show-item {{ ($item->status ?? 'Active') === 'InActive' ? '' : 'd-none' }}"
                                                data-id="{{ $item->id }}" data-status="{{ $item->status }}"
                                                data-bs-toggle="modal" data-bs-target="#show_item"><i
                                                    class="icon-eye me-2"></i>Show Item</a> --}}
                                        </td>
                                        </tr>
                                @empty
                                <tr>
                                            <td colspan="10" class="text-center">No items found.</td>
                                        </tr>
                
                @endforelse             
                                    
                                   
                                </tbody>
                            </table>
                        </div>
                        <!-- table end -->

            <!-- Row start -->
            {{-- <div class="row" id="itemsGrid">
                @forelse ($items as $item)
                    <div
                        class="col-lg-3 col-md-4 col-sm-6 {{ ($item->status ?? 'Active') === 'InActive' ? 'opacity-50' : '' }}">
                        <div class="card">
                            <div class="card-body">
                                <div class="food-items">
                                    <a href="#" class="js-view-item" data-id="{{ $item->id }}"
                                        data-bs-toggle="modal" data-bs-target="#items_details">
                                        @if ($item->image)
                                           
                                            <img src="{{ Storage::disk('s3')->url($item->image) }}" alt="item"
                                                class="img-fluid mb-3 w-100 rounded">
                                        @else
                                            <img src="{{ asset('adminAssests/img/items/food-01.jpg') }}" alt="item"
                                                class="img-fluid mb-3 w-100 rounded">
                                        @endif
                                    </a>
                                    <a class="food-items-menu" href="#" data-bs-toggle="dropdown">
                                        <i class="icon-ellipsis-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-split">
                                        <li><a href="#" class="dropdown-item js-view-item"
                                                data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                data-bs-target="#items_details"><i class="icon-eye me-2"></i>View
                                                Details</a></li>
                                        <li><a href="#" class="dropdown-item js-edit-item"
                                                data-id="{{ $item->id }}" data-name="{{ $item->item_name }}"
                                                data-price="{{ $item->price }}" data-net="{{ $item->offer_price }}"
                                                data-category="{{ $item->category_id }}" data-sub-category="{{ $item->sub_category_id }}" data-status="{{ $item->status }}"
                                                data-food-type="{{ $item->food_type }}"
                                                data-image="{{ $item->image ? asset($item->image) : asset('assets/img/items/food-01.jpg') }}"
                                                data-description="{{ $item->description }}" data-bs-toggle="modal"
                                                data-bs-target="#edit_item"><i class="icon-pencil-line me-2"></i>Edit
                                                Item</a></li>
                                        <li><a href="#" class="dropdown-item js-delete-item"
                                                data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                data-bs-target="#delete_item"><i class="icon-trash-2 me-2"></i>Delete</a>
                                        </li>
                                        <li><a href="#"
                                                class="dropdown-item js-hide-item {{ ($item->status ?? 'Active') === 'InActive' ? 'd-none' : '' }}"
                                                data-id="{{ $item->id }}" data-status="{{ $item->status }}"
                                                data-bs-toggle="modal" data-bs-target="#hide_item"><i
                                                    class="icon-eye-off me-2"></i>Hide Item</a></li>
                                        <li><a href="#"
                                                class="dropdown-item js-show-item {{ ($item->status ?? 'Active') === 'InActive' ? '' : 'd-none' }}"
                                                data-id="{{ $item->id }}" data-status="{{ $item->status }}"
                                                data-bs-toggle="modal" data-bs-target="#show_item"><i
                                                    class="icon-eye me-2"></i>Show Item</a></li>
                                    </ul>
                                </div>
                                <h6 class="fs-14 fw-semibold">{{ $item->item_name }}</h6>
                                <div class="d-flex align-items-center justify-content-between">
                                    @php
                                        $firstVariation = $item->variations->first() ?? null;
                                        $displayPrice = $item->price;
                                        if ($firstVariation) {
                                            $displayPrice = ($firstVariation->offer_price > 0)
                                                ? $firstVariation->offer_price
                                                : $firstVariation->price;
                                        }
                                    @endphp
                                    <p class="mb-0">&#8377; {{ $displayPrice }}</p>
                                    <div>
                                        <span class="d-flex align-items-center">
                                            <i
                                                class="icon-square-dot {{ ($item->food_type ?? 'Veg') === 'Non-Veg' ? 'text-danger' : 'text-success' }} me-1"></i>{{ $item->food_type ?? 'Veg' }}
                                        </span>
                                        <?php /* <span class="badge ms-2 {{ ($item->status ?? 'Active') === 'Active' ? 'badge-soft-success' : 'badge-soft-danger' }}" data-item-status>
                                                {{ $item->status ?? 'Active' }}
                                            </span> */
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border">No items found.</div>
                    </div>
                @endforelse
            </div> --}}

            <!-- Items Details -->
            <div class="modal fade" id="items_details">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header p-4 pb-0 border-0 mb-3">
                            <div class="border-bottom d-flex align-items-center justify-content-between flex-fill pb-3">
                                <h4 class="modal-title">Item Details</h4>
                                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"
                                    aria-label="Close"><i class="icon-x"></i></button>
                            </div>
                        </div>
                        <div class="modal-body p-4 pt-1">
                            <div class="row row-gap-3">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="bg-light p-3 rounded">
                                        <img id="itemDetailsImage" src="{{ asset('adminAssests/img/items/food-01.jpg') }}" alt="item" class="img-fluid w-100">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-3">
                                        <h5 id="itemDetailsName">-</h5>
                                        <p id="itemDetailsDescription" class="mb-0">-</p>
                                    </div>
                                    <div class="mb-3 pb-3 border-bottom size-tabs">
                                        <h6>Sizes</h6>
                                        <div class="d-flex flex-wrap gap-3" id="itemDetailsSizes">
                                            <span class="text-muted">No sizes</span>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-3">Add-ons & Upgrades</h6>
                                        <div class="row row-gap-md-4 row-gap-sm-3" id="itemDetailsAddons">
                                            <div class="col-12 text-muted">No add-ons</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Items Details End -->

            <!-- Add Item -->
            <div class="modal fade" id="add_item">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4">
                            <div class="d-flex align-items-center justify-content-between flex-fill pb-3 border-bottom">
                                <h4 class="modal-title">Add Item</h4>
                                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"
                                    aria-label="Close"><i class="icon-x"></i></button>
                            </div>
                        </div>
                        <form id="itemCreateForm" action="{{ route('admin.items.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div id="itemCreateError" class="alert alert-danger d-none"></div>
                            <div id="itemCreateSuccess" class="alert alert-success d-none"></div>
                            <div class="modal-body p-4 pt-1">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                            <div class="avatar avatar-3xl border bg-light overflow-hidden">
                                                <img id="itemImagePreview" src="" alt="item"
                                                    class="img-fluid d-none">
                                                <i id="itemImageIcon" class="icon-images fs-28 text-dark"></i>
                                            </div>
                                            <div>
                                                <label class="form-label">Item Image<span class="text-danger">
                                                        *</span></label>
                                                <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                                <div class="d-flex align-items-center">
                                                    <div
                                                        class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                                        <input type="file" id="itemImageInput" name="image"
                                                            accept="image/*"
                                                            class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0"
                                                            onchange="window.previewItemImage(this)">
                                                        <i class="icon-upload"></i>
                                                    </div>
                                                    <button type="button" id="itemImageRemove"
                                                        class="btn btn-icon btn-sm btn-white rounded-circle text-danger"
                                                        onclick="window.removeItemImage()" disabled>
                                                        <i class="icon-trash-2"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                         </div>
                                         <div>
                                             <label class="form-label">chief</label>
                                            
                                            <select name="chief_special" class="form-control">
                                                <option value="inactive" selected>Inactive</option>
                                                <option value="active">Active</option>
                                            </select>
                                             <label class="form-label">TODAY Special</label>
                                            <select name="today_special" class="form-control">
                                                <option value="inactive" selected>Inactive</option>
                                                <option value="active">Active</option>
                                            </select>
                                         <label class="form-label">UPCOMING</label>
                                            <select name="upcomeing" class="form-control">
                                                <option value="inactive" selected>Inactive</option>
                                                <option value="active">Active</option>
                                            </select>
                                        </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label">Item Name<span class="text-danger"> *</span></label>
                                            <input type="text" name="item_name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label">Description<span class="text-danger">
                                                    *</span></label>
                                            <textarea name="description" rows="4" class="form-control mb-2"></textarea>
                                            <span>Add Minimum 200 Characters</span>
                                        </div>
                                    </div>
                                    {{-- <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Price<span class="text-danger"> *</span></label>
                                            <input type="number" step="0.01" name="price" class="form-control"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Offer Price<span class="text-danger">
                                                    *</span></label>
                                            <input type="number" step="0.01" name="offer_price" class="form-control"
                                                required>
                                        </div>
                                    </div> --}}
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Cooking Time (In Min)<span class="text-danger">*</span>
                                            </label>
                                            <input type="number" id="cooking_time" name="cooking_time"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Category<span class="text-danger"> *</span></label>
                                            <select id="itemCreateCategory" name="category_id" class="select" required>
                                                <option value="">Select</option>
                                                @foreach ($data['categories'] as $category)
                                                    <option value="{{ $category->id }}">{{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Sub Category</span></label>
                                            <select id="itemCreateSubCategory" name="sub_category_id" class="select" disabled>
                                                <option value="">Select Category First</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Food Type<span class="text-danger"> *</span></label>
                                            <select name="food_type" class="select" required>
                                                <option value="">Select</option>
                                                <option value="Veg">Veg</option>
                                                <option value="Non-Veg">Non-Veg</option>
                                                <option value="Jain">Jain</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tax</label>
                                            <select name="tax_id" class="select">
                                                <option value="">Select</option>
                                                @foreach ($data['gstTaxes'] as $gstTax)
                                                    <option value="{{ $gstTax->id }}">{{ $gstTax->name }}
                                                        ({{ $gstTax->percentage }}%)</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-card-one accordion mb-3" id="accordionExample">
                                    <div class="accordion-item pb-3">
                                        <div class="accordion-header" id="headingOne">
                                            <div class="accordion-button p-3 pb-0" data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne" aria-controls="collapseOne">
                                                <div
                                                    class="addproduct-icon d-flex align-items-center justify-content-between w-100">
                                                    <div class="d-flex align-items-center">
                                                        <h5 class="mb-0"><span>Variations</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="collapseOne" class="accordion-collapse collapse show"
                                            aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                            <div class="accordion-body border-0 pb-0">
                                                <div class="row variation-row">
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Size<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="text" name="variations[0][size]"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" step="0.01"
                                                                name="variations[0][price]" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Offer Price<span
                                                                    class="text-danger"> *</span></label>
                                                            <input type="number" step="0.01"
                                                                name="variations[0][offer_price]" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 col-lg-3 d-flex align-items-center justify-content-end mt-4">
                                                        <span
                                                            class="btn btn-icon btn-sm btn-white rounded-circle deleteRowBtn">
                                                            <i class="icon-trash-2 text-danger"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div id="group1" class="rowsContainer"></div>
                                                <!-- TEMPLATE for this group -->
                                                <div id="group1-template" class="row d-none rowTemplate">
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Size<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="text" class="form-control"
                                                                data-variation-field="size">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-variation-field="price">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Offer Price<span
                                                                    class="text-danger"> *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-variation-field="offer_price">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 col-lg-3 d-flex align-items-center justify-content-end mt-4">
                                                        <span
                                                            class="btn btn-icon btn-sm btn-white rounded-circle deleteRowBtn">
                                                            <i class="icon-trash-2 text-danger"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <a href="javascript:void(0);" class="addRowBtn btn btn-light btn-sm"
                                                    data-target="group1">
                                                    <i class="icon-plus"></i>Add
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-card-one accordion mb-3" id="accordionExample2">
                                    <div class="accordion-item pb-3">
                                        <div class="accordion-header" id="heading2">
                                            <div class="accordion-button p-3 pb-0" data-bs-toggle="collapse"
                                                data-bs-target="#collapse2" aria-controls="collapse2">
                                                <div
                                                    class="addproduct-icon d-flex align-items-center justify-content-between w-100">
                                                    <div class="d-flex align-items-center">
                                                        <h5 class="mb-0"><span>Add Ons</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="collapse2" class="accordion-collapse collapse"
                                            aria-labelledby="heading2" data-bs-parent="#accordionExample2">
                                            <div class="accordion-body border-0 pb-0">
                                                <div class="row addon-row">
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Name<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="text" name="addons[0][name]"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" step="0.01" name="addons[0][price]"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Offer Price<span
                                                                    class="text-danger"> *</span></label>
                                                            <input type="number" step="0.01"
                                                                name="addons[0][offer_price]" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 col-lg-3 d-flex align-items-center justify-content-end mt-4">
                                                        <span
                                                            class="btn btn-icon btn-sm btn-white rounded-circle deleteRowBtn">
                                                            <i class="icon-trash-2 text-danger"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div id="group2" class="rowsContainer"></div>
                                                <!-- TEMPLATE for this group -->
                                                <div id="group2-template" class="row d-none rowTemplate">
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Name<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="text" class="form-control"
                                                                data-addon-field="name">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-addon-field="price">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Offer Price<span
                                                                    class="text-danger"> *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-addon-field="offer_price">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 col-lg-3 d-flex align-items-center justify-content-end mt-4">
                                                        <span
                                                            class="btn btn-icon btn-sm btn-white rounded-circle deleteRowBtn">
                                                            <i class="icon-trash-2 text-danger"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <a href="javascript:void(0);" class="addRowBtn btn btn-light btn-sm"
                                                    data-target="group2">
                                                    <i class="icon-plus"></i>Add
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Item</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Add Item End -->

            <!-- Edit Item -->
            <div class="modal fade" id="edit_item">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4">
                            <div class="d-flex align-items-center justify-content-between flex-fill pb-3 border-bottom">
                                <h4 class="modal-title">Edit Item</h4>
                                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"
                                    aria-label="Close"><i class="icon-x"></i></button>
                            </div>
                        </div>
                        <form id="itemEditForm" action="" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4 pt-1">
                                <div id="itemEditError" class="alert alert-danger d-none"></div>
                                <div id="itemEditSuccess" class="alert alert-success d-none"></div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                            <div class="col-md-6">
                                                <div class="avatar avatar-3xl border bg-light mb-3">
                                                    <img id="itemEditImagePreview" src="assets/img/items/food-10.jpg" alt="item" class="img-fluid rounded">
                                                </div>
                                                <div>
                                                    <label class="form-label">Item Image<span class="text-danger">
                                                            *</span></label>
                                                    <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                                    <div class="d-flex align-items-center">
                                                        <div
                                                            class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                                            <input type="file" id="itemEditImageInput" name="image"
                                                                accept="image/*"
                                                                class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0"
                                                                onchange="window.previewEditItemImage(this)">
                                                            <i class="icon-pencil-line"></i>
                                                        </div>
                                                        <button type="button" id="itemEditImageRemove"
                                                            class="btn btn-icon btn-sm btn-white rounded-circle text-danger"
                                                            onclick="window.removeEditItemImage()"><i
                                                                class="icon-trash-2"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="col-lg-4">
                                                    <label class="form-label">Chef Special</label>
                                                    <select id="itemEditChef" name="chief_special" class="form-control">
                                                        <option value="inactive">Inactive</option>
                                                        <option value="active">Active</option>
                                                    </select>
                                                </div>

                                                <div class="col-lg-4">
                                                    <label class="form-label">Today Special</label>
                                                    <select id="itemEditToday" name="today_special" class="form-control">
                                                        <option value="inactive">Inactive</option>
                                                        <option value="active">Active</option>
                                                    </select>
                                                </div>

                                                <div class="col-lg-4">
                                                    <label class="form-label">Upcoming</label>
                                                    <select id="itemEditUpcoming" name="upcomeing" class="form-control">
                                                        <option value="inactive">Inactive</option>
                                                        <option value="active">Active</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label">Item Name<span class="text-danger"> *</span></label>
                                            <input type="text" id="itemEditName" name="item_name"
                                                class="form-control" value="" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label">Description<span class="text-danger">
                                                    *</span></label>
                                            <textarea id="itemEditDescription" name="description" rows="4" class="form-control mb-2"></textarea>
                                            <span>Add Minimum 200 Characters</span>
                                        </div>
                                    </div>
                                    {{-- <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Price<span class="text-danger"> *</span></label>
                                            <input type="number" step="0.01" id="itemEditPrice" name="price"
                                                class="form-control" value="" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Offer Price<span class="text-danger">
                                                    *</span></label>
                                            <input type="number" step="0.01" id="itemEditNetPrice"
                                                name="offer_price" class="form-control" value="" required>
                                        </div>
                                    </div> --}}
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Cooking Time (in Min)<span class="text-danger">*</span>
                                            </label>
                                            <input type="number" id="itemEditCookingTime" name="cooking_time"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Category<span class="text-danger"> *</span></label>
                                            <select id="itemEditCategory" name="category_id" class="select">
                                                <option value="">Select</option>
                                                @foreach ($data['categories'] as $category)
                                                    <option value="{{ $category->id }}">{{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Sub Category</label>
                                            <select name="sub_category_id" id="itemEditSubCategory" class="select" disabled>
                                                <option value="">Select Category First</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Food Type<span class="text-danger"> *</span></label>
                                            <select id="itemEditFoodType" name="food_type" class="select">
                                                <option value="">Select</option>
                                                <option value="Veg">Veg</option>
                                                <option value="Non-Veg">Non-Veg</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tax</label>
                                            <select id="itemEditTax" name="tax_id" class="select">
                                                <option value="">Select</option>
                                                @foreach ($data['gstTaxes'] as $gstTax)
                                                    <option value="{{ $gstTax->id }}">{{ $gstTax->name }}
                                                        ({{ $gstTax->percentage }}%)</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-card-one accordion mb-3" id="accordionExample3">
                                    <div class="accordion-item pb-3">
                                        <div class="accordion-header" id="heading3">
                                            <div class="accordion-button p-3 pb-0" data-bs-toggle="collapse"
                                                data-bs-target="#collapse3" aria-controls="collapse3">
                                                <div
                                                    class="addproduct-icon d-flex align-items-center justify-content-between w-100">
                                                    <div class="d-flex align-items-center">
                                                        <h5 class="mb-0"><span>Variations</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="collapse3" class="accordion-collapse collapse show"
                                            aria-labelledby="heading3" data-bs-parent="#accordionExample3">
                                            <div class="accordion-body border-0 pb-0">
                                                <div id="group3" class="rowsContainer"></div>
                                                <div id="group3-template" class="row d-none rowTemplate">
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Size<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="hidden" class="form-control"
                                                                data-variation-field="id">
                                                            <input type="text" class="form-control"
                                                                data-variation-field="size">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-variation-field="price">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Offer Price<span
                                                                    class="text-danger"> *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-variation-field="offer_price">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 col-lg-3 d-flex align-items-center justify-content-end mt-4">
                                                        <span
                                                            class="btn btn-icon btn-sm btn-white rounded-circle deleteRowBtn">
                                                            <i class="icon-trash-2 text-danger"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <a href="javascript:void(0);" class="addRowBtn btn btn-light btn-sm"
                                                    data-target="group3">
                                                    <i class="icon-plus"></i>Add
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-card-one accordion mb-3" id="accordionExample4">
                                    <div class="accordion-item pb-3">
                                        <div class="accordion-header" id="heading4">
                                            <div class="accordion-button p-3 pb-0 collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse4" aria-controls="collapse4"
                                                aria-expanded="false">
                                                <div
                                                    class="addproduct-icon d-flex align-items-center justify-content-between w-100">
                                                    <div class="d-flex align-items-center">
                                                        <h5 class="mb-0"><span>Add Ons</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="collapse4" class="accordion-collapse collapse"
                                            aria-labelledby="heading4" data-bs-parent="#accordionExample4">
                                            <div class="accordion-body border-0 pb-0">
                                                <div id="group4" class="rowsContainer"></div>
                                                <div id="group4-template" class="row d-none rowTemplate">
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Name<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="hidden" class="form-control"
                                                                data-addon-field="id">
                                                            <input type="text" class="form-control"
                                                                data-addon-field="name">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-addon-field="price">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Offer Price<span
                                                                    class="text-danger"> *</span></label>
                                                            <input type="number" step="0.01" class="form-control"
                                                                data-addon-field="offer_price">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 col-lg-3 d-flex align-items-center justify-content-end mt-4">
                                                        <span
                                                            class="btn btn-icon btn-sm btn-white rounded-circle deleteRowBtn">
                                                            <i class="icon-trash-2 text-danger"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <a href="javascript:void(0);" class="addRowBtn btn btn-light btn-sm"
                                                    data-target="group4">
                                                    <i class="icon-plus"></i>Add
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Item</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Edit Item end -->

            <!-- Start Modal  -->
            <div class="modal fade" id="delete_item">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content">
                        <div class="modal-body text-center p-4">
                            <div class="mb-4">
                                <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                                    <img src="{{ asset('adminAssests/img/icons/trash-icon.svg') }}" alt="trash"
                                        class="img-fluid w-auto h-auto">
                                </span>
                            </div>
                            <h4 class="mb-1">Delete Confirmation</h4>
                            <p class="mb-4">Are you sure you want to delete?</p>
                            <input type="hidden" id="deleteItemId" value="">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                                <button type="button" id="confirmDeleteItem"
                                    class="btn btn-danger w-100">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Start Modal  -->
            <div class="modal fade" id="show_item">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content">
                        <div class="modal-body text-center p-4">
                            <div class="mb-4">
                                <span class="avatar avatar-xxl rounded-circle bg-info-subtle">
                                    <img src="{{ asset('adminAssests/img/icons/hide.svg') }}" alt="trash"
                                        class="img-fluid w-auto h-auto">
                                </span>
                            </div>
                            <h4 class="mb-1">Show Item Confirmation</h4>
                            <p class="mb-4">Are you sure you want to show?</p>
                            <input type="hidden" id="showItemId" value="">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                                <button type="button" id="confirmShowItem" class="btn btn-info w-100">Show</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Modal  -->

            <!-- End Modal  -->

            <!-- Start Modal  -->
            <div class="modal fade" id="hide_item">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content">
                        <div class="modal-body text-center p-4">
                            <div class="mb-4">
                                <span class="avatar avatar-xxl rounded-circle bg-info-subtle">
                                    <img src="{{ asset('adminAssests/img/icons/hide.svg') }}" alt="trash"
                                        class="img-fluid w-auto h-auto">
                                </span>
                            </div>
                            <h4 class="mb-1">Hide Item Confirmation</h4>
                            <p class="mb-4">Are you sure you want to hide?</p>
                            <input type="hidden" id="hideItemId" value="">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                                <button type="button" id="confirmHideItem" class="btn btn-info w-100">Hide</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Modal  -->
        @endsection
        @push('styles')
            <style>
                .is-invalid {
                    border-color: #e53935 !important;
                    box-shadow: 0 0 0 0.12rem rgba(229, 57, 53, 0.15);
                    background-color: #fff5f5;
                }

                .is-invalid+.select2 .select2-selection,
                .is-invalid+.select2-container .select2-selection,
                .select2-container--default .select2-selection.is-invalid {
                    border-color: #e53935 !important;
                    box-shadow: 0 0 0 0.12rem rgba(229, 57, 53, 0.15);
                    background-color: #fff5f5;
                }

                .field-error {
                    color: #e53935;
                }
            </style>
        @endpush
        @push('scripts')
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


            <script>
                // flatpickr("#cooking_time", {
                //     enableTime: true,
                //     noCalendar: true,
                //     dateFormat: "H:i",
                //     time_24hr: true
                // });
                window.previewItemImage = function(input) {
                    var error = document.getElementById('itemCreateError');
                    var previewImg = document.getElementById('itemImagePreview');
                    var previewIcon = document.getElementById('itemImageIcon');
                    var removeBtn = document.getElementById('itemImageRemove');

                    if (!input || !input.files || !input.files[0]) {
                        window.removeItemImage();
                        return;
                    }

                    var file = input.files[0];
                    if (!file.type || !file.type.match(/^image\//)) {
                        window.removeItemImage();
                        if (error) {
                            error.classList.remove('d-none');
                            error.textContent = 'Please select a valid image file.';
                        }
                        return;
                    }

                    var reader = new FileReader();
                    reader.onload = function(evt) {
                        if (previewImg) {
                            previewImg.src = evt.target.result;
                            previewImg.classList.remove('d-none');
                        }
                        if (previewIcon) previewIcon.classList.add('d-none');
                        if (removeBtn) removeBtn.disabled = false;
                    };
                    reader.readAsDataURL(file);
                };

                window.removeItemImage = function() {
                    var fileInput = document.getElementById('itemImageInput');
                    var previewImg = document.getElementById('itemImagePreview');
                    var previewIcon = document.getElementById('itemImageIcon');
                    var removeBtn = document.getElementById('itemImageRemove');

                    if (previewImg) {
                        previewImg.src = '';
                        previewImg.classList.add('d-none');
                    }
                    if (previewIcon) previewIcon.classList.remove('d-none');
                    if (removeBtn) removeBtn.disabled = true;
                    if (fileInput) fileInput.value = '';
                };

                window.previewEditItemImage = function(input) {
                    var previewImg = document.getElementById('itemEditImagePreview');
                    if (!input || !input.files || !input.files[0]) {
                        window.removeEditItemImage();
                        return;
                    }
                    var file = input.files[0];
                    if (!file.type || !file.type.match(/^image\//)) {
                        window.removeEditItemImage();
                        return;
                    }
                    var reader = new FileReader();
                    reader.onload = function(evt) {
                        if (previewImg) previewImg.src = evt.target.result;
                    };
                    reader.readAsDataURL(file);
                };

                window.removeEditItemImage = function() {
                    var fileInput = document.getElementById('itemEditImageInput');
                    var previewImg = document.getElementById('itemEditImagePreview');
                    if (previewImg) previewImg.src = '';
                    if (fileInput) fileInput.value = '';
                };

                function normalizeFieldKey(key) {
                    if (key.indexOf('variations.') === 0 || key.indexOf('addons.') === 0) {
                        var parts = key.split('.');
                        if (parts.length >= 3) {
                            return parts[0] + '[' + parts[1] + '][' + parts[2] + ']';
                        }
                    }
                    return key;
                }

                function autoHideAlert($el) {
                    if (!$el || !$el.length) return;
                    $el.stop(true, true).delay(5000).fadeOut(300, function() {
                        $(this).addClass('d-none').show();
                    });
                }

                function normalizeTextValue(value) {
                    if (value === null || value === undefined) return '';
                    return String(value).trim().toLowerCase();
                }

                function clearRowValidation($row) {
                    $row.find('.is-invalid').removeClass('is-invalid');
                    $row.find('.field-error').remove();
                }

                function setFieldError($field, message) {
                    if (!$field || !$field.length) return;
                    $field.addClass('is-invalid');
                    if ($field.next('.field-error').length === 0) {
                        $field.after('<div class="field-error text-danger small mt-1">' + message + '</div>');
                    }
                }

                function validateUniqueRowField($container, rowSelector, fieldSelector, errorMessage) {
                    var groups = {};
                    var hasError = false;

                    $container.find(rowSelector).each(function() {
                        var $row = $(this);
                        var $field = $row.find(fieldSelector).first();
                        if (!$field.length) return;
                        var raw = $field.val();
                        var key = normalizeTextValue(raw);
                        if (key === '') return;
                        if (!groups[key]) {
                            groups[key] = [];
                        }
                        groups[key].push($field);
                    });

                    Object.keys(groups).forEach(function(key) {
                        if (groups[key].length > 1) {
                            groups[key].forEach(function($field) {
                                setFieldError($field, errorMessage);
                            });
                            hasError = true;
                        }
                    });

                    return !hasError;
                }

                function disableEmptyRowFields($container, rowSelector, fieldSelectors) {
                    var disabled = [];
                    if (!$container || !$container.length) return disabled;
                    $container.find(rowSelector).each(function() {
                        var $row = $(this);
                        var allEmpty = true;
                        fieldSelectors.forEach(function(selector) {
                            var $field = $row.find(selector).first();
                            if (!$field.length) return;
                            var raw = $field.val();
                            var val = raw === null || raw === undefined ? '' : String(raw).trim();
                            if (val !== '') {
                                allEmpty = false;
                            }
                        });
                        if (allEmpty) {
                            $row.find('input, select, textarea').each(function() {
                                if (!this.disabled) {
                                    this.disabled = true;
                                    disabled.push(this);
                                }
                            });
                        }
                    });
                    return disabled;
                }

                function reenableFields(fields) {
                    if (!fields || !fields.length) return;
                    fields.forEach(function(field) {
                        if (field) field.disabled = false;
                    });
                }

                function updateAddItemVariationDeleteButtons() {
                    var container = document.getElementById('collapseOne');
                    if (!container) return;
                    var rows = container.querySelectorAll('.variation-row');
                    var show = rows.length > 1;
                    rows.forEach(function(row) {
                        var btn = row.querySelector('.deleteRowBtn');
                        if (!btn) return;
                        if (show) {
                            btn.classList.remove('d-none');
                        } else {
                            btn.classList.add('d-none');
                        }
                    });
                }

                function updateEditItemVariationDeleteButtons() {
                    var container = document.getElementById('collapse3');
                    if (!container) return;
                    var rows = container.querySelectorAll('.variation-row');
                    var show = rows.length > 1;
                    rows.forEach(function(row) {
                        var btn = row.querySelector('.deleteRowBtn');
                        if (!btn) return;
                        if (show) {
                            btn.classList.remove('d-none');
                        } else {
                            btn.classList.add('d-none');
                        }
                    });
                }

                document.addEventListener('click', function(e) {
                    var btn = e.target.closest('.addRowBtn[data-target="group1"]');
                    if (!btn) return;
                    e.preventDefault();
                    e.stopPropagation();

                    var template = document.getElementById('group1-template');
                    var container = document.getElementById('group1');
                    if (!template || !container) return;

                    var clone = template.cloneNode(true);
                    clone.classList.remove('d-none', 'rowTemplate');
                    clone.removeAttribute('id');

                    var idx = container.querySelectorAll('.variation-row').length + container.querySelectorAll('.row')
                        .length + 1;
                    var sizeInput = clone.querySelector('[data-variation-field="size"]');
                    var priceInput = clone.querySelector('[data-variation-field="price"]');
                    var offerPriceInput = clone.querySelector('[data-variation-field="offer_price"]');
                    if (sizeInput) sizeInput.setAttribute('name', 'variations[' + idx + '][size]');
                    if (priceInput) priceInput.setAttribute('name', 'variations[' + idx + '][price]');
                    if (offerPriceInput) offerPriceInput.setAttribute('name', 'variations[' + idx + '][offer_price]');

                    clone.classList.add('variation-row');
                    container.appendChild(clone);
                    updateAddItemVariationDeleteButtons();
                }, true);

                document.addEventListener('click', function(e) {
                    var btn = e.target.closest('.addRowBtn[data-target="group3"]');
                    if (!btn) return;
                    e.preventDefault();
                    e.stopPropagation();

                    var template = document.getElementById('group3-template');
                    var container = document.getElementById('group3');
                    if (!template || !container) return;

                    var clone = template.cloneNode(true);
                    clone.classList.remove('d-none', 'rowTemplate');
                    clone.removeAttribute('id');

                    var idx = container.querySelectorAll('.variation-row').length + container.querySelectorAll('.row')
                        .length;
                    var idInput = clone.querySelector('[data-variation-field="id"]');
                    var sizeInput = clone.querySelector('[data-variation-field="size"]');
                    var priceInput = clone.querySelector('[data-variation-field="price"]');
                    var offerPriceInput = clone.querySelector('[data-variation-field="offer_price"]');
                    if (idInput) idInput.setAttribute('name', 'variations[' + idx + '][id]');
                    if (sizeInput) sizeInput.setAttribute('name', 'variations[' + idx + '][size]');
                    if (priceInput) priceInput.setAttribute('name', 'variations[' + idx + '][price]');
                    if (offerPriceInput) offerPriceInput.setAttribute('name', 'variations[' + idx + '][offer_price]');

                    clone.classList.add('variation-row');
                    container.appendChild(clone);
                    updateEditItemVariationDeleteButtons();
                }, true);

                document.addEventListener('click', function(e) {
                    var btn = e.target.closest('.addRowBtn[data-target="group2"]');
                    if (!btn) return;
                    e.preventDefault();
                    e.stopPropagation();

                    var template = document.getElementById('group2-template');
                    var container = document.getElementById('group2');
                    if (!template || !container) return;

                    var clone = template.cloneNode(true);
                    clone.classList.remove('d-none', 'rowTemplate');
                    clone.removeAttribute('id');

                    var idx = container.querySelectorAll('.addon-row').length + container.querySelectorAll('.row').length +
                        1;
                    var nameInput = clone.querySelector('[data-addon-field="name"]');
                    var priceInput = clone.querySelector('[data-addon-field="price"]');
                    var offerPriceInput = clone.querySelector('[data-addon-field="offer_price"]');
                    if (nameInput) nameInput.setAttribute('name', 'addons[' + idx + '][name]');
                    if (priceInput) priceInput.setAttribute('name', 'addons[' + idx + '][price]');
                    if (offerPriceInput) offerPriceInput.setAttribute('name', 'addons[' + idx + '][offer_price]');

                    clone.classList.add('addon-row');
                    container.appendChild(clone);
                }, true);

                document.addEventListener('click', function(e) {
                    var btn = e.target.closest('.addRowBtn[data-target="group4"]');
                    if (!btn) return;
                    e.preventDefault();
                    e.stopPropagation();

                    var template = document.getElementById('group4-template');
                    var container = document.getElementById('group4');
                    if (!template || !container) return;

                    var clone = template.cloneNode(true);
                    clone.classList.remove('d-none', 'rowTemplate');
                    clone.removeAttribute('id');

                    var idx = container.querySelectorAll('.addon-row').length + container.querySelectorAll('.row').length;
                    var idInput = clone.querySelector('[data-addon-field="id"]');
                    var nameInput = clone.querySelector('[data-addon-field="name"]');
                    var priceInput = clone.querySelector('[data-addon-field="price"]');
                    var offerPriceInput = clone.querySelector('[data-addon-field="offer_price"]');

                    if (idInput) idInput.setAttribute('name', 'addons[' + idx + '][id]');
                    if (nameInput) nameInput.setAttribute('name', 'addons[' + idx + '][name]');
                    if (priceInput) priceInput.setAttribute('name', 'addons[' + idx + '][price]');
                    if (offerPriceInput) offerPriceInput.setAttribute('name', 'addons[' + idx + '][offer_price]');

                    clone.classList.add('addon-row');
                    container.appendChild(clone);
                }, true);

                document.addEventListener('click', function(e) {
                    var del = e.target.closest('.deleteRowBtn');
                    if (!del) return;
                    var row = del.closest('.row');
                    if (row && (row.classList.contains('variation-row') || row.classList.contains('addon-row'))) {
                        var addVariationContainer = null;
                        var editVariationContainer = null;
                        if (row.classList.contains('variation-row') && row.closest('#collapseOne')) {
                            var container = row.closest('#collapseOne');
                            addVariationContainer = container;
                            if (container && container.querySelectorAll('.variation-row').length <= 1) {
                                e.preventDefault();
                                return;
                            }
                        }
                        if (row.classList.contains('variation-row') && row.closest('#collapse3')) {
                            var containerEdit = row.closest('#collapse3');
                            editVariationContainer = containerEdit;
                            if (containerEdit && containerEdit.querySelectorAll('.variation-row').length <= 1) {
                                e.preventDefault();
                                return;
                            }
                        }
                        e.preventDefault();
                        row.remove();
                        if (addVariationContainer) {
                            updateAddItemVariationDeleteButtons();
                        }
                        if (editVariationContainer) {
                            updateEditItemVariationDeleteButtons();
                        }
                    }
                });

                $(function() {
                    updateAddItemVariationDeleteButtons();
                    updateEditItemVariationDeleteButtons();
                    var $form = $('#itemCreateForm');
                    var $error = $('#itemCreateError');
                    var $success = $('#itemCreateSuccess');
                    var $grid = $('#itemsGrid');
                    var $searchInput = $('#itemSearchInput');
                    var $createCategory = $('#itemCreateCategory');
                    var $createSubCategory = $('#itemCreateSubCategory');
                    var $editCategory = $('#itemEditCategory');
                    var $editSubCategory = $('#itemEditSubCategory');

                    autoHideAlert($('.content > .alert.alert-success, .content > .alert.alert-danger'));

                    function showAjaxMessage(type, message) {
                        var cls = type === 'success' ? 'alert-success' : 'alert-danger';
                        var $box = $('#ajax-message-box');

                        if (!$box.length) {
                            $('body').append(
                                '<div id="ajax-message-box" style="position:fixed;top:20px;right:20px;z-index:2000;min-width:280px;max-width:420px;"></div>'
                            );
                            $box = $('#ajax-message-box');
                        }

                        var $alert = $(
                            '<div class="alert ' + cls + ' alert-dismissible fade show shadow-sm mb-2" role="alert">' +
                            $('<div/>').text(message).html() +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                            '</div>'
                        );

                        $box.html($alert);
                        setTimeout(function() {
                            $alert.alert('close');
                        }, 2500);
                    }

                    function loadCreateSubCategories(categoryId) {
                        if (! $createSubCategory.length) return;

                        if (!categoryId) {
                            $createSubCategory
                                .prop('disabled', true)
                                .html('<option value="">Select Category First</option>');
                            return;
                        }

                        $createSubCategory
                            .prop('disabled', true)
                            .html('<option value="">Loading...</option>');

                        $.ajax({
                            url: '{{ route('admin.items.subCategories') }}',
                            type: 'GET',
                            data: {
                                category_id: categoryId
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json'
                            },
                            success: function(subcategories) {
                                var options = '<option value="">Select</option>';
                                if (Array.isArray(subcategories) && subcategories.length) {
                                    subcategories.forEach(function(subcategory) {
                                        var name = subcategory.sub_category_name || 'Unnamed';
                                        options += '<option value="' + subcategory.id + '">' +
                                            $('<div/>').text(name).html() + '</option>';
                                    });
                                }
                                $createSubCategory.html(options).prop('disabled', false);
                            },
                            error: function() {
                                $createSubCategory
                                    .html('<option value="">Select</option>')
                                    .prop('disabled', false);
                                showAjaxMessage('error', 'Unable to load sub categories.');
                            }
                        });
                    }

                    $createCategory.on('change', function() {
                        loadCreateSubCategories($(this).val());
                    });
                    $('#add_item').on('shown.bs.modal', function() {
                        loadCreateSubCate
                        gories($createCategory.val());
                    });
                    loadCreateSubCategories($createCategory.val());

                    function loadEditSubCategories(categoryId, selectedId) {
                        if (! $editSubCategory.length) return;

                        if (!categoryId) {
                            $editSubCategory
                                .prop('disabled', true)
                                .html('<option value="">Select Category First</option>');
                            return;
                        }

                        $editSubCategory
                            .prop('disabled', true)
                            .html('<option value="">Loading...</option>');

                        $.ajax({
                            url: '{{ route('admin.items.subCategories') }}',
                            type: 'GET',
                            data: {
                                category_id: categoryId
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json'
                            },
                            success: function(subcategories) {
                                var options = '<option value="">Select</option>';
                                if (Array.isArray(subcategories) && subcategories.length) {
                                    subcategories.forEach(function(subcategory) {
                                        var name = subcategory.sub_category_name || 'Unnamed';
                                        options += '<option value="' + subcategory.id + '">' +
                                            $('<div/>').text(name).html() + '</option>';
                                    });
                                }
                                $editSubCategory.html(options).prop('disabled', false);
                                if (selectedId) {
                                    $editSubCategory.val(String(selectedId)).trigger('change');
                                }
                            },
                            error: function() {
                                $editSubCategory
                                    .html('<option value="">Select</option>')
                                    .prop('disabled', false);
                                showAjaxMessage('error', 'Unable to load sub categories.');
                            }
                        });
                    }

                    $editCategory.on('change', function() {
                        loadEditSubCategories($(this).val());
                    });


                    $searchInput.on('input', function() {
                        var q = $(this).val().toLowerCase().trim();
                        $('#itemsGrid .col-lg-3').each(function() {
                            var name = $(this).find('h6.fs-14').text().toLowerCase();
                            $(this).toggle(name.indexOf(q) !== -1);
                        });
                    });

                    $form.on('submit', function(e) {
                        e.preventDefault();
                        $error.addClass('d-none').empty();
                        $success.addClass('d-none').empty();
                        $form.find('.is-invalid').removeClass('is-invalid');
                        $form.find('.field-error').remove();

                        function getFirstVariationPriceFromForm() {
                            var basePrice = 0;
                            var offerPrice = 0;
                            var found = false;
                            $('#collapseOne .variation-row').each(function() {
                                if (found) return;
                                var priceRaw = $(this).find('input[name*="[price]"]').first().val();
                                var offerRaw = $(this).find('input[name*="[offer_price]"]').first().val();
                                var price = parseFloat(priceRaw);
                                var offer = parseFloat(offerRaw);
                                if (!isNaN(price) || !isNaN(offer)) {
                                    basePrice = !isNaN(price) ? price : 0;
                                    offerPrice = !isNaN(offer) ? offer : 0;
                                    found = true;
                                }
                            });

                            return {
                                basePrice: basePrice,
                                offerPrice: offerPrice
                            };
                        }

                        $('#collapseOne .variation-row').each(function() {
                            clearRowValidation($(this));
                        });
                        $('#collapse2 .addon-row').each(function() {
                            clearRowValidation($(this));
                        });

                        var variationsUnique = validateUniqueRowField(
                            $('#collapseOne'),
                            '.variation-row',
                            'input[name*="[size]"]',
                            'Variation size must be unique.'
                        );
                        var addonsUnique = validateUniqueRowField(
                            $('#collapse2'),
                            '.addon-row',
                            'input[name*="[name]"]',
                            'Add-on name must be unique.'
                        );
                        if (!variationsUnique || !addonsUnique) {
                            showAjaxMessage('error', 'Please fix duplicate values before saving.');
                            return;
                        }

                        var disabledAddonFields = disableEmptyRowFields(
                            $('#collapse2'),
                            '.addon-row',
                            ['input[name*="[name]"]', 'input[name*="[price]"]', 'input[name*="[offer_price]"]']
                        );

                        var formData = new FormData(this);
                        reenableFields(disabledAddonFields);

                        $.ajax({
                            url: $form.attr('action'),
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json'
                            },
                            success: function(data) {

                                   var imageUrl = data.image_url 
                                    ? 'https://chaloonline.s3.ap-south-1.amazonaws.com/' + data.image_url 
                                    : 'adminAssests/img/items/food-01.jpg';
                                var formPrices = getFirstVariationPriceFromForm();
                                var displayPrice = data.price;
                                if (data.variations && data.variations.length) {
                                    var firstVariation = data.variations[0] || {};
                                    var offerPrice = parseFloat(firstVariation.offer_price);
                                    var basePrice = parseFloat(firstVariation.price);
                                    if (!isNaN(offerPrice) && offerPrice > 0) {
                                        displayPrice = offerPrice;
                                    } else if (!isNaN(basePrice)) {
                                        displayPrice = basePrice;
                                    }
                                } else {
                                    if (formPrices.offerPrice > 0) {
                                        displayPrice = formPrices.offerPrice;
                                    } else if (formPrices.basePrice > 0) {
                                        displayPrice = formPrices.basePrice;
                                    } else if (isNaN(parseFloat(displayPrice))) {
                                        displayPrice = 0;
                                    }
                                }

                                var cardHtml = '' +
                                    '<div class="col-lg-3 col-md-4 col-sm-6">' +
                                    '  <div class="card">' +
                                    '    <div class="card-body">' +
                                    '      <div class="food-items">' +
                                    '        <a href="#" class="js-view-item" data-id="' + data.id +
                                    '" data-bs-toggle="modal" data-bs-target="#items_details">' +
                                    '          <img src="' + imageUrl +
                                    '" alt="item" class="img-fluid mb-3 w-100 rounded">' +
                                    '        </a>' +
                                    '        <a class="food-items-menu" href="#" data-bs-toggle="dropdown">' +
                                    '          <i class="icon-ellipsis-vertical"></i>' +
                                    '        </a>' +
                                    '        <ul class="dropdown-menu dropdown-menu-split">' +
                                    '          <li><a href="#" class="dropdown-item js-view-item" data-id="' +
                                    data.id +
                                    '" data-bs-toggle="modal" data-bs-target="#items_details"><i class="icon-eye me-2"></i>View Details</a></li>' +
                                    '          <li><a href="#" class="dropdown-item js-edit-item" data-id="' +
                                    data.id + '" data-name="' + data.item_name + '" data-price="' + data
                                    .price + '" data-net="' + data.offer_price +
                                    '" data-category="" data-status="' + data.status +
                                    '" data-food-type="' + (data.food_type || 'Veg') +
                                    '" data-image="' + imageUrl + '" data-description="' + (data
                                        .description || '') +
                                    '" data-bs-toggle="modal" data-bs-target="#edit_item"><i class="icon-pencil-line me-2"></i>Edit Item</a></li>' +
                                    '          <li><a href="#" class="dropdown-item js-delete-item" data-id="' +
                                    data.id +
                                    '" data-bs-toggle="modal" data-bs-target="#delete_item"><i class="icon-trash-2 me-2"></i>Delete</a></li>' +
                                    '          <li><a href="#" class="dropdown-item js-hide-item" data-id="' +
                                    data.id + '" data-status="' + data.status +
                                    '" data-bs-toggle="modal" data-bs-target="#hide_item"><i class="icon-eye-off me-2"></i>Hide Item</a></li>' +
                                    '          <li><a href="#" class="dropdown-item js-show-item d-none" data-id="' +
                                    data.id + '" data-status="' + data.status +
                                    '" data-bs-toggle="modal" data-bs-target="#show_item"><i class="icon-eye me-2"></i>Show Item</a></li>' +
                                    '        </ul>' +
                                    '      </div>' +
                                    '      <h6 class="fs-14 fw-semibold">' + data.item_name + '</h6>' +
                                    '      <div class="d-flex align-items-center justify-content-between">' +
                                    '        <p class="mb-0">&#8377; ' + displayPrice + '</p>' +
                                    '        <div><span class="d-flex align-items-center"><i class="icon-square-dot ' +
                                    ((data.food_type || 'Veg') === 'Non-Veg' ? 'text-danger' :
                                        'text-success') + ' me-1"></i>' + (data.food_type || 'Veg') +
                                    '</span></div>' +
                                    '      </div>' +
                                    '    </div>' +
                                    '  </div>' +
                                    '</div>';

                                if ($grid.find('.alert').length) {
                                    $grid.empty();
                                }
                                $grid.prepend(cardHtml);

                                $form[0].reset();
                                window.removeItemImage();
                                showAjaxMessage('success', 'Item added successfully.');
                                $('#add_item').modal('hide');
                                $('#itemPageSuccess').addClass('d-none').empty();
                            },
                            error: function(xhr) {
                                var message = 'Unable to add item.';
                                if (xhr.responseJSON && xhr.responseJSON.errors) {
                                    var errors = [];
                                    Object.keys(xhr.responseJSON.errors).forEach(function(key) {
                                        errors = errors.concat(xhr.responseJSON.errors[key]);
                                        var normalizedKey = normalizeFieldKey(key);
                                        var $field = $form.find('[name="' + normalizedKey +
                                            '"]');
                                        if ($field.length) {
                                            $field.addClass('is-invalid');
                                            if ($field.next('.field-error').length === 0) {
                                                $field.after(
                                                    '<div class="field-error text-danger small mt-1">' +
                                                    xhr.responseJSON.errors[key][0] +
                                                    '</div>');
                                            }
                                        }
                                    });
                                    message = errors.join('<br>');
                                    var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                                    if (firstKey) {
                                        var key = normalizeFieldKey(firstKey);
                                        $form.find('[name="' + key + '"]').first().focus();
                                    }
                                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                showAjaxMessage('error', message);
                            }
                        });
                    });

                    function getFirstVariationPriceFromEditForm() {
                        var basePrice = 0;
                        var offerPrice = 0;
                        var found = false;
                        $('#collapse3 .variation-row').each(function() {
                            if (found) return;
                            var priceRaw = $(this).find('input[name*="[price]"]').first().val();
                            var offerRaw = $(this).find('input[name*="[offer_price]"]').first().val();
                            var price = parseFloat(priceRaw);
                            var offer = parseFloat(offerRaw);
                            if (!isNaN(price) || !isNaN(offer)) {
                                basePrice = !isNaN(price) ? price : 0;
                                offerPrice = !isNaN(offer) ? offer : 0;
                                found = true;
                            }
                        });

                        return {
                            basePrice: basePrice,
                            offerPrice: offerPrice
                        };
                    }

                    $(document).on('click', '.js-edit-item', function(e) {
                        e.preventDefault();
                        var $btn = $(this);
                        var id = $btn.data('id');
                        $('#itemEditForm').attr('action',
                            '{{ route('admin.items.update', ['item' => 'ITEM_ID']) }}'.replace('ITEM_ID', id));
                        $('#itemEditImageInput').val('');

                        $.ajax({
                            url: '{{ route('admin.items.show', ['item' => 'ITEM_ID']) }}'.replace(
                                'ITEM_ID', id),
                            type: 'GET',
                            headers: {
                                'Accept': 'application/json'
                            },
                            success: function(data) {
                                //   var imageUrl = data.image_url 
                                //     ? 'https://chaloonline.s3.ap-south-1.amazonaws.com/' + data.image_url 
                                //     : 'adminAssests/img/items/food-01.jpg';
                                location.reload();
                                var displayPrice = data.price;
                                if (data.variations && data.variations.length) {
                                    var firstVariation = data.variations[0] || {};
                                    var offerPrice = parseFloat(firstVariation.offer_price);
                                    var basePrice = parseFloat(firstVariation.price);
                                    if (!isNaN(offerPrice) && offerPrice > 0) {
                                        displayPrice = offerPrice;
                                    } else if (!isNaN(basePrice)) {
                                        displayPrice = basePrice;
                                    }
                                }
                                $('#itemEditName').val(data.item_name || '');
                                $('#itemEditDescription').val(data.description || '');
                            
                                $('#itemEditPrice').val(data.price || 0);
                                $('#itemEditNetPrice').val(data.offer_price || 0);
                                $('#itemEditCookingTime').val(data.cooking_time || 0);
                                $('#itemEditCategory').val(data.category_id).trigger('change');
                                loadEditSubCategories(data.category_id, data.sub_category_id);
                                $('#itemEditFoodType').val(data.food_type || 'Veg').trigger('change');
                                $('#itemEditImagePreview').attr('src', data.image_url || '');

                                var $group = $('#group3');
                                $group.empty();
                                var variations = data.variations || [];
                                if (variations.length === 0) {
                                    variations.push({
                                        id: '',
                                        size: '',
                                        price: '',
                                        offer_price: ''
                                    });
                                }
                                variations.forEach(function(v, idx) {
                                    var $tpl = $('#group3-template').clone();
                                    $tpl.removeClass('d-none rowTemplate').removeAttr('id');
                                    $tpl.find('[data-variation-field=\"id\"]').attr('name',
                                        'variations[' + idx + '][id]').val(v.id || '');
                                    $tpl.find('[data-variation-field=\"size\"]').attr('name',
                                        'variations[' + idx + '][size]').val(v.size || '');
                                    $tpl.find('[data-variation-field=\"price\"]').attr('name',
                                        'variations[' + idx + '][price]').val(v.price || '');
                                    $tpl.find('[data-variation-field=\"offer_price\"]').attr(
                                        'name', 'variations[' + idx + '][offer_price]').val(
                                        v.offer_price || '');
                                    $tpl.addClass('variation-row');
                                    $group.append($tpl);
                                });
                                updateEditItemVariationDeleteButtons();

                                var $addonGroup = $('#group4');
                                $addonGroup.empty();
                                var addons = data.addons || [];
                                if (addons.length === 0) {
                                    addons.push({
                                        id: '',
                                        name: '',
                                        price: '',
                                        offer_price: ''
                                    });
                                }
                                addons.forEach(function(a, idx) {
                                    var $tpl = $('#group4-template').clone();
                                    $tpl.removeClass('d-none rowTemplate').removeAttr('id');
                                    $tpl.find('[data-addon-field=\"id\"]').attr('name',
                                        'addons[' + idx + '][id]').val(a.id || '');
                                    $tpl.find('[data-addon-field=\"name\"]').attr('name',
                                        'addons[' + idx + '][name]').val(a.name || '');
                                    $tpl.find('[data-addon-field=\"price\"]').attr('name',
                                        'addons[' + idx + '][price]').val(a.price || '');
                                    $tpl.find('[data-addon-field=\"offer_price\"]').attr('name',
                                        'addons[' + idx + '][offer_price]').val(a
                                        .offer_price || '');
                                    $tpl.addClass('addon-row');
                                    $addonGroup.append($tpl);
                                });

                                var hasAddonValues = (data.addons || []).some(function(a) {
                                    return a && (a.id || a.name || a.price || a.offer_price);
                                });
                                if (hasAddonValues) {
                                    $('#collapse4').collapse('show');
                                } else {
                                    $('#collapse4').collapse('hide');
                                }
                            }
                        });
                    });

                    $(document).on('click', '.js-view-item', function(e) {
                        e.preventDefault();
                        var id = $(this).data('id');
                        if (!id) return;

                        $.ajax({
                            url: '{{ route('admin.items.show', ['item' => 'ITEM_ID']) }}'.replace(
                                'ITEM_ID', id),
                            type: 'GET',
                            headers: {
                                'Accept': 'application/json'
                            },
                            success: function(data) {
                                //    var imageUrl = data.image_url 
                                //     ? 'https://chaloonline.s3.ap-south-1.amazonaws.com/' + data.image_url 
                                //     : 'adminAssests/img/items/food-01.jpg';
                                var displayPrice = data.price;
                                if (data.variations && data.variations.length) {
                                    var firstVariation = data.variations[0] || {};
                                    var offerPrice = parseFloat(firstVariation.offer_price);
                                    var basePrice = parseFloat(firstVariation.price);
                                    if (!isNaN(offerPrice) && offerPrice > 0) {
                                        displayPrice = offerPrice;
                                    } else if (!isNaN(basePrice)) {
                                        displayPrice = basePrice;
                                    }
                                }
                                $('#itemDetailsImage').attr('src', data.image_url ||
                                    '{{ asset('adminAssests/img/items/food-01.jpg') }}');
                                $('#itemDetailsName').text(data.item_name || '-');
                                $('#itemDetailsDescription').text(data.description || '-');

                                var $sizes = $('#itemDetailsSizes');
                                $sizes.empty();
                                var variations = data.variations || [];
                                if (variations.length === 0) {
                                    $sizes.append('<span class="text-muted">No sizes</span>');
                                } else {
                                    variations.forEach(function(v) {
                                        var sizeLabel = v.size || '-';
                                        var price = v.price !== null && v.price !== undefined ?
                                            parseFloat(v.price) : 0;
                                        var offerPrice = v.offer_price !== null && v
                                            .offer_price !== undefined ? parseFloat(v
                                                .offer_price) : 0;

                                        var priceHtml = '';

                                        if (offerPrice > 0) {
                                            priceHtml =
                                                '<span class="fs-12 text-muted text-decoration-line-through me-2">&#8377; ' +
                                                price + '</span>' +
                                                '<span class="fs-12 fw-semibold text-muted">&#8377; ' +
                                                offerPrice + '</span>';
                                        } else {
                                            priceHtml =
                                                '<span class="fs-12 text-muted">&#8377; ' +
                                                price + '</span>';
                                        }

                                        $sizes.append(
                                            '<div class="size-tab p-2">' +
                                            '<h6 class="fs-13 mb-1 fw-medium">' +
                                            sizeLabel + '</h6>' +
                                            '<div class="d-flex align-items-center">' +
                                            priceHtml + '</div>' +
                                            '</div>'
                                        );
                                    });
                                }

                                var $addons = $('#itemDetailsAddons');
                                $addons.empty();
                                var addons = data.addons || [];
                                if (addons.length === 0) {
                                    $addons.append('<div class="col-12 text-muted">No add-ons</div>');
                                } else {
                                    addons.forEach(function(a) {
                                        var name = a.name || '-';
                                        var price = a.price !== null && a.price !== undefined ?
                                            parseFloat(a.price) : 0;
                                        var offerPrice = a.offer_price !== null && a
                                            .offer_price !== undefined ? parseFloat(a
                                                .offer_price) : 0;

                                        var priceHtml = '';

                                        if (offerPrice > 0) {
                                            priceHtml =
                                                '<span class="fs-12 text-muted text-decoration-line-through me-2">&#8377; ' +
                                                price + '</span>' +
                                                '<span class="fs-12 fw-semibold text-muted">&#8377; ' +
                                                offerPrice + '</span>';
                                        } else {
                                            priceHtml =
                                                '<span class="fs-12 text-muted">&#8377; ' +
                                                price + '</span>';
                                        }

                                        $addons.append(
                                            '<div class="col-lg-6">' +
                                            '<div class="items-card p-2">' +
                                            '<h6 class="fs-13 fw-medium mb-1">' + name +
                                            '</h6>' +
                                            '<div class="d-flex align-items-center">' +
                                            priceHtml + '</div>' +
                                            '</div>' +
                                            '</div>'
                                        );
                                    });
                                }
                            },
                            error: function() {
                                showAjaxMessage('error', 'Unable to load item details.');
                            }
                        });
                    });

                    $('#itemEditForm').on('submit', function(e) {
                        e.preventDefault();
                        var $editForm = $(this);
                        $('#itemEditError').addClass('d-none').empty();
                        $('#itemEditSuccess').addClass('d-none').empty();
                        $editForm.find('.is-invalid').removeClass('is-invalid');
                        $editForm.find('.field-error').remove();

                        $('#collapse3 .variation-row').each(function() {
                            clearRowValidation($(this));
                        });
                        $('#collapse4 .addon-row').each(function() {
                            clearRowValidation($(this));
                        });

                        var editVariationsUnique = validateUniqueRowField(
                            $('#collapse3'),
                            '.variation-row',
                            'input[name*="[size]"]',
                            'Variation size must be unique.'
                        );
                        var editAddonsUnique = validateUniqueRowField(
                            $('#collapse4'),
                            '.addon-row',
                            'input[name*="[name]"]',
                            'Add-on name must be unique.'
                        );
                        if (!editVariationsUnique || !editAddonsUnique) {
                            showAjaxMessage('error', 'Please fix duplicate values before saving.');
                            return;
                        }

                        var disabledEditAddonFields = disableEmptyRowFields(
                            $('#collapse4'),
                            '.addon-row',
                            ['input[name*="[name]"]', 'input[name*="[price]"]', 'input[name*="[offer_price]"]']
                        );

                        var formData = new FormData(this);
                   

                        reenableFields(disabledEditAddonFields);

                        $.ajax({
                            url: $editForm.attr('action'),
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json'
                            },
                            success: function(data) {
                                    var imageUrl = data.image_url 
                                    ? 'https://chaloonline.s3.ap-south-1.amazonaws.com/' + data.image_url 
                                    : 'adminAssests/img/items/food-01.jpg';
                                var formPrices = getFirstVariationPriceFromEditForm();
                                var displayPrice = data.price;
                                if (data.variations && data.variations.length) {
                                    var firstVariation = data.variations[0] || {};
                                    var offerPrice = parseFloat(firstVariation.offer_price);
                                    var basePrice = parseFloat(firstVariation.price);
                                    if (!isNaN(offerPrice) && offerPrice > 0) {
                                        displayPrice = offerPrice;
                                    } else if (!isNaN(basePrice)) {
                                        displayPrice = basePrice;
                                    }
                                } else {
                                    if (formPrices.offerPrice > 0) {
                                        displayPrice = formPrices.offerPrice;
                                    } else if (formPrices.basePrice > 0) {
                                        displayPrice = formPrices.basePrice;
                                    } else if (isNaN(parseFloat(displayPrice))) {
                                        displayPrice = 0;
                                    }
                                }
                                var $editButton = $('.js-edit-item[data-id=\"' + data.id + '\"]');
                                var $row = $editButton.closest('tr');
                                if ($row.length) {
                                    var $cells = $row.find('td');
                                    $cells.eq(0).find('img').first().attr('src', imageUrl);
                                    $cells.eq(1).text(data.item_name);
                                    $cells.eq(2).text('₹ ' + displayPrice);
                                    if (data.category_name) {
                                        $cells.eq(3).text(data.category_name);
                                    }
                                    if (data.sub_category_name) {
                                        $cells.eq(4).text(data.sub_category_name);
                                    }
                                    var foodType = data.food_type || 'Veg';
                                    var $foodCell = $cells.eq(5);
                                    $foodCell.find('.icon-square-dot')
                                        .removeClass('text-success text-danger')
                                        .addClass(foodType === 'Non-Veg' ? 'text-danger' : 'text-success');
                                    var $foodWrap = $foodCell.find('span.d-flex.align-items-center');
                                    if ($foodWrap.length) {
                                        var $foodText = $foodWrap.contents().filter(function() {
                                            return this.nodeType === 3;
                                        }).last();
                                        if ($foodText.length) {
                                            $foodText[0].textContent = ' ' + foodType;
                                        } else {
                                            $foodWrap.append(document.createTextNode(' ' + foodType));
                                        }
                                    }
                                    if (data.cooking_time !== undefined && data.cooking_time !== null) {
                                        $cells.eq(7).text(data.cooking_time + ' Min');
                                    }
                                    if (data.status) {
                                        var $statusBadge = $cells.eq(8).find('.badge');
                                        $statusBadge
                                            .text(data.status)
                                            .removeClass('badge-soft-success badge-soft-danger')
                                            .addClass(data.status === 'Active' ? 'badge-soft-success' :
                                                'badge-soft-danger');
                                    }
                                } else {
                                    var $card = $grid.find('.js-edit-item[data-id=\"' + data.id + '\"]')
                                        .closest('.col-lg-3');
                                    if ($card.length) {
                                        $card.find('img.img-fluid').first().attr('src', imageUrl);
                                        $card.find('h6.fs-14').text(data.item_name);
                                        $card.find('p.mb-0').text('₹ ' + displayPrice);
                                        $card.find('.icon-square-dot')
                                            .removeClass('text-success text-danger')
                                            .addClass((data.food_type || 'Veg') === 'Non-Veg' ? 'text-danger' :
                                                'text-success');
                                        var $cardFoodWrap = $card.find('span.d-flex.align-items-center').last();
                                        if ($cardFoodWrap.length) {
                                            var $cardFoodText = $cardFoodWrap.contents().filter(function() {
                                                return this.nodeType === 3;
                                            }).last();
                                            if ($cardFoodText.length) {
                                                $cardFoodText[0].textContent = ' ' + (data.food_type || 'Veg');
                                            } else {
                                                $cardFoodWrap.append(document.createTextNode(' ' + (data.food_type || 'Veg')));
                                            }
                                        }
                                    }
                                }
                                $editButton
                                    .data('name', data.item_name)
                                    .data('price', data.price)
                                    .data('net', data.offer_price)
                                    .data('description', data.description)
                                    .data('food-type', data.food_type)
                                    .data('image', imageUrl);
                                showAjaxMessage('success', 'Item updated successfully.');
                                var editModal = document.getElementById('edit_item');
                                if (editModal) {
                                    if (window.bootstrap && bootstrap.Modal) {
                                        var modalInstance = bootstrap.Modal.getInstance(editModal) ||
                                            new bootstrap.Modal(editModal);
                                        modalInstance.hide();
                                    } else if (typeof $(editModal).modal === 'function') {
                                        $(editModal).modal('hide');
                                    }
                                }
                                $('#itemPageSuccess').addClass('d-none').empty();
                            },
                            error: function(xhr) {
                                var message = 'Unable to update item.';
                                if (xhr.responseJSON && xhr.responseJSON.errors) {
                                    var errors = [];
                                    Object.keys(xhr.responseJSON.errors).forEach(function(key) {
                                        errors = errors.concat(xhr.responseJSON.errors[key]);
                                        var $field = $editForm.find('[name="' + key + '"]');
                                        if ($field.length) {
                                            $field.addClass('is-invalid');
                                            if ($field.next('.field-error').length === 0) {
                                                $field.after(
                                                    '<div class="field-error text-danger small mt-1">' +
                                                    xhr.responseJSON.errors[key][0] +
                                                    '</div>');
                                            }
                                        }
                                    });
                                    message = errors.join('<br>');
                                    var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                                    if (firstKey) {
                                        var key = firstKey;
                                        if (key.indexOf('variations.') === 0) {
                                            var parts = key.split('.');
                                            if (parts.length >= 3) {
                                                key = 'variations[' + parts[1] + '][' + parts[2] + ']';
                                            }
                                        }
                                        $editForm.find('[name="' + key + '"]').first().focus();
                                    }
                                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                showAjaxMessage('error', message);
                            }
                        });
                    });

                    var deleteItemId = null;
                    $(document).on('click', '.js-delete-item', function(e) {
                        e.preventDefault();
                        deleteItemId = $(this).data('id');
                        $('#deleteItemId').val(deleteItemId);
                    });

                    $(document).on('click', '#confirmDeleteItem', function() {
                        deleteItemId = $('#deleteItemId').val() || deleteItemId;
                        if (!deleteItemId) return;
                        var csrfToken = $('meta[name="csrf-token"]').attr('content') ||
                            $('#itemCreateForm').find('input[name="_token"]').val() ||
                            $('#itemEditForm').find('input[name="_token"]').val();
                        $.ajax({
                            url: '{{ route('admin.items.destroy', ['item' => 'ITEM_ID']) }}'.replace(
                                'ITEM_ID', deleteItemId),
                            type: 'POST',
                            data: {
                                _token: csrfToken
                            },
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            success: function(data) {
                                var displayPrice = data.price;
                                if (data.variations && data.variations.length) {
                                    var firstVariation = data.variations[0] || {};
                                    var offerPrice = parseFloat(firstVariation.offer_price);
                                    var basePrice = parseFloat(firstVariation.price);
                                    if (!isNaN(offerPrice) && offerPrice > 0) {
                                        displayPrice = offerPrice;
                                    } else if (!isNaN(basePrice)) {
                                        displayPrice = basePrice;
                                    }
                                }
                                var $card = $grid.find('.js-delete-item[data-id=\"' + data.id + '\"]')
                                    .closest('.col-lg-3');
                                $card.remove();
                                deleteItemId = null;
                                $('#deleteItemId').val('');
                                $('#delete_item').modal('hide');
                                $('#itemDeleteSuccess').addClass('d-none').empty();
                                showAjaxMessage('success', 'Item deleted successfully.');
                            },
                            error: function(xhr) {
                                var message = 'Unable to delete item.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                $('#itemDeleteSuccess').addClass('d-none').empty();
                                showAjaxMessage('error', message);
                            }
                        });
                    });

                    var hideItemId = null;
                    $(document).on('click', '.js-hide-item', function(e) {
                        e.preventDefault();
                        hideItemId = $(this).data('id');
                        $('#hideItemId').val(hideItemId);
                    });

                    $('#confirmHideItem').on('click', function() {
                        hideItemId = $('#hideItemId').val() || hideItemId;
                        if (!hideItemId) return;
                        $.ajax({
                            url: '{{ route('admin.items.hide', ['item' => 'ITEM_ID']) }}'.replace(
                                'ITEM_ID', hideItemId),
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json'
                            },
                            success: function(data) {
                                var displayPrice = data.price;
                                if (data.variations && data.variations.length) {
                                    var firstVariation = data.variations[0] || {};
                                    var offerPrice = parseFloat(firstVariation.offer_price);
                                    var basePrice = parseFloat(firstVariation.price);
                                    if (!isNaN(offerPrice) && offerPrice > 0) {
                                        displayPrice = offerPrice;
                                    } else if (!isNaN(basePrice)) {
                                        displayPrice = basePrice;
                                    }
                                }
                                var $card = $grid.find('.js-hide-item[data-id=\"' + data.id + '\"]')
                                    .closest('.col-lg-3');
                                $card.addClass('opacity-50');
                                $card.find('[data-item-status]').text(data.status)
                                    .removeClass('badge-soft-success').addClass('badge-soft-danger');
                                $card.find('.js-hide-item').addClass('d-none');
                                $card.find('.js-show-item').removeClass('d-none');
                                hideItemId = null;
                                $('#hideItemId').val('');
                                $('#hide_item').modal('hide');
                                showAjaxMessage('success', 'Item hidden successfully.');
                            },
                            error: function(xhr) {
                                var message = 'Unable to hide item.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                showAjaxMessage('error', message);
                            }
                        });
                    });

                    var showItemId = null;
                    $(document).on('click', '.js-show-item', function(e) {
                        e.preventDefault();
                        showItemId = $(this).data('id');
                        $('#showItemId').val(showItemId);
                    });

                    $('#confirmShowItem').on('click', function() {
                        showItemId = $('#showItemId').val() || showItemId;
                        if (!showItemId) return;
                        $.ajax({
                            url: '{{ route('admin.items.showItem', ['item' => 'ITEM_ID']) }}'.replace(
                                'ITEM_ID', showItemId),
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                'Accept': 'application/json'
                            },
                            success: function(data) {
                                var displayPrice = data.price;
                                if (data.variations && data.variations.length) {
                                    var firstVariation = data.variations[0] || {};
                                    var offerPrice = parseFloat(firstVariation.offer_price);
                                    var basePrice = parseFloat(firstVariation.price);
                                    if (!isNaN(offerPrice) && offerPrice > 0) {
                                        displayPrice = offerPrice;
                                    } else if (!isNaN(basePrice)) {
                                        displayPrice = basePrice;
                                    }
                                }
                                var $card = $grid.find('.js-show-item[data-id=\"' + data.id + '\"]')
                                    .closest('.col-lg-3');
                                $card.removeClass('opacity-50');
                                $card.find('[data-item-status]').text(data.status)
                                    .removeClass('badge-soft-danger').addClass('badge-soft-success');
                                $card.find('.js-show-item').addClass('d-none');
                                $card.find('.js-hide-item').removeClass('d-none');
                                showItemId = null;
                                $('#showItemId').val('');
                                $('#show_item').modal('hide');
                                showAjaxMessage('success', 'Item shown successfully.');
                            },
                            error: function(xhr) {
                                var message = 'Unable to show item.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                showAjaxMessage('error', message);
                            }
                        });
                    });
                });
                // flatpickr("#cooking_time", {
                //     enableTime: true,
                //     noCalendar: true,
                //     dateFormat: "H:i",
                // });

                // flatpickr("#itemEditCookingTime", {
                //     enableTime: true,
                //     noCalendar: true,
                //     dateFormat: "H:i",
                // });
            </script>
        @endpush

