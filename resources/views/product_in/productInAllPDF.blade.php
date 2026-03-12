<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Product In Report - Laptop Factory</title>
    <style>
        @page { margin: 18mm 12mm; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; }

        table { width:100%; border-collapse:collapse; font-size:11px; }
        th, td { border:1px solid #ddd; padding:5px; }
        th { background:#f6f6f6; }
        tr { page-break-inside: avoid; }

        .header-table { margin-bottom:10px; }
        .section-title { font-size:13px; font-weight:bold; margin:10px 0 6px; }
    </style>
</head>
<body>

<table class="header-table">
    <tr>
        <td width="80">
            @if(file_exists($company['logo']))
                <img src="{{ $company['logo'] }}" style="width:70px;">
            @endif
        </td>
        <td>
            <h2>{{ $company['name'] }}</h2>
        </td>
        <td align="right" style="font-size:11px;">
            Generated: {{ $generatedAt }}<br>
            Prepared by: {{ $preparedBy }}
        </td>
    </tr>
</table>

<div class="section-title">Product In (Inbound Stock)</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Supplier</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Processed By</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>

@forelse($productIns as $pi)

    @php
        $suppliers = $pi->details
            ->pluck('product.supplier.name')
            ->filter()
            ->unique()
            ->implode(', ');

        $totalQty = $pi->details->sum('quantity');
        $totalAmount = $pi->details->sum(fn($d) => $d->price * $d->quantity);
    @endphp

    {{-- HEADER --}}
    <tr style="background:#f3f3f3;font-weight:bold;">
        <td colspan="7">
            Product In #{{ $pi->id }} |
            Date: {{ \Carbon\Carbon::parse($pi->date)->toDateString() }} |
            Suppliers: {{ $suppliers ?: '—' }} |
            Processed By: {{ $pi->processedBy->name ?? '—' }}
        </td>
    </tr>

    {{-- ITEMS --}}
    @foreach($pi->details as $index => $detail)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $detail->product->name }}</td>
            <td>{{ $detail->product->supplier->name ?? '—' }}</td>
            <td style="text-align:center;">{{ $detail->quantity }}</td>
            <td style="text-align:right;">{{ number_format($detail->price, 2) }}</td>
            <td>{{ $pi->processedBy->name ?? '—' }}</td>
            <td>{{ \Carbon\Carbon::parse($pi->date)->toDateString() }}</td>
        </tr>
    @endforeach

    {{-- TOTAL --}}
    <tr style="font-weight:bold;">
        <td colspan="3" align="right">TOTAL</td>
        <td align="center">{{ $totalQty }}</td>
        <td align="right">{{ number_format($totalAmount, 2) }}</td>
        <td colspan="2"></td>
    </tr>

@empty
    <tr>
        <td colspan="7" style="text-align:center;">
            No product-in records found.
        </td>
    </tr>
@endforelse


    </tbody>
</table>

</body>
</html>
