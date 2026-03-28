@extends('admin.layouts.app')
@section('content')

    <div class="page-wrapper">

        <!-- Start Content -->
        <div class="content">

            <!-- Page Header -->
            <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Categories <a href="javascript:void(0);"
                            class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a>
                    </h3>
                </div>
                <div class="gap-2 d-flex align-items-center flex-wrap">
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                            data-bs-toggle="dropdown">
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
                    <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal"
                        data-bs-target="#add_category"><i class="icon-circle-plus me-1"></i>Add New</a>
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
                            <a href="javascript:void(0);" class="btn btn-white d-inline-flex align-items-center"
                                data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas"
                                aria-controls="filter-offcanvas">
                                <i class="icon-funnel me-2"></i>Filter
                            </a>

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
                    </div>

                       <!-- table start -->
                        <div class="table-responsive table-nowrap">
                            <table class="table mb-0 border datatable">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>No of Items</th>
                                        <th>Created On</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                @if (count($data['list']) > 0)
                                    @foreach ($data['list'] as $row)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm avatar-rounded flex-shrink-0 me-2">

                                                        {{--     @if ($row->image)
                                                    <img src="{{ Storage::disk('s3')->url($row->image) }}" alt="category" class="img-fluid">
                                                @endif --}}
                                               
                                                @if($row->image)
                                                    {{-- <img src="{{ asset('categories/'.$row->image) }}" alt="category" class="img-fluid"> --}}
                                                        <img src="{{ Storage::disk('s3')->url($row->image) }}" alt="category" class="img-fluid">
                                                @else
                                                    <img src="{{ asset('adminAssests/img/category/category-01.png') }}" alt="category" class="img-fluid">
                                                @endif  
                                                </div>
                                                <h6 class="fs-14 fw-normal mb-0">{{$row->category_name}}</h6>
                                            </div>
                                        </td>
                                        <td>{{ $row->start_time ? date('h:i A', strtotime($row->start_time)) : '-' }}</td>
                                        <td>{{ $row->end_time ? date('h:i A', strtotime($row->end_time)) : '-' }}</td>
                                        <td>{{ $row->total_items }}</td>
                                        <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>

                                                        @if ($row->image)
                                                            {{-- <img src="{{ asset('categories/'.$row->image) }}" alt="category" class="img-fluid"> --}}
                                                            <img src="{{ Storage::disk('s3')->url($row->image) }}"
                                                                alt="category" class="img-fluid">
                                                        @else
                                                            <img src="{{ asset('adminAssests/img/category/category-01.png') }}"
                                                                alt="category" class="img-fluid">
                                                        @endif
                                                    </div>
                                                    <h6 class="fs-14 fw-normal mb-0">{{ $row->category_name }}</h6>
                                                </div>
                                            </td>
                                            <td>{{ $row->main_category->name ?? '' }}</td>
                                            <td>{{ $row->total_items }}</td>
                                            <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>


                                            {{-- <td>
                                                @if ($row->status == 'Active')
                                                    <span class="badge badge-soft-success">{{ $row->status }}</span>
                                                @else
                                                    <span class="badge badge-soft-danger">{{ $row->status }}</span>
                                                @endif
                                            </td> --}}

                                            <td>
                                                <form action="{{ route('admin.categories.status.update', $row->id) }}"
                                                    method="POST">
                                                    @csrf

                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox"
                                                            {{ $row->status == 'Active' ? 'checked' : '' }}
                                                            onchange="this.form.submit()">

                                                        <label
                                                            class="form-check-label 
                                                           {{ $row->status == 'Active' ? 'text-success' : 'text-danger' }}">

                                                            {{ $row->status }}
                                                        </label>
                                                    </div>
                                                </form>
                                            </td>

                                            <td>
                                                <a href="javascript:void(0);" onclick="editPop('{{ $row->id }}')"
                                                    class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i
                                                        class="icon-pencil-line"></i></a>
                                                <a href="javascript:void(0);"
                                                    onclick="confirmPopup('You want to delete this category?', '{{ url('admin/category/delete/' . $row->id) }}')"
                                                    class="btn btn-icon btn-sm btn-white rounded-circle"
                                                    data-bs-toggle="modal" data-bs-target="#delete_modal"><i
                                                        class="icon-trash-2"></i></a>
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
                    <h4 class="modal-title">Add Category</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"
                        aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ route('admin.categories.store') }}" class="save-form"
                    id="save-category-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                            <div class="avatar avatar-3xl border bg-light overflow-hidden"
                                id="category-image-preview-box">
                                <i class="icon-images fs-28 text-dark" id="category-image-placeholder"></i>
                                <img id="category-image-preview" src="" alt="Category image preview"
                                    class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                            </div>
                            <div>
                                <label class="form-label">Category Image<span class="text-danger"> *</span></label>
                                <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                <div class="d-flex align-items-center">
                                    <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                        <input type="file" id="category-image-input" name="image" accept="image/*"
                                            class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                        <i class="icon-upload"></i>
                                    </div>
                                </div>                                        
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category Name<span class="text-danger"> *</span></label>
                                <input type="text" name="category_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="start_time" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" name="end_time" class="form-control">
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
        <div class="modal fade" id="edit_category">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 p-4 pb-3">
                        <h4 class="modal-title">Edit Category</h4>
                        <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                    </div>
                    <form method="post" action="" class="save-form" id="update-category-form" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body p-4 pt-1">             
                            <input type="hidden" id="edit-row-id" name="rowId" value="">
                            <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                <div class="avatar avatar-3xl border bg-light overflow-hidden">
                                    <i class="icon-images fs-28 text-dark" id="edit-category-image-placeholder"></i>
                                    <img id="edit-category-image-preview" src="" alt="Category image preview" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                                </div>
                                <div>
                                    <label class="form-label">Category Image<span class="text-danger"> *</span></label>
                                    <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                    <div class="d-flex align-items-center">
                                        <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                            <input type="file" id="edit-category-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                            <i class="icon-pencil-line"></i>
                                        </div>
                                        <button type="button" id="edit-category-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                    </div>
                                </div>                                        
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category Name<span class="text-danger"> *</span></label>
                                <input type="text" id="edit-category-name" name="category_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" id="edit-start-time" name="start_time" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" id="edit-end-time" name="end_time" class="form-control">
                            </div>
                            {{-- <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="select" id="edit-category-status" name="status" required>
                                    <option value="Active">Active</option>
                                    <option value="InActive">InActive</option>
                                </select>
                            </div> --}}
                            <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                                <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary w-100">Save</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Main Category<span class="text-danger"> *</span></label>
                            <select name="main_category_id" class="select" required>
                                <option value="">Select</option>
                                @foreach ($data['main_category'] as $mcategory)
                                    <option value="{{ $mcategory->id }}">{{ $mcategory->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category Name<span class="text-danger"> *</span></label>
                            <input type="text" name="category_name" class="form-control" required>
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
    <div class="modal fade" id="edit_category">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Category</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"
                        aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="" class="save-form" id="update-category-form"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <input type="hidden" id="edit-row-id" name="rowId" value="">
                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                            <div class="avatar avatar-3xl border bg-light overflow-hidden">
                                <i class="icon-images fs-28 text-dark" id="edit-category-image-placeholder"></i>
                                <img id="edit-category-image-preview" src="" alt="Category image preview"
                                    class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                            </div>
                            <div>
                                <label class="form-label">Category Image<span class="text-danger"> *</span></label>
                                <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                <div class="d-flex align-items-center">
                                    <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                        <input type="file" id="edit-category-image-input" name="image"
                                            accept="image/*"
                                            class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                        <i class="icon-pencil-line"></i>
                                    </div>
                                    <button type="button" id="edit-category-image-remove-button"
                                        class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i
                                            class="icon-trash-2"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Main Category<span class="text-danger"> *</span></label>
                            <select name="main_category_id" id="edit-main-category" class="select" required>
                                <option value="">Select</option>
                                @foreach ($data['main_category'] as $mcategory)
                                    <option value="{{ $mcategory->id }}">{{ $mcategory->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category Name<span class="text-danger"> *</span></label>
                            <input type="text" id="edit-category-name" name="category_name" class="form-control"
                                required>
                        </div>
                        {{-- <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="select" id="edit-category-status" name="status" required>
                                <option value="Active">Active</option>
                                <option value="InActive">InActive</option>
                            </select>
                        </div> --}}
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
                            <img src="{{ asset('adminAssests/img/icons/trash-icon.svg') }}" alt="trash"
                                class="img-fluid w-auto h-auto">
                        </span>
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
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas"
                    aria-label="Close"><i class="icon-x"></i></button>
            </div>
        </div>
        <div class="offcanvas-body d-flex flex-column pt-3">
            <form method="get" action="{{ url('admin/category') }}" class="d-flex flex-column h-100">
                <div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="select" name="category_id">
                            <option value="">All Categories</option>
                            @foreach ($data['filter_categories'] as $filterCategory)
                                <option value="{{ $filterCategory->id }}"
                                    {{ (string) ($data['filters']['category_id'] ?? '') === (string) $filterCategory->id ? 'selected' : '' }}>
                                    {{ $filterCategory->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="select" name="status">
                            <option value="">All Status</option>
                            <option value="Active"
                                {{ ($data['filters']['status'] ?? '') === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="InActive"
                                {{ ($data['filters']['status'] ?? '') === 'InActive' ? 'selected' : '' }}>InActive</option>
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
            setTimeout(function() {
                $alert.alert('close');
            }, 2500);
        }

        var addStoreUrl = "{{ url('admin/category/store') }}";
        var editBaseUrl = "{{ url('admin/category/edit') }}";
        var updateBaseUrl = "{{ url('admin/category/update') }}";
        var categoryImageBaseUrl = "{{ Storage::disk('s3')->url('') }}";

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
            reader.onload = function(e) {
                setImagePreview(previewSelector, placeholderSelector, e.target.result);
            };
            reader.readAsDataURL(file);
        }

        $(document).on('change', '#category-image-input', function() {
            handleImageFileChange('#category-image-input', '#category-image-preview',
            '#category-image-placeholder');
        });

        $(document).on('change', '#edit-category-image-input', function() {
            handleImageFileChange('#edit-category-image-input', '#edit-category-image-preview',
                '#edit-category-image-placeholder');
        });

        $(document).on('click', '#category-image-remove-button', function(e) {
            e.preventDefault();
            resetImagePreview('#category-image-input', '#category-image-preview', '#category-image-placeholder');
        });

        $(document).on('click', '#edit-category-image-remove-button', function(e) {
            e.preventDefault();
            resetImagePreview('#edit-category-image-input', '#edit-category-image-preview',
                '#edit-category-image-placeholder');
        });

        $('#add_category').on('hidden.bs.modal', function() {
            var form = document.getElementById('save-category-form');
            if (form) {
                form.reset();
            }
            resetImagePreview('#category-image-input', '#category-image-preview', '#category-image-placeholder');
        });

        $('#edit_category').on('hidden.bs.modal', function() {
            var form = document.getElementById('update-category-form');
            if (form) {
                form.reset();
            }
            $('#edit-row-id').val('');
            $('#update-category-form').attr('action', '');
            resetImagePreview('#edit-category-image-input', '#edit-category-image-preview',
                '#edit-category-image-placeholder');
        });

        $(document).on('submit', '#save-category-form', function(e) {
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
                    headers: {
                        'X-CSRF-TOKEN': $this.find('input[name=_token]').val()
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'error') {
                            showAjaxMessage('error', response.msg || 'Something went wrong');
                        } else {
                            showAjaxMessage('success', response.msg || 'Saved successfully');
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function() {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });

        $(document).on('submit', '#update-category-form', function(e) {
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
                    headers: {
                        'X-CSRF-TOKEN': $this.find('input[name=_token]').val()
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'error') {
                            showAjaxMessage('error', response.msg || 'Something went wrong');
                        } else {
                            showAjaxMessage('success', response.msg || 'Updated successfully');
                            $('#edit_category').modal('hide');
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function() {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });

        function editPop(id) {
            if (id != '') {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method: "GET",
                    success: function(response) {
                        if (response.status === 'error') {
                            showAjaxMessage('error', response.msg || 'Category not found');
                            return;
                        }

                        var detail = response.data || {};
                        $('#edit-row-id').val(detail.id || '');
                        $('#edit-category-name').val(detail.category_name || '');
                        $('#edit-category-status').val(detail.status || 'Active').trigger('change');
                        $('#edit-main-category').val(String(detail.main_category_id || '')).trigger('change');
                        $('#update-category-form').attr('action', updateBaseUrl + '/' + id);
                        $('#edit-start-time').val(formatTime(detail.start_time));
                        $('#edit-end-time').val(formatTime(detail.end_time));
                        if (detail.image) {
                            setImagePreview('#edit-category-image-preview', '#edit-category-image-placeholder',
                                categoryImageBaseUrl + '/' + detail.image);
                        } else {
                            setImagePreview('#edit-category-image-preview', '#edit-category-image-placeholder',
                                '');
                        }

                        $('#edit_category').modal('show');
                    },
                    error: function() {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }

        function confirmPopup(message, deleteUrl) {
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
