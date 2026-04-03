@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Floors <a href="{{ route('admin.floors.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2" title="Refresh"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
        
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_floor"><i class="icon-circle-plus me-1"></i>Add New</a>
            </div>
        </div>
        
    </div>

    <div class="modal fade" id="add_floor">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Floor</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ url('admin/floors/store') }}" id="save-floor-form">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3">
                            <label class="form-label">Floor Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="floor_name" required>
                        </div>
                       
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="floor_description"></textarea>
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

    <div class="modal fade" id="edit_floor">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Floor</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="" id="update-floors-form">
                    @csrf
                    <input type="hidden" id="edit-floor-id" value="">
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3">
                            <label class="form-label">Floor Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="floor_name" id="edit-floor-name" required>
                        </div>

                         <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="floor_description" id="edit-floor-description"></textarea>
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
                    <form id="delete-floor-form" method="post" action="">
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
                            <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" class="dropdown-item">Newest</a>
                                </li>
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" class="dropdown-item">Oldest</a>
                                </li>
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending']) }}" class="dropdown-item">Ascending</a>
                                </li>
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'descending']) }}" class="dropdown-item">Descending</a>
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
                                <th>S.No</th>
                                <th>Floor Name</th>
                                <th>Floor Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach(($data['list'] ?? []) as $floor)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $floor->floor_name ?? '-' }}</td>
                            <td>{{ $floor->floor_description ?? '-' }}</td>
                            <td>
                                <a href="#" 
                                        onclick="event.preventDefault(); editFloorPop('{{ $floor->id }}')" 
                                        class="btn btn-icon btn-sm btn-white rounded-circle me-2">
                                        <i class="icon-pencil-line"></i>
                                        </a>
                                            <a href="javascript:void(0);" 
                                            onclick="confirmFloorDelete(
                                                'You want to delete this floor?', 
                                                '{{ url('admin/floors/delete/'.$floor->id) }}'
                                            )" 
                                            class="btn btn-icon btn-sm btn-white rounded-circle" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#delete_modal">
                                            <i class="icon-trash-2"></i>
                                            </a>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- table end -->
            </div>

     </div>

      <div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
        <div class="offcanvas-header pb-0">
            <div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
                <h4 class="offcanvas-title mb-0">Filter</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas"
                    aria-label="Close"><i class="icon-x"></i></button>
            </div>
        </div>
        <div class="offcanvas-body d-flex flex-column pt-3">
            <form method="get" action="{{ url('admin/floors') }}" class="d-flex flex-column h-100">
                <div>

                    

                    <!-- Search by  Name -->
                    <div class="mb-3">
                        <label class="form-label">Floor Name</label>
                        <input type="text" name="floor_name" class="form-control"
                            value="{{ $data['filters']['floor_name'] ?? '' }}" placeholder="Search floor name">
                    </div>
                   
                </div>
                <div class="d-flex align-items-center gap-2 mt-auto">
                    <a href="{{ url('admin/floors') }}" class="btn btn-light w-100">Reset</a>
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

    var floorEditBaseUrl = "{{ url('admin/floors/edit') }}";
    var floorUpdateBaseUrl = "{{ url('admin/floors/update') }}";

    $(document).on('submit', '#save-floor-form', function (e) {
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
                url: floorEditBaseUrl + '/' + id,
                method: 'GET',
                success: function (response) {
                    if (response.status === 'error') {
                        showAjaxMessage('error', response.msg || 'Floor not found');
                        return;
                    }

                    var detail = response.data || {};

                    $('#edit-floor-id').val(detail.id || '');
                    $('#edit-floor-name').val(detail.floor_name || '');
                    $('#edit-floor-description').val(detail.floor_description || '');
                    $('#edit-floor-id').val(detail.floor_id || '').trigger('change');
                    $('#edit-table-capacity').val(detail.table_capacity || '');
                    $('#edit-no-of-guests').val(detail.no_of_guests || '');
                    $('#edit-status').val(detail.status || 'Available').trigger('change');
                    $('#update-floors-form').attr('action', floorUpdateBaseUrl + '/' + id);
                    $('#edit_floor').modal('show');
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    }

    $(document).on('submit', '#update-floors-form', function (e) {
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
                        $('#edit_floor').modal('hide');
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    function confirmFloorDelete(message, deleteUrl)
    {
        $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
        $('#delete-floor-form').attr('action', deleteUrl || '');
    }

    $(document).on('submit', '#delete-floor-form', function (e) {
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

    $('#add_floor').on('hidden.bs.modal', function () {
        var form = document.getElementById('save-floor-form');
        if (form) {
            form.reset();
        }
    });

    // $('#edit_floor').on('hidden.bs.modal', function () {
    //     var form = document.getElementById('update-floors-form');
    //     if (form) {
    //         form.reset();
    //     }
    //     $('#edit-table-id').val('');
    //     $('#update-floors-form').attr('action', '');
    // });

    // (function () {
    //     var $searchInput = $('#table-search-input');
    //     var $searchForm = $('#table-search-form');
    //     var debounceTimer = null;

    //     $searchInput.on('input', function () {
    //         clearTimeout(debounceTimer);
    //         debounceTimer = setTimeout(function () {
    //             $searchForm.trigger('submit');
    //         }, 400);
    //     });
    // })();



   function editFloorPop(id) {
    if (id !== '') {
        $.ajax({
            url: floorEditBaseUrl + '/' + id,
            method: 'GET',
            success: function (response) {

                if (response.status === 'error') {
                    showAjaxMessage('error', response.msg || 'Floor not found');
                    return;
                }

                var detail = response.data || {};
                $('#edit-floor-id').val(detail.id || '');
                $('#edit-floor-name').val(detail.floor_name || '');
                $('#edit-floor-description').val(detail.floor_description || '');
              
                $('#update-floors-form').attr('action', floorUpdateBaseUrl + '/' + id);

                $('#edit_floor').modal('show');
            },
            error: function () {
                showAjaxMessage('error', 'Something went wrong');
            }
        });
    }
}

// function confirmPopup(message, deleteUrl) {
//     // Set the message
//     $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');

//     // Set the form action
//     $('#delete-table-form').attr('action', deleteUrl || '');
// }

</script>


@endpush
