@extends('superadmin.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
           @include('superadmin.layouts.notification')
    </div>
</div>
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">All Store</h3>
            <div class="nk-block-des text-soft">
                <p>You have total {{$users->total()}} members.</p>
            </div>
        </div><!-- .nk-block-head-content -->
      
    </div><!-- .nk-block-between -->
</div><!-- .nk-block-head -->
<div class="nk-block">
    <div class="card card-stretch">
        <div class="card-inner-group">
            <div class="card-inner position-relative card-tools-toggle">
                <div class="card-title-group">
                    <div class="card-tools">
                       <form action="{{ url()->current() }}" method="GET">
                            <div class="form-inline flex-nowrap gx-3">
                                <div class="form-wrap w-150px">
                                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search...">
                                    @error('search')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="btn-wrap">
                                    <button type="submit" class="btn btn-outline-light">Search</button>
                                </div>
                            </div><!-- .form-inline -->
                        </form>

                    </div><!-- .card-tools -->
                   
                </div><!-- .card-title-group -->
             
            </div><!-- .card-inner -->
            <div class="card-inner p-0">
                <div class="nk-tb-list nk-tb-ulist">
                    <div class="nk-tb-item nk-tb-head">
                        
                        <div class="nk-tb-col tb-col-md"><span class="sub-text">App Detail</span></div>  
                        <div class="nk-tb-col text-end"><span class="sub-text">Actions</span></div>
                    </div><!-- .nk-tb-item -->
                    @foreach($users as $row)
                        <div class="nk-tb-item">
                           
                            <div class="nk-tb-col">
                                    <div class="user-card">                                      
                                        <div class="user-info">
                                            <span class="tb-lead">{{ $row->name}}<span class="dot dot-success d-md-none ms-1"></span></span>
                                                <span>Tenant ID : {{ optional($row)->id}}</span></br>
                                                <span>Contact Phone :  {{ optional($row)->phone}}</span></br>
                                                <span>Contact Email  : {{ optional($row)->email}}</span></br>
                                                <span>Sub Domain : {{ optional($row)->sub_domain}}</span></br>
                                                <span>Domain  : {{ optional($row)->domain}}</span></br>
                                        </div>
                                    </div>
                            </div>
                           
                           
                            
                            <div class="nk-tb-col tb-col-md">
                                   <a href="{{ route('superadmin.synk-store',['from_tenant_id'=> $row->id, 'to_tenant_id' => $tenant->id ]) }}" class="btn btn-primary">Synk Data</a>
                            </div>
                            
                           
                        </div><!-- .nk-tb-item -->
                    @endforeach
                   
                </div><!-- .nk-tb-list -->
            </div><!-- .card-inner -->
            <div class="card-inner">
                <div class="nk-block-between-md g-3">
                    <div class="g">
                         {{$users->links('superadmin.bootstrap-5')}}
                        
                    </div>
                    <div class="g">
                    <form method="get">
                        <div class="pagination-goto d-flex justify-content-center justify-content-md-start gx-3">
                            <div>Page</div>
                            <div>
                               
                                <select name="limit" onchange="this.form.submit();" class="form-select js-select2" data-search="on" data-dropdown="xs center">
                                    <option value="5"  @if($users->perPage() == "5") selected @endif  >5</option>
                                    <option value="10" @if($users->perPage() == "10") selected @endif >10</option>
                                    <option value="20" @if($users->perPage() == "20") selected @endif >20</option>
                                    <option value="40" @if($users->perPage() == "40") selected @endif>40</option>
                                    <option value="60" @if($users->perPage() == "60") selected @endif>60</option>
                                    <option value="80" @if($users->perPage() == "80") selected @endif>80</option>
                                    <option value="100" @if($users->perPage() == "100") selected @endif>100</option>
                                    <option value="200" @if($users->perPage() == "200") selected @endif>200</option>
                                    <option value="500" @if($users->perPage() == "500") selected @endif>500</option>
                                   
                                </select>
                               
                            </div>
                            <div>OF {{$users->total()}}</div>
                        </div>
                        </form>
                    </div><!-- .pagination-goto -->
                </div><!-- .nk-block-between -->
            </div><!-- .card-inner -->
        </div><!-- .card-inner-group -->
    </div><!-- .card -->
</div><!-- .nk-block -->

@endsection

@push("scripts")
<script>
document.getElementById('checkAll').addEventListener('click', function(event) {
    var checkboxes = document.querySelectorAll('.checkitem');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = event.target.checked;
    }
});
function submitCheckedIds() {
    var checkedIds = [];
    var checkboxes = document.querySelectorAll('.checkitem:checked');
    for (var i = 0; i < checkboxes.length; i++) {
        checkedIds.push(checkboxes[i].getAttribute('data-id'));
    }

    var bulkOption = document.getElementById('bulkaction').value;

    if (bulkOption === '') {
        Swal.fire("Please select a bulk option.", "You clicked the button!", "error");       
        return;
    }
    

    if (checkedIds.length === 0) {
        Swal.fire("Please select at least one item.", "You clicked the button!", "error");       
        return;
    }

    document.getElementById('checked_ids').value = checkedIds.join(',');
    if(bulkOption==='destroy'){
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
            }).then(function (result) {
            if (result.value) {
                document.getElementById('submitForm').submit();
            }
            });
    }else{
        document.getElementById('submitForm').submit();
    }
    
}
    </script>
@endpush