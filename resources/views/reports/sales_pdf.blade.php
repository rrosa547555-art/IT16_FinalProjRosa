<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:6px 8px; border:1px solid #ddd; text-align:left; }
        th { background:#f5f5f5; }
        .text-right { text-align:right; }
    </style>
</head>
<body>
    <h3>Sales Report</h3>
    <p>Period: {{ $period }} — From {{ $from }} to {{ $to }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Period</th>
                <th class="text-right">Quantity Sold</th>
                <th class="text-right">Sales Amount</th>
            </tr>
        </thead>
        <tbody>
        @foreach($rows as $r)
            <tr>
                <td>{{ $r['product_name'] }}</td>
                <td>{{ $r['period'] }}</td>
                <td class="text-right">{{ number_format($r['quantity'],0) }}</td>
                <td class="text-right">{{ number_format($r['sales_amount'],2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
