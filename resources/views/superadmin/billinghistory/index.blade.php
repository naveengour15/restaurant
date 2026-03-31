@extends('superadmin.layouts.app')
 
@section('content')
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Billing History</h3>
                <div class="nk-block-des text-soft">
                    <p>Total Records: {{ $billinghistory->count() }}</p>
                </div>
                
                
            </div>
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em class="icon ni ni-menu-alt-r"></em></a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li><a href="{{ route('superadmin.billing.create') }}" class="btn btn-primary"><em class="icon ni ni-plus"></em><span>Add Billing</span></a></li>
                        </ul>
                    </div>
                </div><!-- .toggle-wrap -->
            </div>
            <form method="get">
                <div class="input-group">
                    <input class="form-control form-control-sm shadow-none search" type="search" name="search"
                        placeholder="Search..." aria-label="search" value="{{ request('search') }}" />
                    <div class="input-group-text bg-transparent">
                        <span class="fa fa-search fs-10 text-600"></span>
                    </div>
                </div>
            </form>

           
            
        </div>
        
        <div class="nk-block">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="card card-stretch">
                <div class="card-inner-group">
                    <div class="card-inner p-0">
                        <div class="nk-tb-list nk-tb-ulist">
                            <div class="nk-tb-item nk-tb-head">
                                <div class="nk-tb-col"><span class="sub-text">Retailer Name</span></div>
                                {{-- <div class="nk-tb-col"><span class="sub-text">Contact No</span></div> --}}
                                <div class="nk-tb-col"><span class="sub-text">Plan Name</span></div>
                                <div class="nk-tb-col"><span class="sub-text">Plan Type</span></div>
                                <div class="nk-tb-col"><span class="sub-text">Plan For</span></div>
                                <div class="nk-tb-col"><span class="sub-text">Price</span></div>
                                 <div class="nk-tb-col"><span class="sub-text">Offer Amount</span></div>
                                  <div class="nk-tb-col"><span class="sub-text">Payable Amount</span></div>
                                <div class="nk-tb-col"><span class="sub-text">Start Date</span></div>
                                <div class="nk-tb-col"><span class="sub-text">End Date</span></div>
                            </div><!-- .nk-tb-item -->
 
                            @foreach ($billinghistory as $billing)
                                <div class="nk-tb-item">
 
                                    {{-- <div class="nk-tb-col">
                                    <span class="tb-sub">{{ $billing->tenant->name }}</span>
                                </div>
                                <div class="nk-tb-col">
                                    <span class="tb-sub">{{ $billing->tenant->phone }}</span>
                                </div> --}}
 
                                    {{-- <div class="nk-tb-col">
                                    <span class="tb-sub">{{ optional($billing->tenant)->name ?? 'N/A' }}</span>
                                </div> --}}
 
                                    <div class="nk-tb-col">
                                        <div class="user-card">
                                            <div class="user-info">
                                                <span class="tb-lead">{{ optional($billing->tenant)->name ?? 'N/A' }}</span>
                                                {{-- <span class="tb-sub text-soft">{{ optional($billing->tenant)->phone ?? 'N/A' }}</span> --}}
                                                <span class="tb-sub text-soft">+91 {{ $billing->contact }}</span>
                                            </div>
                                        </div>
                                    </div>
 
                                    {{-- <div class="nk-tb-col">
                                    <span class="tb-sub">{{ optional($billing->tenant)->phone ?? 'N/A' }}</span>
                                </div> --}}
                                    <div class="nk-tb-col">
                                        <span class="tb-sub">{{ $billing->plan_name }}</span>
                                    </div>
                                    <div class="nk-tb-col">
                                        <span class="tb-sub">{{ $billing->plan_duration }}</span>
                                    </div>
 
                                    <div class="nk-tb-col">
                                        <span class="tb-sub">{{ $billing->plan_for }}</span>
                                    </div>
 
                                    {{-- <div class="nk-tb-col">
                                        <span class="tb-sub">{{ $billing->plan_amount }}</span>
                                    </div> --}}
 
 
                                       <div class="nk-tb-col">
                                        <span class="tb-sub">₹{{ number_format($billing->plan_amount, 2) }}</span>
                                    </div>
 
                                       <div class="nk-tb-col">
                                        <span class="tb-sub">₹{{ number_format($billing->offer_amount, 2) }}</span>
                                    </div>
 
 
                                    <div class="nk-tb-col">
                                        <span class="tb-sub">₹{{ number_format($billing->payable_amount, 2) }}</span>
                                    </div>
 
 
                                    {{-- <div class="nk-tb-col">
    <span class="tb-sub">₹{{ number_format($billing->price, 2) }}</span><br>
    <span class="tb-sub text-danger">- ₹{{ number_format($billing->discount_amount, 2) }}</span><br>
    <span class="tb-sub text-success fw-bold">₹{{ number_format($billing->payable_amount, 2) }}</span>
</div> --}}
 
                                    <div class="nk-tb-col">
                                        <span
                                            class="tb-sub">{{ \Carbon\Carbon::parse($billing->plan_start_date)->format('d-m-Y') }}</span>
                                    </div>
                                    <div class="nk-tb-col">
                                        <span
                                            class="tb-sub">{{ \Carbon\Carbon::parse($billing->plan_end_date)->format('d-m-Y') }}</span>
                                    </div>
                                </div><!-- .nk-tb-item -->
                            @endforeach
                        </div><!-- .nk-tb-list -->
                    </div><!-- .card-inner -->
                    <div class="card-inner">
                        <div class="nk-block-between-md g-3">
                            <div class="g">
                                {{ $billinghistory->links('superadmin.bootstrap-5') }}
                            </div>
                            <div class="g">
                                <form method="get">
                                    <div
                                        class="pagination-goto d-flex justify-content-center justify-content-md-start gx-3">
                                        <div>Page</div>
                                        <div>
                                            <select name="limit" onchange="this.form.submit();"
                                                class="form-select js-select2" data-search="on" data-dropdown="xs center">
                                                <option value="5" @if ($billinghistory->perPage() == 5) selected @endif>5
                                                </option>
                                                <option value="10" @if ($billinghistory->perPage() == 10) selected @endif>10
                                                </option>
                                                <option value="20" @if ($billinghistory->perPage() == 20) selected @endif>20
                                                </option>
                                                <option value="40" @if ($billinghistory->perPage() == 20) selected @endif>20
                                                </option>
                                                <option value="60" @if ($billinghistory->perPage() == 50) selected @endif>50
                                                </option>
                                                <option value="80" @if ($billinghistory->perPage() == 50) selected @endif>50
                                                </option>
                                                <option value="100" @if ($billinghistory->perPage() == 100) selected @endif>100
                                                </option>
                                                <option value="200" @if ($billinghistory->perPage() == 100) selected @endif>100
                                                </option>
                                                <option value="500" @if ($billinghistory->perPage() == 100) selected @endif>100
                                                </option>
                                            </select>
                                        </div>
                                        <div>OF {{ $billinghistory->total() }}</div>
                                    </div>
                                </form>
                            </div><!-- .pagination-goto -->
                        </div><!-- .nk-block-between -->
                    </div><!-- .card-inner -->
                </div><!-- .card-inner-group -->
            </div><!-- .card -->
        </div><!-- .nk-block -->
    @endsection
 
@push('scripts')
    <script>
    setTimeout(function () {
        let alert = document.getElementById('autoCloseAlert');
        if (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 3000); // 3000ms = 3 seconds
</script>

@endpush
 