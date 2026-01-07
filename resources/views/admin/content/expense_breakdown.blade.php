@extends('admin.layouts.app')

@section('content')
<style>
    .table td, 
    .table th {
        padding: 8px 8px !important;
    }
    /* .card-body {
        padding: 0.5rem var(--bs-card-spacer-x) !important;
    } */
    .card-header {
        padding-top: 0.25rem;
        padding-bottom: 0.25rem;
    }
</style>

<div class="container-xxl py-4">
    <div class="card shadow-sm border-0 rounded-4">

        {{-- Page Header --}}
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap">
            <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                <i class="ti ti-chart-bar text-danger"></i> Expense Breakdown
            </h5>
        </div>

        {{-- Filters --}}
        <div class="card-body border-bottom mt-3">
            <form id="filterForm" class="row g-3">

                <!-- Month Selector -->
                <div class="col-md-3">
                    <label class="form-label">Select Month</label>
                    <input type="month" name="month" id="month" class="form-control">
                </div>

                <!-- Start Date -->
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control">
                </div>

                <!-- End Date -->
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control">
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <!-- Filter Button -->
                    <button type="button" id="filterBtn"
                        class="btn btn-primary w-100"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Apply Filter">
                        <i class="ti ti-filter me-1"></i>
                    </button>

                    <!-- Reset Button -->
                    <button type="button" id="resetBtn"
                        class="btn btn-secondary w-100"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Reset Filters">
                        <i class="ti ti-refresh me-1"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- DataTable --}}
        <div class="card-body" style="padding: 0.5rem var(--bs-card-spacer-x) !important;">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="datatable-expense">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Expense Type</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Expense Details Modal (Styled like Settlement Modal) -->
<div class="modal fade" id="expenseDetailsModal" tabindex="-1" aria-labelledby="expenseDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">

                <!-- LEFT SIDE: TITLE -->
                <h5 class="modal-title d-flex align-items-center gap-2" id="expenseDetailsModalLabel">
                    <i class="ti ti-chart-bar me-1"></i>
                    <span id="expenseModalTitle">Expense Details</span>
                </h5>

                <!-- RIGHT SIDE: TOTAL AMOUNT -->
                <h5 class="mb-0">
                    Total: <span id="modalTotalAmount" class="text-success fw-bold">0.00</span>
                </h5>

                <button type="button" class="btn-close ms-3" data-bs-dismiss="modal"></button>

            </div>
            <div class="modal-body" style="margin-top: -20px;">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="expenseDetailsTable">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Party</th>
                                <th>Description</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

let table = $('#datatable-expense').DataTable({
    processing: true,
    serverSide: true,
    lengthChange: true,  
    lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
    ajax: {
        url: "{{ route('expense.breakdown') }}",
        data: function (d) {
            d.start_date = $('#start_date').val();
            d.end_date = $('#end_date').val();
            d.month = $('#month').val();
        }
    },
    columns: [
        { 
            data: 'DT_RowIndex', 
            name: 'DT_RowIndex', 
            orderable: false, 
            searchable: false 
        },
        {
            data: 'ExpenseType',
            render: function (data, type, row) {
                return `<span class="fw-bold openExpenseDetails"
                            data-type-id="${row.type_id}"
                            data-type-name="${data}"
                            style="cursor:pointer;">
                            ${data}
                        </span>`;
            }
        },
        {
            data: 'TotalAmountRaw',
            render: function(data, type, row) {
                return `<span class="fw-bold openExpenseDetails"
                            data-type-id="${row.type_id}"
                            data-type-name="${row.ExpenseType}"
                            style="cursor:pointer;">
                            ${row.TotalAmount}
                        </span>`;
            }
        }
    ],
    language: {
        emptyTable: "No expense data available"
    }
});

// Filter button click
$('#filterBtn').on('click', function() {
    table.ajax.reload();
});

$('#month').on('change', function () {
    let monthValue = $(this).val();

    if (monthValue) {
        let [year, month] = monthValue.split('-');

        // First & last day of selected month
        let startDate = `${year}-${month}-01`;
        let lastDay = new Date(year, month, 0).getDate();
        let endDate = `${year}-${month}-${String(lastDay).padStart(2, '0')}`;

        // Set and disable date fields
        $('#start_date').val(startDate).prop('disabled', true);
        $('#end_date').val(endDate).prop('disabled', true);
    } else {
        // If month cleared, re-enable dates
        $('#start_date, #end_date').val('').prop('disabled', false);
    }

    // Reload table to reflect change
    table.ajax.reload();
});

// Reset button click
$('#resetBtn').on('click', function () {
    $('#month').val('');
    $('#start_date').val('').prop('disabled', false);
    $('#end_date').val('').prop('disabled', false);
    table.ajax.reload();
});

// Prevent manual change if disabled
$('#start_date, #end_date').on('click focus', function (e) {
    if ($(this).prop('disabled')) {
        e.preventDefault();
        Swal.fire({
            icon: 'info',
            title: 'Month Selected',
            text: 'You cannot change dates manually when a month is selected.',
            confirmButtonText: 'Ok',
            customClass: {
                confirmButton: 'btn btn-primary me-2'
            },
            buttonsStyling: false
        });
    }
});

document.getElementById("month").addEventListener("focus", function() {
    this.showPicker();
});

document.getElementById("month").addEventListener("click", function() {
    this.showPicker();
});

document.getElementById("start_date").addEventListener("focus", function() {
    this.showPicker();
});

document.getElementById("start_date").addEventListener("click", function() {
    this.showPicker();
});

document.getElementById("end_date").addEventListener("focus", function() {
    this.showPicker();
});

document.getElementById("end_date").addEventListener("click", function() {
    this.showPicker();
});

let detailTable = null;

$(document).on('click', '.openExpenseDetails', function () {
    
    let typeId = $(this).data('type-id');
    let typeName = $(this).data('type-name');

    // Set Modal Title
    $('#expenseModalTitle').text(typeName + " - Expense Details");

    // Show modal
    $('#expenseDetailsModal').modal('show');

    // Destroy previous instance
    if ($.fn.DataTable.isDataTable('#expenseDetailsTable')) {
        $('#expenseDetailsTable').DataTable().clear().destroy();
    }

    // Load new datatable
    detailTable = $('#expenseDetailsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ url('admin/expense/details') }}/" + typeId,
            data: function (d) {
                d.month = $('#month').val();
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
            },
            dataSrc: function (json) {
                $('#modalTotalAmount').text(json.totalAmount);
                return json.data;
            }
        },
        columns: [
            { data: "DT_RowIndex", orderable: false, searchable: false },
            { data: "date" },
            { data: "party_name" },
            { data: "description" },
            { data: "amount" }
        ]
    });
});
</script>
@endsection
