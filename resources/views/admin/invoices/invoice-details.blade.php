@extends('admin.layouts.app')
@section('content')

<div class="page-wrapper">

<!-- Start Content -->
<div class="content">
    @php
        $order = $data['order'] ?? null;
        $tenant = $data['tenant'] ?? null;
        $customer = $order ? $order->customer : null;
        $invoiceId = $order && $order->id ? ('#INV' . str_pad($order->id, 4, '0', STR_PAD_LEFT)) : '#INV-';
        $orderDate = $order ? ($order->order_date ?? $order->created_at) : null;
        $status = $order ? (string) ($order->status ?? '') : '';
        $subtotal = $order ? (float) ($order->subtotal ?? 0) : 0;
        $tax = $order ? (float) ($order->tax ?? 0) : 0;
        $total = $order ? (float) ($order->total ?? 0) : 0;
        $taxHalf = $tax > 0 ? ($tax / 2) : 0;

        $gstTax =  getGstTax();
        $taxName = null;
        $taxPercentage = null;

        if(!empty($gstTax))
        {
        $taxName = $gstTax->name;
        $taxPercentage = $gstTax->percentage;
        }
    @endphp


    <!-- Page Header -->
    <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
        <div class="flex-grow-1">
            <h3 class="mb-0">Invoices Details <a href="{{ url('admin/invoice-details/'.$order->id) }}" class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i class="icon-refresh-ccw"></i></a></h3>
        </div>
        <div class="gap-2 d-flex align-items-center flex-wrap">
            <div class="dropdown">
                <a href="#" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                    <i class="icon-upload me-1"></i>Export
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-3">
                    <li>
                        <a href="{{ url('admin/order-invoice/pdf/'.$order->id) }}" class="dropdown-item rounded">Export as PDF</a>
                    </li>
                    <li>
                        <a href="#" class="dropdown-item rounded">Export as Excel</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Header -->

    <a href="{{ route('admin.invoices.index') }}" class="d-inline-flex align-items-center mb-4"><i class="icon-arrow-left me-2"></i>Back</a>

    <!-- card start -->
    <div class="card mb-0">
        <div class="card-body" id="invoice-print-area">
            <div class="mb-4">
                <div class="row justify-content-between align-items-center border-bottom pb-4">
                    <div class="col-md-6">
                        <h6 class="mb-2">{{ $invoiceId }}</h6>
                        <h6>{{ $tenant ? ($tenant->name ?? 'Store') : 'Store' }}</h6>
                        <p class="mb-0 text-muted">{{ $orderDate ? \Carbon\Carbon::parse($orderDate)->format('d M Y, h:i A') : '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2 invoice-logo d-flex align-items-center justify-content-md-end justify-content-start">
                            @if(!empty($tenant->logo))
                                <img src="{{ Storage::disk('s3')->url($tenant->logo) }}" style="max-height: 40px;" class="img-fluid logo" alt="logo">
                                @else
                                <img src="{{ asset('adminAssests/img/logo.png') }}" style="max-height: 40px;" class="img-fluid logo" alt="logo">
                            @endif
                            <img src="{{ asset('adminAssests/img/logow.png') }}" style="max-height: 40px;" class="img-fluid logo-white d-none" alt="logo">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="row g-3 justify-content-between align-items-center border-bottom pb-4">
                    <div class="col-md-4">
                        <h6 class="mb-2">Invoice From</h6>
                        <p class="text-dark fw-semibold mb-2">{{ $tenant ? ($tenant->name ?? 'Store') : 'Store' }}</p>
                        <p class="mb-2">{{ $tenant ? ($tenant->address ?? '-') : '-' }}</p>
                        <p class="mb-0">Phone : {{ $tenant ? ($tenant->phone ?? '-') : '-' }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="mb-2">Bill To</h6>
                        <p class="text-dark fw-semibold mb-2">{{ $order ? ($order->customer_name ?? ($customer ? ($customer->name ?? '-') : '-')) : '-' }}</p>
                        @if(!empty($customer->address))
                          <p class="mb-2">{{ $customer ? ($customer->address ?? '-') : '-' }}</p>
                        @endif
                        @if(!empty($customer->mobile_number))
                          <p class="mb-0">Phone : {{ $customer ? ($customer->mobile_number ?? '-') : '-' }}</p>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-md-center">
                            @if(strtolower($status) === 'complete')
                                <img src="{{ asset('adminAssests/img/paid.png') }}" style="max-width: 100px;" alt="paid-invoices-img">
                            @else
                                <span class="badge badge-soft-warning">UnPaid</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="mb-3">Items Details</h6>
                <div class="table-responsive table-nowrap">
                    <table class="table mb-0 border ">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Item Details</th>
                                <th>Quantity</th>
                                <th>Rate</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($data['items'] ?? []) as $idx => $item)
                                @php
                                    $qty = (int) ($item->item_qty ?? 0);
                                    $price = (float) ($item->item_price ?? 0);
                                    $offer = $item->item_offer_price !== null ? (float) $item->item_offer_price : null;
                                    $effective = ($offer !== null && $offer > 0 && ($price <= 0 || $offer < $price)) ? $offer : $price;
                                    $lineTotal = $item->total !== null ? (float) $item->total : ($effective * $qty);
                                @endphp
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-medium">{{ $item->item_name ?? '-' }}</div>
                                        @if(!empty($item->variation_name))
                                            <div class="text-muted fs-12">Size: {{ $item->variation_name }}</div>
                                        @endif
                                        @if(is_array($item->addons) && count($item->addons))
                                            <div class="text-muted fs-12">
                                                Addons:
                                                {{ collect($item->addons)->map(function ($addon) {
                                                    $name = (string) ($addon['name'] ?? '');
                                                    $qty = (int) ($addon['qty'] ?? 0);
                                                    return $name !== '' && $qty > 0 ? ($name . ' x' . $qty) : null;
                                                })->filter()->implode(', ') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $qty }}</td>
                                    <td>&#8377; {{ number_format($effective, 2) }}</td>
                                    <td>&#8377; {{ number_format($lineTotal, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">No items found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mb-4">
                <div class="row g-3 justify-content-between align-items-center pb-4 border-bottom">
                    <div class="col-md-6">
                        <h6 class="mb-2">Terms and Conditions</h6>
                        <div class="mb-4">
                            <p class="mb-0">1. Goods once sold will not be taken back or exchanged.</p>
                            <p class="mb-0">2. Please verify your order before leaving the premises.</p>
                            <p class="mb-0">3. The management will not be responsible for any loss of personal belongings.</p>
                        </div>
                        <div class="px-3 py-2 bg-light">
                            <p class="mb-0">Note : Please verify your order and bill before leaving the premises.</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-5">
                        <div class="mb-3">
                            <div class="row align-items-center pb-3 border-bottom">
                                <div class="col-6">
                                    <p class="text-dark fw-semibold mb-3">Amount</p>
                                    @if(!empty($gstTax) && $tax>0)
                                    <p class="text-dark fw-semibold mb-3">{{$taxName}} ({{$taxPercentage}}%)</p>
                                    @endif
                                </div>
                                <div class="col-6 text-end">
                                    <p class="text-dark fw-semibold mb-3">&#8377; {{ number_format($subtotal, 2) }}</p>
                                    @if($tax>0)
                                    <p class="text-dark fw-semibold mb-3">&#8377; {{ number_format($tax, 2) }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between algin-item-center">
                            <h6>Total (&#8377;)</h6>
                            <h6>&#8377; {{ number_format($total, 2) }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center algin-item-center flex-wrap gap-3">
                <a href="{{ url('admin/order-invoice/pdf/'.$order->id) }}" class="btn btn-white d-flex align-items-center"><i class="icon-download me-1"></i> Download PDF</a>
                <a href="{{ url('admin/order-print/pdf/'.$order->id) }}" class="btn btn-white d-flex align-items-center"><i class="icon-download me-1"></i> Print Receipt</a>
            </div>
        </div>
    </div>
    <!-- card start -->

</div>
<!-- End Content -->

</div>


@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const printBtn = document.getElementById('btn-print-invoice');
    const printArea = document.getElementById('invoice-print-area');
    if (!printBtn || !printArea) return;

    printBtn.addEventListener('click', function () {
        const printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) return;

        const styles = Array.from(document.querySelectorAll('link[rel="stylesheet"], style'))
            .map((node) => node.outerHTML)
            .join('');

        printWindow.document.open();
        printWindow.document.write(`
            <!doctype html>
            <html>
            <head>
                <meta charset="utf-8">
                <title>Invoice</title>
                ${styles}
                <style>
                    body { background: #fff; }
                    .btn, .dropdown, .nk-footer, .nk-header, .header, .sidebar { display: none !important; }
                    .card { border: none; }
                </style>
            </head>
            <body>
                ${printArea.outerHTML}
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.onload = function () {
            printWindow.print();
            printWindow.close();
        };
    });
});
</script>
@endpush
