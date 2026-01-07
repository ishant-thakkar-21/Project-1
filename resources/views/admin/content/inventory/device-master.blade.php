@extends('admin.layouts.app')

@section('content')
    <style>
        .card {
            border-radius: 10px;
        }

        .card-header {
            padding: 12px 16px;
        }

        .card-body {
            padding: 16px;
        }

        /* VALUE GRID */
        .values-row {
            margin-bottom: 10px;
        }

        .value-col {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .value-col .btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #addValue {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .add-btn-wrap {
            display: flex;
            align-items: flex-end;
            height: 100%;
        }

        .table td,
        .table th {
            padding: 8px 8px !important;
        }

        .card-header {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
        }
    </style>

    <div class="container-xxl py-3">
        <div class="card border shadow-sm mb-3">

            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-bold">
                    <i class="ti ti-database text-primary me-1"></i>
                    Device Master
                </h6>
            </div>

            <form class="card-body" id="deviceMasterForm">
                @csrf
                <input type="hidden" name="type" id="hiddenType">
                {{-- TYPE + ADD --}}
                <div class="row gx-2 align-items-end mt-2">
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select id="typeSelect" class="form-select">
                            <option value="">Select Type</option>
                            <option value="company">Company Name</option>
                            <option value="model">Model Name</option>
                            <option value="storage">Storage</option>
                            <option value="color">Color</option>
                            <option value="part_code">Part Code</option>
                            <option value="product_code">Product Code</option>
                            <option value="supplier">Supplier Name</option>
                            <option value="condition">Condition</option>
                        </select>
                    </div>

                    <div class="col-md-2 add-btn-wrap">
                        <button type="button" class="btn btn-success btn-sm" id="addValue">
                            <i class="ti ti-plus"></i>
                        </button>
                    </div>
                </div>

                {{-- VALUES --}}
                <div id="valuesArea" class="mt-3"></div>

                {{-- ACTION --}}
                <div class="text-end mt-4">
                    <button class="btn btn-primary px-4">
                        Save
                    </button>
                </div>

            </form>
        </div>

        <div class="card border shadow-sm">
            <div class="card shadow-sm border-0 rounded-4">
                {{-- Page Header --}}
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="ti ti-database text-primary me-1"></i> Device Master List
                    </h5>
                </div>

                {{-- Card Table --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="inventoryTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Type</th>
                                    <th>Value</th>
                                    <th>Company Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($deviceMaster as $key => $item)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $item->type }}</td>
                                        <td>{{ $item->value }}</td>
                                        <td>{{ $item->company_name ?? '-' }}</td>
                                        <td> <a href="">Edit</a> </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var table = $('#inventoryTable').DataTable({
            processing: true,
        });

        let currentType = null;

        /* TYPE CHANGE */
        $('#typeSelect').on('change', function() {
            currentType = $(this).val();
            $('#valuesArea').html('');

            if (currentType) {
                addValue(); // default one input
            }
        });

        /* ADD VALUE */
        $('#addValue').on('click', function() {
            if (!currentType) {
                alert('Please select Type first');
                return;
            }
            addValue();
        });

        /* REMOVE VALUE */
        $(document).on('click', '.removeValue', function() {

            let $valuesArea = $('#valuesArea');
            let totalInputs = $valuesArea.find('.value-col').length;

            if (totalInputs === 1) {
                alert('At least one value is required');
                return;
            }

            let $col = $(this).closest('.value-col');
            let $row = $col.closest('.values-row');

            $col.remove();

            if ($row.find('.value-col').length === 0) {
                $row.remove();
            }
        });

        /* ADD VALUE */
        function addValue() {

            let $lastRow = $('#valuesArea .values-row').last();

            if ($lastRow.length === 0 || $lastRow.find('.value-col').length >= 3) {
                $lastRow = $('<div class="row gx-2 values-row"></div>');
                $('#valuesArea').append($lastRow);
            }

            $lastRow.append(getFieldHtml(currentType));
        }

        /* FIELD GENERATOR */
        function getFieldHtml(type) {

            // MODEL TYPE → Input + Select + Minus
            if (type === 'model') {
                return `
        <div class="col-md-4 value-col">

            <select name="company_name[]"
                    class="form-select">
                <option value="">Company</option>
                <option>Apple</option>
                <option>Samsung</option>
                <option>OnePlus</option>
                <option>Vivo</option>
                <option>Oppo</option>
            </select>

            <input type="text"
                   name="model_name[]"
                   class="form-control"
                   placeholder="Model Name">

            <button type="button"
                    class="btn btn-danger btn-sm removeValue">
                <i class="ti ti-minus"></i>
            </button>

        </div>`;
            }

            // DEFAULT (company, storage, color, etc.)
            return `
    <div class="col-md-4 value-col">
        <input type="text"
               name="values[]"
               class="form-control"
               placeholder="Enter ${type.replace('_',' ')}">

        <button type="button"
                class="btn btn-danger btn-sm removeValue">
            <i class="ti ti-minus"></i>
        </button>
    </div>`;
        }

        // INIT
        $('#addValue').prop('disabled', true);

        /* TYPE CHANGE */
        $('#typeSelect').on('change', function() {
            currentType = $(this).val();
            $('#valuesArea').html('');

            if (currentType) {
                $('#addValue').prop('disabled', false);
                addValue();
            } else {
                $('#addValue').prop('disabled', true);
            }
        });


        $('#deviceMasterForm').on('submit', function(e) {
            e.preventDefault();

            if (!currentType) {
                alert('Please select type');
                return;
            }

            $('#hiddenType').val(currentType);

            let formData = $(this).serialize();

            $.ajax({
                url: "{{ route('admin.device-master.store') }}",
                type: "POST",
                data: formData,
                success: function(res) {
                    window.location.reload();
                },
                error: function(xhr) {
                    alert('Something went wrong');
                    console.log(xhr.responseText);
                }
            });
        });
    </script>
@endsection
