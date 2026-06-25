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
    Letter Inactive
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Letter Inactive
        @endslot
    @endcomponent
    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Show Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer Code <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="customer_code" id="customer_code"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Code <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="facility_code" id="facilityCode"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Inspection Date <span
                                        class="req_star">*</span>
                                    :</label>
                                <input type="text" class="form-control" data-provider="flatpickr "
                                       data-date-format="Y-m-d" name="inspection_date" id="inspection_date"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Product <span class="req_star">*</span>
                                    :</label>
                                <input type="text" name="product_id" id="product_id" class="form-control"
                                       data-live-search="true" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Period <span
                                        class="req_star">*</span>
                                    :</label>
                                <input type="text" name="period" id="product_period"
                                       class="form-control custom-select"
                                       data-live-search="true" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Repayment Type <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="repayment_type"
                                       id="repayment_type"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Amount <span
                                        class="req_star">*</span>
                                    :</label>
                                <input type="number" class="form-control" name="facility_amount"
                                       id="facility_amount" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Interest Rate (%) <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="interest_rate" id="interest_rate"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Total Interest Amount <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="total_interest_amount "
                                       id="total_interest_amount" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">No of Installment <span
                                        class="req_star">*</span> :</label>
                                <input type="number" class="form-control" name="no_installment"
                                       id="no_of_installment"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Installment Amount <span
                                        class="req_star">*</span> :</label>
                                <input type="number" class="form-control" name="installment"
                                       id="installment_value"
                                       disabled>
                            </div>
                        </div>
                        <hr class="mt-2 mb-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Bank Name</label>
                                <input type="text" name="bank_id" id="bank_id" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Branch Name <span
                                        class="req_star">*</span> :</label>
                                <input type="text" name="branch_id" id="branch_id" class="form-control"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Account Number <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="bank_account_no"
                                       id="bank_account_no" disabled>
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
    <!--end row-->

    <div class="modal fade" data-bs-backdrop="static" id="approveModel" tabindex="-1"
         aria-labelledby="exampleModalgridLabel"
         aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Inactive</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitForm" action="{{route('group_loan.letter_inactive')}}">
                        @csrf
                        <input type="hidden" name="facility_id" id="facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment"
                                              placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close
                                    </button>
                                    <button type="submit" class="btn btn-success">Approve</button>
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
                    <h4 class="card-title mb-0 flex-grow-1"> Letter Inactive</h4>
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
                            <th style="text-transform: capitalize">Fac amount</th>
                            <th style="text-transform: capitalize">interest amount</th>
                            <th style="text-transform: capitalize">interest rate</th>
                            <th style="text-transform: capitalize">Installment</th>
                            <th style="text-transform: capitalize">status</th>
                            <th style="text-transform: capitalize">Comment</th>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true
                ajax: "{{ route('group_loan.letter_inactive_view')}}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'facility.customer.code', name: 'code'},
                    {data: 'facility.facility_code', name: 'facility_code'},
                    {data: 'facility.customer.name_with_initial', name: 'name_with_initial'},
                    {data: 'facility.customer.mobile_no', name: 'mobile_no'},
                    {data: 'facility.facility_amount', name: 'facility_amount'},
                    {data: 'facility.interest_balance', name: 'interest_balance'},
                    {data: 'facility.interest_rate', name: 'interest_rate'},
                    {data: 'facility.installment', name: 'installment'},
                    {data: 'status', name: 'status'},
                    {data: 'comment', name: 'comme'},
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

        $('#type').change(function (e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });

        $(document).on('click', '#btnApprove', function () {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnView', function () {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/group_loan/facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function (data) {
                    $('#customer_code').val(data.customer.code);
                    $('#facilityCode').val(data.facility_code);
                    $('#inspection_date').val(data.inspection_date);
                    $('#product_id').val(data.products.product_name);
                    $('#product_period').val(data.period);
                    $('#repayment_type').val(data.repayment_type);
                    $('#facility_amount').val(data.facility_amount);
                    $('#interest_rate').val(data.interest_rate);
                    $('#total_interest_amount').val(data.interest_balance);
                    $('#no_of_installment').val(data.no_installment);
                    $('#installment_value').val(data.installment);
                    $('#bank_id').val(data.bank_details.bank.bank_name);
                    $('#branch_id').val(data.bank_details.branch.bank_branch_name);
                    $('#bank_account_no').val(data.bank_details.bank_account_no);
                },
                error: function (xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });
    </script>
@endsection
