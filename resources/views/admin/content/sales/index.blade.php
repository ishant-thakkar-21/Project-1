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

        {{-- Header --}}
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                <i class="ti ti-shopping-cart text-primary"></i> Sales List
            </h5>
            <a href="{{ route('sales') }}" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-plus me-1"></i> Add Sale
            </a>
        </div>

        {{-- Table --}}
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="salesTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Mobile</th>
                            <th>Total Qty</th>
                            <th>Total Amount</th>
                            <th>Action</th>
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
$('#salesTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('admin.sales.data') }}",
    columns: [
        { data: 'DT_RowIndex', orderable:false, searchable:false },
        { data: 'date' },
        { data: 'customer_name' },
        { data: 'mobile' },
        { data: 'total_qty' },
        { data: 'total_amount' },
        { data: 'action', orderable:false, searchable:false }
    ],
    order: [[0, 'desc']]
});
</script>
@endsection
