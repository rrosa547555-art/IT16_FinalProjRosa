<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Report - Laptop Factory</title>

    <style>
        @page { margin: 18mm 12mm; }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            color: #222;
            margin: 0;
        }

        .header-table {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
        }

        .company-name {
            font-size: 22px;
            font-weight: 700;
        }

        .company-address {
            font-size: 10px;
            color: #666;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            margin: 12px 0 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 11px;
        }

        thead {
            display: table-header-group;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 5px;
            vertical-align: middle;
        }

        th {
            background: #f6f6f6;
            font-weight: 700;
            font-size: 11px;
        }

        td {
            font-size: 10.5px;
        }

        tr {
            page-break-inside: avoid;
        }

        .compact th, .compact td {
            padding: 4px 6px;
            font-size: 10px;
        }

        .nowrap {
            white-space: nowrap;
        }

        .footer {
            position: fixed;
            bottom: 8mm;
            left: 12mm;
            right: 12mm;
            font-size: 10px;
            color: #666;
            text-align: right;
        }
    </style>
</head>

<body>

@php
    $companyName = $company['name'] ?? 'Laptop Factory';
    $companyAddress = $company['address'] ?? '';
    $logoPath = $company['logo'] ?? null;
@endphp

{{-- HEADER --}}
<table class="header-table">
    <tr>
        <td width="80">
            @if($logoPath && file_exists($logoPath))
                <img src="{{ $logoPath }}" style="width:70px;">
            @endif
        </td>
        <td>
            <div class="company-name">{{ $companyName }}</div>
            @if($companyAddress)
                <div class="company-address">{{ $companyAddress }}</div>
            @endif
        </td>
        <td align="right" style="font-size:11px;">
            <div>Generated: {{ $generatedAt }}</div>
            <div>Prepared by: {{ $preparedBy }}</div>
        </td>
    </tr>
</table>

{{-- ================= SALES ================= --}}
<div class="section-title">Sales (Stock Out)</div>

<table class="compact">
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Supplier</th>
            <th>Customer</th>
            <th>Price</th>
            <th>Tax</th>
            <th>Total</th>
            <th>Qty</th>
            <th>Date</th>
            <th>Processed By</th>
        </tr>
    </thead>

    <tbody>
        @forelse($sales as $saleId => $items)
            @php $sale = $items->first(); @endphp

            {{-- SALE HEADER --}}
            <tr style="background:#f3f3f3;font-weight:bold;">
                <td colspan="10">
                    Sale #{{ $saleId }} |
                    Customer: {{ $sale->customer_name }} |
                    Date: {{ \Carbon\Carbon::parse($sale->date)->toDateString() }}
                </td>
            </tr>

            {{-- PRODUCTS --}}
            @foreach($items as $index => $item)
                <tr>
                    <td>{{ $index === 0 ? $saleId : '' }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>Sales</td>
                    <td>{{ $sale->customer_name }}</td>
                    <td style="text-align:right;">{{ number_format($item->price, 2) }}</td>
                    <td></td>
                    <td style="text-align:right;">
                        {{ number_format($item->price * $item->quantity, 2) }}
                    </td>
                    <td style="text-align:center;">{{ $item->quantity }}</td>
                    <td>{{ \Carbon\Carbon::parse($sale->date)->toDateString() }}</td>
                    <td>{{ $sale->processed_by }}</td>
                </tr>
            @endforeach

            {{-- TOTALS --}}
            <tr style="font-weight:bold;">
                <td colspan="5"></td>
                <td style="text-align:right;">Tax:</td>
                <td style="text-align:right;">{{ number_format($sale->tax, 2) }}</td>
                <td colspan="3"></td>
            </tr>
            <tr style="font-weight:bold;">
                <td colspan="5"></td>
                <td style="text-align:right;">Total:</td>
                <td style="text-align:right;">{{ number_format($sale->total, 2) }}</td>
                <td colspan="3"></td>
            </tr>

        @empty
            <tr>
                <td colspan="10" style="text-align:center;">No sales records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- ================= MANUAL STOCK OUT ================= --}}
<div class="section-title">Manual Stock Outs (Damage / Transfer)</div>

<table class="compact">
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Supplier</th>
            <th>Reason</th>
            <th>To Branch</th>
            <th>Qty</th>
            <th>Processed By</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @forelse($manualStockOuts as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->product_name }}</td>
                <td>{{ $m->supplier_name }}</td>
                <td>{{ $m->reason }}</td>
                <td>{{ $m->to_branch }}</td>
                <td style="text-align:center;">{{ $m->quantity }}</td>
                <td>{{ $m->processed_by }}</td>
                <td>{{ \Carbon\Carbon::parse($m->date)->toDateString() }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center;">No manual stock-out records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Laptop Factory • Generated: {{ $generatedAt }}
</div>

{{-- PAGE NUMBERS --}}
<script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->get_font("DejaVu Sans", "normal");
        $pdf->page_text(520, 820, "Page {PAGE_NUM} / {PAGE_COUNT}", $font, 9);
    }
</script>

</body>
</html>
