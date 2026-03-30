@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Staffs <a href="{{ route('admin.staffs.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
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
                <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_staff"><i class="icon-circle-plus me-1"></i>Add New</a>
            </div>
        </div>

        <div class="card mb-0">
            <div class="card-body">
                <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                    <div class="search-input">
                        <span class="btn-searchset"><i class="icon-search fs-14"></i></span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">   
                        <a href="#" class="btn btn-white d-inline-flex align-items-center" data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas" aria-controls="filter-offcanvas">
                            <i class="icon-funnel me-2"></i>Filter
                        </a>   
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
                                <th>Name</th>
                                <th>Role</th>
                                <th>Phone Number</th>
                                <th>Email</th>
                                <th>Created at</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['list'] as $row)
                                @php

                                    $staffImage = asset('adminAssests/img/placeholder-img.jpg');
                                                                     
                                     if (is_array($row->image) && !empty($row->image[0])) {

                                        $staffImage = Storage::disk('s3')->url($row->image[0]);

                                         //$staffImage = Storage::disk('s3')->url($row->image[0]);
                                     } elseif (is_string($row->image) && !empty($row->image)) {
                                         $staffImage = Storage::disk('s3')->url($row->image);

                                     }
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="avatar avatar-rounded flex-shrink-0 me-2 js-view-staff" data-staff-id="{{ $row->id }}" data-bs-toggle="offcanvas" data-bs-target="#view_details">
                                                <img src="{{ $staffImage }}" alt="Staff" class="img-fluid">
                                            </a>
                                            <span>
                                                <h6 class="fs-14 fw-semibold mb-0"><a href="#"  data-staff-id="{{ $row->id }}" data-bs-toggle="offcanvas" data-bs-target="#view_details" class="js-view-staff">{{ trim(($row->first_name ?? '').' '.($row->last_name ?? '')) ?: 'N/A' }}</a></h6>
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $row->role->name ?? 'N/A' }}</td>
                                    <td>{{ $row->mobile_number ?: 'N/A' }}</td>
                                    <td>{{ $row->email ?: 'N/A' }}</td>
                                    <td>{{ $row->created_at ? date('d M Y', strtotime($row->created_at)) : 'N/A' }}</td>
                                    {{-- <td>
                                        @if($row->status === 'Active')
                                            <span class="badge badge-soft-success">Active</span>
                                        @else
                                            <span class="badge badge-soft-danger">Disabled</span>
                                        @endif
                                    </td> --}}

                                    <td>
                                    <form action="{{ route('admin.staffs.status.update', $row->id) }}" method="POST">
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
                                        <a href="javascript:void(0);" onclick="editStaffPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                        <a href="javascript:void(0);" onclick="confirmStaffDelete('You want to delete this staff?', '{{ url('admin/staffs/delete/'.$row->id) }}' , '{{ $staffImage }}')" class="btn btn-icon btn-sm btn-white rounded-circle" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2"></i></a>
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

    <div class="modal fade" id="add_staff">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Staff</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ route('admin.staffs.store') }}" id="save-staff-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                            <div class="avatar avatar-3xl border bg-light overflow-hidden">
                                <i class="icon-images fs-28 text-dark" id="staff-image-placeholder"></i>
                                <img id="staff-image-preview" src="" alt="Staff image preview" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                            </div>
                            <div>
                                <label class="form-label">Staff Image</label>
                                <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                <div class="d-flex align-items-center">
                                    <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                        <input type="file" id="staff-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                        <i class="icon-upload"></i>
                                    </div>
                                    <button type="button" id="staff-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2 text-danger"></i></button>
                                </div>
                            </div>                                        
                        </div>
                         <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">First Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="first_name" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone<span class="text-danger"> *</span></label>
                            <input type="number" class="form-control" name="mobile_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email<span class="text-danger"> *</span></label>
                            <input type="email" class="form-control" name="email" required>
                            <small class="text-muted">Staff will use this email to log in.</small>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Password<span class="text-danger"> *</span></label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password<span class="text-danger"> *</span></label>
                                    <input type="password" class="form-control" name="password_confirmation" required>
                                </div>
                            </div>
                        </div>
                       <?php /* <div class="row">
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
                        </div> */ ?>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Role<span class="text-danger"> *</span></label>
                                    <select class="form-control" name="role_id" id="role">
                                        <option value="">Select Role</option>
                                        @foreach(($data['roles'] ?? []) as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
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
                            <textarea class="form-control" name="address" rows="3" placeholder="Enter staff address"></textarea>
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

    <!-- Edit Staff -->
    <div class="modal fade" id="edit_staff">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Staff</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="" id="update-staff-form" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">             
                        <input type="hidden" id="edit-staff-id" value="">
                        <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                            <div class="avatar avatar-3xl avatar-rounded border bg-light overflow-hidden">
                                <i class="icon-images fs-28 text-dark" id="edit-staff-image-placeholder"></i>
                                <img id="edit-staff-image-preview" src="" alt="staff" class="img-fluid w-100 h-100 d-none" style="object-fit: cover;">
                            </div>
                            <div>
                                <label class="form-label">Staff Image</label>
                                <p class="fs-13 mb-3">Image should be with in 5 MB</p>
                                <div class="d-flex align-items-center">
                                    <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                        <input type="file" id="edit-staff-image-input" name="image" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                        <i class="icon-pencil-line"></i>
                                    </div>
                                    <button type="button" id="edit-staff-image-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                </div>
                            </div>                                        
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">First Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="first_name" id="edit-staff-first-name" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" id="edit-staff-last-name">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone<span class="text-danger"> *</span></label>
                            <input type="number" class="form-control" id="edit-staff-mobile-number" name="mobile_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email<span class="text-danger"> *</span></label>
                            <input type="email" class="form-control" id="edit-staff-email" name="email" required>
                            <small class="text-muted">This email is used for staff login.</small>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="edit-staff-password" name="password">
                                    <small class="text-muted">Leave blank to keep the current password.</small>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="edit-staff-password-confirmation" name="password_confirmation">
                                </div>
                            </div>
                        </div>

                        <?php /* 
                        <div class="row algin-items-center justify-content-center">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="edit-staff-dob"  name="dob">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                        <label class="form-label">Gender</label>
                                    <select class="select" id="edit-staff-gender" name="gender">
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        */  ?>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Role<span class="text-danger"> *</span></label>
                                    <select class="form-control" name="role_id" id="edit-staff-role" required>
                                        <option value="">Select Role</option>
                                        @foreach(($data['roles'] ?? []) as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select" id="edit-staff-status" name="status" required>
                                        <option value="Active">Active</option>
                                        <option value="InActive">InActive</option>
                                    </select>
                                </div>
                            </div> --}}
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" id="edit-address" rows="3" placeholder="Enter staff address"></textarea>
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
    <!-- Edit Staff End -->

    <!-- Start Modal  -->
    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mb-4">
                        <span class="avatar avatar-xxl rounded-circle bg-danger-subtle">
                            
                            <img id="delete-staff-image"  src="{{ asset('adminAssests/img/icons/trash-icon.svg') }}" alt="trash" class="img-fluid w-auto h-auto">
                                 {{-- <img src="{{ $staffImage }}" alt="trash" class="img-fluid w-auto h-auto"> --}}
                        </span>
                    </div>
                    <h4 class="mb-1">Delete Confirmation</h4>
                    <p class="mb-4 delete-message">Are you sure you want to delete?</p>
                    <form id="delete-staff-form" method="post" action="">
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
    <!-- Staff Details -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="view_details">
        <div class="offcanvas-header d-flex align-items-center justify-content-between border-bottom">
            <h4 class="offcanvas-title mb-0">Staff Details</h4>
            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
        </div>
        <form action="" class="d-flex flex-column overflow-y-auto h-100" onsubmit="return false;">
            <div class="offcanvas-body p-0">
                <div class="border-bottom p-4">
                    <div class="mb-4 d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center">
                            <span class="avatar avatar-xxl border me-3 flex-shrink-0">
                                <img id="view-staff-image" src="{{ asset('adminAssests/img/placeholder-img.jpg') }}" alt="staff" class="img-fluid">
                                   {{-- <img id="view-staff-image" src="{{ $staffImage }}" alt="staff" class="img-fluid"> --}}
                            </span>
                            <div>
                                <h6 class="fs-14 fw-semibold mb-0" id="view-staff-name">N/A</h6>
                                {{-- <h6 class="fs-14 fw-semibold mb-0" id="view-staff-last-name">N/A</h6> --}}
                                <p class="fs-13 mb-0">Staff ID : <span id="view-staff-code">N/A</span></p>
                            </div>
                        </div>
                        <span id="view-staff-status-badge" class="badge badge-soft-secondary">N/A</span>
                    </div>
                    <div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-mail text-dark me-1"></i>Email</span>
                            <span class="text-dark" id="view-staff-email">N/A</span>
                        </div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-phone text-dark me-1"></i>Phone</span>
                            <span class="text-dark" id="view-staff-phone">N/A</span>
                        </div>
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-user text-dark me-1"></i>Role</span>
                            <span class="text-dark" id="view-staff-role">N/A</span>
                        </div>
                        {{-- <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-calendar text-dark me-1"></i>Date of Birth</span>
                            <span class="text-dark" id="view-staff-dob">N/A</span>
                        </div> --}}
                        <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-map-pin-check-inside text-dark me-1"></i>Address</span>
                            <span class="text-wrap-1 text-dark" id="view-staff-address">N/A</span>
                        </div>
                        {{-- <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                            <span class="d-flex align-items-center"><i class="icon-world text-dark me-1"></i>Location</span>
                            <span class="text-dark" id="view-staff-location">N/A</span>
                        </div> --}}
                        {{-- <div class="d-sm-flex align-items-center justify-content-between gap-2 flex-wrap">
                            <span class="d-flex align-items-center"><i class="icon-user text-dark me-1"></i>Gender</span>
                            <span class="text-dark" id="view-staff-gender">N/A</span>
                        </div> --}}
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer d-flex align-items-center gap-2 pt-2 border-0">
                <button type="button" class="btn btn-dark d-flex align-items-center w-100" id="view-details-edit-btn"><i class="icon-pencil-line me-1"></i>Edit Staff</button>
            </div>
        </form>
    </div>
    <!-- End staff Details -->


   <div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
    <div class="offcanvas-header pb-0">
        <div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
            <h4 class="offcanvas-title mb-0">Filter</h4>
            <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="icon-x"></i>
            </button>
        </div>
    </div>

    <div class="offcanvas-body d-flex flex-column pt-3">
        <form method="get" action="{{ route('admin.staffs.index') }}" class="d-flex flex-column h-100">

            <input type="hidden" name="search" value="{{ $data['filters']['search'] ?? '' }}">
            <input type="hidden" name="sort" value="{{ $data['filters']['sort'] ?? 'newest' }}">

            <div>

                 <!-- Staff Filter -->
                <div class="mb-3">
                    <label class="form-label">Staff</label>

                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-white d-flex align-items-center justify-content-between w-100"
                           data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            Select Staff
                        </a>

                        <div class="dropdown-menu p-3 w-100">
                            <h6 class="fs-14 fw-semibold mb-3">Staff</h6>

                            <div class="vstack gap-2">
                                @foreach(($data['staffs'] ?? []) as $staff)
                                <label class="d-flex align-items-center gap-2">
                                    <input type="checkbox"
                                           name="staffs[]"
                                           value="{{ $staff->id }}"
                                           {{ in_array($staff->id, $data['filters']['staffs'] ?? []) ? 'checked' : '' }}>
                                    <span>{{ $staff->first_name }} {{ $staff->last_name }}</span>
                                </label>
                                @endforeach

                            </div>

                        </div>
                    </div>
                </div>


                <!-- Role Filter -->
                <div class="mb-3">
                    <label class="form-label">Role</label>

                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle btn btn-white d-flex align-items-center justify-content-between w-100"
                           data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            Select Role
                        </a>

                        <div class="dropdown-menu p-3 w-100">
                            <h6 class="fs-14 fw-semibold mb-3">Role</h6>

                            <div class="vstack gap-2">
                                @foreach(($data['roles'] ?? []) as $role)
                                <label class="d-flex align-items-center gap-2">
                                    <input type="checkbox"
                                           name="roles[]"
                                           value="{{ $role->id }}"
                                           {{ in_array($role->id, $data['filters']['roles'] ?? []) ? 'checked' : '' }}>
                                    <span>{{ $role->name }}</span>
                                </label>
                                @endforeach

                            </div>

                        </div>
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All Status</option>
                        <option value="Active" {{ ($data['filters']['status'] ?? '') === 'Active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="InActive" {{ ($data['filters']['status'] ?? '') === 'InActive' ? 'selected' : '' }}>
                            InActive
                        </option>
                    </select>
                </div>

            </div>

            <!-- Buttons -->
            <div class="d-flex align-items-center gap-2 mt-auto border-0">
                <a href="{{ route('admin.staffs.index') }}" class="btn btn-light w-100">Reset</a>
                <button type="submit" class="btn btn-primary w-100">Apply</button>
            </div>

        </form>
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

    function resetStaffImagePreview() {
        $('#staff-image-input').val('');
        $('#staff-image-preview').attr('src', '').addClass('d-none');
        $('#staff-image-placeholder').removeClass('d-none');
    }

    function setStaffImagePreview(src) {
        if (!src) {
            resetStaffImagePreview();
            return;
        }
        $('#staff-image-preview').attr('src', src).removeClass('d-none');
        $('#staff-image-placeholder').addClass('d-none');
    }

    $(document).on('change', '#staff-image-input', function () {
        var input = this;
        var file = input.files && input.files[0] ? input.files[0] : null;
        if (!file) {
            resetStaffImagePreview();
            return;
        }

        var maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            showAjaxMessage('error', 'Image size not greater than 5 MB');
            resetStaffImagePreview();
            return;
        }

        if (!file.type || file.type.indexOf('image/') !== 0) {
            showAjaxMessage('error', 'Please select a valid image file');
            resetStaffImagePreview();
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            setStaffImagePreview(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '#staff-image-remove-button', function (e) {
        e.preventDefault();
        resetStaffImagePreview();
    });

    function resetEditStaffmagePreview() {
        $('#edit-staff-image-input').val('');
        $('#edit-staff-image-preview').attr('src', '').addClass('d-none');
        $('#edit-staff-image-placeholder').removeClass('d-none');
    }

    function setEditStaffImagePreview(src) {
        if (!src) {
            resetEditStaffmagePreview();
            return;
        }
        $('#edit-staff-image-preview').attr('src', src).removeClass('d-none');
        $('#edit-staff-image-placeholder').addClass('d-none');
    }

    $(document).on('change', '#edit-staff-image-input', function () {
        var input = this;
        var file = input.files && input.files[0] ? input.files[0] : null;
        if (!file) {
            resetEditStaffmagePreview();
            return;
        }

        var maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            showAjaxMessage('error', 'Image size not greater than 5 MB');
            resetEditStaffmagePreview();
            return;
        }

        if (!file.type || file.type.indexOf('image/') !== 0) {
            showAjaxMessage('error', 'Please select a valid image file');
            resetEditStaffmagePreview();
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            setEditStaffImagePreview(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '#edit-staff-image-remove-button', function (e) {
        e.preventDefault();
        resetEditStaffmagePreview();
    });

    var staffEditBaseUrl = "{{ url('admin/staffs/edit') }}";
    var staffUpdateBaseUrl = "{{ url('admin/staffs/update') }}";
    // var staffImageBaseUrl = "{{ asset('staffs') }}";
    var staffImageBaseUrl = "{{ Storage::disk('s3')->url('') }}";
   
    var staffFallbackImageUrl = "{{ asset('adminAssests/img/placeholder-img.jpg') }}";
    var currentViewStaffId = '';

    function renderStateOptions($stateSelect, states, selectedStateId) {
        var options = '<option value="">Select State</option>';
        $.each(states || [], function (_, state) {
            var selected = String(selectedStateId || '') === String(state.id) ? ' selected' : '';
            options += '<option value="' + state.id + '"' + selected + '>' + state.name + '</option>';
        });
        $stateSelect.html(options);
    }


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

    function formatStaffCode(id) {
        var staffId = parseInt(id, 10);
        if (isNaN(staffId)) {
            return 'N/A';
        }
        return '#CHALOR' + String(staffId).padStart(4, '0');
    }

    function setViewStatusBadge(status) {
        var text = status || 'N/A';
        var badgeClass = 'badge badge-soft-secondary';
        if (status === 'Active') {
            badgeClass = 'badge badge-soft-success';
        } else if (status === 'InActive') {
            badgeClass = 'badge badge-soft-danger';
        }
        $('#view-staff-status-badge').attr('class', badgeClass).text(text);
    }

    function resetViewStaffDetails() {
        currentViewStaffId = '';
        $('#view-staff-image').attr('src', staffFallbackImageUrl);
        $('#view-staff-name').text('');
        // $('#view-staff-first-name').text('N/A');
        // $('#view-staff-last-name').text('N/A');
        $('#view-staff-code').text('N/A');
        $('#view-staff-email').text('N/A');
        $('#view-staff-phone').text('N/A');
        $('#view-staff-role').text('N/A');
        $('#view-staff-dob').text('N/A');
        $('#view-staff-address').text('N/A');
        $('#view-staff-location').text('N/A');
        $('#view-staff-gender').text('N/A');
        setViewStatusBadge('');
    }

    function openStaffDetails(id, staff_code) {
        if (!id) {
            resetViewStaffDetails();
            return;
        }

        currentViewStaffId = id;
        $('#view-staff-name').text('Loading...');
        // $('#view-staff-first-name').text('Loading...');
        // $('#view-staff-last-name').text('Loading...');
        $('#view-staff-code').text(formatStaffCode(id));

        $.ajax({
            url: staffEditBaseUrl + '/' + id,
            method: 'GET',
            success: function (response) {
                if (response.status === 'error') {
                    showAjaxMessage('error', response.msg || 'Staff not found');
                    resetViewStaffDetails();
                    return;
                }

                var detail = response.data || {};
                var imageName = '';
                if (Array.isArray(detail.image) && detail.image.length > 0) {
                    imageName = detail.image[0];
                }

                // var locationParts = [];
               
                //$('#view-staff-image').attr('src', imageName ? (staffImageBaseUrl + '/' + imageName) : staffFallbackImageUrl);
                $('#view-staff-image').attr('src', imageName ? (staffImageBaseUrl + imageName) : staffFallbackImageUrl);
                $('#view-staff-name').text(`${detail.first_name ?? ''} ${detail.last_name ?? ''}`.trim());
                $('#view-staff-role').text(detail.role_name || 'N/A');
                // $('#view-staff-first-name').text(detail.first_name || 'N/A');
                // $('#view-staff-last-name').text(detail.last_name || 'N/A');
                $('#view-staff-code').text(detail.staff_code || 'N/A');
                $('#view-staff-email').text(detail.email || 'N/A');
                $('#view-staff-phone').text(detail.mobile_number || 'N/A');
                $('#view-staff-dob').text(formatDateForView(detail.dob));
                $('#view-staff-address').text(detail.address || 'N/A');
                // $('#view-staff-location').text(locationParts.length ? locationParts.join(', ') : 'N/A');
                $('#view-staff-gender').text(detail.gender || 'N/A');
                setViewStatusBadge(detail.status || '');
            },
            error: function () {
                showAjaxMessage('error', 'Something went wrong');
                resetViewStaffDetails();
            }
        });
    }

    $(document).on('click', '.js-view-staff', function (e) {
        e.preventDefault();
        openStaffDetails($(this).data('staff-id') || '', $(this).data('staff-code') || '');
    });

    $(document).on('click', '#view-details-edit-btn', function () {
        if (!currentViewStaffId) {
            return;
        }
        if (window.bootstrap && window.bootstrap.Offcanvas) {
            var detailsOffcanvas = window.bootstrap.Offcanvas.getInstance(document.getElementById('view_details'));
            if (detailsOffcanvas) {
                detailsOffcanvas.hide();
            }
        }
        editStaffPop(String(currentViewStaffId));
    });

    function editStaffPop(id) {
        if (id !== '') {
            $.ajax({
                url: staffEditBaseUrl + '/' + id,
                method: 'GET',
                success: function (response) {
                    if (response.status === 'error') {
                        showAjaxMessage('error', response.msg || 'Staff not found');
                        return;
                    }

                    var detail = response.data || {};
                    var dobValue = '';
                    if (detail.dob) {
                        dobValue = String(detail.dob).substring(0, 10);
                    }
                    $('#edit-staff-id').val(detail.id || '');
                    $('#edit-staff-first-name').val(detail.first_name || '');
                    $('#edit-staff-last-name').val(detail.last_name || '');
                    $('#edit-staff-mobile-number').val(detail.mobile_number || '');
                    $('#edit-staff-email').val(detail.email || '');
                    $('#edit-staff-password').val('');
                    $('#edit-staff-password-confirmation').val('');
                    // $('#edit-staff-dob').val(dobValue);
                    $('#edit-staff-role').val(detail.role_id || '').trigger('change');
                    // $('#edit-staff-gender').val(detail.gender || '').trigger('change');
                    // $('#edit-staff-status').val(detail.status || 'Active').trigger('change');
            
                    $('#edit-address').val(detail.address || '');
                    $('#update-staff-form').attr('action', staffUpdateBaseUrl + '/' + id);

                    var imageName = '';
                    if (Array.isArray(detail.image) && detail.image.length > 0) {
                        imageName = detail.image[0];
                    }
                    if (imageName) {
                        // setEditStaffImagePreview(staffImageBaseUrl + '/' + imageName);
                        setEditStaffImagePreview(staffImageBaseUrl + imageName);
                    } else {
                        setEditStaffImagePreview('');
                    }

                    $('#edit_staff').modal('show');
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    }

    $(document).on('submit', '#update-staff-form', function (e) {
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
                        $('#edit_staff').modal('hide');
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
    function confirmStaffDelete(message, deleteUrl,image = '') {
        $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
        $('#delete-staff-form').attr('action', deleteUrl || '');

        $('#delete-staff-image').attr('src', image || defaultCustomerImage);
    }

    $(document).on('submit', '#delete-staff-form', function (e) {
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

    $(document).on('submit', '#save-staff-form', function (e) {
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
                        $('#add_staff').modal('hide');
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    $('#add_staff').on('hidden.bs.modal', function () {
        var form = document.getElementById('save-staff-form');
        if (form) {
            form.reset();
        }
        resetStaffImagePreview();
    });

    $('#edit_staff').on('hidden.bs.modal', function () {
        var form = document.getElementById('update-staff-form');
        if (form) {
            form.reset();
        }
        $('#edit-staff-id').val('');
        $('#update-staff-form').attr('action', '');
        resetEditStaffmagePreview();
    });

    $('#view_details').on('hidden.bs.offcanvas', function () {
        resetViewStaffDetails();
    });

</script>
@endpush
