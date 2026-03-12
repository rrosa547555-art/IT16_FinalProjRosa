@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <style>

.modal-footer {
    padding: 18px 24px;
    background: #f8fafc;
}

.image-preview-card {
    margin-top: 12px;
    padding: 12px;
    border-radius: 12px;
    border: 1px dashed #cbd5e1;
    background: #f8fafc;
    text-align: center;
}

.image-preview-card img {
    max-width: 180px;
    border-radius: 10px;
}

.modal-body {
    padding: 24px;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 6px;
}

.form-control {
    border-radius: 10px;
    height: 46px;
    font-size: 15px;
}

textarea.form-control {
    height: auto;
}

.form-control:focus {
    border-color: #0072ff;
    box-shadow: 0 0 0 2px rgba(0,114,255,0.15);
}

        /* =========================
   PREMIUM MODAL DESIGN
   ========================= */
.modal-content {
    border-radius: 16px;
    overflow: hidden;
    border: none;
    box-shadow: 0 20px 45px rgba(0,0,0,0.18);
}

.premium-header {
    background: linear-gradient(135deg, #0072ff, #00c6ff);
    color: #fff;
    padding: 22px;
    position: relative;
}

.modal-header-content {
    text-align: center;
}

.modal-icon {
    width: 56px;
    height: 56px;
    background: rgba(255,255,255,0.25);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 10px;
}

.modal-title {
    font-weight: 700;
    margin: 0;
}

.modal-subtitle {
    font-size: 13px;
    opacity: 0.9;
    margin-top: 4px;
}

.premium-close {
    position: absolute;
    top: 14px;
    right: 16px;
    font-size: 26px;
    color: #fff;
    opacity: 0.85;
}

.premium-close:hover {
    opacity: 1;
}

        /* =========================
   CENTER MODAL PERFECTLY
   ========================= */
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
}

#modal-form .modal-dialog {
    max-width: 520px;
    width: 100%;
}

