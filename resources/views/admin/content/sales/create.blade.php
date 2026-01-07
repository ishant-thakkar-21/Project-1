@extends('admin.layouts.app')

@section('content')
<style>
    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #555;
        margin-bottom: 3px;
        white-space: nowrap;
    }

    .form-control,
    .form-select {
        font-size: 13px;
        height: 34px;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .repeater-row {
        border-bottom: 1px solid #eee;
        padding-bottom: 8px;
        margin-bottom: 8px;
    }

    .action-btns {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .action-btns .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="container-xxl py-4">
    <div class="card shadow-sm border">

        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold">
                <i class="ti ti-cash text-primary me-2"></i>
                Product / Device Sell Entry
            </h5>
        </div>

        <form class="card-body" id="salesForm">
            @csrf

            {{-- COMMON DETAILS --}}
            <div class="row mb-3 mt-2">
                <div class="col-md-3">
                    <label class="form-label">Date</label> <span class="text-danger">*</span>
                    <input type="date" class="form-control" name="date" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Customer Name</label> <span class="text-danger">*</span>
                    <input class="form-control" name="customer_name">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mobile Number</label> <span class="text-danger">*</span>
                    <input class="form-control" name="mobile">
                </div>
            </div>

            {{-- REPEATER --}}
            <div id="sellRepeater">

                <div class="row repeater-row gx-1 align-items-end">

                    {{-- CATEGORY --}}
                    <div class="col-md-1">
                        <label class="form-label">Category</label> <span class="text-danger">*</span>
                        <select class="form-select category-select" name="items[0][category]">
                            <option value="">Select</option>
                            <option value="product">Product</option>
                            <option value="part">Parts</option>
                            <option value="device">Device</option>
                        </select>
                    </div>

                    {{-- PRODUCT --}}
                    <div class="col-md-2 product-field d-none">
                        <label class="form-label">Product Code</label> <span class="text-danger">*</span>
                        <input class="form-control" name="items[0][product_code]">
                    </div>
                    <div class="col-md-2 product-field d-none">
                        <label class="form-label">Product Name</label> <span class="text-danger">*</span>
                        <select class="form-select product-select" name="items[0][product_name]"></select>
                    </div>

                    {{-- PART --}}
                    <div class="col-md-2 parts-field d-none">
                        <label class="form-label">Part Code</label> <span class="text-danger">*</span>
                        <input class="form-control" name="items[0][part_code]">
                    </div>
                    <div class="col-md-2 parts-field d-none">
                        <label class="form-label">Part Name</label> <span class="text-danger">*</span>
                        <select class="form-select parts-select" name="items[0][part_name]"></select>
                    </div>

                    {{-- DEVICE --}}
                    <div class="col-md-2 device-field d-none">
                        <label class="form-label">Model</label> <span class="text-danger">*</span>
                        <select class="form-select device-model" name="items[0][model]"></select>
                    </div>
                    <div class="col-md-2 device-field d-none">
                        <label class="form-label">IMEI</label> <span class="text-danger">*</span>
                        <select class="form-select imei-field" name="items[0][imei]"></select>
                    </div>

                    {{-- DESCRIPTION (ALL) --}}
                    <div class="col-md-3 desc-field desc-wrapper d-none">
                        <label class="form-label">Description</label>
                        <input class="form-control" name="items[0][description]">
                    </div>

                    {{-- DEVICE EXTRA --}}
                    <div class="col-md-1 device-field d-none">
                        <label class="form-label">Storage</label> <span class="text-danger">*</span>
                        <input class="form-control storage-field" readonly>
                    </div>
                    <div class="col-md-1 device-field d-none">
                        <label class="form-label">Color</label> <span class="text-danger">*</span>
                        <input class="form-control color-field" readonly>
                    </div>
                    <div class="col-md-1 device-field d-none">
                        <label class="form-label">Condition</label> <span class="text-danger">*</span>
                        <input class="form-control condition-field" readonly>
                    </div>

                    {{-- QTY --}}
                    <div class="col-md-1 qty-wrapper">
                        <label class="form-label">Qty</label> <span class="text-danger">*</span>
                        <input type="number" class="form-control qty-field" value="1" name="items[0][qty]">
                    </div>

                    {{-- PRICE --}}
                    <div class="col-md-1 price-wrapper">
                        <label class="form-label">Price</label> <span class="text-danger">*</span>
                        <input type="number" class="form-control price-field" value="0" name="items[0][price]">
                    </div>

                    {{-- TOTAL --}}
                    <div class="col-md-1 total-wrapper">
                        <label class="form-label">Total</label> <span class="text-danger">*</span>
                        <input class="form-control row-total" readonly>
                    </div>

                    {{-- ACTION --}}
                    <div class="col-md-1 action-btns">
                        <button type="button" class="btn btn-success addRow">
                            <i class="ti ti-plus"></i>
                        </button>
                    </div>

                </div>
            </div>

            {{-- TOTAL --}}
            <div class="row mt-4 border-top pt-3 justify-content-end">
                <div class="col-md-3">
                    <label class="form-label">Total Quantity</label>
                    <input id="totalQty" class="form-control" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Amount</label>
                    <input id="totalAmount" class="form-control" readonly>
                </div>
            </div>

            <div class="text-end mt-4">
                <button class="btn btn-primary px-4">Save Sale</button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('script')
<script>

/* INIT */
populate($('.repeater-row').first());
calculateTotals();

function populate(row) {
    row.find('.product-select').html('<option value="">Select</option>');
    row.find('.parts-select').html('<option value="">Select</option>');
    row.find('.device-model').html('<option value="">Select</option>');
    row.find('.imei-field').html('<option value="">Select IMEI</option>');
}

/* CATEGORY CHANGE */
$(document).on('change', '.category-select', function () {

    let row = $(this).closest('.repeater-row');
    let category = $(this).val();

    // 🔥 hide all first
    row.find('.product-field,.parts-field,.device-field,.desc-field').addClass('d-none');

    // reset qty / total
    row.find('.qty-wrapper').show();
    row.find('.total-wrapper').show();
    row.find('.qty-field').prop('readonly', false).val(1);

    // reset desc width
    row.find('.desc-wrapper')
        .removeClass('col-md-2')
        .addClass('col-md-3');

    // clear dropdowns
    row.find('.product-select,.parts-select,.device-model,.imei-field').empty();

    /* ================= PRODUCT ================= */
    if (category === 'product') {

        row.find('.product-field').removeClass('d-none');
        row.find('.desc-field').removeClass('d-none');

        $.get("{{ url('admin/sales/products') }}", function (res) {
            row.find('.product-select')
               .append('<option value="">Select</option>');

            res.forEach(p => {
                row.find('.product-select')
                   .append(`<option value="${p.code_id}">${p.item_name}</option>`);
            });
        });
    }

    /* ================= PART ================= */
    if (category === 'part') {

        row.find('.parts-field').removeClass('d-none');
        row.find('.desc-field').removeClass('d-none');

        $.get("{{ url('admin/sales/parts') }}", function (res) {
            row.find('.parts-select')
               .append('<option value="">Select</option>');

            res.forEach(p => {
                row.find('.parts-select')
                   .append(`<option value="${p.code_id}">${p.item_name}</option>`);
            });
        });
    }

    /* ================= DEVICE ================= */
    if (category === 'device') {

        row.find('.device-field').removeClass('d-none');
        row.find('.desc-field').removeClass('d-none');

        // 🔥 device rules
        row.find('.qty-wrapper').hide();
        row.find('.total-wrapper').hide();
        row.find('.qty-field').val(1);

        // desc width fix
        row.find('.desc-wrapper')
            .removeClass('col-md-3')
            .addClass('col-md-2');

        $.get("{{ url('admin/sales/device-models') }}", function (res) {
            row.find('.device-model')
               .append('<option value="">Select Model</option>');

            res.forEach(d => {
                row.find('.device-model')
                   .append(`<option value="${d.model_id}">${d.model.value}</option>`);
            });
        });
    }

    calculateTotals();
});

/* MODEL → LOAD IMEI */
$(document).on('change', '.device-model', function () {

    let row = $(this).closest('.repeater-row');
    let modelId = $(this).val();

    row.find('.imei-field').empty()
        .append('<option value="">Select IMEI</option>');

    $.get("{{ url('admin/sales/device-imeis') }}/" + modelId, function (res) {

        res.forEach(i => {
            row.find('.imei-field')
               .append(`
                <option 
                    value="${i.imei}"
                    data-storage="${i.storage.value}"
                    data-color="${i.color.value}"
                    data-condition="${i.condition.value}">
                    ${i.imei}
                </option>
               `);
        });
    });
});

/* IMEI → AUTO FILL */
$(document).on('change', '.imei-field', function () {

    let option = $(this).find(':selected');
    let row = $(this).closest('.repeater-row');

    row.find('.storage-field').val(option.data('storage'));
    row.find('.color-field').val(option.data('color'));
    row.find('.condition-field').val(option.data('condition'));
});

/* CALCULATE TOTALS */
$(document).on('input', '.qty-field,.price-field', calculateTotals);

function calculateTotals() {
    let tq = 0, ta = 0;

    $('.repeater-row').each(function () {
        let row = $(this);
        let category = row.find('.category-select').val();
        let price = parseFloat(row.find('.price-field').val()) || 0;
        let qty = 1;
        let total = 0;

        if (category === 'device') {
            qty = 1;
            total = price; // 🔥 device = price only
        } else {
            qty = parseFloat(row.find('.qty-field').val()) || 1;
            total = qty * price;
            row.find('.row-total').val(total.toFixed(2));
        }

        tq += qty;
        ta += total;
    });

    $('#totalQty').val(tq);
    $('#totalAmount').val(ta.toFixed(2));
}

/* ADD ROW */
$(document).on('click', '.addRow', function () {
    let row = $('.repeater-row').first().clone();

    row.find('input,select').val('');
    row.find('.product-field,.parts-field,.device-field,.desc-field').addClass('d-none');
    row.find('.qty-wrapper,.total-wrapper').show();

    // reset desc width
    row.find('.desc-wrapper')
        .removeClass('col-md-2')
        .addClass('col-md-3');

    row.find('.addRow').remove();
    row.find('.action-btns').append(`
        <button type="button" class="btn btn-danger removeRow">
            <i class="ti ti-minus"></i>
        </button>
    `);

    $('#sellRepeater').append(row);
    populate(row);
    updateIndexes();
    calculateTotals();
});

/* REMOVE */
$(document).on('click', '.removeRow', function () {
    if ($('.repeater-row').length === 1) return;
    $(this).closest('.repeater-row').remove();
    updateIndexes();
    calculateTotals();
});

$('#salesForm').on('submit', function (e) {
    e.preventDefault();

    let form = document.getElementById('salesForm');
    let formData = new FormData(form);

    $.ajax({
        url: "{{ route('sales.store') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,

        beforeSend() {
            $('.btn-primary').prop('disabled', true).text('Saving...');
        },

        success(res) {
            alert(res.message);
            location.reload(); // or redirect
        },

        error(xhr) {

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                $.each(errors, function (key, msgs) {

                    let field;

                    // 🔹 items fields (items.0.price etc)
                    if (key.startsWith('items.')) {
                        let fieldName = key
                            .replace(/\.(\d+)\./g, '[$1][')
                            .replace(/\./g, ']') + ']';

                        field = $('[name="'+fieldName+'"]');
                    } 
                    // 🔹 top level fields (customer_name, date, mobile)
                    else {
                        field = $('[name="'+key+'"]');
                    }

                    if (field && field.length) {
                        field.addClass('is-invalid');
                        field.after(`<div class="invalid-feedback d-block">${msgs[0]}</div>`);
                    }
                });
            } else {
                alert('Server error');
            }
        },

        complete() {
            $('.btn-primary').prop('disabled', false).text('Save Sale');
        }
    });
});

function updateIndexes() {
    $('#sellRepeater .repeater-row').each(function (i) {
        $(this).find('[name]').each(function () {
            let name = $(this).attr('name');
            if (name) {
                name = name.replace(/items\[\d+\]/, 'items[' + i + ']');
                $(this).attr('name', name);
            }
        });
    });
}
</script>
@endsection
