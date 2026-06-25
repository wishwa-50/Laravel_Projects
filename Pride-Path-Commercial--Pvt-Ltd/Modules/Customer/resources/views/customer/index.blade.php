@extends('layouts.master')
<style>
    .enlarge-on-hover {
        transition: transform 0.3s ease-in-out;
        /* Add a smooth transition effect */
    }

    .enlarge-on-hover:hover {
        transform: scale(5);
        /* Enlarge the image on hover */
    }

    /* Ensure the image stays square */
    #avatar {
        width: 150px;
        /* Adjust size as needed */
        height: 150px;
        /* Keep width and height equal for a square */
        object-fit: cover;
        border-radius: 0;
        /* No rounded corners */
    }
</style>
@section('title')
    Customers
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Customers
        @endslot
        @slot('title')
            Customers
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="customerModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">New Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{--

                    <div class="row" id="customer_inquiry_selection" style="display: none;">
                        <div class="form-group mb-3 col-md-6"  >
                            <label for="inquiry_customers" class="col-form-label text-md-end">Inquiry Customers </label>
                            <select class="form-control js-select2" id="inquiry_customers" name="inquiry_customers">
                                <option value="">--Select One--</option>
                            </select>
                        </div>
                    </div>
                    --}}
                    <form id="submitForm" method="POST" action="{{ route('customer.customers.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="customer_inquiry_id" id="customer_inquiry_id" value="">
                        <div class="image-zoom-container mb-5 text-center" style="display: none">
                            <img src="" alt="Image" class="avatar-lg enlarge-on-hover" id="avatar">
                        </div>
                        <div class="row">
                            <div class="form-group mb-3 col-md-6">
                                <label for="branch_id" class="col-form-label text-md-end">Branch <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="branch_id" name="branch_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="province_id" class="col-form-label text-md-end">Provinces <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="province_id" name="province_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="district_id" class="col-form-label text-md-end">District <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="district_id" name="district_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="city_id" class="col-form-label text-md-end">DSD <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="city_id" name="city_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="postal_code" class="col-form-label text-md-end">Postal Code</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code"
                                    placeholder="Postal Code" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="g_s_division_name" class="col-form-label text-md-end">GND(Grama
                                    Niladari)</label>
                                <select class="form-control js-select2" id="g_s_division_name" name="g_s_division_name_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="nic" class="col-form-label text-md-end">NIC <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nic" name="nic"
                                    placeholder="NIC" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="title" class="col-form-label text-md-end">Title <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="title" name="title">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="full_name" class="col-form-label text-md-end">Full Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="name_with_initial" class="col-form-label text-md-end">Name With Initial
                                    <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" readonly id="name_with_initial"
                                    name="name_with_initial" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="gender" class="col-form-label text-md-end">Gender <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="gender" name="gender">
                                    <option value="">--Select One--</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="dob" class="col-form-label text-md-end">Date of Birth</label>
                                <input type="text" class="form-control" data-provider="flatpickr"
                                    data-date-format="Y-m-d" name="dob" id="dob">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="religion" class="col-form-label text-md-end">Religion <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="religion" name="religion">
                                    <option value="">--Select One--</option>
                                    <option value="Buddhism">Buddhism</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Hinduism">Hinduism</option>
                                    <option value="Christianity">Christianity</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="nationality" class="col-form-label text-md-end">Nationality <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="nationality" name="nationality">
                                    <option value="">Choose</option>
                                    <option value="">Choose</option>
                                    <option value="Sri Lankan">Sri Lankan</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="permanent_address" class="col-form-label text-md-end">Permanent Address
                                    <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="permanent_address"
                                    name="permanent_address" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="residential" class="col-form-label text-md-end">Residential Address</label>
                                <input type="text" class="form-control" id="residential" name="residential" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="marital_status" class="col-form-label text-md-end">Marital Status <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="marital_status" name="marital_status">
                                    <option value="">--Select One--</option>
                                    <option value="single">Single</option>
                                    <option value="married">Married</option>
                                    <option value="unmarried">Unmarried</option>
                                    <option value="widowed">Widowed</option>
                                    <option value="divorced">Divorced</option>
                                    <option value="separated">Separated</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="mobile_no" class="col-form-label text-md-end">Mobile No <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mobile_no" name="mobile_no" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="land_line" class="col-form-label text-md-end">Land Line No</label>
                                <input type="text" class="form-control" id="land_line" name="land_line" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="image" class="col-form-label text-md-end">Photo</label>
                                <input type="file" class="form-control" id="image" name="image"
                                    accept="image/png, image/gif, image/jpeg" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="joining_date" class="col-form-label text-md-end">Joining Date <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" data-provider="flatpickr"
                                    data-date-format="Y-m-d" name="joining_date" id="joining_date">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="nic_frnt_image" class="col-form-label text-md-end">NIC Front Side</label>
                                <input type="file" class="form-control" id="nic_frnt_image" name="nic_frnt_image"
                                    accept="image/png, image/gif, image/jpeg" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="nic_back_image" class="col-form-label text-md-end">NIC Back Side</label>
                                <input type="file" class="form-control" id="nic_back_image" name="nic_back_image"
                                    accept="image/png, image/gif, image/jpeg" />
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Customers</h4>
                </div><!-- end card header -->
                <div class="card-body table-responsive">
                    @can('customer-customer-customer-create')
                        <button type="button" class="btn btn-primary add-new mb-4">Add Customer
                        </button>
                    @endcan
                    <table class="table table-striped table-bordered data-table" style="margin-right: 10px !important">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Code</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Image</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Name With Initials</th>
                                <th scope="col">Mobile No</th>
                                <th scope="col">Permanent Address</th>
                                <th scope="col">Marital Status</th>
                                <th scope="col">Status</th>
                                {{-- <th scope="col">Member Fee Status</th> --}}
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#image').change(function(event) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#avatar').attr('src', e.target.result);
                }
                reader.readAsDataURL(event.target.files[0]);
            });

            $.ajax({
                url: '{{ route('customer.get_admin') }}',
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    console.log(data);

                    var branch = $('#branch_id');
                    branch.empty();
                    branch.append('<option value="">--Select One--</option>');

                    $.each(data.branch, function(index, item) {
                        branch.append('<option value="' + item.id + '">' + item.code + ' - ' +
                            item.name + '</option>');
                    });

                    branch.trigger('change');

                    var provinces = $('#province_id');
                    provinces.empty();
                    provinces.append('<option value="">--Select One--</option>');
                    $.each(data.provinces, function(index, item) {
                        provinces.append('<option value="' + item.id + '">' + item.province +
                            '</option>');
                    });

                    var districts = $('#district_id');
                    districts.empty();
                    districts.append('<option value="">--Select One--</option>');
                    $.each(data.districts, function(index, item) {
                        districts.append('<option value="' + item.id + '">' + item
                            .district_name + '</option>');
                    });

                    var cities = $('#city_id');
                    cities.empty();
                    cities.append('<option value="">--Select One--</option>');
                    $.each(data.cities, function(index, item) {
                        cities.append('<option value="' + item.id + '">' + item.city_name +
                            '</option>');
                    });

                    var gnd = $('#g_s_division_name');
                    gnd.empty();
                    gnd.append('<option value="">--Select One--</option>');
                    $.each(data.gnd, function(index, item) {
                        gnd.append('<option value="' + item.id + '">' + item.gnd_name +
                            '</option>');
                    });

                    var title = $('#title');
                    title.empty();
                    title.append('<option value="">--Select One--</option>');
                    $.each(data.title, function(index, item) {
                        title.append('<option value="' + item.id + '">' + item.title +
                            '</option>');
                    });

                    // Other fields like postal_code and nic can be handled here if needed
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
            $.ajax({
                url: '{{ route('inquiry.customers') }}',
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    var inquiry_customers = $('#inquiry_customers');
                    inquiry_customers.empty();
                    inquiry_customers.append('<option value="">--Select One--</option>');

                    $.each(data.inquiry_customers, function(index, item) {
                        inquiry_customers.append(
                            '<option value="' + item.id + '" data-item=\'' + JSON.stringify(
                                item) + '\'>' +
                            item.full_name + ' - ' + item.nic + '</option>'
                        );
                    });

                    inquiry_customers.trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });

        });
    </script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('customer.customers.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'code',
                        name: 'code'
                    }, {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'nic',
                        name: 'nic'
                    }, {
                        data: 'name_with_initial',
                        name: 'name_with_initial'
                    }, {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    }, {
                        data: 'permanent_address',
                        name: 'permanent_address'
                    }, {
                        data: 'marital',
                        name: 'marital'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });

        $(document).ready(function() {
            let debounceTimer;
            $(document).on('change', '#full_name', function() {
                var full_name = $('#full_name').val();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    $.ajax({
                        url: '/customer/get_name_withi_initial',
                        type: 'get',
                        data: {
                            full_name: full_name
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log(response);
                            $('#name_with_initial').val(response.data);
                        },
                        error: function(xhr, status, error) {
                            console.log(error);
                        }
                    });
                }, 400);
            });
        });

        $(document).on('change', '#nic', function() {
            var nic = $(this).val();
            if (nic != '') {
                $.ajax({
                    url: '{{ route('customer.get_dob') }}',
                    type: 'POST',
                    data: {
                        nic: nic,
                        _token: '{{ csrf_token() }}',
                    },
                    dataType: 'json',
                    success: function(data) {
                        console.log(data.data);
                        $('#dob').val(data.data ?? '');
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
                            // Handle validation errors
                            var errors = xhr.responseJSON.errors;

                            if (errors) {
                                $.each(errors, function(key, value) {
                                    console.log(value[0]);

                                    // Check if the key is an array field
                                    if (key.includes('.')) {
                                        var parts = key.split('.');
                                        var fieldName = parts[0] + '[]';
                                        var index = parts[1];
                                        var inputField = $('#nic');
                                        inputField.addClass('is-invalid');
                                        inputField.closest('.form-group').append(
                                            '<div class="invalid-feedback">' + value[0] +
                                            '</div>'
                                        );
                                    } else {
                                        // For non-array fields
                                        var inputField = $('[name="' + key + '"]');
                                        inputField.addClass('is-invalid');
                                        inputField.closest('.form-group').append(
                                            '<div class="invalid-feedback">' + value[0] +
                                            '</div>'
                                        );
                                    }
                                });
                            }
                        } else if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON.message;
                            console.log(
                                errorMessage
                            ); // Assuming the server sends an error message in the response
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
                                $('#dob').val('');
                                $('#nic').val('');
                            });
                        }
                    }
                });
            }
        });

        $(document).on('click', '.add-new', function(e) {
            e.preventDefault();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();

            $('#nic_frnt_image').replaceWith(
                `<input type="file" class="form-control" id="nic_frnt_image" name="nic_frnt_image" accept="image/*">`
            );

            $('#nic_back_image').replaceWith(
                `<input type="file" class="form-control" id="nic_back_image" name="nic_back_image" accept="image/*">`
            );

            // Remove hidden download links
            $("#nic_front_download").remove();
            $("#nic_back_download").remove();

            $('#modalTitle').text('Create New Customer');

            @if (!auth()->user()->hasRole('super_admin'))
                $('#branch_id').val('{{ auth()->user()->branch_id }}').trigger('change');
            @endif
            $('.image-zoom-container').hide();
            $('#customerModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
            $('#avatar').hide();
            $('#submitForm input[name="_method"][value="PUT"]').remove();
            $('#submitForm').attr('action', '{{ route('customer.customers.store') }}');
            $('#customer_inquiry_selection').show();
            $('#varyingcontentModal').modal('show');
        });


        $(document).on('click', '.btn-show', function() {
            try {
                $('#customer_inquiry_selection').hide();
                $('.image-zoom-container').show();
                $('#customerModal').on('shown.bs.modal', function() {
                    $(this).find(
                        'input:not(#nic_frnt_image):not(#nic_back_image), select, textarea, button.save-button'
                        ).prop('disabled', true);
                });
                var data = $(this).data('data');

                // Update modal title and reset form
                $('#modalTitle').text('Show Customer');
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();

                // Set the form method and action
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('customer.customers.update', '') }}/' + data.id);

                // Set avatar
                var assetBaseUrl = "{{ asset('storage/') }}";
                $('#avatar').attr('src', assetBaseUrl + '/' + data.image);

                // Set static input values
                $('#code').val(data.code).prop('disabled', true);
                $('#nic').val(data.nic);
                $('#passport_no').val(data.passport_no);
                $('#driving_license_no').val(data.driving_license_no);
                $('#title').val(data.title_id).trigger('change');
                $('#full_name').val(data.full_name);
                $('#name_with_initial').val(data.name_with_initial);
                $('#mobile_no').val(data.mobile_no);
                $('#land_line').val(data.land_line);
                $('#permanent_address').val(data.permanent_address);
                $('#residential').val(data.residential);
                $('#dob').val(data.dob);
                $('#postal_code').val(data.postal_code);
                $('#joining_date').val(data.joining_date);

                let frontDownload = $('<a>', {
                    id: 'nic_front_download',
                    href: '#',
                    text: 'download',
                    style: 'display:none;'
                });
                let backDownload = $('<a>', {
                    id: 'nic_back_download',
                    href: '#',
                    text: 'download',
                    style: 'display:none;'
                });

                $('#customerModal').append(frontDownload);
                $('#customerModal').append(backDownload);
                //NIC FRONT
                if (data.nic_front_side) {
                    let frontUrl = assetBaseUrl + '/' + data.nic_front_side;

                    $("#nic_frnt_image").replaceWith(
                        `<input type="text" class="form-control" value="${data.nic_front_side}" id="nic_frnt_image" readonly />`
                    );

                    $("#nic_front_download")
                        .attr("href", frontUrl)
                        .attr("download", data.nic + "_front_img.jpg")
                        .show();

                    $("#nic_frnt_image").click(function() {
                        $("#nic_front_download")[0].click();
                    });

                } else {
                    $("#nic_frnt_image").val("");
                }

                // NIC Back
                if (data.nic_back_side) {
                    let backUrl = assetBaseUrl + '/' + data.nic_back_side;

                    $("#nic_back_image").replaceWith(
                        `<input type="text" class="form-control" value="${data.nic_back_side}" id="nic_back_image" readonly />`
                    );

                    $("#nic_back_download")
                        .attr("href", backUrl)
                        .attr("download", data.nic + "_back_img.jpg")
                        .show();

                    $("#nic_back_image").click(function() {
                        $("#nic_back_download")[0].click();
                    });

                } else {
                    $("#nic_back_image").val("");
                }

                // Trigger dropdown population in sequence
                setTimeout(function() {
                    $('#branch_id').val(data.branch_id).trigger('change');
                }, 250);

                setTimeout(function() {
                    $('#province_id').val(data.province_id).trigger('change');
                    $('#gender').val(data.gender).trigger('change');
                    $('#religion').val(data.religion).trigger('change');
                    $('#nationality').val(data.nationality).trigger('change');
                    $('#marital_status').val(data.marital_status).trigger('change');
                }, 300);

                // Populate city dropdown based on province
                populateDropdown(
                    '/customer/get_cities', {
                        province_id: data.province_id
                    },
                    '#city_id',
                    data.city_id,
                    function() {
                        // Populate g_s_division_name after city is set
                        populateDropdown(
                            '/customer/get_gnds', {
                                city_id: data.city_id
                            },
                            '#g_s_division_name',
                            data.g_s_division_name_id
                        );
                    }
                );


                setTimeout(function() {
                    $('#g_s_division_name').val(data.g_s_division_name_id).trigger('change');
                }, 2500);

                $('#customerModal').modal('show');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('#customer_inquiry_selection').hide();
                var data = $(this).data('data');
                $('.image-zoom-container').show();

                // Enable inputs when modal is shown
                $('#customerModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });

                // Update modal title and reset form
                $('#modalTitle').text('Edit Customer');
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();

                // Update button and footer
                $('.save-button').addClass('btn-success').text('Update');
                $('.modal-footer').show();

                // Set the form method and action
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('customer.customers.update', '') }}/' + data.id);

                // Set avatar
                var assetBaseUrl = "{{ asset('storage/') }}";
                $('#avatar').attr('src', assetBaseUrl + '/' + data.image);

                // Set static input values
                $('#code').val(data.code).prop('disabled', true);
                $('#nic').val(data.nic);
                $('#passport_no').val(data.passport_no);
                $('#driving_license_no').val(data.driving_license_no);
                $('#title').val(data.title_id).trigger('change');
                $('#full_name').val(data.full_name);
                $('#name_with_initial').val(data.name_with_initial);
                $('#mobile_no').val(data.mobile_no);
                $('#land_line').val(data.land_line);
                $('#permanent_address').val(data.permanent_address);
                $('#residential').val(data.residential);
                $('#dob').val(data.dob);
                $('#postal_code').val(data.postal_code);
                $('#joining_date').val(data.joining_date);


                $('#nic_frnt_image').replaceWith(
                    `<input type="file" class="form-control" id="nic_frnt_image" name="nic_frnt_image" accept="image/*">`
                );

                $('#nic_back_image').replaceWith(
                    `<input type="file" class="form-control" id="nic_back_image" name="nic_back_image" accept="image/*">`
                );

                // Remove hidden download links
                $("#nic_front_download").remove();
                $("#nic_back_download").remove();
                // Trigger dropdown population in sequence
                setTimeout(function() {
                    $('#branch_id').val(data.branch_id).trigger('change');
                }, 250);

                setTimeout(function() {
                    $('#province_id').val(data.province_id).trigger('change');
                    $('#gender').val(data.gender).trigger('change');
                    $('#religion').val(data.religion).trigger('change');
                    $('#nationality').val(data.nationality).trigger('change');
                    $('#marital_status').val(data.marital_status).trigger('change');
                }, 300);

                // Populate city dropdown based on province
                populateDropdown(
                    '/customer/get_cities', {
                        province_id: data.province_id
                    },
                    '#city_id',
                    data.city_id,
                    function() {
                        // Populate g_s_division_name after city is set
                        populateDropdown(
                            '/customer/get_gnds', {
                                city_id: data.city_id
                            },
                            '#g_s_division_name',
                            data.g_s_division_name_id
                        );
                    }
                );


                setTimeout(function() {
                    $('#g_s_division_name').val(data.g_s_division_name_id).trigger('change');
                }, 2500);

                // Show the modal
                $('#customerModal').modal('show');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            // Preload images to ensure they are fully loaded
            var images = document.querySelectorAll('.image-zoom');
            images.forEach(function(image) {
                var src = image.getAttribute('src');
                var img = new Image();
                img.src = src;
            });
        });

        $(document).on('change', '#branch_id', function() {
            try {
                var branch_id = $(this).val();
                // $('#district_id').val('').trigger('change');
                // $('#city_id').val('').trigger('change');
                if (branch_id) {
                    $.ajax({
                        url: '/customer/get_province',
                        type: 'GET',
                        data: {
                            branch_id: branch_id
                        },
                        dataType: 'json',
                        success: function(data) {
                            var select = $('#province_id');
                            select.val(data.province.id);
                            select.trigger('change');

                            setTimeout(function() {
                                $('#district_id').val(data.district.id).trigger('change');
                            }, 500);
                            setTimeout(function() {
                                $('#city_id').val(data.cities.id).trigger('change');
                            }, 1000);

                            var select3 = $('#g_s_division_name');
                            select3.empty();
                            select3.append('<option value="">--Select One--</option>');
                            $.each(data.gnds, function(index, option) {
                                select3.append('<option value="' + option.id + '">' + option
                                    .gnd_name + '</option>');
                            });
                            select3.trigger('change')

                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                        }
                    });
                }
            } catch (error) {
                console.error('Error processing branch change:', error);
            }
        });

        $(document).on('change', '#province_id', function() {

            try {
                var province_id = $('#province_id').val();
                if (province_id) {
                    $.ajax({
                        url: '/customer/get_districts',
                        type: 'GET',
                        data: {
                            province_id: province_id
                        },
                        dataType: 'json',
                        success: function(data) {
                            var select = $('#district_id');
                            select.empty();
                            select.append('<option value="">--Select One--</option>');
                            $.each(data.data, function(index, option) {
                                select.append('<option value="' + option.id + '">' + option
                                    .district_name + '</option>');
                            });
                            select.trigger('change'); // Trigger change to update Select2
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                        }
                    });
                }
            } catch (error) {
                console.error('Error processing province change:', error);
            }
        });

        // Event: Change district
        $(document).on('change', '#district_id', function() {
            const district_id = $(this).val();
            if (district_id) {
                populateDropdown('/customer/get_cities', {
                    district_id: district_id
                }, '#city_id');
            }
        });

        // Event: Change City
        $(document).on('change', '#city_id', function() {
            const city_id = $(this).val();
            if (city_id) {
                populateDropdown('/customer/get_gnds', {
                    city_id: city_id
                }, '#g_s_division_name');
            }
        });

        function populateDropdown(url, data, dropdownSelector, valueToSet = null, callback = null) {
            try {
                $.ajax({
                    url: url,
                    type: 'GET',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        const select = $(dropdownSelector);
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' + (option.city_name ||
                                option.gnd_name || option.name) + '</option>');
                        });

                        if (valueToSet) {
                            setTimeout(function() {
                                select.val(valueToSet).trigger('change');
                            }, 500);
                        }

                        if (callback) {
                            callback();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error processing dropdown:', error);
            }
        }

        // <<<<<<<<<<<<<<<<<<<<<>>>>>>>>>>>>>>>>>>>>
        // this function capitalizes the first letter of each word in the full_name input field
        // <<<<<<<<<<<<<<<<<<<<<>>>>>>>>>>>>>>>>>>>>
        $(document).ready(function() {
            $('#full_name').on('input', function() {
                // Get the current value of the input field
                let inputValue = $(this).val();

                // Check for empty string to avoid errors
                if (inputValue.length === 0) {
                    return;
                }

                // Capitalize each word and make the rest lowercase
                let formattedValue = inputValue.split(' ').map(word => {
                    if (word.length === 0) {
                        return '';
                    }
                    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                }).join(' ');

                // Set the formatted value back to the input field
                $(this).val(formattedValue);
            });
        });



        $(document).on('change', '#inquiry_customers', function(e) {
            var selectedOption = $(this).find('option:selected');
            var data = selectedOption.data('item');
            $("#customer_inquiry_id").val(data.id);
            $('#branch_id').val(data.branch_id).trigger('change');
            $('#nic').val(data.nic).trigger('change');
            $('#title').val(data.titles_id).trigger('change');
            $('#full_name').val(data.full_name).trigger('change');
            $('#gender').val(data.gender).trigger('change');
            $('#residential').val(data.residential_address).trigger('change');
            $('#mobile_no').val(data.mobile_no).trigger('change');
            $('#marital_status').val(data.marital_status).trigger('change');
        });


        //change status

        $(document).ready(function() {
            $(document).on('click', '.change-status', function() {
                const customerId = $(this).data('id');
                const status = $(this).data('status');

                $.ajax({
                    url: `/customer/change-status/${customerId}`,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        status: status
                    }),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Reload DataTable (replace with your actual table ID)
                            $('.data-table').DataTable().ajax.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
