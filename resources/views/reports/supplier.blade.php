@extends('layouts.master')

@section('top')
<link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
<style>
    .report-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        margin-top: 20px;
    }
    .filter-row { display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap; }
    @media (max-width:768px) {
        .filter-row { flex-direction:column; align-items:stretch; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="report-card">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h3 class="mb-0"><b>Supplier Report</h3>

            <div class="d-flex gap-2">
                <a href="{{ $back_url ?? url('reports') }}" class="btn btn-default">Back</a>
                <a href="{{ route('reports.export.supplier', request()->query()) }}" class="btn btn-danger">Export PDF</a>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.supplier') }}" class="mb-3">
            <div class="filter-row">
                <div class="form-group">
                    <label for="from">From</label>
                    <input type="text" class="form-control datepicker" id="from" name="from" value="{{ old('from', $from ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="to">To</label>
                    <input type="text" class="form-control datepicker" id="to" name="to" value="{{ old('to', $to ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="period">Group / Period</label>
                    <select id="period" name="period" class="form-control">
                        <option value="daily"   {{ (isset($period) && $period=='daily') ? 'selected':'' }}>Daily</option>
                        <option value="weekly"  {{ (isset($period) && $period=='weekly') ? 'selected':'' }}>Weekly</option>
                        <option value="monthly" {{ (isset($period) && $period=='monthly') ? 'selected':'' }}>Monthly</option>
                        <option value="yearly"  {{ (isset($period) && $period=='yearly') ? 'selected':'' }}>Yearly</option>
                    </select>
                </div>

                <div class="form-group" style="align-self:flex-end;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Total Received Qty</th>
                        <th>Total Received Cost</th>
                        <th>PO Count</th>
                        <th>PO Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($metrics as $m)
                        <tr>
                            <td>{{ $m['supplier_name'] }}</td>
                            <td class="text-right">{{ $m['total_received_qty'] }}</td>
                            <td class="text-right">
                                @if(!is_null($m['total_received_cost'])) {{ number_format($m['total_received_cost'],2) }} @else - @endif
                            </td>
                            <td class="text-right">{{ $m['po_count'] }}</td>
                            <td class="text-right">
    @if(!is_null($m['total_received_cost'])) {{ number_format($m['total_received_cost'],2) }} @else - @endif
</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">No supplier data found for this period.</td></tr>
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
<script>
    $(function(){
        $('.datepicker').datepicker({ autoclose:true, format:'yyyy-mm-dd' });
    });
</script>
@endsection
