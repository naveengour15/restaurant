@extends('admin.layouts.app')
@section('content')

@php
    $defaultStatusOption = $data['status_options'][0] ?? 'Booked';
@endphp

<div class="page-wrapper">
    <div class="content">

        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Table Reservations <a href="{{ route('admin.table-reservations.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <form method="get" action="{{ route('admin.table-reservations.index') }}" class="mb-0" id="table-reservations-search-form">
                    <div class="input-group input-group-flat flex-nowrap" style="min-width: 260px;">
                        <input type="text" class="form-control" placeholder="Search" name="search" id="table-reservations-search-input" value="{{ $data['filters']['search'] ?? '' }}" autocomplete="off">
                        <span class="input-group-text">
                            <i class="icon-search text-dark"></i>
                        </span>
                    </div>
                </form>
                <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_reservation"><i class="icon-circle-plus me-1"></i>Add New</a>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div class="dropdown">
                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                    Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-3">
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">Newest Created</a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest Created</a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'reserve-desc', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'reserve-desc' ? 'active' : '' }}">Reservation Latest</a>
                    </li>
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'reserve-asc', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'reserve-asc' ? 'active' : '' }}">Reservation Oldest</a>
                    </li>
                </ul>
            </div>
            <div class="d-none d-sm-flex align-items-center gap-2">
                <span class="text-muted small">Showing {{ $data['list']->count() }} reservation(s)</span>
            </div>
        </div>

        <div class="row">
            @if($data['list']->isEmpty())
                <div class="col-12">
                    <div class="alert alert-light border">No reservations found.</div>
                </div>
            @else
                @foreach($data['list'] as $row)
                    @php
                        $reserveDate = $row->reserve_datetime;
                        $statusClasses = [
                            'Booked' => 'badge-soft-success',
                            'Cancelled' => 'badge-soft-danger',
                            'Paid' => 'badge-soft-purple',
                        ];
                    @endphp
                    <div class="col-xxl-4 col-xl-6 col-sm-6">
                      <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                                <div class="bg-dark reservation-date rounded p-2 text-center flex-shrink-0">
                                    <p class="text-white fw-semibold mb-0 position-relative">{{ $reserveDate?->format('M d') ?? 'TBA' }}  <span class="fs-13 fw-normal d-block mt-1">{{ $reserveDate?->format('Y') ?? '' }}</span></p>
                                </div>
                                <div>
                                    <h6 class="mb-2 fw-semibold">{{ optional($row->customer)->name ?? 'Guest #' . $row->id }}</h6>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <p class="d-flex align-items-center mb-0"><i class="icon-clock me-1 text-dark me-1"></i> {{ $reserveDate?->format('h:i A') ?? '---' }} </p>
                                        <span class="even-line"></span>
                                        <p class="d-flex align-items-center mb-0"><i class="icon-sofa me-1 text-dark me-1"></i> Table : {{ optional($row->table)->table_capacity ?? 'Unassigned' }} </p>
                                        <span class="even-line"></span>
                                        <p class="d-flex align-items-center mb-0"><i class="icon-users-round me-1 text-dark me-1"></i> Guests : {{ $row->no_of_guests ?? 0 }} </p>
                                    </div>
                                </div>
                            </div>
                            @php
                                if ($row->status == "Cancelled") {
                                    $statusMsg = 'error';
                                } else {
                                    $statusMsg = 'success';
                                }
                            @endphp
                            <div class="mb-3 pb-3 border-bottom-dashed">
                                <p class="mb-3 d-flex align-items-center justify-content-between gap-2 flex-wrap">Created on <span class="text-dark">{{ optional($row->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</span></p>
                                <p class="mb-0 d-flex align-items-center justify-content-between gap-2 flex-wrap">Status <span class="badge badge-soft-success">{{$row->status}}</span></p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                @if($row->notes)
                                    <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#reservation-note-{{ $row->id }}" aria-expanded="false" aria-controls="reservation-note-{{ $row->id }}">
                                        View Note
                                    </button>
                                    <div class="collapse mt-2 small text-muted" id="reservation-note-{{ $row->id }}">
                                        {{ \Illuminate\Support\Str::limit($row->notes, 150) }}
                                    </div>
                                @else
                                 <span class="text-muted small">No Note</span>
                                @endif

                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2 ms-auto">
                                        <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle text-dark" onclick="editReservationPop('{{ $row->id }}')"><i class="icon-pencil-line"></i></a>
                                        <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-white rounded-circle text-danger" data-bs-toggle="modal" data-bs-target="#delete_modal" onclick="confirmReservationDelete('You want to delete this reservation?', '{{ url('admin/table-reservations/delete/' . $row->id) }}')"><i class="icon-trash-2"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                      </div>
                    </div>
                @endforeach
            @endif
        </div>

    </div>
</div>

<!-- Add reservation modal -->
<div class="modal fade" id="add_reservation">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Add Reservation</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ url('admin/table-reservations/store') }}" id="save-reservation-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-lg-12">
                            <label class="form-label">Customer <span class="text-danger"> *</span></label>
                            <div class="input-item d-flex align-items-center gap-2">
                                <select class="form-select js-select2" name="customer_id" id="add-customer" required>
                                    <option value="">Select customer</option>
                                    @foreach($data['customers'] ?? [] as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} @if($customer->mobile_number) ({{ $customer->mobile_number }}) @endif</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#add_customer"><i class="icon-plus"></i></button>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Reserve Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="reserve_datetime" id="add-reserve-datetime" required>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Table <span class="text-danger">*</span></label>
                            <select class="form-select" name="table_id" id="add-table" required>
                                <option value="">Select table</option>
                                @foreach($data['tables'] ?? [] as $table)
                                    <option value="{{ $table->id }}">{{ $table->table_name }} ({{ $table->table_capacity ?? '0' }} seats)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">No of Guests <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="no_of_guests" min="1" required>
                        </div>
                        {{-- <div class="col-lg-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="">Select</option>
                                @foreach($data['status_options'] ?? [] as $statusOption)
                                    <option value="{{ $statusOption }}">{{ $statusOption }}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="col-lg-6">
                            <label class="form-label">Advance Amount</label>
                            <input type="number" class="form-control" name="advance_amount" min="0">
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label">Notes</label>
                            <textarea rows="4" class="form-control" name="notes"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary w-100 m-0" form="save-reservation-form">Save Reservation</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit reservation modal -->
<div class="modal fade" id="edit_reservation">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Edit Reservation</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <div class="modal-body">
                <form method="post" action="" id="update-reservation-form">
                    @csrf
                    <input type="hidden" id="edit-reservation-id" name="reservation_id">
                    <div class="row g-3">
                        <div class="col-lg-12">
                            <label class="form-label">Customer <span class="text-danger">*</span></label>
                            <select class="form-select js-select2" name="customer_id" id="edit-customer" required>
                                <option value="">Select customer</option>
                                @foreach($data['customers'] ?? [] as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} @if($customer->mobile_number) ({{ $customer->mobile_number }}) @endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Reserve Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="reserve_datetime" id="edit-reserve-datetime" required>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Table <span class="text-danger">*</span></label>
                            <select class="form-select" name="table_id" id="edit-table" required>
                                <option value="">Select table</option>
                                @foreach($data['tables'] ?? [] as $table)
                                    <option value="{{ $table->id }}">{{ $table->table_name }} ({{ $table->table_capacity ?? '0' }} seats)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">No of Guests <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="no_of_guests" id="edit-no-of-guests" min="1" required>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" id="edit-status" required>
                                <option value="">Select</option>
                                @foreach($data['status_options'] ?? [] as $statusOption)
                                    <option value="{{ $statusOption }}">{{ $statusOption }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Advance Amount</label>
                            <input type="number" class="form-control" name="advance_amount" id="edit-advance-amount" min="0">
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label">Notes</label>
                            <textarea rows="4" class="form-control" name="notes" id="edit-notes"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary w-100 m-0" form="update-reservation-form">Save Reservation</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete confirmation modal -->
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
                <form id="delete-reservation-form" method="post" action="">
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

<!-- Add Customer modal -->
<div class="modal fade" id="add_customer">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Add Customer</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
            </div>
            <form method="post" action="{{ route('admin.customers.store') }}" id="add-customer-form">
                <div class="modal-body pt-0">
                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required>
                                <input type="hidden" class="form-control" name="status" value="Active">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="mobile_number" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div>
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" name="dob">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender">
                                <option value="">Select</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Otherwise</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex align-items-center justify-content-between flex-nowrap gap-2">
                    <button type="button" class="btn btn-light w-100 m-0" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary w-100 m-0">Save</button>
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

    var reservationStoreUrl = "{{ url('admin/table-reservations/store') }}";
    var reservationEditBaseUrl = "{{ url('admin/table-reservations/edit') }}";
    var reservationUpdateBaseUrl = "{{ url('admin/table-reservations/update') }}";
    var defaultStatusOption = "{{ $defaultStatusOption }}";

    $(document).on('submit', '#save-reservation-form', function (e) {
        e.preventDefault();
        var $this = $(this);
        var action = $this.attr('action') || reservationStoreUrl;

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
                    if (response.status === 'success') {
                        $('#add_reservation').modal('hide');
                        showAjaxMessage('success', response.msg || 'Reservation saved successfully');
                        setTimeout(function () { location.reload(); }, 700);
                    } else {
                        showAjaxMessage('error', response.msg || 'Something went wrong');
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    function editReservationPop(id) {
        if (!id) {
            return;
        }

        $.ajax({
            url: reservationEditBaseUrl + '/' + id,
            method: 'GET',
            success: function (response) {
                if (response.status === 'error') {
                    showAjaxMessage('error', response.msg || 'Reservation not found');
                    return;
                }

                var detail = response.data || {};
                $('#edit-reservation-id').val(detail.id || '');
                $('#edit-customer').val(detail.customer_id || '').trigger('change');
                $('#edit-table').val(detail.table_id || '').trigger('change');
                $('#edit-reserve-datetime').val(detail.reserve_datetime || '');
                $('#edit-no-of-guests').val(detail.no_of_guests || '');
                $('#edit-advance-amount').val(detail.advance_amount || '');
                $('#edit-status').val(detail.status || defaultStatusOption).trigger('change');
                $('#edit-notes').val(detail.notes || '');
                $('#update-reservation-form').attr('action', reservationUpdateBaseUrl + '/' + id);
                $('#edit_reservation').modal('show');
            },
            error: function () {
                showAjaxMessage('error', 'Something went wrong');
            }
        });
    }

    $(document).on('submit', '#update-reservation-form', function (e) {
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
                    if (response.status === 'success') {
                        $('#edit_reservation').modal('hide');
                        showAjaxMessage('success', response.msg || 'Reservation updated successfully');
                        setTimeout(function () { location.reload(); }, 700);
                    } else {
                        showAjaxMessage('error', response.msg || 'Something went wrong');
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    function confirmReservationDelete(message, deleteUrl) {
        $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
        $('#delete-reservation-form').attr('action', deleteUrl || '');
    }

    $(document).on('submit', '#delete-reservation-form', function (e) {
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
                    if (response.status === 'success') {
                        $('#delete_modal').modal('hide');
                        showAjaxMessage('success', response.msg || 'Deleted successfully');
                        setTimeout(function () { location.reload(); }, 600);
                    } else {
                        showAjaxMessage('error', response.msg || 'Something went wrong');
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    $('#add_reservation').on('hidden.bs.modal', function () {
        var form = document.getElementById('save-reservation-form');
        if (form) {
            form.reset();
        }
    });

    $('#edit_reservation').on('hidden.bs.modal', function () {
        var form = document.getElementById('update-reservation-form');
        if (form) {
            form.reset();
        }
        $('#update-reservation-form').attr('action', '');
    });

    $('#delete_modal').on('hidden.bs.modal', function () {
        $('#delete-reservation-form').attr('action', '');
    });

    function upsertCustomerOption(customer, selectNow) {
        if (!customer || !customer.id) return;

        var name = customer.name || 'Customer';
        var phone = customer.mobile_number ? ' (' + customer.mobile_number + ')' : '';
        var label = name + phone;

        var $selects = $('#add-customer, #edit-customer');
        $selects.each(function () {
            var $sel = $(this);
            var $opt = $sel.find('option[value="' + customer.id + '"]');
            if ($opt.length) {
                $opt.text(label);
            } else {
                $sel.append('<option value="' + customer.id + '">' + label + '</option>');
            }
        });

        if (selectNow) {
            $('#add-customer').val(customer.id).trigger('change');
            $('#edit-customer').val(customer.id).trigger('change');
        }
    }

    function hideModal(id) {
        var el = document.getElementById(id);
        if (!el) return;
        var modal = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
        modal.hide();
    }

    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    const addForm = document.getElementById('add-customer-form');
    var reopenReservationModal = false;

    if (addForm) {
        $('#add_customer').on('show.bs.modal', function () {
            reopenReservationModal = $('#add_reservation').hasClass('show');
        });

        $(document).on('submit', '#add-customer-form', function (e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action');
            if (!action) return;

            const $submitBtn = $form.find('button[type="submit"]');
            $submitBtn.prop('disabled', true);

            const formData = new FormData(addForm);
            $.ajax({
                url: action,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : undefined,
                dataType: 'json',
            })
                .done(function (response) {
                    if (response && response.status === 'success' && response.data) {
                        upsertCustomerOption(response.data, true);
                        $('#add_reservation').modal('show');
                        hideModal('add_customer');
                        addForm.reset();
                        const customerName = String((response.data && response.data.name) || '').trim();
                        showAjaxMessage('success', (response && response.msg) || (customerName ? customerName + ' added successfully.' : 'Customer added successfully.'));
                    } else {
                        showAjaxMessage('error', (response && response.msg) || 'Unable to save customer');
                    }
                })
                .fail(function (xhr) {
                    showAjaxMessage('error', (xhr && xhr.responseJSON && xhr.responseJSON.msg) || 'Unable to save customer');
                })
                .always(function () {
                    $submitBtn.prop('disabled', false);
                });
        });
    }

    
(function () {
    var $searchInput = $('#table-reservations-search-input');
    var $searchForm = $('#table-reservations-search-form');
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
