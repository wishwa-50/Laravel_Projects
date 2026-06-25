@extends('layouts.master')
@section('title')
    Settlement & Rebate
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Personal Loan
        @endslot
        @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Settlement & Rebate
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
                    <form id="submitForm" method="POST"
                          action="{{ route('personal_loan.pl_settlement_and_rebate.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code :<span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Granting Date :<span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="granting_date" id="granting_date" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_name" id="customer_name"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_amount" id="facility_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Interest Rate <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="intrest_rate" id="intrest_rate"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Interest Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="interest_amount" id="interest_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Period <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="period" id="period" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Due Count <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="due_count" id="due_count" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Installment <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="installment_amount"
                                           id="installment_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Total Paid Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_amount"
                                           id="total_paid_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Total Paid Capital <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_capital"
                                           id="total_paid_capital" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Paid Interest <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_interest"
                                           id="total_paid_interest" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Paid Default <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid_default"
                                           id="total_paid_default" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Total Areas Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_areas" id="total_areas"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Balance Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="loan_balance_amount"
                                           id="loan_balance_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Future Interest <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="future_interest"
                                           id="future_interest" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Status <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="loan_status" id="loan_status"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Rebate (%) <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="rebate" id="rebate">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Deduction Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="deduction_amount"
                                           id="deduction_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">New Facility Balance <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="new_loan_balance"
                                           id="new_loan_balance" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark<span
                                            class="text-danger">*</span> :</label>
                                    <textarea type="text" class="form-control" name="request_remark" id="request_remark"
                                              cols="10"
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
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Settlement & Rebate</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-operation-settlement_and_rebate-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                    data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Settlement &
                                Rebate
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
                            <th scope="col">Action</th>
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
                $(function () {
                    var table = $('.data-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: "",
                        columns: [{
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
                            {
                                data: 'action',
                                name: 'action'
                            },
                        ],

                    });
                });

                $(document).on('change', '#facility_code', function () {
                    try {
                        var code = $(this).val();
                        $.ajax({
                            type: 'GET',
                            url: '{{route('pl_settlement_and_rebate.get_by_facility_code')}}',
                            type: 'get',
                            data: {
                                code: code
                            },
                            dataType: 'json',
                            success: function (response) {
                                var total_intrest = response.data.agreed_amount - response.data.facility_amount;
                                $('#granting_date').val(response.data.grunting_date);
                                $('#nic').val(response.data.customer.nic);
                                $('#customer_name').val(response.data.customer.name_with_initial);
                                $('#facility_amount').val((response.data.facility_amount).toFixed(2));
                                $('#intrest_rate').val((response.data.interest_rate).toFixed(2));
                                $('#interest_amount').val((total_intrest).toFixed(2));
                                $('#period').val(response.data.period);
                                $('#due_count').val(response.data.due_installment_count);
                                $('#installment_amount').val(response.data.installment);
                                $('#total_paid_amount').val((response.data.total_paid_amount).toFixed(2));
                                $('#total_paid_capital').val(response.data.total_paid_capital);
                                $('#total_paid_interest').val(response.data.total_paid_interest);
                                $('#total_paid_default').val(response.data.total_paid_default);
                                $('#total_areas').val((response.data.arrears_amount).toFixed(2));
                                $('#loan_balance_amount').val((response.data.current_balance).toFixed(2));
                                var total_due_interest = response.data.total_due_interest;
                                var future_interest = total_intrest - total_due_interest;
                                $('#future_interest').val((future_interest).toFixed(2));
                                $('#loan_status').val(response.data.facility_status);

                            },
                            error: function (xhr, status, error) {
                                console.error('AJAX Error:', error);
                            }
                        });
                    } catch (error) {
                        console.error('Error:', error);
                    }
                });
                $(document).on('change', '#rebate', function () {
                    $('#deduction_amount').val('');
                    $('#new_loan_balance').val('');
                    var rebate = $('#rebate').val();
                    var future_interest = $('#future_interest').val();
                    var deduction_amount = 0;
                    if (rebate <= 100) {
                        deduction_amount = future_interest * rebate / 100;
                    } else {
                        $('#rebate').val('');
                        $('#deduction_amount').val('');
                        $('#new_loan_balance').val('');
                    }
                    $('#new_loan_balance').val('');
                    $('#deduction_amount').val((deduction_amount).toFixed(2));
                    var loan_balance_amount = $('#loan_balance_amount').val()
                    var new_loan_balance = loan_balance_amount - deduction_amount;
                    $('#new_loan_balance').val((new_loan_balance).toFixed(2));
                });
                $(document).on('click', '.btn-show', function () {
                    var data = $(this).data('data');
                    $('.modal-footer').hide();
                    $('#facility_code').val(data.facility.facility_code);
                    $('#granting_date').val(data.granting_date);
                    $('#nic').val(data.facility.customer.nic);
                    $('#customer_name').val(data.facility.customer.name_with_initial);
                    $('#facility_amount').val((data.facility_amount).toFixed(2));
                    $('#intrest_rate').val((data.intrest_rate).toFixed(2));
                    $('#interest_amount').val((data.interest_amount).toFixed(2));
                    $('#period').val(data.period);
                    $('#due_count').val(data.due_count);
                    $('#installment_amount').val(data.installment_amount);
                    $('#total_paid_amount').val((data.total_paid_amount).toFixed(2));
                    $('#total_paid_capital').val(data.total_paid_capital);
                    $('#total_paid_interest').val(data.total_paid_interest);
                    $('#total_paid_default').val(data.total_paid_default);
                    $('#total_areas').val((data.total_areas).toFixed(2));
                    $('#loan_balance_amount').val((data.loan_balance_amount).toFixed(2));
                    $('#future_interest').val((data.future_interest).toFixed(2));
                    $('#loan_status').val(data.loan_status);
                    $('#rebate').val(data.rebate);
                    $('#deduction_amount').val(data.deduction_amount);
                    $('#new_loan_balance').val(data.new_loan_balance);
                    $('#request_remark').val(data.request_remark);

                });
            </script>
@endsection
