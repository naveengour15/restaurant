@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">
    <!-- Start Content -->
    <div class="content">

        <!-- Page Header -->
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Addons<a href="{{ route('admin.addons.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="icon-upload me-1"></i>Export
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li>
                            <a href="#" class="dropdown-item rounded">Export as PDF</a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item rounded">Export as Excel</a>
                        </li>
                    </ul>
                </div>
                <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_addon"><i class="icon-circle-plus me-1"></i>Add New</a>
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
                        <a href="#" class="btn btn-white d-inline-flex align-items-center" data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas" aria-controls="filter-offcanvas">
                            <i class="icon-funnel me-2"></i>Filter
                        </a>

                        <!-- sort by -->
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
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
                                <th data-column="item">Item</th>
                                <th data-column="addon">Addon</th>
                                <th data-column="price">Price</th>
                                <th data-column="offer_price">Offer Price</th>
                                <th data-column="status">Status</th>
                                <th data-column="actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @if(count($data['list'])>0)
                            @foreach($data['list'] as $row)
                                <tr>
                                    <td data-column="item">{{ $row->item ? $row->item->item_name : 'N/A' }}</td>
                                    <td data-column="addon">{{ $row->name }}</td>
                                    <td data-column="price">Rs {{ rtrim(rtrim(number_format((float)$row->price, 2, '.', ''), '0'), '.') }}</td>
                                    <td data-column="offer_price">Rs {{ rtrim(rtrim(number_format((float)$row->offer_price, 2, '.', ''), '0'), '.') }}</td>
                                    <td>
                                        <form  action="{{ route('admin.addons.status.update', $row->id) }}" method="POST">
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
                                    <td data-column="actions">
                                        <a href="javascript:void(0);" onclick="editPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" onclick="confirmPopup('{{url('admin/addons/delete/'.$row->id)}}')" class="btn btn-icon btn-sm btn-white rounded-circle"><i class="icon-trash-2"></i></a>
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

<!-- ======================== End Page Content ========================= -->

