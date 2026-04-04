@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Billing History <a href="{{ route('admin.billing.billing-history') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
        </div>
        @include('superadmin.layouts.notification')

        <div class="card mb-0">
            <div class="card-body">
                <!-- table start -->
                <div class="table-responsive table-nowrap">
                    <table class="table mb-0 border datatable">
                        <thead>
                            <tr>
                                <th>Restaurant</th>
                                <th>Plan Name</th>
                                <th>Plan Duration</th>
                                <th>Plan Amount</th>
                                <th>Plan Start Date</th>
                                <th>Plan End Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['billing'] as $row)
                                <tr>
                                    <td>{{$row->tenant->name}} | {{$row->contact}}</td>
                                    <td>{{$row->plan_name}}</td>
                                    <td>{{$row->plan_duration}}</td>
                                    <td>{{$row->offer_amount}}</td>
                                    <td>{{ date('d M Y', strtotime($row->plan_start_date)) }}</td>
                                    <td>{{ date('d M Y', strtotime($row->plan_end_date)) }}</td>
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

