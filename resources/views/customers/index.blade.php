@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    @include('sweet::alert')
    <style>
        body { background: #f4f6fa; }

        table.dataTable th,
table.dataTable td {
    font-weight: 400 !important; /* normal */
}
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

        
        /* FIX: prevent action column from being cut in archived customers */
#archived-modal .modal-body {
    overflow-x: auto !important;
}

#archived-customers-table {
    width: 100% !important;
}
#archived-customers-table th:last-child,
#archived-customers-table td:last-child {
    min-width: 140px;
    text-align: center;
    white-space: nowrap;
}
.btn-unarchive {
    background: linear-gradient(90deg, #16a34a, #22c55e);
    color: #fff !important;
    border: none;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
}


        .customers-card {
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.07);
    background: #fff;
    padding: 30px 20px 20px;
    margin-top: 30px;
}

.customers-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.customers-header h3 {
    margin: 0;
    font-weight: 700;
    color: #2a2a2a;
}

.customers-actions {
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

/* Tables */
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
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #f6f8fa;
}
.table-hover tbody tr:hover {
    background-color: #eaf1fb;
}

/* ===============================
   CUSTOMER MODAL (PRODUCT STYLE)
   =============================== */

/* Theme color ONLY for customers */
.customer-theme {
    background: linear-gradient(90deg, #0072ff, #00c6ff);
}

/* Validation */
.has-error .form-control {
    border-color: #e3342f;
}
.help-block.with-errors {
    color: #e3342f;
    font-size: 0.95rem;
    margin-top: 6px;
}
        .customers-card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            background: #fff;
            padding: 30px 20px 20px 20px;
            margin-top: 30px;
        }
        .customers-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .customers-header h3 {
            margin: 0;
            font-weight: 700;
            color: #2a2a2a;
        }
        .customers-actions {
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
        .modal-content {
            border-radius: 14px;
        }
        .modal-header {
            border-radius: 14px 14px 0 0;
            background: #00b09b;
            color: #fff;
        }
        .modal-title {
            font-weight: 600;
        }
        .has-error .form-control { border-color: #a94442; }
        .help-block.with-errors { color: #a94442; margin-top:6px; }

        /* DataTables wrapper alignment fixes */
.customers-card .box-body {
    padding: 0 15px; /* Add horizontal padding */
}

.dataTables_wrapper {
    width: 100%;
}

.dataTables_wrapper .dataTables_length {
    float: left;
    padding: 10px 0;
}

.dataTables_wrapper .dataTables_filter {
    float: right;
    text-align: right;
    padding: 10px 0;
}

.dataTables_wrapper .dataTable {
    width: 100% !important;
    margin-top: 10px !important;
}

.dataTables_wrapper .dataTables_info {
    float: left;
    padding-top: 10px;
}

.dataTables_wrapper .dataTables_paginate {
    float: right;
    text-align: right;
    padding-top: 10px;
}

.customers-header {
    padding: 0 15px; /* Add to existing styles */
}
        
    </style>
@endsection

@section('content')
    <div class="customers-card">
        <div class="customers-header">
            <h3 class="box-title">List of Customers</h3>
            <div class="customers-actions">
                <a onclick="addForm()" class="btn btn-add"><i class="fa fa-plus"></i> Add New Customer</a>
                <a onclick="showArchived()" class="btn btn-archive"><i class="fa fa-archive"></i> Archived Customers</a>
                <a href="{{ route('exportPDF.customersAll') }}" class="btn btn-export"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
            </div>
        </div>
        <div class="box-body">
            <table id="customer-table" class="table table-bordered table-hover table-striped">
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

    <!-- Import form partial (if you have it) -->
    @includeIf('customers.form_import')

    <!-- Add / Edit Modal Form -->
    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content product-style-modal">


          <form method="POST" enctype="multipart/form-data" data-toggle="validator">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" id="id" name="id" value="">

            <div class="product-modal-header customer-theme">
    <div class="modal-icon">
        <i class="fa fa-user"></i>
    </div>

    <div class="modal-title-text">Customer</div>
    <div class="modal-subtitle">
        Enter customer information below
    </div>

    <button type="button" class="close" data-dismiss="modal">&times;</button>
</div>


            <div class="product-modal-body">
              <div class="form-group">
                <label for="name">Name <span class="text-danger">*</span></label>
                <input id="name" name="name" class="form-control" required maxlength="255" />
                <div class="help-block with-errors"></div>
              </div>

              <div class="form-group">
                <label for="address">Address <span class="text-danger">*</span></label>
                <input id="address" name="address" class="form-control" required maxlength="500" />
                <div class="help-block with-errors"></div>
              </div>

              <div class="form-group">
                <label for="email">Email <span class="text-danger">*</span></label>
                <input id="email" name="email" type="email" class="form-control" required maxlength="191" />
                <div class="help-block with-errors"></div>
              </div>

              <div class="form-group">
                <label for="phone">Contact (phone) <span class="text-danger">*</span></label>
                <input id="phone" name="phone" type="tel" class="form-control" required maxlength="30"
                       pattern="^[0-9+\-\s\(\)]{6,30}$"
                       title="Enter a valid phone number (digits, spaces, +, -, parentheses allowed)" />
                <div class="help-block with-errors"></div>
              </div>
            </div>

            <div class="product-modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>

          </form>
        </div>
      </div>
    </div>

    <!-- Archived Customers Modal -->
    <div class="modal fade" id="archived-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content product-style-modal">
                <div class="product-modal-header customer-theme">
    <div class="modal-icon">
        <i class="fa fa-archive"></i>
    </div>
    <div class="modal-title-text">Archived Customers</div>
</div>
                <div class="modal-body">
                    <table id="archived-customers-table" class="table table-bordered table-hover table-striped">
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

    <!-- DataTables -->
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

    <!-- Validator -->
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>

    <script type="text/javascript">
        var table = $('#customer-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('api.customers') }}",
    columns: [
        {
            data: 'id',
            name: 'id',
            className: 'text-right'
        },
        { data: 'name', name: 'name' },
        { data: 'address', name: 'address' },
        { data: 'email', name: 'email' },
        {
            data: 'phone',
            name: 'phone',
            className: 'text-right'
        },
        {
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
        }
    ]
});


        var archivedTable;
        function showArchived() {
            $('#archived-modal').modal('show');
            if (!archivedTable) {
                archivedTable = $('#archived-customers-table').DataTable({
                    processing: true,
                    serverSide: true,
                    destroy: true,
                    ajax: "{{ url('api/archived-customers') }}",
                    columns: [
                        {data: 'id', name: 'id'},
                        {data: 'name', name: 'name'},
                        {data: 'address', name: 'address'},
                        {data: 'email', name: 'email'},
                        {data: 'phone', name: 'phone'},
                        {data: 'action', name: 'action', orderable: false, searchable: false}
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

        function archiveData(id){
            var csrf_token = $('meta[name="csrf-token"]').attr('content');
            swal({
                title: 'Are you sure?',
                text: "This customer will be archived!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, archive it!'
            }).then(function () {
                $.ajax({
                    url : "{{ url('customers') }}" + '/' + id,
                    type : "POST",
                    data : {'_method' : 'DELETE', '_token' : csrf_token},
                    success : function(data) {
                        table.ajax.reload();
                        swal({
                            title: 'Success!',
                            text: data.message,
                            type: 'success',
                            timer: '1500'
                        })
                    },
                    error : function () {
                        swal({
                            title: 'Oops...',
                            text: 'Something went wrong!',
                            type: 'error',
                            timer: '1500'
                        })
                    }
                });
            });
        }

        function unarchiveData(id){
            var csrf_token = $('meta[name="csrf-token"]').attr('content');
            swal({
                title: 'Are you sure?',
                text: "This customer will be restored!",
                type: 'info',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, unarchive it!'
            }).then(function () {
                $.ajax({
                    url : "{{ url('customers/unarchive') }}/" + id,
                    type : "POST",
                    data : {'_token' : csrf_token},
                    success : function(data) {
                        archivedTable.ajax.reload();
                        table.ajax.reload();
                        swal({
                            title: 'Success!',
                            text: data.message,
                            type: 'success',
                            timer: '1500'
                        })
                    },
                    error : function () {
                        swal({
                            title: 'Oops...',
                            text: 'Something went wrong!',
                            type: 'error',
                            timer: '1500'
                        })
                    }
                });
            });
        }

        var save_method = 'add';

        // clear inline errors helper
        function clearFormErrors() {
            $('#modal-form .help-block.with-errors').html('');
            $('#modal-form .has-error').removeClass('has-error');
        }

        function addForm() {
            save_method = "add";
            $('input[name=_method]').val('POST');
            $('#modal-form form')[0].reset();
            clearFormErrors();
            $('#id').val('');
            $('#modal-form').modal('show');
            $('.modal-title').text('Add Customer');
        }

        function editForm(id) {
            save_method = 'edit';
            $('input[name=_method]').val('PATCH');
            $('#modal-form form')[0].reset();
            clearFormErrors();
            $.ajax({
                url: "{{ url('customers') }}" + '/' + id + "/edit",
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('#modal-form').modal('show');
                    $('.modal-title').text('Edit Customer');

                    $('#id').val(data.id);
                    $('#name').val(data.name);
                    $('#address').val(data.address);
                    $('#email').val(data.email);
                    $('#phone').val(data.phone);
                },
                error : function() {
                    alert("No data found");
                }
            });
        }

        function deleteData(id){
            var csrf_token = $('meta[name="csrf-token"]').attr('content');
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then(function () {
                $.ajax({
                    url : "{{ url('customers') }}" + '/' + id,
                    type : "POST",
                    data : {'_method' : 'DELETE', '_token' : csrf_token},
                    success : function(data) {
                        table.ajax.reload();
                        swal({
                            title: 'Success!',
                            text: data.message,
                            type: 'success',
                            timer: '1500'
                        })
                    },
                    error : function(xhr) {
                        var message = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong!';
                        swal({
                            title: 'Oops...',
                            text: message,
                            type: 'error',
                            timer: '1500'
                        })
                    }
                });
            });
        }

        $(function(){
            $('#modal-form form').validator().on('submit', function (e) {
                if (!e.isDefaultPrevented()){
                    var id = $('#id').val();
                    if (save_method == 'add') url = "{{ url('customers') }}";
                    else url = "{{ url('customers') . '/' }}" + id;

                    $.ajax({
                        url : url,
                        type : "POST",
                        data: new FormData($("#modal-form form")[0]),
                        contentType: false,
                        processData: false,
                        success : function(data) {
                            $('#modal-form').modal('hide');
                            table.ajax.reload();
                            swal({
                                title: 'Success!',
                                text: data.message,
                                type: 'success',
                                timer: '1500'
                            })
                        },
                        error : function(xhr){
                            // clear old errors
                            clearFormErrors();

                            if (xhr.status === 422) {
                                // validation error from Laravel
                                var errors = xhr.responseJSON.errors;
                                var summary = [];

                                $.each(errors, function(field, msgs){
                                    summary.push(msgs.join(', '));
                                    // show inline under the input if exists
                                    var $input = $('#'+field);
                                    if ($input.length) {
                                        $input.closest('.form-group').addClass('has-error');
                                        $input.closest('.form-group').find('.help-block.with-errors').html(msgs.join('<br>'));
                                    }
                                });

                                swal({
                                    title: 'Validation error',
                                    text: summary.join(' | '),
                                    type: 'error'
                                });
                            } else {
                                // other server error
                                var message = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Something went wrong!';
                                swal({
                                    title: 'Oops...',
                                    text: message,
                                    type: 'error',
                                    timer: '2000'
                                });
                            }
                        }
                    });
                    return false;
                }
            });
        });
    </script>

@endsection
