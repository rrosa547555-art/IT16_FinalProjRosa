@extends('layouts.master')

@section('top')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* small styling used by dashboard */
        /* === Global Card Rounding === */

  /* ===============================
   DASHBOARD STOCK TABLE – NO BOLD
   =============================== */

/* Headers */
.chart-card table th {
    font-weight: 400 !important;
}

/* Body cells */
.chart-card table td {
    font-weight: 400 !important;
}

/* Quantity badges – make plain text */
.chart-card .badge-low,
.chart-card .badge-zero {
    font-weight: 400 !important;
}
      
.dashboard-card.small-box,
.chart-card {
    border-radius: 16px !important;
    overflow: hidden;
}
/* Right align Selling Price column */
table th:nth-child(3),
table td:nth-child(3) {
    text-align: right;
}
/* Supplier link – remove blue color */
table td a {
    color: inherit;
    text-decoration: none;
}

/* Quantity – plain text, no color */
.badge-low,
.badge-zero {
    background: transparent !important;
    color: #333 !important;
    padding: 0 !important;
    border-radius: 0 !important;
    font-weight: 400 !important;
}

/* Qty column only */
table th[style*="width:90px"],
table td:last-child {
    text-align: right;
}

/* KPI card layout */
.dashboard-card.small-box {
    position: relative;
    display: flex;
    flex-direction: column; /* vertical layout */
    justify-content: center;
    padding: 20px 20px 45px; /* space for footer */
    min-height: 120px;
}

/* Reset AdminLTE small-box layout */
.dashboard-card.small-box {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
}

/* FORCE icon to LEFT */
.dashboard-card.small-box .icon {
    position: absolute !important;
    left: 20px !important;
    right: auto !important;
    top: 50%;
    transform: translateY(-50%);
    font-size: 48px;
    opacity: 0.85;
}

/* Push text content to RIGHT */
.dashboard-card.small-box .inner {
    margin-left: auto;
    text-align: right;
    padding-right: 10px;
}

/* Number */
.dashboard-card.small-box .inner h3 {
    margin: 0;
    font-size: 34px;
}

/* Label */
.dashboard-card.small-box .inner p {
    margin: 0;
    font-size: 14px;
    opacity: 0.95;
}

