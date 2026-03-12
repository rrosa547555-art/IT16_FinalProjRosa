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

        .outgoing-card {
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.07);
    background: #fff;
    padding: 30px 20px 20px;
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

.outgoing-actions {
    display: flex;
    gap: 10px;
}

/* Buttons */
.btn-add {
    background: linear-gradient(90deg,#00c6ff,#0072ff);
    color:#fff;
    border:none;
    font-weight:600;
    border-radius:6px;
}
.btn-export {
    background: linear-gradient(90deg,#ff416c,#ff4b2b);
    color:#fff;
    border:none;
    font-weight:600;
    border-radius:6px;
}

/* Tables */
.dataTables_filter input {
    border-radius:6px;
    border:1px solid #d1d5db;
    padding:6px 12px;
    background:#f9fafb;
}
.table {
    border-radius:12px;
    overflow:hidden;
}
.table-striped>tbody>tr:nth-of-type(odd){
    background-color:#f6f8fa;
}
.table-hover tbody tr:hover{
    background-color:#eaf1fb;
}

/* ===== MANUAL STOCK OUT MODAL THEME ===== */
.manual-stockout-theme {
    background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
}

/* Validation */
.is-invalid {
    border-color:#e3342f !important;
}
.hidden {
    display:none;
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
    </style>
@endsection

@section('content')
    <div class="outgoing-card">
        {{-- Sales / Order List (existing) --}}
        <div class="outgoing-header">
            <h3 class="box-title">Stock Out (Sales)</h3>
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

        {{-- Manual Stock Out section --}}
        <div class="outgoing-header" style="margin-top:0;">
            <h3 class="box-title">Manual Stock Out (Damage / Transfer)</h3>
            <div class="outgoing-actions">
                <a onclick="addManualForm()" class="btn btn-add"><i class="fa fa-plus"></i> Add Manual Stock Out</a>
            </div>
        </div>

        <div class="box-body">
            <table id="manual-stockout-table" class="table table-bordered table-hover table-striped">
    <thead>
<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Supplier</th>          
    <th>Reason</th>
    <th>To Branch</th>
    <th>Qty</th>
    <th>Processed By</th>
    <th>Notes</th>
    <th>Date</th>
</tr>
</thead>

    <tbody></tbody>
</table>


        </div>
    </div>

    {{-- Modal used both for sale and manual, but manual hides sale-only fields --}}
    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content product-style-modal">

                <form id="form-item" method="post" class="form-horizontal" enctype="multipart/form-data" data-toggle="validator">
                    {{ csrf_field() }} {{ method_field('POST') }}

                    <div class="product-modal-header manual-stockout-theme">
    <div class="modal-icon">
        <i class="fa fa-arrow-circle-down"></i>
    </div>
    <div class="modal-title-text">Add Manual Stock Out</div>
    <div class="modal-subtitle">
        Damage, loss, or transfer of inventory
    </div>

    <button type="button" class="close" data-dismiss="modal">&times;</button>
</div>


                    <div class="product-modal-body">
                        <input type="hidden" id="id" name="id">
                        <input type="hidden" id="mode" name="mode" value="sale"> {{-- sale | manual --}}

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
    <!-- display supplier name (readonly). For manual/sale both will show the supplier of selected inventory row -->
    <input type="text" id="supplier_name" name="supplier_name" class="form-control" readonly placeholder="Supplier will be auto-filled when product selected">
</div>


                                {{-- Reason (limited: sale, damage, transfer) --}}
                                <div class="form-group">
                                    <label>Reason</label>
                                    <select id="reason" name="reason" class="form-control" required>
                                        <option value="Damage">Damage / Defect</option>
                                        <option value="transfer">Transfer to another branch</option>
                                    </select>
                                    <small class="text-muted">For manual stock out use Damage or Transfer.</small>
                                </div>

                                {{-- Transfer target (only shown for transfer reason) --}}
                                <div class="form-group hidden" id="transfer-to-group">
                                    <label>Transfer To (Branch)</label>
                                    <input type="text" id="to_branch" name="to_branch" class="form-control" placeholder="Enter Branch Name">
                                    <small class="text-muted">Enter target branch for transfers.</small>
                                </div>

                                {{-- SALE-ONLY fields: hidden when mode=manual --}}
                                <div class="sale-only">
                                    <div class="form-group">
                                        <label>Customer</label>
                                        <select name="customer_id" id="customer_id" class="form-control">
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
                                        <input type="number" step="0.01" id="amount_paid" name="amount_paid" class="form-control" min="0">
                                    </div>

                                    <div class="form-group">
                                        <label>Payment Type</label>
                                        <select id="payment_type" name="payment_type" class="form-control">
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
                                    <small id="stockHelp" class="text-muted">Requested quantity must not exceed stock (unless transfer handled externally).</small>
                                    <span class="help-block with-errors"></span>
                                </div>

                                <div class="form-group">
                                    <label>Date</label>
                                    <!-- resources/views/product_out/index.blade.php -->
    <input type="text" id="date" name="date" class="form-control non-editable-date" required readonly>
                                    <span class="help-block with-errors"></span>
                                </div>
                                <div class="form-group">
                                <label>Processed By</label>
                                    <input type="text"
                                        id="processed_by"
                                        name="processed_by"
                                        class="form-control"
                                        value="{{ optional(Auth::user())->role . ' - ' . optional(Auth::user())->email }}"
                                        readonly
                                        style="background:#e9ecef; cursor:not-allowed;">
                                </div>
                                <div class="form-group">
                                    <label>Notes / Description</label>
                                    <textarea id="notes" name="notes" class="form-control" rows="2" placeholder="Optional note for this stock-out"></textarea>
                                </div>
                            </div>
                            <div class="product-modal-footer">
    <button type="button" class="btn btn-default modal-btn" data-dismiss="modal">
        Cancel
    </button>
    <button type="submit" class="btn btn-success modal-btn">
        Submit
    </button>
</div>

                        </div>

                        

                    </form>
                </div>
            </div>
        </div>

    {{-- Archived manual modal --}}
    <div class="modal fade" id="archived-manual-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header"><h3 class="modal-title">Archived Manual Stock Outs</h3></div>
                <div class="modal-body">
                    <table id="archived-manual-table" class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Reason</th>
                            <th>To Branch</th>
                            <th>Qty</th>
                            <th>Processed By</th>
                            <th>Notes</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="view-sale-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h4 class="modal-title">Sale Details</h4>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body" id="sale-details-body">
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
    pageLength: 5,
    lengthMenu: [5, 10, 25, 50],
    columns: [
    { data: 'id' },
    {
        data: 'items_count',
        render: d => d + ' item(s)'
    },
    { data: 'supplier_name' },
    { data: 'customer_name' },
    { data: 'tax' },
    { data: 'total' },
    { data: 'amount_paid' },
    { data: 'change' },
    { data: 'payment_type' },
    { data: 'date' },
    { data: 'processed_by' },
    { data: 'action', orderable:false, searchable:false }
]


        });

        // Manual stock out table (new). Implement this API route server-side.
       var manualTable = $('#manual-stockout-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ url('api/manual-stock-outs') }}",
    pageLength: 5,                         // <- default rows per page
    lengthMenu: [5, 10, 25, 50],           // <- options in the "Show X entries" select
    columns: [
        { data: 'id', name: 'id' },
        { data: 'product_name', name: 'product_name' },
        { data: 'supplier_name', name: 'supplier_name' },
        { data: 'reason', name: 'reason' },
        { data: 'to_branch', name: 'to_branch' },
        { data: 'qty', name: 'qty' },
        { data: 'processed_by', name: 'processed_by' },
        { data: 'notes', name: 'notes' },
        { data: 'date', name: 'date' }
    ]
});


