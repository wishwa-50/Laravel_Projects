@extends('layouts.master')
@section('title')
    Add CR Update
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('title')
            Add CR Update
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add CR Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_cr_update.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="customer_code" id="customer_code"
                                        placeholder="Customer Code ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code"
                                        placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        placeholder="Customer Name ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="nic" id="nic"
                                        placeholder="NIC">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="loan_amount" id="loan_amount"
                                        placeholder="Facility Amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Vehicle Make <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="vehicle_make" id="vehicle_make"
                                        placeholder="Vehicle Make ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Model No. <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="vehicle_model_no" id="vehicle_model_no"
                                        placeholder="Model No.">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Engine CC. <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="engin_cc" id="engin_cc"
                                        placeholder="Engine CC.">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Chasse No. <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="chasse_no" id="chasse_no"
                                        placeholder="Chasse No. ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Manufacturing Year <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="manufacture_year"
                                        id="manufacture_year" placeholder="Manufacturing Year">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Colour <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="colour" id="colour"
                                        placeholder="Colour">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Registered No. <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="reg_no" id="reg_no"
                                        placeholder="Registered No.">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Registered Year <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="reg_year" id="reg_year"
                                        placeholder="Registered Year">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Duplicate Key <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="duplicate_key" id="duplicate_key"
                                        placeholder="Duplicate Key">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Original CR <span
                                            class="text-danger">*</span>:</label>
                                    <input type="file" class="form-control" name="original_cr" id="original_cr">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">CR Updates</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-cr_update-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add CR Updates
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                <th scope="col" style="text-transform: capitalize">NIC</th>
                                <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                <th scope="col" style="text-transform: capitalize">Facility Amount</th>
                                <th scope="col" style="text-transform: capitalize">Vehicle Make</th>
                                <th scope="col" style="text-transform: capitalize">Model No.</th>
                                <th scope="col" style="text-transform: capitalize">Engine CC.</th>
                                <th scope="col" style="text-transform: capitalize">Chasse No.</th>
                                <th scope="col" style="text-transform: capitalize">Manufacturing Year</th>
                                <th scope="col" style="text-transform: capitalize">Colour</th>
                                <th scope="col" style="text-transform: capitalize">Registered No.</th>
                                <th scope="col" style="text-transform: capitalize">Registered Year</th>
                                <th scope="col" style="text-transform: capitalize">Duplicate Key</th>
                                <th scope="col" style="text-transform: capitalize">Original CR</th>
                            </tr>
                        </thead>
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
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {},
                columns: [{
                        data: 'id',
                        name: 'id'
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
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'facility.final_facility_amount',
                        name: 'facility.final_facility_amount',
                        render: function(data, type, row) {
                            return new Intl.NumberFormat('en-US').format(data);
                        }

                    },
                    {
                        data: 'customer.vehicle_detail.vehicle_make.vehicle_make',
                        name: 'customer.vehicle_detail.vehicle_make.vehicle_make'
                    },
                    {
                        data: 'customer.vehicle_detail.vehicle_model.vehicle_model',
                        name: 'customer.vehicle_detail.vehicle_model.vehicle_model'
                    },
                    {
                        data: 'customer.vehicle_detail.engine_cc',
                        name: 'customer.vehicle_detail.engine_cc'
                    },
                    {
                        data: 'customer.vehicle_detail.chassis_no',
                        name: 'customer.vehicle_detail.chassis_no'
                    },
                    {
                        data: 'customer.vehicle_detail.manufacturing_year',
                        name: 'customer.vehicle_detail.manufacturing_year'
                    },
                    {
                        data: 'customer.vehicle_detail.color',
                        name: 'customer.vehicle_detail.color'
                    },
                    {
                        data: 'customer.vehicle_detail.registered_no',
                        name: 'customer.vehicle_detail.registered_no'
                    },
                    {

                        data: 'customer.vehicle_detail.registered_year',
                        name: 'customer.vehicle_detail.registered_year'
                    },
                    {
                        data: 'duplicate_key',
                        name: 'duplicate_key'
                    },
                    {
                        data: 'original_cr',
                        name: 'original_cr',
                        render: function(data, type, row) {
                            let fileExtension = data.split('.').pop().toLowerCase();

                            if (fileExtension === 'pdf') {
                                return `<a href="{{ url('storage') }}/${data}" target="_blank"><i class="ri ri-file-pdf-line" style="font-size: 40px; color: red;"></i></a>`;
                            } else {
                                return `<img src="{{ url('storage') }}/${data}" alt="Image" style="width: 50px; height: 50px;" class="image-zoom-container enlarge-on-hover" />`;
                            }
                        }
                    }

                ],
            });
        });

        $(document).on('change', '#customer_code', function() {

            try {
                var code = $('#customer_code').val();
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.get_vehicle_details') }}',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#facility_code').val('');
                        $('#loan_code').val(response.facility.facility_code);
                        $('#loan_amount').val(parseFloat(response.facility.final_facility_amount)
                            .toFixed(2));
                        $('#name').val(response.customer.name_with_initial);
                        // $('#vehicle_model_no').val(response.vehicle_detail.model.name);
                        $('#chasse_no').val(response.vehicle_detail.chassis_no);
                        $('#engin_cc').val(response.vehicle_detail.engine_cc);
                        $('#manufacture_year').val(response.vehicle_detail.manufacturing_year);
                        $('#colour').val(response.vehicle_detail.color);
                        $('#reg_year').val(response.vehicle_detail.registered_no);
                        $('#vehicle_make').val(response.vehicle_detail.vehicle_model.make.vehicle_make);
                        $('#vehicle_model_no').val(response.vehicle_detail.vehicle_model.vehicle_model);
                        $('#reg_no').val(response.vehicle_detail.registered_year);
                        $('#nic').val(response.customer.nic);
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
                                $('#customer_code').val('');
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
@endsection
