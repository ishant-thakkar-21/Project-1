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
    .card {
        border-radius: 10px;
    }
    .card-header { padding: 14px 20px; }
    .card-body { padding: 20px; }
    .repeater-row {
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    .form-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;

        padding-right: 12px !important;   /* 👈 IMPORTANT */
        background-image: none !important;
    }

    .action-btns {
        display: flex;
        gap: 6px;
    }

    .action-btns .btn {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .action-btns .btn i {
        font-size: 16px;
    }

</style>

<div class="container-xxl py-4">
    <div class="card border shadow-sm">

        {{-- HEADER --}}
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold d-flex align-items-center">
                <i class="ti ti-device-mobile-plus text-primary me-2"></i>
                Add Devices
            </h5>
        </div>

        {{-- FORM --}}
        <form class="card-body">
            @csrf

            {{-- DATE --}}
            <div class="row mb-3 mt-3">
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
            </div>

            {{-- DEVICE REPEATER --}}
            <div id="deviceRepeater">

                {{-- ROW --}}
                <div class="row repeater-row align-items-end">
                    <div class="col-md-2">
                        <label class="form-label">Model</label>
                        <select name="devices[0][model]" class="form-select model-select">
                            <option value="">Select Model</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Company</label>
                        <input type="text" name="devices[0][company]" class="form-control company-field" readonly>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">IMEI / Serial</label>
                        <input type="text" name="devices[0][imei]" class="form-control">
                    </div>

                    <div class="col-md-1">
                        <label class="form-label">Storage</label>
                        <select name="devices[0][storage]" class="form-select">
                            <option>64</option><option>128</option><option>256</option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <label class="form-label">Color</label>
                        <input type="text" name="devices[0][color]" class="form-control">
                    </div>

                    <div class="col-md-1">
                        <label class="form-label">Condition</label>
                        <select name="devices[0][condition]" class="form-select">
                            <option>New</option><option>Used</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Amount</label>
                        <input type="number" name="devices[0][amount]"
                            class="form-control amount-field" value="0">
                    </div>

                    <div class="col-md-1 action-btns">
                        <button type="button"
                                class="btn btn-success btn-sm addRow"
                                title="Add">
                            <i class="ti ti-plus"></i>
                        </button>

                        <button type="button"
                                class="btn btn-secondary btn-sm copyRow"
                                title="Copy">
                            <i class="ti ti-copy"></i>
                        </button>
                    </div>
                </div>

            </div>

            {{-- TOTALS --}}
            <div class="row mt-4 pt-3 border-top justify-content-end">
                <div class="col-md-3">
                    <label class="form-label">Total Quantity</label>
                    <input type="text" id="totalQty" class="form-control" readonly>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Total Amount</label>
                    <input type="text" id="totalAmount" class="form-control" readonly>
                </div>
            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    Save Devices
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    const modelsData = [
        { id: 1, model: "iPhone 13", company: "Apple" },
        { id: 2, model: "iPhone 14", company: "Apple" },
        { id: 3, model: "Galaxy S22", company: "Samsung" },
        { id: 4, model: "Galaxy S23", company: "Samsung" },
        { id: 5, model: "OnePlus 11", company: "OnePlus" }
    ];
    
    let rowIndex = 1;

    function calculateTotals() {
        let qty = $('.repeater-row').length;
        let total = 0;

        $('.amount-field').each(function () {
            total += parseFloat($(this).val()) || 0;
        });

        $('#totalQty').val(qty);
        $('#totalAmount').val(total.toFixed(2));
    }

    // ADD ROW
    $(document).on('click', '.addRow', function () {
        let html = `
        <div class="row repeater-row align-items-end">
            <div class="col-md-2">
                <select class="form-select model-select"
                        name="devices[${rowIndex}][model]">
                    <option value="">Select Model</option>
                </select>
            </div>
            <div class="col-md-2"><input type="text" class="form-control company-field" name="devices[${rowIndex}][company]" readonly></div>
            <div class="col-md-2"><input class="form-control" name="devices[${rowIndex}][imei]"></div>
            <div class="col-md-1">
                <select class="form-select" name="devices[${rowIndex}][storage]">
                    <option>64</option><option>128</option><option>256</option>
                </select>
            </div>
            <div class="col-md-1"><input class="form-control" name="devices[${rowIndex}][color]"></div>
            <div class="col-md-1">
                <select class="form-select" name="devices[${rowIndex}][condition]">
                    <option>New</option><option>Used</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control amount-field"
                    name="devices[${rowIndex}][amount]" value="0">
            </div>
            <div class="col-md-1 action-btns">
                <button type="button"
                        class="btn btn-secondary btn-sm copyRow"
                        title="Copy">
                    <i class="ti ti-copy"></i>
                </button>

                <button type="button"
                        class="btn btn-danger btn-sm removeRow"
                        title="Remove">
                    <i class="ti ti-minus"></i>
                </button>
            </div>
        </div>`;
        $('#deviceRepeater').append(html);

        let $newRow = $('#deviceRepeater .repeater-row').last();
        populateModels($newRow.find('.model-select'));

        rowIndex++;
        calculateTotals();
    });

    // REMOVE ROW
    $(document).on('click', '.removeRow', function () {
        if ($('.repeater-row').length === 1) {
            alert('At least one row is required');
            return;
        }
        $(this).closest('.repeater-row').remove();
        calculateTotals();
    });

    // AMOUNT CHANGE
    $(document).on('input', '.amount-field', calculateTotals);

    // INIT
    calculateTotals();

    function populateModels($select) {
        $select.empty().append('<option value="">Select Model</option>');

        modelsData.forEach(item => {
            $select.append(
                `<option value="${item.model}" data-company="${item.company}">
                    ${item.model}
                </option>`
            );
        });
    }

    // On model change → set company
    $(document).on('change', '.model-select', function () {
        let company = $(this).find(':selected').data('company') || '';
        $(this).closest('.repeater-row').find('.company-field').val(company);
    });

    // Call once on load
    populateModels($('.model-select').first());

    $(document).on('click', '.copyRow', function () {

        let $row = $(this).closest('.repeater-row');

        let html = `
        <div class="row repeater-row align-items-end">

            <div class="col-md-2">
                <select class="form-select model-select"
                        name="devices[${rowIndex}][model]">
                    <option value="">Select Model</option>
                </select>
            </div>

            <div class="col-md-2">
                <input type="text"
                    class="form-control company-field"
                    name="devices[${rowIndex}][company]"
                    readonly>
            </div>

            <div class="col-md-2">
                <input class="form-control"
                    name="devices[${rowIndex}][imei]">
            </div>

            <div class="col-md-1">
                <select class="form-select"
                        name="devices[${rowIndex}][storage]">
                    <option>64</option>
                    <option>128</option>
                    <option>256</option>
                </select>
            </div>

            <div class="col-md-1">
                <input class="form-control"
                    name="devices[${rowIndex}][color]">
            </div>

            <div class="col-md-1">
                <select class="form-select"
                        name="devices[${rowIndex}][condition]">
                    <option>New</option>
                    <option>Used</option>
                </select>
            </div>

            <div class="col-md-2">
                <input type="number"
                    class="form-control amount-field"
                    name="devices[${rowIndex}][amount]"
                    value="0">
            </div>

            <div class="col-md-1 action-btns">
                <button type="button"
                        class="btn btn-secondary btn-sm copyRow"
                        title="Copy">
                    <i class="ti ti-copy"></i>
                </button>

                <button type="button"
                        class="btn btn-danger btn-sm removeRow"
                        title="Remove">
                    <i class="ti ti-minus"></i>
                </button>
            </div>

        </div>
        `;

        $('#deviceRepeater').append(html);

        let $newRow = $('#deviceRepeater .repeater-row').last();
        populateModels($newRow.find('.model-select'));

        // COPY VALUES
        $newRow.find('.model-select').val($row.find('.model-select').val()).trigger('change');
        $newRow.find('.company-field').val($row.find('.company-field').val());
        $newRow.find('[name$="[imei]"]').val('');
        $newRow.find('[name$="[storage]"]').val($row.find('[name$="[storage]"]').val());
        $newRow.find('[name$="[color]"]').val($row.find('[name$="[color]"]').val());
        $newRow.find('[name$="[condition]"]').val($row.find('[name$="[condition]"]').val());
        $newRow.find('.amount-field').val($row.find('.amount-field').val());

        rowIndex++;
        calculateTotals();
    });
</script>

@endsection