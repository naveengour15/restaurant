@extends('superadmin.layouts.app')

@section('content')
    <div class="nk-block">
        <div class="card card-stretch">
            <div class="card-inner-group">

                {{-- HEADER --}}
                <div class="card-inner">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between">
                            <div class="nk-block-head-content">
                                <h4 class="nk-block-title">Communication Settings</h4>
                                <div class="nk-block-des text-soft">
                                    <p>Manage Email & WhatsApp configuration for this tenant.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BODY --}}
                <div class="card-inner">
                    <div class="row g-4">



                        <div class="row">
                            <!-- Tabs -->
                            <div class="col-md-2">
                                <ul class="nav nav-tabs nav-tabs-vr nav-tabs-border" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#emailTab" role="tab">
                                            <em class="icon ni ni-mail"></em>
                                            <span>Email</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#whatsappTab" role="tab">
                                            <em class="icon ni ni-whatsapp"></em>
                                            <span>WhatsApp</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#activateTab" role="tab">
                                            <em class="icon ni ni-message"></em>
                                            <span>Setting Activate</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#paymentTab" role="tab">
                                            <em class="icon ni ni-message"></em>
                                            <span>Payment Gateway</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#checkoutTab" role="tab">
                                            <em class="icon ni ni-message"></em>
                                            <span>Checkout Setting</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>


                            {{-- RIGHT SIDE CONTENT --}}
                            <div class="col-md-10">
                                <div class="tab-content">

                                    {{-- EMAIL TAB --}}
                                    <div class="tab-pane active" id="emailTab">
                                        <div class="card">
                                            <div class="card-inner">
                                                <h5 class="mb-3">Email (SMTP) Settings</h5>


                                                <span class="alt-mail-msg"></span>
                                                <form id="mailSettingsForm"
                                                    action="{{ route('superadmin.users.social.mail') }}" method="POST">
                                                    @csrf

                                                    <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">

                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label">SMTP Host</label>
                                                            <input type="text" class="form-control" name="mail_host"
                                                                value="{{ $setting->mail_host ?? '' }}" required>
                                                            <small class="text-danger error-mail_host"></small>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">SMTP Port</label>
                                                            <input type="number" class="form-control" name="mail_port"
                                                                value="{{ $setting->mail_port ?? '587' }}" required>
                                                            <small class="text-danger error-mail_port"></small>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">SMTP Username</label>
                                                            <input type="email" class="form-control" name="mail_user_name"
                                                                value="{{ $setting->mail_user_name ?? '' }}" required>
                                                            <small class="text-danger error-mail_user_name"></small>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">SMTP Password</label>
                                                            <input type="password" class="form-control" name="mail_password"
                                                                value="{{ $setting->mail_password ?? '' }}" required>
                                                            <small class="text-danger error-mail_password"></small>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Encryption Type</label>
                                                            <select class="form-select" name="mail_encription_type"
                                                                required>
                                                                <option value="">Select</option>
                                                                <option value="none"
                                                                    {{ ($setting->mail_encription_type ?? '') == 'none' ? 'selected' : '' }}>
                                                                    None
                                                                </option>
                                                                <option value="ssl"
                                                                    {{ ($setting->mail_encription_type ?? '') == 'ssl' ? 'selected' : '' }}>
                                                                    SSL
                                                                </option>
                                                                <option value="tls"
                                                                    {{ ($setting->mail_encription_type ?? '') == 'tls' ? 'selected' : '' }}>
                                                                    TLS
                                                                </option>
                                                            </select>
                                                            <small class="text-danger error-mail_encription_type"></small>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Mail From</label>
                                                            <input type="text" class="form-control"
                                                                name="mail_from_name"
                                                                value="{{ $setting->mail_from_name ?? '' }}" required>
                                                            <small class="text-danger error-mail_from_name"></small>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Email Limit</label>
                                                            <input type="number" class="form-control" name="mail_limit"
                                                                value="{{ $setting->mail_limit ?? 20 }}">
                                                        </div>
                                                    </div>

                                                    <div class="mt-4 text-end">
                                                        <button type="submit" class="btn btn-primary" id="saveBtn">
                                                            <em class="icon ni ni-save"></em> Save Settings
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- WHATSAPP TAB --}}
                                    <div class="tab-pane" id="whatsappTab">
                                        <div class="card">
                                            <div class="card-inner">
                                                <h5 class="mb-3">WhatsApp Settings</h5>

                                                <span class="alt-whatsapp-msg"></span>
                                                <form id="whatsappSettingsForm"
                                                    action="{{ route('superadmin.users.social.whatsapp') }}"
                                                    method="POST">
                                                    @csrf
                                                    <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label">WhatsApp API URL</label>
                                                            <input type="text" class="form-control"
                                                                name="whatsapp_api_url"
                                                                value="{{ $setting->whatsapp_api_url ?? '' }}" required>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">API Key / Token</label>
                                                            <input type="text" class="form-control"
                                                                name="whatsapp_api_key"
                                                                value="{{ $setting->whatsapp_api_key ?? '' }}" required>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Business Number</label>
                                                            <input type="text" class="form-control"
                                                                name="whatsapp_bussiness_number"
                                                                placeholder="Enter phone number" pattern="[0-9]{10}"
                                                                maxlength="10" required
                                                                value="{{ $setting->whatsapp_bussiness_number ?? '' }}">
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Sender ID / Phone Number ID</label>
                                                            <input type="text" class="form-control"
                                                                name="whatsapp_phone_id"
                                                                value="{{ $setting->whatsapp_phone_id ?? '' }}" required>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">WhatsApp Limit</label>
                                                            <input type="number" class="form-control"
                                                                name="whatsapp_limit" value="20"
                                                                value="{{ $setting->whatsapp_limit ?? 20 }}">
                                                        </div>
                                                    </div>

                                                    <div class="mt-4 text-end">
                                                        <button class="btn btn-primary" id="saveWhatsappBtn">
                                                            <em class="icon ni ni-save"></em> Save Settings
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- SMS TAB --}}
                                    <div class="tab-pane" id="activateTab">
                                        <div class="card">
                                            <div class="card-inner">
                                                <h5 class="mb-3">Activate Settings</h5>

                                                <span class="alt-sms-msg"></span>


                                                <table>
                                                    <tr>
                                                        <td>Email</td>
                                                        <td>
                                                            <form
                                                                action="{{ route('superadmin.users.updateStatus', $tenant->id) }}#activateTab"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                @php
                                                                    $status = $setting->mail_status ?? 'inactive';
                                                                    $next = $status == 'active' ? 'inactive' : 'active';
                                                                @endphp
                                                                <input type="hidden" name="type" value="mail">
                                                                <input type="hidden" name="status"
                                                                    value="{{ $next }}">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        onchange="this.form.submit()"
                                                                        {{ $status == 'active' ? 'checked' : '' }}>
                                                                    <label
                                                                        class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                        {{ ucfirst($status) }}
                                                                    </label>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>Whatsapp</td>
                                                        <td>
                                                            @php
                                                                $status = $setting->whatsapp_status ?? 'inactive';
                                                                $next = $status == 'active' ? 'inactive' : 'active';
                                                            @endphp

                                                            <form
                                                                action="{{ route('superadmin.users.updateStatus', $tenant->id) }}#activateTab"
                                                                method="POST">
                                                                @csrf @method('PUT')
                                                                <input type="hidden" name="type" value="whatsapp">
                                                                <input type="hidden" name="status"
                                                                    value="{{ $next }}">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        onchange="this.form.submit()"
                                                                        {{ $status == 'active' ? 'checked' : '' }}>
                                                                    <label
                                                                        class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                        {{ ucfirst($status) }}
                                                                    </label>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>SMS</td>
                                                        <td>
                                                            @php
                                                                $status = $setting->sms_status ?? 'inactive';
                                                                $next = $status == 'active' ? 'inactive' : 'active';
                                                            @endphp

                                                            <form
                                                                action="{{ route('superadmin.users.updateStatus', $tenant->id) }}#activateTab"
                                                                method="POST">
                                                                @csrf @method('PUT')
                                                                <input type="hidden" name="type" value="sms">
                                                                <input type="hidden" name="status"
                                                                    value="{{ $next }}">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        onchange="this.form.submit()"
                                                                        {{ $status == 'active' ? 'checked' : '' }}>
                                                                    <label
                                                                        class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                        {{ ucfirst($status) }}
                                                                    </label>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    {{-- <tr>
                                                        <td>Payment Gateway</td>
                                                        <td>
                                                            @php
                                                                $status = $setting->gateway_charges_status ?? 'inactive';
                                                                $next = $status == 'active' ? 'inactive' : 'active';
                                                            @endphp

                                                            <form action="{{ route('superadmin.users.updateStatus', $tenant->id) }}#activateTab"
                                                                method="POST">
                                                                @csrf @method('PUT')
                                                                <input type="hidden" name="type" value="gateway">
                                                                <input type="hidden" name="status" value="{{ $next }}">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        onchange="this.form.submit()"
                                                                        {{ $status == 'active' ? 'checked' : '' }}>
                                                                    <label
                                                                        class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                        {{ ucfirst($status) }}
                                                                    </label>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr> --}}
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- SMS TAB --}}
                                    <div class="tab-pane" id="paymentTab">
                                        <div class="card">
                                            <div class="card-inner">

                                                <span class="alt-payment-msg"></span>
                                                <div class="row g-3">

                                                    <div class="col-md-6">
                                                        <label class="form-label">Payment Gateway Charges (in
                                                            %)</label>
                                                        <span
                                                            class="form-control">{{ $setting->gateway_charges ?? 5 }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="checkoutTab">
                                        <div class="card">
                                            <div class="card-inner">
                                                <h5 class="mb-3">Checkout Payment Options</h5>

                                                @php
                                                    $checkout = $checkoutSetting;
                                                @endphp

                                                <table class="table">
                                                @foreach ([
                                                    'store_purchase' => 'In Store Purchase',
                                                    'cash' => 'Cash',
                                                    'cod' => 'Cash on Delivery',
                                                    'book_now' => 'Book for Now',
                                                    'emi' => 'EMI',
                                                ] as $key => $label)
                                                        @php
                                                            $status = $checkout->$key ?? 'active';
                                                            $next = $status === 'active' ? 'inactive' : 'active';
                                                        @endphp

                                                        <tr>
                                                            <td>{{ $label }}</td>
                                                            <td>
                                                                <form method="POST"
                                                                    action="{{ route('superadmin.checkout.setting.update', $tenant->id) }}#checkoutTab">
                                                                    @csrf
                                                                    @method('PUT')

                                                                    <input type="hidden" name="field"
                                                                        value="{{ $key }}">
                                                                    <input type="hidden" name="status"
                                                                        value="{{ $next }}">

                                                                    <div class="form-check form-switch">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            onchange="this.form.submit()"
                                                                            {{ $status == 'active' ? 'checked' : '' }}>

                                                                        <label
                                                                            class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                            {{ ucfirst($status) }}
                                                                        </label>
                                                                    </div>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </table>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#mailSettingsForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let formData = form.serialize();
                console.log(formData);
                // Clear old errors
                $('.text-danger').text('');
                $('#saveBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    success: function(response) {

                        $('#saveBtn').prop('disabled', false).text('Save Settings');

                        if (response.status === true) {
                            $('.alt-mail-msg').html('<span class="text-success">' + response
                                .message + '</span>');
                            toastr.success(response.message);
                        } else {
                            $('.alt-mail-msg').html('<span class="text-danger">' + response
                                .message + '</span>');
                            toastr.error(response.message);
                        }
                        setTimeout(() => {
                            $('.alt-mail-msg').html('');
                        }, 3000);
                    },
                    error: function(xhr) {

                        $('#saveBtn').prop('disabled', false).text('Save Settings');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                        } else {
                            $('.alt-mail-msg').html(
                                '<span class="text-danger">Something went wrong. Please try again</span>'
                            );
                            toastr.error('Something went wrong. Please try again.');
                            setTimeout(() => {
                                $('.alt-mail-msg').html('');
                            }, 3000);
                        }
                    }
                });
            });



            $('#whatsappSettingsForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let formData = form.serialize();
                console.log(formData);
                // Clear old errors
                $('.text-danger').text('');
                $('#saveWhatsappBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    success: function(response) {

                        $('#saveWhatsappBtn').prop('disabled', false).text('Save Settings');

                        if (response.status === true) {
                            $('.alt-whatsapp-msg').html('<span class="text-success">' + response
                                .message + '</span>');
                            toastr.success(response.message);
                        } else {
                            $('.alt-whatsapp-msg').html('<span class="text-danger">' + response
                                .message + '</span>');
                            toastr.error(response.message);
                        }
                        setTimeout(() => {
                            $('.alt-whatsapp-msg').html('');
                        }, 3000);
                    },
                    error: function(xhr) {

                        $('#saveWhatsappBtn').prop('disabled', false).text('Save Settings');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                        } else {
                            $('.alt-whatsapp-msg').html(
                                '<span class="text-danger">Something went wrong. Please try again</span>'
                            );
                            toastr.error('Something went wrong. Please try again.');
                            setTimeout(() => {
                                $('.alt-whatsapp-msg').html('');
                            }, 3000);
                        }
                    }
                });
            });


            $('#smsSettingsForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let formData = form.serialize();
                console.log(formData);
                // Clear old errors
                $('.text-danger').text('');
                $('#saveSMSBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    success: function(response) {

                        $('#saveSMSBtn').prop('disabled', false).text('Save Settings');

                        if (response.status === true) {
                            $('.alt-sms-msg').html('<span class="text-success">' + response
                                .message + '</span>');
                            toastr.success(response.message);
                        } else {
                            $('.alt-sms-msg').html('<span class="text-danger">' + response
                                .message + '</span>');
                            toastr.error(response.message);
                        }
                        setTimeout(() => {
                            $('.alt-sms-msg').html('');
                        }, 3000);
                    },
                    error: function(xhr) {

                        $('#saveSMSBtn').prop('disabled', false).text('Save Settings');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                        } else {
                            $('.alt-sms-msg').html(
                                '<span class="text-danger">Something went wrong. Please try again</span>'
                            );
                            toastr.error('Something went wrong. Please try again.');
                            setTimeout(() => {
                                $('.alt-sms-msg').html('');
                            }, 3000);
                        }
                    }
                });
            });



            $('#paymentgatewaySettingsForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let formData = form.serialize();
                console.log(formData);
                // Clear old errors
                $('.text-danger').text('');
                $('#saveGatewayBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    success: function(response) {

                        $('#saveGatewayBtn').prop('disabled', false).text('Save Settings');

                        if (response.status === true) {
                            $('.alt-payment-msg').html('<span class="text-success">' + response
                                .message + '</span>');
                            toastr.success(response.message);
                        } else {
                            $('.alt-payment-msg').html('<span class="text-danger">' + response
                                .message + '</span>');
                            toastr.error(response.message);
                        }
                        setTimeout(() => {
                            $('.alt-payment-msg').html('');
                        }, 3000);
                    },
                    error: function(xhr) {

                        $('#saveGatewayBtn').prop('disabled', false).text('Save Settings');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                        } else {
                            $('.alt-payment-msg').html(
                                '<span class="text-danger">Something went wrong. Please try again</span>'
                            );
                            toastr.error('Something went wrong. Please try again.');
                            setTimeout(() => {
                                $('.alt-payment-msg').html('');
                            }, 3000);
                        }
                    }
                });
            });

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let hash = window.location.hash;
            if (hash) {
                let tabTrigger = document.querySelector(`a[href="${hash}"]`);
                if (tabTrigger) {
                    new bootstrap.Tab(tabTrigger).show();
                }
            }
        });
    </script>
@endsection
