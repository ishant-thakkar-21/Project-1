@extends('admin.layouts.app')

@section('content')
<style>
    .form-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 4px;
    }
    .form-control, .form-select {
        font-size: 0.9rem;
        border-radius: 6px;
    }
    .repeater-row {
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    .action-btns {
        display: flex;
        gap: 6px;
    }
    .action-btns .btn {
        width: 34px;
        height: 34px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="container-xxl py-4">
    <div class="card shadow-sm border">

        {{-- HEADER --}}
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold">
                <i class="ti ti-cash text-primary me-2"></i>
                Product / Device Sell Entry
            </h5>
        </div>

        {{-- FORM --}}
        <form class="card-body">

            {{-- COMMON DETAILS --}}
            <div class="row mb-3 mt-3">
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Customer Name</label>
                    <input type="text" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" class="form-control">
                </div>
            </div>

            {{-- REPEATER --}}
            <div id="sellRepeater">

                {{-- ROW --}}
                <div class="row repeater-row align-items-end">

                    {{-- CATEGORY --}}
                    <div class="col-md-2">
                        <label class="form-label">Category</label>
                        <select class="form-select category-select">
                            <option value="">Select</option>
                            <option value="product">Product</option>
                            <option value="parts">Parts</option>
                            <option value="device">Device</option>
                        </select>
                    </div>

                    {{-- PRODUCT --}}
                    <div class="col-md-6 product-field d-none">
                        <label class="form-label">Product</label>
                        <select name="items[0][product]" class="form-select product-select">
                            <option value="">Select Product</option>
                        </select>
                    </div>

                    {{-- PARTS --}}
                    <div class="col-md-6 parts-field d-none">
                        <label class="form-label">Part</label>
                        <select class="form-select parts-select">
                            <option value="">Select Part</option>
                        </select>
                    </div>

                    {{-- DEVICE --}}
                    <div class="col-md-2 device-field d-none">
                        <label class="form-label">Model</label>
                        <select class="form-select device-model">
                            <option value="">Select Model</option>
                        </select>
                    </div>

                    <div class="col-md-4 device-field d-none">
                        <label class="form-label">IMEI</label>
                        <select class="form-select imei-field" multiple>
                        </select>
                    </div>

                    {{-- QTY --}}
                    <div class="col-md-1">
                        <label class="form-label">Qty</label>
                        <input type="number" class="form-control qty-field" value="1" min="1">
                    </div>

                    {{-- PRICE --}}
                    <div class="col-md-2">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control price-field" value="0">
                    </div>

                    {{-- ACTION --}}
                    <div class="col-md-1 action-btns">
                        <button type="button" class="btn btn-success addRow" title="Add">
                            <i class="ti ti-plus"></i>
                        </button>
                    </div>

                </div>
            </div>

            {{-- TOTAL --}}
            <div class="row mt-4 border-top pt-3 justify-content-end">
                <div class="col-md-3">
                    <label class="form-label">Total Quantity</label>
                    <input type="text" id="totalQty" class="form-control" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Amount</label>
                    <input type="text" id="totalAmount" class="form-control" readonly>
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
const products = [
    { name:'iPhone Charger', code:'PR001' },
    { name:'Mobile Cover', code:'PR002' }
];

const parts = [
    { name:'Display', code:'PA001' },
    { name:'Battery', code:'PA002' }
];

const devices = [
    { model:'iPhone 13', company:'Apple' },
    { model:'Galaxy S23', company:'Samsung' }
];

const deviceIMEIs = {
    "iPhone 13": [
        "356789012345678",
        "356789012345679",
        "356789012345680"
    ],
    "Galaxy S23": [
        "990001234567890",
        "990001234567891"
    ]
};

function populateDropdowns(row) {
    row.find('.product-select').html('<option value="">Select Product</option>');
    row.find('.parts-select').html('<option value="">Select Part</option>');
    row.find('.device-model').html('<option value="">Select Model</option>');

    products.forEach(p => row.find('.product-select')
        .append(`<option>${p.name} (${p.code})</option>`));

    parts.forEach(p => row.find('.parts-select')
        .append(`<option>${p.name} (${p.code})</option>`));

    devices.forEach(d => row.find('.device-model')
        .append(`<option data-company="${d.company}">${d.model}</option>`));
}

function calculateTotals() {
    let totalQty = 0, totalAmt = 0;
    $('.repeater-row').each(function () {
        let qty = parseFloat($(this).find('.qty-field').val()) || 0;
        let price = parseFloat($(this).find('.price-field').val()) || 0;
        totalQty += qty;
        totalAmt += qty * price;
    });
    $('#totalQty').val(totalQty);
    $('#totalAmount').val(totalAmt.toFixed(2));
}

// INIT
populateDropdowns($('.repeater-row').first());
calculateTotals();

// CATEGORY CHANGE
$(document).on('change', '.category-select', function () {

    let row = $(this).closest('.repeater-row');
    let qtyField = row.find('.qty-field');

    row.find('.product-field,.parts-field,.device-field').addClass('d-none');

    // RESET qty behavior
    qtyField.prop('readonly', false);

    if (this.value === 'product') {
        row.find('.product-field').removeClass('d-none');
    }

    if (this.value === 'parts') {
        row.find('.parts-field').removeClass('d-none');
    }

    if (this.value === 'device') {
        row.find('.device-field').removeClass('d-none');

        // 🔥 DEVICE → Qty readonly
        qtyField.prop('readonly', true).val(0);

        // reset imei
        let imei = row.find('.imei-field');
        if (imei.hasClass("select2-hidden-accessible")) {
            imei.select2('destroy');
        }
        imei.empty();
        initSelect2(row);
    }

    calculateTotals();
});

// ADD ROW
$(document).on('click', '.addRow', function () {

    let newRow = $('.repeater-row').first().clone(false);

    // reset values
    newRow.find('input').val('');
    newRow.find('select').val('');
    newRow.find('.product-field,.parts-field,.device-field').addClass('d-none');

    // 🔥 remove add button from cloned row
    newRow.find('.addRow').remove();

    // 🔥 add ONLY remove button
    newRow.find('.action-btns').append(`
        <button type="button" class="btn btn-danger removeRow" title="Remove">
            <i class="ti ti-minus"></i>
        </button>
    `);

    $('#sellRepeater').append(newRow);

    populateDropdowns(newRow);
    initSelect2(newRow);
    calculateTotals();
});

// REMOVE ROW
$(document).on('click', '.removeRow', function () {
    if ($('.repeater-row').length === 1) return;

    $(this).closest('.repeater-row').remove();
    calculateTotals();
    refreshButtons(); // 🔥 VERY IMPORTANT
});

// QTY / PRICE CHANGE
$(document).on('input', '.qty-field,.price-field', calculateTotals);

function refreshButtons() {
    $('.repeater-row').each(function (index) {
        const addBtn = $(this).find('.addRow');
        const removeBtn = $(this).find('.removeRow');
        if (index === 0) {
            addBtn.show();
            removeBtn.hide();
        } else {
            addBtn.hide();
            removeBtn.show();
        }
    });
}

refreshButtons();

// MODEL CHANGE → LOAD IMEIs
$(document).on('change', '.device-model', function () {

    let row = $(this).closest('.repeater-row');
    let selectedModel = $(this).val();
    let imeiSelect = row.find('.imei-field');

    // Destroy old select2
    if (imeiSelect.hasClass("select2-hidden-accessible")) {
        imeiSelect.select2('destroy');
    }

    imeiSelect.empty();

    if (!selectedModel || !deviceIMEIs[selectedModel]) {
        initSelect2(row);
        return;
    }

    deviceIMEIs[selectedModel].forEach(imei => {
        imeiSelect.append(
            `<option value="${imei}">${imei}</option>`
        );
    });

    initSelect2(row);
});

function initSelect2(row) {
    row.find('.imei-field').select2({
        placeholder: "Select IMEI(s)",
        width: '100%',
        closeOnSelect: false,
        allowClear: true
    });
}

$(document).on('change', '.imei-field', function () {
    let row = $(this).closest('.repeater-row');
    let count = $(this).val()?.length || 0;
    row.find('.qty-field').val(count);
    calculateTotals();
});
</script>
@endsection
