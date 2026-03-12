@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <style>
        body { background: #f4f6fa; }

        table.dataTable th,
table.dataTable td {
    font-weight: 400 !important; /* normal */
}
        .inventory-card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            background: #fff;
            padding: 30px 20px 20px 20px;
            margin-top: 30px;
        }
        .inventory-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .inventory-header h3 {
            margin: 0;
            font-weight: 700;
            color: #2a2a2a;
        }
        .dataTables_filter input {
            border-radius: 6px;
            border: 1px solid #d1d5db;
            padding: 6px 12px;
            background: #f9fafb;
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }
        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #f6f8fa;
        }
        .table-hover tbody tr:hover {
            background-color: #eaf1fb;
        }
    </style>
@endsection

@section('content')
    <div class="inventory-card">
        <div class="inventory-header">
            <h3 class="box-title">Inventory</h3>
        </div>

        <div class="box-body">
            <table id="inventory-table" class="table table-bordered table-hover table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Supplier</th>
                    <th>Image</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Selling Price</th>
                    <th>Category</th>   
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@section('bot')
    <!-- DataTables -->
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }} "></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }} "></script>

    <script type="text/javascript">
        var table = $('#inventory-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('api.inventory') }}",
    columns: [
        {data: 'id', name: 'id'},
        { data: 'name', name: 'name' },
        { data: 'supplier_name', name: 'supplier_name' },
        { data: 'show_photo', name: 'show_photo' },
        {
            data: 'price',
            name: 'price',
            className: 'text-right'
        },
        {
            data: 'quantity',
            name: 'quantity',
            className: 'text-right'
        },
        {
            data: 'selling_price',
            name: 'selling_price',
            className: 'text-right'
        },
        { data: 'category_name', name: 'category_name' }
    ]
});



    </script>
@endsection
