<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>

    <style>
        body {
            font-family: DejaVu Sans, monospace;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .receipt {
            width: 260px; /* perfect for 80mm */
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
            width: 60%;
            word-break: break-word;
        }

        .small {
            font-size: 10px;
        }

        @media print {
            body { width: 260px; }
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
            <td class="right">#{{ $invoiceId }}</td>
        </tr>
        <tr>
            <td>Date</td>
            <td class="right">
                {{ \Carbon\Carbon::parse($orderDate)->format('d-m-Y H:i') }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- ITEMS --}}
    <table>
        <tr class="bold">
            <td class="item-name">Item</td>
            <td class="right">Qty</td>
            <td class="right">Amt</td>
        </tr>

        @forelse($items as $item)

            @php
                $qty = $item->variation_id ? ($item->variation_qty ?? 0) : ($item->item_qty ?? 0);

                $price = $item->variation_id
                    ? ($item->variation_offer_price > 0 ? $item->variation_offer_price : $item->variation_price)
                    : ($item->item_offer_price > 0 ? $item->item_offer_price : $item->item_price);

                $lineTotal = $item->total ?? ($price * $qty);

                // addons decode
                $addons = is_string($item->addons) ? json_decode($item->addons, true) : $item->addons;
            @endphp

            <tr>
                <td class="item-name">
                    {{ $item->item_name }}

                    @if(!empty($item->variation_name))
                        <div class="small">({{ $item->variation_name }})</div>
                    @endif

                    {{-- ADDONS --}}
                    @if(!empty($addons))
                        @foreach($addons as $addon)
                            @if(!empty($addon['qty']) && $addon['qty'] > 0)
                                <div class="small">
                                    + {{ $addon['name'] }} ({{ $addon['qty'] }})
                                </div>
                            @endif
                        @endforeach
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
            <td class="right">{{ number_format($subtotal, 2) }}</td>
        </tr>

        <tr>
            <td>CGST</td>
            <td class="right">{{ number_format($taxHalf, 2) }}</td>
        </tr>

        <tr>
            <td>SGST</td>
            <td class="right">{{ number_format($taxHalf, 2) }}</td>
        </tr>

        <tr>
            <td>Discount</td>
            <td class="right">-{{ number_format($discount, 2) }}</td>
        </tr>

        <tr class="bold">
            <td>Total</td>
            <td class="right">{{ number_format($total, 2) }}</td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- FOOTER --}}
    <div class="center small">
        Thank You! Visit Again 🙏
    </div>

</div>

</body>
</html>