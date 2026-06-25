@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

</style>
{{-- yajra dataTables --}}
@section('title')
Settlement And Rebate Report
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Business Loan
@endslot
@slot('li_2')
Reports
@endslot
@slot('title')
Settlement And Rebate Report
@endslot
@endcomponent
<!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Settlement & Rebate </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.bl_settlement_and_rebate.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_code" class="col-form-label">Facility Code :<span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="granting_date" class="col-form-label">Granting Date :<span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="granting_date" id="granting_date" readonly>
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
                                    <label for="customer_name" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_name" id="customer_name"
                                        readonly>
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
                                    <label for="intrest_rate" class="col-form-label">Interest Rate <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="intrest_rate" id="intrest_rate"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="interest_amount" class="col-form-label">Interest Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="interest_amount" id="interest_amount"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="period" class="col-form-label">Period <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="period" id="period" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="due_count" class="col-form-label">Due Count <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="due_count" id="due_count" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="installment_amount" class="col-form-label">Installment <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="installment_amount"
                                        id="installment_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_paid_amount" class="col-form-label">Total Paid Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_amount"
                                        id="total_paid_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_paid_capital" class="col-form-label">Total Paid Capital <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_capital"
                                        id="total_paid_capital" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_paid_interest" class="col-form-label">Paid Interest <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_interest"
                                        id="total_paid_interest" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_paid_default" class="col-form-label">Paid Default <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_default"
                                        id="total_paid_default" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_areas" class="col-form-label">Total Areas Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_areas" id="total_areas"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="loan_balance_amount" class="col-form-label">Facility Balance Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="loan_balance_amount"
                                        id="loan_balance_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="future_interest" class="col-form-label">Future Interest <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="future_interest"
                                        id="future_interest" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="loan_status" class="col-form-label">Facility Status <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="loan_status" id="loan_status"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rebate" class="col-form-label">Rebate (%) <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="rebate" id="rebate">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="deduction_amount" class="col-form-label">Deduction Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="deduction_amount"
                                        id="deduction_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="new_loan_balance" class="col-form-label">New Facility Balance <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="new_loan_balance"
                                        id="new_loan_balance" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="request_remark" class="col-form-label">Remark<span
                                            class="text-danger">*</span> :</label>
                                    <textarea type="text" class="form-control" name="request_remark" id="request_remark" cols="10"
                                        rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                <h4 class="card-title mb-0 flex-grow-1">Collection Details</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search_branch_id">Branch</label>
                            <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                <option value="">Choose Branch</option>
                                <option value="all">All</option>
                                @foreach ($branchs as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="facility_code_search">Facility Code</label>
                            <input type="text" class="form-control" id="facility_code_search" name="facility_code" placeholder="Facility Code">
                        </div>
                    </div>
                    {{-- <div class="col-md-2">
                        <div class="form-group">
                            <label for="nic_code_search">Customer NIC</label>
                            <input type="text" class="form-control" id="nic_code_search" name="nic" placeholder="Customer NIC">
                        </div>
                    </div> --}}
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="to">Date Range</label>
                            <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo" id="to" placeholder="Date Range" required>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-info" id="search">Search
                        </button>
                        <div class="spinner-border spinner-border-2 text-primary" role="status" style="display: none"></div>
                    </div>
                    {{-- <div class="col-md-3">
                        <div class="form-group">
                            <label for="search_status">Status</label>
                            <select name="search_status" id="search_status" class="form-control js-select2">
                                <option value="all" selected>All</option>
                                <option value="approved">Approved</option>
                                <option value="pending">Pending</option>
                                <option value="pending_rejection">Pending Rejection</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div> --}}
                </div>
                <div class="row mt-4">
                    
                    
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                                <th scope="col">#</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Facility Amount</th>
                                <th scope="col">Interest Rate</th>
                                <th scope="col">Period</th>
                                <th scope="col">Due Count</th>
                                <th scope="col">Installment</th>
                                <th scope="col">Rebate</th>
                                <th scope="col">Total Paid Amount</th>
                                <th scope="col">Total Paid Capital</th>
                                <th scope="col">Paid Interest</th>
                                <th scope="col">Paid Default</th>
                                <th scope="col">Future Interest</th>
                                <th scope="col">Deduction Amount</th>
                                <th scope="col">New Facility Balance</th>
                                <th scope="col">Request User</th>
                                <th scope="col">Remark</th>
                                <th scope="col">Status</th>
                                {{-- <th scope="col">Action</th> --}}
                            </tr>
                    </thead>
                </table>
            </div>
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
            processing: true
            , serverSide: true
            , dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , autoWidth: false
            , ajax: {
                url: "{{route('business_loan.settlement_and_rebate_report')}}"
                , data: function(d) {
                    d.branch_id = $('#search_branch_id').val();
                    d.facility_code = $('#facility_code_search').val();
                    d.nic = $('#nic_code_search').val();
                    d.to = $('#to').val();
                    d.status = $('#search_status').val();
                }
            }
            , drawCallback: function() {
                    // Hide spinner and show search button after successful response
                    $('.spinner-border-2').hide();
                    $('#search').show();
                }
            , columns: [
                {
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'facility.facility_code',
                    name: 'facility.facility_code'
                },
                {
                    data: 'facility.customer.nic',
                    name: 'facility.customer.nic'
                },
                {
                    data: 'facility.customer.name_with_initial',
                    name: 'facility.customer.name_with_initial'
                },
                {
                    data: 'facility_amount',
                    name: 'facility_amount'
                },
                {
                    data: 'intrest_rate',
                    name: 'intrest_rate'
                },

                {
                    data: 'period',
                    name: 'period'
                },
                {
                    data: 'due_count',
                    name: 'due_count'
                },
                {
                    data: 'installment_amount',
                    name: 'installment_amount'
                },
                {
                    data: 'rebate',
                    name: 'rebate'
                },
                {
                    data: 'total_paid_amount',
                    name: 'total_paid_amount'
                },
                {
                    data: 'total_paid_capital',
                    name: 'total_paid_capital'
                },
                {
                    data: 'total_paid_interest',
                    name: 'total_paid_interest'
                },
                {
                    data: 'total_paid_default',
                    name: 'total_paid_default'
                },
                {
                    data: 'future_interest',
                    name: 'future_interest'
                },
                {
                    data: 'deduction_amount',
                    name: 'deduction_amount'
                },
                {
                    data: 'new_loan_balance',
                    name: 'new_loan_balance'
                },
                {
                    data: 'request_user.name',
                    name: 'request_user.name'
                },
                {
                    data: 'request_remark',
                    name: 'request_remark'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                // {
                //     data: 'action',
                //     name: 'action'
                // },
            ]
        , });
        $("#search").on("click", function() {
            $('.spinner-border-2').show();
            $('#search').hide();
            table.draw();
        });
    });

   

</script>
@endsection
