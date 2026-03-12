<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales - {{ $company['name'] ?? 'Laptop Factory' }}</title>
    <style>
        @page { margin: 18mm 12mm; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color: #222; margin:0; }
        .header-table { width:100%; margin-bottom:10px; border-collapse:collapse; }
        .company-name { font-size:22px; font-weight:700; margin:0; padding:0; }
        .company-address { font-size:10px; color:#666; margin-top:3px; }
        .section-title { font-size:13px; font-weight:700; margin:10px 0 6px; }
        table { width:100%; border-collapse:collapse; margin-bottom:12px; font-size:11px; }
        thead { display: table-header-group; } /* repeat header on each page */
        tfoot { display: table-footer-group; }
        th, td { border:1px solid #ddd; padding:6px 6px; vertical-align:middle; }
        th { background:#f6f6f6; font-weight:700; font-size:11px; }
        td { font-size:10.5px; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        .footer { position:fixed; bottom:8mm; left:12mm; right:12mm; font-size:10px; color:#666; text-align:right; }
        .compact th, .compact td { padding:4px 6px; font-size:10px; }
        .nowrap { white-space:nowrap; }
        .text-right { text-align:right; }
        .text-center { text-align:center; }
    </style>
</head>
<body>
@php
    $companyName = $company['name'] ?? 'Laptop Factory';
    $companyAddress = $company['address'] ?? '';
    $logoPath = $company['logo'] ?? public_path('assets/img/Ryoshka Logo.png');
@endphp

<table class="header-table">
    <tr>
        <td width="80" valign="top">
            @if(!empty($logoPath) && file_exists($logoPath))
                <img src="{{ $logoPath }}" style="width:70px; height:auto;">
            @endif
        </td>
        <td valign="middle" style="padding-left:8px;">
            <div class="company-name">{{ $companyName }}</div>
            @if(!empty($companyAddress))
                <div class="company-address">{{ $companyAddress }}</div>
            @endif
        </td>
        <td valign="top" align="right" style="font-size:11px; color:#333;">
            <div>Generated: {{ $generatedAt }}</div>
            <div>Prepared by: {{ $preparedBy }}</div>
        </td>
    </tr>
</table>

<div>
    <div class="section-title">Sales</div>

    <table class="compact" autosize="1">
        <thead>
            <tr>
                <th style="width:4%;">ID</th>
                <th style="width:22%;">Product</th>
                <th style="width:12%;">Supplier</th>
                <th style="width:14%;">Customer</th>
                <th style="width:8%;">Price</th>
                <th style="width:8%;">Tax</th>
                <th style="width:8%;">Total</th>
                <th style="width:8%;">Amount Paid</th>
                <th style="width:6%;">Change</th>
                <th style="width:8%;">Payment Type</th>
                <th style="width:6%;">Qty</th>
                <th style="width:10%;">Date</th>
                <th style="width:12%;">Processed By</th>
            </tr>
        </thead>
        <tbody>
            @forelse($product_out as $p)
                @php
                    $inv = $inventories->get($p->product_id);
                    // supplier name: prefer inventory supplier if available
                    $supplierName = ($inv && $inv->supplier) ? $inv->supplier->name : ($p->supplier->name ?? ($inv->supplier_name ?? ''));
                    $customerName = $p->customer ? $p->customer->name : ($p->customer_name ?? '');
                    $price = isset($p->price) ? number_format($p->price,2) : ($inv ? number_format($inv->price,2) : '0.00');
                    $tax = isset($p->tax) ? number_format($p->tax,2) : '0.00';
                    $total = isset($p->total) ? number_format($p->total,2) : ($inv ? number_format(($inv->price * ($p->quantity ?? 0)),2) : '0.00');
                    $amountPaid = isset($p->amount_paid) ? number_format($p->amount_paid,2) : (isset($p->paid) ? number_format($p->paid,2) : '');
                    $change = isset($p->change) ? number_format($p->change,2) : '';
                    $paymentType = $p->payment_type ?? ($p->payment_method ?? '');
                    $date = optional($p->date)->toDateString() ?? optional($p->created_at)->toDateString() ?? '';
                @endphp
                <tr>
                    <td class="nowrap">{{ $p->id }}</td>
                    <td>{{ $inv ? $inv->name : ($p->product->name ?? ($p->product_name ?? '—')) }}</td>
                    <td>{{ $supplierName }}</td>
                    <td>{{ $customerName }}</td>
                    <td class="text-right">{{ $price }}</td>
                    <td class="text-right">{{ $tax }}</td>
                    <td class="text-right">{{ $total }}</td>
                    <td class="text-right">{{ $amountPaid }}</td>
                    <td class="text-right">{{ $change }}</td>
                    <td class="text-center">{{ $paymentType }}</td>
                    <td class="text-center">{{ $p->quantity ?? '' }}</td>
                    <td class="nowrap">{{ $date }}</td>
                    <td>{{ $p->processed_by ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="13" style="text-align:center;">No sales records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    {{ $companyName }} • Generated: {{ $generatedAt }} • Page <span class="page"></span>
</div>

<script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->get_font("DejaVu Sans", "normal");
        $y = $pdf->get_height() - 30;
        $pdf->page_text(40, $y, "Generated: {{ $generatedAt }}", $font, 8, array(0,0,0));
        $pdf->page_text($pdf->get_width() - 120, $y, "Page {PAGE_NUM} / {PAGE_COUNT}", $font, 9, array(0,0,0));
    }
</script>

</body>
</html>
