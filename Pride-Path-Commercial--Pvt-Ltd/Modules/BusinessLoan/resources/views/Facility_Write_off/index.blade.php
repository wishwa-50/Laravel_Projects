@extends('layouts.master')
@section('title')
    Write Off
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot
        @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Write Off
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Facility Write-off </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.bl_write_off.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_code" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_code" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_code" id="customer_code"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="name" id="name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nic" class="col-form-label">NIC <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_current_balance" class="col-form-label">Total Current Balance <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_current_balance"
                                        id="total_current_balance" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_amount" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_amount" id="facility_amount"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="due_installment_count" class="col-form-label">Due Installment Count<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="due_installment_count"
                                        id="due_installment_count" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="over_payment" class="col-form-label">Over Payment<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="over_payment" id="over_payment"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="interest" class="col-form-label">Interest<span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="interest" id="interest" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_areas_amount" class="col-form-label">Total Areas Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_areas_amount"
                                        id="total_areas_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="period" class="col-form-label">Period<span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="period" id="period" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_default" class="col-form-label">Total Default<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_default" id="total_default"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="granting_date" class="col-form-label">Granting Date<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="granting_date" id="granting_date"
                                        readonly>
                                </div>
                            </div>
                            <hr class="mt-4">
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="write_off_amount" class="col-form-label">Write-off Amount <span
                                                class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="write_off_amount"
                                            id="write_off_amount" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="write_off_attachment" class="col-form-label">Attachment (PDF):<span
                                                class="text-danger">*</span> :</label>
                                                <input type="file" class="form-control" name="write_off_attachment"
                                                id="write_off_attachment" accept=".pdf">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="request_remark" class="col-form-label">Remark <span
                                                class="text-danger">*</span> :</label>
                                        <textarea type="text" class="form-control" name="request_remark" id="request_remark" cols="10"
                                            rows="5"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger btn-close-new" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Write Off</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-operation-write_off-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Facility Write-off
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
                                <th>Attachment</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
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
                    ajax: "{{ route('business_loan.bl_write_off.index') }}",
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
                        data: 'request_user_for_search.name',
                        name: 'request_user_for_search.name'
                    },
                    {
                        data: 'write_off_attachment',
                        name: 'write_off_attachment'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    }, ],

                });
            });

            $('#facility_code').blur(function(e) {
                var code = $(this).val();
                $.ajax({
                    url: '/business_loan/get_customer_by_facility_code/',
                    method: 'get',
                    dataType: 'json',
                    data: {
                        code: code
                    },
                    success: function(response) {
                        if (response.data != null) {
                            $('#future_capital').val(parseFloat(response.futureCapital).toFixed(2) ?? 0);
                            $('#future_interest').val(parseFloat(response.data.interest_balance).toFixed(
                            2));
                            $('#write_off_amount').val(parseFloat(response.data.current_balance).toFixed(
                            2));
                            $('#granting_date').val(response.data.grunting_date);
                            $('#period').val(response.data.period);
                            $('#interest').val(parseFloat(response.data.interest_balance).toFixed(2));
                            $('#total_current_balance').val(parseFloat(response.data.current_balance)
                                .toFixed(2));
                            $('#due_installment_count').val(response.data.due_installment_count);
                            $('#over_payment').val(parseFloat(response.data.over_payment).toFixed(2));
                            $('#customer_code').val(response.data.customer.code);
                            $('#name').val(response.data.customer.name_with_initial);
                            $('#nic').val(response.data.customer.nic);
                            $('#facility_amount').val(parseFloat(response.data.facility_amount).toFixed(2));
                            $('#total_default').val(parseFloat(response.data.default_arrears).toFixed(2));
                            $('#total_areas_amount').val(parseFloat(response.data.arrears_amount).toFixed(
                                2))
                            $('#facility_status').val(response.data.facility_status);
                        } else {
                            $('#submitForm')[0].reset();
                        }
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 500) {
                            console.log('ok');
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
                                $('#submitForm')[0].reset();
                            });
                        }
                    }
                });
            });

            // $('#write_off_amount').blur(function(e) {
            //     var amount = $(this).val();
            //     var default_amount = $('#total_default').val();
            //     if (default_amount < amount) {
            //         $(this).val(' ');
            //     }
            // });

        </script>
    @endsection
