@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Billing History <a href="{{ route('admin.billing.billing-history') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
        </div>

        <div class="card mb-0">
            <div class="card-body">
                {{-- <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                    <div class="search-input">
                        <span class="btn-searchset"><i class="icon-search fs-14"></i></span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">      
                        
                        <!-- sort by -->
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                            Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3">
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'newest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">Newest</a></li>
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest</a></li>
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'ascending' ? 'active' : '' }}">Ascending</a></li>
                            <li><a href="{{ request()->fullUrlWithQuery(['sort' => 'descending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'descending' ? 'active' : '' }}">Descending</a></li>
                        </ul>
                        </div>
                    </div>
                </div> --}}

                <!-- table start -->
                <div class="table-responsive table-nowrap">
                    <table class="table mb-0 border datatable">
                        <thead>
                            <tr>
                                <th>Restaurant</th>
                                <th>Contact</th>
                                <th>Plan Name</th>
                                <th>Plan For</th>
                                <th>Plan Duration</th>
                                <th>Plan Amount</th>
                                <th>Plan Start Date</th>
                                <th>Plan End Date</th>
                                <th>Created at</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['billing'] as $row)
                                <tr>
                                    <td>{{$row->tenant->name}}</td>
                                    <td>{{$row->contact}}</td>
                                    <td>{{$row->plan_name}}</td>
                                    <td>{{$row->plan_for}}</td>
                                    <td>{{$row->plan_duration}}</td>
                                    <td>{{$row->offer_amount}}</td>
                                    <td>{{ date('d M Y', strtotime($row->plan_start_date)) }}</td>
                                    <td>{{ date('d M Y', strtotime($row->plan_end_date)) }}</td>
                                    
                                    <td>{{ $row->created_at ? date('d M Y', strtotime($row->created_at)) : 'N/A' }}</td>
                                    <td>
                                        @if(strtotime($row->plan_end_date) >= strtotime(date('Y-m-d')))
                                            <span class="text-success">Active</span>
                                        @else
                                            <span class="text-danger">Expired</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- table end -->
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
            <form method="get" action="{{ route('admin.customers.index') }}" class="d-flex flex-column h-100">
                <input type="hidden" name="search" value="{{ $data['filters']['search'] ?? '' }}">
                <input type="hidden" name="sort" value="{{ $data['filters']['sort'] ?? 'newest' }}">
                <div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="select" name="status">
                            <option value="">All Status</option>
                            <option value="Active" {{ ($data['filters']['status'] ?? '') === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="InActive" {{ ($data['filters']['status'] ?? '') === 'InActive' ? 'selected' : '' }}>InActive</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 mt-auto border-0">
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-light w-100">Reset</a>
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

    (function () {
        var $searchInput = $('#customer-search-input');
        var $searchForm = $('#customer-search-form');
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

