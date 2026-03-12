<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Suppliers Report - Laptop Factory</title>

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
        }

        tr {
            page-break-inside: avoid;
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
        </td>
        <td align="right" style="font-size:11px;">
            <div>Generated: {{ $generatedAt }}</div>
            <div>Prepared by: {{ $preparedBy }}</div>
        </td>
    </tr>
</table>

{{-- ================= SUPPLIERS ================= --}}
<div class="section-title">Suppliers List</div>

<table>
    <thead>
        <tr>
            <th width="60">#</th>
            <th>Name</th>
            <th>Address</th>
            <th>Email</th>
            <th width="110">Phone</th>
        </tr>
    </thead>

    <tbody>
        @forelse($suppliers as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->address }}</td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->phone }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;">
                    No suppliers found.
                </td>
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
