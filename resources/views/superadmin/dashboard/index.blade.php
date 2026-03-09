@extends('superadmin.layouts.app')
@section('content')
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Dashboard</h3>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em
                            class="icon ni ni-more-v"></em></a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li>
                                <input type="date" class="form-control form-control-sm datepicker" id="count-date"
                                    value="{{ $current_date }}">
                            </li>
                            <li>
                                <div class="drodown">
                                    <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                        data-bs-toggle="dropdown"><em
                                            class="d-none d-sm-inline icon ni ni-calender-date"></em>
                                        <span id="range-text"><span class="d-none d-md-inline">Last</span> 30 Days</span><em
                                            class="dd-indc icon ni ni-chevron-right"></em></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <ul class="link-list-opt no-bdr" id="range-filter">
                                            <li><a href="#" data-range="30"><span>Last 30 Days</span></a></li>
                                            <li><a href="#" data-range="180"><span>Last 6 Months</span></a></li>
                                            <li><a href="#" data-range="365"><span>Last 1 Years</span></a></li>
                                        </ul>

                                    </div>
                                </div>
                            </li>
                            <li class="nk-block-tools-opt"><a href="#" class="btn btn-primary"><em
                                        class="icon ni ni-reports"></em><span>Reports</span></a></li>
                        </ul>
                    </div>
                </div>
            </div><!-- .nk-block-head-content -->
        </div><!-- .nk-block-between -->
    </div><!-- .nk-block-head -->
    <div class="nk-block">
        <div class="row g-gs">

            {{-- Total Visitors --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">

                <div class="card">
                    <div class="nk-ecwg nk-ecwg6">
                        <div class="card-inner">
                            <div class="card-title-group">
                                <div class="card-title">
                                    <h6 class="title">Total Visitors</h6>
                                </div>
                            </div>
                            <div class="data">
                                <div class="data-group">

                                    <div class="amount total-visitor">0</div>

                                    <div class="nk-ecwg6-ck">
                                        <canvas class="ecommerce-line-chart-s3" id="todayVisitors"></canvas>
                                    </div>
                                </div>
                                {{-- <div class="info"><span class="change down text-danger"><em
                                            class="icon ni ni-arrow-long-down"></em>2.34%</span><span> vs. last week</span>
                                </div> --}}
                            </div>
                        </div><!-- .card-inner -->
                    </div><!-- .nk-ecwg -->
                </div><!-- .card -->
                </a>
            </div>

            {{-- Total Store --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Store</h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount total-customer">0</div>
                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="totalStore"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div><!-- .card-inner -->
                        </div><!-- .nk-ecwg -->
                    </div><!-- .card -->
                </a>
            </div>

            {{-- Total Store Active --}}
            <div class="col-xxl-3 col-sm-3">
                   <a href="javascript:void(0)" class="text-decoration-none">
                <div class="card">
                    <div class="nk-ecwg nk-ecwg6">
                        <div class="card-inner">
                            <div class="card-title-group">
                                <div class="card-title">
                                    <h6 class="title">Total Active Store</h6>
                                </div>
                            </div>
                            <div class="data">
                                <div class="data-group">
                                    <div class="amount total-customer">0</div>
                                    <div class="nk-ecwg6-ck">
                                        <canvas class="ecommerce-line-chart-s3" id="totalActiveStore"></canvas>
                                    </div>
                                </div>

                            </div>
                        </div><!-- .card-inner -->
                    </div><!-- .nk-ecwg -->
                </div><!-- .card -->
                </a>
            </div>

            {{-- Total Store Inactive --}}
            <div class="col-xxl-3 col-sm-3">
                   <a href="javascript:void(0)" class="text-decoration-none">
                <div class="card">
                    <div class="nk-ecwg nk-ecwg6">
                        <div class="card-inner">
                            <div class="card-title-group">
                                <div class="card-title">
                                    <h6 class="title">Total Inactive Store </h6>
                                </div>
                            </div>
                            <div class="data">
                                <div class="data-group">
                                    <div class="amount total-customer">0</div>
                                    <div class="nk-ecwg6-ck">
                                        <canvas class="ecommerce-line-chart-s3" id="todayCustomers"></canvas>
                                    </div>
                                </div>

                            </div>
                        </div><!-- .card-inner -->
                    </div><!-- .nk-ecwg -->
                </div><!-- .card -->
                </a>
            </div>


            {{-- Total Store Inactive --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Free Trial Store </h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount total-customer">0</div>
                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="todayCustomers"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div><!-- .card-inner -->
                        </div><!-- .nk-ecwg -->
                    </div><!-- .card -->
                </a>
            </div>


            {{-- Total Revenue --}}
            <div class="col-xxl-3 col-sm-3">
                   <a href="0" class="text-decoration-none">
                <div class="card">
                    <div class="nk-ecwg nk-ecwg6">
                        <div class="card-inner">
                            <div class="card-title-group">
                                <div class="card-title">
                                    <h6 class="title">Total Revenue</h6>
                                </div>
                            </div>
                            <div class="data">
                                <div class="data-group">
                                    <div class="amount total-revenue">0</div>
                                    <div class="nk-ecwg6-ck">
                                        <canvas class="ecommerce-line-chart-s3" id="todayRevenue"></canvas>
                                    </div>
                                </div>
                                {{-- <div class="info"><span class="change down text-danger"><em
                                            class="icon ni ni-arrow-long-down"></em>2.34%</span><span> vs. last week</span>
                                </div> --}}
                            </div>
                        </div><!-- .card-inner -->
                    </div><!-- .nk-ecwg -->
                </div><!-- .card -->
                </a>
            </div>

            {{-- Total Enquiried --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)"  class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Enquiried</h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount">0</div>

                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="enquiriesChart"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Total Categories -->
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Categories</h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount">0</div>

                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="categoryChart"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            {{-- Total Brand --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Brand</h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount">0</div>
                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="brandChart"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Total Products --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Product</h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount">0</div>
                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="productChart"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Total Products --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Active Product</h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount">0</div>
                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="productChart"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Total Products --}}
            <div class="col-xxl-3 col-sm-3">
                <a href="javascript:void(0)" class="text-decoration-none">
                    <div class="card">
                        <div class="nk-ecwg nk-ecwg6">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Total Inactive Product</h6>
                                    </div>
                                </div>
                                <div class="data">
                                    <div class="data-group">
                                        <div class="amount">0</div>
                                        <div class="nk-ecwg6-ck">
                                            <canvas class="ecommerce-line-chart-s3" id="productChart"></canvas>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>


            <div class="col-md-6">
                <div id="line_chart_div"></div>
            </div>

            <div class="col-md-6">
                <div id="pie_chart_div"></div>
            </div>

            <div class="col-md-6">
                <div id="bar_chart_div"></div>
            </div>

            <div class="col-xxl-8">
                <div class="card card-full">
                    <div class="card-inner">
                        <div class="card-title-group">
                            <div class="card-title">
                                <h6 class="title">Recent Store</h6>
                            </div>
                        </div>
                    </div>
                    <div class="nk-tb-list mt-n2">
                        <div class="nk-tb-item nk-tb-head">
                            <div class="nk-tb-col"><span>#.</span></div>
                            <div class="nk-tb-col tb-col-sm"><span>Store</span></div>
                            <div class="nk-tb-col tb-col-md"><span>Date</span></div>
                            <div class="nk-tb-col"><span>Amount</span></div>
                            <div class="nk-tb-col"><span class="d-none d-sm-inline">Status</span></div>
                        </div>
                    </div>
                </div><!-- .card -->
            </div>


            <div class="col-xxl-8">
                <div class="card card-full">
                    <div class="card-inner">
                        <div class="card-title-group">
                            <div class="card-title">
                                <h6 class="title">Recent Enquiry</h6>
                            </div>
                        </div>
                    </div>
                    <div class="nk-tb-list mt-n2">
                        <div class="nk-tb-item nk-tb-head">
                            <div class="nk-tb-col"><span>#.</span></div>
                            <div class="nk-tb-col tb-col-sm"><span>Name</span></div>
                            <div class="nk-tb-col tb-col-sm"><span>Business</span></div>
                            <div class="nk-tb-col tb-col-md"><span>Phone</span></div>
                            <div class="nk-tb-col"><span>Address</span></div>
                        </div>
                        

                    </div>
                </div><!-- .card -->
            </div>


        </div><!-- .row -->
    </div><!-- .nk-block -->
@endsection



@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <script src="https://www.gstatic.com/charts/loader.js"></script>
@endpush
