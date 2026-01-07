@extends('admin.layouts.app')

@section('content')
    <style>
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 4px;
        }

        .form-control,
        .form-select {
            font-size: 0.9rem;
            border-radius: 6px;
        }

        .card {
            border-radius: 10px;
        }

        .card-header {
            padding: 14px 20px;
        }

        .card-body {
            padding: 20px;
        }

        .repeater-row {
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;

            padding-right: 12px !important;
            /* 👈 IMPORTANT */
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
                    Add Passbook Configuration
                </h5>
            </div>

            {{-- FORM --}}
            <form class="card-body" id="configForm">
                @csrf

                <div class="col-md-12 mt-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control amount-field" placeholder="Enter Name">
                    <span class="text-danger" id="name_error"></span>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        Save Devices
                    </button>
                </div>

            </form>
        </div>

        <div class="card border shadow-sm mt-3">
            <div class="card shadow-sm border-0 rounded-4">
                {{-- Page Header --}}
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="ti ti-database text-primary me-1"></i> Passbook Configurations
                    </h5>
                </div>

                {{-- Card Table --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="configTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($config as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->status == '1' ? 'Active' : 'Inactive' }}</td>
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
        $(document).ready(function() {

            var table = $('#configTable').DataTable({
                processing: true,
            });

            $('#configForm').on('submit', function(e) {
                e.preventDefault();

                // Clear previous error messages
                $('#config_error').text('');

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ route('admin.passbook.store') }}",
                    method: "POST",
                    data: formData,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == true) {
                            alert(response.message);
                            window.location.reload();
                            $('#configForm')[0].reset();
                        } else {
                            let errors = response.errors;
                            $.each(errors, function(key, value) {
                                $('#' + key + '_error').text(value[0]);
                            });
                        }
                    },
                });
            });
        });
    </script>
@endsection
