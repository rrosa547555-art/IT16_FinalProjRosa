@extends('layouts.master')

@section('top')
<style>
    body { background: #f4f6fa; }

    .purchase-card {
        border-radius: 18px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.07);
        background: #fff;
        padding: 30px;
        margin-top: 30px;
    }

    .purchase-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .purchase-header h3 {
        margin: 0;
        font-weight: 700;
        color: #2a2a2a;
    }

    .table th {
        background: #f8f9fa;
    }

    .row-actions {
        display: flex;
        justify-content: center;
    }
</style>
@endsection

@section('content')
<div class="purchase-card">

    <div class="purchase-header">
        <h3>Stock In Transaction</h3>

        <a href="{{ route('productsIn.index') }}" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <form id="product-in-form">
        @csrf

        <!-- DATE -->
        <div class="row mb-4">
            <div class="col-md-3">
                <label><strong>In Date</strong></label>
                <input type="text" id="date" class="form-control" readonly>
            </div>
        </div>
        <br>
        <!-- ITEMS TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered" id="rows-table">
                <thead>
                    <tr>
                        <th width="35%">Product</th>
                        <th width="20%">Supplier</th>
                        <th width="15%">Unit Price</th>
                        <th width="10%">Qty</th>
                        <th width="5%"></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <!-- ACTIONS -->
        <div class="mt-3 d-flex justify-content-between">
            <button type="button" id="btn-add-row" class="btn btn-success">
                <i class="fa fa-plus"></i> Add Item
            </button>

            <button type="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> Save Transaction
            </button>
        </div>
    </form>
</div>
@endsection

@section('bot')
<script>
    var inventoryUI = @json($inventoryUI);
    var suppliers   = @json($suppliers);


    function todayYMD() {
        const d = new Date();
        return d.getFullYear() + '-' +
               String(d.getMonth()+1).padStart(2,'0') + '-' +
               String(d.getDate()).padStart(2,'0');
    }

    function buildProductOptions() {
    let html = '<option value="">-- Select product --</option>';

    Object.keys(inventoryUI).forEach(id => {
        const item = inventoryUI[id];

        const disabled = item.blocked ? 'disabled' : '';
        const status = item.blocked ? 'STOCK SUFFICIENT' : 'LOW STOCK';

        html += `
            <option value="${id}" ${disabled}>
                ${item.name}
                | Supplier: ${item.supplier}
                | ₱${parseFloat(item.price).toFixed(2)}
                | ${status}
            </option>
        `;
    });

    return html;
}

    function buildSupplierOptions() {
        let html = '<option value="">-- Select supplier --</option>';
        for (let id in suppliers) {
            html += `<option value="${id}">${suppliers[id]}</option>`;
        }
        return html;
    }

    function addRow() {
        $('#rows-table tbody').append(`
            <tr>
                <td><select class="form-control row-product">${buildProductOptions()}</select></td>
                <td><select class="form-control row-supplier">${buildSupplierOptions()}</select></td>
                <td><input type="number" step="0.01" class="form-control row-price"></td>
                <td><input type="number" min="1" class="form-control row-qty"></td>
                <td class="row-actions">
                    <button type="button" class="btn btn-danger btn-xs remove-row">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `);
    }

    // 🔥 FORCE .00 FOR UNIT PRICE (DYNAMIC ROWS)
$(document).on('blur', '.row-price', function () {
    if (this.value !== '') {
        this.value = Number(this.value).toFixed(2);
    }
});


    $(document).on('click', '#btn-add-row', addRow);
    $(document).on('click', '.remove-row', function () {
        $(this).closest('tr').remove();
    });

    $(function () {
        $('#date').val(todayYMD());
        addRow();
    });

    $('#product-in-form').on('submit', function (e) {
        e.preventDefault();

        let rows = [];
        $('#rows-table tbody tr').each(function () {
            rows.push({
                product_id: $(this).find('.row-product').val(),
                supplier_id: $(this).find('.row-supplier').val(),
                price: $(this).find('.row-price').val(),
                quantity: $(this).find('.row-qty').val()
            });
        });

        $.ajax({
            url: "{{ route('productsIn.store') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                date: $('#date').val(),
                products: rows
            },
            success(response) {
    swal({
        title: "Success!",
        text: "Stock in transaction has been saved successfully.",
        icon: "success",
        button: "OK",
    }).then(() => {
        window.location.href = "{{ route('productsIn.index') }}";
    });
},
            error(xhr) {
    swal({
        title: "Error",
        text: "Failed to save stock in transaction.",
        icon: "error",
    });
    console.error(xhr.responseJSON);
}

        });
    });
</script>
@endsection
