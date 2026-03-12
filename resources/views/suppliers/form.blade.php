<style>
    .modal-content.premium-modal {
        box-shadow: 0 12px 40px rgba(0,0,0,0.18);
        border: none;
        border-radius: 22px;
        animation: fadeInModal 0.4s;
        font-family: 'Segoe UI', 'Arial', sans-serif;
    }
    @keyframes fadeInModal {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: none; }
    }
    .modal-header.premium-header {
        background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
        color: #fff;
        border-bottom: none;
        border-radius: 22px 22px 0 0;
        padding: 2rem 2rem 1rem 2rem;
        display: flex;
        align-items: center;
        flex-direction: column;
        text-align: center;
    }
    .modal-title-badge {
        background: #fff;
        color: #0072ff;
        border-radius: 50%;
        padding: 18px 20px;
        font-size: 2.2rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.10);
        margin-bottom: 0.7rem;
        display: inline-block;
    }
    .modal-title-text {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        margin-bottom: 0.2rem;
    }
    .modal-subtitle {
        font-size: 1.08rem;
        color: #e3e8ee;
        font-weight: 400;
        margin-bottom: 0.2rem;
    }
    .modal-body.premium-body {
        background: #f8fafc;
        border-radius: 0 0 22px 22px;
        padding: 2.2rem 2rem 1.2rem 2rem;
    }
    .form-floating-label {
        position: relative;
        margin-bottom: 0.75rem;
    }
    .form-floating-label input {
        border-radius: 12px;
        border: 1.5px solid #e3e8ee;
        padding: 1.1rem 1.2rem 0.6rem 2.5rem;
        font-size: 1.13rem;
        background: #fff;
        width: 100%;
        transition: border 0.2s;
    }
    .form-floating-label input:focus {
        border-color: #0072ff;
        outline: none;
        box-shadow: 0 0 0 2px #e3f0ff;
    }
    .form-floating-label label {
        position: absolute;
        top: 1.1rem;
        left: 2.5rem;
        color: #7a7a7a;
        font-size: 1.08rem;
        pointer-events: none;
        transition: 0.2s;
        background: #fff;
        padding: 0 0.2rem;
    }
    .form-floating-label input:focus + label,
    .form-floating-label input:not(:placeholder-shown) + label {
        top: -0.7rem;
        left: 1.2rem;
        font-size: 0.93rem;
        color: #0072ff;
        background: #f8fafc;
    }
    .input-icon {
        position: absolute;
        left: 0.9rem;
        top: 1.1rem;
        color: #b0b8c1;
        font-size: 1.2rem;
        z-index: 2;
    }
    .premium-btn {
        width: 100%;
        border-radius: 10px;
        font-size: 1.15rem;
        font-weight: 700;
        padding: 0.9rem 0;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
        transition: background 0.2s, color 0.2s;
    }
    .premium-btn-success {
        background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
        color: #fff;
        border: none;
    }
    .premium-btn-success:hover {
        background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
        color: #fff;
    }
    .premium-btn-cancel {
        background: #fff;
        color: #0072ff;
        border: 2px solid #0072ff;
    }
    .premium-btn-cancel:hover {
        background: #f4f6fa;
        color: #0056b3;
    }

    /* error message styling */
    .help-block.with-errors {
        display: block;
        color: #d9534f;
        font-size: 0.95rem;
        margin-top: 6px;
        padding-left: 2.5rem; /* align with label padding */
    }
    .form-floating-label.has-error input {
        border-color: #d9534f;
    }

    @media (max-width: 767px) {
        .modal-header.premium-header, .modal-body.premium-body {
            padding: 1.2rem 0.7rem;
        }
    }
</style>

