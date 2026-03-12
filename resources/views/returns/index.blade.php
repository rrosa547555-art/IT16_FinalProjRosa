@extends('layouts.master')

@section('top')
<link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">

<style>
body { background:#f4f6fa; }

/* Neutral eligibility box (no colors) */
.eligibility-box {
    border: 1px solid #d1d5db;   /* light gray */
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 14px;
    color: #374151;              /* dark gray text */
    background: #fff;
}

/* Remove bootstrap alert colors if still applied */
#eligibility-holder .alert {
    background: #fff !important;
    border: 1px solid #d1d5db !important;
    color: #374151 !important;
}

/* Remove bold text from DataTables */
table.dataTable th,
table.dataTable td {
    font-weight: 400 !important; /* normal */
}

/* Also ensure header text is not bold */
table thead th {
    font-weight: 400 !important;
}


.text-right {
    text-align: right !important;
}

/* Allow modal content to scroll instead of overlapping */
#modal-return .modal-dialog {
    max-width: 520px; /* nicer width */
}

#modal-return .modal-body {
    max-height: calc(100vh - 220px);
    overflow-y: auto;
}

/* Prevent select dropdown from breaking layout */
#modal-return select.form-control {
    position: relative;
    z-index: 1;
}


.form-control-lg {
    height: 54px;
    font-size: 16px;
    padding: 12px 16px;
    border-radius: 12px;
}

/* Better dropdown readability */
#product_out_id option {
    white-space: normal;
    line-height: 1.4;
    padding: 6px 10px;
}

/* Card */
.outgoing-card {
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.07);
    background: #fff;
    padding: 30px 20px;
    margin-top: 30px;
}
.outgoing-card > div:last-child,
.outgoing-card > table {
    margin: 0;
    padding: 0;
}

.dataTables_wrapper {
    width: 100%;
    padding: 0 15px;
}
.dataTables_wrapper .dataTables_length {
    float: left;
    padding: 15px 0 10px 0;
}

.dataTables_wrapper .dataTables_filter {
    float: right;
    text-align: right;
    padding: 15px 0 10px 0;
}

.dataTables_wrapper .dataTable {
    width: 100% !important;
    margin: 0 !important;
}
.dataTables_wrapper .dataTables_info {
    float: left;
    padding: 15px 0;
}
.dataTables_wrapper .dataTables_paginate {
    float: right;
    text-align: right;
    padding: 15px 0;
}
/* Header */
.outgoing-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:18px;
}
/* Remove default row margins */
.dataTables_wrapper .row {
    margin: 0;
}

.dataTables_wrapper .row > div {
    padding: 0;
}

/* Clearfix */
.dataTables_wrapper::after {
    content: "";
    display: table;
    clear: both;
}

.btn-add{
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    color:#fff;
    border:none;
    border-radius:8px;
    padding:8px 14px;
}

.btn-export{
    background:linear-gradient(90deg,#ff416c,#ff4b2b);
    color:#fff;
    border:none;
    border-radius:8px;
    padding:8px 14px;
}

/* Modal */
#modal-return .modal-content{
    border-radius:16px;
    border:none;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
}

#modal-return .modal-header{
    background:linear-gradient(90deg,#4f46e5,#3b82f6);
    color:#fff;
    border-radius:16px 16px 0 0;
    padding:18px 24px;
}

#modal-return .modal-title{
    font-weight:600;
}

#modal-return .modal-body{
    padding:24px;
}

#modal-return .form-group label{
    font-weight:600;
    color:#374151;
}

#modal-return .form-control{
    border-radius:8px;
    padding:10px 12px;
}

#modal-return .modal-footer{
    padding:16px 24px;
    border-top:none;
}

#modal-return .btn-success{
    background:linear-gradient(90deg,#22c55e,#16a34a);
    border:none;
    border-radius:8px;
    padding:8px 18px;
}

#modal-return .btn-danger{
    border-radius:8px;
}

/* Info box */
.badge-info-box{
    background:#f1f5f9;
    border-radius:10px;
    padding:10px 14px;
    font-size:13px;
    color:#334155;
    margin-top:6px;
}

.alert{
    border-radius:10px;
}


</style>
@endsection

@section('content')
<div class="outgoing-card">
    <div class="outgoing-header">
        <h3><b>Customer Returns</b></h3>
        <div>
            <a onclick="addReturnForm()" class="btn btn-add">
                <i class="fa fa-plus"></i> Add Return
            </a>
            <a href="{{ route('exportPDF.returnsAll') ?? '#' }}" class="btn btn-export">
                <i class="fa fa-file-pdf-o"></i> Export PDF
            </a>
        </div>
    </div>

    <table id="returns-table" class="table table-bordered table-hover table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Return Type</th>
            <th>Customer</th>
            <th>Reason</th>
            <th>Qty</th>
            <th>Processed By</th>
            <th>Notes</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

{{-- MODAL --}}
<div class="modal fade" id="modal-return" tabindex="-1" data-backdrop="static">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<form id="form-return" method="post">
{{ csrf_field() }}

<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h3 class="modal-title">Customer Return</h3>
</div>

