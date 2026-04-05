@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">
    <div class="content">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

        <!-- Page Header -->

                    

        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">
                      <a href="{{ route('admin.home-sections.index') }}"
                       class="btn btn-icon btn-sm btn-white rounded-circle ms-2 me-2">
                       <i class="icon-arrow-left"></i>
                    </a>
                    View Details
                    <a href="{{ route('admin.home-sections.view', ['type' => $type, 'id' => $data['id']]) }}"
                       class="btn btn-icon btn-sm btn-white rounded-circle ms-2">
                        <i class="icon-refresh-ccw"></i>
                    </a>
                </h3>
            </div>

              <div class="d-flex justify-content-start">
                   <button id="top-update-btn" type="button" class="btn btn-primary">Update</button>
              </div>

            <div class="d-flex gap-2">
                <a href="javascript:void(0);" class="btn btn-white" data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas">
                    <i class="icon-funnel me-1"></i> Filter
                </a>

                <div class="dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white" data-bs-toggle="dropdown">
                        Sort by: {{ $data['sort_label'] ?? 'Newest' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li><a href="{{ request()->fullUrlWithQuery(['sort'=>'newest','page'=>null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest')=='newest' ? 'active':'' }}">Newest</a></li>
                        <li><a href="{{ request()->fullUrlWithQuery(['sort'=>'oldest','page'=>null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '')=='oldest' ? 'active':'' }}">Oldest</a></li>
                        <li><a href="{{ request()->fullUrlWithQuery(['sort'=>'ascending','page'=>null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '')=='ascending' ? 'active':'' }}">Ascending</a></li>
                        <li><a href="{{ request()->fullUrlWithQuery(['sort'=>'descending','page'=>null]) }}" class="dropdown-item {{ ($data['filters']['sort'] ?? '')=='descending' ? 'active':'' }}">Descending</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filter Offcanvas -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas" aria-labelledby="filterLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="filterLabel">Filter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <form id="filterForm" method="GET">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">Select Category</option>
                            @foreach($data['categories'] as $id => $category)
                                <option value="{{ $id }}" {{ request('category_id') == $id ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sub Category</label>
                        <select name="subcategory_id" class="form-select">
                            <option value="">Select Sub Category</option>
                            @foreach($data['subcategories'] as $id => $subcategory)
                                <option value="{{ $id }}" {{ request('subcategory_id') == $id ? 'selected' : '' }}>
                                    {{ $subcategory }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Item</label>
                        <select name="item_id" class="form-select">
                            <option value="">Select Item</option>
                            @foreach($data['items'] as $id => $item)
                                <option value="{{ $id }}" {{ request('item_id') == $id ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-auto">
                        <button type="submit" class="btn btn-primary w-100">Apply</button>
                        <a href="{{ route('admin.home-sections.view', ['type' => $type, 'id' => $data['id']]) }}" class="btn btn-light w-100">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card -->
        <div class="card mb-0">
            <div class="card-body">

                <!-- Search -->
                <div class="mb-3">
                    <input type="text" id="searchInput" class="form-control w-25" placeholder="Search by item name...">
                </div>

                <!-- Select All -->
               


                <!-- Table -->
                  <form id="homeSectionForm" method="POST" action="{{ route('admin.home-sections.update.details') }}">
                        @csrf
                        <input type="hidden" name="home_section_id" value="{{ $data['id'] }}">
                            <div class="home-section-wrapper">
                                <div class="table-responsive table-nowrap">
                                    <table class="table mb-0 border">
                                        <thead>
                                            <tr>
                                                <th> 
                                                <div class="form-check form-check-md">
                                                    <input class="form-check-input" type="checkbox" id="select-all-home">
                                                    <label for="select-all-home">Select All</label>
                                                </div>
                                                </th>
                                                <th>S.No</th>
                                                <th>Category</th>
                                                <th>Sub Category</th>
                                                <th>Item</th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemTableBody">
                                            @foreach($data['list'] as $item)
                                            <tr>
                                                <td>
                                                    <input type="checkbox"
                                                        class="item-checkbox" name="selected_items[]"
                                                        value="{{ $item->id }}">
                                                </td>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->category->category_name ?? '-' }}</td>
                                                <td>{{ $item->subCategory->sub_category_name ?? '-' }}</td>
                                                <td class="item-name">{{ $item->item_name ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex justify-content-start mt-3">
                                    <button id="update-home-section" type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                </form>

                <!-- Save Button -->
                

            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    let homeSectionId = "{{ $type }}";

    // Search filter
    $('#searchInput').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('#itemTableBody tr').filter(function() {
            $(this).toggle($(this).find('.item-name').text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Select all
    $('#select-all-home').on('change', function() {
        $('.item-checkbox').prop('checked', $(this).is(':checked'));
    });

    
    setTimeout(function () {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.display = 'none';
        });
    }, 1000);

    $('#top-update-btn').on('click', function() {
        $('#homeSectionForm').submit();
    });
</script>
@endpush