#archived-modal .modal-dialog {
    max-width: 95%;
}



        .btn-export {
            background: linear-gradient(90deg, #ff416c 0%, #ff4b2b 100%);
            color: #fff; border: none; font-weight: 600; border-radius: 6px;
        }
        body { background: #f4f6fa; }
        .products-card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            background: #fff;
            padding: 30px 20px 20px 20px;
            margin-top: 30px;
        }
        .products-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .products-header h3 {
            margin: 0;
            font-weight: 700;
            color: #2a2a2a;
        }
        .products-actions {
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
        .btn-archive {
            background: linear-gradient(90deg, #757f9a 0%, #d7dde8 100%);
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
            background: #0072ff;
            color: #fff;
        }
        .modal-title {
            font-weight: 600;
        }
        /* small description cell styling to keep layout tidy */
        .desc-cell {
            max-width: 420px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
@endsection

@section('content')
    <div class="products-card">
        <div class="products-header">
            <h3 class="box-title">Products</h3>
            <div class="products-actions">
                <a onclick="addForm()" class="btn btn-add"><i class="fa fa-plus"></i> Add Products</a>
                <a onclick="showArchived()" class="btn btn-archive"><i class="fa fa-archive"></i> Archived Products</a>
                <a href="{{ route('exportPDF.productsAll') }}" class="btn btn-export"><i class="fa fa-file-pdf-o"></i> Export PDF</a>
            </div>
        </div>
        <div class="box-body">
            <table id="products-table" class="table table-bordered table-hover table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Modal form (price & quantity removed) -->
    <div class="modal fade" id="modal-form" tabindex="1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-item" method="post" class="form-horizontal" data-toggle="validator" enctype="multipart/form-data">
                    {{ csrf_field() }} {{ method_field('POST') }}

                    <div class="modal-header premium-header">
    <div class="modal-header-content">
        <div class="modal-icon">
            <i class="fa fa-cube"></i>
        </div>
        <h3 class="modal-title"></h3>
        <p class="modal-subtitle">Enter product information below</p>
    </div>
    <button type="button" class="close premium-close" data-dismiss="modal">
        &times;
    </button>
</div>


                    <div class="modal-body">
                        <input type="hidden" id="id" name="id">

                        <div class="box-body">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <span class="help-block with-errors"></span>
                            </div>

                            <!-- DESCRIPTION FIELD ADDED -->
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter product description"></textarea>
                                <span class="help-block with-errors"></span>
                            </div>

                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <span class="help-block with-errors"></span>
                                <div id="image-preview" class="image-preview-card" style="display:none;">
    <img src="" alt="Preview">
</div>

                            </div>

                            <div class="form-group">
                                <label>Category</label>
                                {!! Form::select('category_id', $category, null, ['class' => 'form-control select', 'placeholder' => '-- Choose Category --', 'id' => 'category_id', 'required']) !!}
                                <span class="help-block with-errors"></span>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
    <button type="button" class="btn btn-outline-danger pull-left" data-dismiss="modal">
        Cancel
    </button>
    <button type="submit" class="btn btn-success btn-lg">
        <i class="fa fa-check"></i> Save Product
    </button>
</div>


                </form>
            </div>
        </div>
    </div>

    <!-- Archived Products Modal -->
    <div class="modal fade" id="archived-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Archived Products</h3>
                </div>
                <div class="modal-body">
                    <table id="archived-products-table" class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Category</th>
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

{{-- Validator --}}
<script src="{{ asset('assets/validator/validator.min.js') }}"></script>

<script type="text/javascript">

    // -----------------------------
    // IMAGE PREVIEW
    // -----------------------------
    $('#image').change(function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#image-preview').show();
                $('#image-preview img').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    // -----------------------------
    // MAIN PRODUCTS DATA TABLE
    // -----------------------------
    var table = $('#products-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('api.products') }}",
        columns: [
    {
        data: 'id',
        name: 'id',
        render: function (data, type, row) {
            return 'PROD' + String(data).padStart(3, '0');
        }
    },
    { data: 'name', name: 'name' },
    {
        data: 'description',
        name: 'description',
        orderable: false,
        searchable: true,
        render: function (data) {
            if (!data) return '';
            var txt = $('<div>').text(data).html();
            if (txt.length > 80) {
                return '<span class="desc-cell" title="'+ txt +'">' + txt.substr(0,80) + '...</span>';
            }
            return '<span class="desc-cell">' + txt + '</span>';
        }
    },
    { data: 'show_photo', name: 'show_photo' },
    { data: 'category_name', name: 'category_name' },
    { data: 'action', name: 'action', orderable: false, searchable: false }
]

    });

    // -----------------------------
    // ARCHIVED TABLE
    // -----------------------------
    var archivedTable;

    function showArchived() {
        $('#archived-modal').modal('show');
        if (!archivedTable) {
            archivedTable = $('#archived-products-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url('api/archived-products') }}",
                columns: [
    {
        data: 'id',
        name: 'id',
        render: function (data, type, row) {
            return 'PROD' + String(data).padStart(3, '0');
        }
    },
    { data: 'name', name: 'name' },
    {
        data: 'description',
        render: function (data) {
            if (!data) return '';
            var txt = $('<div>').text(data).html();
            if (txt.length > 80) {
                return '<span class="desc-cell" title="'+ txt +'">' + txt.substr(0,80) + '...</span>';
            }
            return '<span class="desc-cell">' + txt + '</span>';
        }
    },
    { data: 'show_photo', name: 'show_photo' },
    { data: 'category_name', name: 'category_name' },
    { data: 'action', name: 'action', orderable: false, searchable: false }
]

            });
        } else {
            archivedTable.ajax.reload();
        }
    }

    function archiveData(id) {
    var csrf_token = $('meta[name="csrf-token"]').attr('content');

    swal({
        title: 'Archive this product?',
        text: 'You can restore it later from Archived Products.',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, archive it!'
    }).then(function () {

        $.ajax({
            url: "{{ url('products') }}/" + id,
            type: "POST",
            data: {
                _method: "DELETE",   // 🔥 THIS CALLS destroy()
                _token: csrf_token
            },
            success: function (data) {
                table.ajax.reload();
                if (archivedTable) archivedTable.ajax.reload();
                swal("Archived!", data.message, "success");
            },
            error: function () {
                swal("Error", "Failed to archive product", "error");
            }
        });

    });
}

function unarchiveData(id) {
    var csrf_token = $('meta[name="csrf-token"]').attr('content');

    swal({
        title: 'Unarchive this product?',
        text: 'This product will be restored.',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, unarchive it!'
    }).then(function () {

        $.ajax({
            url: "{{ url('products') }}/" + id + "/unarchive",
            type: "POST",
            data: {
                _method: "PATCH",
                _token: csrf_token
            },
            success: function (response) {
                console.log('SUCCESS RESPONSE:', response);

                table.ajax.reload();
                if (archivedTable) archivedTable.ajax.reload();

                swal("Restored!", response.message, "success");
            },
            error: function (xhr) {

                console.error('XHR OBJECT:', xhr);

                let message = "Unknown error occurred";

                // Laravel validation errors
                if (xhr.responseJSON) {

                    if (xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    if (xhr.responseJSON.errors) {
                        const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        message = xhr.responseJSON.errors[firstKey][0];
                    }

                } 
                // Non-JSON error (500, 404, etc.)
                else {
                    message = xhr.status + " " + xhr.statusText;
                }

                swal({
                    title: "Unarchive Failed",
                    text: message,
                    type: "error"
                });
            }
        });

    });
}



    // -----------------------------
    // ADD PRODUCT FORM
    // -----------------------------
    function addForm() {
        save_method = "add";
        $('input[name=_method]').val('POST');
        $('#modal-form').modal('show');
        $('#modal-form form')[0].reset();

        // Make all fields required
        $('#name').attr('required', true);
        $('#description').attr('required', true);
        $('#category_id').attr('required', true);
        $('#image').attr('required', true);

        // Reset preview
        $('#image-preview').hide();
        $('#image-preview img').attr('src', '');

        // No previous image
        $('#image').data('has-image', false);

        $('.modal-title').text('Add Product');
        $('.form-group').removeClass('has-error');
        $('.help-block.with-errors').text('');
    }

    // -----------------------------
    // EDIT PRODUCT FORM
    // -----------------------------
    function editForm(id) {
        save_method = 'edit';
        $('input[name=_method]').val('PATCH');
        $('#modal-form form')[0].reset();

        // Required fields for editing
        $('#name').attr('required', true);
        $('#description').attr('required', true);
        $('#category_id').attr('required', true);

        // Image is optional UNLESS user removes it
        $('#image').removeAttr('required');

        $.ajax({
            url: "{{ url('products') }}" + '/' + id + "/edit",
            type: "GET",
            dataType: "JSON",
            success: function (data) {

                $('#modal-form').modal('show');
                $('.modal-title').text('Edit Product');

                $('#id').val(data.id);
                $('#name').val(data.name);
                $('#description').val(data.description || '');
                $('#category_id').val(data.category_id);

                if (data.show_photo) {
                    $('#image-preview').show();
                    $('#image-preview img').attr('src', data.show_photo);
                    $('#image').data('has-image', true);
                } else {
                    $('#image-preview').hide();
                    $('#image').data('has-image', false);
                }

                $('.form-group').removeClass('has-error');
                $('.help-block.with-errors').text('');
            },
            error: function () {
                alert("No Data Found");
            }
        });
    }

    // -----------------------------
    // DELETE PRODUCT
    // -----------------------------
    function deleteData(id) {
        var csrf_token = $('meta[name="csrf-token"]').attr('content');
        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
        }).then(function () {
            $.ajax({
                url: "{{ url('products') }}/" + id,
                type: "POST",
                data: {'_method': 'DELETE', '_token': csrf_token},
                success: function (data) {
                    table.ajax.reload();
                    swal("Deleted!", data.message, "success");
                }
            });
        });
    }
    

    // -----------------------------
    // SUBMIT HANDLER (ADD + EDIT)
    // -----------------------------
    $(function () {

        $('#form-item').validator().on('submit', function (e) {

            if (!e.isDefaultPrevented()) {

                // ---------------------------------
                // CHECK IMAGE WHEN EDITING
                // ---------------------------------
                if (save_method === 'edit') {

                    let hadImage = $('#image').data('has-image');         
                    let newImageSelected = $('#image').get(0).files.length > 0;
                    let previewHidden = $('#image-preview').is(':hidden');

                    // If original image existed, but user removed preview AND didn't select a new one
                    if (hadImage && !newImageSelected && previewHidden) {
                        swal({
                            title: 'Image Required',
                            text: 'You removed the existing image. Please upload a new one.',
                            type: 'error'
                        });
                        return false;
                    }
                }
                // ---------------------------------

                var id = $('#id').val();
                var url = (save_method === "add")
                    ? "{{ url('products') }}"
                    : "{{ url('products') }}/" + id;

                // Clear errors
                $('.form-group').removeClass('has-error');
                $('.help-block.with-errors').text('');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: new FormData($("#form-item")[0]),
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        $('#modal-form').modal('hide');
                        table.ajax.reload();
                        swal("Success!", data.message, "success");
                    },
                    error: function (xhr) {

                        let message = "Something went wrong.";

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                let key = Object.keys(xhr.responseJSON.errors)[0];
                                message = xhr.responseJSON.errors[key][0];
                            }
                            else if (xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                        }

                        swal("Error", message, "error");
                    }
                });

                return false;
            }
        });
    });

</script>

@endsection

