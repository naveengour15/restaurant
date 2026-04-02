@extends('superadmin.layouts.app')

@section('content')
<div class="container">
<div class="col-md-12">
            @include('superadmin.layouts.notification')
        </div>
    <div id="ajaxMessage"></div>

    <h2>Modules</h2>

    <!-- Form -->
    <form id="themeForm" action="javascript:void(0);" method="POST">
        @csrf
        <input type="hidden" name="id" id="themeId">
        <div class="components-preview mx-auto">
            <div class="nk-block-head nk-block-head-lg">
                <div class="nk-block-between">
                    <div class="nk-block-head-content">
                        <div class="nk-block-head-sub">
                            <a class="back-to" href="{{ route('superadmin.module.index') }}">
                                <em class="icon ni ni-arrow-left"></em><span>Modules</span>
                            </a>
                        </div>
                        <h5 class="nk-block-title fw-normal">Create new module</h5>
                    </div>
                </div>
            </div>
            <!-- .nk-block-head -->
            

            <div class="nk-block nk-block-lg">
                <div class="card card-bordered card-preview">
                    <div class="card-inner">
                        <div class="preview-block">
                            <div class="row gy-4">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="name">Name</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Enter name" required />
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <hr />
                            <button type="submit" id="saveBtn" class="btn btn-primary">
                                <em class="icon ni ni-save"></em><span>Save</span>
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

        <div class="col-lg-4 mb-2 mt-2">
            <form method="get" action="{{ route('superadmin.module.index') }}">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" value="{{ request()->input('search') }}"
                                    placeholder="Search inquiries...">
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
            </form>
        </div>

     <div class="nk-block">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner p-0">
                    <div class="nk-tb-list nk-tb-ulist">
                        <div class="nk-tb-item nk-tb-head">

                            <div class="nk-tb-col"><span class="sub-text fw-bold">Id</span></div>
                            <div class="nk-tb-col"><span class="sub-text fw-bold">Name</span></div>
                            <div class="nk-tb-col"><span class="sub-text fw-bold">Slug</span></div>
                            <div class="nk-tb-col"><span class="sub-text fw-bold">Status</span></div>
                            <div class="nk-tb-col"><span class="sub-text fw-bold">Action</span></div>
                            
                        </div>

                        @forelse($modules as $module)
                            <div class="nk-tb-item">
                                <div class="nk-tb-col" style="width:100px;">
                                    {{ $module->id }}
                                </div>

                                <div class="nk-tb-col">
                                    <span class="tb-lead">{{ $module->name }}</span>
                                </div>

                                <div class="nk-tb-col">
                                    {{ $module->slug }}
                                </div>

                                <div class="nk-tb-col">
                                    <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
        
                                        <input 
                                            class="form-check-input status-toggle m-0" 
                                            type="checkbox" 
                                            data-id="{{ $module->id }}"
                                            {{ $module->status == 'active' ? 'checked' : '' }}
                                        >

                                        <span class="status-text m-0 {{ $module->status == 'active' ? 'text-success' : 'text-danger' }}">
                                            {{ $module->status == 'active' ? 'Active' : 'Inactive' }}
                                        </span>

                                    </div>
                                </div>

                                <div class="nk-tb-col">
                                    <form action="{{ route('superadmin.module.destroy', $module->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this module?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-danger btn-sm"
                                                style="margin-bottom:5px;">
                                                <em class="icon ni ni-trash"></em>
                                            </button>
                                        </form>
                                </div>
                            </div>
                        @empty
                            <div class="nk-tb-item">
                                <div class="nk-tb-col" colspan="7">No inquiries found.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="card-inner">
                    <div class="nk-block-between-md g-3">
                        <div class="g">
                            {{-- {{ $modules->links('superadmin.bootstrap-5') }} --}}
                            {{ $modules->appends(['search' => request()->input('search')])->links('superadmin.bootstrap-5') }}

                        </div>
                        <div class="g">
                            <form method="get">
                                <div class="pagination-goto d-flex align-items-center gx-3">
                                    <div>Show</div>
                                    <div>
                                        <select name="limit" onchange="this.form.submit();"
                                            class="form-select js-select2">
                                            @foreach ([5, 10, 20, 50, 100, 200] as $limit)
                                                <option value="{{ $limit }}"
                                                    @if ($modules->perPage() == $limit) selected @endif>{{ $limit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>of {{ $modules->total() }}</div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
  

</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function(){

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });

    // Save theme via AJAX
    $('#themeForm').submit(function(e){
        e.preventDefault();
        console.log("Form submit intercepted");

        $.ajax({
            url: "{{ route('superadmin.module.store') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                // Check if backend indicates "already exists"
                if(response.status === 'exists'){
                    $('#ajaxMessage').html(
                        '<div class="alert alert-warning alert-dismissible fade show" role="alert">' +
                        response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        '</div>'
                    );
                     $('#themeForm').trigger("reset");
                        setTimeout(function(){
                            location.reload();
                        }, 1000);
                } else {
                    // Success message
                    $('#ajaxMessage').html(
                        '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                        response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        '</div>'
                    );
                    $('#themeForm').trigger("reset");
                    setTimeout(function(){
                        location.reload();
                    }, 1000);
                }
            },
            error: function(err){
                console.log(err);
                let errorMsg = (err.responseJSON && err.responseJSON.message) ? err.responseJSON.message : 'Something went wrong!';
                $('#ajaxMessage').html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                    errorMsg +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>'
                );
                $('#themeForm').trigger("reset");
            }
        });
    });

});


$(document).on('change', '.status-toggle', function () {
    let toggle = $(this);
    let id = toggle.data('id');
    let status = toggle.is(':checked') ? 'active' : 'inactive';

    let statusText = toggle.closest('.form-check').find('.status-text');

    $.ajax({
        url: "{{ route('superadmin.module.status.update', ':id') }}".replace(':id', id),
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            status: status
        },
        success: function (res) {
            if (res.status === 'success') {

                if (status === 'active') {
                    statusText.text('Active')
                              .removeClass('text-danger')
                              .addClass('text-success');
                } else {
                    statusText.text('Inactive')
                              .removeClass('text-success')
                              .addClass('text-danger');
                }

                showAjaxMessage('success', res.msg);

            } else {
                showAjaxMessage('error', res.msg);
                toggle.prop('checked', !toggle.is(':checked')); // revert toggle
            }
        },
        error: function () {
            showAjaxMessage('error', 'Something went wrong');
            toggle.prop('checked', !toggle.is(':checked')); // revert toggle
        }
    });
});




</script>
@endpush