@extends('admin.layouts.app')

@section('content')
    <style>
        .table td,
        .table th {
            padding: 8px 8px !important;
        }

        .card-header {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
        }
    </style>
    <div class="container-xxl py-4">
        <div class="card shadow-sm border-0 rounded-4">
            {{-- Page Header --}}
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="ti ti-users text-primary"></i> Inventory List
                </h5>
                <a href="{{ route('admin.inventory.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="ti ti-plus me-1"></i> Add Inventory
                </a>
            </div>

            {{-- Card Table --}}
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="inventoryTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var table = $('#inventoryTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.inventory.data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'purchase_date'
                },
                {
                    data: 'category'
                },
                {
                    data: 'item'
                },
                {
                    data: 'qty'
                },
                {
                    data: 'price'
                },
                {
                    data: 'total'
                }
            ],
            order: [
                [0, 'desc']
            ]
        });
    </script>
@endsection
