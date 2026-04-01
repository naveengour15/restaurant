<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>

    <style>
        body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
    }
        body {
            font-family: monospace;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .receipt {
            width: 300px; /* 80mm */
            margin: auto;
            padding: 8px;
        }

        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }

        .line {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 0;
            vertical-align: top;
        }

        .item-name {
            max-width: 160px;
            word-wrap: break-word;
        }

        .small {
            font-size: 11px;
        }

        @media print {
            body {
                width: 300px;
            }
        }
    </style>
</head>

<body onload="window.print(); setTimeout(() => window.close(), 500);">

<div class="receipt">

    {{-- HEADER --}}
    <div class="center bold">
        {{ $tenant->name ?? 'Store' }}
    </div>
    <div class="center small">
        {{ $tenant->address ?? '-' }}
    </div>
    <div class="center small">
        Ph: {{ $tenant->phone ?? '-' }}
    </div>

    <div class="line"></div>

    {{-- BILL INFO --}}
    <table>
        <tr>
            <td>Bill No</td>
            <td class="right">{{ $invoiceId }}</td>
        </tr>
        <tr>
            <td>Date</td>
            <td class="right">
                {{ $orderDate ? \Carbon\Carbon::parse($orderDate)->format('d-m-Y H:i') : '-' }}
            </td>
        </tr>
        <tr>
            <td>Status</td>
            <td class="right bold">
                {{ in_array(strtolower($status), ['complete','delivered']) ? 'PAID' : 'UNPAID' }}
            </td>
        </tr>
    </table>

    @if(!empty($order->customer_name))
    <div class="line"></div>
    <div class="small">
        <div class="bold">Customer</div>
        <div>{{ $order->customer_name }}</div>
        @if(!empty($customer->mobile_number))
            <div>Ph: {{ $customer->mobile_number }}</div>
        @endif
    </div>
    @endif

    <div class="line"></div>

    {{-- ITEMS --}}
    <table>
        <tr class="bold">
            <td>Item</td>
            <td class="right">Qty</td>
            <td class="right">Amt</td>
        </tr>

        @forelse(($items ?? []) as $item)
            @php
                $qty = (int) ($item->item_qty ?? 0);
                $price = (float) ($item->item_price ?? 0);
                $offer = $item->item_offer_price !== null ? (float) $item->item_offer_price : null;
                $effective = ($offer !== null && $offer > 0 && ($price <= 0 || $offer < $price)) ? $offer : $price;
                $lineTotal = $item->total !== null ? (float) $item->total : ($effective * $qty);
            @endphp

            <tr>
                <td class="item-name">
                    {{ $item->item_name ?? '-' }}

                    @if(!empty($item->variation_name))
                        <div class="small">({{ $item->variation_name }})</div>
                    @endif

                    @if(is_array($item->addons) && count($item->addons))
                        <div class="small">
                            + {{ collect($item->addons)->pluck('name')->implode(', ') }}
                        </div>
                    @endif
                </td>
                <td class="right">{{ $qty }}</td>
                <td class="right">
                     {{ number_format($lineTotal, 2) }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="center">No items</td>
            </tr>
        @endforelse
    </table>

    <div class="line"></div>

    {{-- SUMMARY --}}
    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right"> {{ number_format($subtotal, 2) }}</td>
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
            <td class="right"> {{ number_format($fulltax, 2) }}</td>
        </tr>
        @else
        <tr>
            <td>Tax</td>
            <td class="right"> {{ number_format($fulltax, 2) }}</td>
        </tr>
        @endif
        <tr>
            <td>Discount</td>
            <td class="right"> - {{ number_format($discount, 2) }}</td>
        </tr>
        
        <tr class="bold">
            <td>Total</td>
            <td class="right"> {{ number_format($total, 2) }}</td>
        </tr>
        <tr class="bold">
            <td>Paid Amount</td>
            <td class="right"> {{ number_format($pay_amount, 2) }}</td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- FOOTER --}}
    <div class="center small">
        Thank You! Visit Again 
    </div>

</div>

</body>
</html>