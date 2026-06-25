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
    Leasing
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('li_2')
            Appication
        @endslot
        @slot('title')
            Customer Family Details
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">New Family Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST"
                        action="{{ route('leasing.leasing_customer_family_details.store') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer <span
                                        class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="customer_id" name="customer_id"
                                    data-live-search="true">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other NIC<span
                                        class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="spouse_nic" name="spouse_nic"
                                    placeholder="Spouse NIC" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other name
                                    <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="spouse_name" name="spouse_name"
                                    placeholder="Spouse Name" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Relationship <span
                                        class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="relationship_id" name="relationship_id">
                                    <option value="">--Select One--</option>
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
                                <label for="name" class=" col-form-label text-md-end text-start">Mobile No
                                    <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no"
                                    placeholder="Mobile No" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Education
                                    <span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="education" name="education_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Occupation
                                    <span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="occupation" name="occupation_id"
                                    data-live-search="true">
                                    <option value="">Choose</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other Income
                                </label>
                                <input type="text" class="form-control col-md-4" id="other_income"
                                    name="other_income" placeholder="Spouse/Other Income" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Moveable Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="moveable_property"
                                    name="moveable_property" placeholder="Moveable Property" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Immovable Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="immovable_property"
                                    name="immovable_property" placeholder="Immovable Property" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Saving</label>
                                <input type="number" class="form-control col-md-4" id="saving" name="saving"
                                    placeholder="Saving" />
                            </div>
                            <hr class="mt-2 mb-2">
                            {{-- <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Center <span
                                        class="text-danger"> *</span></label>
                                <select class="form-control js-select2" id="centerId" name="center_id"
                                    data-live-search="true">
                                    <option value="">--Select One--</option>
                                    @foreach ($centers as $item)
                                        <option value="{{ $item->id }}">{{ $item->center_name }}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                        </div>
                        <div class="modal-footer mt-2">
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
                    <h4 class="card-title mb-0 flex-grow-1">Family Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-family_details-create')
                        <button type="button" class="btn btn-primary add-new mb-2" data-bs-toggle="modal"
                            data-bs-target="#varyingcontentModal" id="addButton">Family Details
                        </button>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="text-transform: capitalize">Id</th>
                                <th scope="col" style="text-transform: capitalize">Customer</th>
                                <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                <th scope="col" style="text-transform: capitalize">Spouse/Other name</th>
                                <th scope="col" style="text-transform: capitalize">Relationship</th>
                                <th scope="col" style="text-transform: capitalize">Mobile No</th>
                                <th scope="col" style="text-transform: capitalize">Status</th>
                                <th scope="col" style="text-transform: capitalize">Action</th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('leasing.leasing_customer_family_details.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer.full_name',
                        name: 'customer.full_name'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    },
                    {
                        data: 'spouse_name',
                        name: 'spouse_name'
                    },
                    {
                        data: 'relationship.relationship',
                        name: 'relationship.relationship'
                    },
                    {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
            });
        });

        $(document).on('blur', '#spouse_nic', function() {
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
                    $('.dob').val(data.data);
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
                            $('#spouse_nic').val('');
                        });
                    }
                }
            });
        });

        $(document).ready(function() {
            initializedData();
        });

        function initializedData() {
            $.ajax({
                url: '{{ route('leasing.get_customers') }}',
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

        $(document).on('click', '#addButton', function() {
            initializedData();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modalTitle').text('Create New Family Details');
            $('#submitFormBtn').text('Add');
            $('#submitFormBtn').removeClass('btn-success');
            $('.modal-footer').show();
            $('#varyingcontentModal').modal('show');
        });

        $(document).on('click', '.btn-show', function() {
            const dobPicker = flatpickr("#dob", {
                dateFormat: "Y-m-d" // Set the date format according to your needs
            });
            get_customer();
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop(
                        'disabled', true);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#modalTitle').text('Show Family Details');
                var id = $(this).data('data');
                $('.modal-footer').hide();
                $.ajax({
                    url: '/leasing/family_details/' + id,
                    type: 'get',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(data) {
                        $('#customer_id').val(data.customer_id);
                        $('#customer_id').select2('data', {
                            id: data.customer_id,
                            text: $('#customer_id option:selected').text()
                        });
                        $('#customer_id').trigger('change.select2');
                        $('#spouse_nic').val(data.spouse_nic);
                        $('#spouse_name').val(data.spouse_name);
                        $('#relationship_id').val(data.relationship_id).trigger('change');
                        dobPicker.setDate(data.dob, true);
                        $('#no_of_family_members').val(data.no_of_family_members);
                        $('#no_of_dependents').val(data.no_of_dependents);
                        $('#mobile_no').val(data.mobile_no);
                        setTimeout(function() {
                            $('#education').val(data.education_id).trigger('change');
                        }, 1000);
                        $('#occupation').val(data.occupation_id).trigger('change');
                        $('#other_income').val(data.other_income);
                        $('#moveable_property').val(data.moveable_property);
                        $('#immovable_property').val(data.immovable_property);
                        $('#saving').val(data.saving);
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            const dobPicker = flatpickr("#dob", {
                dateFormat: "Y-m-d" // Set the date format according to your needs
            });
            try {
                get_customer();
                $('#modalTitle').text('Edit Family Details');
                $('#submitForm')[0].reset();
                $('#submitFormBtn').text('Update');
                $('#submitFormBtn').addClass('btn btn-success');
                $('.modal-footer').show();
                var id = $(this).data('data');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action',
                    '{{ route('leasing.leasing_customer_family_details.update', '') }}/' + id);
                $.ajax({
                    url: '/leasing/family_details/' + id + '/edit',
                    type: 'get',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(data) {
                        $('#customer_id').val(data.customer_id);
                        $('#customer_id').select2('data', {
                            id: data.customer_id,
                            text: $('#customer_id option:selected').text()
                        });
                        $('#customer_id').trigger('change.select2');
                        $('#spouse_nic').val(data.spouse_nic);
                        $('#spouse_name').val(data.spouse_name);
                        $('#relationship_id').val(data.relationship_id).trigger('change');
                        dobPicker.setDate(data.dob, true);
                        $('#no_of_family_members').val(data.no_of_family_members);
                        $('#no_of_dependents').val(data.no_of_dependents);
                        $('#mobile_no').val(data.mobile_no);
                        setTimeout(function() {
                            $('#education').val(data.education_id).trigger('change');
                        }, 1000);
                        $('#occupation').val(data.occupation_id).trigger('change');
                        $('#other_income').val(data.other_income);
                        $('#moveable_property').val(data.moveable_property);
                        $('#immovable_property').val(data.immovable_property);
                        $('#saving').val(data.saving);
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }
                });
                $('#code').prop('disabled', true);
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
                            family_details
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
                $.ajax({
                    url: '/leasing/check_customer_family_details',
                    type: 'get',
                    data: {
                        id: id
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
                    url: '/leasing/check_mobile_no',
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
                                .name_with_initial +
                                ' - ' +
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
@endsection