function viewSale(id) {
    $('#view-sale-modal').modal('show');
    $('#sale-details-body').html('Loading...');

    $.get('/productsOut/' + id, function(data) {
        let html = `
            <p><strong>Customer:</strong> ${data.customer?.name ?? '—'}</p>
            <p><strong>Date:</strong> ${data.date}</p>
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
                    <td>${d.inventory.name}</td>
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

        $('#sale-details-body').html(html);
    });
}


        // Archived manual table
        var archivedManualTable;
        function showArchivedManual() {
            $('#archived-manual-modal').modal('show');
            if (!archivedManualTable) {
                archivedManualTable = $('#archived-manual-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ url('api/manual-stock-outs/archived') }}",
    pageLength: 5,
    lengthMenu: [5, 10, 25, 50],
    columns: [
        { data: 'id', name: 'id' },
        { data: 'product_name', name: 'product_name' },
        { data: 'reason', name: 'reason' },
        { data: 'to_branch', name: 'to_branch' },
        { data: 'qty', name: 'qty' },
        { data: 'processed_by', name: 'processed_by' },
        { data: 'notes', name: 'notes' },
        { data: 'date', name: 'date' }
    ]
});

            } else {
                archivedManualTable.ajax.reload();
            }
        }

        // Initialize datepicker
        $(function(){
            $('#date').datepicker({ autoclose:true, format:'yyyy-mm-dd' });
        });

        // Mode helper: sale vs manual
        function setMode(mode) {
            $('#mode').val(mode);
            if (mode === 'manual') {
                $('.sale-only').hide();
                $('#customer_id').prop('required', false);
                $('#amount_paid').prop('required', false);
                $('#payment_type').prop('required', false);
            } else {
                $('.sale-only').show();
                $('#customer_id').prop('required', true);
                $('#amount_paid').prop('required', true);
                $('#payment_type').prop('required', true);
            }
        }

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

    // Set the date value in multiple ways
    try { $date.datepicker('update', today); } catch(e) {}
    try { $date.datepicker('setDate', today); } catch(e) {}
    $date.val(today);

    // Ensure readonly and disabled keyboard/mouse interactions
    $date.prop('readonly', true);

    // prevent keyboard entry, pasting, mouse-down focus, and programmatic focus attempts
    $date.off('.noedit').on('keydown.noedit paste.noedit input.noedit', function(e){ e.preventDefault(); return false; })
         .on('mousedown.noedit focus.noedit', function(e){ e.preventDefault(); this.blur(); return false; });

    // OPTIONAL: also visually indicate it's disabled (light gray background)
    $date.css({ 'background-color': '#e9ecef', 'cursor': 'not-allowed' });
}

// Replace addManualForm() with this (only affects manual path)
function addManualForm() {
    save_method = "add";
    $('input[name=_method]').val('POST');
    setMode('manual');
    $('#modal-form form')[0].reset();
    $('#transfer-to-group').addClass('hidden');
    $('.modal-title').text('Add Manual Stock Out');
    
    // default reason: match your select option value ('Damage' in template)
    $('#reason').val('Damage');

    // hide inventory rows that have no stock (data-stock attribute present on option)
    // always keep the placeholder option visible
    $('#product_id option').show();
    $('#product_id option').filter(function(){
        // parseInt on data('stock') handles undefined/empty safely
        return parseInt($(this).data('stock')) <= 0;
    }).hide();

    // clear any previously selected product so user must pick from available ones
    $('#product_id').val('');

    $('#supplier_id').val('');
$('#supplier_name').val('');


    // lock the date to today and prevent editing
    lockModalDateToToday();

    $('#modal-form').modal('show');
}

// Extra safety: when modal is shown ensure date is set/locked
$('#modal-form').on('shown.bs.modal', function () {
    var $d = $('#modal-form #date');
    if (!$d.val() || $d.val().trim() === '') {
        lockModalDateToToday();
    } else {
        // ensure locking is applied even if value pre-exists
        lockModalDateToToday();
    }
});



        // Optional: keep sale add form available
        function addForm() {
    save_method = "add";
    $('input[name=_method]').val('POST');
    setMode('sale');
    $('#modal-form form')[0].reset();
    $('#transfer-to-group').addClass('hidden');
    $('.modal-title').text('Add Outgoing Product (Sale)');
    $('#reason').val('sale');

    // show all products (undo manual filtering)
    $('#product_id option').show();
    $('#product_id').val('');

    $('#supplier_id').val('');
$('#supplier_name').val('');


    $('#modal-form').modal('show');
}

        // When reason changes:
        $(document).on('change', '#reason', function() {
            var r = $(this).val();
            if (r === 'transfer') {
                $('#transfer-to-group').removeClass('hidden');
            } else {
                $('#transfer-to-group').addClass('hidden');
                $('#to_branch').val('');
            }

            // For damage or transfer, ensure manual mode (sale remains sale)
            if (r === 'Damage' || r === 'Transfer') {
                setMode('manual');
            }
        });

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


        // recalc totals and change (only in sale mode, manual clears sale fields)
        function updatePriceAndTotals(){
            var mode = $('#mode').val();
            var $sel = $('#product_id option:selected');
            var price = parseFloat($sel.data('price')) || 0;
            var stock = parseInt($sel.data('stock')) || 0;
            var qty = parseInt($('#quantity').val()) || 0;
            var payment = parseFloat($('#amount_paid').val()) || 0;

            if (mode === 'sale') {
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
            } else {
                // manual mode: clear sale-only fields
                $('#price,#subtotal,#tax,#total,#change,#amount_paid,#payment_type,#customer_id').val('');
            }

            // simple stock validation - for manual transfers/damage you might still want to check, but not enforced here
            var reason = $('#reason').val();
            if (reason === 'sale' && qty > stock) {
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

        // Submit form (sale or manual)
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

                    if ($('#mode').val() === 'manual') {
                        // ensure sale-only numeric fields are zeroed to avoid DB problems
                        fd.set('price', 0);
                        fd.set('subtotal', 0);
                        fd.set('tax', 0);
                        fd.set('total', 0);
                        fd.set('amount_paid', 0);
                        fd.set('payment_type', '');
                        fd.set('customer_id', '');
                    } else {
                        fd.set('subtotal', rawNumber($('#subtotal').val()));
                        fd.set('tax', rawNumber($('#tax').val()));
                        fd.set('total', rawNumber($('#total').val()));
                        fd.set('price', rawNumber($('#price').val()));
                    }

                    // Ensure to_branch is present if transfer
                    if ($('#reason').val() !== 'transfer') {
                        fd.set('to_branch', fd.get('to_branch') || '');
                    }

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
                            // reload both tables
                            if (typeof table !== 'undefined') table.ajax.reload();
                            if (typeof manualTable !== 'undefined') manualTable.ajax.reload();
                            swal({ title: 'Success!', text: data.message, type: 'success', timer: '1500' });
                        },
                        error: function (xhr) {
    // Log everything to browser console
    console.error('AJAX Error:', xhr);
    console.log('Status:', xhr.status);
    console.log('Response Text:', xhr.responseText);

    let msg = 'Something went wrong';

    // Laravel validation errors (422)
    if (xhr.responseJSON) {
        if (xhr.responseJSON.errors) {
            msg = '';
            Object.values(xhr.responseJSON.errors).forEach(function (messages) {
                msg += messages.join('<br>') + '<br>';
            });
        } else if (xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
        }
    }

    swal({
        title: 'Error',
        html: msg,   // IMPORTANT: html so <br> works
        type: 'error'
    });
}

                    });

                    return false;
                }
            });
        });
    </script>
@endsection
