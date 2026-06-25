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
        // Global variables
        let dobPicker;
        let familyDetailsTable;

        $(document).ready(function() {
            initializeApplication();
        });

        function initializeApplication() {
            initializeDataTable();
            initializeDatePicker();
            bindGlobalEvents();
            initializedData();
        }

        function initializeDataTable() {
            familyDetailsTable = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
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
        }

        function initializeDatePicker() {
            dobPicker = flatpickr("#dob", {
                dateFormat: "Y-m-d"
            });
        }

        function bindGlobalEvents() {
            // NIC validation
            $(document).on('blur', '#spouse_nic', validateNIC);

            // Add button click
            $(document).on('click', '#addButton', openAddModal);

            // Show button click
            $(document).on('click', '.btn-show', showFamilyDetails);

            // Edit button click
            $(document).on('click', '.btn-edit', editFamilyDetails);

            // Location dropdown changes
            $(document).on('change', '#province_id', loadDistricts);
            $(document).on('change', '#district_id', loadCities);

            // Customer and mobile validation
            //$(document).on('change', '#customer_id', validateCustomer);
            $(document).on('change', '#mobile_no', validateMobile);

            // Modal shown event (single handler)
            $('#varyingcontentModal').on('shown.bs.modal', handleModalShown);
        }

        function validateNIC() {
            var nic = $(this).val();
            if (!nic) return;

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
                        showErrorAlert(errorMessage, function() {
                            $('#spouse_nic').val('');
                        });
                    }
                }
            });
        }

        function initializedData() {
            $.ajax({
                url: '{{ route('leasing.get_customers') }}',
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    populateDropdown('#customer_id', data.customers, 'full_name', 'nic');
                    populateDropdown('#relationship_id', data.relationships, 'relationship');
                    populateDropdown('#occupation', data.occupations, 'occupation');
                    populateDropdown('#education', data.education, 'education');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function populateDropdown(selector, data, textField, secondaryField = null) {
            var dropdown = $(selector);
            dropdown.empty();
            dropdown.append('<option value="">--select One--</option>');

            $.each(data, function(index, option) {
                let optionText = option[textField];
                if (secondaryField && option[secondaryField]) {
                    optionText += ' - ' + option[secondaryField];
                }
                dropdown.append('<option value="' + option.id + '">' + optionText + '</option>');
            });
        }

        function openAddModal() {
            resetForm();
            initializedData();
            disableForm(false);
            $('#customer_id').off('select2:opening select2:unselecting', blockCustomerDropdown);
            $('#modalTitle').text('Create New Family Details');
            $('#submitFormBtn').text('Add').removeClass('btn-success');
            $('.modal-footer').show();
            $('#varyingcontentModal').modal('show');
        }

        function showFamilyDetails() {
            try {
                resetForm();
                disableForm(true);
                $('#modalTitle').text('Show Family Details');
                $('.modal-footer').hide();

                var id = $(this).data('data');

                // load customers first, then load family details
                get_customer(function() {
                    loadFamilyDetails(id, false);
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        }

        function editFamilyDetails() {
            try {
                resetForm();
                disableForm(false);
                //$("#customer_id").prop("disabled", true);

                $('#customer_id').on('select2:opening select2:unselecting', blockCustomerDropdown);

                $('#modalTitle').text('Edit Family Details');
                $('#submitFormBtn').text('Update').addClass('btn btn-success');
                $('.modal-footer').show();

                var id = $(this).data('data');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action',
                    '{{ route('leasing.leasing_customer_family_details.update', '') }}/' + id);

                // load customers first, then load family details
                get_customer(function() {
                    loadFamilyDetails(id, false);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        }

        function blockCustomerDropdown(e) {
            e.preventDefault();
        }

        function loadFamilyDetails(id, isEdit) {
            $.ajax({
                url: '/leasing/family_details/' + (isEdit ? id + '/edit' : id),
                type: 'get',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(data) {
                    $('#customer_id').val(data.customer_id).trigger('change.select2');
                    $('#spouse_nic').val(data.spouse_nic);
                    $('#spouse_name').val(data.spouse_name);
                    $('#relationship_id').val(data.relationship_id).trigger('change');

                    if (data.dob) {
                        dobPicker.setDate(data.dob, true);
                    }

                    $('#no_of_family_members').val(data.no_of_family_members);
                    $('#no_of_dependents').val(data.no_of_dependents);
                    $('#mobile_no').val(data.mobile_no);

                    // Set education and occupation with a slight delay to ensure DOM is ready
                    setTimeout(function() {
                        $('#education').val(data.education_id).trigger('change');
                        $('#occupation').val(data.occupation_id).trigger('change');
                    }, 100);

                    $('#other_income').val(data.other_income);
                    $('#moveable_property').val(data.moveable_property);
                    $('#immovable_property').val(data.immovable_property);
                    $('#saving').val(data.saving);
                },
                error: function(xhr, status, error) {
                    console.log('Error loading family details:', error);
                }
            });
        }

        function handleModalShown() {
            // This will be handled by individual functions that open the modal
        }

        function loadDistricts() {
            try {
                var province_id = $('#province_id').val();
                $('#district_id').empty().append('<option value="">--Select One--</option>');
                $('#city_id').empty().append('<option value="">--Select One--</option>');

                if (!province_id) return;

                $.ajax({
                    url: '/customer/get_districts',
                    type: 'get',
                    data: {
                        province_id: province_id
                    },
                    dataType: 'json',
                    success: function(data) {
                        populateDropdown('#district_id', data.data, 'district_name');
                    },
                    error: function(xhr, status, error) {
                        console.log('Error loading districts:', error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        }

        function loadCities() {
            try {
                var district_id = $('#district_id').val();
                $('#city_id').empty().append('<option value="">--Select One--</option>');

                if (!district_id) return;

                $.ajax({
                    url: '/customer/get_cities',
                    type: 'get',
                    data: {
                        district_id: district_id
                    },
                    dataType: 'json',
                    success: function(data) {
                        populateDropdown('#city_id', data.data, 'city_name');
                    },
                    error: function(xhr, status, error) {
                        console.log('Error loading cities:', error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        }

        function validateCustomer() {
            try {
                var id = $(this).val();
                if (!id) return;

                $.ajax({
                    url: '/leasing/check_customer_family_details',
                    type: 'get',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
                            var errorMessage = xhr.responseJSON.message;
                            showErrorAlert(errorMessage, function() {
                                location.reload();
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function validateMobile() {
            try {
                var mobile_no = $(this).val();
                if (!mobile_no) return;

                $.ajax({
                    url: '/leasing/check_mobile_no',
                    type: 'get',
                    data: {
                        customer_id: $('#customer_id').val(),
                        mobile_no: mobile_no
                    },
                    dataType: 'json',
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
                            var errorMessage = xhr.responseJSON.message;
                            showErrorAlert(errorMessage, function() {
                                $('#mobile_no').val('');
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function resetForm() {
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '');
            $('#submitForm').attr('method', 'POST');

            // Reset select2 if needed
            if ($('#customer_id').data('select2')) {
                $('#customer_id').val(null).trigger('change.select2');
            }
        }

        function disableForm(disabled) {
            $('#submitForm').find('input, select, textarea, button.save-button').prop('disabled', disabled);
        }

        function showErrorAlert(message, callback) {
            Swal.fire({
                html: '<div class="mt-3">' +
                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                    message + ' !</h4>' + '</div>' + '</div>',
                showCancelButton: true,
                showConfirmButton: false,
                cancelButtonClass: 'btn btn-primary',
                cancelButtonText: 'Dismiss',
                buttonsStyling: false,
                showCloseButton: true
            }).then(() => {
                if (typeof callback === 'function') {
                    callback();
                }
            });
        }

        function get_customer(callback) {
            try {
                $.ajax({
                    url: "/customer/get-customers-view",
                    type: 'get',
                    dataType: 'json',
                    success: function(data) {
                        var customer = $('#customer_id');
                        customer.empty(); // clear old data
                        customer.append('<option value="">--Select One--</option>');

                        $.each(data.data, function(index, item) {
                            customer.append('<option value="' + item.id + '">' + item
                                .name_with_initial + ' - ' + item.nic + '</option>');
                        });

                        customer.trigger('change');

                        if (typeof callback === "function") {
                            callback(); // run after loading customers
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading customers:", error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        }
    </script>
@endsection
