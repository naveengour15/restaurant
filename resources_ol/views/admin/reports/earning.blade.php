
    <div class="card mb-0">
        <div class="card-body">
            
          <form id="filterForm" method="GET" action="{{ route('admin.reports.index') }}">
            <div class="border-bottom earning-report-filter-wrap">
                <div class="mb-3">
                    <label class="form-label">Start Date<span class="text-danger ms-1"></span></label>
                        <input type="date" 
                            name="start_date"
                            id="start_date"
                            class="form-control"
                            data-provider="flatpickr"
                            data-date-format="d/m/Y"
                            placeholder="dd/mm/yyyy"
                            value="{{ request('start_date') ?? '' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">End Date<span class="text-danger ms-1"></span></label>
                    <input type="date" 
                        class="form-control" 
                        name="end_date"
                        id="end_date"
                        data-provider="flatpickr"
                        data-date-format="d/m/Y"
                        placeholder="dd/mm/yyyy"
                        value="{{ request('end_date') ?? '' }}">
                </div><!-- end col -->
              
                <div class="report-filter">
                    <div class="mb-3">
                        <label class="form-label">Customer<span class="text-danger ms-1"></span></label>
                        <select name="customer" id="customer" class="form-select">
                            <option value=""> Select Customer</option>
                            @foreach($customers as $name)
                                <option value="{{ $name }}" @if(request('customer') == $name) selected @endif>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="report-filter">
                    <div class="mb-3">
                        <label class="form-label">Payment Method<span class="text-danger ms-1"></span></label>
                        <select name="payment_method" id="payment_method" class="form-select">
                            <option value="">Select Payment Method </option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" @if(request('payment_method') == $method) selected @endif>
                                    {{ ucfirst($method) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="report-filter">
                        <button type="submit" class="btn btn-primary ">Submit</button>
                </div> <!-- end col -->
            </div>

          </form>

           <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                <div class="search-input">
                    <span class="btn-searchset"><i class="icon-search fs-14"></i></span>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">

                    <!-- sort by -->
                    <div class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                        Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end p-3">
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" 
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">
                                            Newest
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest</a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'ascending' ? 'active' : '' }}">Ascending</a>
                                        </li>
                                        <li>
                                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'descending', 'page' => null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'descending' ? 'active' : '' }}">Descending</a>
                                        </li>
                                    </ul>
                                </div>
                </div>

            </div>

            <!-- table start -->
            <div class="table-responsive table-nowrap">
                <table class="table mb-0 border datatable">
                    <thead>
                         <tr>
                            <th>Transaction ID</th>
                            <th>Order Date</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Payment Method</th>
                            <th>Grand Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach ($data as $item) --}}
                         @forelse($data['list'] as $item)
                          
                     <tr>
                        <td>{{ $item->transactions->first()?->id ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->order_date)->format('d-m-Y') }}</td>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->customer_name ?? '-' }}</td>
                        <td>{{ $item->order_type ?? '-' }}</td>
                        <td>{{ $item->transactions->first()->payment_method ?? '-' }}</td>
                        <td class="fw-medium text-dark">{{ $item->total }}</td>
                        <td>
                            <span class="badge badge-soft-success">
                                {{ $item->transactions->first()->payment_status ?? '-' }}
                            </span>
                        </td>
                    </tr>
                          
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- table end -->
          
        </div>


    </div>
    <!-- card start -->
                    





