@extends('superadmin.layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            @include('superadmin.layouts.notification')
        </div>
    </div>

    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">7-Days Free Trial Inquiries</h3>
                <div class="nk-block-des text-soft">
                    <p>Total {{ $webInquiries->total() }} inquiries received.</p>
                </div>

                <form method="get" action="{{ route('superadmin.app-enquiries.web-inquiries') }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" value="{{ request()->input('search') }}"
                            placeholder="Search inquiries...">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="nk-block">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner p-0">
                    <div class="nk-tb-list nk-tb-ulist">
                        <div class="nk-tb-item nk-tb-head">

                            <div class="nk-tb-col"><span class="sub-text">logo</span></div>
                            <div class="nk-tb-col"><span class="sub-text">Details</span></div>
                            {{-- <div class="nk-tb-col"><span class="sub-text">categories</span></div>
                            <div class="nk-tb-col"><span class="sub-text">brands</span></div> --}}
                            <div class="nk-tb-col"><span class="sub-text">Date</span></div>
                            <div class="nk-tb-col"><span class="sub-text">Store Link</span></div>
                            <div class="nk-tb-col"><span class="sub-text">Action</span></div>
                        </div>

                        @forelse($webInquiries as $inquiry)
                            <div class="nk-tb-item">

                                {{-- <div class="nk-tb-col" style="width:100px;">
                                  
                                        <img src="{{ request()->tenant && request()->tenant->dark_logo ? imageUrl(request()->tenant->dark_logo) : asset('no-image.png') }}"
                                            alt="Logo" style="height: 40px; width: auto;">
                                  
                                </div> --}}




                                {{-- Logo --}}
                                <div class="nk-tb-col" style="width:100px;">
                                    @if ($inquiry->logo)
                                        <a href="{{ asset($inquiry->logo) }}" download>
                                            <img src="{{ asset($inquiry->logo) }}" alt="Logo"
                                                style="height: 40px; width: auto; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('no-image.png') }}" alt="No Logo"
                                            style="height: 40px; width: auto; margin-bottom: 5px;">
                                    @endif


                                    {{-- Payment QR Code --}}

                                    @if ($inquiry->payment_qr)
                                        <a href="{{ asset($inquiry->payment_qr) }}" download>
                                            <img src="{{ asset($inquiry->payment_qr) }}" alt="QR Code"
                                                style="height: 40px; width: auto; cursor: pointer; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('no-image.png') }}" alt="No Payment QR Code"
                                            style="height: 40px; width: auto; cursor: pointer; margin-bottom: 5px;">
                                    @endif


                                    {{-- shop photo --}}
                                    @if ($inquiry->shop_photo)
                                        <a href="{{ asset($inquiry->shop_photo) }}" download>
                                            <img src="{{ asset($inquiry->shop_photo) }}" alt="QR Code"
                                                style="height: 40px; width: auto; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('no-image.png') }}" alt="No Payment QR Code"
                                            style="height: 40px; width: auto; margin-bottom: 5px;">
                                    @endif

                                    {{-- owner photo --}}
                                    @if ($inquiry->owner_photo)
                                        <a href="{{ asset($inquiry->owner_photo) }}" download>
                                            <img src="{{ asset($inquiry->owner_photo) }}" alt="QR Code"
                                                style="height: 40px; width: auto; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('no-image.png') }}" alt="No Payment QR Code"
                                            style="height: 40px; width: auto; margin-bottom: 5px;">
                                    @endif
                                </div>



                                <div class="user-name" style="padding: 10px;">

                                    <span class="tb-lead">
                                        <span class="icon ni ni-user"></span> {{ $inquiry->name ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-mobile"></span> +91{{ $inquiry->phone ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-mail"></span> {{ $inquiry->google_email ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span> Business - {{ $inquiry->shop ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span> GST - {{ $inquiry->gstin ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span>PAN Number-
                                        {{ $inquiry->pan_number ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span>Pin Code- {{ $inquiry->pincode ?? 'N/A' }}
                                    </span>



                                    <span class="sub-text">
                                        <span class="icon ni ni-map-pin"></span> City - {{ $inquiry->city ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span>State- {{ $inquiry->state ?? 'N/A' }}
                                    </span>



                                    <span class="sub-text">
                                        <span class="icon ni ni-instagram"></span> Instagram -
                                        {{ $inquiry->instagram_id ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-facebook-f"></span> Facebook -
                                        {{ $inquiry->facebook_id ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-mobile"></span> Color Theme -
                                        {{ $inquiry->website_theme ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-mobile"></span> Domain Name -
                                        {{ $inquiry->domain ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-home"></span> Address - {{ $inquiry->address ?? 'N/A' }}
                                    </span>

                                </div>
                                {{-- 
<div class="nk-tb-col">
    @php
        $categoryNames = isset($inquiry->category_name) ? json_decode($inquiry->category_name, true) : [];
    @endphp
    {{ implode(', ', $categoryNames) }}
</div>

<div class="nk-tb-col">
    @php
        $brandNames = isset($inquiry->brand_name) ? json_decode($inquiry->brand_name, true) : [];
    @endphp
    {{ implode(', ', $brandNames) }}
</div> --}}



                                {{-- <div class="nk-tb-col">
                                    @if (!empty($inquiry->category_name) && count($inquiry->category_name) > 0)
                                        {{ implode(', ', $inquiry->category_name ?? []) }}
                                    @endif
                                </div>

                                <div class="nk-tb-col">
                                    @if (!empty($inquiry->brand_name) && count($inquiry->brand_name) > 0)
                                        {{ implode(', ', $inquiry->brand_name ?? []) }}
                                    @elseif(!empty($inquiry->brands))
                                        @php
                                            $brands = json_decode($inquiry->brands);

                                            $groupedData = [];

                                            foreach ($brands as $item) {
                                                $groupedData[$item->category_name][] = $item->brand_name;
                                            }

                                            // Step 2: Display category-wise brands

                                            foreach ($groupedData as $category => $brands) {
                                                echo "<h6 class='text-bold'>$category</h6>";
                                                echo implode(', ', $brands);
                                                echo '<br><br>';
                                            }

                                        @endphp
                                    @endif
                                </div> --}}




                                <div class="nk-tb-col">
                                    {{ \Carbon\Carbon::parse($inquiry->created_at)->format('d M Y h:i A') }}</div>



                                <div class="nk-tb-col"><a
                                        href="{{ route('superadmin.app-create-web-store', $inquiry->id) }}"> Create
                                        Store</a> </div>

                                <div class="nk-tb-col">
                                    <form action="{{ route('superadmin.app-enquiries.delete', $inquiry->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-danger btn-sm"
                                            style="margin-bottom:5px;">
                                            <em class="icon ni ni-trash"></em>
                                        </button>
                                    </form>


                                    <form action="{{ route('superadmin.app-enquiries.status.update', $inquiry->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="inquiry_status" onchange="this.form.submit()"
                                            class="form-control text-white"
                                            style="    width: 102px; background-color:  {{ $inquiry->inquiry_status == 'pending' ? '#ffc107' : ($inquiry->inquiry_status == 'completed' ? '#28a745' : '#ffffff') }};">



                                            <option value="pending" style="background-color: #ffc107; color: black;"
                                                {{ $inquiry->inquiry_status == 'pending' ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="completed"style="background-color: #28a745; color: white;"
                                                {{ $inquiry->inquiry_status == 'completed' ? 'selected' : '' }}> Completed
                                            </option>
                                        </select>
                                    </form>

                                    <a href="{{ route('superadmin.app-enquiries.web-inquiries.show', $inquiry->id) }}"
                                        class="btn btn-icon btn-primary btn-sm" title="View Details"
                                        style="margin-bottom:5px;">
                                        <em class="icon ni ni-eye"></em>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="nk-tb-item">
                                <div class="nk-tb-col" colspan="7">No inquiries found.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="card-inner">
                    <div class="nk-block-between-md g-3">
                        <div class="g">
                            {{-- {{ $webInquiries->links('superadmin.bootstrap-5') }} --}}
                            {{ $webInquiries->appends(['search' => request()->input('search')])->links('superadmin.bootstrap-5') }}

                        </div>
                        <div class="g">
                            <form method="get">
                                <div class="pagination-goto d-flex align-items-center gx-3">
                                    <div>Show</div>
                                    <div>
                                        <select name="limit" onchange="this.form.submit();"
                                            class="form-select js-select2">
                                            @foreach ([5, 10, 20, 50, 100, 200] as $limit)
                                                <option value="{{ $limit }}"
                                                    @if ($webInquiries->perPage() == $limit) selected @endif>{{ $limit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>of {{ $webInquiries->total() }}</div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
