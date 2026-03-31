@extends('superadmin.layouts.app')

@section('content')
<div class="container">
    <h2>Themes</h2>

    <!-- Form -->
    <form id="themeForm" action="javascript:void(0);" method="POST">
        @csrf
        <input type="hidden" name="id" id="themeId">
        <div class="components-preview mx-auto">
            <div class="nk-block-head nk-block-head-lg">
                <div class="nk-block-between">
                    <div class="nk-block-head-content">
                        <div class="nk-block-head-sub">
                            <a class="back-to" href="{{ route('superadmin.theme.index') }}">
                                <em class="icon ni ni-arrow-left"></em><span>Themes</span>
                            </a>
                        </div>
                        <h5 class="nk-block-title fw-normal">Create new theme</h5>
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
                                        <label class="form-label" for="theme_type">Theme Type</label>
                                        <div class="form-control-wrap">
                                            <select name="theme_type" id="theme_type" class="form-control" required>
                                                <option value="qrmenu">QR Menu</option>
                                                <option value="webapp">Web App</option>
                                                <option value="generalmenu">General Menu</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="name">Name</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Enter name" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="status">Status</label>
                                        <div class="form-control-wrap">
                                            <select name="status" id="status" class="form-control" required>
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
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

    <!-- Themes List -->
    <div class="nk-block nk-block-lg mt-5">
        <div class="card card-bordered card-preview">
            <div class="card-inner">
                <h5 class="card-title">Existing Themes</h5>
                <table class="table table-striped" id="themesTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($themes as $theme)
                        <tr>
                            <td>{{ $theme->id }}</td>
                            <td>{{ $theme->name }}</td>
                            <td>{{ $theme->theme_type }}</td>
                            <td>{{ $theme->status }}</td>
                            <td>
                                <a href="{{ route('superadmin.theme.edit', $theme->id) }}" class="btn btn-sm btn-primary">Edit</a>
                               
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function(){
    console.log("JS Loaded");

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
            url: "{{ route('superadmin.theme.store') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){

            let t = response.data;

            // Generate correct Laravel route dynamically
            let editUrl = `{{ route('superadmin.theme.edit', ':id') }}`.replace(':id', t.id);

            let newRow = `<tr>
                <td>${t.id}</td>
                <td>${t.name}</td>
                <td>${t.theme_type}</td>
                <td>${t.status}</td>
                <td>
                    <a href="${editUrl}" class="btn btn-sm btn-primary">Edit</a>
                </td>
            </tr>`;

            $('#themesTable tbody').append(newRow);
            $('#themeForm').trigger("reset");
        },
            error: function(err){
                console.log(err);
                alert('Name Already exists');
            }
        });
    });

    
});
</script>
@endpush