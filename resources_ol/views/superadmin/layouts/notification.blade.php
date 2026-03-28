@if(Session::has('success'))
    <div class="alert alert-success alert-icon alert-dismissible">
    <button class="close" data-bs-dismiss="alert"></button>
        {{ Session::get('success') }}
    </div>
@endif

@if(Session::has('error'))
    <div class="alert alert-danger alert-icon alert-dismissible">
    <button class="close" data-bs-dismiss="alert"></button>
        {{ Session::get('error') }}
    </div>
@endif
@if(Session::has('danger'))
    <div class="alert alert-danger alert-icon alert-dismissible">
    <button class="close" data-bs-dismiss="alert"></button>
        {{ Session::get('danger') }}
    </div>
@endif
@if(Session::has('warning'))
    <div class="alert alert-warning alert-icon alert-dismissible">
    <button class="close" data-bs-dismiss="alert"></button>
        {{ Session::get('warning') }}
    </div>
@endif