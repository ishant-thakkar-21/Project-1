{{-- @extends('layouts/layoutMaster') --}}
@extends('admin.layouts.app')


{{-- @section('vendor-style') --}}
<link rel="stylesheet" href="{{asset('admin/assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('admin/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css')}}" />
<link rel="stylesheet" href="{{asset('admin/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css')}}" />
<link rel="stylesheet" href="{{asset('admin/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css')}}" />
<link rel="stylesheet" href="{{asset('admin/assets/vendor/libs/pickr/pickr-themes.css')}}" />
{{-- @endsection --}}

@section('content')
<div class="container-xxl flex-grow-1 mt-2">
    <div class="row flex-md-row justify-content-between align-items-start align-items-md-center mb-2">
        <div class="col-6 col-md-9 col-sm-9 col-xl-9">
            <h4 class="mb-1 mt-3">Manage User</h4>
        </div>
    </div>
    <form id="userForm" enctype="multipart/form-data" action="{{ route('users-list.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card p-3">
            <div class="driver-sec pb-2">
                <div class="row">
                    <!-- Full Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="name">Name</label>
                        <input type="text" value="{{ old('name', $user->name) }}" id="name" name="name" class="form-control" placeholder="Full Name" />
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    </div>
    
                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" placeholder="Email" class="form-control" />
                        
                    </div>
                

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="phone_number">Phone Number</label>
                        <input type="number" name="phone_number" id="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="phone_number" class="form-control" />
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="profile_pic">Profile Pic</label>
                        <input class="form-control" type="file" id="profile_pic" name="profile_pic" accept="application/pdf,image/*">
                    </div>
    
                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" name="password" id="password" placeholder="Password" class="form-control" />
                    </div>
    
                    <!-- Confirm Password -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="confirm-password">Confirm Password</label>
                        <input type="password" name="confirm-password" id="confirm-password" placeholder="Confirm Password" class="form-control" />
                    </div>
    
                    <!-- Role -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="roles">Role</label>
                        <select name="roles[]" id="roles" class="form-control">
                            <option value="role" disabled>Select Role</option>
                            @foreach($roles as $key => $value)
                            <option value="{{ $key }}" {{ in_array($key, $userRole) ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                        </select>
                    </div>
    
                    <!-- Submit Button -->
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    

    
    
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{asset('admin/assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('admin/assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('admin/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js')}}"></script>
<script src="{{asset('admin/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js')}}"></script>
<script>
// $(document).ready(function () {
//     $('#userForm').on('submit', function (e) {
//         e.preventDefault();

//         let formData = new FormData(this); 
//         let updateUrl = "{{ route('users-list.update', $user->id) }}";

//         $.ajaxSetup({
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             }
//         });

//         $.ajax({
//             url: updateUrl,
//             type: 'POST',
//             data: formData,
//             processData: false,
//             contentType: false,
//             success: function (response) {
//                 Swal.fire({
//                     icon: 'success',
//                     title: 'Updated Successfully!',
//                     text: response.message,
//                     customClass: {
//                         confirmButton: 'btn btn-success'
//                     }
//                 }).then((result) => {
//                     if (result.isConfirmed) {
//                         window.location.href = "{{ route('users-list.index') }}";
//                     }
//                 });
//             },
//             error: function (xhr, status, error) {
//                 console.log(xhr.message);
//                 Swal.fire({
//                     title: 'Update Failed!',
//                     text: 'There was an issue updating the record.',
//                     icon: 'error',
//                     customClass: {
//                         confirmButton: 'btn btn-danger'
//                     }
//                 });
//                 console.log(xhr.responseText);
//             }
//         });
//     });

//     // Initialize date pickers
//     $('#certificate-expiry-date, #driver-license-expiry-date').flatpickr({
//         dateFormat: 'm/d/Y'
//     });
// });
$(document).ready(function () {
    $('#userForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);
        let updateUrl = "{{ route('users-list.update', $user->id) }}";

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: updateUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated Successfully!',
                    text: response.message,
                    customClass: {
                        confirmButton: 'btn btn-success'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('users-list.index') }}";
                    }
                });
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    // Clear previous errors
                    $('.text-danger').remove();
                    // Display new validation errors
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        let inputField = $(`[name="${key}"]`);
                        if (inputField.length) {
                            inputField.after(`<span class="text-danger">${value[0]}</span>`);
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Update Failed!',
                        text: 'There was an issue updating the record.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-danger'
                        }
                    });
                }
            }
        });
    });
});

</script>
@endsection
