@extends('admin.layouts.app')
@section('content')

    <div class="page-wrapper">
        <!-- Start Content -->
        <div class="content">
            <!-- Page Header -->
            <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Sub Categories <a href="{{ route('admin.sub-categories.index') }}"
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
                            <!-- sort by -->
                            <div class="dropdown">
                                <a href="javascript:void(0);"
                                    class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                                    data-bs-toggle="dropdown">
                                    Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">Newest</a>
                                    </li>
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest</a>
                                    </li>
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'ascending' ? 'active' : '' }}">Ascending</a>
                                    </li>
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'descending', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'descending' ? 'active' : '' }}">Descending</a>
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
                                    <th>Sub Category Name</th>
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
                                                    <h6 class="fs-14 fw-normal mb-0">{{ $row->category->category_name }}</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <h6 class="fs-14 fw-normal mb-0">{{ $row->sub_category_name }}</h6>
                                                </div>
                                            </td>
                                            <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>
                                            <td>
                                            <form action="{{ route('admin.sub-categories.status.update', $row->id) }}" method="POST">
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
                                            <a href="javascript:void(0);" onclick="editPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" onclick="confirmPopup('{{url('admin/sub-categories/delete/' . $row->id)}}')" class="btn btn-icon btn-sm btn-white rounded-circle">
                                            <i class="icon-trash-2"></i></a>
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

    <!-- ======================== End Page Content========================= -->

    <!-- Add Category -->
    <div class="modal fade" id="add_category">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Sub Category</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i
                            class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ route('admin.sub-categories.store') }}" class="save-form-data"
                    id="save-category-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3">
                            <label class="form-label">Category Name<span class="text-danger"> *</span></label>
                            <select name="category_id" class="form-control" required>
                                @foreach ($data['category'] as $row)
                                    <option value="{{ $row->id }}">{{ $row->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sub Category Name<span class="text-danger"> *</span></label>
                            <input type="text" name="sub_category_name" class="form-control" required>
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
                    <h4 class="modal-title">Edit Sub Category</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i
                            class="icon-x"></i></button>
                </div>
                <form method="post" action="" class="save-form-data" id="update-category-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <input type="hidden" id="edit-row-id" name="rowId" value="">
                        <div class="mb-3">
                            <label class="form-label">Category Name<span class="text-danger"> *</span></label>
                            <select id="edit-category-id" name="category_id" class="form-control" required>
                                @foreach ($data['category'] as $row)
                                    <option value="{{ $row->id }}">{{ $row->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sub Category Name<span class="text-danger"> *</span></label>
                            <input type="text" id="edit-category-name" name="sub_category_name" class="form-control"
                                required>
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
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i
                        class="icon-x"></i></button>
            </div>
        </div>
        <div class="offcanvas-body d-flex flex-column pt-3">
            <form method="get" action="{{ url('admin/sub-categories') }}" class="d-flex flex-column h-100">
                <div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="select" name="category_id">
                            <option value="">All Categories</option>
                            @foreach ($data['filter_sub_categories'] as $filterCategory)
                                <option value="{{ $filterCategory->id }}" {{ (string) ($data['filters']['category_id'] ?? '') === (string) $filterCategory->id ? 'selected' : '' }}>
                                    {{ $filterCategory->sub_category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="select" name="status">
                            <option value="">All Status</option>
                            <option value="Active" {{ ($data['filters']['status'] ?? '') === 'Active' ? 'selected' : '' }}>
                                Active</option>
                            <option value="InActive" {{ ($data['filters']['status'] ?? '') === 'InActive' ? 'selected' : '' }}>InActive</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 mt-auto">
                    <a href="{{ url('admin/sub-categories') }}" class="btn btn-light w-100">Reset</a>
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
        var editBaseUrl = "{{ url('admin/sub-categories/edit') }}";
        var updateBaseUrl = "{{ url('admin/sub-categories/update') }}";

        function editPop(id) {
            if (id != '') {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method: "GET",
                    success: function (response) {
                        if (response.status === 'error') {
                            showAjaxMessage('error', response.msg || 'Category not found');
                            return;
                        }
                        var detail = response.data || {};
                        $('#edit-row-id').val(detail.id || '');
                        $('#edit-category-id').val(detail.category_id || '');
                        $('#edit-category-name').val(detail.sub_category_name || '');
                        $('#edit-category-status').val(detail.status || 'active').trigger('change');
                        $('#update-category-form').attr('action', updateBaseUrl + '/' + id);
                        $('#edit_category').modal('show');
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }
    </script>
@endpush