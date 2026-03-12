@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <style>
        .report-card {
            background:#fff;
            padding:20px;
            border-radius:12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            margin-top:20px;
        }
    </style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="report-card">
        <h3><b>Reports</b></h3>
        <p>Choose the report type and options, then click Generate.</p>

        <form method="POST" action="{{ route('reports.generate') }}">
            @csrf
            <div class="row">
                <div class="col-md-3 form-group">
                    <label for="report_type">Report Type</label>
                    <select id="report_type" name="report_type" class="form-control" required>
                        <option value="inventory">Inventory Report</option>
                        <option value="sales">Sales Report</option>
                        <option value="supplier">Supplier Report</option>
                    </select>
                </div>

                <div class="col-md-3 form-group">
                    <label for="from">From</label>
                    <input type="text" class="form-control datepicker" id="from" name="from" value="{{ old('from', $from ?? '') }}" required>
                </div>

                <div class="col-md-3 form-group">
                    <label for="to">To</label>
                    <input type="text" class="form-control datepicker" id="to" name="to" value="{{ old('to', $to ?? '') }}" required>
                </div>

                <div class="col-md-3 form-group">
                    <label for="period">Group / Period</label>
                    <select id="period" name="period" class="form-control" required>
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>

            <div class="mt-2">
                <button class="btn btn-primary">Generate</button>
                <a href="{{ url()->previous() }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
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
