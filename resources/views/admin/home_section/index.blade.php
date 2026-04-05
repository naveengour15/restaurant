@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">Home Sections <a href="{{ route('admin.home-sections.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
                        <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_home_section"><i class="icon-circle-plus me-1"></i>Add New </a>

                       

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
                                        <th data-column="title">Title</th>
                                        <th data-column="type">Type</th>
                                        <th data-column="display">Display</th>
                                        <th data-column="order_number">Order</th>
                                        <th data-column="status">Status</th>
                                        <th data-column="actions">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                @if(count($data['list'])>0)
                                    @foreach($data['list'] as $row)
                                        <tr>
                                            <td data-column="title">{{ $row->title }}</td>
                                            <td data-column="type">{{ $row->type }}</td>
                                            <td data-column="display">{{ $row->display }}</td>
                                            <td data-column="order_number">{{ $row->order_number }}</td>

                                            <td>
                                                <form action="{{ route('admin.home-sections.status.update', $row->id) }}" method="POST">
                                                    @csrf
                                                    <div class="form-check form-switch">
                                                        <input 
                                                            class="form-check-input status-toggle" 
                                                            type="checkbox" 
                                                            data-id="{{ $row->id }}"
                                                            {{ $row->status == 'active' ? 'checked' : '' }}
                                                        >

                                                        <label class="form-check-label {{ $row->status == 'active' ? 'text-success' : 'text-danger' }}">
                                                            {{ $row->status }}
                                                        </label>
                                                    </div>
                                                </form>
                                            </td>

                                            <td data-column="actions">
                                                <a href="javascript:void(0);" onclick="editHomeSectionPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                                  </a>
                                                <a href="javascript:void(0);" 
                                                    onclick="confirmFloorDelete(
                                                        'You want to delete this home section?', 
                                                        '{{ url('admin/home-sections/delete/'.$row->id) }}'
                                                    )" 
                                                    class="btn btn-icon btn-sm btn-white rounded-circle" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#delete_modal">
                                                    <i class="icon-trash-2"></i>
                                                </a>

                                                
                                                    <a href="{{ route('admin.home-sections.view', ['type' => $row->type, 'id' => $row->id]) }}" 
                                                    class="btn btn-sm btn-primary rounded-circle">
                                                    <i class="icon-eye"></i>
                                                    </a>
                                          </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                              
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
        <div class="modal fade" id="add_home_section">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Add Home Section</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                        <form method="post" action="{{ route('admin.home-sections.store') }}" class="save-form" id="save-home-section-form" enctype="multipart/form-data">                             
                                @csrf
                        <div class="modal-body p-4 pt-1">             
                            
                             <div class="mb-3">
                                    <label class="form-label">Title<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="title">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Type<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="type" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Display<span class="text-danger"> *</span></label>
                                    <select class="select" name="display" required>
                                        <option value="">Select Display</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="regular">Regular</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Order Number<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control order_number" name="order_number" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select" id="edit-addon-status" name="status" required>
                                        <option value="Active">Active</option>
                                        <option value="InActive">InActive</option>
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

        <!-- Edit Home Section -->
        
         <div class="modal fade" id="edit_home_section">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4 pb-3">
                            <h4 class="modal-title">Edit Home Section</h4>
                            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                        </div>
                        <form method="post" action="" class="save-form" id="update-home-section-form" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4 pt-1">
                                <input type="hidden" id="edit-home-section-id" value="">
                               
                                <div class="mb-3">
                                    <label class="form-label">Title<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" id="edit-addon-name" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Type<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" id="edit-addon-type" name="type" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Display<span class="text-danger"> *</span></label>
                                    <select class="form-select" id="edit-addon-display" name="display" required>
                                        <option value="">Select Display</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="regular">Regular</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Order Number<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control order_number" id="edit-addon-order-number" name="order_number" required>
                                </div>

                               <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" id="edit-addon-status" name="status" required>
                                        <option value="Active">Active</option>
                                        <option value="InActive">InActive</option>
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

        <!-- Delete Modal -->
       <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mb-4">
                        <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                            <img src="{{ asset('adminAssests/img/icons/trash-icon.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                        </span>
                    </div>
                    <h4 class="mb-1">Delete Confirmation</h4>
                    <p class="mb-4 delete-message">Are you sure you want to delete?</p>
                    <form id="delete-floor-form" method="post" action="">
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
                <form method="get" action="{{ url('admin/stock') }}" class="d-flex flex-column h-100">
                    <div>
                        <div class="mb-3">
                            <label class="form-label">Item Name</label>
                            <select class="select"  name="item_id">
                                <option value="">Select Item Name</option>
                             
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Used Unit</label>
                            <select class="select"  name="used_unit_id">
                                <option value="">Select Used Unit</option>
                               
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
                        <a href="{{ url('admin/home-sections') }}" class="btn btn-light w-100">Reset</a>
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

        var addStoreUrl = "{{ url('home-sections/store') }}";
        var editBaseUrl = "{{ url('admin/home-sections/edit') }}";
        var viewBaseUrl = "{{ url('admin/home-sections/view') }}";
        var updateBaseUrl = "{{ url('admin/home-sections/update') }}";
        
      
       
       
        $('#edit_home_section').on('hidden.bs.modal', function () {
            var form = document.getElementById('update-inventory-form');
            if (form) {
                form.reset();
            }
            $('#edit-home-section-id').val('');
            $('#update-home-section-form').attr('action', '');
        
        });

        $('#view_details_modal').on('hidden.bs.modal', function () {
            var form = document.getElementById('view-details-form');
            if (form) {
                form.reset();
            }
              $('#view-details-id').val('');view-details-form
            $('#view-details-form').attr('action', '');
        
        });

        $(document).on('submit', '#save-home-section-form', function (e) {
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


            $(document).on('submit', '#update-home-section-form', function (e) {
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
                            $('#edit_home_section').modal('hide');
                            setTimeout(function () { location.reload(); }, 1000);
                        }
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });


       

  function editHomeSectionPop(id) {
    if (id != '') {
        $.ajax({
            url: editBaseUrl + '/' + id,
            method: "GET",
            success: function(response) {
                if (response.status === 'error') {
                    showAjaxMessage('error', response.msg || 'Addon not found');
                    return;
                }

                var detail = response.data || {};

                // Populate all modal fields
                $('#edit-home-section-id').val(detail.id || '');
                $('#edit-addon-name').val(detail.title || '');
                $('#edit-addon-type').val(detail.type || '');
                $('#edit-addon-display').val(detail.display || '');
                $('#edit-addon-order-number').val(detail.order_number || '');
                $('#edit-addon-status').val(detail.status || 'Active');

              

                // Set form action for updating
                $('#update-home-section-form').attr('action', updateBaseUrl + '/' + id);

                // Show the modal
                $('#edit_home_section').modal('show');
            },
            error: function() {
                showAjaxMessage('error', 'Something went wrong');
            }
        });
    }
}

   function confirmFloorDelete(message, deleteUrl)
    {
        $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
        $('#delete-floor-form').attr('action', deleteUrl || '');
    }

    $(document).on('submit', '#delete-floor-form', function (e) {
        e.preventDefault();
        var $this = $(this);
        var action = $this.attr('action');

        if (action !== '') {
            var formData = new FormData(this);
            $.ajax({
                url: action,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $this.find('input[name=_token]').val() },
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'error') {
                        showAjaxMessage('error', response.msg || 'Something went wrong');
                    } else {
                        showAjaxMessage('success', response.msg || 'Deleted successfully');
                        $('#delete_modal').modal('hide');
                        setTimeout(function () { location.reload(); }, 500);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });
       
    

    $(document).on('change', '.status-toggle', function () {
    let id = $(this).data('id');
    let checkbox = $(this);
    let label = checkbox.closest('.form-check').find('label');

    $.ajax({
        url: "{{ url('admin/home-sections/status-update') }}/" + id,
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}"
        },
        success: function (res) {
            if (res.status === 'success') {
                showAjaxMessage('success', res.msg);

                if (checkbox.is(':checked')) {
                    label.text('active')
                         .removeClass('text-danger')
                         .addClass('text-success');
                } else {
                    label.text('inactive')
                         .removeClass('text-success')
                         .addClass('text-danger');
                }

            } else {
                showAjaxMessage('error', res.msg);
            }
        },
        error: function () {
            showAjaxMessage('error', 'Something went wrong');
        }
    });
});


    $(document).ready(function () {
        $('.order_number').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

   
</script>

    

   
   
    <script src="https://www.gstatic.com/charts/loader.js"></script>
@endpush
