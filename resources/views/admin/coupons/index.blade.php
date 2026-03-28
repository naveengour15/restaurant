@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
            <!-- Start Content -->
            <div class="content">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                    <div class="flex-grow-1">
                        <h3 class="mb-0">Coupons<a href="{{ url('admin/coupons') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2" title="Refresh"><i class="icon-refresh-ccw"></i></a></h3>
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
                        <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_coupon"><i class="icon-circle-plus me-1"></i>Add New</a>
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
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="coupon_code">
                                                        Coupon Code
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="valid_category">
                                                        Valid Category
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="discount_type">
                                                        Discount Type
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="discount_amount">
                                                        Discount Amount
                                                    </label>
                                                </div>
                                                <div class="mb-3 drag-item" draggable="true">
                                                    <label class="d-flex align-items-center">
                                                        <i class="icon-grip-vertical me-2"></i>
                                                        <input class="form-check-input m-0 me-2 column-toggle" type="checkbox" checked data-column="duration">
                                                        Duration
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
                                        <th data-column="coupon_code">Coupon Code</th>
                                        <th data-column="valid_category">Valid Category</th>
                                        <th data-column="discount_type">Discount Type</th>
                                        <th data-column="discount_amount">Discount Amount</th>
                                        <th data-column="duration">Duration</th>
                                        <th data-column="status">Status</th>
                                        <th data-column="actions">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @if(count($data['list'])>0)
                                    @foreach($data['list'] as $row)
                                        <tr>
                                            <td data-column="coupon_code">{{ $row->coupon_code }}</td>
                                            <td data-column="valid_category">{{ $row->category ? $row->category->category_name : 'N/A' }}</td>
                                            <td data-column="discount_type">{{ $row->discount_type }}</td>
                                            <td data-column="discount_amount">
                                                @if($row->discount_type === 'Percentage')
                                                    {{ rtrim(rtrim(number_format((float)$row->discount_amount, 2, '.', ''), '0'), '.') }}%
                                                @else
                                                    Rs {{ rtrim(rtrim(number_format((float)$row->discount_amount, 2, '.', ''), '0'), '.') }}
                                                @endif
                                            </td>
                                            <td data-column="duration">
                                                {{ $row->start_date ? date('d M Y', strtotime($row->start_date)) : '' }} - {{ $row->expiry_date ? date('d M Y', strtotime($row->expiry_date)) : '' }}
                                            </td>
                                            {{-- <td data-column="status">
                                                @if($row->status == 'Active')
                                                <span class="badge badge-soft-success">{{ $row->status }}</span>
                                                @else
                                                <span class="badge badge-soft-danger">{{ $row->status }}</span>
                                                @endif
                                            </td> --}}

                                            {{-- <td data-column="status">
                                                @if($row->status == 'Active')
                                                    <span class="badge badge-soft-success">{{ $row->status }}</span>
                                                @elseif($row->status == 'InActive')
                                                    <span class="badge badge-soft-danger">{{ $row->status }}</span>
                                                @else
                                                    <span class="badge badge-soft-secondary">{{ $row->status }}</span>
                                                @endif

                                                @if($row->status != 'Expired')
                                                    <button onclick="updateCouponStatus('{{ $row->id }}')" 
                                                            class="btn btn-sm btn-outline-primary ms-2">
                                                        Toggle
                                                    </button>
                                                @endif
                                            </td> --}}

                                            <td data-column="status">

                                            <div class="form-check form-switch">
                                                <input 
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    {{ $row->status == 'Active' ? 'checked' : '' }}
                                                    {{ $row->status == 'Expired' ? 'disabled' : '' }}
                                                    onchange="updateCouponStatus('{{ $row->id }}')"
                                                >

                                                <label class="form-check-label 
                                                    {{ $row->status == 'Active' ? 'text-success' : ($row->status == 'InActive' ? 'text-danger' : 'text-secondary') }}">
                                                    
                                                    {{ $row->status }}

                                                </label>
                                            </div>

                                        </td>
                                               <td data-column="actions">
                                                <a href="javascript:void(0);" onclick="viewCouponPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-eye"></i></a>
                                                
                                                @if($row->status != 'Expired')
                                                    <a href="javascript:void(0);" onclick="editCouponPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                                @else
                                                   <a href="javascript:void(0);" onclick="editDisable();" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>

                                                @endif

                                                
                                                <a href="javascript:void(0);" onclick="confirmCouponDelete('You want to delete this coupon?', '{{ url('admin/coupons/delete/'.$row->id) }}')" class="btn btn-icon btn-sm btn-white rounded-circle" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2"></i></a>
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

        <!-- Show Coupons -->
             <div class="modal fade" id="show_coupon">
                <div class="modal-dialog modal-dialog-centered modal-md">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4 pb-3">
                            <h4 class="modal-title">Coupon Code</h4>
                            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                        </div>
                        <div class="modal-body p-4 pt-1">
                            <div class="p-4 bg-light border rounded border-dashed d-flex align-items-center justify-content-between mb-3">
                                <h6 class="mb-0" id="copytext">-</h6>
                                <button type="button" class="copytoclipboard btn btn-icon btn-sm btn-white rounded-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy to Clipboard">
                                    <i class="icon-copy fw-semibold"></i>
                                </button>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                                <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Show Coupons End -->

         	<!-- Add Coupon -->
             <div class="modal fade" id="add_coupon">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4 pb-3">
                            <h4 class="modal-title">Add Coupon</h4>
                            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                        </div>
                        <form method="post" action="{{ url('admin/coupons/store') }}" class="save-form" id="save-coupon-form">
                            @csrf
                            <div class="modal-body p-4 pt-1">
                                <div class="mb-3">
                                    <label class="form-label">Coupon Code<span class="text-danger"> *</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="coupon_code" id="add-coupon-code" required>
                                        <button class="btn btn-outline-secondary" type="button" id="generate-coupon-code">Generate</button>
                                    </div>
                                    <small class="text-muted">You can generate automatically or manually.</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Valid Category<span class="text-danger"> *</span></label>
                                    <select class="select" name="category_id" required>
                                        <option value="">Select</option>
                                        @foreach($data['categories'] as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Discount Type<span class="text-danger"> *</span></label>
                                            <select class="select" name="discount_type" required>
                                                <option value="">Select</option>
                                                <option value="Percentage">Percentage</option>
                                                <option value="Fixed Amount">Fixed Amount</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Discount Amount<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="discount_amount" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Start Date<span class="text-danger ms-1">*</span></label>
                                            <div class="input-group w-auto input-group-flat">
                                                <input type="date" class="form-control start_date" name="start_date" id="start_date" required>
                                                {{-- <input type="date" class="form-control" name="start_date" data-provider="flatpickr" data-date-format="d/m/Y" placeholder="dd/mm/yyyy" required> --}}
                                                <!-- <span class="input-group-text">
                                                    <i class="icon-calendar-fold"></i>
                                                </span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Expiry Date<span class="text-danger ms-1">*</span></label>
                                            <div class="input-group w-auto input-group-flat">
                                                <input type="date" class="form-control expiry_date" name="expiry_date" data-provider="flatpickr" data-date-format="d/m/Y" placeholder="dd/mm/yyyy" required>
                                                <!-- <span class="input-group-text">
                                                    <i class="icon-calendar-fold"></i>
                                                </span> -->
                                            </div>
                                        </div>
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
            <!-- Add coupons End -->

         	<!-- Edit coupons -->
             <div class="modal fade" id="edit_coupon">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 p-4 pb-3">
                            <h4 class="modal-title">Edit Coupon</h4>
                            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                        </div>
                        <form method="post" action="" class="save-form" id="update-coupon-form">
                            @csrf
                            <div class="modal-body p-4 pt-1">
                                <input type="hidden" id="edit-coupon-id" value="">
                                <div class="mb-3">
                                    <label class="form-label">Coupon Code<span class="text-danger"> *</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="edit-coupon-code" name="coupon_code" required>
                                        <button class="btn btn-outline-secondary" type="button" id="generate-edit-coupon-code">Generate</button>
                                    </div>
                                    <small class="text-muted">You can generate automatically or manually.</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Valid Category<span class="text-danger"> *</span></label>
                                    <select class="select" id="edit-coupon-category" name="category_id" required>
                                        <option value="">Select</option>
                                        @foreach($data['categories'] as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Discount Type<span class="text-danger"> *</span></label>
                                            <select class="select" id="edit-coupon-discount-type" name="discount_type" required>
                                                <option value="">Select</option>
                                                <option value="Percentage">Percentage</option>
                                                <option value="Fixed Amount">Fixed Amount</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Discount Amount<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" id="edit-coupon-discount-amount" name="discount_amount" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Start Date<span class="text-danger ms-1">*</span></label>
                                            <div class="input-group w-auto input-group-flat">
                                                <input type="date" class="form-control start_date1" id="edit-coupon-start-date" name="start_date" data-provider="flatpickr" data-date-format="d/m/Y" placeholder="dd/mm/yyyy" required>
                                                <!-- <span class="input-group-text">
                                                    <i class="icon-calendar-fold"></i>
                                                </span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Expiry Date<span class="text-danger ms-1">*</span></label>
                                            <div class="input-group w-auto input-group-flat">
                                                <input type="date" class="form-control expiry_date1" id="edit-coupon-expiry-date" name="expiry_date" data-provider="flatpickr" data-date-format="d/m/Y" placeholder="dd/mm/yyyy" required>
                                                <!-- <span class="input-group-text">
                                                    <i class="icon-calendar-fold"></i>
                                                </span> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select" id="edit-coupon-status" name="status" required>
                                        <option value="Active">Active</option>
                                        <option value="InActive">InActive</option>
                                        <option value="Expired">Expired</option>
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
            <!-- Edit coupons End -->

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
                        <form id="delete-coupon-form" method="post" action="">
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
                <form method="get" action="{{ url('admin/coupons') }}" class="d-flex flex-column h-100">
                    <div>
                        <div class="mb-3">
                            <label class="form-label">Valid Category</label>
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
                            <label class="form-label">Discount Type</label>
                            <select class="select" name="discount_type">
                                <option value="">All Types</option>
                                <option value="Percentage" {{ ($data['filters']['discount_type'] ?? '') === 'Percentage' ? 'selected' : '' }}>Percentage</option>
                                <option value="Fixed Amount" {{ ($data['filters']['discount_type'] ?? '') === 'Fixed Amount' ? 'selected' : '' }}>Fixed Amount</option>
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
                        <a href="{{ url('admin/coupons') }}" class="btn btn-light w-100">Reset</a>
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

        var addStoreUrl = "{{ url('admin/coupons/store') }}";
        var editBaseUrl = "{{ url('admin/coupons/edit') }}";
        var updateBaseUrl = "{{ url('admin/coupons/update') }}";

        function copyTextToClipboard(text) {
            if (navigator.clipboard && window.isSecureContext) {
                return navigator.clipboard.writeText(text);
            }
            return new Promise(function (resolve, reject) {
                var input = document.createElement('textarea');
                input.value = text;
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.focus();
                input.select();
                try {
                    var ok = document.execCommand('copy');
                    document.body.removeChild(input);
                    if (ok) {
                        resolve();
                    } else {
                        reject(new Error('Copy command failed'));
                    }
                } catch (error) {
                    document.body.removeChild(input);
                    reject(error);
                }
            });
        }

        function getOrCreateTooltipInstance(element) {
            if (!element || typeof bootstrap === 'undefined' || !bootstrap.Tooltip) {
                return null;
            }
            return bootstrap.Tooltip.getInstance(element) || new bootstrap.Tooltip(element);
        }

        function setCopyTooltip(button, message) {
            if (!button) {
                return;
            }
            button.setAttribute('data-bs-original-title', message);
            button.setAttribute('title', message);
            var tooltip = getOrCreateTooltipInstance(button);
            if (tooltip) {
                tooltip.setContent({ '.tooltip-inner': message });
                tooltip.show();
                setTimeout(function () {
                    tooltip.hide();
                    tooltip.setContent({ '.tooltip-inner': 'Copy to Clipboard' });
                    button.setAttribute('data-bs-original-title', 'Copy to Clipboard');
                    button.setAttribute('title', 'Copy to Clipboard');
                }, 1200);
            }
        }

        $(document).on('click', '.copytoclipboard', function () {
            var button = this;
            var code = $.trim($('#copytext').text());
            if (!code || code === '-') {
                showAjaxMessage('error', 'No coupon code to copy');
                setCopyTooltip(button, 'No code');
                return;
            }

            copyTextToClipboard(code).then(function () {
                showAjaxMessage('success', 'Coupon code copied');
                setCopyTooltip(button, 'Copied');
            }).catch(function () {
                showAjaxMessage('error', 'Unable to copy coupon code');
                setCopyTooltip(button, 'Copy failed');
            });
        });

        $('#show_coupon').on('shown.bs.modal', function () {
            var button = document.querySelector('#show_coupon .copytoclipboard');
            if (button) {
                getOrCreateTooltipInstance(button);
            }
        });

        $('#add_coupon').on('hidden.bs.modal', function () {
            var form = document.getElementById('save-coupon-form');
            if (form) {
                form.reset();
            }
        });

        $('#edit_coupon').on('hidden.bs.modal', function () {
            var form = document.getElementById('update-coupon-form');
            if (form) {
                form.reset();
            }
            $('#edit-coupon-id').val('');
            $('#update-coupon-form').attr('action', '');
        });

        $(document).on('submit', '#save-coupon-form', function (e) {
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

        $(document).on('submit', '#update-coupon-form', function (e) {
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
                            $('#edit_coupon').modal('hide');
                            setTimeout(function () { location.reload(); }, 1000);
                        }
                    },
                    error: function () {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });

        function editCouponPop(id)
        {
            if (id != '') {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method:"GET",
                    success:function(response) {
                        if (response.status === 'error') {
                            showAjaxMessage('error', response.msg || 'Coupon not found');
                            return;
                        }

                        var detail = response.data || {};
                        $('#edit-coupon-id').val(detail.id || '');
                        $('#edit-coupon-code').val(detail.coupon_code || '');
                        $('#edit-coupon-category').val(detail.category_id || '').trigger('change');
                        $('#edit-coupon-discount-type').val(detail.discount_type || '').trigger('change');
                        $('#edit-coupon-discount-amount').val(detail.discount_amount || '');
                        $('#edit-coupon-start-date').val(detail.start_date || '');
                        $('#edit-coupon-expiry-date').val(detail.expiry_date || '');
                        // $('#edit-coupon-status').val(detail.status || 'Active').trigger('change');
                        $('#update-coupon-form').attr('action', updateBaseUrl + '/' + id);
                        $('#edit_coupon').modal('show');
                    },
                    error:function(){
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }

        function viewCouponPop(id)
        {
            if (id != '') {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method:"GET",
                    success:function(response) {
                        if (response.status === 'error') {
                            showAjaxMessage('error', response.msg || 'Coupon not found');
                            return;
                        }

                        var detail = response.data || {};
                        $('#copytext').text(detail.coupon_code || '-');
                        $('#show_coupon').modal('show');
                    },
                    error:function(){
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        }

        function confirmCouponDelete(message, deleteUrl)
        {
            $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
            $('#delete-coupon-form').attr('action', deleteUrl || '');
        }

        $(document).on('submit', '#delete-coupon-form', function (e) {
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

        function generateCouponCode() {
            var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            var length = 8;
            var code = '';
            for (var i = 0; i < length; i++) {
                code += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return code;
        }

        $(document).on('click', '#generate-coupon-code', function () {
            var $input = $('#add-coupon-code');
            $input.val(generateCouponCode()).trigger('change').focus();
        });

        $(document).on('click', '#generate-edit-coupon-code', function () {
            var $input = $('#edit-coupon-code');
            $input.val(generateCouponCode()).trigger('change').focus();
        });

        function applyCouponColumnVisibility(columns) {
            $('[data-column]').each(function () {
                var key = $(this).data('column');
                if (!key) {
                    return;
                }
                if (columns[key] === false) {
                    $(this).addClass('d-none');
                } else {
                    $(this).removeClass('d-none');
                }
            });
        }

        function loadCouponColumnPrefs() {
            try {
                var stored = localStorage.getItem('coupon_table_columns');
                if (stored) {
                    return JSON.parse(stored) || {};
                }
            } catch (e) {
            }
            return {};
        }

        function saveCouponColumnPrefs(columns) {
            try {
                localStorage.setItem('coupon_table_columns', JSON.stringify(columns));
            } catch (e) {
            }
        }

        var couponColumnPrefs = loadCouponColumnPrefs();
        $('.column-toggle').each(function () {
            var key = $(this).data('column');
            if (typeof couponColumnPrefs[key] !== 'undefined') {
                $(this).prop('checked', couponColumnPrefs[key]);
            } else {
                couponColumnPrefs[key] = $(this).is(':checked');
            }
        });
        applyCouponColumnVisibility(couponColumnPrefs);
        saveCouponColumnPrefs(couponColumnPrefs);

        $(document).on('change', '.column-toggle', function () {
            var key = $(this).data('column');
            couponColumnPrefs[key] = $(this).is(':checked');
            applyCouponColumnVisibility(couponColumnPrefs);
            saveCouponColumnPrefs(couponColumnPrefs);
        });
   
        document.getElementsByClassName("start_date")[0].min = new Date().toISOString().split("T")[0];
        document.getElementsByClassName("expiry_date")[0].min = new Date().toISOString().split("T")[0];
        // document.getElementsByClassName("start_date1")[0].min = new Date().toISOString().split("T")[0];
        document.getElementsByClassName("expiry_date1")[0].min = new Date().toISOString().split("T")[0];


        function editDisable() {
            alert("You cannot edit this");
        }
</script>

<script>

    // existing code...
function updateCouponStatus(id)
{
    $.ajax({
        url: "{{ url('admin/coupons/status') }}/" + id,
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}"
        },
        success: function(response) {
            if (response.status === 'success') {
                showAjaxMessage('success', response.msg);
                setTimeout(function () { location.reload(); }, 100);
            } else {
                showAjaxMessage('error', response.msg);
            }
        },
        error: function() {
            showAjaxMessage('error', 'Something went wrong');
        }
    });
}
</script>
@endpush


