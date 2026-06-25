@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .d-flex>.btn {
        margin-right: 5px;
        /* Adjust spacing between buttons */
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Add Facility Detail
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Add Facility Detail
        @endslot
    @endcomponent
    <style>
        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.3;
            }
        }

        .alert-blink {
            animation: blink 1s infinite;
        }
    </style>

    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Show Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer Code <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="customer_code" id="view_customer_code"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Code <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="facility_code" id="view_facilityCode"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Inspection Date <span
                                        class="text-danger">*</span>
                                    :</label>
                                <input type="text" class="form-control" data-provider="flatpickr "
                                    data-date-format="Y-m-d" name="inspection_date" id="view_inspection_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Product <span class="text-danger">*</span>
                                    :</label>
                                <input type="text" name="product_id" id="view_product_id" class="form-control"
                                    data-live-search="true" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Period <span class="text-danger">*</span>
                                    :</label>
                                <input type="text" name="period" id="view_product_period"
                                    class="form-control custom-select" data-live-search="true" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Repayment Type <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="repayment_type" id="view_repayment_type"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Amount <span
                                        class="text-danger">*</span>
                                    :</label>
                                <input type="number" class="form-control" name="facility_amount" id="view_facility_amount"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Interest Rate (%) <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="interest_rate" id="view_interest_rate"
                                    disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">No of Installment <span
                                        class="text-danger">*</span> :</label>
                                <input type="number" class="form-control" name="no_installment"
                                    id="view_no_of_installment" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Total Interest Amount <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="total_interest_amount "
                                    id="view_total_interest_amount" disabled>
                            </div>
                        </div>
                        <hr class="mt-2 mb-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Bank Name</label>
                                <input type="text" name="bank_id" id="view_bank_id" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Branch Name
                                    :</label>
                                <input type="text" name="branch_id" id="view_branch_id" class="form-control"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Account Number :</label>
                                <input type="text" class="form-control" name="bank_account_no"
                                    id="view_bank_account_no" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="row justify-content-center" id="inquery_data" style="display: none;">
                    <div class="col-md-8 text-center">
                        <!-- Blinking Alert -->
                        <div class="alert alert-info d-flex align-items-center justify-content-center gap-2 alert-blink d-none"
                            role="alert" id="errorMessage">
                            <i class="bi bi-info-circle-fill fs-4"></i>
                            <div>
                                <strong>Info:</strong> Approved facility amount for customer.
                            </div>
                        </div>

                        <!-- Facility Amount Card -->
                        <div class="bg-light border rounded p-4 mt-2 shadow-sm" id="approved_facility_wrapper">
                            <p class="mb-0 fw-semibold text-primary fs-5">Approved Facility Amount:
                                <span id="approved_facility_amount"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.bl_facility.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_code" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_code" id="customer_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_code" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inspection_date" class="col-form-label">Inspection Date <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                        data-date-format="Y-m-d" name="inspection_date" id="inspection_date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_id" class="col-form-label">Product <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <select name="product_id" id="product_id" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value=""> Choose</option>
                                        {{-- @foreach ($products as $key => $product)
                                            <option value="{{ $product->id }}">{{ $product->product_name }} ( Cycle No - {{ $product->cycle_no}} ) </option>
                                    @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product_period" class="col-form-label">Period <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <select name="period" id="product_period" class="form-control is-invalid js-select2"
                                        data-live-search="true">
                                        <option value="">Choose</option>
                                        <!-- Add your options here -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="repayment_type" class="col-form-label">Repayment Type <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="repayment_type" id="repayment_type"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_amount" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="number" class="form-control" name="facility_amount"
                                        id="facility_amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="interest_rate" class="col-form-label">Interest Rate (%) <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="interest_rate" id="interest_rate"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_interest_amount" class="col-form-label">Total Interest Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_interest_amount"
                                        id="total_interest_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="no_of_installment" class="col-form-label">No of Installment <span
                                            class="text-danger">*</span> :</label>
                                    <input type="number" class="form-control" name="no_installment"
                                        id="no_of_installment" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="installment_value" class="col-form-label">Installment Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="number" class="form-control" name="installment" id="installment_value"
                                        readonly>
                                </div>
                                <input type="hidden" name="od_rate" id="od_rate">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="route_id" class="col-form-label">Route <span class="text-danger">*</span>
                                        :</label>
                                    <select name="route_id" id="route_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                            <hr class="mt-2 mb-2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_id" class="col-form-label">Bank Name :</label>
                                    <select name="bank_id" id="bank_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_id" class="col-form-label">Branch Name :</label>
                                    <select name="branch_id" id="branch_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_account_no" class="col-form-label">Account Number :</label>
                                    <input type="text" class="form-control" name="bank_account_no"
                                        id="bank_account_no">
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
    <div class="modal fade" data-bs-backdrop="static" id="view-schedule" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel-schedule" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title text-center text-capitalize" id="varyingcontentModalLabel-schedule">Loan
                        Schedule</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Period</th>
                                        <th>Due Date</th>
                                        <th>Interest Due Amount</th>
                                        <th>Capital Due Amount</th>
                                        <th>Installment Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="loan-schedule-body">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Facility Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('business_loan-application-business_loan_facility-view')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Facility Details
                            </button>
                        </div>
                    @endcan
                    <div class="table-responsive">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="facility_status">Facility Status</label>
                                        <select name="branch_id" id="facility_status" class="form-control js-select2">
                                            <option value="all">All</option>
                                            <option value="pending">Pending</option>
                                            <option value="canceled">Canceled</option>
                                            <option value="pending-cancel">Pending Cancel</option>
                                            <option value="reject-cancel">Reject-Cancel</option>
                                            <option value="activated">Activated</option>
                                            <option value="matured">Matured</option>
                                            <option value="settled">Settled</option>
                                            <option value="write-of">Write-of</option>
                                            <option value="rejected">Rejected</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1 mt-4">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-info" id="search">Search
                                    </button>
                                    <div class="spinner-border text-primary" role="status" style="display: none"></div>
                                </div>
                            </div>
                        </div>
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col" style="text-transform: capitalize">customer Name</th>
                                    <th scope="col" style="text-transform: capitalize">customer code</th>
                                    <th scope="col" style="text-transform: capitalize">customer NIC</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">inspection date</th>
                                    <th scope="col" style="text-transform: capitalize">Granting date</th>
                                    <th scope="col" style="text-transform: capitalize">Due date</th>
                                    <th scope="col" style="text-transform: capitalize">facility amount</th>
                                    <th scope="col" style="text-transform: capitalize">Agreed amount</th>
                                    <th scope="col" style="text-transform: capitalize">interest rate (%)</th>
                                    <th scope="col" style="text-transform: capitalize">Interest Amount</th>
                                    <th scope="col" style="text-transform: capitalize">Current Balance</th>
                                    <th scope="col" style="text-transform: capitalize">repayment type</th>
                                    <th scope="col" style="text-transform: capitalize">period</th>
                                    <th scope="col" style="text-transform: capitalize">installment</th>
                                    <th scope="col" style="text-transform: capitalize">chrges status</th>
                                    <th scope="col" style="text-transform: capitalize">facility status</th>
                                    <th scope="col" style="text-transform: capitalize">approved status</th>
                                    <th scope="col" style="text-transform: capitalize">created & updated at</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="facilityCancel" tabindex="-1"
        aria-labelledby="exampleModalgridLabel" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Facility Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormReject"
                        action="{{ route('business_loan.bl_facility_cancel.store') }}">
                        @csrf
                        <input type="hidden" name="facility_id" id="cancel_facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="request_user_remark" name="request_user_remark" placeholder="Enter Comment"></textarea>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </form>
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
                dom: '<"top"lBf>rt<"bottom"ip> <"clear" >',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                lengthMenu: [
                    [10, 25, 50, 1000, -1],
                    [10, 25, 50, 100, "All"]
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('business_loan.bl_facility.index') }}",
                    data: function(d) {
                        d.facility_status = $('#facility_status').val();
                    }
                },
                drawCallback: function() {
                    // Hide spinner and show search button after successful response
                    $('.spinner-border').hide();
                    $('#search').show();
                },

                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial',
                        width: '400%'
                    }, {
                        data: 'customer.code',
                        name: 'customer.code'
                    }, {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },

                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    }, {
                        data: 'inspection_date',
                        name: 'inspection_date'
                    }, {
                        data: 'grunting_date',
                        name: 'grunting_date'
                    }, {
                        data: 'due_date',
                        name: 'due_date'
                    },

                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    }, {
                        data: 'agreed_amount',
                        name: 'agreed_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    }, {
                        data: 'interest_rate',
                        name: 'interest_rate'
                    }, {
                        data: 'interest_amount',
                        name: 'interest_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    }, {
                        data: 'current_balance',
                        name: 'current_balance',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    }, {
                        data: 'repayment_type',
                        name: 'repayment_type'
                    }, {
                        data: 'period',
                        name: 'period'
                    }, {
                        data: 'installment',
                        name: 'installment',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    }, {
                        data: 'facility_charges_status',
                        name: 'facility_charges_status'
                    }, {
                        data: 'facility_status',
                        name: 'facility_status'
                    }, {
                        data: 'approved_status',
                        name: 'approved_status'
                    }, {
                        data: 'created_and_updated_at',
                        name: 'created_and_updated_at'
                    }, {
                        data: 'action',
                        name: 'action'
                    }
                ],
            });
            $("#search").on("click", function() {
                $('.spinner-border').show();
                $('#search').hide();
                table.draw();
            });

        });

        $(document).on('change', '#customer_code', function() {
            try {
                var code = $(this).val();
                form_reset();
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/get_customer_detail_for_facility',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#facility_code').val(' ');
                        $('#facility_code').val(response.code);
                        var select = $('#product_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' +
                                option.product_name + '</option>');
                        });

                        var routes = $('#route_id');
                        routes.empty();
                        routes.append('<option value="">--Select One--</option>');
                        $.each(response.routes, function(index, option) {
                            routes.append('<option value="' + option.id + '">' + option
                                .route_name + '</option>');
                        });

                        if (response.inquery_data) {
                            $('#inquery_data').show();
                            $('#approved_facility_amount').text(response.inquery_data
                                .approved_facility_amount + ' LKR');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#facility_code').val(' ');
                        console.error('AJAX Error:', error);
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
                                $('#facility_code').val(' ');
                                $('#customer_code').val(' ');
                                // location.reload();
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('change', '#product_id', function() {
            try {
                var id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/bl_facility_details/get_product_periods',
                    type: 'get',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#product_period').val(' ');
                        $('#repayment_type').val(' ');
                        $('interest_rate').val(' ');
                        $('#total_interest_amount').val(' ');
                        $('#no_of_installment').val(' ');
                        $('#installment_value').val(' ');
                        $('#od_rate').val(' ');
                        var select = $('#product_period');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.period_data.id + '">' +
                                option.period_data.period + '-' + option.period_data.type +
                                '</option>');
                        });
                        select.selectpicker('refresh');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('change', '#product_period', function() {
            try {
                var id = $(this).val();
                var product_id = $('#product_id').val();
                $('#total_interest_amount').val(' ');
                $('#no_of_installment').val(' ');
                $('#installment_value').val(' ');
                $('#interest_rate').val(' ');
                $('#repayment_type').val(' ');
                $('#od_rate').val(' ');
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/bl_facility_details/get_product_periods_rate',
                    type: 'get',
                    data: {
                        id: id,
                        product_id: product_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        $('#interest_rate').val(response.data.interest_rate);
                        $('#od_rate').val(response.data.od_rate);
                        $('#repayment_type').val(response.data.period_data.type);
                    },
                    error: function(xhr, status, error) {
                        $('#interest_rate').val(' ');
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#facility_amount', function() {
            try {
                var facility_amount = $(this).val();
                var product_period = $('#product_period').val();
                var interest_rate = $('#interest_rate').val();
                $('#total_interest_amount').val(' ');
                $('#no_of_installment').val(' ');
                $('#installment_value').val(' ');
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/bl_installment_schedule',
                    data: {
                        product_period: product_period,
                        facility_amount: facility_amount,
                        interest_rate: interest_rate,
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#total_interest_amount').val(response.data.total_interest_amount.toFixed(2));
                        $('#no_of_installment').val(response.data.no_of_installment);
                        $('#installment_value').val(response.data.installment_value.toFixed(2));
                    },
                    error: function(xhr, status, error) {
                        $('#total_interest_amount').val(' ');
                        $('#no_of_installment').val(' ');
                        $('#installment_value').val(' ');
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        function form_reset() {
            $('#facility_code').val(' ');
            $('#inspection_date').val(' ');
            $('#product_id').val(' ');
            $('#repayment_type').val(' ');
            $('#facility_amount').val(' ');
            $('#interest_rate').val(' ');
            $('#total_interest_amount').val(' ');
            $('#no_of_installment').val(' ');
            $('#installment_value').val(' ');
            $('#od_rate').val(' ');
            $('#product_period').val(' ');

        }

        $(document).on('click', '#btnView', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/business_loan/bl_facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#view_customer_code').val(data.facility_details.customer.code);
                    $('#view_facilityCode').val(data.facility_details.facility_code);
                    $('#view_inspection_date').val(data.facility_details.inspection_date);
                    $('#view_product_id').val(data.facility_details.products.product_name);
                    $('#view_product_period').val(data.facility_details.period);
                    $('#view_repayment_type').val(data.facility_details.repayment_type);
                    $('#view_facility_amount').val(data.facility_details.facility_amount);
                    $('#view_interest_rate').val(data.facility_details.interest_rate);
                    $('#view_total_interest_amount').val(data.facility_details.interest_balance);
                    $('#view_no_of_installment').val(data.facility_details.no_installment);
                    $('#view_installment_value').val(data.facility_details.installment);
                    $('#view_bank_id').val(data.facility_details.bank_details.bank.bank_name ?? '');
                    $('#view_branch_id').val(data.facility_details.bank_details.branch
                        .bank_branch_name ?? '');
                    $('#view_bank_account_no').val(data.facility_details.bank_details.bank_account_no ??
                        '');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $(document).on('change', '#bank_id', function() {
            try {
                var id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/facility_details/get_bank_branches/' + id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        var select = $('#branch_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .bank_branch_code + " - " + option.bank_branch_name +
                                '</option>');
                        });
                        select.trigger('choice');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('customer_code')) {
                const customerCode = urlParams.get('customer_code');
                $('.add-new').click();
                $('#customer_code').val(customerCode).trigger('change');
                urlParams.delete('customer_code');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                history.replaceState(null, '', newUrl);
            }
        });

        $(document).on('click', '.btn-schedule', function() {
            const id = $(this).data('data');
            $.ajax({
                type: 'GET',
                url: "/business_loan/reports/installment_schedule/" + id,
                processData: false,
                contentType: false,
                success: function(data) {
                    console.log(data);

                    function populateLoanSchedule(data) {
                        const tableBody = document.getElementById('loan-schedule-body');
                        tableBody.innerHTML = ''; // Clear existing rows

                        data.forEach(item => {
                            const row = document.createElement('tr');
                            row.innerHTML =
                                `<td>${item.period}</td> <td>${item.due_date}</td>
                                <td>${item.interest_due_amount.toFixed(2)}</td>
                                <td>${item.capital_due_amount.toFixed(2)}</td>
                                <td>${item.installment_amount.toFixed(2)}</td>`;
                            tableBody.appendChild(row);
                        });
                    }

                    // Populate the table with the data received from AJAX response
                    populateLoanSchedule(data);
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#view-schedule').modal('show');
        });

        $(document).on('click', '#btnCancel', function() {
            try {
                var id = $(this).data('id');
                $('#cancel_facility_id').val(id);
                $('#facilityCancel').modal('show');
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('change', '#bank_account_no', function() {
            try {
                var accNo = $(this).val();
                var cusCode = $('#customer_code').val();

                $.ajax({
                    type: 'GET',
                    url: '/business_loan/find-exist-bank_acc',
                    data: {
                        bank_account_no: accNo,
                        customer_code: cusCode,
                    },
                    dataType: 'json',
                    success: function(response) {},
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        if (xhr.status === 422) {
                            var errorMessage = xhr.responseJSON
                                .message;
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
                                $('#bank_account_no').val(' ');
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
