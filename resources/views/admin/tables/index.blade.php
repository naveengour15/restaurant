@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Tables <a href="{{ route('admin.tables.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2" title="Refresh"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
         <form method="get" action="{{ route('admin.tables.index') }}" class="mb-0" id="table-search-form">
        <div class="input-group input-group-flat flex-nowrap" style="min-width: 260px;">
            <input type="hidden" name="floor_id" value="{{ $data['filters']['floor_id'] ?? '' }}">
            <input type="hidden" name="status" value="{{ $data['filters']['status'] ?? '' }}">
            <input type="text" class="form-control" placeholder="Search" name="search" id="table-search-input" value="{{ $data['filters']['search'] ?? '' }}" autocomplete="off">
            <span class="input-group-text">
                <i class="icon-search text-dark"></i>
            </span>
        </div>
        </form>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <a href="#" class="btn btn-white d-inline-flex align-items-center" data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas" aria-controls="filter-offcanvas">
                    <i class="icon-funnel me-2"></i>Filter
                </a>
                <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_table"><i class="icon-circle-plus me-1"></i>Add New</a>
            </div>
        </div>

        <div class="row">
            @forelse($data['list'] as $row)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            @php
                               $maxCapacity = $row->table_capacity ?? 0;
                            @endphp
                            <div class="bg-light rounded mb-3 tables-img">
                                <a href="javascript:void(0);">
                                    <img src="{{ asset('adminAssests/img/tables/'.$maxCapacity.'.png') }}" alt="table" class="img-fluid custom-line-img">
                                </a>
                            </div>
                            {{-- QR Code Display --}}
                            @if($row->qrcode)
                            <div class="border rounded p-2 text-center mb-3">
                                <p class="mb-1 fw-semibold">Scan QR</p>
                                <a  href="{{ $row->qrcode }}" download style="margin-left: 10px;" target="_blank">
                                    <img src="{{ $row->qrcode }}" alt="QR Code" class="qr-img" style="width:90px; height:90px;">
                                </a>
                                
                            </div>
                            @endif
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="fs-14 fw-semibold mb-1">
                                        <a href="javascript:void(0);" class="me-1">{{ $row->table_name }}</a>
                                        <span class="badge {{ $row->status === 'Available' ? 'badge-soft-success' : 'badge-soft-danger' }} fw-medium fs-10 mb-0">{{ $row->status }}</span>
                                    </h6>
                                    <div class="d-flex align-items-center">
                                        <p class="mb-0">
                                            <span class="border-end pe-2">Floor : {{ optional($row->floor)->floor_name ?? 'N/A' }}</span>
                                            <span class="border-end pe-2 ms-2">Capacity : {{ $row->table_capacity ?? 0 }}</span>
                                            @if($row->occupancy_minutes)
                                                <span class="ms-2">Avg&nbsp;Alot&nbsp;Time : {{ $row->occupancy_minutes }} min</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <a href="javascript:void(0);" class="table-menu" data-bs-toggle="dropdown">
                                        <i class="icon-ellipsis-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-split">
                                        <li><a href="javascript:void(0);" class="dropdown-item" onclick="editTablePop('{{ $row->id }}')"><i class="icon-pencil-line me-2"></i>Edit</a></li>
                                        <li><a href="javascript:void(0);" class="dropdown-item" onclick="confirmTableDelete('You want to delete this table?', '{{ url('admin/tables/delete/'.$row->id) }}')" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2 me-2"></i>Delete</a></li>

                                        @if($row->qrcode)
                                       <li>
                                            <a href="{{ $row->qrcode }}" download style="margin-left: 10px;" target="_blank">
                                                <i class="icon-download me-2"></i>QrCode
                                            </a>
                                        </li>
                                         @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border">No tables found.</div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal fade" id="add_table">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Table</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ url('admin/tables/store') }}" id="save-table-form">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3">
                            <label class="form-label">Table Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="table_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Floor<span class="text-danger"> *</span></label>
                            <select class="select" name="floor_id" required>
                                 <option value="">Select</option>
                                @if(!empty($data['floors']) && count($data['floors']) > 0)
                                    
                                    @foreach($data['floors'] as $floor)
                                        <option value="{{ $floor->id }}">{{ $floor->floor_name }}</option>
                                    @endforeach
                                @else 
                               

                                    {{-- 👇 fallback when no data --}}
                                    <option value="1" >1st</option>

                                @endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Max Capacity<span class="text-danger"> *</span></label>
                            <input type="number" class="form-control" name="table_capacity" min="1" max="20" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No of Guests</label>
                            <input type="number" class="form-control" name="no_of_guests" min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Avg Alot Time (Minutes)</label>
                            <input type="number" class="form-control" name="occupancy_minutes" min="1" placeholder="e.g. 120">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status<span class="text-danger"> *</span></label>
                            <select class="select" name="status" required>
                                <option value="">Select</option>
                                <option value="Available">Available</option>
                                <option value="Booked">Booked</option>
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

    <div class="modal fade" id="edit_table">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Table</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="" id="update-table-form">
                    @csrf
                    <input type="hidden" id="edit-table-id" value="">
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3">
                            <label class="form-label">Table Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="table_name" id="edit-table-name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Floor<span class="text-danger"> *</span></label>
                            <select class="select" name="floor_id" id="edit-floor-id" required>
                                <option value="">Select</option>
                                @foreach($data['floors'] as $floor)
                                    <option value="{{ $floor->id }}">{{ $floor->floor_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Max Capacity<span class="text-danger"> *</span></label>
                            <input type="number" class="form-control" name="table_capacity" id="edit-table-capacity" min="1" max="20" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No of Guests</label>
                            <input type="number" class="form-control" name="no_of_guests" id="edit-no-of-guests" min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Avg Alot Time (Minutes)</label>
                            <input type="number" class="form-control" name="occupancy_minutes" id="edit-occupancy-minutes" min="1" placeholder="e.g. 120">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status<span class="text-danger"> *</span></label>
                            <select class="select" name="status" id="edit-status" required>
                                <option value="Available">Available</option>
                                <option value="Booked">Booked</option>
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
                    <form id="delete-table-form" method="post" action="">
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

    <div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
        <div class="offcanvas-header pb-0">
            <div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
                <h4 class="offcanvas-title mb-0">Filter</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
            </div>
        </div>
        <div class="offcanvas-body d-flex flex-column pt-3">
            <form method="get" action="{{ url('admin/tables') }}" class="d-flex flex-column h-100">
                <input type="hidden" name="search" value="{{ $data['filters']['search'] ?? '' }}">
                <div>
                    <div class="mb-3">
                        <label class="form-label">Floor</label>
                        <select class="select" name="floor_id">
                            <option value="">All Floors</option>
                            @foreach($data['floors'] as $floor)
                                <option value="{{ $floor->id }}" {{ (string)($data['filters']['floor_id'] ?? '') === (string)$floor->id ? 'selected' : '' }}>{{ $floor->floor_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="select" name="status">
                            <option value="">All Status</option>
                            <option value="Available" {{ ($data['filters']['status'] ?? '') === 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Booked" {{ ($data['filters']['status'] ?? '') === 'Booked' ? 'selected' : '' }}>Booked</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 mt-auto border-0">
                    <a href="{{ url('admin/tables') }}" class="btn btn-light w-100">Reset</a>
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

    var tableEditBaseUrl = "{{ url('admin/tables/edit') }}";
    var tableUpdateBaseUrl = "{{ url('admin/tables/update') }}";

    $(document).on('submit', '#save-table-form', function (e) {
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
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    function editTablePop(id) {
        if (id !== '') {
            $.ajax({
                url: tableEditBaseUrl + '/' + id,
                method: 'GET',
                success: function (response) {
                    if (response.status === 'error') {
                        showAjaxMessage('error', response.msg || 'Table not found');
                        return;
                    }

                    var detail = response.data || {};

                    $('#edit-table-id').val(detail.id || '');
                    $('#edit-table-name').val(detail.table_name || '');
                    $('#edit-floor-id').val(detail.floor_id || '').trigger('change');
                    $('#edit-table-capacity').val(detail.table_capacity || '');
                    $('#edit-no-of-guests').val(detail.no_of_guests || '');
                    $('#edit-occupancy-minutes').val(detail.occupancy_minutes || '');
                    $('#edit-status').val(detail.status || 'Available').trigger('change');
                    $('#update-table-form').attr('action', tableUpdateBaseUrl + '/' + id);
                    $('#edit_table').modal('show');
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    }

    $(document).on('submit', '#update-table-form', function (e) {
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
                        $('#edit_table').modal('hide');
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    function confirmTableDelete(message, deleteUrl)
    {
        $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
        $('#delete-table-form').attr('action', deleteUrl || '');
    }

    $(document).on('submit', '#delete-table-form', function (e) {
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

    $('#add_table').on('hidden.bs.modal', function () {
        var form = document.getElementById('save-table-form');
        if (form) {
            form.reset();
        }
    });

    $('#edit_table').on('hidden.bs.modal', function () {
        var form = document.getElementById('update-table-form');
        if (form) {
            form.reset();
        }
        $('#edit-table-id').val('');
        $('#update-table-form').attr('action', '');
    });

    (function () {
        var $searchInput = $('#table-search-input');
        var $searchForm = $('#table-search-form');
        var debounceTimer = null;

        $searchInput.on('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                $searchForm.trigger('submit');
            }, 400);
        });
    })();
</script>
@endpush
