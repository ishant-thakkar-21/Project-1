@extends('admin.layouts.app')
@section('content')
<div class="container-xxl flex-grow-1 mt-2">
    <div class="row flex-md-row justify-content-between align-items-start align-items-md-center mb-2">
        <div class="col-6 col-md-9 col-sm-9 col-xl-9">
            <h4 class="mb-1 mt-3">Users List</h4>
        </div>
        <div class="col-6 col-md-3 col-sm-3 col-xl-3 text-end">
            @can('user-create')
            <a class="btn btn-secondary add-new btn-primary ms-2 ms-sm-0 waves-effect waves-light"
                href="{{ route('users-list.create') }}">Add User</a>
            @endcan

                {{-- <button type="button" class="btn btn-secondary add-new btn-primary ms-2 ms-sm-0 waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#driverModal">
                    Add Driver
                </button> --}}
            </div>
    </div>
    <div class="card">
        <div class="card-datatable table-responsive">
            <table class="table border-top" id="datatables-user">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Profile Pic</th>
                        <th>Roles</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalLabel">Customer Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- User details will be displayed here -->
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">Delete Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete Customer?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    Yes
                </button>
            </div>
        </div>
    </div>
</div>
<input type="hidden" value="{{url('/')}}" id="url" name="url">
@endsection
@section('script')
<script>
 
// ajax setup
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
}, 300);

// table serverside
var table = $('#datatables-user').DataTable({
    processing: true,
    serverSide: true,
    destroy: true,
    ordering: true,
    lengthMenu: [
        [10, 25, 50, -1],
        [10, 25, 50, 'All'],
    ],
    ajax: {
        url: "{{ route('users-list.index') }}",
        type: "GET",
    },
    columns: [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false
        },
        {
            data: 'name',
            name: 'name'
        },
        {
            data: 'email',
            name: 'email'
        },
        { 
            data: 'profile_pic', 
            name: 'profile_pic'
        },
        {
            data: 'role',
            name: 'role'
        },
        {
            data: 'action',
            name: 'action'
        }
    ],
    order: [
        [0, "desc"]
    ],
    language: {
        sLengthMenu: '_MENU_',
        search: '',
        searchPlaceholder: 'Search'
    }
});


$(document).ready(function() {
    $(document).on('click', '.delete-record', function(e) {
        e.preventDefault();

        let recordId = $(this).data('id'); 
        let deleteUrl = "{{ route('users-list.destroy', ':id') }}".replace(':id',
            recordId);

        Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: deleteUrl,
                    type: 'DELETE',
                    success: function(response) {
                        // Show success message
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'The record has been deleted.',
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-success'
                            }
                        });
                        table.ajax.reload(null, false);
                        // Remove the row from the table
                    },
                    error: function(xhr) {
                        // Show error message
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while deleting the record.',
                            icon: 'error',
                            customClass: {
                                confirmButton: 'btn btn-danger'
                            }
                        });
                        console.log(xhr.responseText); // Debugging
                    }
                });
            }
        });
    });
});
</script>
@endsection