/* Restore footer to default left position */
/* Footer bar (View button) */
.dashboard-card.small-box .small-box-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    text-align: center;
    padding: 8px 0;
    background: rgba(0, 0, 0, 0.08);
    font-size: 12px;
}





        .kpi-row { margin-bottom: 20px; }
        .chart-card { padding: 16px; border-radius: 12px; box-shadow: 0 10px 30px rgba(8,28,80,0.06); background: #fff; margin-bottom:18px; }
        .badge-low { background:#ff6b6b; color:#fff; padding:6px 10px; border-radius:8px; font-weight:700; }
        .badge-zero { background:#e74c3c; color:#fff; padding:6px 10px; border-radius:8px; font-weight:700; }
        .dashboard-card .inner h3 { font-size:34px; margin:0; }
        .dashboard-card .inner p { margin:0; opacity:.95; }

        /* Chart wrapper: fixed height to avoid infinite resize loops */
        .chart-wrapper { height: 320px; position: relative; width: 100%; }
        /* force canvas to fill wrapper (works with maintainAspectRatio:false) */
        .chart-wrapper canvas { width: 100% !important; height: 100% !important; display: block; }

        /* small responsive tweak */
        @media (max-width: 768px) {
            .chart-wrapper { height: 260px; }
        }

        .table-no-stock .table { margin-bottom:0; }
        .small-scroll { max-height: 320px; overflow:auto; padding-right:6px; }
    </style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row kpi-row">

        {{-- MANAGER: system users replaced with Total Products, Total Orders, Total Suppliers --}}
        @if(auth()->user()->role == 'manager')
            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-aqua kpi">
                    <div class="inner">
                        <h3>{{ $totalInventoryItems ?? 0 }}</h3>
                        <p>Total Products</p>
                    </div>
                    <div class="icon"><i class="fa fa-cubes"></i></div>
                    <a href="{{ route('inventory.index') }}" class="small-box-footer">View Products <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-maroon kpi">
                    <div class="inner">
                        <h3>{{ $totalOrders ?? 0 }}</h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                    <a href="{{ route('product_out.sales') }}" class="small-box-footer">View Orders <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-primary kpi">
                    <div class="inner">
                        <h3>{{ $totalSuppliers ?? 0 }}</h3>
                        <p>Total Suppliers</p>
                    </div>
                    <div class="icon"><i class="fa fa-truck"></i></div>
                    <a href="{{ route('suppliers.index') }}" class="small-box-footer">View Suppliers <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-orange kpi">
                    <div class="inner">
                        <h3>{{ $lowStockCount ?? 0 }}</h3>
                        <p>Low Stock Items</p>
                    </div>
                    <div class="icon"><i class="fa fa-exclamation-triangle"></i></div>
                    <a href="{{ route('inventory.index') }}" class="small-box-footer">View Inventory <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

        {{-- SALES ASSOCIATE: total customers, total orders, total returns, available products (qty > 0) --}}
        @elseif(auth()->user()->role == 'sales_associate')
            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-aqua kpi">
                    <div class="inner">
                        <h3>{{ $totalCustomers ?? 0 }}</h3>
                        <p>Total Customers</p>
                    </div>
                    <div class="icon"><i class="fa fa-users"></i></div>
                    <a href="{{ route('customers.index') }}" class="small-box-footer">View Customers <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-maroon kpi">
                    <div class="inner">
                        <h3>{{ $totalOrders ?? 0 }}</h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                    <a href="{{ route('product_out.sales') }}" class="small-box-footer">View Orders <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-primary kpi">
                    <div class="inner">
                        <h3>{{ $returnsCount ?? 0 }}</h3>
                        <p>Total Returns</p>
                    </div>
                    <div class="icon"><i class="fa fa-undo"></i></div>
                    <a href="{{ route('returns.index') }}" class="small-box-footer">View Returns <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-green kpi">
                    <div class="inner">
                        <h3>{{ $availableProducts ?? 0 }}</h3>
                        <p>Available Products</p>
                    </div>
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                    <a href="{{ route('inventory.index') }}" class="small-box-footer">View Inventory <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

        {{-- INVENTORY STAFF: total stock ins, total stock outs, low stock items, out of stock items --}}
        @else {{-- inventory_staff or fallback --}}
            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-aqua kpi">
                    <div class="inner">
                        <h3>{{ $stockIns ?? 0 }}</h3>
                        <p>Total Stock Ins</p>
                    </div>
                    <div class="icon"><i class="fa fa-level-up"></i></div>
                    <a href="{{ route('productsIn.index') }}" class="small-box-footer">View Stock Ins <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-maroon kpi">
                    <div class="inner">
                        <h3>{{ $stockOuts ?? 0 }}</h3>
                        <p>Total Stock Outs</p>
                    </div>
                    <div class="icon"><i class="fa fa-level-down"></i></div>
                    <a href="{{ route('productsOut.index') }}" class="small-box-footer">View Stock Outs <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-orange kpi">
                    <div class="inner">
                        <h3>{{ $lowStockCount ?? 0 }}</h3>
                        <p>Low Stock Items</p>
                    </div>
                    <div class="icon"><i class="fa fa-exclamation-triangle"></i></div>
                    <a href="{{ route('inventory.index') }}" class="small-box-footer">View Inventory <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="dashboard-card small-box bg-danger kpi">
                    <div class="inner">
                        <h3>{{ $noStockCount ?? 0 }}</h3>
                        <p>Out of Stock Items</p>
                    </div>
                    <div class="icon"><i class="fa fa-ban"></i></div>
                    <a href="{{ route('inventory.index') }}" class="small-box-footer">View Inventory <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        @endif

    </div>

    {{-- Charts and lists (same for all roles) --}}
    <div class="row align-items-stretch mb-4">
    <div class="col-lg-6">
        <div class="chart-card h-100">
            <h4>Sales trend </h4>
            <div class="chart-wrapper">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="chart-card h-100">
            <h4>Returns trend </h4>
            <div class="chart-wrapper">
                <canvas id="returnsChart"></canvas>
            </div>
        </div>
    </div>
</div>


    <div class="row">
        <!-- Low stock items -->
        <div class="col-lg-6">
            <div class="chart-card">
                <h4 style="margin-top:0;">Low Stock Items</h4>

                @if(!empty($lowStockItems) && $lowStockItems->count() > 0)
                    <div class="small-scroll">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Supplier</th>
                                    <th>Selling Price</th>
                                    <th style="width:90px">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockItems as $it)
                                    <tr>
                                        <td>{{ $it->name ?? 'N/A' }}</td>
<td>
    @if($it->supplier)
        <a href="{{ route('suppliers.show', $it->supplier->id) }}">
            {{ $it->supplier->name }}
        </a>
    @else
        <em>—</em>
    @endif
</td>
<td>₱ {{ number_format($it->selling_price, 2) }}</td>

<td><span class="badge-low">{{ $it->quantity }}</span></td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- pagination links for low stock -->
                    <div class="mt-2">
                        {{ $lowStockItems->appends(request()->except('low_page'))->links() }}
                    </div>
                @else
                    <p>No low-stock items (1–5). Items with 0 quantity are shown under <strong>No Stock</strong>.</p>
                @endif
            </div>
        </div>

        <!-- NO STOCK (quantity = 0) -->
        <div class="col-lg-6">
            <div class="chart-card">
                <h4 style="margin-top:0;">Out of Stock Items</h4>
                @if(!empty($noStockItems) && $noStockItems->count() > 0)
                    <div class="small-scroll table-no-stock">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Supplier</th>
                                    <th>Selling Price</th>
                                    <th style="width:90px">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($noStockItems as $it)
                                    <tr>
                                        <td>{{ $it->name ?? 'N/A' }}</td>
<td>
    @if($it->supplier)
        <a href="{{ route('suppliers.show', $it->supplier->id) }}">
            {{ $it->supplier->name }}
        </a>
    @else
        <em>—</em>
    @endif
</td>
<td>₱ {{ number_format($it->selling_price, 2) }}</td>

<td><span class="badge-low">{{ $it->quantity }}</span></td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- pagination links for no stock -->
                    <div class="mt-2">
                        {{ $noStockItems->appends(request()->except('no_page'))->links() }}
                    </div>
                @else
                    <p>No items are out of stock. </p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // defensive default
    const months = {!! json_encode($months ?? []) !!};
    const salesData = {!! json_encode($salesCounts ?? []) !!};
    const returnsData = {!! json_encode($returnsCounts ?? []) !!};

    document.addEventListener('DOMContentLoaded', function(){
        if (typeof Chart !== 'undefined') {
            // Sales chart
            const salesEl = document.getElementById('salesChart');
            if (salesEl) {
                const ctxSales = salesEl.getContext('2d');
                new Chart(ctxSales, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Orders',
                            data: salesData,
                            borderColor: 'rgba(62,110,255,1)',
                            backgroundColor: 'rgba(62,110,255,0.08)',
                            pointBackgroundColor: 'rgba(62,110,255,1)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: { mode: 'index', intersect: false }
                        }
                    }
                });
            }

            // Returns chart
            const returnsEl = document.getElementById('returnsChart');
            if (returnsEl) {
                const ctxReturns = returnsEl.getContext('2d');
                new Chart(ctxReturns, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
    label: 'Returns',
    data: returnsData,
    borderColor: 'rgba(255,99,132,0.9)',
    backgroundColor: 'rgba(255,99,132,0.18)',
    fill: true,
    tension: 0.35,
    pointRadius: 4
}]

                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        }
    });
</script>
@endsection
