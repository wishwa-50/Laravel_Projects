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
</style>
@section('title')
    Customer Family Details
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Application
        @endslot
        @slot('title')
            Customer Family Details
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCenterTitle">New Family Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.customer_family_details.store') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer <span
                                        class="text-danger"> *</span></label>
                                <select class="form-control js-select2 customer_id" id="customer_id" name="customer_id"
                                    data-live-search="true">
                                    <option value="">--Select One--</option>
                                    {{-- @foreach ($customer as $item)
                                        <option value="{{ $item->id }}">{{ $item->full_name . ' - ' . $item->nic }}
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other NIC<span
                                        class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="spouce_nic" name="spouce_nic"
                                    placeholder="Spouse/Other NIC" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other name
                                    <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="spouce_name" name="spouce_name"
                                    placeholder="Spouse Name" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Relationship <span
                                        class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="relationship_id" name="relationship_id">
                                    <option value="">--Select One--</option>
                                    @foreach ($relationships as $item)
                                        <option value="{{ $item->id }}">{{ $item->relationship }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Date of Birth <span
                                        class="text-danger"> *</span></label>
                                <input class="form-control flatpickr-input dob" data-provider="flatpickr"
                                    data-alt-input="true" id="dob" name="dob" placeholder="Date Of Birth" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Family
                                    Members <span class="text-danger"> *</span></label>
                                <input type="number" class="form-control col-md-4" id="no_of_family_members"
                                    name="no_of_family_members" placeholder="No Of Family Members" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Dependents
                                    <span class="text-danger"> *</span></label>
                                <input type="number" class="form-control col-md-4" id="no_of_dependents"
                                    name="no_of_dependents" placeholder="No Of Dependents" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="mobile_no" class=" col-form-label text-md-end text-start">Mobile No
                                    <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no" max="10" min="10"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Education
                                    <span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="education" name="education">
                                    <option value="">--Select One--</option>
                                    @foreach ($educations as $education)
                                        <option value="{{ $education->education }}">{{ $education->education }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Occupation
                                    <span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="occupation" name="occupation"
                                    data-live-search="true">
                                    <option value="">Choose</option>
                                    @foreach ($occupations as $occupation)
                                        <option value="{{ $occupation->id }}">{{ $occupation->occupation }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="other_income" class=" col-form-label text-md-end text-start">Spouse/Other
                                    Income
                                </label>
                                <input type="text" class="form-control col-md-4" id="other_income"
                                    name="other_income" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="moveable_property" class=" col-form-label text-md-end text-start"> Moveable
                                    Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="moveable_property"
                                    name="moveable_property" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="immovable_property" class=" col-form-label text-md-end text-start"> Immovable
                                    Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="immovable_property"
                                    name="immovable_property" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="saving" class=" col-form-label text-md-end text-start">Saving</label>
                                <input type="text" class="form-control col-md-4" id="saving" name="saving" />
                            </div>
                            <hr class="mt-2 mb-2">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Center <span
                                        class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="centerId" name="center_id"
                                    data-live-search="true">
                                    <option value="">--Select One--</option>
                                    @foreach ($centers as $item)
                                        <option value="{{ $item->id }}">{{ $item->center_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Customer Family Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-application-customer_family_detail-create')
                        <button type="button" class="btn btn-primary add-new mb-4">Family Details
                        </button>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Customer code</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">Spouse/Other name</th>
                                <th scope="col">Relationship</th>
                                <th scope="col">Mobile No</th>
                                <th scope="col">Center</th>
                                <th scope="col">Status</th>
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
    <script type="text/javascript">
        $(document).on('blur', '#spouce_nic', function() {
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
                        $('.dob').val(data.data);
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 500) {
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
                                $('#spouce_nic').val('');
                            });
                        }
                    }
                });
            }
        });

        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('group_loan.customer_family_details.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'customer.full_name',
                        name: 'customer.full_name'
                    }, {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    }, {

                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    }, {
                        data: 'spouce_name',
                        name: 'spouce_name'
                    }, {
                        data: 'relationship.relationship',
                        name: 'relationship.relationship'
                    }, {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    }, {
                        data: 'center.center_name',
                        name: 'center.center_name'
                    }, {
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

        $(document).on('click', '.btn-show', function() {
            try {
                get_customer();

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop(
                        'disabled', true);
                });
                var id = $(this).data('data');
                $('.modal-title').text('Show Family Details');
                $('.modal-footer').hide();
                $.ajax({
                    url: '/group_loan/customer_family_details/' + id + '/edit',
                    type: 'get',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(data) {
                        setTimeout(function() {
                            $('#customer_id').val(data.customer_id).trigger('change');
                        }, 1000);
                        $('#spouce_nic').val(data.spouce_nic);
                        $('#spouce_name').val(data.spouce_name);
                        $('#relationship_id').val(data.relationship_id).trigger('change');
                        var datePicker = flatpickr('#dob');
                        datePicker.setDate(data.dob);
                        $('#no_of_family_members').val(data.no_of_family_members);
                        $('#no_of_dependents').val(data.no_of_dependents);
                        $('#mobile_no').val(data.mobile_no);
                        $('#education').val(data.education).trigger('change');
                        $('#occupation').val(data.occupation).trigger('change');
                        $('#other_income').val(data.other_income);
                        $('#moveable_property').val(data.moveable_property);
                        $('#immovable_property').val(data.immovable_property);
                        $('#saving').val(data.saving);
                        $('#centerId').val(data.center_id).trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.add-new', function(e) {
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
            initializeData();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Create New Family Details');
            $('#submitForm input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('group_loan.customer_family_details.store', '') }}');
            $('#varyingcontentModal').modal('show')
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                // get_customer();

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop(
                        'disabled', false);
                });
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.modal-title').text('Edit Family Details');
                $('.save-button').addClass('btn-success').text('Update');
                $('.modal-footer').show();
                var id = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('group_loan.customer_family_details.update', '') }}/' +
                    id);
                $.ajax({
                    url: '/group_loan/customer_family_details/' + id + '/edit',
                    type: 'get',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(data) {
                        setTimeout(function() {
                            $('#customer_id').val(data.customer_id).trigger('change');
                        }, 800);

                        $('#spouce_nic').val(data.spouce_nic);
                        $('#spouce_name').val(data.spouce_name);
                        $('#relationship_id').val(data.relationship_id).trigger('change');
                        var datePicker = flatpickr('#dob');
                        datePicker.setDate(data.dob);
                        $('#no_of_family_members').val(data.no_of_family_members);
                        $('#no_of_dependents').val(data.no_of_dependents);
                        $('#mobile_no').val(data.mobile_no);
                        $('#education').val(data.education).trigger('change');
                        $('#occupation').val(data.occupation).trigger('change');
                        $('#other_income').val(data.other_income);
                        $('#moveable_property').val(data.moveable_property);
                        $('#immovable_property').val(data.immovable_property);
                        $('#saving').val(data.saving);
                        $('#centerId').val(data.center_id).trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }

                });

                $('#code').prop('disabled', true);
               $('#varyingcontentModal').on('shown.bs.modal', function() {
                      $(this).find('.customer_id').prop('disabled', true);
                });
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

        $(document).on('change', '#province_id', function() {
            try {
                var province_id = $('#province_id').val();
                $('#district_id').val(' ');
                $('#city_id').val(' ');
                $.ajax({
                    url: '/customer/get_districts',
                    type: 'get',
                    data: {
                        province_id: province_id
                    },
                    dataType: 'json',
                    success: function(data) {
                        var select = $('#district_id');
                        select.empty();
                        select.append(
                            '<option value="">--Select One--</option>');
                        $.each(data.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .district_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#district_id', function() {
            try {
                var district_id = $('#district_id').val();
                $('#city_id').val(' ');
                $.ajax({
                    url: '/customer/get_cities',
                    type: 'get',
                    data: {
                        district_id: district_id
                    },
                    dataType: 'json',
                    success: function(data) {
                        var select = $('#city_id');
                        select.empty();
                        select.append(
                            '<option value="">--Select One--</option>');
                        $.each(data.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .city_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#customer_id', function() {
            try {
                var id = $(this).val();
                let action = true;
                $.ajax({
                    url: '/group_loan/check_customer_family_details',
                    type: 'get',
                    data: {
                        id: id,
                        action: action
                    },
                    dataType: 'json',
                    success: function(data) {
                        $('#spouce_nic').val(data.spouce_nic);
                        $('#spouce_name').val(data.spouce_name);
                        $('#relationship_id').val(data.relationship_id).trigger('change');
                        var datePicker = flatpickr('#dob');
                        datePicker.setDate(data.dob);
                        $('#no_of_family_members').val(data.no_of_family_members);
                        $('#no_of_dependents').val(data.no_of_dependents);
                        $('#mobile_no').val(data.mobile_no);
                        $('#education').val(data.education).trigger('change');
                        $('#occupation').val(data.occupation).trigger('change');
                        $('#other_income').val(data.other_income);
                        $('#moveable_property').val(data.moveable_property);
                        $('#immovable_property').val(data.immovable_property);
                        $('#saving').val(data.saving);
                        $('#centerId').val(data.center_id).trigger('change');
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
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
                                location.reload();
                            });
                        }
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#mobile_no', function() {
            try {
                var mobile_no = $(this).val();
                $.ajax({
                    url: '/group_loan/check_mobile_no',
                    type: 'get',
                    data: {
                        customer_id: $('#customer_id').val(),
                        mobile_no: mobile_no
                    },
                    dataType: 'json',
                    success: function(data) {
                        // $('#customer_id').val(data.customer_id);
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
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
                                $('#mobile_no').val('');
                            });
                        }
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        function get_customer() {
            try {
                $.ajax({
                    url: "/customer/get-customers-view",
                    type: 'get',
                    dataType: 'json',
                    success: function(data) {
                        var customer = $('#customer_id');
                        customer.empty();
                        customer.append('<option value="">--Select One--</option>');

                        $.each(data.data, function(index, item) {
                            customer.append('<option value="' + item.id + '">' + item
                                .name_with_initial + ' - ' +
                                item.nic + '</option>');
                        });

                        customer.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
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
                                location.reload();
                            });
                        }
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            initializeData();
        });

        function initializeData() {
            $.ajax({
                url: '{{ route('group_loan.get_customers') }}',
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    var customer_id = $('#customer_id');
                    customer_id.empty();
                    customer_id.append(
                        '<option value="">--select One--</option>');
                    $.each(data.customers, function(index, option) {
                        customer_id.append('<option value="' + option.id + '">' + option
                            .full_name + ' - ' + option.nic + '</option>');
                    });

                    var relationship_id = $('#relationship_id');
                    relationship_id.empty();
                    relationship_id.append(
                        '<option value="">--select One--</option>');
                    $.each(data.relationships, function(index, option) {
                        relationship_id.append('<option value="' + option.id + '">' + option
                            .relationship + '</option>');
                    });

                    var occupation = $('#occupation');
                    occupation.empty();
                    occupation.append(
                        '<option value="">--select One--</option>');
                    $.each(data.occupations, function(index, option) {
                        occupation.append('<option value="' + option.id + '">' + option
                            .occupation + '</option>');
                    });

                    var education = $('#education');
                    education.empty();
                    education.append(
                        '<option value="">--select One--</option>');
                    $.each(data.education, function(index, option) {
                        education.append('<option value="' + option.id + '">' + option
                            .education + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
@endsection