<!-- Add Addon -->
<div class="modal fade" id="add_addon">
<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header border-0 p-4 pb-3">
            <h4 class="modal-title">Add Addon</h4>
            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
        </div>
        <form method="post" action="{{ route('admin.addons.store') }}" class="save-form-data" id="save-addon-form" enctype="multipart/form-data">
            @csrf
            <div class="modal-body p-4 pt-1">
                <div class="mb-3">
                    <label class="form-label">Item<span class="text-danger"> *</span></label>
                    <select class="select" id="add-addon-item" name="item_id" required>
                        <option value="">Select</option>
                        @foreach($data['items'] as $item)
                            <option value="{{ $item->id }}" data-image-url="{{ $item->image ? asset('items/'.$item->image) : asset('adminAssests/img/items/food-01.jpg') }}">{{ $item->item_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Addon<span class="text-danger"> *</span></label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price<span class="text-danger"> *</span></label>
                    <input type="text" class="form-control" name="price" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Offer Price<span class="text-danger"> *</span></label>
                    <input type="text" class="form-control" name="offer_price" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea rows="4" class="form-control" name="description"></textarea>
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
<!-- Add Addon End -->

<!-- Edit Addon -->
<div class="modal fade" id="edit_addon">
<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header border-0 p-4 pb-3">
            <h4 class="modal-title">Edit Addon</h4>
            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
        </div>
        <form method="post" action="" class="save-form-data" id="update-addon-form" enctype="multipart/form-data">
            @csrf
            <div class="modal-body p-4 pt-1">
                <input type="hidden" id="edit-addon-id" value="">
                <div class="mb-3">
                    <label class="form-label">Item<span class="text-danger"> *</span></label>
                    <select class="select" id="edit-addon-item" name="item_id" required>
                        <option value="">Select</option>
                        @foreach($data['items'] as $item)
                            <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Addon<span class="text-danger"> *</span></label>
                    <input type="text" class="form-control" id="edit-addon-name" name="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price<span class="text-danger"> *</span></label>
                    <input type="text" class="form-control" id="edit-addon-price" name="price" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Offer Price<span class="text-danger"> *</span></label>
                    <input type="text" class="form-control" id="edit-addon-offer-price" name="offer_price" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea rows="4" class="form-control" id="edit-addon-description" name="description"></textarea>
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
<!-- Edit Addon End -->

<!-- Start Filter -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
<div class="offcanvas-header pb-0">
<div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
    <h4 class="offcanvas-title mb-0">Filter</h4>
    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
</div>
</div>
<div class="offcanvas-body d-flex flex-column pt-3">
<form method="get" action="{{ url('admin/addons') }}" class="d-flex flex-column h-100">
    <div>
        <div class="mb-3">
            <label class="form-label">Item</label>
            <select class="select" name="item_id" id="filter-item-id">
                <option value="">All Items</option>
                @foreach($data['items'] as $item)
                    <option value="{{ $item->id }}" {{ (string)($data['filters']['item_id'] ?? '') === (string)$item->id ? 'selected' : '' }}>
                        {{ $item->item_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Addon</label>
            <select class="select" name="addon_name" id="filter-addon-id">
                <option value="">All Addon</option>
                @foreach($data['addons'] as $name)
                    <option value="{{ $name }}" {{ (string)($data['filters']['addon_name'] ?? '') === (string)$name ? 'selected' : '' }}>
                        {{ $name }}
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

    <div class="d-flex align-items-center gap-2 mt-auto border-0">
        <a href="{{ url('admin/addons') }}" class="btn btn-light w-100">Reset</a>
        <button type="submit" class="btn btn-primary w-100">Apply</button>
    </div>

</form>
</div>
</div>
<!-- End Filter -->

@endsection

@push('scripts')
<script type="text/javascript">
    var editBaseUrl = "{{ url('admin/addons/edit') }}";
    var updateBaseUrl = "{{ url('admin/addons/update') }}";
    var fetchAddonByItemUrl = "{{ url('admin/addons/by-item') }}";

    function editPop(id) {
        if (id != '') {
            $.ajax({
                url: editBaseUrl + '/' + id,
                method: "GET",
                success: function (response) {
                    if (response.status === 'error') {
                        showAjaxMessage('error', response.msg || 'Addon not found');
                        return;
                    }

                    var detail = response.data || {};
                    $('#edit-addon-id').val(detail.id || '');
                    $('#edit-addon-item').val(detail.item_id || '').trigger('change');
                    $('#edit-addon-name').val(detail.name || '');
                    $('#edit-addon-price').val(detail.price || '');
                    $('#edit-addon-offer-price').val(detail.offer_price || '');
                    $('#edit-addon-description').val(detail.description || '');
                    $('#update-addon-form').attr('action', updateBaseUrl + '/' + id);
                    $('#edit_addon').modal('show');
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    }

    $(document).on('change', '#filter-item-id', function () {
        var itemId = $(this).val();
        var $addonSelect = $('#filter-addon-id');
        
        if (itemId != '') {
            $.ajax({
                url: fetchAddonByItemUrl,
                method: 'GET',
                dataType: 'json',
                data: { item_id: itemId },
                success: function (response) {
                    var html = '<option value="">All Addon</option>';
                    if (response && response.status === 'success') {
                        (response.data || []).forEach(function (name) {
                            if (name) html += '<option value="' + name + '">' + name + '</option>';
                        });
                    }
                    $addonSelect.html(html).trigger('change');
                },
                error: function () {
                    $addonSelect.html('<option value="">All Addon</option>').trigger('change');
                }
            });
        } else {
            $addonSelect.html('<option value="">All Addon</option>').trigger('change');
        }
    });

    $('#edit_addon').on('hidden.bs.modal', function () {
        var form = document.getElementById('update-addon-form');
        if (form) form.reset();
        $('#edit-addon-id').val('');
        $('#update-addon-form').attr('action', '');
    });

</script>
@endpush
