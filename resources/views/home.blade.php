@extends('layouts.master')

@section('top')
    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* keep your dashboard-card styles but tighten spacing for dashboard */
        .kpi-row { margin-bottom: 20px; }
        .kpi .inner { padding: 18px; }
        .kpi p { opacity: 0.95; }
        .chart-card { padding: 16px; border-radius: 12px; box-shadow: 0 10px 30px rgba(8,28,80,0.06); background: #fff; }
        .small-table { max-height: 320px; overflow:auto; }
        .badge-low { background:#ff6b6b; color:#fff; padding:6px 10px; border-radius:8px; font-weight:700; }
    </style>
@endsection

@section('content')
<div class="container-fluid">
    {{-- KPI row --}}
    <div class="row kpi-row">
        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card small-box bg-aqua kpi">
                <div class="inner">
                    <h3>{{ $totalUsers }}</h3>
                    <p>System Users</p>
                </div>
                <div class="icon">
                    <i class="fa fa-user-secret"></i>
                </div>
                <a href="{{ route('user.index') ?? url('/user') }}" class="small-box-footer">View Details <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card small-box bg-primary kpi">
                <div class="inner">
                    <h3>{{ $totalInventoryItems }}</h3>
                    <p>Inventory Items</p>
                </div>
                <div class="icon"><i class="fa fa-cubes"></i></div>
                <a href="{{ route('inventory.index') }}" class="small-box-footer">View Details <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card small-box bg-maroon kpi">
                <div class="inner">
                    <h3>{{ $totalOrders }}</h3>
                    <p>Total Orders</p>
                </div>
                <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                <a href="{{ route('productsOut.index') }}" class="small-box-footer">View Details <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card small-box bg-orange kpi">
                <div class="inner">
                    <h3>{{ $lowStockCount }}</h3>
                    <p>Low Stock Items (&le; 5)</p>
                </div>
                <div class="icon"><i class="fa fa-exclamation-triangle"></i></div>
                <a href="{{ route('inventory.index') }}" class="small-box-footer">View Inventory <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    {{-- Charts row --}}
    <div class="row">
        <div class="col-lg-7">
            <div class="chart-card">
                <h4 style="margin-top:0;">Sales trend — last 6 months</h4>
                <canvas id="salesChart" height="150"></canvas>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="chart-card">
                <h4 style="margin-top:0;">Returns trend — last 6 months</h4>
                <canvas id="returnsChart" height="150"></canvas>
            </div>
        </div>
    </div>

    {{-- Low stock list --}}
    <div class="row" style="margin-top:18px;">
        <div class="col-lg-6">
            <div class="chart-card">
                <h4 style="margin-top:0;">Low stock items (need reorder)</h4>
                @if($lowStockItems->isEmpty())
                    <p>No low-stock items. Inventory is healthy.</p>
                @else
                    <div class="small-table">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th>Qty</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockItems as $it)
                                    <tr>
                                        <td>{{ $it->product_name ?? 'N/A' }}</td>
                                        <td>{{ $it->sku ?? '-' }}</td>
                                        <td><span class="badge-low">{{ $it->quantity }}</span></td>
                                        <td><a href="{{ route('inventory.edit', $it->id) }}" class="btn btn-sm btn-primary">Edit</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Quick actions or recent orders placeholder --}}
        <div class="col-lg-6">
            <div class="chart-card">
                <h4 style="margin-top:0;">Quick Actions</h4>
                <p>Use quick shortcuts to common tasks:</p>
                <div class="d-flex flex-wrap" style="gap:10px;">
                    <a class="btn btn-outline-primary" href="{{ route('products.index') }}">Manage Products</a>
                    <a class="btn btn-outline-success" href="{{ route('inventory.index') }}">Inventory</a>
                    <a class="btn btn-outline-info" href="{{ route('returns.index') }}">Process Returns</a>
                    <a class="btn btn-outline-dark" href="{{ route('reports.index') }}">Generate Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart data and scripts --}}
<script>
    // prepare data from server
    const months = {!! json_encode($months) !!};
    const salesData = {!! json_encode($salesCounts) !!};
    const returnsData = {!! json_encode($returnsCounts) !!};

    document.addEventListener('DOMContentLoaded', function(){
        // Sales Chart (line)
        const ctxS = document.getElementById('salesChart').getContext('2d');
        new Chart(ctxS, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Orders',
                    data: salesData,
                    borderWidth: 2,
                    fill: true,
                    backgroundColor: 'rgba(62,110,255,0.08)',
                    borderColor: 'rgba(62,110,255,1)',
                    pointBackgroundColor: 'rgba(62,110,255,1)',
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision:0 } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Returns Chart (bar)
        const ctxR = document.getElementById('returnsChart').getContext('2d');
        new Chart(ctxR, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Returns',
                    data: returnsData,
                    backgroundColor: 'rgba(255,99,132,0.12)',
                    borderColor: 'rgba(255,99,132,0.9)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision:0 } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endsection