<div class="modal-body">
    <input type="hidden" name="product_id" id="return_product_id">

    {{-- Customer --}}
    <div class="form-group">
    <label>Customer</label>
    <select name="customer_id"
            id="return_customer_id"
            class="form-control form-control-lg"
            required>
        <option value="">-- Choose Customer --</option>
        @foreach($customers as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
        @endforeach
    </select>
</div>


    {{-- Sale --}}
    <div class="form-group">
    <label>Sale Information</label>
    <select name="product_out_id"
        id="product_out_id"
        class="form-control form-control-lg"
        size="5"
        required>
    <option value=""></option>
</select>

    <div id="qty-help" class="badge-info-box">
        Select a sale to view return eligibility
    </div>
</div>


    <div id="eligibility-holder"></div>

    <hr>

    {{-- Qty + Date --}}
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Quantity</label>
                <input type="number"
       name="quantity"
       id="return_quantity"
       min="1"
       class="form-control text-right"
       required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Date</label>
                <input type="text"
       name="date"
       id="return_date"
       class="form-control text-right"
       readonly>
            </div>
        </div>
    </div>

    {{-- Reason --}}
    <div class="form-group">
        <label>Reason</label>
        <input type="text" name="reason" class="form-control" placeholder="Reason.">
    </div>

    {{-- Processed --}}
    <div class="form-group">
        <label>Processed By</label>
        <input type="text" class="form-control" readonly
        value="{{ optional(Auth::user())->name . ' - ' . optional(Auth::user())->email }}">
    </div>

    {{-- Notes --}}
    <div class="form-group">
        <label>Notes</label>
        <textarea name="notes" class="form-control" rows="2"></textarea>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancel</button>
    <button type="submit" class="btn btn-success">Submit Return</button>
</div>

</form>
</div>
</div>
</div>
@endsection

@section('bot')
<script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

<script>
var returnsTable = $('#returns-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ url('api/returns') }}",
    order: [[0,'desc']],
    columns: [
        { data: 'id' },
        { data: 'product_name' },
        { data: 'return_type' },
        { data: 'party_name' },
        { data: 'reason' },
        {
            data: 'quantity',
            className: 'text-right'
        },
        { data: 'processed_by' },
        { data: 'notes' },
        {
            data: 'date',
            className: 'text-right'
        }
    ]
});


// today date
function todayYMD(){
    let d=new Date();
    return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
}

function addReturnForm(){
    $('#form-return')[0].reset();
    $('#product_out_id').html('<option value="">-- Choose sale --</option>');
    $('#eligibility-holder').html('');
    $('#qty-help').text('Select a sale to view return eligibility');
    $('#return_date').val(todayYMD());
    $('#form-return button[type=submit]').prop('disabled',false);
    $('#modal-return').modal('show');
}

// load customer sales
$('#return_customer_id').change(function(){
    let id=$(this).val();
    let $sel=$('#product_out_id');
    $sel.html('<option value="">-- Choose sale --</option>');
    if(!id) return;

    $.get('/customers/'+id+'/products',function(rows){
        rows.forEach(function(s){
            let label =
    '#'+s.product_out_id+' — '+s.product_name+' — '+s.date+
    ' (sold:'+s.sold_qty+
    ', returned:'+s.returned_qty+
    ', remaining:'+s.remaining_qty+
    ', days left:'+s.days_left+')';


            $('<option>')
                .val(s.product_out_id)
                .attr('data-product-id',s.product_id)
                .attr('data-sold', s.sold_qty)
.attr('data-remaining', s.remaining_qty)

                .attr('data-days-left',s.days_left)
                .text(label)
                .appendTo($sel);
        });
    });
});

// sale selected
$('#product_out_id').change(function(){
    let o=$(this).find(':selected');
    if(!o.val()) return;

    let sold=o.data('sold');
    let days=o.data('days-left');
    $('#return_product_id').val(o.data('product-id'));

    $('#qty-help').text('Sold: '+sold+' | Days left: '+days);

    if(days <= 0){
    $('#eligibility-holder').html(
        '<div class="eligibility-box">' +
            '<strong>Not Eligible</strong><br>' +
            'Return period expired' +
        '</div>'
    );
    $('#form-return button[type=submit]').prop('disabled', true);
}else{
    $('#eligibility-holder').html(
        '<div class="eligibility-box">' +
            '<strong>Eligible</strong><br>' +
            'You may proceed' +
        '</div>'
    );
    $('#form-return button[type=submit]').prop('disabled', false);
}

});

// submit
$('#form-return').submit(function(e){
    e.preventDefault();
    let fd=new FormData(this);
    $.ajax({
        url:"{{ url('returns') }}",
        method:"POST",
        data:fd,
        processData:false,
        contentType:false,
        success:function(res){
            $('#modal-return').modal('hide');
            returnsTable.ajax.reload();
            swal("Success",res.message,"success");
        },
        error:function(xhr){
            swal("Error",xhr.responseJSON?.message || "Validation error","error");
            $('#form-return button[type=submit]').prop('disabled',false);
        }
    });
});
</script>
@endsection
