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
                <h3 class="nk-block-title page-title">Members</h3>
                <div class="nk-block-des text-soft">
                    <p>You have total {{ $users->total() }} members.</p>
                </div>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em
                            class="icon ni ni-menu-alt-r"></em></a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li><a href="{{ route('superadmin.users.create') }}" class="btn btn-primary"><em
                                        class="icon ni ni-plus"></em><span>New</span></a></li>
                        </ul>
                    </div>
                </div><!-- .toggle-wrap -->
            </div><!-- .nk-block-head-content -->
        </div><!-- .nk-block-between -->
    </div><!-- .nk-block-head -->
    <div class="nk-block">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner position-relative card-tools-toggle">
                    <div class="card-title-group">
                        <div class="card-tools">
                            <form action="" id="submitForm" method="post">
                                @csrf
                                <input type="hidden" name="checked_ids" id="checked_ids" value="">

                                <div class="form-inline flex-nowrap gx-3">
                                    <div class="form-wrap w-150px">
                                        <select name="bulkaction" id="bulkaction" class="form-select "
                                            data-placeholder="Bulk Action">
                                            <option value="">Bulk Action</option>
                                            <option value="active">Activate</option>
                                            <option value="inactive">Inactive</option>
                                            <option value="destroy">Delete</option>
                                        </select>
                                        @error('bulkaction')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="btn-wrap">
                                        <span class="d-none d-md-block"><button type="button" onclick="submitCheckedIds()"
                                                class="btn  btn-outline-light ">Apply</button></span>
                                        <span class="d-md-none"><button type="button" onclick="submitCheckedIds()"
                                                class="btn  btn-outline-light btn-icon "><em
                                                    class="icon ni ni-arrow-right"></em></button></span>
                                    </div>
                                </div><!-- .form-inline -->
                            </form>
                        </div><!-- .card-tools -->
                        <div class="card-tools me-n1">
                            <ul class="btn-toolbar gx-1">
                                <li>
                                    <a href="#" class="btn btn-icon search-toggle toggle-search"
                                        data-target="search"><em class="icon ni ni-search"></em></a>
                                </li><!-- li -->
                                <li class="btn-toolbar-sep"></li><!-- li -->
                                <li>
                                    <div class="toggle-wrap">
                                        <a href="#" class="btn btn-icon btn-trigger toggle"
                                            data-target="cardTools"><em class="icon ni ni-menu-right"></em></a>
                                        <div class="toggle-content" data-content="cardTools">
                                            <ul class="btn-toolbar gx-1">
                                                <li class="toggle-close">
                                                    <a href="#" class="btn btn-icon btn-trigger toggle"
                                                        data-target="cardTools"><em class="icon ni ni-arrow-left"></em></a>
                                                </li><!-- li -->
                                                <li>
                                                    <div class="dropdown">
                                                        <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown">
                                                            <div class="dot dot-primary"></div>
                                                            <em class="icon ni ni-filter-alt"></em>
                                                        </a>
                                                        <div
                                                            class="filter-wg dropdown-menu dropdown-menu-xl dropdown-menu-end">
                                                            <div class="dropdown-head">
                                                                <span class="sub-title dropdown-title">Filter
                                                                    Customers</span>
                                                            </div>
                                                            <div class="dropdown-body dropdown-body-rg">
                                                                <div class="row gx-6 gy-3">
                                                                    <div class="col-6">
                                                                        <div
                                                                            class="custom-control custom-control-sm custom-checkbox">
                                                                            <input type="checkbox"
                                                                                class="custom-control-input"
                                                                                id="hasBalance">
                                                                            <label class="custom-control-label"
                                                                                for="hasBalance"> Have Balance</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div
                                                                            class="custom-control custom-control-sm custom-checkbox">
                                                                            <input type="checkbox"
                                                                                class="custom-control-input" id="hasKYC">
                                                                            <label class="custom-control-label"
                                                                                for="hasKYC"> KYC Verified</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label
                                                                                class="overline-title overline-title-alt">Card
                                                                                Type</label>
                                                                            <select class="form-select js-select2">
                                                                                <option value="any">Any Card</option>
                                                                                <option value="Visa">Visa</option>
                                                                                <option value="Mastercard">Mastercard
                                                                                </option>
                                                                                <option value="AmericanExpress">American
                                                                                    Express</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group">
                                                                            <label
                                                                                class="overline-title overline-title-alt">Status</label>
                                                                            <select class="form-select js-select2">
                                                                                <option value="any">Any Status</option>
                                                                                <option value="new">New</option>
                                                                                <option value="active">Active</option>
                                                                                <option value="suspend">Suspend</option>
                                                                                <option value="deleted">Deleted</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <div class="form-group">
                                                                            <button type="button"
                                                                                class="btn btn-secondary">Filter</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-foot between">
                                                                <a class="clickable" href="#">Reset Filter</a>
                                                                <a href="#">Save Filter</a>
                                                            </div>
                                                        </div><!-- .filter-wg -->
                                                    </div><!-- .dropdown -->
                                                </li><!-- li -->
                                                <li>
                                                    <div class="dropdown">
                                                        <a href="#" class="btn btn-trigger btn-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown">
                                                            <em class="icon ni ni-setting"></em>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-xs dropdown-menu-end">
                                                            <ul class="link-check">
                                                                <li><span>Show</span></li>
                                                                <li class="active"><a href="#">10</a></li>
                                                                <li><a href="#">20</a></li>
                                                                <li><a href="#">50</a></li>
                                                            </ul>
                                                            <ul class="link-check">
                                                                <li><span>Order</span></li>
                                                                <li class="active"><a href="#">DESC</a></li>
                                                                <li><a href="#">ASC</a></li>
                                                            </ul>
                                                        </div>
                                                    </div><!-- .dropdown -->
                                                </li><!-- li -->
                                            </ul><!-- .btn-toolbar -->
                                        </div><!-- .toggle-content -->
                                    </div><!-- .toggle-wrap -->
                                </li><!-- li -->
                            </ul><!-- .btn-toolbar -->
                        </div><!-- .card-tools -->
                    </div><!-- .card-title-group -->

                    {{-- <div class="card-search search-wrap" data-search="search">
                    <div class="card-body">
                        <div class="search-content">
                            <a href="#" class="search-back btn btn-icon toggle-search" data-target="search"><em class="icon ni ni-arrow-left"></em></a>
                            <input type="text" class="form-control border-transparent form-focus-none" placeholder="Search by name">
                            <button class="search-submit btn btn-icon"><em class="icon ni ni-search"></em></button>
                        </div>
                    </div>
                </div><!-- .card-search --> --}}


                    <form method="GET" action="{{ route('superadmin.users.index') }}">
                        <div class="card-search search-wrap" data-search="search">
                            <div class="card-body">
                                <div class="search-content">
                                    <a href="#" class="search-back btn btn-icon toggle-search"
                                        data-target="search"><em class="icon ni ni-arrow-left"></em></a>
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="form-control border-transparent form-focus-none"
                                        placeholder="Search by name">
                                    <button class="search-submit btn btn-icon"><em
                                            class="icon ni ni-search"></em></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div><!-- .card-inner -->
                <div class="card-inner p-0">
                    <div class="nk-tb-list nk-tb-ulist">
                        <div class="nk-tb-item nk-tb-head">
                            <div class="nk-tb-col nk-tb-col-check">
                                <div class="custom-control custom-control-sm custom-checkbox notext">
                                    <input type="checkbox" class="custom-control-input" id="checkAll">
                                    <label class="custom-control-label" for="checkAll"></label>
                                </div>
                            </div>
                            <div class="nk-tb-col"><span class="sub-text">Info</span></div>
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">Contact Number</span></div>
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">App Detail</span></div>
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">Payment Option</span></div>
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">Store Status</span></div>
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">Synk Product</span></div>
                            <div class="nk-tb-col text-end"><span class="sub-text">Actions</span></div>
                        </div><!-- .nk-tb-item -->
                        @foreach ($users as $row)
                            <div class="nk-tb-item">
                                <div class="nk-tb-col nk-tb-col-check">
                                    <div class="custom-control custom-control-sm custom-checkbox notext">
                                        <input type="checkbox" class="custom-control-input checkitem"
                                            id="checkitem{{ $row->id }}" data-id="{{ $row->id }}">
                                        <label class="custom-control-label" for="checkitem{{ $row->id }}"></label>
                                    </div>
                                </div>
                                <div class="nk-tb-col">
                                    <a href="{{ route('superadmin.users.show', $row->id) }}">
                                        <div class="user-card">
                                            <div class="user-info">
                                                <span class="tb-lead">{{ $row->name }}<span
                                                        class="dot dot-success d-md-none ms-1"></span></span>
                                                <span>{{ $row->email }}</span><br>

                                                @php
                                                    $billing = optional($row->tenant)->latestBilling;
                                                @endphp

                                                @if ($billing)
                                                    <p class="badge text-bg-primary rounded-pill mb-1">
                                                        Plan: {{ $billing->plan_name }}
                                                    </p>
                                                    <p class="mb-0">
                                                        {{ \Carbon\Carbon::parse($billing->plan_start_date)->format('d/m/Y') }}
                                                        To
                                                        {{ \Carbon\Carbon::parse($billing->plan_end_date)->format('d/m/Y') }}
                                                    </p>
                                                @else
                                                {{-- {{ route('superadmin.user-billing.create', optional($row->tenant)->id) }} --}}
                                                    @if (optional($row->tenant)->id)
                                                        <a href=""
                                                            class="badge text-bg-danger rounded-pill mb-1">Plan Expired</a>
                                                    @endif
                                                @endif


                                                @if ($row->remaining_email > 0)
                                                    <span class="badge bg-warning text-dark">
                                                        Email: {{ $row->remaining_email }}
                                                    </span>
                                                @endif

                                                @if ($row->remaining_sms > 0)
                                                    <span class="badge bg-info text-dark">
                                                        SMS: {{ $row->remaining_sms }}
                                                    </span>
                                                @endif

                                                @if ($row->remaining_whatsapp > 0)
                                                    <span class="badge bg-success">
                                                        WhatsApp: {{ $row->remaining_whatsapp }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="nk-tb-col tb-col-md">

                                    <span>{{ $row->mobile_number }}</span></br>
                                    {{-- {{ route('superadmin.users.seo.edit', $row->tenant->id) }} --}}
                                    @if ($row->tenant)
                                        <a href=""
                                            class="btn btn-sm btn-outline-primary mt-2">
                                            <em class="icon ni ni-setting"></em> Setup SEO
                                        </a>

                                        {{-- Email Setting Button --}}
                                        {{-- {{ route('superadmin.users.social.index', $row->tenant->id) }} --}}
                                        <a href=""
                                            class="btn btn-sm btn-outline-info mt-2">
                                            <em class="icon ni ni-mail"></em> Setting
                                        </a>
                                        <p
                                            style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis; width: 142px; margin-top: 7px;">
                                            {{ optional($row->tenant)->seo_title }}</p>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>No Tenant</button>
                                    @endif
                                </div>

                                <div class="nk-tb-col tb-col-md">

                                    <span>Store Name : {{ optional($row->tenant)->name }}</span></br>
                                    <span>Tenant ID : {{ optional($row->tenant)->id }}</span></br>
                                    <span>Contact Phone : {{ optional($row->tenant)->phone }}</span></br>
                                    <span>Contact Email : {{ optional($row->tenant)->email }}</span></br>
                                    <span>Sub Domain : {{ optional($row->tenant)->sub_domain }}</span></br>
                                    <span>Domain : {{ optional($row->tenant)->domain }}</span></br>
                                    <span>Theme : {{ optional($row->tenant)->theme }}</span></br>

                                </div>
                                <div class="nk-tb-col tb-col-md">
                                    @if (optional($row->tenant)->id)
                                    {{-- {{ route('superadmin.users.payment_option.update', $row->tenant->id) }} --}}
                                        <form
                                            action=""
                                            method="post">
                                            @csrf
                                            @method('PUT')
                                            @if ($row->tenant->payment_option == 'active')
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input"
                                                        id="paymentOptionSwitch{{ $row->tenant->id }}" type="checkbox"
                                                        name="payment_option" value="inactive" checked
                                                        onchange="this.form.submit();" />
                                                    <label class="form-check-label text-success"
                                                        for="paymentOptionSwitch{{ $row->tenant->id }}">{{ ucfirst($row->tenant->payment_option) }}</label>
                                                </div>
                                            @else
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input"
                                                        id="paymentOptionSwitch{{ $row->tenant->id }}" type="checkbox"
                                                        name="payment_option" value="active"
                                                        onchange="this.form.submit();" />
                                                    <label class="form-check-label text-danger"
                                                        for="paymentOptionSwitch{{ $row->tenant->id }}">{{ ucfirst($row->tenant->payment_option) }}</label>
                                                </div>
                                            @endif
                                        </form>
                                    @endif
                                </div>


                                <div class="nk-tb-col tb-col-md">
                                    @if (optional($row->tenant)->id)
                                    {{-- {{ route('superadmin.users.store_status.update', $row->tenant->id) }} --}}
                                        <form
                                            action=""
                                            method="post">
                                            @csrf
                                            @method('PUT')
                                            @if ($row->tenant->store_status == 'active')
                                                <div class="form-check form-switch">
                                                    {{-- <input class="form-check-input"
                                                        id="storeStatusSwitch{{ $row->tenant->id }}" type="checkbox"
                                                        name="store_status" value="inactive" checked
                                                        onchange="this.form.submit();" /> --}}
                                                    <label class="form-check-label text-success"
                                                        for="storeStatusSwitch{{ $row->tenant->id }}">{{ ucfirst($row->tenant->store_status) }}</label>
                                                </div>
                                            @else
                                                <div class="form-check form-switch">
                                                    {{-- <input class="form-check-input"
                                                        id="storeStatusSwitch{{ $row->tenant->id }}" type="checkbox"
                                                        name="store_status" value="active"
                                                        onchange="this.form.submit();" /> --}}
                                                    <label class="form-check-label text-danger"
                                                        for="storeStatusSwitch{{ $row->tenant->id }}">{{ ucfirst($row->tenant->store_status) }}</label>
                                                </div>
                                            @endif
                                        </form>
                                    @endif
                                </div>

                                <div class="nk-tb-col tb-col-md">
                                    {{-- {{ route('superadmin.tenant-list', optional($row->tenant)->id) }} --}}
                                    @if (optional($row->tenant)->id)
                                        <a href=""
                                            class="btn btn-primary">
                                            Sync From
                                        </a>
                                    @endif


                                </div>

                                <div class="nk-tb-col nk-tb-col-tools">
                                    <ul class="nk-tb-actions gx-1">

                                        <li>
                                            <div class="drodown">
                                                <a href="#" class="dropdown-toggle btn btn-icon btn-trigger"
                                                    data-bs-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <ul class="link-list-opt no-bdr">

                                                        <li><a href="{{ route('superadmin.users.show', $row->id) }}"><em
                                                                    class="icon ni ni-eye"></em><span>View</span></a></li>
                                                        <li><a href="{{ route('superadmin.users.edit', $row->id) }}"><em
                                                                    class="icon ni ni-edit"></em><span>Edit</span></a></li>
                                                        <li>
                                                            <form method="POST"
                                                                action="{{ route('superadmin.users.destroy', [$row->id]) }}">
                                                                @csrf
                                                                @method('delete')
                                                                <button type="submit" class="btn btn-default"
                                                                    title="Delete">
                                                                    <em class="icon ni ni-trash"></em><span>Delete</span>
                                                                </button>
                                                            </form>
                                                        </li>



                                                        <!-- <li><a href="#"><em class="icon ni ni-mail"></em><span>Send Mail</span></a></li>
                                                                            <li><a href="#"><em class="icon ni ni-cart"></em><span>Orders</span></a></li>
                                                                            <li><a href="#"><em class="icon ni ni-na"></em><span>Suspend</span></a></li> -->
                                                    </ul>
                                                </div>


                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div><!-- .nk-tb-item -->
                        @endforeach

                    </div><!-- .nk-tb-list -->
                </div><!-- .card-inner -->
                <div class="card-inner">
                    <div class="nk-block-between-md g-3">
                        <div class="g">
                            {{ $users->links('superadmin.bootstrap-5') }}

                        </div>
                        <div class="g">
                            <form method="get">
                                <div class="pagination-goto d-flex justify-content-center justify-content-md-start gx-3">
                                    <div>Page</div>
                                    <div>

                                        <select name="limit" onchange="this.form.submit();"
                                            class="form-select js-select2" data-search="on" data-dropdown="xs center">
                                            <option value="5" @if ($users->perPage() == '5') selected @endif>5
                                            </option>
                                            <option value="10" @if ($users->perPage() == '10') selected @endif>10
                                            </option>
                                            <option value="20" @if ($users->perPage() == '20') selected @endif>20
                                            </option>
                                            <option value="40" @if ($users->perPage() == '40') selected @endif>40
                                            </option>
                                            <option value="60" @if ($users->perPage() == '60') selected @endif>60
                                            </option>
                                            <option value="80" @if ($users->perPage() == '80') selected @endif>80
                                            </option>
                                            <option value="100" @if ($users->perPage() == '100') selected @endif>100
                                            </option>
                                            <option value="200" @if ($users->perPage() == '200') selected @endif>200
                                            </option>
                                            <option value="500" @if ($users->perPage() == '500') selected @endif>500
                                            </option>

                                        </select>

                                    </div>
                                    <div>OF {{ $users->total() }}</div>
                                </div>
                            </form>
                        </div><!-- .pagination-goto -->
                    </div><!-- .nk-block-between -->
                </div><!-- .card-inner -->
            </div><!-- .card-inner-group -->
        </div><!-- .card -->
    </div><!-- .nk-block -->
@endsection

@push('scripts')

<script src="{{ asset('adminAssests/js/jquery-3.7.1.min.js') }}"></script>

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
            if (bulkOption === 'destroy') {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!'
                }).then(function(result) {
                    if (result.value) {
                        document.getElementById('submitForm').submit();
                    }
                });
            } else {
                document.getElementById('submitForm').submit();
            }

        }
    </script>
@endpush
