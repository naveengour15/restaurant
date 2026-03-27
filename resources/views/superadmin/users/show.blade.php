@extends('superadmin.layouts.app')
@section('content')
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between g-3">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Member / <strong
                        class="text-primary small">{{ $user->name . ' ' . $user->surname }}</strong></h3>
            </div>
            <div class="nk-block-head-content">
                <a href="{{ route('superadmin.users.index') }}"
                    class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em
                        class="icon ni ni-arrow-left"></em><span>Back</span></a>
                <a href="{{ route('superadmin.users.index') }}"
                    class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em
                        class="icon ni ni-arrow-left"></em></a>
            </div>
        </div>
    </div>
    <!-- .nk-block-head -->
    <div class="nk-block">
        <div class="card">
            <div class="card-aside-wrap">
                <div class="card-content">
                    <ul class="nav nav-tabs nav-tabs-mb-icon nav-tabs-card">
                        <li class="nav-item">

                            <a class="nav-link " href="{{ route('superadmin.users.show', $user->id) }}"><em
                                    class="icon ni ni-user-circle"></em><span>Retailer</span></a>
                        </li>

                    </ul>
                    <!-- .nav-tabs -->
                    <div class="card-inner">
                        <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Retailer Information</h5>
                                <p>Complete details submitted by the retailer.</p>
                            </div>
                            <!-- .nk-block-head -->
                            <div class="profile-ud-list">

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Full Name</span>
                                        <span class="profile-ud-value">{{ $user->name . ' ' . $user->surname }}</span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Mobile</span>
                                        <span class="profile-ud-value">
                                            {{ $user->mobile_number ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Email</span>
                                        <span class="profile-ud-value">{{ $user->email ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Business Name</span>
                                        <span class="profile-ud-value">{{ $user->tenant->name ?? 'N/A' }}</span>
                                    </div>
                                </div>


                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">GST Number</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->gstin ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">PAN Number</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->pan_number ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                @php
                                    $address = collect([
                                        $user->tenant->address ?? null,
                                        $user->tenant->city ?? null,
                                        $user->tenant->landmark ?? null,
                                        $user->tenant->state ?? null,
                                        $user->tenant->pincode ?? null,
                                    ])
                                        ->filter()
                                        ->implode(', ');
                                @endphp
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Address</span>
                                        <span class="profile-ud-value">

                                            {{-- {{ $user->tenant->address }}
                                            {{ $user->tenant->city }} {{ $user->tenant->landmark }}
                                            {{ $user->tenant->state }} {{ $user->tenant->pincode }} --}}
                                            {{ $address ?: 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website </span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->website ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website Theme Name</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->theme ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Domain</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->domain ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Payment Status</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->payment_option ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Store Status</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->store_status ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <!-- .profile-ud-list -->
                        </div>

                        <!-- ================= BILLING ================= -->
                        <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Plan / Billing Details</h5>
                            </div>

                            <div class="profile-ud-list">

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Plan Name</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->latestBilling->plan_name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Plan For</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->latestBilling->plan_for ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>


                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Plan Duration</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->latestBilling->plan_duration ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>


                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Paln Amount</span>
                                        <span class="profile-ud-value">
                                            ₹{{ $user->tenant->latestBilling->plan_amount ?? '0' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Offer Amount</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->latestBilling->offer_amount ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Payable Amount</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->latestBilling->payable_amount ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Payment Status</span>
                                        <span class="profile-ud-value">
                                            {{ $user->tenant->latestBilling->payment_status ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                @php
                                    $billing = optional($user->tenant)->latestBilling;
                                @endphp

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Start Date</span>
                                        <span class="profile-ud-value">

                                            

                                            {{ $billing && $billing->plan_start_date
                                                ? \Carbon\Carbon::parse($billing->plan_start_date)->format('d-m-Y')
                                                : 'N/A' }}

                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">End Date</span>
                                        <span class="profile-ud-value">

                                          

                                            {{ $billing && $billing->plan_end_date
                                                ? \Carbon\Carbon::parse($billing->plan_end_date)->format('d-m-Y')
                                                : 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ================= CATEGORY & BRANDS ================= -->
                        <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Categories & Brands</h5>
                            </div>

                            <div class="profile-ud-list">

                                @forelse($categories as $category)
                                    @php
                                        $brands = $category->products->pluck('brand.name')->filter()->unique();
                                    @endphp

                                    @if ($brands->count())
                                        <div class="profile-ud-item">
                                            <div class="profile-ud wider">

                                                <!-- Category -->
                                                <span class="profile-ud-label fw-bold">
                                                    {{ $category->name }}
                                                </span>

                                                <!-- Brands -->
                                                <span class="profile-ud-value d-block mt-1">
                                                    @foreach ($brands as $brand)
                                                        <div>• {{ $brand }}</div>
                                                    @endforeach
                                                </span>

                                            </div>
                                        </div>
                                    @endif

                                @empty
                                    <span class="profile-ud-value">No Data Found</span>
                                @endforelse

                            </div>
                        </div>



                        <!-- ================= DOCUMENTS ================= -->
                        <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Uploaded Documents</h5>
                            </div>

                            <div class="row g-3">

                                @php
                                    $docs = [
                                        'qr_code' => 'QR Code',
                                        'logo' => 'Business Logo (White)',
                                        'dark_logo' => 'Business Logo (Dark)',
                                        'favicon' => 'Favicon',
                                    ];
                                @endphp

                                @foreach ($docs as $field => $label)
                                    @if (!empty($user->tenant->$field))
                                        <div class="col-md-3 text-center">

                                            <span class="d-block mb-2 fw-bold text-muted">
                                                {{ $label }}
                                            </span>

                                            <a href="{{ imageUrl($user->tenant->$field) }}" target="_blank">
                                                <img src="{{ imageUrl($user->tenant->$field) }}" class="img-thumbnail"
                                                    style="height:120px; object-fit:contain;">
                                            </a>

                                        </div>
                                    @endif
                                @endforeach

                            </div>
                        </div>


                        <!-- .nk-block -->
                    </div>
                    <!-- .card-inner -->
                </div>

                <!-- .card-aside -->
            </div>
            <!-- .card-aside-wrap -->
        </div>
        <!-- .card -->
    </div>
    <!-- .nk-block -->
@endsection