<div class="modal fade" id="modal-form" tabindex="1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content premium-modal">
            <form id="form-item" method="post" class="form-horizontal" data-toggle="validator" enctype="multipart/form-data">
                {{ csrf_field() }} {{ method_field('POST') }}
                <div class="modal-header premium-header">
                    <span class="modal-title-badge"><i class="fa fa-truck"></i></span>
                    <span class="modal-title-text"></span>
                    <div class="modal-subtitle">Enter the supplier details below</div>
                    <button type="button" class="close text-white position-absolute" style="right: 1.5rem;top:1.5rem;" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body premium-body">
                    <input type="hidden" id="id" name="id">

                    <div class="form-floating-label" id="group-name">
                        <i class="fa fa-user input-icon"></i>
                        <input type="text" class="form-control" id="name" name="name" placeholder=" " autofocus required>
                        <label for="name">Name</label>
                        <span class="help-block with-errors" data-field="name"></span>
                    </div>

                    <div class="form-floating-label" id="group-address">
                        <i class="fa fa-map-marker input-icon"></i>
                        <input type="text" class="form-control" id="address" name="address" placeholder=" " required>
                        <label for="address">Address</label>
                        <span class="help-block with-errors" data-field="address"></span>
                    </div>

                    <div class="form-floating-label" id="group-email">
                        <i class="fa fa-envelope input-icon"></i>
                        <input type="email" class="form-control" id="email" name="email" placeholder=" " required>
                        <label for="email">Email</label>
                        <span class="help-block with-errors" data-field="email"></span>
                    </div>

                    <div class="form-floating-label" id="group-phone">
                        <i class="fa fa-phone input-icon"></i>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder=" " required>
                        <label for="phone">Phone</label>
                        <span class="help-block with-errors" data-field="phone"></span>
                    </div>
                </div>

                <div class="modal-footer bg-light rounded-bottom border-0">
                    <button type="button" class="premium-btn premium-btn-cancel" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                    <button type="submit" class="premium-btn premium-btn-success"><i class="fa fa-check"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function(){
    var $modal = $('#modal-form');
    var $form = $modal.find('form');

    function clearValidation() {
        $modal.find('.form-floating-label').removeClass('has-error');
        $modal.find('.help-block.with-errors').text('');
    }

    function showFieldErrors(errors) {
        clearValidation();
        Object.keys(errors).forEach(function(field){
            var msg = errors[field][0];
            var $field = $modal.find('[name="'+field+'"]');
            if ($field.length) {
                $field.closest('.form-floating-label').addClass('has-error');
                $field.closest('.form-floating-label').find('.help-block.with-errors').text(msg);
            }
        });
    }

    // Set modal title when showing
    $modal.on('show.bs.modal', function (event) {
        var title = $modal.find('.modal-title-text');
        if (typeof save_method !== 'undefined' && save_method === 'add') {
            title.text('Add Supplier');
        } else if (typeof save_method !== 'undefined' && save_method === 'edit') {
            title.text('Edit Supplier');
        } else {
            if ($('input[name=_method]').val() === 'POST') title.text('Add Supplier');
            else title.text('Edit Supplier');
        }

        clearValidation();
    });

    // Form submit handler with robust error display
    $(function(){
        // attach validator if present (non-blocking)
        if ($.fn.validator) $form.validator();

        $form.on('submit', function (e) {
            // If the validator plugin already prevented submission, allow it to show messages
            if (e.isDefaultPrevented && e.isDefaultPrevented()) {
                // However, ensure the browser shows native messages if plugin didn't
                if (!$form[0].checkValidity()) {
                    $form[0].reportValidity();
                }
                return;
            }

            // Use browser native validation first - this will show "required" tooltips/messages
            if (!$form[0].checkValidity()) {
                // show browser's messages
                $form[0].reportValidity();
                return false;
            }

            e.preventDefault(); // safe to prevent now; the form is valid according to HTML constraints

            // client-side safety checks (optional; already covered by HTML required)
            var missing = [];
            if (!$.trim($('#name').val())) missing.push('Name');
            if (!$.trim($('#address').val())) missing.push('Address');
            if (!$.trim($('#email').val())) missing.push('Email');
            if (!$.trim($('#phone').val())) missing.push('Phone');

            if (missing.length) {
                swal({ title: 'Missing fields', text: 'Please fill: ' + missing.join(', '), type: 'error' });
                return false;
            }

            var id = $('#id').val();
            var url;
            if (typeof save_method !== 'undefined' && save_method === 'add') {
                url = "{{ url('suppliers') }}";
            } else if (typeof save_method !== 'undefined' && save_method === 'edit') {
                url = "{{ url('suppliers') }}" + '/' + id;
            } else {
                url = (id) ? ("{{ url('suppliers') }}" + '/' + id) : "{{ url('suppliers') }}";
            }

            clearValidation();

            $.ajax({
                url : url,
                type : "POST",
                data: new FormData($form[0]),
                contentType: false,
                processData: false,
                success : function(data) {
                    $modal.modal('hide');
                    if (typeof table !== 'undefined' && table.ajax) table.ajax.reload();
                    swal({
                        title: 'Success!',
                        text: data.message || 'Saved',
                        type: 'success',
                        timer: 1500
                    });
                },
                error : function(xhr){
                    // Laravel validation errors (422)
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        showFieldErrors(xhr.responseJSON.errors);
                        var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        var firstMessage = xhr.responseJSON.errors[firstKey][0];
                        swal({ title: 'Validation error', text: firstMessage, type: 'error' });
                        return;
                    }

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        swal({ title: 'Error', text: xhr.responseJSON.message, type: 'error' });
                        return;
                    }

                    var text = xhr.responseText || 'Something went wrong';
                    try {
                        var parsed = JSON.parse(text);
                        if (parsed.message) text = parsed.message;
                    } catch(e) {}
                    swal({ title: 'Error', text: text, type: 'error', timer: 2500 });
                }
            });

            return false;
        });
    });
})();
</script>

