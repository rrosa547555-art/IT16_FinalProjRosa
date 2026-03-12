<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Supplier Report</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ccc; padding:6px; text-align:left; }
    </style>
</head>
<body>
    <h2>Supplier Report</h2>
    <p>{{ $from }} — {{ $to }} ({{ $period }})</p>

    <table>
        <thead>
            <tr>
                <th>Supplier</th>
                <th>Total Received Qty</th>
                <th>Total Received Cost</th>
                <th>PO Count</th>
                <th>PO Total Amount</th>
                <th>Avg Lead Days</th>
            </tr>
        </thead>
        <tbody>
            @foreach($metrics as $m)
            <tr>
                <td>{{ $m['supplier_name'] }}</td>
                <td>{{ $m['total_received_qty'] }}</td>
                <td>@if(!is_null($m['total_received_cost'])) {{ number_format($m['total_received_cost'],2) }} @else - @endif</td>
                <td>{{ $m['po_count'] }}</td>
                <td>@if(!is_null($m['po_total_amount'])) {{ number_format($m['po_total_amount'],2) }} @else - @endif</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
