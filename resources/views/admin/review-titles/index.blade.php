@extends('admin.layouts.app')
@section('content')

  <div class="page-wrapper">

        <!-- Start Content -->
        <div class="content">
            @if (session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mb-3">{{ session('error') }}</div>
            @endif

            <!-- Page Header -->
            <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Review Titles <a href="{{ route('admin.review-titles.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2" title="Refresh"><i class="icon-refresh-ccw"></i></a></h3>
                </div>
                <div class="gap-2 d-flex align-items-center flex-wrap">
                    <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#add_review_title" onclick="resetAddModal()"><i class="icon-circle-plus me-1"></i>Add New</a>
                </div> 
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
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data['list'] ?? [] as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->title ?? '' }}</td>
                                        <td>{{ $row->type ?? '-' }}</td>
                                        <td>
                                            <form action="{{ route('admin.review-titles.status.update', $row->id) }}" method="POST">
                                                @csrf
                                        
                                                <div class="form-check form-switch">
                                                    <input 
                                                        class="form-check-input" 
                                                        type="checkbox" 
                                                        {{ $row->status == 'active' ? 'checked' : '' }}
                                                        onchange="this.form.submit()"
                                                    >
                                        
                                                    <label class="form-check-label 
                                                        {{ $row->status == 'active' ? 'text-success' : 'text-danger' }}">
                                                        
                                                        {{ ucfirst($row->status) }}
                                                    </label>
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" onclick="editReviewTitlePop('{{ $row->id }}')" class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i class="icon-pencil-line"></i></a>
                                            <a href="javascript:void(0);" onclick="confirmReviewTitleDelete('You want to delete this review title?', '{{ route('admin.review-titles.destroy', $row->id) }}')" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No review titles found.</td>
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

    <!-- Add Review Title Modal -->
    <div class="modal fade" id="add_review_title">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Review Title</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ route('admin.review-titles.store') }}" id="save-review-title-form">   
                    @csrf
                    <div class="modal-body p-4">
                        <div id="add-review-title-alert" class="alert d-none" role="alert"></div>
                        <div class="mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type">
                                <option value="">Select Type</option>
                                <option value="star">Star</option>
                                <option value="text">Text</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 p-4">
                        <button type="button" class="btn btn-white rounded-pill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill" id="submit-review-title-btn">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Review Title Modal -->
    <div class="modal fade" id="edit_review_title">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Review Title</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>

                <form method="post" id="edit-review-title-form">   
                    @csrf
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body p-4">
                        <div id="edit-review-title-alert" class="alert d-none" role="alert"></div>
                        <div class="mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" name="title" id="edit_title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type" id="edit_type">
                                <option value="">Select Type</option>
                                <option value="star">Star</option>
                                <option value="text">Text</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 p-4">
                        <button type="button" class="btn btn-white rounded-pill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill" id="submit-edit-review-title-btn">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function resetAddModal() {
        document.getElementById('save-review-title-form').reset();
        clearModalAlert('add-review-title-alert');
    }

    function editReviewTitlePop(id) {
        $.ajax({
            url: "{{ route('admin.review-titles.edit', ['id' => '__ID__']) }}".replace('__ID__', id),
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.status === 'success') {
                    document.getElementById('edit_id').value = id;
                    document.getElementById('edit_title').value = response.data.title;
                    document.getElementById('edit_type').value = response.data.type;
                    
                    var form = document.getElementById('edit-review-title-form');
                    form.action = "{{ route('admin.review-titles.update', ['id' => '__ID__']) }}".replace('__ID__', id);
                    
                    var modal = new bootstrap.Modal(document.getElementById('edit_review_title'));
                    modal.show();
                } else {
                    alert(response.msg);
                }
            },
            error: function(xhr) {
                alert('Error loading review title');
            }
        });
    }

    function confirmReviewTitleDelete(msg, url) {
        Swal.fire({
            title: 'Delete Review Title',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.msg,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.msg, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
                    }
                });
            }
        });
    }

    function showModalAlert(alertId, type, message) {
        var alertEl = document.getElementById(alertId);
        if (!alertEl) return;
        alertEl.className = 'alert alert-' + (type === 'success' ? 'success' : 'danger');
        alertEl.textContent = message;
        alertEl.classList.remove('d-none');
    }

    function clearModalAlert(alertId) {
        var alertEl = document.getElementById(alertId);
        if (!alertEl) return;
        alertEl.className = 'alert d-none';
        alertEl.textContent = '';
    }

    $('#save-review-title-form').on('submit', function(e) {
        e.preventDefault();
        clearModalAlert('add-review-title-alert');
        let formData = new FormData(this);
        
        $.ajax({
            url: "{{ route('admin.review-titles.store') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}' },
            success: function(response) {
                if (response.status === 'success') {
                    showModalAlert('add-review-title-alert', 'success', response.msg);
                    setTimeout(function() {
                        location.reload();
                    }, 1200);
                } else {
                    showModalAlert('add-review-title-alert', 'error', response.msg);
                }
            },
            error: function(xhr) {
                showModalAlert('add-review-title-alert', 'error', 'Something went wrong. Please try again.');
            }
        });
    });

    $('#edit-review-title-form').on('submit', function(e) {
        e.preventDefault();
        clearModalAlert('edit-review-title-alert');
        let formData = new FormData(this);
        
        $.ajax({
            url: this.action,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}' },
            success: function(response) {
                if (response.status === 'success') {
                    showModalAlert('edit-review-title-alert', 'success', response.msg);
                    setTimeout(function() {
                        location.reload();
                    }, 1200);
                } else {
                    showModalAlert('edit-review-title-alert', 'error', response.msg);
                }
            },
            error: function(xhr) {
                showModalAlert('edit-review-title-alert', 'error', 'Something went wrong. Please try again.');
            }
        });
    });
</script>
@endpush
