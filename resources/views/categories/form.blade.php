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
        background: linear-gradient(90deg, #4877f8ff 0%, #6b8caaff 100%);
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
        color: #2571e4ff;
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
        margin-bottom: 2rem;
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
        border-color: #2668ccff;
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
        color: #2749dfff;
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
        background: linear-gradient(90deg, #2440beff 0%, #2427e0ff 100%);
        color: #fff;
        border: none;
    }
    .premium-btn-success:hover {
        background: linear-gradient(90deg, #502cd4ff 0%, #1f2eb6ff 100%);
        color: #fff;
    }
    .premium-btn-cancel {
        background: #fff;
        color: #2d39e2ff;
        border: 2px solid #2d48e2ff;
    }
    .premium-btn-cancel:hover {
        background: #f4f6fa;
        color: #0022e0ff;
    }
    @media (max-width: 767px) {
        .modal-header.premium-header, .modal-body.premium-body {
            padding: 1.2rem 0.7rem;
        }
    }
</style>
<div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content product-style-modal">

            <form id="form-item" method="post" data-toggle="validator">
                {{ csrf_field() }} {{ method_field('POST') }}

                <!-- HEADER -->
                <div class="modal-header product-modal-header">
                    <div class="modal-icon">
                        <i class="fa fa-list"></i>
                    </div>
                    <h4 class="modal-title-text"></h4>
                    <small class="modal-subtitle">Enter category information below</small>

                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <!-- BODY -->
                <div class="modal-body product-modal-body">
                    <input type="hidden" id="id" name="id">

                    <div class="form-group">
                        <label>Category Name</label>
                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            placeholder="Enter category name"
                            required
                        >
                        <span class="help-block with-errors"></span>
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="modal-footer product-modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check"></i> Save Category
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>


<script>
$('#modal-form').on('show.bs.modal', function (event) {
    var modal = $(this);
    var title = modal.find('.modal-title-text');
    if ($('input[name=_method]').val() === 'POST') {
        title.text('Add Category');
    } else {
        title.text('Edit Category');
    }
});
</script>
