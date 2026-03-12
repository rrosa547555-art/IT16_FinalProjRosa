<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Returns - {{ $company['name'] ?? 'Company' }}</title>
    <style>
        /* Page setup */
        @page { margin: 18mm 12mm; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color: #222; margin:0; }

        /* Header table */
        .header-table { width:100%; margin-bottom:10px; border-collapse:collapse; }
        .company-name { font-size:22px; font-weight:700; margin:0; padding:0; }
        .company-address { font-size:10px; color:#666; margin-top:3px; }

        /* Section title */
        .section-title { font-size:13px; font-weight:700; margin:10px 0 6px; }

        /* Table styling: compact for PDF */
        table { width:100%; border-collapse:collapse; margin-bottom:12px; font-size:11px; }
        thead { display: table-header-group; } /* repeat header on each page */
        tfoot { display: table-footer-group; }
        th, td { border:1px solid #ddd; padding:6px 6px; vertical-align:middle; }
        th { background:#f6f6f6; font-weight:700; font-size:11px; }
        td { font-size:10.5px; }

        /* Make rows avoid splitting across pages where possible */
        tr { page-break-inside: avoid; page-break-after: auto; }

        /* Footer */
        .footer { position:fixed; bottom:8mm; left:12mm; right:12mm; font-size:10px; color:#666; text-align:right; }

        /* Smaller table for denser data */
        .compact th, .compact td { padding:4px 6px; font-size:10px; }

        .nowrap { white-space:nowrap; }

    </style>
</head>
<body>

@php
    // Defaults if keys missing
    $companyName = $company['name'] ?? 'Laptop Factory';
    $companyAddress = $company['address'] ?? '';
    $logoPath = $company['logo'] ?? public_path('assets/img/logo.png');
    $generatedAt = $generatedAt ?? now()->toDateTimeString();
    $preparedBy = $preparedBy ?? auth()->user()->name ?? '';
@endphp

{{-- Header table for stable PDF layout --}}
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
    <div class="section-title">Returns</div>

    <table class="compact" autosize="1">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:30%;">Product</th>
                <th style="width:18%;">Customer</th>
                <th style="width:14%;">Reason</th>
                <th style="width:6%;">Qty</th>
                <th style="width:15%;">Processed By</th>
                <th style="width:12%;">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returns as $r)
                <tr>
                    <td class="nowrap">{{ $r->id }}</td>
                    <td>{{ optional($r->product)->name ?? ($r->product_name ?? '—') }}</td>
                    <td>{{ optional($r->customer)->name ?? ($r->customer_name ?? '') }}</td>
                    <td>{{ $r->reason ?? '' }}</td>
                    <td style="text-align:center;">{{ $r->quantity }}</td>
                    <td>{{ $r->processed_by ?? '' }}</td>
                    <td class="nowrap">{{ $r->date }}</td>


                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">No return records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    {{ $companyName }} • Generated: {{ $generatedAt }} • Page <span class="page"></span>
</div>

{{-- DomPDF page numbers (requires barryvdh/laravel-dompdf) --}}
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
