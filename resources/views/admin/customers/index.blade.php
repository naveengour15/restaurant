@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Customer <a href="{{ route('admin.customers.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <form method="get" action="{{ route('admin.customers.index') }}" class="mb-0" id="customer-search-form">
                    <input type="hidden" name="sort" value="{{ $data['filters']['sort'] ?? 'newest' }}">
                    <input type="hidden" name="status" value="{{ $data['filters']['status'] ?? '' }}">
                    <div class="input-group input-group-flat" style="min-width: 260px;">
                        <input type="text" class="form-control" name="search" id="customer-search-input" placeholder="Search" value="{{ $data['filters']['search'] ?? '' }}">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div>
                </form>
                <a href="#" class="btn btn-white d-inline-flex align-items-center" data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas" aria-controls="filter-offcanvas">
                    <i class="icon-funnel me-2"></i>Filter
                </a>
                <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-circle-plus me-1"></i>Add New</a>
            </div>
        </div>

        <div class="card mb-0">
            <div class="card-body">
                <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                    <div class="search-input">
                        <span class="btn-searchset"><i class="icon-search fs-14"></i></span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">      
                        
                        <!-- sort by -->
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                            Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3">
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'newest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">Newest</a></li>
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest</a></li>
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'ascending' ? 'active' : '' }}">Ascending</a></li>
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'descending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'descending' ? 'active' : '' }}">Descending</a></li>
                        </ul>
                        </div>
                    </div>
                </div>

                <!-- table start -->
                <div class="table-responsive table-nowrap">
                    <table class="table mb-0 border datatable">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Customer</th>
                                <th>Phone Number</th>
                                <th>Email</th>
                                <th>Created at</th>
                                <th>Total Orders</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['list'] as $row)
                                @php
                                    $customerImage = asset('adminAssests/img/placeholder-img.jpg');
                                    // if (is_array($row->image) && !empty($row->image[0])) {
                                    //     $customerImage = asset('customers/' . $row->image[0]);
                                    // }

                                     if (is_array($row->image) && !empty($row->image[0])) {
                                         $customerImage = Storage::disk('s3')->url($row->image[0]);
                                     } elseif (is_string($row->image) && !empty($row->image)) {
                                         $customerImage = Storage::disk('s3')->url($row->image);
                                     }
                                    $storeSortName = substr($row->tenant->name ?? '', 0, 4);
                                    $customerCode = '#' . strtoupper($storeSortName) . str_pad($row->id, 4, '0', STR_PAD_LEFT);

                                @endphp
                                <tr>
                                    <td>
                                        <a href="#" class="js-view-customer" data-customer-id="{{ $row->id }}" data-customer-code="{{ $customerCode }}" data-bs-toggle="offcanvas" data-bs-target="#view_details">{{ $customerCode }}</a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="avatar avatar-rounded flex-shrink-0 me-2 js-view-customer" data-customer-id="{{ $row->id }}" data-customer-code="{{ $customerCode }}" data-bs-toggle="offcanvas" data-bs-target="#view_details">
                                                <img src="{{ $customerImage }}" alt="category" class="img-fluid">
                                                 
                                            </a>
                                            <span>
                                                <h6 class="fs-14 fw-semibold mb-0"><a href="#" class="js-view-customer" data-customer-id="{{ $row->id }}" data-customer-code="{{ $customerCode }}" data-bs-toggle="offcanvas" data-bs-target="#view_details">{{ $row->name ?: 'N/A' }}</a></h6>
                                                <p class="mb-0">{{ $row->gender ?: '' }}</p>
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $row->mobile_number ?: 'N/A' }}</td>
                                    <td>{{ $row->email ?: 'N/A' }}</td>
                                    <td>{{ $row->created_at ? date('d M Y', strtotime($row->created_at)) : 'N/A' }}</td>
                                    <td><span class="badge bg-light text-dark fw-semibold">Orders : 00</span></td>
                                    <td>Rs 0</td>
                                    {{-- <td>
                                        @if($row->status === 'Active')
                                            <span class="badge badge-soft-success">Active</span>
                                        @else
                                            <span class="badge badge-soft-danger">Disabled</span>
                                        @endif
                                    </td> --}}

                                    <td>
                               <div class="form-check form-switch">
                                        <input 
                                            type="checkbox"
                                            class="form-check-input"
                                            {{ $row->status == 'Active' ? 'checked' : '' }}
                                            onchange="updateCustomerStatus('{{ $row->id }}', this)"
                                        >

                                        <label class="form-check-label 
                                            {{ $row->status == 'Active' ? 'text-success' : 'text-danger' }}">
                                            {{ $row->status }}
                                        </label>
                                    </div>
                            </td>
                                    <td>
                                        <a href="javascript:void(0);" onclick="editCustomerPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                        <a href="#" class="btn btn-icon btn-sm btn-white rounded-circle me-2 js-view-customer" data-customer-id="{{ $row->id }}" data-bs-toggle="offcanvas" data-bs-target="#view_details"><i class="icon-eye"></i></a>
                                        <a href="javascript:void(0);" onclick="confirmCustomerDelete('You want to delete this customer?', '{{ url('admin/customers/delete/'.$row->id) }}', '{{ is_array($row->image) ? ($row->image[0] ?? '') : $row->image }}')" class="btn btn-icon btn-sm btn-white rounded-circle" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2"></i></a> 
                                         
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- table end -->
            </div>

        </div>
    </div>

    <div class="modal fade" id="add_customer">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Customer</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ route('admin.customers.store') }}" id="save-customer-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                            <div class="avatar avatar-3xl border bg-light overflow-hidden">
                                <i class="icon-images fs-28 text-dark" id="customer-image-placeholder"></i>
                                <img id="customer-image-preview" src="" alt="Customer image preview" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                            </div>
                            <div>
                                <label class="form-label">Customer Image</label>
                                <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                <div class="d-flex align-items-center">
                                    <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                        <input type="file" id="customer-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                        <i class="icon-upload"></i>
                                    </div>
                                    <button type="button" id="customer-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2 text-danger"></i></button>
                                </div>
                            </div>                                        
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Customer Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="mobile_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" name="dob">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Gender</label>
                                    <select class="select" name="gender">
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6" style="display:none">
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <select class="form-control" name="country_id" id="country">
                                        <option value="">Select Country</option>
                                        @foreach(($data['countries'] ?? []) as $country)
                                            <option value="{{ $country->id }}" selected>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">State</label>
                                    <select class="form-control" name="state_id" id="state">
                                        <option value="">Select State</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">City</label>
                                    <select class="form-control" name="city_id" id="city">
                                        <option value="">Select City</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Status<span class="text-danger"> *</span></label>
                                    <select class="select" name="status" required>
                                        <option value="Active">Active</option>
                                        <option value="InActive">InActive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3" placeholder="Enter customer address"></textarea>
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

    <!-- Edit Customer -->
    <div class="modal fade" id="edit_customer">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Customer</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="" id="update-customer-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">             
                        <input type="hidden" id="edit-customer-id" value="">
                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                            <div class="avatar avatar-3xl avatar-rounded border bg-light overflow-hidden">
                                <i class="icon-images fs-28 text-dark" id="edit-customer-image-placeholder"></i>
                                <img id="edit-customer-image-preview" src="" alt="category" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                            </div>
                            <div>
                                <label class="form-label">Customer Image</label>
                                <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                <div class="d-flex align-items-center">
                                    <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                        <input type="file" id="edit-customer-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                        <i class="icon-pencil-line"></i>
                                    </div>
                                    <button type="button" id="edit-customer-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                </div>
                            </div>                                        
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Customer Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="edit-customer-name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="edit-customer-mobile-number" name="mobile_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit-customer-email" name="email">
                        </div>
                        <div class="row algin-items-center justify-content-center">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="edit-customer-dob"  name="dob">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                        <label class="form-label">Gender</label>
                                    <select class="select" id="edit-customer-gender" name="gender">
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6" style="display:none">
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <select class="form-control" name="country_id" id="edit-country">
                                        <option value="">Select Country</option>
                                        @foreach(($data['countries'] ?? []) as $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">State</label>
                                    <select class="form-control" name="state_id" id="edit-state">
                                        <option value="">Select State</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">City</label>
                                    <select class="form-control" name="city_id" id="edit-city">
                                        <option value="">Select City</option>
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select" id="edit-customer-status" name="status" required>
                                        <option value="Active">Active</option>
                                        <option value="InActive">InActive</option>
                                    </select>
                                </div>
                            </div> --}}
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" id="edit-address" rows="3" placeholder="Enter customer address"></textarea>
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
    <!-- Edit Customer End -->

    <!-- Start Modal  -->
    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mb-4">
                        <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                            <img id="delete-customer-image"  alt="trash" class="img-fluid w-auto h-auto">
                           {{-- <img src="{{ $customerImage ?? asset('adminAssests/img/placeholder-img.jpg') }}" alt="trash" class="img-fluid w-auto h-auto"> --}}
                    </div>
                    <h4 class="mb-1">Delete Confirmation</h4>
                    <p class="mb-4 delete-message">Are you sure you want to delete?</p>
                    <form id="delete-customer-form" method="post" action="">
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
    <!-- Customer Details -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="view_details">
        <div class="offcanvas-header d-flex align-items-center justify-content-between border-bottom">
            <h4 class="offcanvas-title mb-0">Customer Details</h4>
            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
        </div>
        <form action="" class="d-flex flex-column overflow-y-auto h-100" onsubmit="return false;">
            <div class="offcanvas-body p-0">
                <div class="border-bottom p-4">
                    <div class="mb-4 d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-xxl border me-3 flex-shrink-0">
                                {{-- <img id="view-customer-image" src="{{ asset('adminAssests/img/user.jpg') }}" alt="customer" class="img-fluid"> --}}
                                 <img id="view-customer-image" src="{{ $customerImage ?? asset('adminAssests/img/placeholder-img.jpg') }}" alt="customer" class="img-fluid">
                           
                            </span>
                            <div>
                                <h6 class="fs-14 fw-semibold mb-0" id="view-customer-name">N/A</h6>
                                <p class="fs-13 mb-0">Customer ID : <span id="view-customer-code">N/A</span></p>
                            </div>
                        </div>
                        <span id="view-customer-status-badge" class="badge badge-soft-secondary">N/A</span>
                    </div>
                    <div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-mail text-dark me-1"></i>Email</span>
                            <span class="text-dark" id="view-customer-email">N/A</span>
                        </div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-phone text-dark me-1"></i>Phone</span>
                            <span class="text-dark" id="view-customer-phone">N/A</span>
                        </div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-calendar text-dark me-1"></i>Date of Birth</span>
                            <span class="text-dark" id="view-customer-dob">N/A</span>
                        </div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-map-pin-check-inside text-dark me-1"></i>Address</span>
                            <span class="text-wrap-1 text-dark" id="view-customer-address">N/A</span>
                        </div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-world text-dark me-1"></i>Location</span>
                            <span class="text-dark" id="view-customer-location">N/A</span>
                        </div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap">
                            <span class="d-flex align-items-center"><i class="icon-user text-dark me-1"></i>Gender</span>
                            <span class="text-dark" id="view-customer-gender">N/A</span>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5>Orders</h5>
                    </div>
                    <div class="border p-3 rounded text-center text-muted" id="view-customer-orders-placeholder">
                        Orders details are not available yet.
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer d-flex align-items-center gap-2 pt-2 border-0">
                <button type="button" class="btn btn-dark d-flex align-items-center w-100" id="view-details-edit-btn"><i class="icon-pencil-line me-1"></i>Edit Customer</button>
            </div>
        </form>
    </div>
    <!-- End Customer Details -->


    <div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
        <div class="offcanvas-header pb-0">
            <div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
                <h4 class="offcanvas-title mb-0">Filter</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
            </div>
        </div>
        <div class="offcanvas-body d-flex flex-column pt-3">
            <form method="get" action="{{ route('admin.customers.index') }}" class="d-flex flex-column h-100">
                <input type="hidden" name="search" value="{{ $data['filters']['search'] ?? '' }}">
                <input type="hidden" name="sort" value="{{ $data['filters']['sort'] ?? 'newest' }}">
                <div>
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
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-light w-100">Reset</a>
                    <button type="submit" class="btn btn-primary w-100">Apply</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    function showAjaxMessage(type, message) {
        var cls = type === 'success' ? 'alert-success' : 'alert-danger';
        var $box = $('#ajax-message-box');

        if (!$box.length) {
            $('body').append('<div id="ajax-message-box" style="position:fixed;top:20px;right:20px;z-index:2000;min-width:280px;max-width:420px;"></div>');
            $box = $('#ajax-message-box');
        }

        var $alert = $('<div class="alert ' + cls + ' alert-dismissible fade show shadow-sm mb-2" role="alert">' +
            $('<div/>').text(message).html() +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>');

        $box.html($alert);
        setTimeout(function () {
            $alert.alert('close');
        }, 2500);
    }

    function resetCustomerImagePreview() {
        $('#customer-image-input').val('');
        $('#customer-image-preview').attr('src', '').addClass('d-none');
        $('#customer-image-placeholder').removeClass('d-none');
    }

    function setCustomerImagePreview(src) {
        if (!src) {
            resetCustomerImagePreview();
            return;
        }
        $('#customer-image-preview').attr('src', src).removeClass('d-none');
        $('#customer-image-placeholder').addClass('d-none');
    }

    $(document).on('change', '#customer-image-input', function () {
        var input = this;
        var file = input.files && input.files[0] ? input.files[0] : null;
        if (!file) {
            resetCustomerImagePreview();
            return;
        }

        var maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            showAjaxMessage('error', 'Image size not greater than 5 MB');
            resetCustomerImagePreview();
            return;
        }

        if (!file.type || file.type.indexOf('image/') !== 0) {
            showAjaxMessage('error', 'Please select a valid image file');
            resetCustomerImagePreview();
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            setCustomerImagePreview(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '#customer-image-remove-button', function (e) {
        e.preventDefault();
        resetCustomerImagePreview();
    });

    function resetEditCustomerImagePreview() {
        $('#edit-customer-image-input').val('');
        $('#edit-customer-image-preview').attr('src', '').addClass('d-none');
        $('#edit-customer-image-placeholder').removeClass('d-none');
    }

    function setEditCustomerImagePreview(src) {
        if (!src) {
            resetEditCustomerImagePreview();
            return;
        }
        $('#edit-customer-image-preview').attr('src', src).removeClass('d-none');
        $('#edit-customer-image-placeholder').addClass('d-none');
    }

    $(document).on('change', '#edit-customer-image-input', function () {
        var input = this;
        var file = input.files && input.files[0] ? input.files[0] : null;
        if (!file) {
            resetEditCustomerImagePreview();
            return;
        }

        var maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            showAjaxMessage('error', 'Image size not greater than 5 MB');
            resetEditCustomerImagePreview();
            return;
        }

        if (!file.type || file.type.indexOf('image/') !== 0) {
            showAjaxMessage('error', 'Please select a valid image file');
            resetEditCustomerImagePreview();
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            setEditCustomerImagePreview(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '#edit-customer-image-remove-button', function (e) {
        e.preventDefault();
        resetEditCustomerImagePreview();
    });

    var customerEditBaseUrl = "{{ url('admin/customers/edit') }}";
    var customerUpdateBaseUrl = "{{ url('admin/customers/update') }}";
    // var customerImageBaseUrl = "{{ asset('customers') }}";
     var customerImageBaseUrl = "{{ Storage::disk('s3')->url('') }}";
    var customerFallbackImageUrl = "{{ asset('adminAssests/img/user.jpg') }}";
    var statesBaseUrl = "{{ url('admin/get-states') }}";
    var citiesBaseUrl = "{{ url('admin/get-cities') }}";
    var currentViewCustomerId = '';

    function renderStateOptions($stateSelect, states, selectedStateId) {
        var options = '<option value="">Select State</option>';
        $.each(states || [], function (_, state) {
            var selected = String(selectedStateId || '') === String(state.id) ? ' selected' : '';
            options += '<option value="' + state.id + '"' + selected + '>' + state.name + '</option>';
        });
        $stateSelect.html(options);
    }

    function renderCityOptions($citySelect, cities, selectedCityId) {
        var options = '<option value="">Select City</option>';
        $.each(cities || [], function (_, city) {
            var selected = String(selectedCityId || '') === String(city.id) ? ' selected' : '';
            options += '<option value="' + city.id + '"' + selected + '>' + city.name + '</option>';
        });
        $citySelect.html(options);
    }

    function loadStates(countryId="101", $stateSelect, $citySelect, selectedStateId, selectedCityId) {
        renderStateOptions($stateSelect, [], '');
        renderCityOptions($citySelect, [], '');
        if (!countryId) {
            if (selectedStateId) {
                loadCities(selectedStateId, $citySelect, selectedCityId);
            }
            return;
        }

        $.ajax({
          //  url: statesBaseUrl + '/' + countryId,
            url: statesBaseUrl + '/' + 101,
            method: 'GET',
            dataType: 'json',
            success: function (states) {
                renderStateOptions($stateSelect, states, selectedStateId);
                if (selectedStateId) {
                    loadCities(selectedStateId, $citySelect, selectedCityId);
                }
            },
            error: function () {
                showAjaxMessage('error', 'Unable to load states');
            }
        });
    }

    function loadCities(stateId, $citySelect, selectedCityId) {
        renderCityOptions($citySelect, [], '');
        if (!stateId) {
            return;
        }

        $.ajax({
            url: citiesBaseUrl + '/' + stateId,
            method: 'GET',
            dataType: 'json',
            success: function (cities) {
                renderCityOptions($citySelect, cities, selectedCityId);
            },
            error: function () {
                showAjaxMessage('error', 'Unable to load cities');
            }
        });
    }

    // $(document).on('change', '#country', function () {
    //     loadStates($(this).val(), $('#state'), $('#city'), '', '');
    // });
     loadStates("101", $('#state'), $('#city'), '', '');

    $(document).on('change', '#state', function () {
        loadCities($(this).val(), $('#city'), '');
    });

    // $(document).on('change', '#edit-country', function () {
    //     loadStates($(this).val(), $('#edit-state'), $('#edit-city'), '', '');
    // });
    loadStates("101", $('#edit-state'), $('#edit-city'), '', '');

    $(document).on('change', '#edit-state', function () {
        loadCities($(this).val(), $('#edit-city'), '');
    });

    function formatDateForView(value) {
        if (!value) {
            return 'N/A';
        }
        var date = new Date(value);
        if (isNaN(date.getTime())) {
            return 'N/A';
        }
        var day = String(date.getDate()).padStart(2, '0');
        var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var month = monthNames[date.getMonth()];
        var year = date.getFullYear();
        return day + ' ' + month + ' ' + year;
    }

    function formatCustomerCode(id) {
        var customerId = parseInt(id, 10);
        if (isNaN(customerId)) {
            return 'N/A';
        }
        return '#CHALOR' + String(customerId).padStart(4, '0');
    }

    function setViewStatusBadge(status) {
        var text = status || 'N/A';
        var badgeClass = 'badge badge-soft-secondary';
        if (status === 'Active') {
            badgeClass = 'badge badge-soft-success';
        } else if (status === 'InActive') {
            badgeClass = 'badge badge-soft-danger';
        }
        $('#view-customer-status-badge').attr('class', badgeClass).text(text);
    }

    function resetViewCustomerDetails() {
        currentViewCustomerId = '';
        $('#view-customer-image').attr('src', customerFallbackImageUrl);
        $('#view-customer-name').text('N/A');
        $('#view-customer-code').text('N/A');
        $('#view-customer-email').text('N/A');
        $('#view-customer-phone').text('N/A');
        $('#view-customer-dob').text('N/A');
        $('#view-customer-address').text('N/A');
        $('#view-customer-location').text('N/A');
        $('#view-customer-gender').text('N/A');
        setViewStatusBadge('');
    }

    function openCustomerDetails(id, customer_code) {
        if (!id) {
            resetViewCustomerDetails();
            return;
        }

        currentViewCustomerId = id;
        $('#view-customer-name').text('Loading...');
        $('#view-customer-code').text(formatCustomerCode(id));

        $.ajax({
            url: customerEditBaseUrl + '/' + id,
            method: 'GET',
            success: function (response) {
                if (response.status === 'error') {
                    showAjaxMessage('error', response.msg || 'Customer not found');
                    resetViewCustomerDetails();
                    return;
                }

                var detail = response.data || {};
                var imageName = '';
                if (Array.isArray(detail.image) && detail.image.length > 0) {
                    imageName = detail.image[0];
                }

                var locationParts = [];
                if (detail.city_name) {
                    locationParts.push(detail.city_name);
                }
                if (detail.state_name) {
                    locationParts.push(detail.state_name);
                }
                if (detail.country_name) {
                    locationParts.push(detail.country_name);
                }

                $('#view-customer-image').attr('src', imageName ? (customerImageBaseUrl + imageName) : customerFallbackImageUrl);
                $('#view-customer-name').text(detail.name || 'N/A');
                $('#view-customer-code').text(detail.customer_code || 'N/A');
                $('#view-customer-email').text(detail.email || 'N/A');
                $('#view-customer-phone').text(detail.mobile_number || 'N/A');
                $('#view-customer-dob').text(formatDateForView(detail.dob));
                $('#view-customer-address').text(detail.address || 'N/A');
                $('#view-customer-location').text(locationParts.length ? locationParts.join(', ') : 'N/A');
                $('#view-customer-gender').text(detail.gender || 'N/A');
                setViewStatusBadge(detail.status || '');
            },
            error: function () {
                showAjaxMessage('error', 'Something went wrong');
                resetViewCustomerDetails();
            }
        });
    }

    $(document).on('click', '.js-view-customer', function (e) {
        e.preventDefault();
        openCustomerDetails($(this).data('customer-id') || '', $(this).data('customer-code') || '');
    });

    $(document).on('click', '#view-details-edit-btn', function () {
        if (!currentViewCustomerId) {
            return;
        }
        if (window.bootstrap && window.bootstrap.Offcanvas) {
            var detailsOffcanvas = window.bootstrap.Offcanvas.getInstance(document.getElementById('view_details'));
            if (detailsOffcanvas) {
                detailsOffcanvas.hide();
            }
        }
        editCustomerPop(String(currentViewCustomerId));
    });

    function editCustomerPop(id) {
        if (id !== '') {
            $.ajax({
                url: customerEditBaseUrl + '/' + id,
                method: 'GET',
                success: function (response) {
                    if (response.status === 'error') {
                        showAjaxMessage('error', response.msg || 'Customer not found');
                        return;
                    }

                    var detail = response.data || {};
                    var dobValue = '';
                    if (detail.dob) {
                        dobValue = String(detail.dob).substring(0, 10);
                    }
                    $('#edit-customer-id').val(detail.id || '');
                    $('#edit-customer-name').val(detail.name || '');
                    $('#edit-customer-mobile-number').val(detail.mobile_number || '');
                    $('#edit-customer-email').val(detail.email || '');
                    $('#edit-customer-dob').val(dobValue);
                    $('#edit-customer-gender').val(detail.gender || '').trigger('change');
                    // $('#edit-customer-status').val(detail.status || 'Active').trigger('change');
                    $('#edit-country').val(detail.country_id || '');
                    $('#edit-address').val(detail.address || '');
                    $('#update-customer-form').attr('action', customerUpdateBaseUrl + '/' + id);

                    loadStates(
                        //detail.country_id || '',
                        "101",
                        $('#edit-state'),
                        $('#edit-city'),
                        detail.state_id || '',
                        detail.city_id || ''
                    );

                    var imageName = '';
                    if (Array.isArray(detail.image) && detail.image.length > 0) {
                        imageName = detail.image[0];
                    }
                    if (imageName) {
                        setEditCustomerImagePreview(customerImageBaseUrl + imageName);
                    } else {
                        setEditCustomerImagePreview('');
                    }

                    $('#edit_customer').modal('show');
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    }

    $(document).on('submit', '#update-customer-form', function (e) {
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
                        showAjaxMessage('success', response.msg || 'Updated successfully');
                        $('#edit_customer').modal('hide');
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    var defaultCustomerImage = "{{ asset('adminAssests/img/placeholder-img.jpg') }}";
    function confirmCustomerDelete(message, deleteUrl,image = '') {
        $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
        $('#delete-customer-form').attr('action', deleteUrl || '');

     
         let imageUrl = image 
              ? (image.startsWith('http') ? image : customerImageBaseUrl + image) 
               : defaultCustomerImage;


        $('#delete-customer-image').attr('src', imageUrl);
    }

    $(document).on('submit', '#delete-customer-form', function (e) {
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

    $(document).on('submit', '#save-customer-form', function (e) {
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
                        showAjaxMessage('success', response.msg || 'Saved successfully');
                        $('#add_customer').modal('hide');
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    $('#add_customer').on('hidden.bs.modal', function () {
        var form = document.getElementById('save-customer-form');
        if (form) {
            form.reset();
        }
        renderStateOptions($('#state'), [], '');
        renderCityOptions($('#city'), [], '');
        resetCustomerImagePreview();
    });

    $('#edit_customer').on('hidden.bs.modal', function () {
        var form = document.getElementById('update-customer-form');
        if (form) {
            form.reset();
        }
        $('#edit-customer-id').val('');
        $('#update-customer-form').attr('action', '');
        renderStateOptions($('#edit-state'), [], '');
        renderCityOptions($('#edit-city'), [], '');
        resetEditCustomerImagePreview();
    });

    $('#view_details').on('hidden.bs.offcanvas', function () {
        resetViewCustomerDetails();
    });

    (function () {
        var $searchInput = $('#customer-search-input');
        var $searchForm = $('#customer-search-form');
        var debounceTimer = null;

        $searchInput.on('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                $searchForm.trigger('submit');
            }, 400);
        });
    })();


function updateCustomerStatus(id, el)
{
    $.ajax({
        url: "{{ url('admin/customers/status') }}/" + id,
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}"
        },
        success: function(response) {
            if (response.status === 'success') {
                showAjaxMessage('success', response.msg);

                // toggle label text instantly (without reload)
                let label = $(el).closest('.form-check').find('label');

                if ($(el).is(':checked')) {
                    label.text('Active').removeClass('text-danger').addClass('text-success');
                } else {
                    label.text('InActive').removeClass('text-success').addClass('text-danger');
                }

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

