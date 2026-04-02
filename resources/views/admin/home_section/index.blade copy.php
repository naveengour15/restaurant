@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">
            <!-- Start Content -->
            <div class="content">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">Home Sections<a href="{{ route('admin.home-sections.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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

                                <!-- column -->
                                <div class="dropdown">
                                    <a href="#" class="btn btn-icon btn-white" data-bs-toggle="dropdown" data-bs-auto-close="outside"><i class="icon-columns-3"></i></a>
                                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-end p-3 pb-0">
                                        <h5 class="mb-3">Column</h5>
                                        <div>
                                            <div id="drag-container">
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="title">
                                                        Title
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="type">
                                                        Type
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="display">
                                                        Display
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="order_number">
                                                        Order Number
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="status">
                                                        Status
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="actions">
                                                        Actions
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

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
                                                            type="checkbox"
                                                            class="form-check-input"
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

                                            <td data-column="actions">
                                                <a href="javascript:void(0);" onclick="editSection({{ $row->id }})"
                                                class="btn btn-icon btn-sm btn-white rounded-circle me-2">
                                                <i class="icon-pencil-line"></i>
                                                </a>

                                                <a href="javascript:void(0);" 
                                                onclick="confirmDelete('Delete this section?', '{{ url('admin/home-sections/delete/'.$row->id) }}')" 
                                                class="btn btn-icon btn-sm btn-white rounded-circle"
                                                data-bs-toggle="modal" data-bs-target="#delete_modal">
                                                <i class="icon-trash-2"></i>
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

         	<!-- Add Addon -->
             <div class="modal fade" id="add_addon">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4 pb-3">
                            <h4 class="modal-title">Add Home Section</h4>
                            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                        </div>
                        <form method="post" action="{{ route('admin.home-sections.store') }}" class="save-form" id="save-addon-form" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4 pt-1">
                             
                                <div class="mb-3">
                                    <label class="form-label">Title<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Type<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="type" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Display<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="display" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Order Number<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="order_number" required>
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
            <!-- Add Addon End -->

         	<!-- Edit Addon -->
             <div class="modal fade" id="edit_addon">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4 pb-3">
                            <h4 class="modal-title">Edit Addon</h4>
                            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                        </div>
                        <form method="post" action="" class="save-form" id="update-addon-form" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4 pt-1">
                                <input type="hidden" id="edit-addon-id" value="">
                               <?php /* <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                    <div class="avatar avatar-3xl border bg-light overflow-hidden">
                                        <i class="icon-images fs-28 text-dark" id="edit-addon-image-placeholder"></i>
                                        <img id="edit-addon-image-preview" src="" alt="Addon image preview" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                                    </div>
                                    <div>
                                        <label class="form-label">Addon Image<span class="text-danger"> *</span></label>
                                        <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                        <div class="d-flex align-items-center">
                                            <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                                <input type="file" id="edit-addon-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                                <i class="icon-pencil-line"></i>
                                            </div>
                                            <button type="button" id="edit-addon-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                        </div>
                                    </div>                                        
                                </div> */ ?>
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
                                    <input type="text" class="form-control" id="edit-addon-display" name="display" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Order Number<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" id="edit-addon-order-number" name="order_number" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                      <input type="text" class="form-control" id="edit-addon-status" name="status" required>
                                </div>
                                {{-- <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select" id="edit-addon-status" name="status" required>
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
            <!-- Edit Addon End -->

        <!-- Start Modal  -->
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
                        <form id="delete-addon-form" method="post" action="">
                            @csrf
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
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
                <form method="get" action="{{ url('admin/home-sections') }}" class="d-flex flex-column h-100">
                    <div>
                        <div class="mb-3">
                            <label class="form-label">Item</label>
                            
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Addon</label>
                            <select class="select" name="addon_name" id="filter-addon-id">
                                <option value="">All Addon</option>
                                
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
                        <a href="{{ url('admin/home-sections') }}" class="btn btn-light w-100">Reset</a>
                        <button type="submit" class="btn btn-primary w-100">Apply</button>
                    </div>

                </form>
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

        var addStoreUrl = "{{ url('admin/home-sections/store') }}";
        var editBaseUrl = "{{ url('admin/home-sections/edit') }}";
        var updateBaseUrl = "{{ url('admin/home-sections/update') }}";
        var fetchAddonByItemUrl = "{{ url('admin/home-sections/by-item') }}";
        var addonImageBaseUrl = "{{ asset('home-sections') }}";
        var addonImageSelectedByFile = false;
        var selectedFilterAddonName = "{{ (string)($data['filters']['addon_name'] ?? '') }}";

        function populateAddonFilterOptions(names, selectedAddonName) {
            var $home-sectionselect = $('#filter-addon-id');
            if (!$home-sectionselect.length) {
                return;
            }

            var html = '<option value="">All Addon</option>';
            (names || []).forEach(function (name) {
                if (typeof name === 'undefined' || name === null) {
                    return;
                }
                name = String(name);
                html += '<option value="' + $('<div/>').text(name).html() + '">' + $('<div/>').text(name).html() + '</option>';
            });

            $home-sectionselect.html(html);
            if (selectedAddonName) {
                $home-sectionselect.val(String(selectedAddonName));
            } else {
                $home-sectionselect.val('');
            }
            $home-sectionselect.trigger('change');
        }

        function fetchAddonFilterOptionsByItem(itemId, selectedAddonName) {
            $.ajax({
                url: fetchAddonByItemUrl,
                method: 'GET',
                dataType: 'json',
                data: { item_id: itemId || '' },
                success: function (response) {
                    if (response && response.status === 'success') {
                        populateAddonFilterOptions(response.data || [], selectedAddonName || '');
                        return;
                    }
                    populateAddonFilterOptions([], '');
                },
                error: function () {
                    populateAddonFilterOptions([], '');
                }
            });
        }

        function resetAddonImagePreview(inputSelector, previewSelector, placeholderSelector) {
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

        function setAddonImagePreview(previewSelector, placeholderSelector, src) {
            if (!src) {
                $(previewSelector).attr('src', '').addClass('d-none');
                $(placeholderSelector).removeClass('d-none');
                return;
            }
            $(previewSelector).attr('src', src).removeClass('d-none');
            $(placeholderSelector).addClass('d-none');
        }

        function handleAddonImageFileChange(inputSelector, previewSelector, placeholderSelector) {
            var input = $(inputSelector)[0];
            var file = input && input.files && input.files[0] ? input.files[0] : null;
            if (!file) {
                if (inputSelector === '#addon-image-input') {
                    addonImageSelectedByFile = false;
                    syncAddAddonImageFromItem();
                    return;
                }
                resetAddonImagePreview(inputSelector, previewSelector, placeholderSelector);
                return;
            }

            var maxSize = 5 * 1024 * 1024;
            if (file.size > maxSize) {
                showAjaxMessage('error', 'Image size not greater than 5 MB');
                resetAddonImagePreview(inputSelector, previewSelector, placeholderSelector);
                return;
            }

            if (!file.type || file.type.indexOf('image/') !== 0) {
                showAjaxMessage('error', 'Please select a valid image file');
                resetAddonImagePreview(inputSelector, previewSelector, placeholderSelector);
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                if (inputSelector === '#addon-image-input') {
                    addonImageSelectedByFile = true;
                }
                setAddonImagePreview(previewSelector, placeholderSelector, e.target.result);
            };
            reader.readAsDataURL(file);
        }

        function syncAddAddonImageFromItem() {
            if (addonImageSelectedByFile) {
                return;
            }
            var $selectedItem = $('#add-addon-item option:selected');
            var itemImage = $selectedItem.data('image-url') || '';
            setAddonImagePreview('#addon-image-preview', '#addon-image-placeholder', itemImage);
        }

        function formatAddonPrice(price) {
            var numeric = parseFloat(price);
            if (isNaN(numeric)) {
                return price || '0';
            }
            return numeric.toFixed(2).replace(/\.?0+$/, '');
        }

        function appendAddonRow(detail) {
            if (!detail || !detail.id) {
                return;
            }

            var itemName = detail.item_name || 'N/A';
            var addonName = detail.name || '';
            var priceText = formatAddonPrice(detail.price);
            var offerPriceText = formatAddonPrice(detail.offer_price);
            var statusText = detail.status || 'Active';
            var statusClass = statusText === 'Active' ? 'badge-soft-success' : 'badge-soft-danger';
            var deleteUrl = "{{ url('admin/home-sections/delete') }}/" + detail.id;

            var rowHtml = ''
                + '<tr>'
                + '  <td data-column="item">' + $('<div/>').text(itemName).html() + '</td>'
                + '  <td data-column="addon">' + $('<div/>').text(addonName).html() + '</td>'
                + '  <td data-column="price">Rs ' + $('<div/>').text(priceText).html() + '</td>'
                + '  <td data-column="offer_price">Rs ' + $('<div/>').text(offerPriceText).html() + '</td>'
                + '  <td data-column="status"><span class="badge ' + statusClass + '">' + $('<div/>').text(statusText).html() + '</span></td>'
                + '  <td data-column="actions">'
                + '      <a href="javascript:void(0);" onclick="editAddonPop(\'' + detail.id + '\')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>'
                + '      <a href="javascript:void(0);" onclick="confirmAddonDelete(\'You want to delete this addon?\', \'' + deleteUrl + '\')" class="btn btn-icon btn-sm btn-white rounded-circle" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2"></i></a>'
                + '  </td>'
                + '</tr>';

            $('.table tbody').prepend(rowHtml);
            applyAddonColumnVisibility(addonColumnPrefs || {});
            var currentOrder = loadAddonColumnOrder();
            if (currentOrder.length) {
                applyAddonColumnOrder(currentOrder);
            }
        }

        $(document).on('change', '#addon-image-input', function () {
            handleAddonImageFileChange('#addon-image-input', '#addon-image-preview', '#addon-image-placeholder');
        });

        $(document).on('change', '#add-addon-item', function () {
            syncAddAddonImageFromItem();
        });

        $(document).on('change', '#filter-item-id', function () {
            fetchAddonFilterOptionsByItem($(this).val(), '');
        });

        $(document).on('change', '#edit-addon-image-input', function () {
            handleAddonImageFileChange('#edit-addon-image-input', '#edit-addon-image-preview', '#edit-addon-image-placeholder');
        });

        $(document).on('click', '#addon-image-remove-button', function (e) {
            e.preventDefault();
            addonImageSelectedByFile = false;
            resetAddonImagePreview('#addon-image-input', '#addon-image-preview', '#addon-image-placeholder');
            syncAddAddonImageFromItem();
        });

        $(document).on('click', '#edit-addon-image-remove-button', function (e) {
            e.preventDefault();
            resetAddonImagePreview('#edit-addon-image-input', '#edit-addon-image-preview', '#edit-addon-image-placeholder');
        });

        $('#add_addon').on('hidden.bs.modal', function () {
            var form = document.getElementById('save-addon-form');
            if (form) {
                form.reset();
            }
            addonImageSelectedByFile = false;
            resetAddonImagePreview('#addon-image-input', '#addon-image-preview', '#addon-image-placeholder');
        });

        $('#edit_addon').on('hidden.bs.modal', function () {
            var form = document.getElementById('update-addon-form');
            if (form) {
                form.reset();
            }
            $('#edit-addon-id').val('');
            $('#update-addon-form').attr('action', '');
            resetAddonImagePreview('#edit-addon-image-input', '#edit-addon-image-preview', '#edit-addon-image-placeholder');
        });

        $(document).on('submit', '#save-addon-form', function (e) {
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
                            appendAddonRow(response.data || {});
                            $('#add_addon').modal('hide');
                        }
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });

        $(document).on('submit', '#update-addon-form', function (e) {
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
                            $('#edit_addon').modal('hide');
                            setTimeout(function () { location.reload(); }, 1000);
                        }
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });

        function editAddonPop(id)
        {
            if (id != '') {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method:"GET",
                    success:function(response) {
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
                        // $('#edit-addon-status').val(detail.status || 'Active').trigger('change');
                        $('#update-addon-form').attr('action', updateBaseUrl + '/' + id);

                        if (detail.image) {
                            setAddonImagePreview('#edit-addon-image-preview', '#edit-addon-image-placeholder', addonImageBaseUrl + '/' + detail.image);
                        } else {
                            setAddonImagePreview('#edit-addon-image-preview', '#edit-addon-image-placeholder', '');
                        }
                        $('#edit_addon').modal('show');
                    },
                    error:function(){
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }

        function confirmAddonDelete(message, deleteUrl)
        {
            $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
            $('#delete-addon-form').attr('action', deleteUrl || '');
        }

        $(document).on('submit', '#delete-addon-form', function (e) {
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

      
    </script>
@endpush
