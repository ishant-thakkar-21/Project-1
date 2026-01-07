@extends('admin.layouts.app')

@section('content')
    <style>
        .form-label {
            font-size: 12px;
            /* ⬆️ */
            font-weight: 600;
            margin-bottom: 3px;
            color: #555;
            white-space: nowrap;
        }

        .form-control,
        .form-select {
            font-size: 13px;
            /* ⬆️ */
            height: 34px;
            /* ⬆️ */
            padding: 4px 8px;
            /* ⬆️ */
            border-radius: 6px;
            /* ⬆️ */
        }

        .form-select {
            appearance: none;
            background-image: none !important;
        }

        .card {
            border-radius: 10px;
        }

        .card-header {
            padding: 12px 16px;
        }

        .card-body {
            padding: 16px;
        }

        .repeater-row {
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .action-btns {
            display: flex;
            gap: 6px;
            /* ⬆️ */
            align-items: center;
            margin-top: 0;
        }

        .action-btns .btn {
            width: 32px;
            /* ⬆️ */
            height: 32px;
            /* ⬆️ */
            padding: 0;
            font-size: 15px;
            /* ⬆️ */
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .model-wrapper {
            position: relative;
        }

        .company-text {
            position: absolute;
            bottom: -15px;
            /* ⬆️ */
            /* left: 0; */
            font-size: 11px;
            /* ⬆️ */
            color: #0d6efd;
            font-weight: 600;
            white-space: nowrap;
        }
    </style>

    <div class="container-xxl py-3">
        <div class="card border shadow-sm">

            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="ti ti-shopping-cart text-primary me-1"></i>
                    Inventory Management
                </h6>

                <button type="button" class="btn btn-success btn-sm addRow">
                    <i class="ti ti-plus"></i>
                </button>
            </div>

            <form class="card-body" id="inventoryForm">
                @csrf

                <div class="row mb-3 mt-2">
                    <div class="col-md-2">
                        <label class="form-label">Purchase Date</label>
                        <input type="date" class="form-control" name="purchase_date" value="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <div id="partsRepeater">

                    <div class="row repeater-row gx-1 align-items-end">

                        <div class="col-md-1">
                            <label class="form-label">Category</label> <span class="text-danger">*</span>
                            <select class="form-select category-select" name="items[0][category]">
                                <option value="product">Product</option>
                                <option value="part">Part</option>
                                <option value="device">Device</option>
                            </select>
                        </div>

                        <div class="dynamic-fields col-md-10"></div>

                        <div class="col-md-1 action-btns">
                            <button type="button" class="btn btn-secondary btn-sm copyRow">
                                <i class="ti ti-copy"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm removeRow">
                                <i class="ti ti-minus"></i>
                            </button>
                        </div>

                    </div>
                </div>

                <div class="row mt-4 pt-3 border-top justify-content-end">
                    <div class="col-md-2">
                        <label class="form-label">Total Quantity</label>
                        <input id="totalQty" class="form-control fw-bold" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Total Amount</label>
                        <input id="grandTotal" class="form-control fw-bold" readonly>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" id="saveInventory" class="btn btn-primary btn-sm px-4">
                        Save Entry
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const companies = @json($companies);
        const models = @json($models);
        const storages = @json($storages);
        const colors = @json($colors);
        const conditions = @json($conditions);
        const suppliers = @json($suppliers);
        const productCodes = @json($product_codes);
        const partCodes = @json($part_codes);

        /* ===== PRODUCT / PART ===== */
        function productPartFields(type, index) {

            let supplierOptions = `<option value="">Select Supplier</option>`;
            suppliers.forEach(s => {
                supplierOptions += `<option value="${s.id}">${s.value}</option>`;
            });

            let codeOptions = `<option value="">Select ${type === 'product' ? 'Product' : 'Part'} Code</option>`;
            (type === 'product' ? productCodes : partCodes).forEach(c => {
                codeOptions += `<option value="${c.id}">${c.value}</option>`;
            });

            return `
    <div class="row gx-1 w-100">

        <div class="col-md-2">
            <label class="form-label">Invoice / Bill No</label> <span class="text-danger">*</span>
            <input class="form-control" name="items[${index}][invoice_no]">
        </div>

        <div class="col-md-2">
            <label class="form-label">Supplier Name</label> <span class="text-danger">*</span>
            <select class="form-select" name="items[${index}][supplier_id]">
                ${supplierOptions}
            </select>
        </div>

        <div class="col-md-1">
            <label class="form-label">${type === 'product' ? 'Product Code' : 'Part Code'}</label> <span class="text-danger">*</span>
            <select class="form-select" name="items[${index}][code_id]">
                ${codeOptions}
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">${type === 'product' ? 'Product Name' : 'Part Name'}</label> <span class="text-danger">*</span>
            <input class="form-control" name="items[${index}][item_name]">
        </div>

        <div class="col-md-1">
            <label class="form-label">Qty</label> <span class="text-danger">*</span>
            <input type="number" class="form-control qty-field"
                   name="items[${index}][qty]" value="1">
        </div>

        <div class="col-md-2">
            <label class="form-label">Price</label> <span class="text-danger">*</span>
            <input type="number" class="form-control price-field"
                   name="items[${index}][price]" value="0">
        </div>

        <div class="col-md-2">
            <label class="form-label">Total</label> <span class="text-danger">*</span>
            <input class="form-control row-total" readonly>
        </div>

    </div>`;
        }

        /* ===== DEVICE (UPDATED) ===== */
        function deviceFields(index) {

            let modelOptions = `<option value="">Select Model</option>`;
            models.forEach(m => {
                modelOptions += `
            <option value="${m.id}" data-company="${m.company_id}">
                ${m.value}
            </option>`;
            });

            let storageOptions = `<option value="">Storage</option>`;
            storages.forEach(s => {
                storageOptions += `<option value="${s.id}">${s.value}</option>`;
            });

            let colorOptions = `<option value="">Color</option>`;
            colors.forEach(c => {
                colorOptions += `<option value="${c.id}">${c.value}</option>`;
            });

            let conditionOptions = `<option value="">Condition</option>`;
            conditions.forEach(c => {
                conditionOptions += `<option value="${c.id}">${c.value}</option>`;
            });

            return `
    <div class="row gx-1 w-100">

        <div class="col-md-2">
            <label class="form-label">Customer Name</label> <span class="text-danger">*</span>
            <input class="form-control" name="items[${index}][customer_name]">
        </div>

        <div class="col-md-2">
            <label class="form-label">Mobile Number</label> <span class="text-danger">*</span>
            <input class="form-control" name="items[${index}][mobile]">
        </div>

        <div class="col-md-2 model-wrapper">
            <label class="form-label">Model</label> <span class="text-danger">*</span>
            <select class="form-select model-select" name="items[${index}][model_id]">
                ${modelOptions}
            </select>
            <div class="company-text"></div>
        </div>

        <div class="col-md-2">
            <label class="form-label">IMEI / Serial</label> <span class="text-danger">*</span>
            <input class="form-control" name="items[${index}][imei]">
        </div>

        <div class="col-md-1">
            <label class="form-label">Storage</label> <span class="text-danger">*</span>
            <select class="form-select" name="items[${index}][storage_id]">
                ${storageOptions}
            </select>
        </div>

        <div class="col-md-1">
            <label class="form-label">Color</label> <span class="text-danger">*</span>
            <select class="form-select" name="items[${index}][color_id]">
                ${colorOptions}
            </select>
        </div>

        <div class="col-md-1">
            <label class="form-label">Condition</label> <span class="text-danger">*</span>
            <select class="form-select" name="items[${index}][condition_id]">
                ${conditionOptions}
            </select>
        </div>

        <div class="col-md-1">
            <label class="form-label">Amount</label> <span class="text-danger">*</span>
            <input type="number"
                   class="form-control price-field"
                   name="items[${index}][price]"
                   value="0">
        </div>

    </div>`;
        }

        /* ===== EVENTS ===== */

        $(document).on('change', '.category-select', function() {

            let $row = $(this).closest('.repeater-row');
            let type = $(this).val();
            let index = $row.index();

            if (type === 'device') {
                $row.find('.dynamic-fields').html(deviceFields(index));
            } else {
                $row.find('.dynamic-fields').html(productPartFields(type, index));
            }

            calculateTotals();
        });

        /* MODEL → SHOW COMPANY */
        $(document).on('change', '.model-select', function() {

            let modelId = $(this).val();
            let model = models.find(m => m.id == modelId);

            let company = companies.find(c => c.id == model?.company_id);

            $(this).closest('.model-wrapper')
                .find('.company-text')
                .text(company ? `Company: ${company.value}` : '');
        });

        /* ADD ROW */
        $(document).on('click', '.addRow', function() {

            let $clone = $('#partsRepeater .repeater-row:first').clone();

            $clone.find('input').val('');
            $clone.find('select').val('');
            $clone.find('.qty-field').val(1);
            $clone.find('.price-field').val(0);

            $('#partsRepeater').append($clone);

            // ✅ only new blank row initialise
            $clone.find('.category-select').trigger('change');

            updateIndexes();
        });

        /* COPY */
        $(document).on('click', '.copyRow', function() {

            let $source = $(this).closest('.repeater-row');

            let $clone = $source.clone(true);

            $('#partsRepeater').append($clone);

            // ❌ NO trigger change here
            updateIndexes();
            calculateTotals();
        });

        /* REMOVE */
        $(document).on('click', '.removeRow', function() {
            if ($('.repeater-row').length === 1) return alert('At least one row required');
            $(this).closest('.repeater-row').remove();
            updateIndexes();
            calculateTotals();
        });

        /* TOTAL */
        $(document).on('input', '.qty-field, .price-field', calculateTotals);

        function calculateTotals() {
            let qty = 0,
                amt = 0;

            $('.repeater-row').each(function() {
                let q = parseFloat($(this).find('.qty-field').val()) || 1;
                let p = parseFloat($(this).find('.price-field').val()) || 0;
                let t = q * p;

                $(this).find('.row-total').val(t.toFixed(2));
                qty += q;
                amt += t;
            });

            $('#totalQty').val(qty);
            $('#grandTotal').val(amt.toFixed(2));
        }

        /* INIT */
        $('#partsRepeater .repeater-row:first .category-select').trigger('change');
        calculateTotals();

        function updateIndexes() {
            $('#partsRepeater .repeater-row').each(function(i) {
                $(this).find('[name]').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        name = name.replace(/items\[\d+\]/, 'items[' + i + ']');
                        $(this).attr('name', name);
                    }
                });
            });
        }

        function validateInventoryForm() {
            let isValid = true;

            // Remove previous red borders
            $('.is-invalid').removeClass('is-invalid');

            // Validate purchase date
            let purchaseDate = $('[name="purchase_date"]').val();
            if (!purchaseDate) {
                $('[name="purchase_date"]').addClass('is-invalid');
                isValid = false;
            }

            // Validate each row
            $('#partsRepeater .repeater-row').each(function(index) {
                let $row = $(this);

                // All inputs & selects in this row
                $row.find('input, select').each(function() {
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    }
                });
            });

            return isValid;
        }

        $('#saveInventory').on('click', function() {

            if (!validateInventoryForm()) {
                return; // Stop submission if validation fails
            }

            let form = document.getElementById('inventoryForm');
            let formData = new FormData(form);

            $.ajax({
                url: "{{ route('admin.inventory.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend() {
                    $('#saveInventory').prop('disabled', true).text('Saving...');
                },
                success(res) {
                    alert(res.message);
                    location.reload();
                },
                error(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $('.is-invalid').removeClass('is-invalid');
                        $('.invalid-feedback').remove();

                        $.each(errors, function(key, msgs) {

                            // items.1.mobile → items[1][mobile]
                            let fieldName = key
                                .replace(/\.(\d+)\./g, '[$1][')
                                .replace(/\./g, ']') + ']';

                            let field = $('[name="' + fieldName + '"]');

                            if (field.length) {
                                field.addClass('is-invalid');
                                field.after(`<div class="invalid-feedback">${msgs[0]}</div>`);
                            } else {
                                console.warn('Field not found:', fieldName);
                            }
                        });
                    } else {
                        alert('Server error');
                    }
                },
                complete() {
                    $('#saveInventory').prop('disabled', false).text('Save Entry');
                }
            });
        });
    </script>
@endsection
