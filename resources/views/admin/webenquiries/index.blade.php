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
                    <p>Total 1 inquiries received.</p>
                </div>

                <form method="get" action="{{ route('superadmin.app-enquiries.web-enquiries') }}">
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

                        @forelse($webInquiries as $enquiry)
                            <div class="nk-tb-item">

                                {{-- <div class="nk-tb-col" style="width:100px;">
                                  
                                        <img src="{{ request()->tenant && request()->tenant->dark_logo ? imageUrl(request()->tenant->dark_logo) : asset('no-image.png') }}"
                                            alt="Logo" style="height: 40px; width: auto;">
                                  
                                </div> --}}

                                {{-- Logo --}}
                                
                                <div class="nk-tb-col" style="width:100px;">
                                    @if ($enquiry->logo)
                                        <a href="{{ asset($enquiry->logo) }}" download>
                                            <img src="{{ asset($enquiry->logo) }}" alt="Logo"
                                                style="height: 40px; width: auto; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('adminAssests/img/placeholder-img.jpg') }}" alt="No Logo"
                                            style="height: 40px; width: auto; margin-bottom: 5px;">
                                    @endif


                                    {{-- Payment QR Code --}}

                                    @if ($enquiry->payment_qr)
                                        <a href="{{ asset($enquiry->payment_qr) }}" download>
                                            <img src="{{ asset($enquiry->payment_qr) }}" alt="QR Code"
                                                style="height: 40px; width: auto; cursor: pointer; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('no-image.png') }}" alt="No Payment QR Code"
                                            style="height: 40px; width: auto; cursor: pointer; margin-bottom: 5px;">
                                    @endif


                                    {{-- shop photo --}}
                                    @if ($enquiry->shop_photo)
                                        <a href="{{ asset($enquiry->shop_photo) }}" download>
                                            <img src="{{ asset($enquiry->shop_photo) }}" alt="QR Code"
                                                style="height: 40px; width: auto; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('no-image.png') }}" alt="No Payment QR Code"
                                            style="height: 40px; width: auto; margin-bottom: 5px;">
                                    @endif

                                    {{-- owner photo --}}
                                    @if ($enquiry->owner_photo)
                                        <a href="{{ asset($enquiry->owner_photo) }}" download>
                                            <img src="{{ asset($enquiry->owner_photo) }}" alt="QR Code"
                                                style="height: 40px; width: auto; margin-bottom: 5px;">
                                        </a>
                                    @else
                                        <img src="{{ asset('no-image.png') }}" alt="No Payment QR Code"
                                            style="height: 40px; width: auto; margin-bottom: 5px;">
                                    @endif
                                </div>



                                <div class="user-name" style="padding: 10px;">

                                    <span class="tb-lead">
                                        <span class="icon ni ni-user"></span> {{ $enquiry->name ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-mobile"></span> +91{{ $enquiry->phone ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-mail"></span> {{ $enquiry->google_email ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span> Business - {{ $enquiry->shop ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span> GST - {{ $enquiry->gstin ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span>PAN Number-
                                        {{ $enquiry->pan_number ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span>Pin Code- {{ $enquiry->pincode ?? 'N/A' }}
                                    </span>



                                    <span class="sub-text">
                                        <span class="icon ni ni-map-pin"></span> City - {{ $enquiry->city ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-lock"></span>State- {{ $enquiry->state ?? 'N/A' }}
                                    </span>



                                    <span class="sub-text">
                                        <span class="icon ni ni-instagram"></span> Instagram -
                                        {{ $enquiry->instagram_id ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-facebook-f"></span> Facebook -
                                        {{ $enquiry->facebook_id ?? 'N/A' }}
                                    </span>

                                    <span class="sub-text">
                                        <span class="icon ni ni-mobile"></span> Color Theme -
                                        {{ $enquiry->website_theme ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-mobile"></span> Domain Name -
                                        {{ $enquiry->domain ?? 'N/A' }}
                                    </span>
                                    <span class="sub-text">
                                        <span class="icon ni ni-home"></span> Address - {{ $enquiry->address ?? 'N/A' }}
                                    </span>

                                </div>
                                {{-- 
                                    <div class="nk-tb-col">
                                        @php
                                            $categoryNames = isset($enquiry->category_name) ? json_decode($enquiry->category_name, true) : [];
                                        @endphp
                                        {{ implode(', ', $categoryNames) }}
                                    </div>

                                    <div class="nk-tb-col">
                                        @php
                                            $brandNames = isset($enquiry->brand_name) ? json_decode($enquiry->brand_name, true) : [];
                                        @endphp
                                        {{ implode(', ', $brandNames) }}
                                    </div> --}}

                                {{-- <div class="nk-tb-col">
                                    @if (!empty($enquiry->category_name) && count($enquiry->category_name) > 0)
                                        {{ implode(', ', $enquiry->category_name ?? []) }}
                                    @endif
                                </div>

                                <div class="nk-tb-col">
                                    @if (!empty($enquiry->brand_name) && count($enquiry->brand_name) > 0)
                                        {{ implode(', ', $enquiry->brand_name ?? []) }}
                                    @elseif(!empty($enquiry->brands))
                                        @php
                                            $brands = json_decode($enquiry->brands);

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
                                    {{ \Carbon\Carbon::parse($enquiry->created_at)->format('d M Y h:i A') }}</div>

                                <div class="nk-tb-col"><a
                                        href="{{ route('superadmin.app-create-web-store', $enquiry->id) }}"> Create
                                        Store</a> </div>

                                <div class="nk-tb-col">
                                    <form action="{{ route('superadmin.app-enquiries.delete', $enquiry->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-danger btn-sm"
                                            style="margin-bottom:5px;">
                                            <em class="icon ni ni-trash"></em>
                                        </button>
                                    </form>

                                    <form action="{{ route('superadmin.app-enquiries.status.update', $enquiry->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="inquiry_status" onchange="this.form.submit()"
                                            class="form-control text-white"
                                            style="    width: 102px; background-color:  {{ $enquiry->inquiry_status == 'pending' ? '#ffc107' : ($enquiry->inquiry_status == 'completed' ? '#28a745' : '#ffffff') }};">

                                            <option value="pending" style="background-color: #ffc107; color: black;"
                                                {{ $enquiry->inquiry_status == 'pending' ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="completed"style="background-color: #28a745; color: white;"
                                                {{ $enquiry->inquiry_status == 'completed' ? 'selected' : '' }}> Completed
                                            </option>
                                        </select>
                                    </form>

                                    <a href="{{ route('superadmin.app-enquiries.web-enquiries.show', $enquiry->id) }}"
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
                            {{-- {{ $webInquiries->appends(['search' => request()->input('search')])->links('superadmin.bootstrap-5') }} --}}

                        </div>
                        <div class="g">
                            <form method="get">
                                <div class="pagination-goto d-flex align-items-center gx-3">
                                    <div>Show</div>
                                    <div>
                                        <select name="limit" onchange="this.form.submit();"
                                            class="form-select js-select2">
                                            {{-- @foreach ([5, 10, 20, 50, 100, 200] as $limit)
                                                <option value="{{ $limit }}"
                                                    @if ($webInquiries->perPage() == $limit) selected @endif>{{ $limit }}
                                                </option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                    {{-- <div>of {{ $webInquiries->total() }}</div> --}}
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
