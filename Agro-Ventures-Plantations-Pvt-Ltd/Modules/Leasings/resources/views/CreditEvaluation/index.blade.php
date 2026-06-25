@extends('layouts.master')
@section('title')
    Leasing
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Application
        @endslot
        @slot('title')
            Credit Evaluation
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Credit Evaluation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_credit_evaluation.store') }}">
                        @csrf
                        <div class="row m-1">
                            <fieldset>
                                <legend class="text-center">Customer and Business Information</legend>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Customer Code <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="customer_code"
                                                   id="customer_code" placeholder="Customer Code">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Facility Code <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="facility_code"
                                                   id="facility_code" placeholder="Facility Code" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Business Place Name
                                                :</label>
                                            <input type="text" class="form-control" name="business_place_name"
                                                   id="business_place_name" placeholder="Business Place Name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Business Contact No
                                                :</label>
                                            <input type="text" class="form-control" name="business_contact_no"
                                                   id="business_contact_no" placeholder="Business Contact No">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Business Address :</label>
                                            <input type="text" class="form-control" name="business_address"
                                                   id="business_address" placeholder="Business Address">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Nature of business
                                                :</label>
                                            <select class="form-control js-select2" id="business_category_id"
                                                    name="business_category_id">
                                                <option value="">Choose</option>
                                                {{-- @foreach ($business_category as $item)
                                                    <option value="{{ $item->id }}">{{ $item->sector }}</option>
                                                @endforeach --}}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Duration of business <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="duration_of_business"
                                                   id="duration_of_business" placeholder="Duration of business(Months)" value="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Profit From Business
                                                :</label>
                                            <input type="text" class="form-control" name="profit_of_business"
                                                   id="profit_of_business" value="0" placeholder="Profit From Business">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Net Salary <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="net_salary" id="net_salary"
                                                   placeholder="Net Salary">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend class="text-center">Other Income</legend>
                                <hr>
                                <div id="item-container">
                                    <!-- Initial item -->
                                    <div class="item">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="reason-text" class="col-form-label">Description
                                                        :</label>
                                                    <input type="text" class="form-control other_income_description"
                                                           name="other_income_description[]" placeholder="Description">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="amount-text" class="col-form-label">Amount :</label>
                                                    <input type="text" class="form-control other_income_amount"
                                                           name="other_income_amount[]" value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-1 plus-btn-container"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-sm btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-sm btn-danger minus-btn "><i
                                                            class="bx bx-minus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Total Other Income <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="other_income_total"
                                                   id="other_income_total" value="0" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label"><strong>Total Income <span
                                                    class="text-danger">*</span> :</strong></label>
                                        <input type="text" class="form-control" name="total_income" id="total_income"
                                               value="0" readonly>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend class="text-center">Deduction</legend>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Family Expenses<span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="family_expenses"
                                                   id="family_expenses" placeholder="Family Expenses">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend class="text-center">Credit Card Information</legend>
                                <hr>
                                <div id="credit_card_information">
                                    <!-- Initial item -->
                                    <div class="credit-card-item">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="card-number" class="col-form-label">Bank Name :</label>
                                                    <input type="text" class="form-control bank_name"
                                                           name="bank_name[]" placeholder="Credit Card Information">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="card-number" class="col-form-label">Credit Limit
                                                        :</label>
                                                    <input type="text" class="form-control credit_limit"
                                                           name="credit_limit[]" placeholder="Credit Limit">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="card-number" class="col-form-label">Monthly Commitment
                                                        :</label>
                                                    <input type="text" class="form-control monthly_commitment "
                                                           name="monthly_commitment[]" value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-1 plus-btn-container"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-sm btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-sm btn-danger minus-btn"><i
                                                            class="bx bx-minus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Total Credit Card
                                                Commitment
                                                <span class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="total_credit_card"
                                                   id="total_credit_card" value="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend class="text-center">Existing Loan Information</legend>
                                <hr>
                                <div id="existing_loan_Information">
                                    <!-- Initial item -->
                                    <div class="loan-item">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="company-text" class="col-form-label">Company :</label>
                                                    <input type="text" class="form-control company" name="company[]"
                                                           placeholder="Company">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="loan-amount-text" class="col-form-label">Loan Amount
                                                        (LKR)
                                                        :</label>
                                                    <input type="text" class="form-control loan_amount"
                                                           name="loan_amount[]" placeholder="Loan Amount">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="installment-text" class="col-form-label">Installment
                                                        (LKR)
                                                        :</label>
                                                    <input type="text" class="form-control installment"
                                                           name="installment[]" value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-1 plus-btn-container"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-sm btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-sm btn-danger minus-btn"><i
                                                            class="bx bx-minus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="total_existing_loan" class="col-form-label">Total Existing Loan
                                                <span class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="total_existing_loan"
                                                   id="total_existing_loan" value="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend class="text-center">Other Expenses</legend>
                                <hr>
                                <div id="other_expenses">
                                    <!-- Initial item -->
                                    <div class="expense-item">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="reason-text" class="col-form-label">Description
                                                        :</label>
                                                    <input type="text" class="form-control other_ex_reason"
                                                           name="other_ex_reason[]" placeholder="Description">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="amount-text" class="col-form-label">Amount :</label>
                                                    <input type="text" class="form-control other_ex_amount"
                                                           name="other_ex_amount[]" value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-1 plus-btn-container"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-sm btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none"
                                                 style="margin-top: 43px!important;">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-danger btn-sm minus-btn"><i
                                                            class="bx bx-minus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Total Expenses <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="total_expenses"
                                                   id="total_expenses" value="0">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend class="text-center">Summary</legend>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Total Monthly Income
                                                :</label>
                                            <input type="text" class="form-control" name="total_monthly_income"
                                                   id="total_monthly_income" value="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Total Monthly Expenses
                                                <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="total_monthly_expenses"
                                                   id="total_monthly_expenses" value="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Net Cash in Hand <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="net_cash_in_hand"
                                                   id="net_cash_in_hand" value="0">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Credit Evaluation</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-credit_evaluation-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                    data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Credit Evaluation
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col" style="text-transform: capitalize">customer name</th>
                            <th scope="col" style="text-transform: capitalize">customer code</th>
                            <th scope="col" style="text-transform: capitalize">Facility code</th>
                            <th scope="col" style="text-transform: capitalize">Net Salary</th>
                            <th scope="col" style="text-transform: capitalize">Profit From Business</th>
                            <th scope="col" style="text-transform: capitalize">Other Income Total</th>
                            <th scope="col" style="text-transform: capitalize">Total Income</th>
                            <th scope="col" style="text-transform: capitalize">Family Expenses</th>
                            <th scope="col" style="text-transform: capitalize">Total Credit Card</th>
                            <th scope="col" style="text-transform: capitalize">Total Existing Loan</th>
                            <th scope="col" style="text-transform: capitalize">Total Other Expenses</th>
                            <th scope="col" style="text-transform: capitalize">Total Monthly Expenses</th>
                            <th scope="col" style="text-transform: capitalize">Net Cash In Hand</th>
                            <th scope="col">Action</th>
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
    <script>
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
    </script>
    <script type="text/javascript">
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('leasing.leasing_credit_evaluation.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'customer.name_with_initial',
                    name: 'customer.name_with_initial'
                },{
                    data: 'customer.code',
                    name: 'customer.code'
                }, {
                    data: 'facility.facility_code',
                    name: 'facility.facility_code'
                }, {
                    data: 'net_salary',
                    name: 'net_salary',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'profit_of_business',
                    name: 'profit_of_business',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'other_income_total',
                    name: 'other_income_total',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'total_income',
                    name: 'total_income',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'family_expenses',
                    name: 'family_expenses',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'total_credit_card',
                    name: 'total_credit_card',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'total_existing_loan',
                    name: 'total_existing_loan',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'total_expenses',
                    name: 'total_expenses',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'total_monthly_expenses',
                    name: 'total_monthly_expenses',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'net_cash_in_hand',
                    name: 'net_cash_in_hand',
                    "render": function (data) {
                        return number_format(data);
                    }
                }, {
                    data: 'action',
                    name: 'action'
                },
                ],

            });
        });

        $(document).ready(function () {
            get_business_sectors();

            function get_business_sectors() {
                try {
                    $.ajax({
                        type: 'GET',
                        url: '/business_loan/get_business_sectors',
                        dataType: 'json',
                        success: function (response) {
                            console.log(response);

                            var business_category_id = $('#business_category_id');
                            business_category_id.empty();
                            business_category_id.append(
                                '<option value="">--select One--</option>');
                            $.each(response.business_category, function (index, option) {
                                business_category_id.append('<option value="' + option.id + '">' + option.sector + '</option>');
                            });
                        },
                        error: function (xhr, status, error) {
                        }
                    });
                } catch (error) {
                    console.error('Error:', error);
                }
            }

            function updateOtherIncomeTotal() {
                let total = 0;
                $('.other_income_amount').each(function() {
                    let value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        total += value;
                    }
                });
                $('#other_income_total').val(total.toFixed(2));
                updateTotalIncome();
            }

            function updateTotalIncome() {
                let netSalary = parseFloat($('#net_salary').val()) || 0;
                let profitFromBusiness = parseFloat($('#profit_of_business').val()) || 0;
                let otherIncomeTotal = parseFloat($('#other_income_total').val()) || 0;
                let totalIncome = netSalary + profitFromBusiness + otherIncomeTotal;
                $('#total_income').val(totalIncome.toFixed(2));
                $('#total_monthly_income').val(totalIncome.toFixed(2));
            }

            function updateCreditCardTotal() {
                let total = 0;
                $('.monthly_commitment').each(function() {
                    let value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        total += value;
                    }
                });
                $('#total_credit_card').val(total.toFixed(2));
                updateTotalMonthlyExpenses();
            }

            function updateExistingLoanTotal() {
                let total = 0;
                $('.installment').each(function() {
                    let value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        total += value;
                    }
                });
                $('#total_existing_loan').val(total.toFixed(2));
                updateTotalMonthlyExpenses();
            }

            function updateOtherExpensesTotal() {
                let total = 0;
                $('.other_ex_amount').each(function() {
                    let value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        total += value;
                    }
                });
                $('#total_expenses').val(total.toFixed(2));
                updateTotalMonthlyExpenses();
            }

            function updateTotalMonthlyExpenses() {
                let familyExpenses = parseFloat($('#family_expenses').val()) || 0;
                let totalCreditCard = parseFloat($('#total_credit_card').val()) || 0;
                let totalExistingLoan = parseFloat($('#total_existing_loan').val()) || 0;
                let totalExpenses = parseFloat($('#total_expenses').val()) || 0;
                let totalMonthlyExpenses = familyExpenses + totalCreditCard + totalExistingLoan + totalExpenses;
                $('#total_monthly_expenses').val(totalMonthlyExpenses.toFixed(2));
                updateNetCashInHand();
            }

            function updateNetCashInHand() {
                let totalMonthlyIncome = parseFloat($('#total_monthly_income').val()) || 0;
                let totalMonthlyExpenses = parseFloat($('#total_monthly_expenses').val()) || 0;
                let netCashInHand = totalMonthlyIncome - totalMonthlyExpenses;
                $('#net_cash_in_hand').val(netCashInHand.toFixed(2));
            }

            $('#total_monthly_income, #total_monthly_expenses').on('input', function() {
                updateNetCashInHand();
            });

            $('#family_expenses, #total_credit_card, #total_existing_loan, #total_expenses').on('input', function() {
                updateTotalMonthlyExpenses();
                updateNetCashInHand();
            });

            $('#item-container').on('click', '.plus-btn', function() {
                var newItem = $('.item:first').clone();
                newItem.find('.other_income_description').val('');
                newItem.find('.other_income_amount').val('');
                newItem.find('.minus-btn-container').removeClass('d-none');
                newItem.find('.plus-btn-container').addClass('d-none');
                $('#item-container').append(newItem);
            });

            $('#item-container').on('click', '.minus-btn', function() {
                if ($('#item-container').children('.item').length > 1) {
                    $(this).closest('.item').remove();
                    updateOtherIncomeTotal();
                    updateNetCashInHand();
                }
            });

            $('#item-container').on('input', '.other_income_amount', function() {
                updateOtherIncomeTotal();
                updateNetCashInHand();
            });

            $('#net_salary, #profit_of_business').on('input', function() {
                updateTotalIncome();
                updateNetCashInHand();
            });

            $('#credit_card_information').on('click', '.plus-btn', function() {
                var newItem = $('.credit-card-item:first').clone();
                newItem.find('.bank_name').val('');
                newItem.find('.credit_limit').val('');
                newItem.find('.monthly_commitment').val(0);
                newItem.find('.minus-btn-container').removeClass('d-none');
                newItem.find('.plus-btn-container').addClass('d-none');
                $('#credit_card_information').append(newItem);
            });

            $('#credit_card_information').on('click', '.minus-btn', function() {
                if ($('#credit_card_information').children('.credit-card-item').length > 1) {
                    $(this).closest('.credit-card-item').remove();
                    updateCreditCardTotal();
                    updateNetCashInHand();
                }
            });

            $('#credit_card_information').on('input', '.monthly_commitment', function() {
                updateCreditCardTotal();
                updateNetCashInHand();
            });

            $('#existing_loan_Information').on('click', '.plus-btn', function() {
                var newItem = $('.loan-item:first').clone();
                newItem.find('.company').val('');
                newItem.find('.loan_amount').val('');
                newItem.find('.installment').val(0);
                newItem.find('.minus-btn-container').removeClass('d-none');
                newItem.find('.plus-btn-container').addClass('d-none');
                $('#existing_loan_Information').append(newItem);
            });

            $('#existing_loan_Information').on('click', '.minus-btn', function() {
                if ($('#existing_loan_Information').children('.loan-item').length > 1) {
                    $(this).closest('.loan-item').remove();
                    updateExistingLoanTotal();
                    updateNetCashInHand();
                }
            });

            $('#existing_loan_Information').on('input', '.installment', function() {
                updateExistingLoanTotal();
                updateNetCashInHand();
            });

            $('#other_expenses').on('click', '.plus-btn', function() {
                var newItem = $('.expense-item:first').clone();
                newItem.find('.other_ex_reason').val('');
                newItem.find('.other_ex_amount').val('');
                newItem.find('.minus-btn-container').removeClass('d-none');
                newItem.find('.plus-btn-container').addClass('d-none');
                $('#other_expenses').append(newItem);
            });

            $('#other_expenses').on('click', '.minus-btn', function() {
                if ($('#other_expenses').children('.expense-item').length > 1) {
                    $(this).closest('.expense-item').remove();
                    updateOtherExpensesTotal();
                    updateNetCashInHand();
                }
            });

            $('#other_expenses').on('input', '.other_ex_amount', function() {
                updateOtherExpensesTotal();
            });

            updateOtherIncomeTotal();
            updateTotalIncome();
            updateCreditCardTotal();
            updateExistingLoanTotal();
            updateOtherExpensesTotal();
            updateNetCashInHand();
        });

        $(document).on('change', '#customer_code', function () {
            try {
                var code = $('#customer_code').val();
                $.ajax({
                    type: 'GET',
                    url: '{{route('leasing.get_customer_details')}}',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function (response) {
                        $('#facility_code').val(' ');
                        $('#facility_code').val(response.code);
                    },
                    error: function (xhr, status, error) {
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
                                $('#customer_code').val('')
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('click', '.add-new', function (e) {
            $('#modalTitle').text('Create Credit Evaluation');
            $('#customer_code').prop('readonly', false);
        });


        $(document).on('click', '.add-new', function (e) {
            $('#varyingcontentModal').on('shown.bs.modal', function () {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
        });



        $(document).on('click', '.btn-show', function () {
            try {
                $('#item-container .item:not(:first)').remove();
                $('#credit_card_information .credit-card-item:not(:first)').remove();
                $('#existing_loan_Information .loan-item:not(:first)').remove();
                $('#other_expenses .expense-item:not(:first)').remove();
                $('#submitForm')[0].reset();
                $('.modal-footer').hide();
                $('#modalTitle').text('View Credit Evaluation');
                var id = $(this).data('data');
                $.ajax({
                    type: 'GET',
                    url: '/leasing/credit_evaluation/' + id,
                    dataType: 'json',
                    success: function (response) {

                        console.log(response);
                        //console.log("commitment ::::" , response.credit_cards[0].monthly_commitment);

                        $('#varyingcontentModal').on('shown.bs.modal', function () {
                            $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                        });
                        $('#customer_code').val(response.customer.code);
                        $('#facility_code').val(response.facility.facility_code);
                        $('#business_place_name').val(response.business_place_name);
                        $('#business_contact_no').val(response.business_contact_no);
                        $('#business_address').val(response.business_address);
                        $('#business_category_id').val(response.business_category_id).trigger('change');
                        $('#duration_of_business').val(response.duration_of_business);
                        $('#profit_of_business').val(response.profit_of_business);
                        $('#net_salary').val(response.net_salary);
                        $('#other_income_total').val(response.other_income_total);
                        $('#total_income').val(response.total_income);
                        $('#family_expenses').val(response.family_expenses);
                        $('#total_credit_card').val(response.total_credit_card);
                        $('#total_expenses').val(response.total_expenses);
                        $('#total_monthly_income').val(response.total_monthly_income);
                        $('#total_monthly_expenses').val(response.total_monthly_expenses);
                        $('#net_cash_in_hand').val(response.net_cash_in_hand);
                        $('#total_existing_loan').val(response.total_existing_loan);
                        $('.other_income_description').val(response.other_incomes[0].description);
                        $('.other_income_amount').val(response.other_incomes[0].amount);
                        response.other_incomes.slice(1).forEach(function (income) {
                            var newItem = $('.item:first').clone();
                            newItem.find('.other_income_description').val(income.description);
                            newItem.find('.other_income_amount').val(income.amount);
                            $('#item-container').append(newItem);
                        });

                        $('.bank_name').val(response.credit_cards[0].bank_name);
                        $('.credit_limit').val(response.credit_cards[0].credit_limit);
                        $('.monthly_commitment').val(response.credit_cards[0].monthly_commitment).trigger('input');
                        response.credit_cards.slice(1).forEach(function (credit_cards) {
                            var newItem = $('.credit-card-item:first').clone();
                            newItem.find('.card-bank_name').val(credit_cards.bank_name);
                            newItem.find('.credit_limit').val(credit_cards.credit_limit);
                            newItem.find('.monthly_commitment').val(credit_cards
                                .monthly_commitment);
                            $('#credit_card_information').append(newItem);
                        });
                        $('.company').val(response.loan_details[0].company)
                        $('.loan_amount').val(response.loan_details[0].amount)
                        $('.installment').val(response.loan_details[0].installment)
                        response.loan_details.slice(1).forEach(function (existing_loans) {
                            var newItem = $('.loan-item').clone();
                            newItem.find('.company').val(existing_loans.company);
                            newItem.find('.loan_amount').val(existing_loans.amount);
                            newItem.find('.installment').val(existing_loans.installment);
                            $('#existing_loan_Information').append(newItem);
                        });
                        $('.other_ex_reason').val(response.other_expenses[0].description);
                        $('.other_ex_amount').val(response.other_expenses[0].expenses);
                        response.other_expenses.slice(1).forEach(function (other_expenses) {
                            var newItem = $('.expense-item').clone();
                            newItem.find('.other_ex_reason').val(other_expenses.description);
                            newItem.find('.other_ex_amount').val(other_expenses.expenses);
                            $('#other_expenses').append(newItem);
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('click', '.btn-edit', function () {
            try {
                $('#item-container .item:not(:first)').remove();
                $('#credit_card_information .credit-card-item:not(:first)').remove();
                $('#existing_loan_Information .loan-item:not(:first)').remove();
                $('#other_expenses .expense-item:not(:first)').remove();
                $('#submitForm')[0].reset();
                $('.modal-footer').show();
                $('#modalTitle').text('Update Credit Evaluation');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('.modal-footer').show();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                var id = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                // Set the form action dynamically
                $('#submitForm').attr('action', '{{ route('leasing.leasing_credit_evaluation.update', '') }}/' + id);
                $.ajax({
                    type: 'GET',
                    url: '/leasing/credit_evaluation/' + id + '/edit',
                    dataType: 'json',
                    success: function (response) {
                        $('#varyingcontentModal').on('shown.bs.modal', function () {
                            $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                        });
                        $('#customer_code').val(response.customer.code).prop('readonly', true);
                        $('#facility_code').val(response.facility.facility_code);
                        $('#business_place_name').val(response.business_place_name);
                        $('#business_contact_no').val(response.business_contact_no);
                        $('#business_address').val(response.business_address);
                        $('#business_category_id').val(response.business_category_id).trigger('change');
                        $('#duration_of_business').val(response.duration_of_business);
                        $('#profit_of_business').val(response.profit_of_business);
                        $('#net_salary').val(response.net_salary);
                        $('#other_income_total').val(response.other_income_total);
                        $('#total_income').val(response.total_income);
                        $('#family_expenses').val(response.family_expenses);
                        $('#total_credit_card').val(response.total_credit_card);
                        $('#total_expenses').val(response.total_expenses);
                        $('#total_monthly_income').val(response.total_monthly_income);
                        $('#total_monthly_expenses').val(response.total_monthly_expenses);
                        $('#net_cash_in_hand').val(response.net_cash_in_hand);
                        $('#total_existing_loan').val(response.total_existing_loan);
                        $('.other_income_description').val(response.other_incomes[0].description);
                        $('.other_income_amount').val(response.other_incomes[0].amount);
                        response.other_incomes.slice(1).forEach(function (income) {
                            var newItem = $('.item:first').clone();
                            newItem.find('.other_income_description').val(income.description);
                            newItem.find('.other_income_amount').val(income.amount);
                            $('#item-container').append(newItem);
                        });

                        $('.bank_name').val(response.credit_cards[0].bank_name);
                        $('.credit_limit').val(response.credit_cards[0].credit_limit);
                        $('.monthly_commitment').val(response.credit_cards[0].monthly_commitment).trigger('input');
                        response.credit_cards.slice(1).forEach(function (credit_cards) {
                            var newItem = $('.credit-card-item:first').clone();
                            newItem.find('.card-bank_name').val(credit_cards.bank_name);
                            newItem.find('.credit_limit').val(credit_cards.credit_limit);
                            newItem.find('.monthly_commitment').val(credit_cards
                                .monthly_commitment);
                            $('#credit_card_information').append(newItem);
                        });
                        $('.company').val(response.loan_details[0].company)
                        $('.loan_amount').val(response.loan_details[0].amount)
                        $('.installment').val(response.loan_details[0].installment)
                        response.loan_details.slice(1).forEach(function (existing_loans) {
                            var newItem = $('.loan-item').clone();
                            newItem.find('.company').val(existing_loans.company);
                            newItem.find('.loan_amount').val(existing_loans.amount);
                            newItem.find('.installment').val(existing_loans.installment);
                            $('#existing_loan_Information').append(newItem);
                        });
                        $('.other_ex_reason').val(response.other_expenses[0].description);
                        $('.other_ex_amount').val(response.other_expenses[0].expenses);
                        response.other_expenses.slice(1).forEach(function (other_expenses) {
                            var newItem = $('.expense-item').clone();
                            newItem.find('.other_ex_reason').val(other_expenses.description);
                            newItem.find('.other_ex_amount').val(other_expenses.expenses);
                            $('#other_expenses').append(newItem);
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('change', '#duration_of_business,#profit_of_business, .monthly_commitment, .installment', function (
            e) {
            var item = $(this);
            if (item.val() == '') {
                item.val(0);
            }
        });
        $(document).on('click', '#duration_of_business,#profit_of_business, .monthly_commitment, .installment', function (e) {
            var item = $(this);
            if (item.val() == 0) {
                item.val('');
            }
        });
    </script>
@endsection
