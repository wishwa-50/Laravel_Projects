@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }

    .search {
        position: relative;
        top: 38px !important;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Write Off Approval
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot
        @slot('li_2')
            Approvals
        @endslot
        @slot('title')
            Write Off Approval
        @endslot
    @endcomponent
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
                                <label for="message-text" class="col-form-label">Branch Name <span
                                        class="text-danger">*</span>
                                    :</label>
                                <input type="text" name="branch_id" id="view_branch_id" class="form-control"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Account Number <span
                                        class="text-danger">*</span> :</label>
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


    <div class="modal fade" data-bs-backdrop="static" id="approveModel" tabindex="-1"
        aria-labelledby="exampleModalgridLabel" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Write Off Approve</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitForm" action="{{ route('group_loan.facility_writeoff_approve') }}">
                        @csrf
                        <input type="hidden" name="facility_id" id="facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment" placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" id='approveButton' class="btn btn-success">Approve</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Write Off Approval</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th style="text-transform: capitalize">#</th>
                                <th style="text-transform: capitalize">customer code</th>
                                <th style="text-transform: capitalize">Facility code</th>
                                <th style="text-transform: capitalize">name</th>
                                <th style="text-transform: capitalize">contact no.</th>
                                <th style="text-transform: capitalize"> write_off_amount</th>
                                <th style="text-transform: capitalize">Fac amount</th>
                                <th style="text-transform: capitalize">interest amount</th>
                                <th style="text-transform: capitalize">interest rate</th>
                                <th style="text-transform: capitalize">Installment</th>
                                <th>Attachment</th>
                                <th style="text-transform: capitalize">action</th>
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
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('business_loan.bl_view_facility_writeoff_approve') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code'

                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'

                    },
                    {
                        data: 'facility.customer.name_with_initial',
                        name: 'facility.customer.name_with_initial'

                    },
                    {
                        data: 'facility.customer.mobile_no',
                        name: 'facility.customer.mobile_no'

                    },
                    {
                    data: 'write_off_amount'
                    , name: 'write_off_amount',
                    render: function(data, type, row) {
                    if (type === 'display' || type === 'filter') {
                    return parseFloat(data).toFixed(2);
                    }
                    return data;
                    }

                    },
                    {
                        data: 'facility.facility_amount',
                        name: 'facility.facility_amount',
                        render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                        return parseFloat(data).toFixed(2);
                        }
                        return data;
                        }


                    },
                    {
                        data: 'facility.interest_balance',
                        name: 'facility.interest_balance',
                        render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                        return parseFloat(data).toFixed(2);
                        }
                        return data;
                        }


                    },
                    {
                        data: 'facility.interest_rate',
                        name: 'facility.interest_rate'

                    },
                    {
                        data: 'facility.installment',
                        name: 'facility.installment',
                        render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                        return parseFloat(data).toFixed(2);
                        }
                        return data;
                        }
                    },
                    {
                        data:'write_off_attachment',
                        name:'write_off_attachment',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '150px'
                    },
                ],

            });
        });

        $('#type').change(function(e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });

        $(document).on('click', '#btnApprove', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#exampleModalgridLabel').text('Write Off Approve');
            $('#approveModel #submitForm').attr('action', "{{ route('business_loan.bl_facility_writeoff_approve') }}");
            $('#approveButton').text('Approve').removeClass('btn-danger');
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnReject', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#exampleModalgridLabel').text(' Write Off Approve Reject');
            $('#approveModel #submitForm').attr('action', "{{ route('business_loan.bl_facility_writeoff_reject') }}");
            $('#approveButton').text('Reject').addClass('btn-danger');
            $('#approveModel').modal("show");
        });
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
    </script>
@endsection
