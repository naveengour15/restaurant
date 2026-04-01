@extends('admin.layouts.app')
@section('content')

  <div class="page-wrapper">

        <!-- Start Content -->
        <div class="content">

            <!-- Page Header -->
            <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Tax Settings <a href="{{ route('admin.tax-settings.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2" title="Refresh"><i class="icon-refresh-ccw"></i></a></h3>
                </div>
                {{-- <div class="gap-2 d-flex align-items-center flex-wrap">
                    <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_tax"><i class="icon-circle-plus me-1"></i>Add New</a>
                </div>  --}}
            </div>
            <!-- End Page Header -->

            <!-- card start -->
            <div class="card mb-0">
                <div class="card-body">

                    <!-- table start -->
                    <div class="table-responsive table-nowrap">
                        <table class="table mb-0 border">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tax Name</th>
                                    <th>Rate</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data['list'] ?? [] as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->name ?? '' }}</td>
                                        <td>{{ rtrim(rtrim(number_format((float)($row->percentage ?? 0), 2, '.', ''), '0'), '.') }}%</td>
                                        <td>
                                            <form action="{{ route('admin.tax-settings.status.update', $row->id) }}" method="POST">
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
                                            <a href="javascript:void(0);" onclick="editTaxPop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            {{-- <a href="javascript:void(0);" onclick="confirmTaxDelete('You want to delete this tax?', '{{ url('admin/tax-settings/delete/'.$row->id) }}')" class="btn btn-icon btn-sm btn-white rounded-circle text-danger" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="icon-trash-2"></i></a> --}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No tax records found.</td>
                                    </tr>
                                @endforelse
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
    <div class="modal fade" id="add_tax">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Tax</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                {{-- {{ route('admin.tax-settings.store') }} --}}
                <form method="post" action="" id="save-tax-form">   
                    @csrf                          
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3">
                            <label class="form-label">Title<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tax Rate (%)<span class="text-danger"> *</span></label>
                            <input type="number" step="0.01" class="form-control" name="percentage" required>
                        </div>
                        {{-- <div class="mb-3">
                            <label class="form-label">Tax Type<span class="text-danger"> *</span></label>
                            <select class="select" name="type" required>
                                <option value="">Select</option>
                                <option value="Inclusive / Exclusive">Inclusive / Exclusive</option>
                                <option value="Exclusive">Exclusive</option>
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
    <!-- Add Category End -->

    <!-- Edit Category -->
    <div class="modal fade" id="edit_tax">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Tax</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="" id="update-tax-form">        
                    @csrf                     
                    <div class="modal-body p-4 pt-1">             
                        <div class="mb-3">
                            <label class="form-label">Title<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="name" id="edit-tax-name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tax Rate (%)<span class="text-danger"> *</span></label>
                            <input type="number" step="0.01" class="form-control" name="percentage" id="edit-tax-percentage" required>
                        </div>
                        {{-- <div class="mb-3">
                            <label class="form-label">Tax Type<span class="text-danger"> *</span></label>
                            <select class="select" name="type" id="edit-tax-type" required>
                                <option value="">Select</option>
                                <option value="Inclusive / Exclusive">Inclusive / Exclusive</option>
                                <option value="Exclusive">Exclusive</option>
                            </select>
                        </div> --}}
                        {{-- <div class="mb-3">
                            <label class="form-label">Status<span class="text-danger"> *</span></label>
                            <select class="select" name="status" id="edit-tax-status" required>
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
    <!-- Edit Category End -->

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
                    <form id="delete-tax-form" method="post" action="">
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

    var taxEditBaseUrl = "{{ url('admin/tax-settings/edit') }}";
    var taxUpdateBaseUrl = "{{ url('admin/tax-settings/update') }}";

    $(document).on('submit', '#save-tax-form', function (e) {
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
                        $('#add_tax').modal('hide');
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    function editTaxPop(id) {
        if (id !== '') {
            $.ajax({
                url: taxEditBaseUrl + '/' + id,
                method: 'GET',
                success: function (response) {
                    if (response.status === 'error') {
                        showAjaxMessage('error', response.msg || 'Tax not found');
                        return;
                    }

                    var detail = response.data || {};
                    $('#edit-tax-name').val(detail.name || '');
                    $('#edit-tax-percentage').val(detail.percentage || '');
                    $('#edit-tax-type').val(detail.type || '').trigger('change');
                    $('#edit-tax-status').val(detail.status || 'Active').trigger('change');
                    $('#update-tax-form').attr('action', taxUpdateBaseUrl + '/' + id);
                    $('#edit_tax').modal('show');
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    }

    $(document).on('submit', '#update-tax-form', function (e) {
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
                        $('#edit_tax').modal('hide');
                        setTimeout(function () { location.reload(); }, 600);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });

    function confirmTaxDelete(message, deleteUrl) {
        $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
        $('#delete-tax-form').attr('action', deleteUrl || '');
    }

    $(document).on('submit', '#delete-tax-form', function (e) {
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

    $('#add_tax').on('hidden.bs.modal', function () {
        var form = document.getElementById('save-tax-form');
        if (form) {
            form.reset();
        }
    });

    $('#edit_tax').on('hidden.bs.modal', function () {
        var form = document.getElementById('update-tax-form');
        if (form) {
            form.reset();
        }
        $('#update-tax-form').attr('action', '');
    });
</script>
@endpush
