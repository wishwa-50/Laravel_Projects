@extends('layouts.master')
@section('title')

@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Customers
        @endslot
        @slot('title')
            Create
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Create Customer</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST" action="{{ route('customer.customers.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">
                                    Branch</label>
                                <select class="form-control" id="branch_id" name="branch_id">
                                    <option value="">--Select One--</option>
                                    @foreach ($branch as $item)
                                        <option value="{{ $item->id }}">{{ $item->code }} {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">City</label>
                                <select class="form-control" id="city" name="city">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Postal Code
                                </label>
                                <input type="text" class="form-control col-md-4" id="postal_code" name="postal_code"
                                       maxlength="12"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">G/S Division Name
                                </label>
                                <input type="text" class="form-control col-md-4" id="g_s_division_name"
                                       name="g_s_division_name" maxlength="12"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">NIC
                                </label>
                                <input type="text" class="form-control col-md-4" id="nic" name="nic" maxlength="12"/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Title
                                </label>
                                <select class="form-control" id="title" name="title">
                                    <option value="">--Select One--</option>
                                    <Option value="Mr">Mr</Option>
                                    <option value="Mrs">Mrs</option>
                                    <option value="Miss">Miss</option>
                                    <option value="Ms">Ms</option>
                                    <option value="Sir">Sir</option>
                                    <option value="Dr">Dr</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Full Name
                                </label>
                                <input type="text" class="form-control col-md-4" id="full_name" name="full_name"/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Name With Initial
                                </label>
                                <input type="text" class="form-control col-md-4" readonly id="name_with_initial"
                                       name="name_with_initial"/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Gender
                                </label>
                                <select class="form-control" id="gender" name="gender">
                                    <option value="">--Select One--</option>
                                    <Option value="male">Male</Option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Date of Birth</label>
                                <input type="date" class="form-control col-md-4" id="dob" name="dob"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Religion
                                </label>
                                <select class="form-control" id="religion" name="religion">
                                    <option value="">--Select One--</option>
                                    <Option value="Buddhism">Buddhism</Option>
                                    <option value="Islam">Islam</option>
                                    <option value="Hinduism">Hinduism</option>
                                    <option value="Christianity">Christianity</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Nationality
                                </label>
                                <select class="form-control" id="nationality" name="nationality">
                                    <Option value="Sri Lankan">Sri Lankan</Option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Prmanent Address
                                </label>
                                <input type="text" class="form-control col-md-4" id="permanent_address"
                                       name="permanent_address"/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Residential Address
                                </label>
                                <input type="text" class="form-control col-md-4" id="residential" name="residential"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Marital Status
                                </label>
                                <select class="form-control" id="marital_status" name="marital_status">
                                    <option value="">--Select One--</option>
                                    <Option value="single">Single</Option>
                                    <option value="married">Married</option>
                                    <option value="unmarried">Unmarried</option>
                                    <option value="widowed">Widowed</option>
                                    <option value="divorced">Divorced</option>
                                    <option value="separated">Separated</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Mobile No
                                </label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Land Line No
                                </label>
                                <input type="text" class="form-control col-md-4" id="land_line" name="land_line"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Photo
                                </label>
                                <input type="file" class="form-control col-md-4" id="image" name="image"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Joining Dete
                                </label>
                                <input type="date" class="form-control col-md-4" id="joining_date" name="joining_date"/>
                            </div>
                        </div>
                        <br/>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <button type="button" class="btn btn-success" id="submitFormBtn">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            let debounceTimer;
            document.getElementById('full_name').addEventListener('keyup', function (event) {
                var full_name = $('#full_name').val();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    $.ajax({
                        url: '/customer/get_name_withi_initial',
                        type: 'get',
                        data: {
                            full_name: full_name
                        },
                        dataType: 'json',
                        success: function (response) {
                            console.log(response);
                            $('#name_with_initial').val(response.data);
                        },
                        error: function (xhr, status, error) {
                            console.log(error);
                        }

                    });
                }, 400);
            });
        });

        $("#submitFormCustomer").click(function () {
            // Clear previous error messages and styling
            $('.text-danger').remove();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            // Get the native DOM element using document.getElementById
            var formData = new FormData(document.getElementById('submitForm'));

            $.ajax({
                type: 'POST',
                url: $('#submitForm').attr('action'),
                data: formData,
                dataType: 'json',
                contentType: false,
                processData: false,
                success: function (response) {
                    let customer_id = response.customer.id;
                    let customer_code = response.customer.code;
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true,
                    }).then(() => {
                        window.location.href = '/business_loan/guarantor_details?param=1&customer_code=' + customer_code + '&customer_id=' + customer_id;
                    });
                },
                error: function (xhr, status, error) {
                    if (xhr.status === 422) {
                        // Handle validation errors
                        var errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function (key, value) {
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] + '</div>');
                            });
                        }
                    } else if (xhr.status === 500) {
                        var errorMessage = xhr.responseJSON
                            .message; // Assuming the server sends an error message in the response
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

                        });
                    }
                },
                complete: function () {

                }
            });
        });
    </script>
@endsection
