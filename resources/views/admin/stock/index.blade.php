@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">Stocks <a href="{{ route('admin.stock.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
                    </div>
                    <div class="gap-2 d-flex align-items-center flex-wrap">
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                <i class="icon-upload me-1"></i>Export
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded">Export as PDF</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded">Export as Excel</a>
                                </li>
                            </ul>
                        </div>
                        <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_inventory"><i class="icon-circle-plus me-1"></i>Stock In </a>

                        <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#out_stock"><i class="icon-circle-plus me-1"></i>Stock Out </a>

                    </div>
				</div>
				<!-- End Page Header -->

                <!-- card start -->
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                            <div class="search-input">
								<span class="btn-searchset"><i class="icon-search fs-14"></i></span>
							</div>

                            <div class="d-flex align-items-center gap-2 flex-wrap">      
                                
                                <!-- filter -->
                                <a href="javascript:void(0);" class="btn btn-white d-inline-flex align-items-center" data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas" aria-controls="filter-offcanvas">
                                    <i class="icon-funnel me-2"></i>Filter
                                </a>
                                <!-- sort by -->
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                        Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end p-3">
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">Newest</a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest</a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'ascending' ? 'active' : '' }}">Ascending</a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'descending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'descending' ? 'active' : '' }}">Descending</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                       <!-- table start -->
                        <div class="table-responsive table-nowrap">
                            <table class="table mb-0 border datatable">
                                <thead>
                                    <tr>
                                        <th>Supplier Name</th>
                                        <th>Item Name</th>
                                        <th>Date</th>
                                        <th>Quantity</th>
                                        <th>Unit</th>
                                        <th>Price</th>
                                        <th>Total Cost</th>
                                        <th>Used For</th>
                                        <th>Quantity Used</th>
                                        <th>Used Unit</th>
                                        <th>Status</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                @if(count($data['list']) > 0)
                                    @foreach($data['list'] as $row)
                                        <tr>
                                            <td>
                                                <h6 class="fs-14 fw-normal mb-0">
                                                    {{ $row->supplier->name ?? '-' }}
                                                </h6>
                                            </td>

                                            <td>
                                                <h6 class="fs-14 fw-normal mb-0">
                                                    {{ $row->item->item_name ?? '-' }}
                                                </h6>
                                            </td>

                                            <td>{{ date('d M Y', strtotime($row->date)) }}</td>

                                            <td>{{ $row->quantity }}</td>
                                            <td>{{ $row->unit->name ?? '-' }}</td>

                                            <td>{{ $row->price }}</td>

                                            <td>{{ $row->total_cost }}</td>

                                            <td>{{ $row->used_for ?? '-' }}</td>

                                            <td>{{ $row->quantity_used ?? '-' }}</td>

                                            <td>{{ $row->usedUnit->name ?? '-' }}</td>
                                            
                                            <td>{{ strtoupper($row->status) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <!-- table end -->
                    </div>
                </div>
                <!-- card start -->           
            </div>
            <!-- End Content -->  
        </div>

        <!-- ========================
			End Page Content
		========================= -->

       	<!-- Add stock -->
        <div class="modal fade" id="add_inventory">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Stock In</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                        <form method="post" action="{{ route('admin.stock.store') }}" class="save-form" id="save-inventory-form" enctype="multipart/form-data">                             
                                @csrf
                        <div class="modal-body p-4 pt-1">             
                            
                            <div class="mb-3">
                                <label class="form-label">Purchase Id<span class="text-danger"> </span></label>
                                <input type="text" name="purchase_id" class="form-control" required>
                            </div>

                             <div class="mb-3">
                                <label class="form-label">Date<span class="text-danger"> </span></label>
                                <input type="date" name="date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Supplier<span class="text-danger"></span></label>
                                <select name="supplier_id" class="form-control" required>
                                    <option value="">Select Supplier</option>
                                    @foreach($data['suppliers'] as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Item Name<span class="text-danger"></span></label>
                                <select name="item_id" class="form-control" required>
                                    <option value="">Select Item Name</option>
                                    @foreach($data['inventoryItems'] as $item)
                                        <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Quantity<span class="text-danger"> </span></label>
                                <input type="text" id="quantity" name="quantity" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price<span class="text-danger"> </span></label>
                               <input type="text" id="price" onclick="calculateTotal()" name="price" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Total Cost<span class="text-danger"> </span></label>
                               <input type="text" id="total_cost" name="total_cost" class="form-control" required readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Unit<span class="text-danger"></span></label>
                                <select name="unit_id" class="form-control" required>
                                    <option value="">Select Unit</option>
                                    @foreach($data['units'] as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                          
                            <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                                <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary w-100">Save</button>
                            </div>
                        </div>
                    </form>     
                </div>
            </div>
        </div>
        <!-- Add Inventory End -->

        <!-- out stock -->
        <div class="modal fade" id="out_stock">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Stock Out</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                        <form method="post" action="{{ route('admin.outstock.store') }}" class="save-form" id="save-outstock-form" enctype="multipart/form-data">                             
                                @csrf
                        <div class="modal-body p-4 pt-1">             
                            
                            <div class="mb-3">
                                <label class="form-label">Item Name<span class="text-danger"></span></label>
                                <select name="item_id" class="form-control" required>
                                    <option value="">Select Item Name</option>
                                    @foreach($data['inventoryItems'] as $item)
                                        <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Date<span class="text-danger"> </span></label>
                                <input type="date" name="date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Quantity Used<span class="text-danger"> </span></label>
                                <input type="text" name="quantity_used" class="form-control" required>
                            </div>

                             <div class="mb-3">
                                <label class="form-label">Used For<span class="text-danger"> </span></label>
                               <select name="used_for" class="form-control" required>
                                        <option value="">Used For</option>
                                        <option value="recipe">Recipe</option>
                                        <option value="wastage">Wastage</option>
                                        <option value="other">Other</option>
                                   
                                </select>
                            </div>

                             <div class="mb-3">
                                <label class="form-label">Used Unit<span class="text-danger"></span></label>
                                <select name="used_unit_id" class="form-control" required>
                                    <option value="">Select Unit</option>
                                    @foreach($data['units'] as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                                <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary w-100">Save</button>
                            </div>
                        </div>
                    </form>     
                </div>
            </div>
        </div>
        <!-- Edit Category End -->

        <!-- Start Modal  -->
        
        <!-- End Modal  -->     
        
        <!-- Start Filter -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
            <div class="offcanvas-header pb-0">
                <div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
                    <h4 class="offcanvas-title mb-0">Filter</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
                </div>
            </div>
            <div class="offcanvas-body d-flex flex-column pt-3">
                <form method="get" action="{{ url('admin/stock') }}" class="d-flex flex-column h-100">
                    <div>
                        <div class="mb-3">
                            <label class="form-label">Item Name</label>
                            <select class="select"  name="item_id">
                                <option value="">Select Item Name</option>
                               @foreach($data['filter_inventoryItems'] as $item)
                            <option value="{{ $item->id }}" 
                                {{ ($data['filters']['item_id'] ?? '') == $item->id ? 'selected' : '' }}>
                                {{ $item->item_name }}
                            </option>
                              @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Used Unit</label>
                            <select class="select"  name="used_unit_id">
                                <option value="">Select Used Unit</option>
                               @foreach($data['units'] as $unit)
                                <option value="{{ $unit->id }}" 
                                    {{ old('used_unit_id', $data['filters']['used_unit_id'] ?? '') == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->name }}
                                </option>
                              @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Used For</label>
                           <select name="used_for" class="form-control">
                            <option value="">Select Used For</option>
                            <option value="recipe" {{ old('used_for', $data['filters']['used_for'] ?? '') == 'recipe' ? 'selected' : '' }}>Recipe</option>
                            <option value="wastage" {{ old('used_for', $data['filters']['used_for'] ?? '') == 'wastage' ? 'selected' : '' }}>Wastage</option>
                            <option value="other" {{ old('used_for', $data['filters']['used_for'] ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        </div>

                        

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="select" name="status">
                                <option value="">All Status</option>
                                <option value="in" {{ ($data['filters']['status'] ?? '') === 'in' ? 'selected' : '' }}>IN</option>
                                <option value="out" {{ ($data['filters']['status'] ?? '') === 'out' ? 'selected' : '' }}>OUT</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-auto">
                        <a href="{{ url('admin/stock') }}" class="btn btn-light w-100">Reset</a>
                        <button type="submit" class="btn btn-primary w-100">Apply</button>
                    </div>
                </form>
            </div>
        </div>
        </div>
        <!-- End Filter -->


@endsection

@push('scripts')
    <script type="text/javascript">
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
            setTimeout(function () {
                $alert.alert('close');
            }, 2500);
        }

        var addStoreUrl = "{{ url('stock/store') }}";

        function resetImagePreview(inputSelector, previewSelector, placeholderSelector) {
            var $input = $(inputSelector);
            var $preview = $(previewSelector);
            var $placeholder = $(placeholderSelector);

            if ($preview.length) {
                $preview.attr('src', '').addClass('d-none');
            }
            if ($placeholder.length) {
                $placeholder.removeClass('d-none');
            }
            if ($input.length) {
                $input.val('');
            }
        }

        function setImagePreview(previewSelector, placeholderSelector, src) {
            if (!src) {
                $(previewSelector).attr('src', '').addClass('d-none');
                $(placeholderSelector).removeClass('d-none');
                return;
            }
            $(previewSelector).attr('src', src).removeClass('d-none');
            $(placeholderSelector).addClass('d-none');
        }

        function handleImageFileChange(inputSelector, previewSelector, placeholderSelector) {
            var input = $(inputSelector)[0];
            var file = input && input.files && input.files[0] ? input.files[0] : null;
            if (!file) {
                resetImagePreview(inputSelector, previewSelector, placeholderSelector);
                return;
            }

            var maxSize = 5 * 1024 * 1024;
            if (file.size > maxSize) {
                showAjaxMessage('error', 'Image size not greater than 5 MB');
                resetImagePreview(inputSelector, previewSelector, placeholderSelector);
                return;
            }

            if (!file.type || file.type.indexOf('image/') !== 0) {
                showAjaxMessage('error', 'Please select a valid image file');
                resetImagePreview(inputSelector, previewSelector, placeholderSelector);
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                setImagePreview(previewSelector, placeholderSelector, e.target.result);
            };
            reader.readAsDataURL(file);
        }
        $('#add_inventory').on('hidden.bs.modal', function () {
            var form = document.getElementById('save-inventory-form');
            if (form) {
                form.reset();
            }
        
        });

         $('#out_stock').on('hidden.bs.modal', function () {
            var form = document.getElementById('save-outstock-form');
            if (form) {
                form.reset();
            }
        
        });
        // $('#edit_inventory').on('hidden.bs.modal', function () {
        //     var form = document.getElementById('update-inventory-form');
        //     if (form) {
        //         form.reset();
        //     }
        //     $('#edit-row-id').val('');
        //     $('#update-inventory-form').attr('action', '');
        
        // });

        $(document).on('submit', '#save-inventory-form', function (e) {
            e.preventDefault();
            var $this = $(this);
            var action = $this.attr('action') || addStoreUrl;
            if (action != '') {
                var formData = new FormData(this);
                $.ajax({
                    url: action,
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $this.find('input[name=_token]').val() },
                    dataType: 'json',
                    success: function (response) {
                        if (response.status == 'error') {
                            showAjaxMessage('error', response.msg || 'Something went wrong');
                        } else {
                            showAjaxMessage('success', response.msg || 'Saved successfully');
                            setTimeout(function () { location.reload(); }, 1000);
                        }
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });


          $(document).on('submit', '#save-outstock-form', function (e) {
            e.preventDefault();
            var $this = $(this);
            var action = $this.attr('action') || addStoreUrl;
            if (action != '') {
                var formData = new FormData(this);
                $.ajax({
                    url: action,
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $this.find('input[name=_token]').val() },
                    dataType: 'json',
                    success: function (response) {
                        if (response.status == 'error') {
                            showAjaxMessage('error', response.msg || 'Something went wrong');
                        } else {
                            showAjaxMessage('success', response.msg || 'Saved successfully');
                            setTimeout(function () { location.reload(); }, 1000);
                        }
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });
       

       


       

         $(document).ready(function () {
// console.log('Document is ready');
             function calculateTotal() {
                let quantity = parseFloat($('#quantity').val()) || 0;
                let price = parseFloat($('#price').val()) || 0;

                let total = quantity * price;

                $('#total_cost').val(total.toFixed(2));
            }

            $('#quantity, #price').on('input', function () {
                calculateTotal();
            });

        });

        
   
</script>

    

   
   
    <script src="https://www.gstatic.com/charts/loader.js"></script>
@endpush
