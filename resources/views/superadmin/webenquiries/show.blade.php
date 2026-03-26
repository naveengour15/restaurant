@extends('superadmin.layouts.app')
@section('content')
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between g-3">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">
                    Web Enquiry /
                    <strong class="text-primary small">{{ $enquiry->name }}</strong>
                </h3>
            </div>
            <div class="nk-block-head-content">
                <a href="{{ route('superadmin.app-enquiries.web-enquiries') }}"
                    class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                    <em class="icon ni ni-arrow-left"></em><span>Back</span>
                </a>
            </div>
        </div>
    </div>

    <div class="nk-block">
        <div class="card">
            <div class="card-aside-wrap">
                <div class="card-content">

                    {{-- Tabs --}}
                    <ul class="nav nav-tabs nav-tabs-mb-icon nav-tabs-card">
                        <li class="nav-item">
                            <a class="nav-link active">
                                <em class="icon ni ni-user-circle"></em>
                                <span>Enquiry Details</span>
                            </a>
                        </li>
                    </ul>

                    <div class="card-inner">
                        <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Basic Information</h5>
                                <p>Complete details submitted by the customer.</p>
                            </div>

                            <div class="profile-ud-list">

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Full Name</span>
                                        <span class="profile-ud-value">{{ $enquiry->name }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Restaurant Name</span>
                                        <span class="profile-ud-value">{{ $enquiry->restaurant_name }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Phone</span>
                                        <span class="profile-ud-value">+91{{ $enquiry->phone }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Email</span>
                                        <span class="profile-ud-value">{{ $enquiry->google_email }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Business Name</span>
                                        <span class="profile-ud-value">{{ $enquiry->shop }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">GST Number</span>
                                        <span class="profile-ud-value">{{ $enquiry->gstin }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">PAN Number</span>
                                        <span class="profile-ud-value">{{ $enquiry->pan_number }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Address</span>
                                        <span class="profile-ud-value">
                                            {{ $enquiry->address }},
                                            {{ $enquiry->city }},
                                            {{ $enquiry->state }} - {{ $enquiry->pincode }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website Theme Color</span>
                                        <span class="profile-ud-value">{{ $enquiry->website_theme }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website Theme Name</span>
                                        <span class="profile-ud-value">{{ $enquiry->website_theme_name }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Domain</span>
                                        <span class="profile-ud-value">{{ $enquiry->domain }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Instagram</span>
                                        <span class="profile-ud-value">{{ $enquiry->instagram_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Facebook</span>
                                        <span class="profile-ud-value">{{ $enquiry->facebook_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Twitter</span>
                                        <span class="profile-ud-value">{{ $enquiry->twitter_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">YouTube</span>
                                        <span class="profile-ud-value">{{ $enquiry->youtube_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Status</span>
                                        <span class="profile-ud-value">{{ $enquiry->inquiry_status }}</span>
                                    </div>
                                </div>

                                 <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">System Type</span>
                                        <span class="profile-ud-value">{{ $enquiry->system_type }}</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                        
                        <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Uploaded Documents</h5>
                            </div>

                            <div class="row g-3">

                                @php
                                    $documents = [
                                        'logo' => 'Business Logo',
                                        'payment_qr' => 'Payment QR Code',
                                        'shop_photo' => 'Shop Photo',
                                        'owner_photo' => 'Owner Photo',
                                    ];
                                @endphp

                                @foreach ($documents as $field => $label)
                                    @if (!empty($enquiry->$field))
                                        <div class="col-md-3 text-center">

                                            <span class="d-block mb-2 fw-bold text-muted">
                                                {{ $label }}
                                            </span>

                                            <a href="{{ asset($enquiry->$field) }}" target="_blank">
                                                <img src="{{ asset($enquiry->$field) }}" class="img-thumbnail"
                                                    style="height: 150px; object-fit: contain;">
                                            </a>

                                        </div>
                                    @endif
                                @endforeach

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
