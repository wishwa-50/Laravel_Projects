@extends('layouts.master')
@section('title')
    inquiries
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
            inquiries
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New inquiry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('customer.inquiries.store') }}">
                        @csrf

                        <div class="row">
                            <div class="form-group mb-3 col-md-6">
                                <label for="inquiry_type" class="col-form-label text-md-end">Inquiry Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="inquiry_type" name="inquiry_type">
                                    <option value="">--Select One--</option>
                                    <option value="business">Business</option>
                                    <option value="micro">Micro</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="branch_id" class="col-form-label text-md-end">Branch <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="branch_id" name="branch_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label for="center_id" class="col-form-label text-md-end">Center </label>
                                <select class="form-control js-select2" id="center_id" name="center_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label for="nic" class="col-form-label text-md-end"> NIC <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nic" name="nic"
                                    placeholder="NIC" />
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label for="nic" class="col-form-label text-md-end"> Customer Code <span
                                        class="text-danger"></span></label>
                                <input type="text" class="form-control" id="code" name=""
                                    placeholder="Customer Code" />
                            </div>
                            {{-- <div class="form-group mb-3 col-md-4">
                            <label for="title_id" class="col-form-label text-md-end">Title <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="title_id" name="titles_id">
                                <option value="">--Select One--</option>
                            </select>
                        </div> --}}
                            <div class="form-group mb-3 col-md-8">
                                <label for="full_name" class="col-form-label text-md-end">Full Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name"
                                    placeholder="Full Name" />
                            </div>
                            {{-- <div class="form-group mb-3 col-md-4">
                            <label for="gender" class="col-form-label text-md-end">Gender <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="gender" name="gender">
                                <option value="">--Select One--</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div> --}}
                            {{-- <div class="form-group mb-3 col-md-4">
                            <label for="marital_status" class="col-form-label text-md-end">Marital Status <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="marital_status" name="marital_status">
                                <option value="">--Select One--</option>
                                <option value="single">Single</option>
                                <option value="married">Married</option>
                                <option value="unmarried">Unmarried</option>
                                <option value="widowed">Widowed</option>
                                <option value="divorced">Divorced</option>
                                <option value="separated">Separated</option>
                            </select>
                        </div> --}}

                            {{-- <div class="form-group mb-3 col-md-4">
                            <label for="mobile_no" class="col-form-label text-md-end">Mobile No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="mobile_no" name="mobile_no" />
                        </div> --}}


                            {{-- <div class="col-md-6 form-group mb-3">
                            <label for="pdf_file" class="col-form-label">Attachment (PDF):</label>
                            <input type="file" class="form-control" name="pdf_file" id="pdf_file" accept=".pdf">
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="image" class="col-form-label">Attachment (IMAGE):</label>
                            <input type="file" class="form-control" name="image" id="image" accept="image/png, image/gif, image/jpeg" />
                        </div> --}}

                            <div class="form-group mb-3 col-md-4">
                                <label for="facility_amount" class="col-form-label text-md-end">Facility Amount <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="facility_amount"
                                    name="request_facility_amount" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="inquiry_date" class="col-form-label text-md-end">Date <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" data-provider="flatpickr"
                                    data-date-format="Y-m-d" name="inquiry_date" id="inquiry_date">
                            </div>
                            {{-- <div class="form-group  col-md-6">
                            <label for="residential" class="col-form-label text-md-end">Residential Address <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="residential_address" name="residential_address" rows="3"></textarea>
                        </div> --}}
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    @can('customer-inquiry-inquiry-create')
                        <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
                    @endcan
                    <div class="spinner-border text-primary" role="status" style="display: none"></div>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Inquiries</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('customer-inquiry-inquiry-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add inquiry</button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th style="text-transform: capitalize">#</th>
                                <th style="text-transform: capitalize">Branch</th>
                                <th style="text-transform: capitalize">Center</th>
                                <th style="text-transform: capitalize">Inquiry type</th>
                                <th style="text-transform: capitalize">Full Name</th>
                                <th style="text-transform: capitalize">NIC</th>
                                <th style="text-transform: capitalize">Contact No</th>
                                <th style="text-transform: capitalize">Request Facility Amount</th>
                                <th style="text-transform: capitalize">Status</th>
                                <th style="text-transform: capitalize">Image</th>
                                <th style="text-transform: capitalize">PDF</th>
                                <th style="text-transform: capitalize">Inquiry Date</th>
                                <th style="text-transform: capitalize">Created By</th>
                                <th style="text-transform: capitalize">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: "{{ route('customer.inquiries.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'branch.name',
                    name: 'branch.name'
                }, {
                    data: 'center.center_name',
                    name: 'center.center_name'
                }, {
                    data: 'inquiry_type',
                    name: 'inquiry_type'
                }, {
                    data: 'full_name',
                    name: 'full_name'
                }, {
                    data: 'nic',
                    name: 'nic'
                }, {
                    data: 'mobile_no',
                    name: 'mobile_no'
                }, {
                    data: 'request_facility_amount',
                    name: 'request_facility_amount'
                }, {
                    data: 'status',
                    name: 'status'
                }, {
                    data: 'image',
                    name: 'image'
                }, {
                    data: 'pdf',
                    name: 'pdf'
                }, {
                    data: 'inquiry_date',
                    name: 'inquiry_date'
                }, {
                    data: 'created_by.name',
                    name: 'created_by.name'
                }, {
                    data: 'action',
                    name: 'action'
                }, ],
            });
        });

        $(document).ready(function() {
            $.ajax({
                url: '/customer/get_inquiry_master_data',
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    console.log(data);

                    var branch = $('#branch_id');
                    branch.empty();
                    branch.append('<option value="">--Select One--</option>');

                    $.each(data.branches, function(index, item) {
                        branch.append('<option value="' + item.id + '">' + item.code + ' - ' +
                            item.name + '</option>');
                    });

                    var title = $('#title_id');
                    title.empty();
                    title.append('<option value="">--Select One--</option>');
                    $.each(data.titles, function(index, item) {
                        title.append('<option value="' + item.id + '">' + item.title +
                            '</option>');
                    });

                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });
        $("#branch_id").change(function() {
            let id = $(this).val();
            if (id) {
                $.ajax({
                    url: '/customer/get_center_by_branch/' + id ?? $('#branch_id').val(),
                    type: 'get',
                    dataType: 'json',
                    success: function(response) {
                        var centers = $('#center_id');
                        centers.empty();
                        centers.append('<option value="">--Select One--</option>');

                        $.each(response.centers, function(index, item) {
                            centers.append('<option value="' + item.id + '">' + item
                                .center_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log('An error occurred while processing your request.');
                    }
                });
            }
        });

        $(document).on('click', '.btnEdit', function() {
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modalTitle').text('Update Inquiry Details');
            $('.save-button').addClass('btn-success').text('Update');
            $('#varyingcontentModal').modal('show');
            $('.modal-footer').show();
            // Get the data from the button
            var data = $(this).data('data');
            // Set the action URL for update
            $('#submitForm').attr('action', '{{ route('customer.inquiries.update', '') }}/' + data.id);


            // Ensure _method is added correctly (avoid duplicating)
            if ($('#submitForm input[name="_method"]').length === 0) {
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
            }

            // Fill the form fields with data
            $('#branch_id').val(data.branch_id).trigger('change'); // Ensure select2 updates correctly

            setTimeout(function() {
                $('#center_id').val(data.center_id).trigger('change');
            }, 800);
            $('#inquiry_type').val(data.inquiry_type).trigger('change');
            $('#nic').val(data.nic);
            // $('#title_id').val(data.titles_id).trigger('change');
            $('#full_name').val(data.full_name);
            // $('#gender').val(data.gender).trigger('change');
            // $('#marital_status').val(data.marital_status).trigger('change');
            // $('#mobile_no').val(data.mobile_no);
            $('#facility_amount').val(data.request_facility_amount);
            // $('#residential_address').val(data.residential_address);
            $('#inquiry_date').val(data.inquiry_date);
        });
        $(document).on('click', '.btnView', function() {
            $('#varyingcontentModal').modal('show');
            $('.modal-footer').hide();
            $('#modalTitle').text('Inquiry Details');
            // Get the data from the button
            var data = $(this).data('data');
            // Set the action URL for update
            // Fill the form fields with data
            $('#inquiry_type').val(data.inquiry_type).trigger('change');
            $('#branch_id').val(data.branch_id).trigger('change'); // Ensure select2 updates correctly

            setTimeout(function() {
                $('#center_id').val(data.center_id).trigger('change');
            }, 800);

            $('#nic').val(data.nic);
            // $('#title_id').val(data.titles_id).trigger('change');
            $('#full_name').val(data.full_name);
            // $('#gender').val(data.gender).trigger('change');
            // $('#marital_status').val(data.marital_status).trigger('change');
            // $('#mobile_no').val(data.mobile_no);
            $('#facility_amount').val(data.request_facility_amount);
            // $('#residential_address').val(data.residential_address);
            $('#inquiry_date').val(data.inquiry_date);
        });


        $(document).on('blur', '#nic', function() {
            var nic = $(this).val();
            if (nic) {
                $.ajax({
                    url: '/customer/inquiry/get_customer_by_nic/',
                    type: 'GET',
                    data: {
                        nic: nic
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            var message =
                                'Customer already exists with this NIC.. you can update the details.';
                            Swal.fire({
                                title: message,
                                icon: "success",
                                draggable: true
                            }).then((result) => {
                                $('#full_name').val(response.customer.full_name);
                                $('#gender').val(response.customer.gender).trigger('change');
                                $('#marital_status').val(response.customer.marital_status)
                                    .trigger('change');
                                $('#code').val(response.customer.code);
                                $('#mobile_no').val(response.customer.mobile_no);
                                $('#facility_amount').val(response.customer.facility_amount);
                                $('#residential_address').val(response.customer.residential ??
                                    response.customer.permanent_address);
                                $('#title_id').val(response.customer.title_id).trigger(
                                'change');
                                setTimeout(function() {
                                    $('#branch_id').val(response.customer.branch_id)
                                        .trigger('change');
                                }, 800);
                                setTimeout(function() {
                                    $('#center_id').val(response.customer.center_id)
                                        .trigger('change');
                                }, 1000);
                            });


                        } else {
                            console.log(response.message || 'Customer data could not be loaded.');
                        }
                    },
                    error: function(xhr) {
                        var statusCode = xhr.status;
                        var errorMessage = xhr.responseJSON?.message || 'Something went wrong';

                        if (statusCode === 400) {
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' +
                                    '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' + errorMessage + '!</h4>' +
                                    '</div>' +
                                    '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                location.reload();
                            });
                        } else if (statusCode === 404) {
                            return true;
                        } else {
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' +
                                    '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' + errorMessage + '!</h4>' +
                                    '</div>' +
                                    '</div>',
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
            }
        });

        $(document).on('blur', '#code', function() {
            var code = $(this).val();
            if (code) {
                $.ajax({
                    url: '/customer/inquiry/get_customer_by_nic/',
                    type: 'GET',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            var message =
                                'Customer already exists with this NIC.. you can update the details.';
                            Swal.fire({
                                title: message,
                                icon: "success",
                                draggable: true
                            }).then((result) => {
                                $('#full_name').val(response.customer.full_name);
                                $('#gender').val(response.customer.gender).trigger('change');
                                $('#marital_status').val(response.customer.marital_status)
                                    .trigger('change');
                                $('#nic').val(response.customer.nic);
                                $('#mobile_no').val(response.customer.mobile_no);
                                $('#facility_amount').val(response.customer.facility_amount);
                                $('#residential_address').val(response.customer.residential ??
                                    response.customer.permanent_address);
                                $('#title_id').val(response.customer.title_id).trigger(
                                'change');
                                setTimeout(function() {
                                    $('#branch_id').val(response.customer.branch_id)
                                        .trigger('change');
                                }, 800);
                                setTimeout(function() {
                                    $('#center_id').val(response.customer.center_id)
                                        .trigger('change');
                                }, 1000);
                            });


                        } else {
                            console.log(response.message || 'Customer data could not be loaded.');
                        }
                    },
                    error: function(xhr) {
                        var statusCode = xhr.status;
                        var errorMessage = xhr.responseJSON?.message || 'Something went wrong';

                        if (statusCode === 400) {
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' +
                                    '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' + errorMessage + '!</h4>' +
                                    '</div>' +
                                    '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                location.reload();
                            });
                        } else if (statusCode === 404) {
                            return true;
                        } else {
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' +
                                    '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' + errorMessage + '!</h4>' +
                                    '</div>' +
                                    '</div>',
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
            }
        });
    </script>
@endsection
