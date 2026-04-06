@extends('admin.layouts.app')
@section('content')

 <div class="page-wrapper">

    <!-- Start Content -->
    <div class="content">

        <!-- Page Header -->
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Store Settings <a href="{{ route('admin.store-settings.index') }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
            </div>
        </div>
        <!-- End Page Header -->
        <div>
            <!-- card start -->
            <div class="card mb-0">
                <div class="card-body">
                    @php
                        $selectedState = old('state', $data['tenant']->state ?? '');
                        $selectedCity = old('city', $data['tenant']->city ?? '');
                    @endphp
                    <form method="post" action="{{ route('admin.store-settings.update', $data['tenant']->id) }}" enctype="multipart/form-data" id="update-store-settings-form">
                        @csrf
                        <input type="hidden" name="remove_dark_logo" id="remove-dark-logo" value="0">
                        <input type="hidden" name="remove_logo" id="remove-logo" value="0">
                        <input type="hidden" name="remove_favicon" id="remove-favicon" value="0">
                        <input type="hidden" name="remove_qr_code" id="remove-qr-code" value="0">

                        <!-- start row -->
                        <div class="row">

                            <div class="col-xl-4">
                                <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                    <div class="avatar avatar-3xl border bg-light">
                                        <i class="icon-images fs-28 text-dark {{ !empty($data['tenant']->dark_logo) ? 'd-none' : '' }}" id="dark-logo-placeholder"></i>
                                        <img id="dark-logo-image-preview" src="{{ !empty($data['tenant']->dark_logo) ? imageUrl($data['tenant']->dark_logo, 'logo') : '' }}" alt="Store dark logo preview" class="img-fluid w-100 h-100 {{ !empty($data['tenant']->dark_logo) ? '' : 'd-none' }}" style="object-fit: cover;">
                                    </div>
                                    <div>
                                        <label class="form-label mb-1">Upload Store Dark logo</label>
                                        <p class="fs-13 mb-3">Image should be with in 3 MB</p>
                                        <div class="d-flex align-items-center">
                                            <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                                <input type="file" id="dark-logo-input" name="dark_logo" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                                <i class="icon-upload"></i>
                                            </div>
                                            <button type="button" id="dark-logo-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                        </div>
                                    </div>                                        
                                </div>
                            </div> <!-- end col -->
                            
                            <div class="col-xl-4">
                                <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                    <div class="avatar avatar-3xl border bg-light">
                                        <i class="icon-images fs-28 text-dark {{ !empty($data['tenant']->logo) ? 'd-none' : '' }}" id="white-logo-placeholder"></i>
                                        <img id="white-logo-image-preview" src="{{ !empty($data['tenant']->logo) ? imageUrl($data['tenant']->logo, 'logo') : '' }}" alt="Store white logo preview" class="img-fluid w-100 h-100 {{ !empty($data['tenant']->logo) ? '' : 'd-none' }}" style="object-fit: cover;">
                                    </div>
                                    <div>
                                        <label class="form-label mb-1">Upload Store White logo</label>
                                        <p class="fs-13 mb-3">Image should be with in 3 MB</p>
                                        <div class="d-flex align-items-center">
                                            <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                                <input type="file" id="white-logo-input" name="logo" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                                <i class="icon-upload"></i>
                                            </div>
                                            <button type="button" id="white-logo-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                        </div>
                                    </div>                                        
                                </div>
                            </div>

                            
                            <div class="col-xl-4">
                                <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                    <div class="avatar avatar-3xl border bg-light">
                                        <i class="icon-images fs-28 text-dark {{ !empty($data['tenant']->favicon) ? 'd-none' : '' }}" id="logo-icon-placeholder"></i>
                                        <img id="logo-icon-image-preview" src="{{ !empty($data['tenant']->favicon) ? imageUrl($data['tenant']->favicon, 'logo') : '' }}" alt="Store logo icon preview" class="img-fluid w-100 h-100 {{ !empty($data['tenant']->favicon) ? '' : 'd-none' }}" style="object-fit: cover;">
                                    </div>
                                    <div>
                                        <label class="form-label mb-1">Upload Store logo icon</label>
                                        <p class="fs-13 mb-3">Image should be with in 3 MB</p>
                                        <div class="d-flex align-items-center">
                                            <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                                <input type="file" id="logo-icon-input" name="favicon" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                                <i class="icon-upload"></i>
                                            </div>
                                            <button type="button" id="logo-icon-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                        </div>
                                    </div>                                        
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Store Name<span class="text-danger ms-1">*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $data['tenant']->name) }}">
                                </div>
                            </div> <!-- end col -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Address 1<span class="text-danger ms-1">*</span></label>
                                    <textarea class="form-control" name="address">{{ old('address', $data['tenant']->address) }}</textarea>
                                    
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Address 2</label>
                                    <textarea class="form-control" name="address1">{{ old('address1', $data['tenant']->address1) }}</textarea>
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">State<span class="text-danger ms-1">*</span></label>
                                    <select class="select" id="state_id"  name='state'>
                                        <option value="">Select</option>
                                        @foreach($data['states'] as $st)
                                            <option value="{{ $st->name }}"  data-id="{{ $st->id }}"
                                                @if($st->name == $selectedState) selected @endif>
                                                {{ $st->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">City<span class="text-danger ms-1">*</span></label>
                                    <select class="select" id="city_id" name='city'>
                                        <option value="">Select</option>
                                        @if(count($data['cities']) > 0)
                                            @foreach($data['cities'] as $ct)
                                                <option value="{{ $ct->name }}" 
                                                    @if($ct->name == $selectedCity) selected @endif>
                                                    {{ $ct->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Pincode<span class="text-danger ms-1">*</span></label>
                                    <input type="text" class="form-control" name="pincode" value="{{ old('pincode', $data['tenant']->pincode) }}">
                                </div>
                            </div> <!-- end col -->
                            

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', $data['tenant']->email) }}">
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone<span class="text-danger ms-1">*</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone', $data['tenant']->phone) }}">
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Opening Time</label>
                                    <input type="time" class="form-control" name="open_time" value="{{ old('open_time', $data['tenant']->open_time) }}">
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Closing Time</label>
                                    <input type="time" class="form-control" name="close_time" value="{{ old('close_time', $data['tenant']->close_time) }}">
                                </div>
                            </div> <!-- end col -->

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Off Day</label>
                                    <select class="select" name="off_day">
                                        <option value="">Select Day</option>
                                        <option value="monday" @if(old('off_day', $data['tenant']->off_day) == 'monday') selected @endif>Monday</option>
                                        <option value="tuesday" @if(old('off_day', $data['tenant']->off_day) == 'tuesday') selected @endif>Tuesday</option>
                                        <option value="wednesday" @if(old('off_day', $data['tenant']->off_day) == 'wednesday') selected @endif>Wednesday</option>
                                        <option value="thursday" @if(old('off_day', $data['tenant']->off_day) == 'thursday') selected @endif>Thursday</option>
                                        <option value="friday" @if(old('off_day', $data['tenant']->off_day) == 'friday') selected @endif>Friday</option>
                                        <option value="saturday" @if(old('off_day', $data['tenant']->off_day) == 'saturday') selected @endif>Saturday</option>
                                        <option value="sunday" @if(old('off_day', $data['tenant']->off_day) == 'sunday') selected @endif>Sunday</option>
                                    </select>
                                </div>
                            </div> <!-- end col -->

                        <!-- end row -->      
                        </div>
                            
                        <div class="row">

                            <div class="col-xl-4">
                                <div class="mb-3 d-flex align-items-center flex-wrap gap-3">
                                    <div class="avatar avatar-3xl border bg-light">
                                        <i class="icon-images fs-28 text-dark {{ !empty($data['tenant']->qr_code) ? 'd-none' : '' }}" id="qr-code-placeholder"></i>
                                        <img id="qr-code-image-preview" src="{{ !empty($data['tenant']->qr_code) ? imageUrl($data['tenant']->qr_code, 'qrcode') : '' }}" alt="Payment QR preview" class="img-fluid w-100 h-100 {{ !empty($data['tenant']->qr_code) ? '' : 'd-none' }}" style="object-fit: cover;">
                                    </div>
                                    <div>
                                        <label class="form-label mb-1">Upload Payment QR</label>
                                        <p class="fs-13 mb-3">Image should be with in 3 MB</p>
                                        <div class="d-flex align-items-center">
                                            <div class="btn btn-icon btn-sm btn-white rounded-circle position-relative me-2">
                                                <input type="file" id="qr-code-input" name="qr_code" accept="image/*" class="form-control position-absolute w-100 h-100 top-0 start-0 opacity-0">
                                                <i class="icon-upload"></i>
                                            </div>
                                            <button type="button" id="qr-code-remove-button" class="btn btn-icon btn-sm btn-white rounded-circle text-danger"><i class="icon-trash-2"></i></button>
                                        </div>
                                    </div>                                        
                                </div>
                            </div> <!-- end col -->

                        </div>

                        <div class="d-flex align-items-center justify-content-end flex-wrap row-gap-2 border-top mt-2 pt-4">
                            <button type="button" class="btn btn-light me-2">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>

                    </form>
                </div> <!-- end card body -->

            </div>
            <!-- card start -->
        </div>
                        
    </div>
    <!-- End Content -->  

</div>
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

    function resetImagePreview(inputSelector, previewSelector, placeholderSelector, removeFlagSelector) {
        var $input = $(inputSelector);
        var $preview = $(previewSelector);
        var $placeholder = $(placeholderSelector);
        var $removeFlag = $(removeFlagSelector);

        if ($preview.length) {
            $preview.attr('src', '').addClass('d-none');
        }
        if ($placeholder.length) {
            $placeholder.removeClass('d-none');
        }
        if ($input.length) {
            $input.val('');
        }
        if ($removeFlag.length) {
            $removeFlag.val('1');
        }
    }

    function setImagePreview(previewSelector, placeholderSelector, src) {
        if (!src) {
            $(previewSelector).attr('src', '').addClass('d-none');
            $(placeholderSelector).removeClass('d-none');
            return;
        }
        $(previewSelector).attr('src', src).removeClass('d-none');
        $(placeholderSelector).addClass('d-none');
    }

    function handleImageFileChange(inputSelector, previewSelector, placeholderSelector, removeFlagSelector) {
        var input = $(inputSelector)[0];
        var file = input && input.files && input.files[0] ? input.files[0] : null;
        if (!file) {
            resetImagePreview(inputSelector, previewSelector, placeholderSelector, removeFlagSelector);
            return;
        }

        var maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            showAjaxMessage('error', 'Image size not greater than 5 MB');
            resetImagePreview(inputSelector, previewSelector, placeholderSelector, removeFlagSelector);
            return;
        }

        if (!file.type || file.type.indexOf('image/') !== 0) {
            showAjaxMessage('error', 'Please select a valid image file');
            resetImagePreview(inputSelector, previewSelector, placeholderSelector, removeFlagSelector);
            return;
        }

        if ($(removeFlagSelector).length) {
            $(removeFlagSelector).val('0');
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            setImagePreview(previewSelector, placeholderSelector, e.target.result);
        };
        reader.readAsDataURL(file);
    }

    $(document).on('change', '#dark-logo-input', function () {
        handleImageFileChange('#dark-logo-input', '#dark-logo-image-preview', '#dark-logo-placeholder', '#remove-dark-logo');
    });

    $(document).on('change', '#white-logo-input', function () {
        handleImageFileChange('#white-logo-input', '#white-logo-image-preview', '#white-logo-placeholder', '#remove-logo');
    });

    $(document).on('change', '#logo-icon-input', function () {
        handleImageFileChange('#logo-icon-input', '#logo-icon-image-preview', '#logo-icon-placeholder', '#remove-favicon');
    });

    $(document).on('change', '#qr-code-input', function () {
        handleImageFileChange('#qr-code-input', '#qr-code-image-preview', '#qr-code-placeholder', '#remove-qr-code');
    });

    $(document).on('click', '#dark-logo-remove-button', function (e) {
        e.preventDefault();
        resetImagePreview('#dark-logo-input', '#dark-logo-image-preview', '#dark-logo-placeholder', '#remove-dark-logo');
    });

    $(document).on('click', '#white-logo-remove-button', function (e) {
        e.preventDefault();
        resetImagePreview('#white-logo-input', '#white-logo-image-preview', '#white-logo-placeholder', '#remove-logo');
    });

    $(document).on('click', '#logo-icon-remove-button', function (e) {
        e.preventDefault();
        resetImagePreview('#logo-icon-input', '#logo-icon-image-preview', '#logo-icon-placeholder', '#remove-favicon');
    });

    $(document).on('click', '#qr-code-remove-button', function (e) {
        e.preventDefault();
        resetImagePreview('#qr-code-input', '#qr-code-image-preview', '#qr-code-placeholder', '#remove-qr-code');
    });

    var citiesBaseUrl = "{{ url('admin/getcities') }}";

    $(document).on('change', '#state_id', function () {
        var state = $(this).val();
         var stateId = $(this).find(':selected').data('id'); // for AJAX (id)

        if (stateId !== '') {
            $.ajax({
                url: citiesBaseUrl + '/' + stateId,
                method: "GET",
                success: function (response) {
                    $('#city_id').html(response).trigger('change');
                },
                error: function () {
                    showAjaxMessage('error', 'Unable to load cities');
                }
            });
        } else {
            $('#city_id').html('<option value="">Select</option>');
        }
    });

    $(document).on('submit', '#update-store-settings-form', function (e) {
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
                        setTimeout(function () { location.reload(); }, 800);
                    }
                },
                error: function () {
                    showAjaxMessage('error', 'Something went wrong');
                }
            });
        }
    });
</script>
@endpush
@endsection
