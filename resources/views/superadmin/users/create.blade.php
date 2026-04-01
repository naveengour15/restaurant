
@extends('superadmin.layouts.app')

@section('content')

<form action="{{route('superadmin.users.store')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="components-preview  mx-auto">
        <div class="nk-block-head nk-block-head-lg">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <div class="nk-block-head-sub">
                        <a class="back-to" href="{{ route('superadmin.users.index')}}"><em class="icon ni ni-arrow-left"></em><span>Members</span></a>
                    </div>
                    <h5 class="nk-block-title fw-normal">Create new member</h5>
                    <!-- <div class="nk-block-des">
                    <p class="lead">Examples and usage guidelines for form control styles, layout options, and custom components for creating a wide variety of forms. Here’s a quick example to demonstrate form styles, so use these classes to opt into their customized displays.</p>
                </div> -->
                </div>
                <div class="nk-block-head-content">
                    <div class="toggle-wrap nk-block-tools-toggle">
                        <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em class="icon ni ni-menu-alt-r"></em></a>
                        <div class="toggle-expand-content" data-content="pageMenu">
                            <ul class="nk-block-tools g-3">
                                <li>
                                    <button type="submit" class="btn btn-primary"><em class="icon ni ni-save"></em><span>Save</span></button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- .toggle-wrap -->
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
                                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Enter name" />
                                    </div>
                                    @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="email">Email</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter email" />
                                    </div>
                                    @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="mobile_number">Mobile Number</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="mobile_number" value="{{ old('mobile_number')  }}" class="form-control" placeholder="Enter first name" />
                                    </div>
                                    @error('mobile_number')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="user_password">Password</label>
                                    <div class="form-control-wrap">
                                        <input type="password" name="user_password" value="{{ old('user_password') }}" class="form-control @error('user_password', 'post') is-invalid @enderror" placeholder="*********" />
                                    </div>
                                    @error('user_password')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="business_name">Restaurant Name</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="business_name" value="{{ old('business_name') }}" class="form-control" placeholder="Enter business_name" />
                                    </div>
                                    @error('business_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="business_email">Buniness Email</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="business_email" value="{{ old('business_email') }}" class="form-control" placeholder="Enter business email" />
                                    </div>
                                    @error('business_email')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="business_phone">Buniness Phone</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="business_phone" value="{{ old('business_phone') }}" class="form-control" placeholder="Enter business phone" />
                                    </div>
                                    @error('business_phone')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="sub_domain">Sub Domain</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="sub_domain" value="{{ old('sub_domain') }}" class="form-control" placeholder="Enter sub_domain" />
                                    </div>
                                    @error('sub_domain')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="domain">Domain</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="domain" value="{{ old('domain') }}" class="form-control" placeholder="Enter domain" />
                                    </div>
                                    @error('domain')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="pan_number">PAN Number</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="pan_number" value="{{ old('pan_number') }}" class="form-control" placeholder="Enter PAN number" />
                                    </div>
                                    @error('pan_number')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="gstin">GSTIN</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="gstin" value="{{ old('gstin') }}" class="form-control" placeholder="Enter GSTIN" />
                                    </div>
                                    @error('gstin')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="is_gst">Has GST?</label>
                                    <div class="form-control-wrap">
                                        <select name="is_gst" class="form-control">
                                            <option value="1" {{ old('is_gst') == 1 ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ old('is_gst') == 0 ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                    @error('is_gst')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="address">Address</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="address" value="{{ old('address') }}" class="form-control" placeholder="Enter address" />
                                    </div>
                                    @error('address')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="landmark">Landmark</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="landmark" value="{{ old('landmark') }}" class="form-control" placeholder="Enter landmark" />
                                    </div>
                                    @error('landmark')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="pincode">Pincode</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="pincode" value="{{ old('pincode') }}" class="form-control" placeholder="Enter pincode" />
                                    </div>
                                    @error('pincode')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="city">City</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="city" value="{{ old('city') }}" class="form-control" placeholder="Enter city" />
                                    </div>
                                    @error('city')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="state">State</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="state" value="{{ old('state') }}" class="form-control" placeholder="Enter state" />
                                    </div>
                                    @error('state')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="website">Website</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="website" value="{{ old('website') }}" class="form-control" placeholder="Enter website URL" />
                                    </div>
                                    @error('website')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="qr_code">QR Code</label>
                                    <div class="form-control-wrap">
                                        <input type="text" name="qr_code" value="{{ old('qr_code') }}" class="form-control" placeholder="Enter QR code" />
                                    </div>
                                    @error('qr_code')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="status">Status</label>
                                    <div class="form-control-wrap">
                                        <select name="status" class="form-control">
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                             <div class="col-md-4">
                                    <div class="form-group mb-2">
                                        <label class="form-label" for="status"> System Type</label>
                                        <select name="system_type" class="form-control system_type">
                                                <option value="POS"
                                                    {{ old('system_type') == 'POS' ? 'selected' : '' }}>
                                                    POS</option>
                                                <option value="Menu"
                                                    {{ old('system_type') == 'Menu' ? 'selected' : '' }}>
                                                    Menu</option>
                                                <option value="POS-NORMAL"
                                                    {{ old('system_type') == 'POS-NORMAL' ? 'selected' : '' }}>
                                                    POS-NORMAL</option>
                                        </select>
                                    </div>
                                </div>
                                
                                
                              <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="theme">Theme</label>
                                    <div class="form-control-wrap">
                                        <select name="theme" class="form-control theme">
                                            <option value="">Select Theme</option>
                                            @foreach($activeThemes as $value => $label)
                                                <option value="{{ $label }}">
                                                    {{ ucfirst($label) }}
                                                </option>
                                            @endforeach                               
                                        </select>
                                    </div>
                                    @error('theme')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 qrtheme">
                                <div class="form-group">
                                    <label class="form-label" for="qr_theme">Qr Theme</label>
                                    <div class="form-control-wrap">
                                        <select name="qr_theme" class="form-control qr_theme">
                                            <option value="">Select Qr Theme</option>
                                            @foreach($qractiveThemes as $qractive => $labelName)
                                                <option value="{{ $labelName }}">
                                                    {{ ucfirst($labelName) }}
                                                </option>
                                            @endforeach      
                                        </select>
                                    </div>
                                    @error('qr_theme')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="menu_theme">Menu Theme</label>
                                    <div class="form-control-wrap">
                                        <select name="menu_theme" class="form-control menu_theme">
                                            <option value="">Select Menu Theme</option>
                                            @foreach($menuThemes as $menuTheme => $menuThemelabel)
                                                <option value="{{ $menuThemelabel }}">
                                                    {{ ucfirst($menuThemelabel) }}
                                                </option>
                                            @endforeach                                  
                                        </select>
                                    </div>
                                    @error('menu_theme')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>
                        <hr />
                        <button type="submit" class="btn btn-primary"><em class="icon ni ni-save"></em><span>Save</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>


@endsection



@push('scripts')
<script type="text/javascript">
    
        $( document ).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });       
            });
   
    </script>
@endpush

