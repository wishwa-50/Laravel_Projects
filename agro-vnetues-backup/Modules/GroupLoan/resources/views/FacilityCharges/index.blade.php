@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Facility Charges
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Cashier
        @endslot
        @slot('li_2')
            Micro Loan
        @endslot
        @slot('title')
            Facility Charges
        @endslot
    @endcomponent

    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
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
                                <label for="message-text" class="col-form-label">Total Interest Amount <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="total_interest_amount "
                                    id="view_total_interest_amount" disabled>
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
                                <label for="message-text" class="col-form-label">Installment Amount <span
                                        class="text-danger">*</span> :</label>
                                <input type="number" class="form-control" name="installment"
                                    id="view_installment_value" disabled>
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
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Facility Charge</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.group_loan_charges.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="facility_code" name="facility_code"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Code<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="customer_code" name="customer_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="name_with_initial"
                                        name="name_with_initial" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer NIC<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="customer_nic" name="customer_nic"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Amount<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="facility_amount"
                                        name="facility_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Charges Amount<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="charge_amount" name="charge_amount"
                                        readonly>
                                </div>
                            </div>
                            <div class="form-group col-md-12 mt-4">
                                <table class="table table-striped table-bordered " id="facility_cahrges">
                                    <thead>
                                        <tr>
                                            <th scope="col">Charges Name</th>
                                            <th scope="col">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <th scope="col">Total Amount</th>
                                        <th scope="col"></th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="paid_amount" class="col-form-label">Paid Amount<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="paid_amount" name="paid_amount"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Payment Type <span
                                            class="text-danger">*</span>:</label>
                                    <select name="payment_type" id="payment_type" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        <option value="cash"> Cash</option>
                                        <option value="cheque"> Cheque</option>
                                        <option value="transfer"> Fund Transfer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="is_cheque row" style="display: none">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Bank Name <span class="text-danger">*</span> :</label>
                                        <select name="bank_id" id="bank_id" class="form-control js-select2" data-live-search="true">
                                            <option value="">-- select --</option>
                                            @foreach($banks as $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Cheque No. <span class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="cheque_no" id="cheque_no">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Cheque Date <span class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="cheque_date" id="cheque_date" data-provider="flatpickr" data-date-format="Y-m-d" data-deafult-date="Your Default Date">
                                    </div>
                                </div>
                            </div>
                            <div class="row is_transfer" style="display: none">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Deposit Bank <span class="text-danger">*</span> :</label>
                                        <select name="deposit_bank_id" id="deposit_bank_id" class="form-control js-select2" data-live-search="true">
                                            <option value="">-- select --</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Account No" class="col-form-label">Account No. <span class="text-danger">*</span> :</label>
                                        <select name="account_id" id="account_id" class="form-control js-select2" data-live-search="true">
                                            <option value="">-- select --</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Reference. :</label>
                                        <input type="text" class="form-control" name="loan_code" id="loan_code">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="remark" class="col-form-label">Remark<span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" id="remark" name="remark">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-2">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="cashFormBtn" class="btn btn-primary save-button">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Facility Charges</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="search_branch_id" id="search_branch_id" class="form-control js-select2">
                                    <option value="">Choose</option>
                                    <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="facility_code_search"
                                    name="facility_code" placeholder="Facility Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="customer_code_search"
                                    name="customer_code" placeholder="Customer Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                    data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                    name="dateFrom" id="from" placeholder="Date From" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                    data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                    name="dateTo" id="to" placeholder="Date To" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">FDO</th>
                                    <th scope="col" style="text-transform: capitalize">inspection date</th>
                                    <th scope="col" style="text-transform: capitalize">Created date</th>
                                    <th scope="col" style="text-transform: capitalize">facility amount</th>
                                    <th scope="col" style="text-transform: capitalize">interest rate (%)</th>
                                    <th scope="col" style="text-transform: capitalize">repayment type</th>
                                    <th scope="col" style="text-transform: capitalize">period</th>
                                    <th scope="col" style="text-transform: capitalize">installment</th>
                                    <th scope="col" style="text-transform: capitalize">charges status</th>
                                    <th scope="col" style="text-transform: capitalize">approved status</th>
                                    <th scope="col">Action</th>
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
        $('#payment_type').change(function(e) {
            if ($(this).val() === 'cheque') {
                $('.is_cheque').show('slow');
                $('.is_transfer').hide('slow');
            } else if ($(this).val() === 'transfer') {
                $('.is_cheque').hide('slow');
                $('.is_transfer').show('slow');
            } else {
                $('.is_cheque').hide('slow');
                $('.is_transfer').hide('slow');
            }
        });
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('group_loan.group_loan_charges.index') }}",
                    data: function(d) {
                        d.branch_id = $('#search_branch_id').val();
                        d.facility_code = $('#facility_code_search').val();
                        d.customer_code = $('#customer_code_search').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                    }
                }
                , drawCallback: function() {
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
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'fdo',
                        name: 'fdo'
                    },
                    {
                        data: 'inspection_date',
                        name: 'inspection_date'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },

                    {
                        data: 'facility_amount',
                        name: 'facility_amount'
                    },
                    {
                        data: 'interest_rate',
                        name: 'interest_rate'
                    },
                    {
                        data: 'repayment_type',
                        name: 'repayment_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'installment',
                        name: 'installment'
                    },
                    {
                        data: 'facility_charges_status',
                        name: 'facility_charges_status'
                    },
                    {
                        data: 'approved_status',
                        name: 'approved_status'
                    },

                    {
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

        $(document).on('click', '#btnView', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/group_loan/facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#view_customer_code').val(data.customer?.code ?? '');
                    $('#view_facilityCode').val(data.facility_details?.facility_code ?? '');
                    $('#view_inspection_date').val(data.facility_details?.inspection_date ?? '');
                    $('#view_product_id').val(data.facility_details?.products?.product_name ?? '');
                    $('#view_product_period').val(data.facility_details?.period ?? '');
                    $('#view_repayment_type').val(data.facility_details?.repayment_type ?? '');
                    $('#view_facility_amount').val(data.facility_details?.facility_amount ?? '');
                    $('#view_interest_rate').val(data.facility_details?.interest_rate ?? '');
                    $('#view_total_interest_amount').val(data.facility_details?.interest_balance ?? '');
                    $('#view_no_of_installment').val(data.facility_details?.no_installment ?? '');
                    $('#view_installment_value').val(data.facility_details?.installment ?? '');
                    $('#view_bank_id').val(data.facility_details?.bank_details?.bank?.bank_name ?? '');
                    $('#view_branch_id').val(data.facility_details?.bank_details?.branch
                        ?.bank_branch_name ?? '');
                    $('#view_bank_account_no').val(data.facility_details?.bank_details
                        ?.bank_account_no ?? '');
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
                    dataType: 'json',
                    success: function(response) {
                        var select = $('#branch_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .bank_branch_name + '</option>');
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

        $(document).on('click', '.btn-payment', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: "/group_loan/group_loan_charges/get-facility-charges/" + id,
                data : {_token: "{{csrf_token()}}"},
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#facility_code').val(data.facility_code);
                    $('#customer_code').val(data.customer?.code);
                    $('#name_with_initial').val(data.customer?.name_with_initial);
                    $('#customer_nic').val(data.customer?.nic);
                    $('#facility_amount').val(data.facility_amount);

                    let cahrges = "#facility_cahrges";
                    if (data.charges) {
                        const resultRows = buildResultRows(data);
                        $(cahrges + " tbody").empty().append(resultRows);
                    }

                    function buildResultRows(data) {
                        let resulttag = "";
                        let totalAmount = 0;
                        $.each(data.charges, function(key, dataItem) {
                            let amount = 0;
                            if (dataItem.value_type == "rate") {
                                amount = data.facility_amount * dataItem.value / 100;
                            } else {
                                amount = dataItem.value;
                            }
                            amount = parseFloat(amount);
                            totalAmount += amount;
                            resulttag += "<tr>";
                            resulttag += "<td>" + dataItem.charge_name.loan_charge + "</td>";
                            resulttag += "<td>" + amount.toFixed(2) + "</td>";
                            resulttag += "</tr>";
                        });

                        // Update the table footer with the total amount
                        $("#facility_cahrges tfoot th:nth-child(2)").text(totalAmount.toFixed(2));
                        $('#paid_amount').val(totalAmount.toFixed(2));
                        $('#charge_amount').val(totalAmount.toFixed(2));
                        return resulttag;
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });
        $(document).ready(function() {
        $.ajax({
            url: '{{ route('group_loan.get_bank_accounts_by_banks')}}'
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                var deposit_banks = $('#deposit_bank_id');
                deposit_banks.empty();
                deposit_banks.append('<option value="">--Select One--</option>');

                $.each(data, function(index, item) {
                    deposit_banks.append('<option value="' + item.id + '">' + item.bank_name + '</option>');
                });
                deposit_banks.trigger('change');
            }
            , error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });

    });
    $('#deposit_bank_id').change(function(e) {
        $.ajax({
            url: '/group_loan/getBankAccountsByBank/' + $(this).val()
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                console.log(data);
                var accounts = $('#account_id');
                accounts.empty();
                accounts.append('<option value="">--Select One--</option>');

                $.each(data, function(index, item) {
                    accounts.append('<option value="' + item.id + '">' + item.account_name + '/' + item.account_no + '</option>');
                });
                accounts.trigger('change');
            }
            , error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });
    </script>
@endsection
