@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Guarantor Detail
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Guarantor
        @endslot
        @slot('title')
            Guarantor Detail
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Guarantor Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_guarantor_details.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code"
                                        placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" readonly name="customer_code"
                                        id="customer_code" placeholder="Customer Code">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_id" class="col-form-label">Branch <span class="text-danger">*</span>
                                        :</label>
                                    <select name="branch_id" id="branch_id" class="form-control js-select2">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_id" class="col-form-label">Gurantor <span
                                            class="text-danger">*</span> :</label>
                                    <select name="guarantor" id="guarantor" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="guarantor_1">Guarantor 1</option>
                                        <option value="guarantor_2"> Guarantor 2</option>
                                        <option value="guarantor_3">Guarantor 3</option>
                                        <option value="guarantor_4">Guarantor 4</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC. <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic"
                                        placeholder="NIC">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Title <span
                                            class="text-danger">*</span> :</label>
                                    <select name="title_id" id="title_id" class="form-control js-select2">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Full Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="full_name" id="full_name"
                                        placeholder="Full Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Name With Initials <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="name_with_initial"
                                        id="name_with_initial" placeholder="Name With Initials " readonly>
                                </div>
                            </div>
                            <div class="form-group  col-md-6">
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
                                <label for="gender" class="col-form-label text-md-end">Gender <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="gender" name="gender">
                                    <option value="">--Select One--</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Relationship <span
                                            class="text-danger">*</span> :</label>
                                    <select name="relationship_id" id="relationship_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Date of Birth <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                        data-date-format="Y-m-d" name="dob" id="dob"
                                        placeholder="Date of Birth" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Mobile No. <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="mobile_no" id="mobile_no"
                                        placeholder="Mobile No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Landline No. :</label>
                                    <input type="text" class="form-control" name="landline_no" id="landline_no"
                                        placeholder="Landline No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Province <span
                                            class="text-danger">*</span> :</label>
                                    <select name="province_id" id="province_id" class="form-control js-select2">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">District <span
                                            class="text-danger">*</span> :</label>
                                    <select name="district_id" id="district_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">DSD<span
                                            class="text-danger">*</span> :</label>
                                    <select name="city_id" id="city_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Occupations <span
                                            class="text-danger">*</span> :</label>
                                    <select name="occupation_id" id="occupation_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Permanent Address <span
                                            class="text-danger">*</span> :</label>
                                    <textarea name="permanent_address" id="permanent_address" rows="5" class="form-control"
                                        placeholder="Permanent Address"></textarea>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Additional Address :</label>
                                    <textarea name="additional_address" id="additional_address" rows="5" class="form-control"
                                        placeholder="Additional Address"></textarea>

                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Office/ Business Name :</label>
                                    <input type="text" class="form-control" name="office_business_name"
                                        id="office_business_name" placeholder="Office/ Business Name ">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Office Contact No. :</label>
                                    <input type="text" class="form-control" name="office_contact_no"
                                        id="office_contact_no" placeholder="Office Contact No">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Office/ Business Address :</label>
                                    <textarea name="office_business_address" id="office_business_address" class="form-control"
                                        placeholder="Office/ Business Address">
                                    </textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Basic Income :</label>
                                    <input type="text" class="form-control" name="basic_income" id="basic_income"
                                        placeholder="Basic Income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Other Income :</label>
                                    <input type="text" class="form-control" name="other_income" id="other_income"
                                        placeholder="Other Income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Expenses :</label>
                                    <input type="text" class="form-control" name="expenses" id="expenses"
                                        placeholder="Expenses">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Net Income :</label>
                                    <input type="text" class="form-control" name="net_income" id="net_income"
                                        placeholder="Net Income">
                                </div>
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
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Guarantor Detail</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        @can('leasing-application-guarantor_details-create')
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Guarantor Details
                            </button>
                        @endcan
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                    <th scope="col" style="text-transform: capitalize">Guarantor Type</th>
                                    <th scope="col" style="text-transform: capitalize">Guarantor Name</th>
                                    <th scope="col" style="text-transform: capitalize">Marital Status</th>
                                    <th scope="col" style="text-transform: capitalize">Mobile No</th>
                                    <th scope="col" style="text-transform: capitalize">Province</th>
                                    <th scope="col" style="text-transform: capitalize">District</th>
                                    <th scope="col" style="text-transform: capitalize">City</th>
                                    <th scope="col" style="text-transform: capitalize">Permanent Address</th>
                                    <th scope="col" style="text-transform: capitalize">occupation</th>
                                    <th scope="col" style="text-transform: capitalize">Net Income</th>
                                    <th scope="col">Action</th>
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
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('facility_code')) {
                const facility_code = urlParams.get('facility_code');
                $('.add-new').click();
                $('#facility_code').val(facility_code).trigger('change');
                setTimeout(function() {
                    @if (!auth()->user()->hasRole('super_admin'))
                        $('#branch_id').val('{{ auth()->user()->branch_id }}').trigger('change');
                    @endif
                }, 500)
                urlParams.delete('facility_code');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                history.replaceState(null, '', newUrl);
            }
        });
        $(document).ready(function() {
            $.ajax({
                url: "{{ route('leasing.leasing_guarantor_details.get_master_data') }}",
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    console.log('rtyuio', data);

                    var branch_id = $('#branch_id');
                    branch_id.empty();
                    branch_id.append(
                        '<option value="">--select One--</option>');
                    $.each(data.branches, function(index, option) {
                        branch_id.append('<option value="' + option.id + '">' + option.name +
                            '</option>');
                    });
                    var relationship_id = $('#relationship_id');
                    relationship_id.empty();
                    relationship_id.append(
                        '<option value="">--select One--</option>');
                    $.each(data.relationships, function(index, option) {
                        relationship_id.append('<option value="' + option.id + '">' + option
                            .relationship + '</option>');
                    });
                    var occupation_id = $('#occupation_id');
                    occupation_id.empty();
                    occupation_id.append('<option value="">--select One--</option>');
                    $.each(data.occupations, function(index, option) {
                        occupation_id.append('<option value="' + option.id + '">' + option
                            .occupation + '</option>');
                    });

                    var titles = $('#title_id');
                    titles.empty();
                    titles.append(
                        '<option value="">--select One--</option>');
                    $.each(data.titles, function(index, option) {
                        titles.append('<option value="' + option.id + '">' + option.title +
                            '</option>');
                    });

                    var provinces = $('#province_id');
                    provinces.empty();
                    provinces.append(
                        '<option value="">--select One--</option>');
                    $.each(data.provinces, function(index, option) {
                        provinces.append('<option value="' + option.id + '">' + option
                            .province + '</option>');
                    });

                    var districts = $('#district_id');
                    districts.empty();
                    districts.append(
                        '<option value="">--select One--</option>');
                    $.each(data.districts, function(index, option) {
                        districts.append('<option value="' + option.id + '">' + option
                            .district_name + '</option>');
                    });

                    var cities = $('#city_id');
                    cities.empty();
                    cities.append(
                        '<option value="">--select One--</option>');
                    $.each(data.cities, function(index, option) {
                        cities.append('<option value="' + option.id + '">' + option.city_name +
                            '</option>');
                    });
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
                ajax: "{{ route('leasing.leasing_guarantor_details.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'customer_code',
                        name: 'customer_code'
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'guarantor',
                        name: 'guarantor'
                    },
                    {
                        data: 'name_with_initial',
                        name: 'name_with_initial'
                    },
                    {
                        data: 'marital_status',
                        name: 'marital_status'
                    },
                    {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    },
                    {
                        data: 'province.province',
                        name: 'province.province'
                    },
                    {
                        data: 'district.district_name',
                        name: 'province.province'
                    },
                    {
                        data: 'city.city_name',
                        name: 'province.province'
                    },
                    {
                        data: 'permanent_address',
                        name: 'permanent_address'
                    },
                    {
                        data: 'occupation.occupation',
                        name: 'occupation.occupation'
                    },
                    {
                        data: 'net_income',
                        name: 'net_income'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
            });
        });

        $(document).on('change', '#nic', function() {
            var nic = $(this).val();
            $('#dob').val('');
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

        $(document).on('change', '#province_id', function(e) {
            var province_id = $('#province_id').val();
            let debounceTimer;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                $.ajax({
                    url: '/business_loan/get_district_by_province/' + province_id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response) {
                        var districts = $('#district_id');
                        districts.empty();
                        districts.append(
                            '<option value="">--select One--</option>');
                        $.each(response.districts, function(index, option) {
                            districts.append('<option value="' + option.id + '">' +
                                option
                                .district_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }

                });
            });
        })

        $(document).on('change', '#district_id', function(e) {
            var district_id = $('#district_id').val();
            let debounceTimer;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                $.ajax({
                    url: '/business_loan/get_cities_by_district/' + district_id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response) {
                        var cities = $('#city_id');
                        cities.empty();
                        cities.append(
                            '<option value="">--select One--</option>');
                        $.each(response.cities, function(index, option) {
                            cities.append('<option value="' + option.id + '">' + option
                                .city_name +
                                '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }
                });
            }, 500);
        })

        $(document).on('click', '.add-new', function(e) {
            $('#modalTitle').text('Create Gurantor');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
            $('.modal-footer').show();
            $('#submitForm')[0].reset();
            $('#submitForm').attr('method', 'POST'); // Set it to POST initially
            $('#submitForm').attr('action', '{{ route('leasing.leasing_guarantor_details.store') }}');

            $('#nic_frnt_image').replaceWith(
                `<input type="file" class="form-control" id="nic_frnt_image" name="nic_frnt_image" accept="image/*">`
            );

            $('#nic_back_image').replaceWith(
                `<input type="file" class="form-control" id="nic_back_image" name="nic_back_image" accept="image/*">`
            );

            // Remove hidden download links
            $("#nic_front_download").remove();
            $("#nic_back_download").remove();
        })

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

        $(document).on('click', '.btn-show', function() {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find(
                        'input:not(#nic_frnt_image):not(#nic_back_image), select, textarea, button.save-button'
                    ).prop('disabled', true);
                });
                $('.modal-footer').hide();
                $('#submitForm')[0].reset();
                $('#modalTitle').text('View Guarantor Detail');
                var id = $(this).data('data');
                $.ajax({
                    type: 'GET',
                    url: '/leasing/guarantor-details/' + id,
                    dataType: 'json',
                    success: function(response) {

                        var assetBaseUrl = "{{ asset('storage/') }}";

                        $('#facility_code').val(response.data.facility_code);
                        $('#customer_code').val(response.data.customer_code);
                        $('#branch_id').val(response.data.branch_id).trigger('change');
                        $('#guarantor').val(response.data.guarantor).trigger('change');
                        $('#nic').val(response.data.nic);
                        $('#title_id').val(response.data.title_id).trigger('change');
                        $('#full_name').val(response.data.full_name);
                        $('#name_with_initial').val(response.data.name_with_initial);
                        $('#marital_status').val(response.data.marital_status).trigger('change');
                        $('#gender').val(response.data.gender).trigger('change');
                        $('#relationship_id').val(response.data.relationship_id).trigger('change');
                        $('#dob').val(response.data.dob);
                        $('#mobile_no').val(response.data.mobile_no);
                        $('#landline_no').val(response.data.landline_no);
                        $('#province_id').val(response.data.province_id).trigger('change');
                        setTimeout(function() {
                            $('#district_id').val(response.data.district_id).trigger('change');
                        }, 800);
                        setTimeout(function() {
                            $('#city_id').val(response.data.city_id).trigger('change');
                        }, 1700);
                        $('#occupation_id').val(response.data.occupation_id).trigger('change');
                        $('#permanent_address').val(response.data.permanent_address);
                        $('#additional_address').val(response.data.additional_address);
                        $('#office_business_name').val(response.data.office_business_name);
                        $('#office_contact_no').val(response.data.office_contact_no);
                        $('#office_business_address').val(response.data.office_business_address);
                        $('#basic_income').val(response.data.basic_income);
                        $('#other_income').val(response.data.other_income);
                        $('#expenses').val(response.data.expenses);
                        $('#net_income').val(response.data.net_income);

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

                        $('#varyingcontentModal').append(frontDownload);
                        $('#varyingcontentModal').append(backDownload);

                        //NIC FRONT
                        if (response.data.nic_front_side) {
                            let frontUrl = assetBaseUrl + '/' + response.data.nic_front_side;

                            $("#nic_frnt_image").replaceWith(
                                `<input type="text" class="form-control" value="${response.data.nic_front_side}" id="nic_frnt_image" readonly />`
                            );

                            $("#nic_front_download")
                                .attr("href", frontUrl)
                                .attr("download", response.data.nic + "_front_img.jpg")
                                .show();

                            $("#nic_frnt_image").click(function() {
                                $("#nic_front_download")[0].click();
                            });

                        } else {
                            $("#nic_frnt_image").val("");
                        }

                        // NIC Back
                        if (response.data.nic_back_side) {
                            let backUrl = assetBaseUrl + '/' + response.data.nic_back_side;

                            $("#nic_back_image").replaceWith(
                                `<input type="text" class="form-control" value="${response.data.nic_back_side}" id="nic_back_image" readonly />`
                            );

                            $("#nic_back_download")
                                .attr("href", backUrl)
                                .attr("download", response.data.nic + "_back_img.jpg")
                                .show();

                            $("#nic_back_image").click(function() {
                                $("#nic_back_download")[0].click();
                            });

                        } else {
                            $("#nic_back_image").val("");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#modalTitle').text('Edit Guarantor Detail');
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.save-button').addClass('btn-success').text('Update');
                $('.modal-footer').show();
                var id = $(this).data('data');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('leasing.leasing_guarantor_details.update', '') }}/' +
                    id);
                $.ajax({
                    type: 'GET',
                    url: '/leasing/guarantor-details/' + id,
                    dataType: 'json',
                    success: function(response) {
                        console.log()
                        $('#facility_code').val(response.data.facility_code);
                        $('#customer_code').val(response.data.customer_code);
                        $('#branch_id').val(response.data.branch_id).trigger('change');
                        $('#guarantor').val(response.data.guarantor).trigger('change');
                        $('#nic').val(response.data.nic);
                        $('#title_id').val(response.data.title_id).trigger('change');
                        $('#full_name').val(response.data.full_name);
                        $('#name_with_initial').val(response.data.name_with_initial);
                        $('#marital_status').val(response.data.marital_status).trigger('change');
                        $('#gender').val(response.data.gender).trigger('change');
                        $('#relationship_id').val(response.data.relationship_id).trigger('change');
                        $('#dob').val(response.data.dob);
                        $('#mobile_no').val(response.data.mobile_no);
                        $('#landline_no').val(response.data.landline_no);
                        $('#province_id').val(response.data.province_id).trigger('change');
                        setTimeout(function() {
                            $('#district_id').val(response.data.district_id).trigger('change');
                        }, 800);
                        setTimeout(function() {
                            $('#city_id').val(response.data.city_id).trigger('change');
                        }, 1700);
                        $('#occupation_id').val(response.data.occupation_id).trigger('change');
                        $('#permanent_address').val(response.data.permanent_address);
                        $('#additional_address').val(response.data.additional_address);
                        $('#office_business_name').val(response.data.office_business_name);
                        $('#office_contact_no').val(response.data.office_contact_no);
                        $('#office_business_address').val(response.data.office_business_address);
                        $('#basic_income').val(response.data.basic_income);
                        $('#other_income').val(response.data.other_income);
                        $('#expenses').val(response.data.expenses);
                        $('#net_income').val(response.data.net_income);

                        $('#nic_frnt_image').replaceWith(
                            `<input type="file" class="form-control" id="nic_frnt_image" name="nic_frnt_image" accept="image/*">`
                        );

                        $('#nic_back_image').replaceWith(
                            `<input type="file" class="form-control" id="nic_back_image" name="nic_back_image" accept="image/*">`
                        );

                        // Remove hidden download links
                        $("#nic_front_download").remove();
                        $("#nic_back_download").remove();
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#facility_code', function() {
            var facilityCode = $('#facility_code').val();
            $.ajax({
                url: '{{ route('leasing.get_customer_code') }}',
                method: 'GET',
                data: {
                    facility_code: facilityCode
                },
                success: function(response) {
                    $('#customer_code').val(response.data);
                    $('#guarantor').find('option:not(:first-child)')
                        .remove(); // Remove all options except the first (default) one

                    switch (response.guarantor) {
                        case 0:
                            $('#guarantor').append('<option value="guarantor_1">Guarantor 1</option>')
                                .val('guarantor_1').trigger('change');
                            break;
                        case 1:
                            $('#guarantor').append('<option value="guarantor_2">Guarantor 2</option>')
                                .val('guarantor_2').trigger('change');
                            break;
                        case 2:
                            $('#guarantor').append('<option value="guarantor_3">Guarantor 3</option>')
                                .val('guarantor_3').trigger('change');
                            break;
                        case 3:
                            $('#guarantor').append('<option value="guarantor_4">Guarantor 4</option>')
                                .val('guarantor_4').trigger('change');
                            break;
                        default:
                            break;
                    }
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 500) {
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
                            // location.reload();
                        });
                    }
                    $('#customer_code').val("");
                    $('#facility_code').val("");
                }
            });
        });

        function net_income_calculate() {
            try {
                var basic_income = parseFloat($('#basic_income').val()) || 0;
                var other_income = parseFloat($('#other_income').val()) || 0;
                var expenses = parseFloat($('#expenses').val()) || 0;
                basic_income = isNaN(basic_income) ? 0 : basic_income;
                other_income = isNaN(other_income) ? 0 : other_income;
                expenses = isNaN(expenses) ? 0 : expenses;
                var net_income = (basic_income + other_income) - expenses;
                $('#net_income').val(net_income.toFixed(2));
            } catch (error) {
                console.error("Error calculating net income:", error);
            }
        }

        $(document).on('change', '#basic_income,#other_income,#expenses', function(e) {
            net_income_calculate();
        });
    </script>
@endsection
