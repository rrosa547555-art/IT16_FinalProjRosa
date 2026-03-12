<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventory Report</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:6px 8px; border:1px solid #ddd; text-align:left; }
        th { background:#f5f5f5; }
        .text-right { text-align:right; }
    </style>
</head>
<body>
    <h3>Inventory Report</h3>
    <p>Period: {{ $period }} — From {{ $from }} to {{ $to }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Supplier</th>
                <th>Period</th>
                <th class="text-right">Beginning</th>
                <th class="text-right">Stock In</th>
                <th class="text-right">Stock Out (Sales)</th>
                <th class="text-right">Stock Out (Manual)</th>
                <th class="text-right">Returns</th>
                <th class="text-right">Total Out</th>
                <th class="text-right">Ending</th>
                <th class="text-right">Current Qty</th>
            </tr>
        </thead>
        <tbody>
        @foreach($rows as $r)
            <tr>
                <td>{{ $r['product_name'] }}</td>
                <td>{{ $r['supplier_name'] }}</td>
                <td>{{ $r['period'] }}</td>
                <td class="text-right">{{ number_format($r['opening_estimate'],0) }}</td>
                <td class="text-right">{{ number_format($r['total_in'],0) }}</td>
                <td class="text-right">{{ number_format($r['total_out_sales'],0) }}</td>
                <td class="text-right">{{ number_format($r['total_out_manual'],0) }}</td>
                <td class="text-right">{{ number_format($r['total_returns'],0) }}</td>
                <td class="text-right">{{ number_format($r['total_out_all'],0) }}</td>
                <td class="text-right">{{ number_format($r['closing_estimate'],0) }}</td>
                <td class="text-right">{{ number_format($r['current_quantity'],0) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
