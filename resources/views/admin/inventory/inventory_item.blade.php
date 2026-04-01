@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">Inventory  Item <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
                        <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_inventory"><i class="icon-circle-plus me-1"></i>Add New</a>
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
                                        <th>Item Name</th>
                                        <th>Category</th>
                                        <th>Supplier</th>
                                        <th>Unit</th>
                                        <th>Cost Price</th>
                                        <th>Stock</th>
                                         <th>Created On</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                @if(count($data['list'])>0)
                                    @foreach($data['list'] as $row)
                                        <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                
                                                 <h6 class="fs-14 fw-normal mb-0">{{ $row->item_name }}</h6>
                                            </div>
                                        </td>
                                         <td>{{ $row->category->name ?? '-' }}</td>
                                         <td>{{ $row->supplier->name ?? '-' }}</td>
                                        <td>{{ $row->unit  ?? '-' }}</td>
                                        <td>{{ $row->cost_price  ?? '-' }}</td>
                                        <td>{{ $row->current_stock  ?? '-' }}</td>
                                        <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>
                                       
                                        <td>
                                            <form action="{{ url('admin/inventoryitem/status/'.$row->id) }}" method="POST">
                                                @csrf

                                                <div class="form-check form-switch">
                                                    <input 
                                                        class="form-check-input" 
                                                        type="checkbox"
                                                        {{ $row->status == 'active' ? 'checked' : '' }}
                                                        onchange="this.form.submit()"
                                                    >

                                                    <label class="form-check-label 
                                                        {{ $row->status == 'active' ? 'text-success' : 'text-danger' }}">
                                                        
                                                        {{ ucfirst($row->status) }}
                                                    </label>
                                                </div>
                                            </form>
                                        </td>

                                        <td>
                                            <a href="javascript:void(0);" onclick="editPop('{{$row->id}}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" onclick="confirmPopup('You want to delete this inventory item?', '{{ url('admin/inventoryitem/delete/'.$row->id) }}',)" class="btn btn-icon btn-sm btn-white rounded-circle" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2"></i></a>
                                        </td>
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

       	<!-- Add Inventory -->
        <div class="modal fade" id="add_inventory">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Add Inventory Item</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                        <form method="post" action="{{ route('admin.inventory-items.store') }}" class="save-form" id="save-inventory-form" enctype="multipart/form-data">                             
                                @csrf
                        <div class="modal-body p-4 pt-1">             
                            
                            <div class="mb-3">
                                <label class="form-label">Item Name<span class="text-danger"> *</span></label>
                                <input type="text" name="item_name" class="form-control" required>
                            </div>
                         <div class="mb-3 d-flex gap-3">
                            <div style="width: 45%;">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($data['filter_categories'] as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="" style="width: 45%;">
                                <label class="form-label">Unit <span class="text-danger">*</span></label>
                                <select name="unit" class="form-control" required>
                                    <option value="">Select Unit</option>
                                    <option value="kg">kg</option>
                                    <option value="liter">liter</option>
                                    <option value="piece">piece</option>
                                    <option value="packet">packet</option>
                                </select>
                             </div>
                        </div>

                            <!-- Pricing -->
                            <div class="mb-3 d-flex gap-3">
                                <div class="">
                                <label class="form-label">Cost Price <span class="text-danger">*</span></label>
                                <input type="number" name="cost_price" class="form-control" required>
                            </div>
                             <div class="">
                                <label class="form-label">Selling Price</label>
                                <input type="number" name="selling_price" class="form-control">
                            </div>
                          </div>
                            <!-- Stock -->
                           <div class="mb-3 d-flex gap-3">
                                <div class="">
                                <label class="form-label">Minimum Stock Level</label>
                                <input type="number" name="minimum_stock_level" class="form-control">
                            </div>
                             <div class="">
                                <label class="form-label">Current Stock</label>
                                <input type="number" name="current_stock" class="form-control">
                            </div>
                            </div>
                            <!-- Supplier -->
                            <div class="mb-3">
                                <label class="form-label">Supplier Name</label>
                                <select name="supplier_id" class="form-control">
                                    <option value="">Select Supplier</option>
                                    @foreach($data['suppliers'] as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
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

        <!-- Edit Inventory -->
        <div class="modal fade" id="edit_inventory">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Edit Inventory Item</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                    <form method="post" action="" class="save-form" id="update-inventory-form" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body p-4 pt-1">             
                            <input type="hidden" id="edit-row-id" name="rowId" value="">
                            
                             <!-- Item Name -->
                            <div class="mb-3">
                                <label class="form-label">Item Name <span class="text-danger">*</span></label>
                                <input type="text" id="edit-item-name" name="item_name" class="form-control" required>
                            </div>
                              <!-- Category -->
                            <div class="mb-3 d-flex gap-3">
                                <div style="width: 45%;">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select id="edit-category" name="category_id" class="form-control" required>
                                        <option value="">Select Category</option>
                                        @foreach($data['filter_categories'] as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                
                                </div>
                              <!-- Unit -->
                                <div class="mb-3" style="width: 45%;">
                                    <label class="form-label">Unit <span class="text-danger">*</span></label>
                                    <select id="edit-unit" name="unit" class="form-control" required>
                                        <option value="kg">kg</option>
                                        <option value="liter">liter</option>
                                        <option value="piece">piece</option>
                                        <option value="packet">packet</option>
                                    </select>
                                </div>
                            </div>
   
                              <!-- Pricing -->
                            <div class="mb-3 d-flex gap-3">
                                 <div class="">
                                <label class="form-label">Cost Price <span class="text-danger">*</span></label>
                                <input type="number" id="edit-cost-price" name="cost_price" class="form-control" required>
                                   </div>
                            <div class="">
                                <label class="form-label">Selling Price</label>
                                <input type="number" id="edit-selling-price" name="selling_price" class="form-control">
                            </div>
                               </div>

                            <!-- Stock -->
                            <div class="mb-3 d-flex gap-3">
                                <div class="">
                                <label class="form-label">Minimum Stock Level</label>
                                <input type="number" id="edit-min-stock" name="minimum_stock_level" class="form-control">
                                  </div>
                              <div class="">
                                <label class="form-label">Current Stock</label>
                                <input type="number" id="edit-current-stock" name="current_stock" class="form-control">
                            </div>
                               </div>

                            <!-- Supplier -->
                            <div class="mb-3">
                                <label class="form-label">Supplier Name</label>
                                <select id="edit-supplier" name="supplier_id" class="form-control">
                                    <option value="">Select Supplier</option>
                                    @foreach($data['suppliers'] as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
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
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">
                    <div class="modal-body text-center p-4">
                        <div class="mb-4">
                          
                        </div>
                        <h4 class="mb-1">Delete Confirmation</h4>
                        <p class="mb-4 delete-message">Are you sure you want to delete?</p>
                        <form id="delete-category-form" method="post" action="">
                            @csrf
                            <div class="d-flex justify-content-center gap-2">
                                <a href="javascript:void(0);" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                                <button type="submit" class="btn btn-danger w-100">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
                <form method="get" action="{{ url('admin/inventoryitem') }}" class="d-flex flex-column h-100">
                    <div>

                        <!-- Item Name -->
                        <div class="mb-3">
                            <label class="form-label">Item Name</label>
                            <input type="text" name="name" class="form-control" 
                                value="{{ $data['filters']['name'] ?? '' }}" 
                                placeholder="Search item name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="select" name="category_id">
                                <option value="">All Categories</option>
                                @foreach($data['filter_categories'] as $cat)
                                    <option value="{{ $cat->id }}" 
                                        {{ ($data['filters']['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                         <!-- Unit -->
                        <div class="mb-3">
                            <label class="form-label">Unit</label>
                            <select class="select" name="unit">
                                <option value="">All Units</option>
                                <option value="kg" {{ ($data['filters']['unit'] ?? '') == 'kg' ? 'selected' : '' }}>kg</option>
                                <option value="liter" {{ ($data['filters']['unit'] ?? '') == 'liter' ? 'selected' : '' }}>liter</option>
                                <option value="piece" {{ ($data['filters']['unit'] ?? '') == 'piece' ? 'selected' : '' }}>piece</option>
                                <option value="packet" {{ ($data['filters']['unit'] ?? '') == 'packet' ? 'selected' : '' }}>packet</option>
                            </select>
                        </div>

                            <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="select" name="status">
                                <option value="">All Status</option>
                                <option value="active" {{ ($data['filters']['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ ($data['filters']['status'] ?? '') === 'inactive' ? 'selected' : '' }}>InActive</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-auto">
                        <a href="{{ url('admin/inventoryitem') }}" class="btn btn-light w-100">Reset</a>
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

        var addStoreUrl = "{{ url('admin/inventoryitem/store') }}";
        var editBaseUrl = "{{ url('admin/inventoryitem/edit') }}";
        var updateBaseUrl = "{{ url('admin/inventoryitem/update') }}";

      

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

        $('#edit_inventory').on('hidden.bs.modal', function () {
            var form = document.getElementById('update-inventory-form');
            if (form) {
                form.reset();
            }
            $('#edit-row-id').val('');
            $('#update-inventory-form').attr('action', '');
        
        });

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

        $(document).on('submit', '#update-inventory-form', function (e) {
            e.preventDefault();
            var $this = $(this);
            var action = $this.attr('action');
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
                            showAjaxMessage('success', response.msg || 'Updated successfully');
                            $('#edit_inventory').modal('hide');
                            setTimeout(function () { location.reload(); }, 1000);
                        }
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });

        function editPop(id)
        {
            if(id!='')
            {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method:"GET",
                    success:function(response) {
                        if (response.status === 'error') {
                            showAjaxMessage('error', response.msg || 'inventory item not found');
                            return;
                        }

                        var detail = response.data || {};
                    $('#edit-row-id').val(detail.id || '');
                    $('#edit-item-name').val(detail.item_name || '');
                    $('#edit-category').val(detail.category_id || '');
                    $('#edit-unit').val(detail.unit || '');
                    $('#edit-cost-price').val(detail.cost_price || '');
                    $('#edit-selling-price').val(detail.selling_price || '');
                    $('#edit-min-stock').val(detail.minimum_stock_level || '');
                    $('#edit-current-stock').val(detail.current_stock || '');
                   
                    $('#edit-supplier').val(detail.supplier_id || '');

                      $('#update-inventory-form').attr('action', updateBaseUrl + '/' + id);

                          $('#edit_inventory').modal('show');
                       
                    },
                    error:function(){
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }

        function confirmPopup(message, deleteUrl)
        {
            $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
            $('#delete-category-form').attr('action', deleteUrl || '');
            
        }


        function formatTime(time) {
            if (!time) return '';

            var value = String(time).trim();
            if (!value || value === 'null' || value === '00:00:00' || value === '00:00') {
                return '';
            }

            // If it's a full datetime, extract the time portion.
            // Handles: YYYY-MM-DD HH:MM:SS(.ffffff) or YYYY-MM-DDTHH:MM:SS(.ffffff)Z
            var datetimeMatch = value.match(/\b(\d{1,2}:\d{2}(?::\d{2}(?:\.\d+)?)?)\b/);
            if (datetimeMatch && datetimeMatch[1]) {
                value = datetimeMatch[1];
            }

            // 24h formats: HH:MM or HH:MM:SS
            var match = value.match(/^(\d{1,2}):(\d{2})(?::\d{2}(?:\.\d+)?)?$/);
            if (match) {
                return String(match[1]).padStart(2, '0') + ':' + match[2];
            }

            // 12h formats: H:MM AM/PM or HH:MM AM/PM
            var ampmMatch = value.match(/^(\d{1,2}):(\d{2})\s*([AP]M)$/i);
            if (ampmMatch) {
                var hours12 = parseInt(ampmMatch[1], 10);
                var minutes12 = ampmMatch[2];
                var meridiem = ampmMatch[3].toUpperCase();

                if (hours12 === 12) {
                    hours12 = meridiem === 'AM' ? 0 : 12;
                } else if (meridiem === 'PM') {
                    hours12 += 12;
                }

                return String(hours12).padStart(2, '0') + ':' + minutes12;
            }

            var date = new Date(value.indexOf('T') !== -1 ? value : ('1970-01-01 ' + value));
            if (isNaN(date)) return '';

            var hours = String(date.getHours()).padStart(2, '0');
            var minutes = String(date.getMinutes()).padStart(2, '0');

            return hours + ':' + minutes;
        }

     
    
    </script>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
@endpush
