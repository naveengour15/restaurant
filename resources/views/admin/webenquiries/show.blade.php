@extends('superadmin.layouts.app')
@section('content')
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between g-3">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">
                    Web Inquiry /
                    <strong class="text-primary small">{{ $inquiry->name }}</strong>
                </h3>
            </div>
            <div class="nk-block-head-content">
                <a href="{{ route('superadmin.app-enquiries.web-inquiries') }}"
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
                                <span>Inquiry Details</span>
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
                                        <span class="profile-ud-value">{{ $inquiry->name }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Phone</span>
                                        <span class="profile-ud-value">+91{{ $inquiry->phone }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Email</span>
                                        <span class="profile-ud-value">{{ $inquiry->google_email }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Business Name</span>
                                        <span class="profile-ud-value">{{ $inquiry->shop }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">GST Number</span>
                                        <span class="profile-ud-value">{{ $inquiry->gstin }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">PAN Number</span>
                                        <span class="profile-ud-value">{{ $inquiry->pan_number }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Address</span>
                                        <span class="profile-ud-value">
                                            {{ $inquiry->address }},
                                            {{ $inquiry->city }},
                                            {{ $inquiry->state }} - {{ $inquiry->pincode }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website Theme Color</span>
                                        <span class="profile-ud-value">{{ $inquiry->website_theme }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website Theme Name</span>
                                        <span class="profile-ud-value">{{ $inquiry->website_theme_name }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Domain</span>
                                        <span class="profile-ud-value">{{ $inquiry->domain }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Instagram</span>
                                        <span class="profile-ud-value">{{ $inquiry->instagram_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Facebook</span>
                                        <span class="profile-ud-value">{{ $inquiry->facebook_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Twitter</span>
                                        <span class="profile-ud-value">{{ $inquiry->twitter_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">YouTube</span>
                                        <span class="profile-ud-value">{{ $inquiry->youtube_id }}</span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Status</span>
                                        <span class="profile-ud-value">{{ $inquiry->inquiry_status }}</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Categories & Brands --}}
                        <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Categories & Brands</h5>
                            </div>

                            <div class="profile-ud-list">
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Categories</span>
                                        <span class="profile-ud-value">
                                            {{ !empty($inquiry->category_name) ? implode(', ', $inquiry->category_name) : 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Brands</span>
                                        <span class="profile-ud-value">
                                            @if (!empty($inquiry->brands))
                                                @php
                                                    $brands = json_decode($inquiry->brands, true);
                                                    $brandNames = [];

                                                    if (is_array($brands)) {
                                                        foreach ($brands as $item) {
                                                            $brandNames[] = $item['brand_name'];
                                                        }
                                                    }
                                                @endphp

                                                {{ !empty($brandNames) ? implode(', ', array_unique($brandNames)) : 'N/A' }}
                                            @else
                                                N/A
                                            @endif
                                        </span>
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
                                    @if (!empty($inquiry->$field))
                                        <div class="col-md-3 text-center">

                                            <span class="d-block mb-2 fw-bold text-muted">
                                                {{ $label }}
                                            </span>

                                            <a href="{{ asset($inquiry->$field) }}" target="_blank">
                                                <img src="{{ asset($inquiry->$field) }}" class="img-thumbnail"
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
