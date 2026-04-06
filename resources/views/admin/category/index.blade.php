@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <!-- Start Content -->
    <div class="content">
        <!-- Page Header -->
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Categories <a href="{{ route('admin.categories.index') }}" id="refreshCategories" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>No of Items</th>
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
                                        <div class="avatar avatar-sm avatar-rounded flex-shrink-0 me-2">
                                        @if($row->image)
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

                                <td>
                                    <form  action="{{ route('admin.categories.status.update', $row->id) }}" method="POST">
                                        @csrf
                                
                                        <div class="form-check form-switch">
                                            <input  class="form-check-input" type="checkbox"  {{ $row->status == 'Active' ? 'checked' : '' }} onchange="this.form.submit()">
                                
                                            <label class="form-check-label 
                                                {{ $row->status == 'Active' ? 'text-success' : 'text-danger' }}">
                                                
                                                {{ $row->status }}
                                            </label>
                                        </div>
                                    </form>
                                </td>
                                <td>
                                    <a href="javascript:void(0);" onclick="editPop('{{$row->id}}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                    <a href="javascript:void(0);" onclick="confirmPopup('{{url('admin/category/delete/'.$row->id)}}')" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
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
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
                <form method="post" action="{{ route('admin.categories.store') }}" class="save-form-data" id="save-category-form" enctype="multipart/form-data">                             
                        @csrf
                <div class="modal-body p-4 pt-1">             
                    <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                        <div class="avatar avatar-3xl border bg-light overflow-hidden" id="category-image-preview-box">
                            <i class="icon-images fs-28 text-dark" id="category-image-placeholder"></i>
                            <img id="category-image-preview" src="" alt="Category image preview" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                        </div>
                        <div>
                            <label class="form-label">Category Image<span class="text-danger"> *</span></label>
                            <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                            <div class="d-flex align-items-center">
                                <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                    <input type="file" id="category-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0" required>
                                    <i class="icon-upload"></i>
                                </div>
                                <button type="button" id="category-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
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
            <form method="post" action="" class="save-form-data" id="update-category-form" enctype="multipart/form-data">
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
                        <option value="">All Categories</option>
                        @foreach($data['filter_categories'] as $filterCategory)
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
<!-- End Filter -->

@endsection

@push('scripts')
    <!-- Must load custom.js if it works globally, but assume it's loaded in app.layout -->
    <script type="text/javascript">
        var editBaseUrl = "{{ url('admin/category/edit') }}";
        var updateBaseUrl = "{{ url('admin/category/update') }}";
        var categoryImageBaseUrl = "{{ rtrim(Storage::disk('s3')->url(''), '/') }}/";

        // Initialize Global Image Upload Feature
        initImageUpload('category-image');
        initImageUpload('edit-category-image');

        function editPop(id)
        {
            if(id!='')
            {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method:"GET",
                    success:function(response) {
                        if (response.status === 'error') {
                            showAjaxMessage('error', response.msg || 'Category not found');
                            return;
                        }

                        var detail = response.data || {};
                        $('#edit-row-id').val(detail.id || '');
                        $('#edit-category-name').val(detail.category_name || '');
                        $('#update-category-form').attr('action', updateBaseUrl + '/' + id);
                        $('#edit-start-time').val(formatTime(detail.start_time));
                        $('#edit-end-time').val(formatTime(detail.end_time));
                        let imageUrl = detail.image ? (detail.image.startsWith('http') ? detail.image : categoryImageBaseUrl + detail.image) : '';
                        togglePreview('edit-category-image', imageUrl);
                        $('#edit_category').modal('show');
                    },
                    error:function(){
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }


    </script>
@endpush
