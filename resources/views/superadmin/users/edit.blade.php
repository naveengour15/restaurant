@extends('superadmin.layouts.app')

@section('content')
    <form action="{{ route('superadmin.users.update', $user->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="components-preview  mx-auto">
            <div class="nk-block-head nk-block-head-lg ">
                <div class="nk-block-between">

                    <div class="nk-block-head-content">
                        <div class="nk-block-head-sub">
                            <a class="back-to" href="{{ route('superadmin.users.index') }}"><em
                                    class="icon ni ni-arrow-left"></em><span>Members</span></a>
                        </div>
                        <h5 class="nk-block-title fw-normal">Edit Member</h5>
                        <!-- <div class="nk-block-des">
                        <p class="lead">Examples and usage guidelines for form control styles, layout options, and custom components for creating a wide variety of forms. Here’s a quick example to demonstrate form styles, so use these classes to opt into their customized displays.</p>
                    </div> -->
                    </div>
                    <div class="nk-block-head-content">
                        <div class="toggle-wrap nk-block-tools-toggle">
                            <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1"
                                data-target="pageMenu"><em class="icon ni ni-menu-alt-r"></em></a>
                            <div class="toggle-expand-content" data-content="pageMenu">
                                <ul class="nk-block-tools g-3">
                                    <li><button type="submit" class="btn btn-primary"><em
                                                class="icon ni ni-save"></em><span>Update</span></button></li>
                                </ul>
                            </div>
                        </div><!-- .toggle-wrap -->
                    </div>
                </div>

            </div><!-- .nk-block-head -->

            <div class="nk-block nk-block-lg">

                <div class="card card-bordered card-preview">
                    <div class="card-inner">
                        <div class="preview-block">

                            <div class="row gy-4">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="name">Name</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="name" value="{{ old('name') ?? $user->name }}"
                                                class="form-control @error('name', 'post') is-invalid @enderror"
                                                placeholder="Enter name">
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
                                            <input type="text" name="email" value="{{ old('email') ?? $user->email }}"
                                                class="form-control @error('email', 'post') is-invalid @enderror"
                                                placeholder="Enter first name">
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
                                            <input type="text" name="mobile_number"
                                                value="{{ old('mobile_number') ?? $user->mobile_number }}"
                                                class="form-control @error('email', 'post') is-invalid @enderror"
                                                placeholder="Enter first name">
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
                                            <input type="password" name="user_password" value="{{ old('user_password') }}"
                                                class="form-control @error('user_password', 'post') is-invalid @enderror"
                                                placeholder="*********">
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
                                            <input type="text" name="business_name"
                                                value="{{ old('business_name', $tenant->name ?? '') }}"
                                                class="form-control" placeholder="Enter business name" />
                                        </div>
                                        @error('business_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="business_email">Business Email</label>
                                        <div class="form-control-wrap">
                                            <input type="email" name="business_email"
                                                value="{{ old('business_email', $tenant->email ?? '') }}"
                                                class="form-control" placeholder="Enter business email" />
                                        </div>
                                        @error('business_email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="business_phone">Business Phone</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="business_phone"
                                                value="{{ old('business_phone', $tenant->phone ?? '') }}"
                                                class="form-control" placeholder="Enter business phone" />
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
                                            <input type="text" name="sub_domain"
                                                value="{{ old('sub_domain', $tenant->sub_domain ?? '') }}"
                                                class="form-control" placeholder="Enter sub domain" />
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
                                            <input type="text" name="domain"
                                                value="{{ old('domain', $tenant->domain ?? '') }}" class="form-control"
                                                placeholder="Enter domain" />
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
                                            <input type="text" name="pan_number"
                                                value="{{ old('pan_number', $tenant->pan_number ?? '') }}"
                                                class="form-control" placeholder="Enter PAN number" />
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
                                            <input type="text" name="gstin"
                                                value="{{ old('gstin', $tenant->gstin ?? '') }}" class="form-control"
                                                placeholder="Enter GSTIN" />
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
                                                <option value="1"
                                                    {{ old('is_gst', $tenant->is_gst ?? '') == 1 ? 'selected' : '' }}>Yes
                                                </option>
                                                <option value="0"
                                                    {{ old('is_gst', $tenant->is_gst ?? '') == 0 ? 'selected' : '' }}>No
                                                </option>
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
                                            <input type="text" name="address"
                                                value="{{ old('address', $tenant->address ?? '') }}" class="form-control"
                                                placeholder="Enter address" />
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
                                            <input type="text" name="landmark"
                                                value="{{ old('landmark', $tenant->landmark ?? '') }}"
                                                class="form-control" placeholder="Enter landmark" />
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
                                            <input type="text" name="pincode"
                                                value="{{ old('pincode', $tenant->pincode ?? '') }}" class="form-control"
                                                placeholder="Enter pincode" />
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
                                            <input type="text" name="city"
                                                value="{{ old('city', $tenant->city ?? '') }}" class="form-control"
                                                placeholder="Enter city" />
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
                                            <input type="text" name="state"
                                                value="{{ old('state', $tenant->state ?? '') }}" class="form-control"
                                                placeholder="Enter state" />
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
                                            <input type="text" name="website"
                                                value="{{ old('website', $tenant->website ?? '') }}" class="form-control"
                                                placeholder="Enter website URL" />
                                        </div>
                                        @error('website')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="status">Status</label>
                                        <div class="form-control-wrap">
                                            <select name="status" class="form-control">
                                                <option value="active"
                                                    {{ old('status', $tenant->status ?? '') == 'active' ? 'selected' : '' }}>
                                                    Active</option>
                                                <option value="inactive"
                                                    {{ old('status', $tenant->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                                    Inactive</option>
                                            </select>
                                        </div>
                                        @error('status')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="qrcodeimage">QRCode Upload</label>
                                        <div id="qrcode-img-preview" style="margin-top: 5px;">
                                            <input type="file" name="qrcodeimage" id="qrcode-choose-file"
                                                class="form-control" style="opacity: 0;height:100%;">
                                            <img src="{{ imageUrl($tenant->qr_code ?? '', 'upload_image') }}"
                                                id="qrcodeimage" style="max-width: 200px;;">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="images">Business Logo White</label>
                                        <div id="img-preview" style="margin-top: 5px;">
                                            <input type="file" name="images" id="choose-file" class="form-control"
                                                style="opacity: 0;height:100%;">
                                            <img src="{{ imageUrl($tenant->logo ?? '', 'upload_image') }}" id="myimage"
                                                style="max-width: 200px;;">
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="images">Business Logo Dark</label>
                                        <div id="darklogo-img-preview" style="margin-top: 5px;">
                                            <input type="file" name="dark_logo" id="darklogo-choose-file"
                                                class="form-control" style="opacity: 0;height:100%;">
                                            <img src="{{ imageUrl($tenant->dark_logo ?? '', 'upload_image') }}"
                                                id="darklogo" style="max-width: 200px;;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="faviconimage">Favicon Upload</label>
                                        <div id="favicon-img-preview" style="margin-top: 5px;">
                                            <input type="file" name="favicon" id="favicon-choose-file"
                                                class="form-control" style="opacity: 0;height:100%;">
                                            <img src="{{ imageUrl($tenant->favicon ?? '', 'upload_image') }}"
                                                id="favicon" style="max-width: 200px;;">
                                        </div>
                                    </div>
                                </div>



                                <div class="col-md-12">
                                    <hr>
                                    <h2 style="    color: #854fff;    font-weight: bold;    font-size: 16px;"
                                        class="form-label" for="">Menu Theme & Color</h2>
                                    <hr>
                                    <div class="row">
                                        @php
                                            $theme = $tenant->css_theme;
                                        @endphp

                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label">Start Gradient Color</label>
                                                <input type="text" name="css_theme[startGradientColor]"
                                                    value="{{ $theme['startGradientColor'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label">Center Gradient Color</label>
                                                <input type="text" name="css_theme[centerGradientColor]"
                                                    value="{{ $theme['centerGradientColor'] ?? '' }}"
                                                    class="form-control" placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label">End Gradient Color</label>
                                                <input type="text" name="css_theme[endGradientColor]"
                                                    value="{{ $theme['endGradientColor'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label">Button Text Color</label>
                                                <input type="text" name="css_theme[buttonTextColor]"
                                                    value="{{ $theme['buttonTextColor'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label">White Button Text Color</label>
                                                <input type="text" name="css_theme[whiteButtonTextColor]"
                                                    value="{{ $theme['whiteButtonTextColor'] ?? '' }}"
                                                    class="form-control" placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label">Brand Background</label>
                                                <input type="text" name="css_theme[brandbg]"
                                                    value="{{ $theme['brandbg'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label">Categories Background</label>
                                                <input type="text" name="css_theme[catbg]"
                                                    value="{{ $theme['catbg'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status">Offer Background</label>
                                                <input type="text" name="css_theme[Offerdbg]"
                                                    value="{{ $theme['Offerdbg'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status">Offer Text color</label>
                                                <input type="text" name="css_theme[OfferText]"
                                                    value="{{ $theme['OfferText'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>


                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status">Out of Stock Background</label>
                                                <input type="text" name="css_theme[OutofStockdbg]"
                                                    value="{{ $theme['OutofStockdbg'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status">Out of Stock Text color</label>
                                                <input type="text" name="css_theme[OutofStockText]"
                                                    value="{{ $theme['OutofStockText'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status">Limited Stock Background</label>
                                                <input type="text" name="css_theme[LimitedStockdbg]"
                                                    value="{{ $theme['LimitedStockdbg'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status">Limited Stock Text color</label>
                                                <input type="text" name="css_theme[LimitedStockText]"
                                                    value="{{ $theme['LimitedStockText'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>


                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status"> High on Demand
                                                    Background</label>
                                                <input type="text" name="css_theme[HighDemandbg]"
                                                    value="{{ $theme['HighDemandbg'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status"> High on Demand Text
                                                    color</label>
                                                <input type="text" name="css_theme[HighDemandText]"
                                                    value="{{ $theme['HighDemandText'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group mb-2">
                                                <label class="form-label" for="status"> Website Background</label>
                                                <input type="text" name="css_theme[Websitebg]"
                                                    value="{{ $theme['Websitebg'] ?? '' }}" class="form-control"
                                                    placeholder="Enter color" />
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-3">
                                                <div class="form-group mb-2">
                                                    <label class="form-label" for="status"> Product Card</label>
                                                    <input type="text" name="css_theme[ProductCard]" value="{{ $theme['ProductCard'] ?? '' }}" class="form-control" placeholder="Enter color" />
                                                </div>
                                            </div>
                                             <div class="col-md-3">
                                                <div class="form-group mb-2">
                                                    <label class="form-label" for="status"> Product Card Text</label>
                                                    <input type="text" name="css_theme[ProductCardText]" value="{{ $theme['ProductCardText'] ?? '' }}" class="form-control" placeholder="Enter color" />
                                                </div>
                                            </div> -->

                                    </div>

                                </div>

                                <div class="col-md-3">
                                    <div class="form-group mb-2">
                                        <label class="form-label" for="status"> System Type</label>
                                        <select name="system_type" class="form-control system_type">
                                                <option value="POS"
                                                    {{ old('system_type', $tenant->system_type ?? '') == 'POS' ? 'selected' : '' }}>
                                                    POS</option>
                                                <option value="Menu"
                                                    {{ old('system_type', $tenant->system_type ?? '') == 'Menu' ? 'selected' : '' }}>
                                                    Menu</option>
                                                    <option value="POS-NORMAL"
                                                     {{ old('system_type', $tenant->system_type ?? '') == 'POS-NORMAL' ? 'selected' : '' }}>
                                                     POS Normal
                                                    </option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label" for="theme">Theme</label>
                                        <div class="form-control-wrap">
                                            <select name="theme" class="form-control theme">
                                                @foreach($activeThemes as $value => $label)
                                                    <option value="{{ $label }}" 
                                                        {{ old('theme', $tenant->theme ?? '') == $label ? 'selected' : '' }}>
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

                                <div class="col-md-3 qrtheme">
                                    <div class="form-group">
                                        <label class="form-label" for="qr_theme">Qr Theme</label>
                                        <div class="form-control-wrap">
                                            <select name="qr_theme" class="form-control qr_theme">
                                                @foreach($qractiveThemes as $qractive => $labelName)
                                                    <option value="{{ $labelName }}" 
                                                        {{ old('qr_theme', $tenant->qr_theme ?? '') == $labelName ? 'selected' : '' }}>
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

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label" for="menu_theme">Menu Theme</label>
                                        <div class="form-control-wrap">
                                            <select name="menu_theme" class="form-control menu_theme">
                                                @foreach($menuThemes as $menuTheme => $menuThemelabel)
                                                    <option value="{{ $menuThemelabel }}" 
                                                        {{ old('menu_theme', $tenant->menu_theme ?? '') == $menuThemelabel ? 'selected' : '' }}>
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
                            <hr>
                            <button type="submit" class="btn btn-primary"><em
                                    class="icon ni ni-save"></em><span>Update</span></button>

                        </div>
                    </div>
                </div><!-- .card-preview -->




            </div><!-- .nk-block -->



        </div><!-- .components-preview -->
    </form>
@endsection


@push('scripts')

<script src="{{ asset('adminAssests/js/jquery-3.7.1.min.js') }}"></script>
    <script>
       
        const chooseFile = document.getElementById("choose-file");
        const imgPreview = document.getElementById("img-preview");
        const myimage = document.getElementById("myimage");
        chooseFile.addEventListener("change", function() {
            getImgData();
        });

        function getImgData() {
            const files = chooseFile.files[0];
            if (files) {
                const fileReader = new FileReader();
                fileReader.readAsDataURL(files);
                fileReader.addEventListener("load", function() {
                    myimage.src = this.result;
                });
            }
        }
        imgPreview.addEventListener("click", function() {
            chooseFile.click();
        });


        const qrcodechooseFile = document.getElementById("qrcode-choose-file");
        const qrcodeimgPreview = document.getElementById("qrcode-img-preview");
        const qrcodeimage = document.getElementById("qrcodeimage");
        qrcodechooseFile.addEventListener("change", function() {
            getImgData();
        });

        function getImgData() {
            const files = qrcodechooseFile.files[0];
            if (files) {
                const fileReader = new FileReader();
                fileReader.readAsDataURL(files);
                fileReader.addEventListener("load", function() {
                    qrcodeimage.src = this.result;
                });
            }
        }
        qrcodeimgPreview.addEventListener("click", function() {
            qrcodechooseFile.click();
        });




        const darklogochooseFile = document.getElementById("darklogo-choose-file");
        const darklogoimgPreview = document.getElementById("darklogo-img-preview");
        const darklogoimage = document.getElementById("darklogo");
        darklogochooseFile.addEventListener("change", function() {
            getdarkImgData();
        });

        function getdarkImgData() {
            const files = darklogochooseFile.files[0];
            if (files) {
                const fileReader = new FileReader();
                fileReader.readAsDataURL(files);
                fileReader.addEventListener("load", function() {
                    darklogoimage.src = this.result;
                });
            }
        }
        darklogoimgPreview.addEventListener("click", function() {
            darklogochooseFile.click();
        });


        const faviconchooseFile = document.getElementById("favicon-choose-file");
        const faviconimgPreview = document.getElementById("favicon-img-preview");
        const faviconimage = document.getElementById("favicon");
        faviconchooseFile.addEventListener("change", function() {
            getFaviconImgData();
        });

        function getFaviconImgData() {
            const files = faviconchooseFile.files[0];
            if (files) {
                const fileReader = new FileReader();
                fileReader.readAsDataURL(files);
                fileReader.addEventListener("load", function() {
                    faviconimage.src = this.result;
                });
            }
        }
        faviconimgPreview.addEventListener("click", function() {
            faviconchooseFile.click();
        });


        $(document).on('change', '.system_type', function(){
           let systmeType = $(this).val();
           
           if(systmeType == 'POS' ) {
                $('.qrtheme').show();
           } else {
                $('.qr_menu').val('');
                $('.qrtheme').hide();
           }
        });
    </script>
@endpush
