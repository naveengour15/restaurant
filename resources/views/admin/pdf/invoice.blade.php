<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .container {
            width: 100%;
        }

        .header-table,
        .info-table,
        .items-table,
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 6px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .border-bottom {
            border-bottom: 1px solid #000;
        }

        .logo {
            max-height: 50px;
        }

        .section {
            margin-bottom: 15px;
        }

        .terms {
            font-size: 11px;
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER --}}
    <table class="header-table border-bottom section">
        <tr>
            <td>
                <div class="bold">{{ $invoiceId }}</div>
                <div class="bold">{{ $tenant ? ($tenant->name ?? 'Store') : 'Store' }} </div>
                <div>
                    {{ $orderDate ? \Carbon\Carbon::parse($orderDate)->format('d M Y, h:i A') : '-' }}
                </div>
            </td>
            <td class="text-right">
                @if(!empty($tenant->logo))
                    <img src="{{ Storage::disk('s3')->url($tenant->logo) }}" style="max-height: 40px;" class="logo" alt="logo">
                @else
                    <img src="{{ asset('adminAssests/img/logo.png') }}" style="max-height: 40px;" class="logo" alt="logo">
                @endif
            </td>
        </tr>
    </table>

    {{-- BILL INFO --}}
    <table class="info-table section border-bottom">
        <tr>
            <td width="33%">
                <div class="bold">Invoice From</div>
                <div>{{ $tenant->name ?? 'Store' }}</div>
                <div>{{ $tenant->address ?? '-' }}</div>
                <div>Phone: {{ $tenant->phone ?? '-' }}</div>
            </td>

            @if(!empty($order->customer_name))
            <td width="33%">
                <div class="bold">Bill To</div>
                <div class="bold">
                    {{ $order ? ($order->customer_name ?? ($customer->name ?? '-')) : '-' }}
                </div>
                @if(!empty($customer->address))
                    <div>{{ $customer->address }}</div>
                @endif
                @if(!empty($customer->mobile_number))
                    <div>Phone: {{ $customer->mobile_number }}</div>
                @endif
            </td>
            @endif

            <td width="33%" class="text-center">
                @if(strtolower($status) === 'delivered')
                    <div class="bold">PAID</div>
                @else
                    <div class="bold">UNPAID</div>
                @endif
            </td>
        </tr>
    </table>

    {{-- ITEMS --}}
    <div class="section">
        <div class="bold" style="margin-bottom:5px;">Items Details</div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
            @forelse(($items ?? []) as $idx => $item)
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

    {{-- SUMMARY --}}
    <table class="summary-table section">
        <tr>
            <td width="60%" class="terms">
                <div class="bold">Terms & Conditions</div>
                <p>1. Goods once sold will not be taken back or exchanged.</p>
                <p>2. Please verify your order before leaving.</p>
                <p>3. Management is not responsible for lost items.</p>
                <p><b>Note:</b> Verify bill before leaving premises.</p>
            </td>

            <td width="40%">
                <table class="summary-table">
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-right">&#8377; {{ number_format($subtotal, 2) }}</td>
                    </tr>
                    @php 
                    $gstTax =  getGstTax();
                    $taxName = null;
                    $taxPercentage = null;

                    if(!empty($gstTax))
                    {
                    $taxName = $gstTax->name;
                    $taxPercentage = $gstTax->percentage;
                    }

                    @endphp
                    @if(!empty($gstTax) && $fulltax>0)
                    <tr>
                        <td>{{$taxName}} ({{$taxPercentage}}%)</td>
                        <td class="text-right">&#8377; {{ number_format($fulltax, 2) }}</td>
                    </tr>
                    @else
                    <tr>
                        <td>Tax</td>
                        <td class="text-right">&#8377; {{ number_format($fulltax, 2) }}</td>
                    </tr>
                    @endif

                    <tr>
                        <td class="bold">Total</td>
                        <td class="text-right bold">&#8377; {{ number_format($total, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</div>

</body>
</html>
