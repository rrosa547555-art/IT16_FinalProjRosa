<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Audit Logs Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #3e6eff; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #3e6eff; }
        .header p { margin: 2px 0; font-size: 10px; color: #777; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #3e6eff; color: #fff; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e8e8e8; font-size: 10px; }
        tr:nth-child(even) { background: #f9f9fb; }
        .footer { text-align: center; margin-top: 20px; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $company['name'] }} — Audit Logs Report</h2>
        <p>Generated: {{ $generatedAt }} | Prepared by: {{ $preparedBy }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>User</th>
                <th>Action</th>
                <th>Module</th>
                <th>Description</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td>{{ $log->created_at ? $log->created_at->format('M d, Y h:i A') : '' }}</td>
                <td>{{ $log->user_name ?? '—' }}</td>
                <td>{{ ucfirst($log->action) }}</td>
                <td>{{ $log->module }}</td>
                <td>{{ \Illuminate\Support\Str::limit($log->description, 80) }}</td>
                <td>{{ $log->ip_address }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:20px;">No audit logs found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Records: {{ $logs->count() }} | {{ $company['name'] }} &copy; {{ date('Y') }}
    </div>
</body>
</html>
