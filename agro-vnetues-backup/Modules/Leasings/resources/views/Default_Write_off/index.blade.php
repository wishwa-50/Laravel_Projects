@extends('layouts.master')
@section('title')
    Default Write Off
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot
        @slot('title')
            Default Write Off
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Default Write-off </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_default_write_off.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code" placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly placeholder="NIC">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="name" id="name" readonly placeholder="Customer Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_amount" id="facility_amount"
                                        readonly placeholder="Facility Amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Status <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_status" id="facility_status"
                                        readonly placeholder="Facility Status">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Total Areas Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_areas_amount" id="total_areas_amount" readonly placeholder="Total Areas Amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Current Default Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_default" id="total_default"
                                        readonly placeholder="Current Default Amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Write-off Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="write_off_amount"
                                        id="write_off_amount" placeholder="Write-off Amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark <span
                                            class="text-danger">*</span> :</label>
                                    <textarea type="text" class="form-control" name="request_remark" id="request_remark" cols="10"
                                        rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Default Write Off</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('cashier-micro_loan-default_write_off-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Default Write-off
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Facility Amount</th>
                                <th scope="col">Facility Status</th>
                                <th scope="col">Total Areas Amount</th>
                                <th scope="col">Current Default Amount</th>
                                <th scope="col">Write-off Amount</th>
                                <th scope="col">Remark</th>
                                <th scope="col">Request User</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                    </table>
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
                    ajax: "{{ route('leasing.leasing_default_write_off.index') }}",
                    columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    }, {
                        data: 'facility.customer.nic',
                        name: 'facility.customer.nic'
                    }, {
                        data: 'facility.customer.name_with_initial',
                        name: 'facility.customer.name_with_initial'
                    }, {
                        data: 'facility.facility_amount',
                        name: 'facility.facility_amount'
                    }, {
                        data: 'facility_status',
                        name: 'facility_status'
                    }, {
                        data: 'total_areas_amount',
                        name: 'total_areas_amount'
                    }, {
                        data: 'total_default',
                        name: 'total_default'
                    }, {
                        data: 'write_off_amount',
                        name: 'write_off_amount'
                    }, {
                        data: 'request_remark',
                        name: 'request_remark'
                    }, {
                        data: 'request_user.name',
                        name: 'request_user.name'
                    }, {
                        data: 'status',
                        name: 'status'
                    }, ],

                });
            });

            $('#facility_code').blur(function(e) {
                var code = $(this).val();
                $.ajax({
                    url: '{{route('leasing.get_customer_by_facility_code')}}',
                    method: 'GET',
                    dataType: 'json',
                    data: {
                        code: code
                    },
                    success: function(response) {
                        if (response.data != null) {
                            $('#name').val(response.data.customer.name_with_initial);
                            $('#nic').val(response.data.customer.nic);
                            $('#facility_amount').val((response.data.facility_amount).toFixed(2));
                            $('#total_default').val(response.data.default_arrears.toFixed(2));
                            $('#total_areas_amount').val(response.data.arrears_amount.toFixed(2))
                            $('#facility_status').val(response.data.facility_status);
                        } else {
                            $('#submitForm')[0].reset();
                        }
                    },
                    error: function (xhr, status, error) {
                        $('#submitForm')[0].reset();
                        if (xhr.status === 422) {
                            // Handle validation errors
                            var errors = xhr.responseJSON.errors;
                            if (errors) {
                                $.each(errors, function (key, value) {
                                    // Check if the key is an array field
                                    if (key.includes('.')) {
                                        var parts = key.split('.');
                                        var fieldName = parts[0] + '[]';
                                        var index = parts[1];
                                        var inputField = $('[name="' + fieldName + '"]').eq(index);
                                        inputField.addClass('is-invalid');
                                        inputField.closest('.form-group').append(
                                            '<div class="invalid-feedback">' + value[0] + '</div>'
                                        );
                                    } else {
                                        // For non-array fields
                                        var inputField = $('[name="' + key + '"]');
                                        inputField.addClass('is-invalid');
                                        inputField.closest('.form-group').append(
                                            '<div class="invalid-feedback">' + value[0] + '</div>'
                                        );
                                    }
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
                                // location.reload();
                            });
                        }
                    },
                });
            });
            $('#write_off_amount').blur(function(e) {
                var amount = $('#write_off_amount').val();
                var default_amount = $('#total_default').val();
                if (default_amount <= amount) {
                    $('#write_off_amount').val('');
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                            'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                            '</lord-icon>' +
                            '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Alert!</h4>' +
                            '<p>The Default WriteOff Amount Must be Less than Or Equal to the Current Default Amount .</p>' +
                            '</div>' +
                            '</div>',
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
            });
        </script>
    @endsection
