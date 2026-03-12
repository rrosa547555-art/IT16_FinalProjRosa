@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <style>
        body { background: #f4f6fa; }

        
/* ===== ARCHIVED SUPPLIERS MODAL FIX ===== */
#archived-modal .modal-dialog {
    max-width: 95%;
}

#archived-modal .modal-body {
    overflow-x: auto;
}

/* Keep actions readable */
#archived-suppliers-table th:last-child,
#archived-suppliers-table td:last-child {
    min-width: 130px;
    text-align: center;
    white-space: nowrap;
}

/* Address column: truncate instead of wrapping */
#archived-suppliers-table td:nth-child(3) {
    max-width: 320px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Improve table spacing */
#archived-suppliers-table th,
#archived-suppliers-table td {
    vertical-align: middle;
    font-size: 14px;
}

        
/* Card */
.suppliers-card {
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.07);
    background: #fff;
    padding: 30px 20px 20px;
    margin-top: 30px;
}

.suppliers-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.suppliers-header h3 {
    margin: 0;
    font-weight: 700;
    color: #2a2a2a;
}

.suppliers-actions {
    display: flex;
    gap: 10px;
}

/* Buttons */
.btn-add {
    background: linear-gradient(90deg, #00c6ff, #0072ff);
    color: #fff;
    border: none;
    font-weight: 600;
    border-radius: 6px;
}
.btn-export {
    background: linear-gradient(90deg, #ff416c, #ff4b2b);
    color: #fff;
    border: none;
    font-weight: 600;
    border-radius: 6px;
}

/* Table */
.dataTables_filter input {
    border-radius: 6px;
    border: 1px solid #d1d5db;
    padding: 6px 12px;
    background: #f9fafb;
}
.table {
    border-radius: 12px;
    overflow: hidden;
}

/* ===== SUPPLIER MODAL COLOR THEME ===== */
.supplier-theme {
    background: linear-gradient(90deg, #0072ff, #00c6ff);
}
        .suppliers-card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            background: #fff;
            padding: 30px 20px 20px 20px;
            margin-top: 30px;
        }
        .suppliers-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .suppliers-header h3 { margin: 0; font-weight: 700; color: #2a2a2a; }
        .suppliers-actions { display: flex; gap: 10px; }
        .btn-add {
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: #fff; border: none; font-weight: 600; border-radius: 6px;
        }
        .btn-export {
            background: linear-gradient(90deg, #ff416c 0%, #ff4b2b 100%);
            color: #fff; border: none; font-weight: 600; border-radius: 6px;
        }
        .dataTables_filter input {
            border-radius: 6px; border: 1px solid #d1d5db; padding: 6px 12px; background: #f9fafb;
        }
        .table { border-radius: 12px; overflow: hidden; background: #fff; }
        .table-striped > tbody > tr:nth-of-type(odd) { background-color: #f6f8fa; }
        .table-hover tbody tr:hover { background-color: #eaf1fb; }
        .modal-content { border-radius: 14px; }
        .modal-header { border-radius: 14px 14px 0 0; background: #0072ff; color: #fff; }
        .modal-title { font-weight: 600; }
        .help-block.with-errors { color: #d9534f; } /* validator error color */
    </style>
@endsection

@section('content')
    <div class="suppliers-card">
        <div class="suppliers-header">
            <h3 class="box-title">List of Suppliers</h3>
            <div class="suppliers-actions">
                <a onclick="addForm()" class="btn btn-add"><i class="fa fa-plus"></i> Add New Supplier</a>
                <a onclick="showArchived()" class="btn btn-archive"><i class="fa fa-archive"></i> Archived Suppliers</a>
                <a href="{{ route('exportPDF.suppliersAll') }}" class="btn btn-export"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
            </div>
        </div>
        <div class="box-body">
            <table id="sales-table" class="table table-bordered table-hover table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-xl">

            <div class="modal-content product-style-modal">

                <form id="modal-form-form" method="post" class="form-horizontal" data-toggle="validator" enctype="multipart/form-data">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="product-modal-header supplier-theme">
    <div class="modal-icon"><i class="fa fa-truck"></i></div>
    <div class="modal-title-text"></div>
    <div class="modal-subtitle">Enter the supplier details below</div>
</div>


                    <div class="product-modal-body">

                        <input type="hidden" id="id" name="id">

                        <div class="box-body">

                            <div class="form-group">
                                <label for="name">Name</label>
                                <input required type="text" class="form-control" id="name" name="name" placeholder="Supplier name">
                                <span class="help-block with-errors"></span>
                            </div>

                            <div class="form-group">
                                <label for="address">Address</label>
                                <input required type="text" class="form-control" id="address" name="address" placeholder="Supplier address">
                                <span class="help-block with-errors"></span>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input required type="email" class="form-control" id="email" name="email" placeholder="supplier@example.com">
                                <span class="help-block with-errors"></span>
                            </div>

                            <div class="form-group">
                                <label for="phone">Contact</label>
                                <input required type="text" class="form-control" id="phone" name="phone" placeholder="Phone or mobile">
                                <span class="help-block with-errors"></span>
                            </div>

                        </div>
                    </div>

                    <div class="product-modal-footer">
    <button class="btn btn-default modal-btn" data-dismiss="modal">Cancel</button>
    <button class="btn btn-success modal-btn">Save Supplier</button>
</div>


                </form>
            </div>
        </div>
    </div>

    <!-- Archived Suppliers Modal -->
    <div class="modal fade" id="archived-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Archived Suppliers</h3>
                </div>
                <div class="modal-body">
                    <table id="archived-suppliers-table" class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('bot')
<script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/validator/validator.min.js') }}"></script>

<script type="text/javascript">
    // ensure we target the form inside the modal
    var $modalForm = $('#modal-form form'); // selector must match your markup

    var table = $('#sales-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('api.suppliers') }}",
        columns: [
    {
        data: 'id',
        name: 'id',
        render: function (data, type, row) {
            return 'SUP' + String(data).padStart(3, '0');
        }
    },
    { data: 'name', name: 'name' },
    { data: 'address', name: 'address' },
    { data: 'email', name: 'email' },
    { data: 'phone', name: 'phone' },
    { data: 'action', name: 'action', orderable: false, searchable: false }
]

    });

    var archivedTable;
    function showArchived() {
    $('#archived-modal').modal('show');

    if (!archivedTable) {
        archivedTable = $('#archived-suppliers-table').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,      // ✅ IMPORTANT
            responsive: true,      // ✅ IMPORTANT
            ajax: "{{ url('api/archived-suppliers') }}",
            columns: [
                {
                    data: 'id',
                    render: function (data) {
                        return 'SUP' + String(data).padStart(3, '0');
                    }
                },
                { data: 'name' },
                {
                    data: 'address',
                    render: function (data) {
                        if (!data) return '';
                        return '<span title="'+ data +'">' + data + '</span>';
                    }
                },
                { data: 'email' },
                { data: 'phone' },
                { data: 'action', orderable: false, searchable: false }
            ]
        });
    } else {
        archivedTable.ajax.reload();
    }

    // ✅ Force width recalculation
    setTimeout(function () {
        archivedTable.columns.adjust().draw();
    }, 300);
}


    function addForm() {
        save_method = "add";
        $('input[name=_method]').val('POST');
        $('#modal-form').modal('show');
        $('#modal-form form')[0].reset();

        // set required attributes
        $('#name, #address, #email, #phone').attr('required', true);

        $('.modal-title').text('Add Suppliers');
        clearValidation();
    }

    function editForm(id) {
        save_method = 'edit';
        $('input[name=_method]').val('PATCH');
        $('#modal-form form')[0].reset();

        // ensure required attributes remain
        $('#name, #address, #email, #phone').attr('required', true);

        $.ajax({
            url: "{{ url('suppliers') }}" + '/' + id + "/edit",
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('#modal-form').modal('show');
                $('.modal-title').text('Edit Suppliers');

                $('#id').val(data.id || '');
                $('#name').val(data.name || '');
                $('#address').val(data.address || '');
                $('#email').val(data.email || '');
                $('#phone').val(data.phone || '');

                clearValidation();
            },
            error : function() {
                swal({ title: 'Oops...', text: 'No data found', type: 'error' });
            }
        });
    }

    function archiveData(id){
        var csrf_token = $('meta[name="csrf-token"]').attr('content');
        swal({
            title: 'Are you sure?',
            text: "This supplier will be archived!",
            type: 'warning',
            showCancelButton: true,
            cancelButtonColor: '#d33',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, archive it!'
        }).then(function () {
            $.ajax({
                url : "{{ url('suppliers') }}" + '/' + id,
                type : "POST",
                data : {'_method' : 'DELETE', '_token' : csrf_token},
                success : function(data) {
                    table.ajax.reload();
                    swal({ title: 'Success!', text: data.message, type: 'success', timer:1500 });
                },
                error : function (xhr) {
                    console.error(xhr);
                    swal({ title: 'Oops...', text: 'Something went wrong', type: 'error', timer:1500 });
                }
            });
        });
    }

    function unarchiveData(id) {
    var csrf_token = $('meta[name="csrf-token"]').attr('content');

    swal({
        title: 'Unarchive supplier?',
        text: "This supplier will be restored!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, unarchive it!'
    }).then(function () {
        $.ajax({
            url: "{{ url('suppliers/unarchive') }}/" + id,
            type: "POST",
            data: {
                _token: csrf_token
            },
            success: function (data) {
                archivedTable.ajax.reload();
                table.ajax.reload();
                swal({
                    title: 'Success!',
                    text: data.message,
                    type: 'success',
                    timer: 1500
                });
            },
            error: function (xhr) {
                console.error(xhr);
                swal({
                    title: 'Error',
                    text: 'Failed to unarchive supplier',
                    type: 'error'
                });
            }
        });
    });
}

    // clear inline validation messages and classes
    function clearValidation() {
        $('.form-group').removeClass('has-error');
        $('.help-block.with-errors').text('');
    }

    // display inline field errors (validation 422)
    function showFieldErrors(errors) {
        clearValidation();
        Object.keys(errors).forEach(function(field) {
            var selector = '#' + field;
            var msg = errors[field][0];
            // show inline
            var $field = $(selector);
            if ($field.length) {
                $field.closest('.form-group').addClass('has-error');
                $field.closest('.form-group').find('.help-block.with-errors').text(msg);
            }
        });
    }

    // bind validator + submit handler
    $(function(){
        // Make sure the selector actually matches an element; otherwise warn
        if ($('#modal-form form').length === 0) {
            console.warn('No modal form found with selector "#modal-form form". Please ensure your modal contains a <form> element.');
        }

        // bind validator (if plugin available) otherwise still handle submit
        if ($.fn.validator) {
            $('#modal-form form').validator();
        }

        $('#modal-form form').on('submit', function (e) {
            // If validator plugin is present and prevented default, respect it
            if (e.isDefaultPrevented && e.isDefaultPrevented()) {
                // validation plugin prevented submit; show a message
                // allow browser to display inline validation if native required attr missing
                return;
            }

            e.preventDefault(); // always prevent default to handle via AJAX

            // client-side safety: check required fields
            var missing = [];
            var nameVal = $('#name').val() ? $('#name').val().trim() : '';
            var addressVal = $('#address').val() ? $('#address').val().trim() : '';
            var emailVal = $('#email').val() ? $('#email').val().trim() : '';
            var phoneVal = $('#phone').val() ? $('#phone').val().trim() : '';

            if (nameVal === '') missing.push('Name');
            if (addressVal === '') missing.push('Address');
            if (emailVal === '') missing.push('Email');
            if (phoneVal === '') missing.push('Contact');

            if (missing.length > 0) {
                swal({ title: 'Missing fields', text: 'Please fill: ' + missing.join(', '), type: 'error' });
                return false;
            }

            var id = $('#id').val();
            var url = (save_method == 'add') ? "{{ url('suppliers') }}" : ("{{ url('suppliers') }}" + '/' + id);

            // clear previous errors
            clearValidation();

            $.ajax({
                url : url,
                type : "POST",
                data: new FormData($("#modal-form form")[0]),
                contentType: false,
                processData: false,
                success : function(data) {
                    $('#modal-form').modal('hide');
                    table.ajax.reload();
                    swal({ title: 'Success!', text: data.message || 'Saved', type: 'success', timer: 1500 });
                },
                error : function(xhr) {
                    console.error('AJAX error', xhr);
                    // Validation error from Laravel
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        showFieldErrors(xhr.responseJSON.errors);
                        // show first validation message in alert
                        var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        var firstMessage = xhr.responseJSON.errors[firstKey][0];
                        swal({ title: 'Validation Error', text: firstMessage, type: 'error' });
                        return;
                    }
                    // Other JSON error with message
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        swal({ title: 'Error', text: xhr.responseJSON.message, type: 'error' });
                        return;
                    }
                    // Fallback: show server response text (helpful during dev)
                    var text = xhr.responseText || 'Something went wrong';
                    // try to extract readable text
                    try {
                        var parsed = JSON.parse(text);
                        if (parsed.message) text = parsed.message;
                    } catch(err) { /* not json */ }
                    swal({ title: 'Error', text: text, type: 'error', timer: 3000 });
                }
            });

            return false;
        });
    });
</script>
@endsection
