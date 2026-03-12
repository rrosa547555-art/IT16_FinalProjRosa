@extends('layouts.master')

@section('top')
<link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">

<style>
    .report-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        margin-top: 20px;
    }

    .small-col { width: 120px; }

    /* Keep export button from wrapping */
    .report-export-btn { white-space: nowrap; }

    /* Slight label spacing fix */
    .report-card .form-group label {
        margin-bottom: 4px;
    }

    /* Make the Group/Period select ~75% of its column and keep filter button next to it */
    .period-row {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .period-select {
        width: 75%;
        min-width: 140px; /* prevents it from becoming tiny on small screens */
    }
    .period-filter-btn {
        margin-bottom: 0;
        white-space: nowrap;
    }

    /* Ensure export button column aligns buttons to the right */
    .export-col {
        display:flex;
        align-items:flex-end;
        justify-content:flex-end;
    }

    /* Responsive tweak: on small screens stack them */
    @media (max-width: 576px) {
        .period-row { flex-direction: column; align-items: stretch; gap: 6px; }
        .period-select { width: 100%; }
        .export-col { justify-content:flex-start; margin-top: 8px; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="report-card">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0"><b>Sales Report</h3>
            <a href="{{ route('reports.index') }}" class="btn btn-default">
    Back
</a>

            <a href="{{ route('reports.sales.export', request()->query()) }}"
                       class="btn btn-danger report-export-btn">
                        Export PDF
                    </a>
            <br></br>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('reports.sales') }}" class="mb-3">
            <div class="row">

                <div class="col-md-3 form-group">
                    <label for="from">From</label>
                    <input type="text" class="form-control datepicker"
                           id="from" name="from"
                           value="{{ old('from', $from ?? '') }}">
                </div>

                <div class="col-md-3 form-group">
                    <label for="to">To</label>
                    <input type="text" class="form-control datepicker"
                           id="to" name="to"
                           value="{{ old('to', $to ?? '') }}">
                </div>

                <!-- Group / Period column: select ~75% width, filter button immediately to its right -->
                <div class="col-md-3 form-group">
                    <label for="period">Group / Period</label>

                    <div class="period-row">
                        <select id="period" name="period" class="form-control period-select">
                            <option value="daily"   {{ (isset($period) && $period=='daily') ? 'selected':'' }}>Daily</option>
                            <option value="weekly"  {{ (isset($period) && $period=='weekly') ? 'selected':'' }}>Weekly</option>
                            <option value="monthly" {{ (isset($period) && $period=='monthly') ? 'selected':'' }}>Monthly</option>
                            <option value="yearly"  {{ (isset($period) && $period=='yearly') ? 'selected':'' }}>Yearly</option>
                        </select>

                        <!-- Filter sits directly beside the select -->
                        <button type="submit" class="btn btn-primary period-filter-btn">Filter</button>
                    </div>
                </div>

                <!-- Export: remains on the right, aligned to bottom -->
                <div class="col-md-3 form-group export-col">
                    
                </div>

            </div>
        </form>

        <!-- Table -->
<div class="table-responsive">
    <table id="sales-report-table" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Product</th>
                <th>Supplier</th>
                <th>Period</th>
                <th class="small-col text-right">Quantity Sold</th>
                <th class="small-col text-right">Sales Amount</th>
            </tr>
        </thead>
        <tbody>
        @forelse($rows as $r)
            <tr>
                <td>{{ $r['product_name'] }}</td>
                <td>{{ $r['supplier_name'] ?? '-' }}</td>
                <td>{{ $r['period'] }}</td>
                <td class="text-right">{{ number_format($r['quantity'], 0) }}</td>
                <td class="text-right">{{ number_format($r['sales_amount'], 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted">No sales in selected range.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>


    </div>
</div>
@endsection

@section('bot')
<script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>

<script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

<script>
    $(function() {
        $('.datepicker').datepicker({
            autoclose: true,
            format: 'yyyy-mm-dd'
        });

        $('#sales-report-table').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            columnDefs: [
                { orderable: false, targets: [] }
            ]
        });
    });
</script>
@endsection
