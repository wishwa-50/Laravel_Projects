@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('build/libs/@simonwep/pickr/themes/classic.min.css') }}" />
    <!-- 'classic' theme -->
    <link rel="stylesheet" href="{{ URL::asset('build/libs/@simonwep/pickr/themes/monolith.min.css') }}" />
    <!-- 'monolith' theme -->
    <link rel="stylesheet" href="{{ URL::asset('build/libs/@simonwep/pickr/themes/nano.min.css') }}" /> <!-- 'nano' theme -->
    <style>
        .enlarge-on-hover {
            transition: transform 0.3s ease-in-out;
            /* Add a smooth transition effect */
        }

        .enlarge-on-hover:hover {
            transform: scale(10);
            /* Enlarge the image on hover */
        }

        tr.inactive-user {
            background-color: #280206;
            /* or any other styling to indicate that the row is inactive */
            color: #e8d5d5;
            /* set text color accordingly */
        }
    </style>
@endsection
@section('title')
    Users
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Common
        @endslot
        @slot('title')
            Users
        @endslot
    @endcomponent
    <div class="modal fade" data-bs-backdrop="static" id="addUser" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
        aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.users.store') }}" class="row g-3"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="text-center">
                            <div class="position-relative d-inline-block">
                                <div class="position-absolute bottom-0 end-0 form-group">
                                    <label for="company-logo-input" class="mb-0" data-bs-toggle="tooltip"
                                        data-bs-placement="right" title="Select Image">
                                        <div class="avatar-xs cursor-pointer">
                                            <div class="avatar-title bg-light border rounded-circle text-muted">
                                                <i class="ri-image-fill"></i>
                                            </div>
                                        </div>
                                    </label>
                                    <input class="form-control d-none" value="" id="company-logo-input" type="file"
                                        accept="image/png, image/gif, image/jpeg" name="avatar"
                                        onchange="displayImage(this)">
                                </div>
                                <div class="avatar-lg p-1">
                                    <div class="avatar-title bg-light rounded-circle">
                                        <img src="{{ URL::asset('build/images/users/avatar-2.jpg') }}" alt=""
                                            class="avatar-md rounded-circle object-cover" id="photo-preview">
                                    </div>
                                </div>
                            </div>
                            <h5 class="fs-13 mt-3">Profile Photo</h5>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="fullName" class="form-label">Full Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="fullName" placeholder="Enter your name"
                                name="full_name" onblur="nameToInitial(this)">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="nameWithInitials" class="form-label">Name With initials</label>
                            <input type="text" class="form-control" id="nameWithInitials" name="name_with_initials"
                                readonly>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="nic" class="form-label">NIC<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="nic" placeholder="Nic" name="nic">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="email" class="form-label">Email<span class="text-danger"> *</span></label>
                            <input type="email" class="form-control" id="email" placeholder="Email" name="email">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="contactNo" class="form-label">Contact No<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="contactNo"
                                placeholder="Contact No (without country code)" name="contact_no">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="dob" class="form-label">Date Of Birth</label>
                            <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                name="dob" id="dob" placeholder="Date Of Birth">
                        </div>
                        <div class="col-12 form-group">
                            <label for="inputAddress" class="form-label">Address<span class="text-danger">
                                    *</span></label>
                            <textarea type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" rows="2"
                                name="address"></textarea>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="inputState" class="form-label">Designation<span class="text-danger">
                                    *</span></label>
                            <select id="designationId" class="js-select2" name="designation_id">
                                <option value="">choose</option>
                                @foreach ($designations as $key => $designation)
                                    <option value="{{ $designation->id }}">{{ $designation->code }} -
                                        {{ $designation->designation }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="joiningDate" class="form-label">Joining Date</label>
                            <input type="text" class="form-control flatpickr-input joiningDate"
                                data-provider="flatpickr" data-alt-input="true" name="joining_date" id="joiningDate"
                                placeholder="Joining Date">
                        </div>
                        <div class="col-md-6 form-group Password">
                            <label for="password" class="form-label">Password <span class="text-danger"> *</span></label>
                            <input type="password" class="form-control" id="password" placeholder="Password"
                                name="password">
                        </div>
                        <div class="col-md-6 form-group Password">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                placeholder="Confirm Password" name="password_confirmation">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="inputState" class="form-label">Role<span class="text-danger"> *</span></label>
                            <select id="rolesId" class="js-select2" name="roles">
                                <option value="">Choose User Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="inputState" class="form-label">Branch<span
                              class="text-danger"> *</span></label>
                               <select class="form-control js-select2" name="branch_id[]" id="branch_id" multiple>
                                  @foreach($branches as $branch)
                                  <option value="{{$branch->id}}">{{$branch->name}}</option>
                                  @endforeach
                               </select>
                        </div>
                        <div class="modal-footer btnShow">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Add
                                User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{--    @can('admin-view-user') --}}
    <div class="row">
        <div class="col-lg-3">
            <div class="hstack gap-2 mb-2 flex-wrap">
                @can('admin-common-user-create')
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#addUser"
                        data-bs-whatever="@mdo" id="add">Add New User
                    </button>
                @endcan
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Users</h4>
                </div><!-- end card header -->
                <div class="card-body ">
                    <table class="table table-striped hover table-borderless table-card data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Full Name</th>
                                <th scope="col">Name With Initials</th>
                                <th scope="col">Email</th>
                                <th scope="col">Designation</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Role</th>
                                <th scope="col">Created & Updated At</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    {{--    @endcan --}}
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/@simonwep/pickr/pickr.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/form-pickers.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $(document).on('blur', '#nic', function() {
            var nic = $(this).val();
            $.ajax({
                url: '{{ route('customer.get_dob') }}',
                type: 'POST',
                data: {
                    nic: nic,
                    _token: '{{ csrf_token() }}',
                },
                dataType: 'json',
                success: function(data) {
                    $('#dob').val(data.data);
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 500) {
                        var errorMessage = xhr.responseJSON.message;
                        console.log(
                        errorMessage); // Assuming the server sends an error message in the response
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                errorMessage + ' !</h4>' + '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary',
                            cancelButtonText: 'Dismiss',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            location.reload();
                        });
                    }
                }
            });
        });

        function displayImage(input) {
            var file = input.files[0];
            var imagePreview = document.getElementById('photo-preview');
            console.log(file);
            console.log(imagePreview);

            if (file) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                };

                reader.readAsDataURL(file);
            } else {
                // If no file is selected, reset the image preview
                imagePreview.src = '';
            }
        }

        function fullNameToInitials(fullName) {
            var fullName = fullName.trimEnd();
            var words = fullName.split(' ');
            var initialLetters = '';
            var initials = '';

            for (var i = 0; i < words.length - 1; i++) {
                if (words[i] !== '') {
                    initialLetters += words[i].charAt(0).toUpperCase();
                }
            }

            if (words.length > 1) {
                var lastName = words[words.length - 1];
                if (lastName !== ' ') {
                    initials = lastName.charAt(0).toUpperCase() + lastName.slice(1).toLowerCase() + ' ' + initialLetters;
                }
            }
            return initials;
        }

        function nameToInitial(val) {
            var fullName = val.value;
            document.getElementById('nameWithInitials').value = fullNameToInitials(fullName);
        }

        $(document).ready(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.users.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'user_details.full_name',
                        name: 'userDetails.full_name',
                        render: function(data) {
                            return data ? data : '-';
                        }
                    },
                    {
                        data: 'name_with_initials',
                        name: 'name_with_initials'
                    },
                    {
                        data: 'email',
                        name: 'email',
                        render: function(data) {
                            return data ? data : '-';
                        }
                    },
                    {
                        data:'designation', name:'designation',
                    },
                    {
                        data: 'branches',
                        name: 'branches',
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        width: '120px',
                        orderable: false,
                        searchable: false
                    },
                ],
            });
        });

        $('.add-new').on('click', function() {
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modalTitle').text('Add New User');
            $('.modal-footer').show();
            $('#designationId').val('').trigger('change');
            $('#branchId').val('').trigger('change');
            $('#rolesId').val('').trigger('change');
            $('.save-button').removeClass('btn-success');
            $('.password').show();
        });

        $(document).on('click', '.btnView', function() {
            try {
                var data = $(this).data('data');

                // Reset the form
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();

                // Safely access nested properties
                const userDetails = data.user_details || {};

                // Fill the form with data
                $('#fullName').val(userDetails.full_name ?? '-');
                $('#nameWithInitials').val(data.name ?? '-');
                $('#nic').val(userDetails.nic ?? '-');
                $('#email').val(data.email ?? '-');
                $('#contactNo').val(userDetails.contact_no ?? '-');
                $('#dob').val(userDetails.dob ?? '-');
                $('#departmentId').val(userDetails.department_id ?? '-');
                $('#inputAddress').val(userDetails.address ?? '-');
                $('#designationId').val(userDetails.designation_id).trigger('change');
                $('.joiningDate').val(userDetails.joining_date ?? '-');
                $('#photo-preview').attr("src", data.avatar ? '/images/' + data.avatar : '/images/default.png');
                $('#branchId').val(data.branch_id).trigger('change');

                // Handle roles array safely
                if (data.roles && data.roles.length > 0) {
                    $('#rolesId').val(data.roles[0].id).trigger('change');
                } else {
                    $('#rolesId').val('-').trigger('change');
                }
                $('#modalTitle').text('Show User Details');
                $('.modal-footer').hide();
                $('.Password').hide();
                $('#addUser').modal('show');
            } catch (error) {
                console.error('Error handling data:', error);
            }
        });


        $(document).on('click', '.btnEdit', function() {
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.Password').show();
            $('#modalTitle').text('Update User Details');
            $('.save-button').addClass('btn-success').text('Update');
            $('#addUser').modal('show');
            $('.modal-footer').show();
            try {
                var data = $(this).data('data');
                const userDetails = data.user_details || {};
                $('#submitForm').attr('action', '{{ route('admin.users.update', '') }}/' + data.id);
                $('#submitForm').append('@method('put')');
                $('#fullName').val(userDetails.full_name ?? '-');
                $('#nameWithInitials').val(data.name ?? '-');
                $('#nic').val(userDetails.nic ?? '-');
                $('#email').val(data.email ?? '-');
                $('#contactNo').val(userDetails.contact_no ?? '-');
                $('#dob').val(userDetails.dob ?? '-');
                $('#departmentId').val(userDetails.department_id ?? '-');
                $('#inputAddress').val(userDetails.address ?? '-');
                $('#designationId').val(userDetails.designation_id).trigger('change');
                $('.joiningDate').val(userDetails.joining_date ?? '-');
                $('#photo-preview').attr("src", data.avatar ? '/images/' + data.avatar : '/images/default.png');
            //  $('#branchId').val(data.branch_id).trigger('change');
                $('#rolesId').val(data.roles[0].id).trigger('change');
                console.log(data.branches);
                $('.js-select2').select2();
                var selectedBranches = [];
                $.each(data.branches, function(index, value) {
                selectedBranches.push(value.id);
                });
                $('#branch_id').val(selectedBranches).trigger('change');

            //    setTimeout(function() {
            //    $('#branchId').trigger('change');
            //    }, 500);

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
