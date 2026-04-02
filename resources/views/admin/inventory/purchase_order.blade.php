@extends('admin.layouts.app')
@section('content')

    <div class="page-wrapper">

        <!-- Start Content -->
        <div class="content">

            <!-- Page Header -->
            <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Purchase Orders<a href="javascript:void(0);"
                            class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a>
                    </h3>
                </div>
                <div class="gap-2 d-flex align-items-center flex-wrap">
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                            data-bs-toggle="dropdown">
                            <i class="icon-upload me-1"></i>Export
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3">
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item rounded">Export as PDF</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item rounded">Export as Excel</a>
                            </li>
                        </ul>
                    </div>
                    <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal"
                        data-bs-target="#add_purchase"><i class="icon-circle-plus me-1"></i>Add New</a>

                </div>
            </div>
            <!-- End Page Header -->

            <!-- card start -->
            <div class="card mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between mb-4">

                        <div class="search-input">
                            <span class="btn-searchset"><i class="icon-search fs-14"></i></span>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">

                            <!-- filter -->
                            <a href="javascript:void(0);" class="btn btn-white d-inline-flex align-items-center"
                                data-bs-toggle="offcanvas" data-bs-target="#filter-offcanvas"
                                aria-controls="filter-offcanvas">
                                <i class="icon-funnel me-2"></i>Filter
                            </a>
                            <!-- sort by -->
                            <div class="dropdown">
                                <a href="javascript:void(0);"
                                    class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                                    data-bs-toggle="dropdown">
                                    Sort by : {{ $data['sort_label'] ?? 'Newest' }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? 'newest') === 'newest' ? 'active' : '' }}">Newest</a>
                                    </li>
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'oldest' ? 'active' : '' }}">Oldest</a>
                                    </li>
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'ascending', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'ascending' ? 'active' : '' }}">Ascending</a>
                                    </li>
                                    <li>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'descending', 'page' => null]) }}"
                                            class="dropdown-item {{ ($data['filters']['sort'] ?? '') === 'descending' ? 'active' : '' }}">Descending</a>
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
                                    <th>PO ID</th>
                                    <th>Supplier</th>
                                    <th>Total</th>
                                    <th>Created on</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if (count($data['list']) > 0)
                                    @foreach ($data['list'] as $row)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">

                                                    <h6 class="fs-14 fw-normal mb-0">#{{ $row->id }}</h6>
                                                </div>
                                            </td>
                                            <td>{{ $row->supplier->name ?? '' }}</td>
                                            <td>{{ $row->total_amount }}</td>
                                            <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>

                                            <td>
                                                {{-- <form action="{{ route('admin.purchase.status.update', $row->id) }}"
                                                    method="POST">
                                                    @csrf

                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox"
                                                            {{ $row->status == 'active' ? 'checked' : '' }}
                                                            onchange="this.form.submit()">

                                                        <label
                                                            class="form-check-label 
                                                        {{ $row->status == 'active' ? 'text-success' : 'text-danger' }}">

                                                            {{ $row->status }}
                                                        </label>
                                                    </div>
                                                </form> --}}

                                                <form action="{{ route('admin.purchase.status.update', $row->id) }}"
                                                    method="POST">
                                                    @csrf

                                                    <select name="status" class="form-control"
                                                        onchange="this.form.submit()">
                                                        <option value="pending"
                                                            {{ $row->status == 'pending' ? 'selected' : '' }}>Pending
                                                        </option>
                                                        <option value="received"
                                                            {{ $row->status == 'received' ? 'selected' : '' }}>Received
                                                        </option>
                                                        <option value="paid"
                                                            {{ $row->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                                        <option value="cancelled"
                                                            {{ $row->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                                        </option>
                                                    </select>
                                                </form>
                                            </td>

                                            <td>
                                                <a href="javascript:void(0);" onclick="editPop('{{ $row->id }}')"
                                                    class="btn btn-icon btn-sm btn-white rounded-circle me-2"><i
                                                        class="icon-pencil-line"></i></a>
                                                <a href="javascript:void(0);"
                                                    onclick="confirmPopup('You want to delete this purchase order?', '{{ url('admin/purchase-order/delete/' . $row->id) }}')"
                                                    class="btn btn-icon btn-sm btn-white rounded-circle"
                                                    data-bs-toggle="modal" data-bs-target="#delete_modal"><i
                                                        class="icon-trash-2"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <!-- table end -->
                </div>
            </div>
            <!-- card start -->
        </div>
        <!-- End Content -->
    </div>

    <!-- ======================== End Page Content ========================= -->

    <!-- Add  -->
    <div class="modal fade" id="add_purchase">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Purchase</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i
                            class="icon-x"></i></button>
                </div>
                <form method="post" action="{{ route('admin.purchase.store') }}" class="save-form" id="save-purchase-form"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">

                        <div class="mb-3">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" class="form-control" required>
                                <option value="">Select Supplier</option>
                                @foreach ($data['suppliers'] as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>


                        <!-- Date -->
                        <div class="mb-3">
                            <label class="form-label">Order Date</label>
                            <input type="date" name="order_date" class="form-control" required>
                        </div>

                        <div id="item-wrapper">
                            <div class="row item-row mb-2">

                                <div class="mb-3 d-flex gap-3">
                                    <div class="">
                                        <label class="form-label">Tax</label>
                                        <input type="number" step="0.01" name="tax" id="tax"
                                            class="form-control" value="">
                                    </div>
                                    <div class="">

                                        <label class="form-label">Delivery Charges</label>
                                        <input type="number" step="0.01" name="delivery_charges"
                                            id="delivery_charges" class="form-control" value="">
                                    </div>
                                </div>


                                <div class="mb-3">

                                    <label class="form-label">Other Charges</label>
                                    <input type="number" step="0.01" name="other_charges" id="other_charges"
                                        class="form-control" value="">
                                </div>

                                <label class="form-label">Item</label>
                                <div class="col-md-4">
                                        
                                    <select name="items[0][item_id]" class="form-control" required>
                                        <option value="">Select Item</option>
                                        @foreach ($data['inventoryItems'] as $item)
                                            <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <input type="number" name="items[0][qty]" class="form-control qty"
                                        placeholder="Qty" required>
                                </div>

                                <div class="col-md-3">
                                    <input type="number" name="items[0][price]" class="form-control price"
                                        placeholder="Price" required>
                                </div>



                                <div class="col-md-2">
                                    <input type="text" class="form-control total" placeholder="Total" readonly>
                                </div>

                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger remove-row">X</button>
                                </div>
                            </div>
                        </div>

                        <!-- Add Row Button -->
                        <button type="button" class="btn btn-success mb-3" id="add-row">+ Add Item</button>


                        <div class="mb-3">
                            <label class="form-label">Paid Amount</label>
                            <input type="number" step="0.01" name="paid_amount" id="paid_amount"
                                class="form-control" value="">
                        </div>

                        <!-- Grand Total -->
                        <div class="mb-3">
                            <label class="form-label">Total Amount</label>
                            <input type="text" id="grand-total" name="total_amount" class="form-control" readonly>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                            <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Add End -->


    <!-- Edit -->
    <div class="modal fade" id="edit_purchase">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Edit Purchase Order</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"
                        aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form method="post" action="" class="save-form" id="update-purchase-form"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <input type="hidden" id="edit-row-id" name="rowId" value="">

                        <!-- Supplier -->
                        <div class="mb-3">
                            <label>Supplier</label>
                            <select id="edit-supplier" name="supplier_id" class="form-control">
                                @foreach ($data['suppliers'] as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="mb-3">
                            <label>Order Date</label>
                            <input type="date" id="edit-date" name="order_date" class="form-control">
                        </div>

                        <!-- Charges -->
                        <div class="row mb-3">
                            <div class="col">
                                <label>Tax</label>
                                <input type="number" id="edit-tax" name="tax" class="form-control">
                            </div>
                            <div class="col">
                                <label>Delivery</label>
                                <input type="number" id="edit-delivery" name="delivery_charges" class="form-control">
                            </div>
                            <div class="col">
                                <label>Other</label>
                                <input type="number" id="edit-other" name="other_charges" class="form-control">
                            </div>

                        </div>
                         <label>Item</label>
                        <!-- ITEMS -->
                        <div id="edit-item-wrapper"></div>

                        <button type="button" class="btn btn-success mb-3" id="edit-add-row">+ Add Item</button>

                        <div class="mb-3">
                            <label>Paid</label>
                            <input type="number" id="edit-paid" name="paid_amount" class="form-control">
                        </div>
                        <!-- Total -->
                        <div class="mb-3">
                            <label>Total</label>
                            <input type="text" id="edit-grand-total" class="form-control" readonly>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                            <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Edit Category End -->

    <!-- Start Modal  -->
    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mb-4">

                    </div>
                    <h4 class="mb-1">Delete Confirmation</h4>
                    <p class="mb-4 delete-message">Are you sure you want to delete?</p>
                    <form id="delete-purchase-form" method="post" action="">
                        @csrf
                        <div class="d-flex justify-content-center gap-2">
                            <a href="javascript:void(0);" class="btn btn-light w-100" data-bs-dismiss="modal">Close</a>
                            <button type="submit" class="btn btn-danger w-100">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal  -->

    <!-- Start Filter -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="filter-offcanvas">
            <div class="offcanvas-header pb-0">
                <div class="border-bottom d-flex align-items-center justify-content-between w-100 pb-3">
                    <h4 class="offcanvas-title mb-0">Filter</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="offcanvas" aria-label="Close"><i class="icon-x"></i></button>
                </div>
            </div>
            <div class="offcanvas-body d-flex flex-column pt-3">
                <form method="get" action="{{ url('admin/purchase-order') }}" class="d-flex flex-column h-100">
                    <div>
                    <!-- Supplier -->
                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <select class="form-control" name="supplier_id">
                            <option value="">All Suppliers</option>
                            @foreach ($data['suppliers'] as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ ($data['filters']['supplier_id'] ?? '') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" name="status">
                            <option value="">All Status</option>
                            <option value="pending" {{ ($data['filters']['status'] ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="received" {{ ($data['filters']['status'] ?? '') == 'received' ? 'selected' : '' }}>Received</option>
                            <option value="paid" {{ ($data['filters']['status'] ?? '') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="cancelled" {{ ($data['filters']['status'] ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <!-- Order Date -->
                    <div class="mb-3">
                        <label class="form-label">Order Date</label>
                        <input type="date" name="order_date" class="form-control"
                            value="{{ $data['filters']['order_date'] ?? '' }}">
                    </div>
                </div>
                    <div class="d-flex align-items-center gap-2 mt-auto">
                        <a href="{{ url('admin/purchase-order') }}" class="btn btn-light w-100">Reset</a>
                        <button type="submit" class="btn btn-primary w-100">Apply</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Filter -->


@endsection

@push('scripts')
    <script type="text/javascript">
        function showAjaxMessage(type, message) {
            var cls = type === 'success' ? 'alert-success' : 'alert-danger';
            var $box = $('#ajax-message-box');

            if (!$box.length) {
                $('body').append(
                    '<div id="ajax-message-box" style="position:fixed;top:20px;right:20px;z-index:2000;min-width:280px;max-width:420px;"></div>'
                );
                $box = $('#ajax-message-box');
            }

            var $alert = $(
                '<div class="alert ' + cls + ' alert-dismissible fade show shadow-sm mb-2" role="alert">' +
                $('<div/>').text(message).html() +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                '</div>'
            );

            $box.html($alert);
            setTimeout(function() {
                $alert.alert('close');
            }, 2500);
        }

        var addStoreUrl = "{{ url('admin/purchase/store') }}";
        let editBaseUrl = "{{ url('admin/purchase-order/edit') }}";

        var updateBaseUrl = "{{ url('admin/purchase-order/update') }}";


        $('#add_purchase').on('hidden.bs.modal', function() {
            var form = document.getElementById('save-purchase-form');
            if (form) {
                form.reset();
            }

        });

        $('#edit_purchase').on('hidden.bs.modal', function() {
            var form = document.getElementById('update-purchase-form');
            if (form) {
                form.reset();
            }
            $('#edit-row-id').val('');
            $('#update-purchase-form').attr('action', '');

        });

        $(document).on('submit', '#save-purchase-form', function(e) {
            e.preventDefault();
            var $this = $(this);
            var action = $this.attr('action') || addStoreUrl;
            if (action != '') {
                var formData = new FormData(this);
                $.ajax({
                    url: action,
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $this.find('input[name=_token]').val()
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'error') {
                            showAjaxMessage('error', response.msg || 'Something went wrong');
                        } else {
                            showAjaxMessage('success', response.msg || 'Saved successfully');
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function() {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });

        $(document).on('submit', '#update-purchase-form', function(e) {
            e.preventDefault();
            var $this = $(this);
            var action = $this.attr('action');
            if (action != '') {
                var formData = new FormData(this);
                $.ajax({
                    url: action,
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $this.find('input[name=_token]').val()
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'error') {
                            showAjaxMessage('error', response.msg || 'Something went wrong');
                        } else {
                            showAjaxMessage('success', response.msg || 'Updated successfully');
                            $('#edit_purchase').modal('hide');
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function() {
                        showAjaxMessage('error', 'Something went wrong');
                    }
                });
            }
        });


        function calculateEditTotal() {

            let subTotal = 0;

            $('#edit_purchase .total').each(function() {
                subTotal += parseFloat($(this).val()) || 0;
            });

            let tax = parseFloat($('#edit-tax').val()) || 0;
            let delivery = parseFloat($('#edit-delivery').val()) || 0;
            let other = parseFloat($('#edit-other').val()) || 0;
            let paid = parseFloat($('#edit-paid').val()) || 0;

            let finalTotal = subTotal + tax + delivery + other - paid;

            $('#edit-grand-total').val(finalTotal.toFixed(2));
        }


        window.editPop = function(id) {
            if (id != '') {
                $.ajax({
                    url: editBaseUrl + '/' + id,
                    method: "GET",
                    success: function(response) {

                        if (response.original.status === 'error') {
                            showAjaxMessage('error', response.original.msg || 'Purchase Order not found');
                            return;
                        }

                        let data = response.original.data;
                        // let data = response.data;

                        $('#update-purchase-form').attr('action', updateBaseUrl + '/' + id);

                        $('#edit-row-id').val(data.id);
                        $('#edit-supplier').val(data.supplier_id);
                        $('#edit-date').val(data.order_date);

                        $('#edit-tax').val(data.tax);
                        $('#edit-delivery').val(data.delivery_charges);
                        $('#edit-other').val(data.other_charges);
                        $('#edit-paid').val(data.paid_amount);

                        $('#edit-item-wrapper').html('');

                        let index = 0;

                        data.items.forEach(function(item) {

                            let row = `
                            <div class="row item-row mb-2">
                                <div class="col-md-4">
                                   
                                     <!-- Disabled dropdown -->
                                    <select class="form-control" disabled>
                                        @foreach ($data['inventoryItems'] as $inv)
                                            <option value="{{ $inv->id }}" ${item.item_id == {{ $inv->id }} ? 'selected' : ''}>
                                                {{ $inv->item_name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <!-- Hidden input -->
                                    <input type="hidden" name="items[${index}][item_id]" value="${item.item_id}">
                                </div>

                                <div class="col-md-2">
                                    <input type="number" name="items[${index}][qty]" value="${item.quantity}" class="form-control qty">
                                </div>

                                <div class="col-md-3">
                                    <input type="number" name="items[${index}][price]" value="${item.price}" class="form-control price">
                                </div>

                                <div class="col-md-2">
                                    <input type="text" value="${item.total_price}" class="form-control total" readonly>
                                </div>
                            </div>`;

                            $('#edit-item-wrapper').append(row);
                            index++;
                        });

                        $('#edit-grand-total').val(parseFloat(data.total_amount).toFixed(2));

                        calculateEditTotal();

                        $('#edit_purchase').modal('show');
                    }
                });
            }
        }

        function confirmPopup(message, deleteUrl) {
            $('#delete_modal .delete-message').text(message || 'Are you sure you want to delete?');
            $('#delete-purchase-form').attr('action', deleteUrl || '');

        }
        //--------------
        //Add wala 
        $(document).ready(function() {

            let index = 1;

            // ADD ROW
            $('#add-row').click(function() {
                let html = `
         <div class="row item-row mb-2">
            <div class="col-md-4">
                <select name="items[${index}][item_id]" class="form-control" required>
                    <option value="">Select Item</option>
                    @foreach ($data['inventoryItems'] as $item)
                        <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <input type="number" name="items[${index}][qty]" class="form-control qty" placeholder="Qty" required>
            </div>

            <div class="col-md-3">
                <input type="number" name="items[${index}][price]" class="form-control price" placeholder="Price" required>
            </div>

            <div class="col-md-2">
                <input type="text" class="form-control total" readonly>
            </div>

            <div class="col-md-1">
                <button type="button" class="btn btn-danger remove-row">X</button>
            </div>
         </div>`;

                $('#item-wrapper').append(html);
                index++;
            });




            // REMOVE ROW
            $(document).on('click', '.remove-row', function() {
                $(this).closest('.item-row').remove();
                calculateTotal();
            });

            // CALC ROW TOTAL + GRAND TOTAL
            $(document).on('input', '.qty, .price', function() {
                let row = $(this).closest('.item-row');

                let qty = parseFloat(row.find('.qty').val()) || 0;
                let price = parseFloat(row.find('.price').val()) || 0;

                let total = qty * price;

                row.find('.total').val(total.toFixed(2));

                calculateTotal();
            });

            // ALSO RECALCULATE WHEN CHARGES CHANGE
            $(document).on('input', '#tax, #delivery_charges, #other_charges, #paid_amount', function() {
                calculateTotal();
            });

            function calculateTotal() {

                let subtotal = 0;

                $('.total').each(function() {
                    subtotal += parseFloat($(this).val()) || 0;
                });

                let tax = parseFloat($('#tax').val()) || 0;
                let delivery = parseFloat($('#delivery_charges').val()) || 0;
                let other = parseFloat($('#other_charges').val()) || 0;
                let paid = parseFloat($('#paid_amount').val()) || 0;

                let finalTotal = subtotal + tax + delivery + other - paid;

                //  FIXED
                $('#grand-total').val(finalTotal.toFixed(2));
            }

        });


        $(document).on('click', '#edit-add-row', function() {

            let index = $('#edit-item-wrapper .item-row').length;

            let html = `
            <div class="row item-row mb-2">
                <div class="col-md-4">
                    
                        <select name="items[${index}][item_id]" class="form-control" required>
                        @foreach ($data['inventoryItems'] as $item)
                            <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                        @endforeach
                    </select>

                    
                </div>

                <div class="col-md-2">
                    <input type="number" name="items[${index}][qty]" class="form-control qty"  required>
                </div>

                <div class="col-md-3">
                    <input type="number" name="items[${index}][price]" class="form-control price"  required>
                </div>

                <div class="col-md-2">
                    <input type="text" class="form-control total" readonly>
                </div>

                <div class="col-md-1">
                    <button type="button" class="btn btn-danger remove-row">X</button>
                </div>
            </div>`;

            $('#edit-item-wrapper').append(html);
        });


        // EDIT INPUT CHANGE
        $(document).on('input', '#edit_purchase .qty, #edit_purchase .price', function() {

            let row = $(this).closest('.item-row');

            let qty = parseFloat(row.find('.qty').val()) || 0;
            let price = parseFloat(row.find('.price').val()) || 0;

            let total = qty * price;

            row.find('.total').val(total.toFixed(2));

            calculateEditTotal();
        });

        // EDIT CHARGES CHANGE
        $(document).on('input', '#edit-tax, #edit-delivery, #edit-other, #edit-paid', function() {
            calculateEditTotal();
        });
    </script>



    <script src="https://www.gstatic.com/charts/loader.js"></script>
@endpush
