{{-- resources/views/product_out/index.blade.php --}}
@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <!-- daterange picker -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    <style>
        body { background: #f4f6fa; }

        table.dataTable th,
table.dataTable td {
    font-weight: 400 !important; /* normal */
}

        .text-right {
    text-align: right !important;
}

        .outgoing-card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            background: #fff;
            padding: 30px 20px 20px 20px;
            margin-top: 30px;
        }

        .outgoing-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .outgoing-header h3 {
            margin: 0;
            font-weight: 700;
            color: #2a2a2a;
        }
        .outgoing-actions { display:flex; gap:10px; }
        .btn-add { background: linear-gradient(90deg,#00c6ff 0%,#0072ff 100%); color:#fff; border:none; font-weight:600; border-radius:6px; padding:8px 12px; }
        .btn-export { background: linear-gradient(90deg,#ff416c 0%,#ff4b2b 100%); color:#fff; border:none; font-weight:600; border-radius:6px; padding:8px 12px; }
        .dataTables_filter input { border-radius:6px; border:1px solid #d1d5db; padding:6px 12px; background:#f9fafb; }
        .table { border-radius:12px; overflow:hidden; background:#fff; }
        .table-striped>tbody>tr:nth-of-type(odd){ background-color:#f6f8fa; }
        .table-hover tbody tr:hover{ background-color:#eaf1fb; }
        .modal-content { border-radius:14px; }
        .modal-header { border-radius:14px 14px 0 0; background:#0072ff; color:#fff; }
        .modal-title{ font-weight:600; }
        .is-invalid{ border-color:#e3342f !important; }
        .hidden{ display:none; }

        /* ===== CONSISTENT ALIGNMENT & SPACING (Sales Page) ===== */

/* Card body - no padding for DataTables to control spacing */
.outgoing-card .box-body {
    padding: 0;
}

/* DataTables wrapper full width */
.dataTables_wrapper {
    width: 100%;
    padding: 0 15px; /* Consistent horizontal padding */
}

/* Top controls (Show entries & Search) */
.dataTables_wrapper .dataTables_length {
    float: left;
    padding: 15px 0 10px 0;
}

.dataTables_wrapper .dataTables_filter {
    float: right;
    text-align: right;
    padding: 15px 0 10px 0;
}

/* Table itself */
.dataTables_wrapper .dataTable {
    width: 100% !important;
    margin: 0 !important;
}

/* Bottom controls (Info & Pagination) */
.dataTables_wrapper .dataTables_info {
    float: left;
    padding: 15px 0;
}

.dataTables_wrapper .dataTables_paginate {
    float: right;
    text-align: right;
    padding: 15px 0;
}

/* Header buttons alignment */
.outgoing-header {
    padding: 0 15px;
    margin-bottom: 0; /* Remove bottom margin, DataTables adds its own */
}

/* Remove default row margins from DataTables */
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

/* Separator line alignment */
.outgoing-card hr {
    margin: 26px 15px; /* Add horizontal margins to match other elements */
}
    </style>
@endsection

@section('content')
    <div class="outgoing-card">
        {{-- Sales / Order List (existing) --}}
        <div class="outgoing-header">
            <h3 class="box-title">Sales</h3>
            <div class="outgoing-actions">
                <a href="{{ route('exportPDF.productOutAll') }}" class="btn btn-export"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
            </div>
        </div>

        <div class="box-body">
            <table id="products-out-table" class="table table-bordered table-hover table-striped">
                <thead>
<tr>
    <th>ID</th>
    <th>Items</th>
    <th>Supplier</th>
    <th>Customer</th>
    <th>Tax</th>
    <th>Total</th>
    <th>Amount Paid</th>
    <th>Change</th>
    <th>Payment Type</th>
    <th>Date</th>
    <th>Processed By</th>
    <th>Action</th>
</tr>
</thead>



                <tbody></tbody>
            </table>
        </div>

        {{-- Separator --}}
        <hr style="margin: 26px 0;">
        {{-- Manual Stock Out section removed as requested --}}
    </div>

    {{-- Modal for sale (kept; simplified to sale-only) --}}
    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-item" method="post" class="form-horizontal" enctype="multipart/form-data" data-toggle="validator">
                    {{ csrf_field() }} {{ method_field('POST') }}

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Add Outgoing Product</h3>
                    </div>
        
                    <div class="modal-body">
                        <input type="hidden" id="id" name="id">

                        <div class="box-body">
                            <div class="form-group">
                                <label>Product (choose inventory row)</label>
                                <select name="product_id" id="product_id" class="form-control" required>
                                    <option value="">-- Choose Product (Inventory) --</option>
                                    @foreach($inventories as $inv)
                                        <option value="{{ $inv->id }}"
                                                data-price="{{ $inv->price }}"
                                                data-stock="{{ $inv->quantity }}"
                                                data-supplier-id="{{ optional($inv->supplier)->id }}"
                                                data-supplier="{{ optional($inv->supplier)->name }}">
                                            {{ $inv->name }} @if($inv->supplier) - {{ $inv->supplier->name }} @endif — ₱{{ number_format($inv->price,2) }} (stock: {{ $inv->quantity }})
                                        </option>
                                    @endforeach

                                </select>
                                <span class="help-block with-errors"></span>
                            </div>

                            <!-- hidden supplier_id to submit -->
                            <input type="hidden" id="supplier_id" name="supplier_id">

                            <div class="form-group">
                                <label>Supplier</label>
                                <!-- display supplier name (readonly). -->
                                <input type="text" id="supplier_name" name="supplier_name" class="form-control" readonly placeholder="Supplier will be auto-filled when product selected">
                            </div>

                            {{-- SALE fields --}}
                            <div>
                                <div class="form-group">
                                    <label>Customer</label>
                                    <select name="customer_id" id="customer_id" class="form-control" required>
                                        <option value="">-- Choose Customer --</option>
                                        @foreach($customers as $k => $v)
                                            <option value="{{ $k }}">{{ $v }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="text" id="price" name="price" class="form-control" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Subtotal</label>
                                    <input type="text" id="subtotal" name="subtotal" class="form-control" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Tax</label>
                                    <input type="text" id="tax" name="tax" class="form-control" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Total (with Tax)</label>
                                    <input type="text" id="total" name="total" class="form-control" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Amount Paid</label>
                                    <input type="number" step="0.01" id="amount_paid" name="amount_paid" class="form-control" min="0" required>
                                </div>

                                <div class="form-group">
                                    <label>Payment Type</label>
                                    <select id="payment_type" name="payment_type" class="form-control" required>
                                        <option value="">-- Select Payment Type --</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Card">Card</option>
                                        <option value="Transfer">Bank Transfer</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Change</label>
                                    <input type="text" id="change" name="change" class="form-control" readonly>
                                </div>
                            </div>

                            {{-- Common fields --}}
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" id="quantity" name="quantity" class="form-control" min="1" required>
                                <small id="stockHelp" class="text-muted">Requested quantity must not exceed stock.</small>
                                <span class="help-block with-errors"></span>
                            </div>

                            <div class="form-group">
                                <label>Date</label>
                                <input type="text" id="date" name="date" class="form-control non-editable-date" required readonly>
                                <span class="help-block with-errors"></span>
                            </div>

                            <div class="form-group">
                                <label>Notes / Description</label>
                                <textarea id="notes" name="notes" class="form-control" rows="2" placeholder="Optional note for this stock-out"></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <!-- Sale Details Modal (VIEW ONLY) -->
<div class="modal fade" id="money-sale-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Sale Details</h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body" id="money-sale-body">
                Loading...
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>




@endsection

@section('bot')
    <!-- DataTables -->
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }} "></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }} "></script>

    <!-- Date & utilities -->
    <script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>

    {{-- Validator --}}
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>

    <script>
        // client-side tax used only for sale preview (server must be authoritative)
        const TAX_RATE = 0.12;

        // Sales table (existing)
       var table = $('#products-out-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('api.productsOut') }}",
    pageLength: 10,
    lengthMenu: [10, 15, 25, 50],
    columns: [
        {
            data: 'id',
            className: 'text-right'
        },
        {
            data: 'items_count',
            className: 'text-right',
            render: d => d + ' item(s)'
        },
        { data: 'supplier_name' },
        { data: 'customer_name' },
        {
            data: 'tax',
            className: 'text-right'
        },
        {
            data: 'total',
            className: 'text-right'
        },
        {
            data: 'amount_paid',
            className: 'text-right'
        },
        {
            data: 'change',
            className: 'text-right'
        },
        { data: 'payment_type' },
        {
            data: 'date',
            className: 'text-right'
        },
        { data: 'processed_by' },
        { data: 'action', orderable:false, searchable:false }
    ]
});
         function viewSale(id) {
    $('#money-sale-modal').modal('show');
    $('#money-sale-body').html('Loading...');

    $.get('/money/sales/' + id, function(data) {
        let html = `
            <p><strong>Customer:</strong> ${data.customer?.name ?? '—'}</p>
            <p><strong>Date:</strong> ${data.date.split(' ')[0]}</p>
            <hr>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
        `;

        data.details.forEach(d => {
            html += `
                <tr>
                    <td>${d.inventory?.name ?? '—'}</td>
                    <td>₱${Number(d.price).toFixed(2)}</td>
                    <td>${d.quantity}</td>
                    <td>₱${(d.price * d.quantity).toFixed(2)}</td>
                </tr>
            `;
        });

        html += `
                </tbody>
            </table>
            <hr>
            <p><strong>Total:</strong> ₱${Number(data.total).toFixed(2)}</p>
            <p><strong>Paid:</strong> ₱${Number(data.amount_paid).toFixed(2)}</p>
            <p><strong>Change:</strong> ₱${Number(data.change).toFixed(2)}</p>
        `;

        $('#money-sale-body').html(html);
    });
}



        // Initialize datepicker
        $(function(){
            $('#date').datepicker({ autoclose:true, format:'yyyy-mm-dd' });
        });

        // helper: today's date YYYY-MM-DD
        function todayYMD() {
            if (typeof moment !== 'undefined') {
                try { return moment().format('YYYY-MM-DD'); } catch(e) {}
            }
            var d = new Date();
            return d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
        }

        // initialize datepicker once (keep existing options)
        $(function(){
            $('#modal-form #date').datepicker({ autoclose:true, format:'yyyy-mm-dd' })
                // prevent the picker from opening if the input is readonly
                .on('show', function(e){
                    if ($(this).prop('readonly')) {
                        e.preventDefault();
                        return false;
                    }
                });
        });

        // helper to set today's date and make the field non-editable
        function lockModalDateToToday() {
            var $date = $('#modal-form #date');
            var today = todayYMD();

            try { $date.datepicker('update', today); } catch(e) {}
            try { $date.datepicker('setDate', today); } catch(e) {}
            $date.val(today);

            $date.prop('readonly', true);

            $date.off('.noedit').on('keydown.noedit paste.noedit input.noedit', function(e){ e.preventDefault(); return false; })
                 .on('mousedown.noedit focus.noedit', function(e){ e.preventDefault(); this.blur(); return false; });

            $date.css({ 'background-color': '#e9ecef', 'cursor': 'not-allowed' });
        }

        // show add sale form
        function addForm() {
            save_method = "add";
            $('input[name=_method]').val('POST');
            $('#modal-form form')[0].reset();
            $('.modal-title').text('Add Outgoing Product (Sale)');

            // show all products
            $('#product_id option').show();
            $('#product_id').val('');

            $('#supplier_id').val('');
            $('#supplier_name').val('');

            // lock date to today
            lockModalDateToToday();

            $('#modal-form').modal('show');
        }

        // When product changed -> update price/stock for sale preview
        $(document).on('change', '#product_id', function(){
            updatePriceAndTotals();

            // Also set supplier fields
            var $opt = $('#product_id option:selected');
            var sid = $opt.data('supplier-id') || '';
            var sname = $opt.data('supplier') || '';

            // set hidden supplier_id and readonly supplier_name
            $('#supplier_id').val(sid);
            $('#supplier_name').val(sname);
        });

        // recalc totals and change
        function updatePriceAndTotals(){
            var $sel = $('#product_id option:selected');
            var price = parseFloat($sel.data('price')) || 0;
            var stock = parseInt($sel.data('stock')) || 0;
            var qty = parseInt($('#quantity').val()) || 0;
            var payment = parseFloat($('#amount_paid').val()) || 0;

            $('#price').val(price ? formatNumber(price) : '');
            var subtotal = price * qty;
            $('#subtotal').val(qty ? formatNumber(subtotal) : '');
            var tax = subtotal ? (subtotal * TAX_RATE) : 0;
            var grandTotal = subtotal + tax;
            $('#tax').val(subtotal ? formatNumber(tax) : '');
            $('#total').val(qty ? formatNumber(grandTotal) : '');
            if ($('#amount_paid').val() !== '') {
                var change = payment - grandTotal;
                $('#change').val(formatNumber(change));
            } else {
                $('#change').val('');
            }

            // simple stock validation
            if (qty > stock) {
                $('#quantity').addClass('is-invalid');
            } else {
                $('#quantity').removeClass('is-invalid');
            }
        }

        $(document).on('input', '#quantity, #amount_paid', updatePriceAndTotals);

        // small helper
        function formatNumber(n) {
            if (n === null || n === undefined || n === '') return '';
            return parseFloat(n).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        // Submit form (sale)
        $(function(){
            $('#form-item').validator().on('submit', function (e) {
                if (!e.isDefaultPrevented()){
                    var id = $('#id').val();
                    var url = (save_method == 'add') ? "{{ url('productsOut') }}" : "{{ url('productsOut') . '/' }}" + id;

                    function rawNumber(formatted) {
                        if (formatted === '' || formatted === null || formatted === undefined) return 0;
                        return parseFloat(String(formatted).replace(/,/g, '')) || 0;
                    }

                    var fd = new FormData($("#form-item")[0]);

                    // sale fields (ensure numbers are raw)
                    fd.set('subtotal', rawNumber($('#subtotal').val()));
                    fd.set('tax', rawNumber($('#tax').val()));
                    fd.set('total', rawNumber($('#total').val()));
                    fd.set('price', rawNumber($('#price').val()));

                    // ensure supplier id is set (or empty string) before sending
                    fd.set('supplier_id', $('#supplier_id').val() || '');

                    $.ajax({
                        url : url,
                        type : "POST",
                        data: fd,
                        contentType: false,
                        processData: false,
                        success : function(data) {
                            $('#modal-form').modal('hide');
                            // reload sales table
                            if (typeof table !== 'undefined') table.ajax.reload();
                            swal({ title: 'Success!', text: data.message, type: 'success', timer: '1500' });
                        },
                        error : function(xhr){
                            var msg = 'Something went wrong!';
                            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                            swal({ title: 'Error', text: msg, type: 'error' });
                        }
                    });

                    return false;
                }
            });
        });

    </script>
@endsection
