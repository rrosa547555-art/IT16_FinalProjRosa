@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <style>
        .report-card {
            background:#fff;
            padding:20px;
            border-radius:12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            margin-top:20px;
        }
        .small-col { width:90px; }
        .filter-row { display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap; margin-bottom:10px; }
        @media (max-width:768px) {
            .filter-row { flex-direction:column; align-items:stretch; }
        }
    </style>
@endsection

@section('content')
<div class="container-fluid">   
    <div class="report-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0"><b>Inventory Report</b></h3>
            <div class="d-flex gap-2">
                <a href="{{ route('reports.index') }}" class="btn btn-default">
    Back
</a>
                <a href="{{ route('reports.inventory.export', request()->query()) }}" class="btn btn-danger">Export PDF</a>
            </div>
        </div>

        <!-- FILTER FORM (inside the panel) -->
        <form method="GET" action="{{ route('reports.inventory') }}" class="mb-3">
            <div class="filter-row">
                <div class="form-group">
                    <label for="from">From</label>
                    <input type="text" class="form-control datepicker" id="from" name="from" value="{{ old('from', $from ?? request('from')) }}">
                </div>

                <div class="form-group">
                    <label for="to">To</label>
                    <input type="text" class="form-control datepicker" id="to" name="to" value="{{ old('to', $to ?? request('to')) }}">
                </div>

                <div class="form-group">
                    <label for="period">Group / Period</label>
                    <select id="period" name="period" class="form-control">
                        <option value="daily"   {{ (isset($period) && $period=='daily') || request('period')=='daily' ? 'selected':'' }}>Daily</option>
                        <option value="weekly"  {{ (isset($period) && $period=='weekly') || request('period')=='weekly' ? 'selected':'' }}>Weekly</option>
                        <option value="monthly" {{ (isset($period) && $period=='monthly') || request('period','monthly')=='monthly' ? 'selected':'' }}>Monthly</option>
                        <option value="yearly"  {{ (isset($period) && $period=='yearly') || request('period')=='yearly' ? 'selected':'' }}>Yearly</option>
                    </select>
                </div>

                <div class="form-group" style="align-self:flex-end;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="inventory-report-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Supplier</th>
                        <th>Period</th>
                        <th class="small-col text-right">Beginning Inventory</th>
                        <th class="small-col text-right">Stock In</th>
                        <th class="small-col text-right">Stock Out (Sales)</th>
                        <th class="small-col text-right">Stock Out (Manual)</th>
                        <th class="small-col text-right">Returns</th>
                        <th class="small-col text-right">Total Out</th>
                        <th class="small-col text-right">Ending Inventory</th>
                        <th class="small-col text-right">Current Qty</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($rows as $r)
                    {{-- optional product filter on server-side: if you passed q to controller, it should filter $rows --}}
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
        $(function(){
            // datepickers
            $('.datepicker').datepicker({ autoclose:true, format:'yyyy-mm-dd' });

            // DataTable: keep existing behavior
            $('#inventory-report-table').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                columnDefs: [
                    { orderable: false, targets: [1] }
                ]
            });
        });
    </script>
@endsection
