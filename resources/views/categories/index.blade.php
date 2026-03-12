@extends('layouts.master')

@section('top')
<link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">

<style>
/* =====================================================
   GLOBAL
   ===================================================== */
body {
    background: #f4f6fa;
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


/* =====================================================
   CATEGORY PAGE CARD
   ===================================================== */
.categories-card {
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.07);
    background: #fff;
    padding: 30px 20px 20px;
    margin-top: 30px;
}

.categories-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.categories-header h3 {
    margin: 0;
    font-weight: 700;
    color: #2a2a2a;
}

.categories-actions {
    display: flex;
    gap: 10px;
}

/* =====================================================
   BUTTONS
   ===================================================== */
.btn-add {
    background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
    color: #fff;
    border: none;
    font-weight: 600;
    border-radius: 6px;
}

.btn-archive {
    background: linear-gradient(90deg, #757f9a 0%, #d7dde8 100%);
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

/* =====================================================
   DATATABLES
   ===================================================== */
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

/* =====================================================
   MODAL CENTERING (BOOTSTRAP 3 SAFE)
   ===================================================== */
.modal {
    text-align: center;
}

.modal:before {
    content: '';
    display: inline-block;
    height: 100%;
    vertical-align: middle;
}

.modal-dialog {
    display: inline-block;
    vertical-align: middle;
    text-align: left;
    width: 100%;
    max-width: 480px;
}

/* =====================================================
   PRODUCT-STYLE MODAL (USED BY CATEGORY & PRODUCT)
   ===================================================== */
.product-style-modal {
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(0,0,0,0.18);
    animation: fadeInModal 0.35s ease;
}

/* Header */
.product-modal-header {
    background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
    color: #fff;
    text-align: center;
    padding: 28px 20px 22px;
    position: relative;
}

.product-modal-header .close {
    position: absolute;
    right: 16px;
    top: 14px;
    color: #fff;
    opacity: 0.9;
}

/* Icon */
.modal-icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 10px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

/* Title */
.modal-title-text {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 4px;
}

.modal-subtitle {
    font-size: 13px;
    opacity: 0.9;
}

/* Body */
.product-modal-body {
    padding: 24px;
    background: #fff;
}

.product-modal-body .form-control {
    height: 46px;
    border-radius: 8px;
}

/* Footer */
.product-modal-footer {
    background: #f8fafc;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    padding: 16px 20px;
}

/* =====================================================
   MODAL ANIMATION
   ===================================================== */
@keyframes fadeInModal {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: none;
    }
}
</style>
@endsection


@section('content')
    <div class="categories-card">
        <div class="categories-header">
            <h3 class="box-title">List of Categories</h3>
            <div class="categories-actions">
                <a onclick="addForm()" class="btn btn-add"><i class="fa fa-plus"></i> Add New Category</a>
                <a onclick="showArchived()" class="btn btn-archive"><i class="fa fa-archive"></i> Archived Categories</a>
                <a href="{{ route('exportPDF.categoriesAll') }}" class="btn btn-export"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
            </div>
        </div>
        <div class="box-body">
            <table id="categories-table" class="table table-bordered table-hover table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    @include('categories.form')
    <!-- Archived Categories Modal -->
    <div class="modal fade" id="archived-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Archived Categories</h3>
                </div>
                <div class="modal-body">
                    <table id="archived-categories-table" class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Action</th>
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
    <script src=" {{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }} "></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }} "></script>

    {{-- Validator --}}
    <script src="{{ asset('assets/validator/validator.min.js') }}"></script>

    {{--<script>--}}
    {{--$(function () {--}}
    {{--$('#items-table').DataTable()--}}
    {{--$('#example2').DataTable({--}}
    {{--'paging'      : true,--}}
    {{--'lengthChange': false,--}}
    {{--'searching'   : false,--}}
    {{--'ordering'    : true,--}}
    {{--'info'        : true,--}}
    {{--'autoWidth'   : false--}}
    {{--})--}}
    {{--})--}}
    {{--</script>--}}

    <script type="text/javascript">
        var table = $('#categories-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('api.categories') }}",
            columns: [
    {
        data: 'id',
        name: 'id',
        render: function (data, type, row) {
            return 'CAT' + String(data).padStart(3, '0');
        }
    },
    { data: 'name', name: 'name' },
    { data: 'action', name: 'action', orderable: false, searchable: false }
]

        });

        var archivedTable;
        function showArchived() {
            $('#archived-modal').modal('show');
            if (!archivedTable) {
                archivedTable = $('#archived-categories-table').DataTable({
                    processing: true,
                    serverSide: true,
                    destroy: true,
                    ajax: "{{ url('api/archived-categories') }}",
                    columns: [
    {
        data: 'id',
        name: 'id',
        render: function (data, type, row) {
            return 'CAT' + String(data).padStart(3, '0');   
        }
    },
    { data: 'name', name: 'name' },
    { data: 'action', name: 'action', orderable: false, searchable: false }
]

                });
            } else {
                archivedTable.ajax.reload();
            }
        }

        function archiveData(id){
            var csrf_token = $('meta[name=\"csrf-token\"]').attr('content');
            swal({
                title: 'Are you sure?',
                text: "You can unarchive this category later!",
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, archive it!'
            }).then(function () {
                $.ajax({
                    url : "{{ url('categories') }}" + '/' + id,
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
            var csrf_token = $('meta[name=\"csrf-token\"]').attr('content');
            swal({
                title: 'Are you sure?',
                text: "This category will be restored!",
                type: 'info',
                showCancelButton: true,
                cancelButtonColor: '#d33',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, unarchive it!'
            }).then(function () {
                $.ajax({
                    url : "{{ url('categories/unarchive') }}/" + id,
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

        function addForm() {
            save_method = "add";
            $('input[name=_method]').val('POST');
            $('#modal-form').modal('show');
            $('#modal-form form')[0].reset();
            $('.modal-title-text').text('Add Category');
        }

        function editForm(id) {
            save_method = 'edit';
            $('input[name=_method]').val('PATCH');
            $('#modal-form form')[0].reset();
            $.ajax({
                url: "{{ url('categories') }}" + '/' + id + "/edit",
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('#modal-form').modal('show');
                    $('.modal-title-text').text('Edit Category');
                    $('#id').val(data.id);
                    $('#name').val(data.name);
                },
                error : function() {
                    alert("Nothing Data");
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
                    url : "{{ url('categories') }}" + '/' + id,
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
                            text: data.message,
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
                    if (save_method == 'add') url = "{{ url('categories') }}";
                    else url = "{{ url('categories') . '/' }}" + id;

                    $.ajax({
                        url : url,
                        type : "POST",
                        data : $('#modal-form form').serialize(),
                        success : function($data) {
                            $('#modal-form').modal('hide');
                            table.ajax.reload();
                            swal({
                                title: 'Success!',
                                text: $data.message,
                                type: 'success',
                                timer: '1500'
                            })
                        },
                        error : function(data){
                            swal({
                                title: 'Oops...',
                                text: 'Something went wrong!',
                                type: 'error',
                                timer: '1500'
                            })
                        }
                    });
                    return false;
                }
            });
        });
    </script>

@endsection
