@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">

    <style>
        body { background: #f4f6fa; }

        .purchase-card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            background: #fff;
            padding: 30px 20px 20px 20px;
            margin-top: 30px;
        }

        .purchase-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .purchase-header h3 {
            margin: 0;
            font-weight: 700;
            color: #2a2a2a;
        }

        .purchase-actions {
            display: flex;
            gap: 10px;
        }

        .btn-add {
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 6px;
        }

        .btn-export {
            background: linear-gradient(90deg, #ff416c 0%, #ff4b2b 100%);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 6px;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }
    </style>
@endsection

@section('content')

<div class="modal fade" id="productInModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h4 class="modal-title">Stock In Details</h4>
      </div>
      <div class="modal-body" id="productInDetails"></div>
      <div class="modal-footer">
        <button class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="purchase-card">
    <div class="purchase-header">
        <h3>Stock In</h3>

        <div class="purchase-actions">
            <a href="{{ route('productsIn.create') }}" class="btn btn-add">
                <i class="fa fa-plus"></i> Stock In
            </a>

            <a href="{{ route('exportPDF.productInAll') }}" class="btn btn-export">
                <i class="fa fa-file-pdf-o"></i> Export PDF
            </a>
        </div>
    </div>

    <div class="box-body">
        <table id="products-in-table" class="table table-bordered table-hover table-striped">
            <thead>
<tr>
    <th>ID</th>
    <th>Items</th>
    <th>Supplier</th>
    <th>Total Qty</th>
    <th>Processed By</th>
    <th>Date</th>
    <th>Action</th>
</tr>
</thead>

            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@section('bot')
<script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

<script>
$(function () {

    // ✅ INIT DATATABLE ONCE
    var table = $('#products-in-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('api.productsIn') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'items', orderable: false },
            { data: 'supplier_name', orderable: false },
            { data: 'total_qty', orderable: false },
            { data: 'processed_by' },
            { data: 'date' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    // ✅ VIEW MODAL
    $(document).on('click', '.view', function () {
        let id = $(this).data('id');

        $('#productInDetails').load(
            "{{ route('productIn.details', ':id') }}".replace(':id', id),
            function () {
                $('#productInModal').modal('show');
            }
        );
    });

    // ✅ OPTIONAL: remove archive buttons if any
    $('#products-in-table').on('draw.dt', function () {
        $(this).find('a, button').filter(function () {
            return ($(this).text() || '').toLowerCase().includes('archive');
        }).remove();
    });

});
</script>
@endsection

