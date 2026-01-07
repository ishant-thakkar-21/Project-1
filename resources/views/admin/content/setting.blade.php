@extends('admin.layouts.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Account Settings /</span> Account</h4>

    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top mb-4">
                <ul class="nav nav-pills mb-3" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-profile" aria-controls="navs-pills-profile" aria-selected="true"> <i class="ti-xs ti ti-users me-1"></i> Profile </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-security" aria-controls="navs-pills-security" aria-selected="false"> <i class="ti-xs ti ti-lock me-1"></i> Security </button>
                    </li>
                </ul>
                <div class="tab-content" style="padding: 0px;">
                    <div class="tab-pane fade show active" id="navs-pills-profile" role="tabpanel">
                        <div class="card">
                            <h5 class="card-header">Profile Details</h5>
                            <!-- Account -->
                            <hr class="my-0" />
                            <div class="card-body">
                                <form id="formAccountSettings" method="GET" onsubmit="return false">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label for="username" class="form-label">Username</label>
                                            <input class="form-control" type="text" id="username" name="username" value="{{ Auth::user()->name }}" placeholder="Enter Username" autofocus />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="email" class="form-label">E-mail</label>
                                            <input class="form-control" type="text" id="email" name="email" value="{{ Auth::user()->email }}" placeholder="Enter Email"/>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                        <button type="reset" class="btn btn-label-secondary">Cancel</button>
                                    </div>
                                </form>
                            </div>
                            <!-- /Account -->
                        </div>
                    </div>
                    <div class="tab-pane fade" id="navs-pills-security" role="tabpanel">
                        <!-- Change Password -->
                        <div class="card">
                            <h5 class="card-header">Change Password</h5>
                            <hr class="my-0" />
                            <div class="card-body">
                                <form id="formPasswordSettings" method="GET" onsubmit="return false">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3 col-md-6 form-password-toggle">
                                            <label class="form-label" for="current_password">Current Password</label>
                                            <div class="input-group input-group-merge">
                                                <input class="form-control" type="password" name="current_password" id="current_password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-3 col-md-6 form-password-toggle">
                                            <label class="form-label" for="new_password">New Password</label>
                                            <div class="input-group input-group-merge">
                                                <input class="form-control" type="password" id="new_password" name="new_password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-md-6 form-password-toggle">
                                            <label class="form-label" for="confirm_password">Confirm New Password</label>
                                            <div class="input-group input-group-merge">
                                                <input class="form-control" type="password" name="confirm_password" id="confirm_password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                            </div>
                                        </div>
                                        <div>
                                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                            <button type="reset" class="btn btn-label-secondary">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--/ Change Password -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>    
@endsection

@section('script')
    <script>
        const phone_number = document.querySelector('#phone_number'),
        zipCode = document.querySelector('#zipCode');
        // Phone Mask
        if (phone_number) {
            new Cleave(phone_number, {
                phone: true,
                phoneRegionCode: 'US'
            });
        }
        
        // Pincode
        if (zipCode) {
            new Cleave(zipCode, {
                delimiter: '',
                numeral: true
            });
        }

        // Update/reset user image of account page
        let accountUserImage = document.getElementById('uploadedAvatar');
        const fileInput = document.querySelector('.account-file-input'),
        resetFileInput = document.querySelector('.account-image-reset');

        if (accountUserImage) {
            const resetImage = accountUserImage.src;
            fileInput.onchange = () => {
                if (fileInput.files[0]) {
                    accountUserImage.src = window.URL.createObjectURL(fileInput.files[0]);
                }
            };
            resetFileInput.onclick = () => {
                fileInput.value = '';
                accountUserImage.src = resetImage;
            };
        }

        document.addEventListener('DOMContentLoaded', function (e) {
            (function () {
                const formAccSettings = document.querySelector('#formAccountSettings');
                // Form validation for Add new record
                if (formAccSettings) {
                    const fv = FormValidation.formValidation(formAccSettings, {
                        fields: {
                            username: {
                                validators: {
                                    notEmpty: {
                                        message: 'Please enter username.'
                                    }
                                }
                            },
                            email: {
                                validators: {
                                    notEmpty: {
                                        message: 'Please enter email.'
                                    }
                                }
                            }
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap5: new FormValidation.plugins.Bootstrap5({
                                eleValidClass: '',
                                rowSelector: '.col-md-6'
                            }),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                            // Submit the form when all fields are valid
                            // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                            autoFocus: new FormValidation.plugins.AutoFocus()
                        },
                        init: instance => {
                            instance.on('plugins.message.placed', function (e) {
                                if (e.element.parentElement.classList.contains('input-group')) {
                                    e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
                                }
                            });
                        }
                    }).on('core.form.valid', function () {
                        // adding or updating user when form successfully validate
                        $.ajax({
                            data: new FormData($('#formAccountSettings').get(0)),
                            url: "{{ route('setting.store') }}",
                            type: 'POST',
                            processData: false,
                            contentType: false,
                            success: function (status) {

                                // sweetalert
                                Swal.fire({
                                    icon: 'success',
                                    title: `Successfully ${status}!`,
                                    text: `Profile ${status} Successfully.`,
                                    customClass: {
                                        confirmButton: 'btn btn-success'
                                    }
                                });
                            },
                            error: function (err) {
                                Swal.fire({
                                    title: 'Duplicate Entry!',
                                    text: 'Your title should be unique.',
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'btn btn-success'
                                    }
                                });
                            }
                        });
                    });
                }

                const formChangePass = document.querySelector('#formPasswordSettings');
                // Form validation for Change password
                if (formChangePass) {
                    const fv = FormValidation.formValidation(formChangePass, {
                        fields: {
                            current_password: {
                                validators: {
                                    notEmpty: {
                                        message: 'Please current password'
                                    },
                                    stringLength: {
                                        min: 8,
                                        message: 'Password must be more than 8 characters'
                                    }
                                }
                            },
                            new_password: {
                                validators: {
                                    notEmpty: {
                                        message: 'Please enter new password'
                                    },
                                    stringLength: {
                                        min: 8,
                                        message: 'Password must be more than 8 characters'
                                    }
                                }
                            },
                            confirm_password: {
                                validators: {
                                    notEmpty: {
                                        message: 'Please confirm new password'
                                    },
                                    identical: {
                                        compare: function () {
                                            return formChangePass.querySelector('[name="new_password"]').value;
                                        },
                                        message: 'The password and its confirm are not the same'
                                    },
                                    stringLength: {
                                        min: 8,
                                        message: 'Password must be more than 8 characters'
                                    }
                                }
                            }
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap5: new FormValidation.plugins.Bootstrap5({
                                eleValidClass: '',
                                rowSelector: '.col-md-6'
                            }),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                            // Submit the form when all fields are valid
                            // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                            autoFocus: new FormValidation.plugins.AutoFocus()
                        },
                        init: instance => {
                            instance.on('plugins.message.placed', function (e) {
                                if (e.element.parentElement.classList.contains('input-group')) {
                                e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
                                }
                            });
                        }
                    }).on('core.form.valid', function () {
                        // adding or updating user when form successfully validate
                        $.ajax({
                            data: new FormData($('#formPasswordSettings').get(0)),
                            url: "{{ route('setting.password-update') }}",
                            type: 'POST',
                            processData: false,
                            contentType: false,
                            success: function (status) {
                                console.log(status);
                                if(status.status == 1)
                                {
                                    // sweetalert
                                    Swal.fire({
                                        icon: 'success',
                                        title: `Successfully Updated!`,
                                        text: `Passowrd Updated Successfully.`,
                                        customClass: {
                                            confirmButton: 'btn btn-success'
                                        }
                                    });
                                    $('#formPasswordSettings').trigger("reset");
                                }
                                else
                                {
                                    // sweetalert
                                    Swal.fire({
                                        title: 'Password do not match.',
                                        text: 'Your current password does not matches with the password.',
                                        icon: 'error',
                                        customClass: {
                                            confirmButton: 'btn btn-success'
                                        }
                                    });
                                }
                            },
                            error: function (err) {
                                console.log(err);
                                // sweetalert
                                Swal.fire({
                                    title: 'Password do not match.',
                                    text: 'Your current password does not matches with the password.',
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'btn btn-success'
                                    }
                                });
                            }
                        });
                    });
                }
            })();
        });
    </script>
@endsection