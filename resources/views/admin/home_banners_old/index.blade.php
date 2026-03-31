@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">Home Banners <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
                        <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_category"><i class="icon-circle-plus me-1"></i>Add New</a>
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
                                        <th>Category</th>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                @if(count($data['list'])>0)
                                    @foreach($data['list'] as $row)
                                        <tr>
                                       <td>{{ $row->category ? $row->category->category_name : '-' }}</td>
                                        <td>{{ $row->name }}</td>
                                        <td>
                                            <form action="{{ route('admin.home_banners.status.update', $row->id) }}" method="POST">
                                                @csrf
                                        
                                                <div class="form-check form-switch">
                                                    <input 
                                                        class="form-check-input" 
                                                        type="checkbox" 
                                                        {{ $row->status == 'Active' ? 'checked' : '' }}
                                                        onchange="this.form.submit()"
                                                    >
                                        
                                                    <label class="form-check-label 
                                                        {{ $row->status == 'Active' ? 'text-success' : 'text-danger' }}">
                                                        
                                                        {{ $row->status }}
                                                    </label>
                                                </div>
                                            </form>
                                        </td>
 

                                        
                                        <td>
                                            <a href="javascript:void(0);" onclick="editPop('{{$row->id}}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" onclick="confirmPopup('You want to delete this category?', '{{ url('admin/home_banners/delete/'.$row->id) }}', '{{ $row->image }}')" class="btn btn-icon btn-sm btn-white rounded-circle" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2"></i></a>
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

       	<!-- Add Category -->
        <div class="modal fade" id="add_category">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Add Home Banners</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                        <form method="post" action="{{ route('admin.home_banners.store') }}" class="save-form" id="save-home-banner-form" enctype="multipart/form-data">                             
                                @csrf
                        <div class="modal-body p-4 pt-1">             
                            <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                <div class="avatar avatar-3xl border bg-light overflow-hidden" id="category-image-preview-box">
                                    <i class="icon-images fs-28 text-dark" id="category-image-placeholder"></i>
                                    <img id="category-image-preview" src="" alt="Home Banner image preview" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                                </div>
                                <div>
                                    <label class="form-label">Home Banner Image<span class="text-danger"> *</span></label>
                                    <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                    <div class="d-flex align-items-center">
                                        <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                            <input type="file" id="category-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                            <i class="icon-upload"></i>
                                        </div>
                                        <button type="button" id="category-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                    </div>
                                </div>                                        
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Name<span class="text-danger"> *</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                           
                                  <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Category <span class="text-danger">*</span></label>
                                        <select id="itemCreateCategory" name="category_id" class="select" required>
                                            <option value="">Select</option>
                                            @foreach ($data['categories'] as $category)
                                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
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
        <!-- Add Category End -->

        <!-- Edit Category -->

        
        <div class="modal fade" id="edit_home_banner">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Edit Home Banner</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                    <form method="post" action="" class="save-form" id="update-home-banner-form" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body p-4 pt-1">             
                            <input type="hidden" id="edit-row-id" name="rowId" value="">
                            <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                <div class="avatar avatar-3xl border bg-light overflow-hidden">
                                    <i class="icon-images fs-28 text-dark" id="edit-home-banner-image-placeholder"></i>
                                    <img id="edit-home-banner-image-preview" src="" alt="Home Banner image preview" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                                </div>
                                <div>
                                    <label class="form-label">Home Banner Image<span class="text-danger"> *</span></label>
                                    <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                    <div class="d-flex align-items-center">
                                        <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                            <input type="file" id="edit-home-banner-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                            <i class="icon-pencil-line"></i>
                                        </div>
                                        <button type="button" id="edit-home-banner-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                    </div>
                                </div>                                        
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Banner Name<span class="text-danger"> *</span></label>
                               <input type="text" id="edit-banner-name" name="name" class="form-control" required>
                            </div>


                            <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label">Category<span class="text-danger"> *</span></label>
                                            <select id="edit-category-id" name="category_id" class="select">
                                    <option value="">Select</option>
                                    @foreach ($data['categories'] as $category)
                                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                    @endforeach
                                </select>
                               </div>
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
                            <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                                <img id="delete-category-image" src="" alt="trash" class="img-fluid w-auto h-auto">
                            </span>
                        </div>
                        <h4 class="mb-1">Delete Confirmation</h4>
                        <p class="mb-4 delete-message">Are you sure you want to delete?</p>
                        <form id="delete-home-banners-form" method="post" action="">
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
                <form method="get" action="{{ url('admin/category') }}" class="d-flex flex-column h-100">
                    <div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="select" name="category_id">
                                <option value="">All home_banners</option>
                                @foreach($data['filter_home_banners'] as $filterCategory)
                                    <option value="{{ $filterCategory->id }}" {{ (string)($data['filters']['category_id'] ?? '') === (string)$filterCategory->id ? 'selected' : '' }}>
                                        {{ $filterCategory->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="select" name="status">
                                <option value="">All Status</option>
                                <option value="Active" {{ ($data['filters']['status'] ?? '') === 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="InActive" {{ ($data['filters']['status'] ?? '') === 'InActive' ? 'selected' : '' }}>InActive</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-auto">
                        <a href="{{ url('admin/category') }}" class="btn btn-light w-100">Reset</a>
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

        var addStoreUrl = "{{ url('admin/home_banners/store') }}";
        var editBaseUrl = "{{ url('admin/home_banners/edit') }}";
        var updateBaseUrl = "{{ url('admin/home_banners/update') }}";
        // var categoryImageBaseUrl = "{{ Storage::disk('s3')->url('') }}";
        var categoryImageBaseUrl = "{{ rtrim(Storage::disk('s3')->url(''), '/') }}/";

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

        $(document).on('change', '#home-banner-image-input', function () {
            handleImageFileChange('#home-banner-image-input', '#home-banner-image-preview', '#home-banner-image-placeholder');
        });

        $(document).on('change', '#edit-home-banner-image-input', function () {
            handleImageFileChange('#edit-home-banner-image-input', '#edit-home-banner-image-preview', '#edit-home-banner-image-placeholder');
        });

        $(document).on('click', '#home-banner-image-remove-button', function (e) {
            e.preventDefault();
            resetImagePreview('#home-banner-image-input', '#home-banner-image-preview', '#home-banner-image-placeholder');
        });

        $(document).on('click', '#edit-home-banner-image-remove-button', function (e) {
            e.preventDefault();
            resetImagePreview('#edit-home-banner-image-input', '#edit-home-banner-image-preview', '#edit-home-banner-image-placeholder');
        });

        $('#add_home_banners').on('hidden.bs.modal', function () {
            var form = document.getElementById('save-home-banner-form');
            if (form) {
                form.reset();
            }
            resetImagePreview('#home-banner-image-input', '#home-banner-image-preview', '#home-banner-image-placeholder');
        });

        $('#edit_home_banners').on('hidden.bs.modal', function () {
            var form = document.getElementById('update-home-banner-form');
            if (form) {
                form.reset();
            }
            $('#edit-row-id').val('');
            $('#update-home-banner-form').attr('action', '');
            resetImagePreview('#edit-home-banner-image-input', '#edit-home-banner-image-preview', '#edit-home-banner-image-placeholder');
        });

        $(document).on('submit', '#save-home-banner-form', function (e) {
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

        $(document).on('submit', '#update-home-banner-form', function (e) {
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
                            $('#edit_home_banner').modal('hide');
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
                            showAjaxMessage('error', response.msg || 'home-banner not found');
                            return;
                        }

                        var detail = response.data || {};
                        $('#edit-row-id').val(detail.id || '');
                         $('#edit-banner-name').val(detail.name || '');
                         $('#edit_category_id').val(detail.category_id).trigger('change');
                        $('#edit-category-id').val(detail.category_id || '').trigger('change');
                        $('#edit-category-status').val(detail.status || 'Active').trigger('change');
                        $('#update-home-banner-form').attr('action', updateBaseUrl + '/' + id);
                       
                        if (detail.image) {
                            let imageUrl = detail.image ? (detail.image.startsWith('http') ? detail.image : categoryImageBaseUrl + detail.image) : '';
                            setImagePreview('#edit-category-image-preview', '#edit-home-banner-image-placeholder', imageUrl);
                         //   setImagePreview('#edit-category-image-preview', '#edit-home-banner-image-placeholder', categoryImageBaseUrl + '/' + detail.image);
                        } else {
                            setImagePreview('#edit-category-image-preview', '#edit-home-banner-image-placeholder', '');
                        }

                        $('#edit_home_banners').modal('show');
                    },
                    error:function(){
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }

        var defaultImage = "{{ asset('adminAssests/img/category/category-01.png') }}";
        function confirmPopup(message, deleteUrl,image = '')
        {
            $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
            $('#delete-home-banners-form').attr('action', deleteUrl || '');
               let imageUrl = image 
              ? (image.startsWith('http') ? image : categoryImageBaseUrl + image) 
               : defaultImage;

            
              $('#delete-category-image').attr('src', imageUrl);
        }



    </script>

   
    
    <script src="https://www.gstatic.com/charts/loader.js"></script>
@endpush
