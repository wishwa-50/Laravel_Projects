@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .minus-btn,
    .plus-btn {
        position: absolute;
        bottom: 6px;
    }

    fieldset {
        border: 1px solid #ddd;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    /* Style for legend */
    legend {
        font-size: 1.2rem !important;
        font-weight: bold;
        color: #333;
        padding: 0 10px;
        font-family: "Helvetica Neue", Arial, Helvetica, sans-serif;
        /*width: auto;*/
        margin-bottom: 20px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Credit Evaluation
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Application
        @endslot
        @slot('title')
            Credit Evaluation
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Credit Evaluation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.credit_evaluation.store') }}">
                        @csrf
                        <div class="row m-1">
                            <fieldset>
                                <legend class="text-center">Customer and Business Information</legend>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="customer_code" class="col-form-label">Customer Code <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="customer_code"
                                                id="customer_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="facility_code" class="col-form-label">Facility Code <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="facility_code"
                                                id="facility_code" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="business_place_name" class="col-form-label">Business Place Name
                                                :</label>
                                            <input type="text" class="form-control" name="business_place_name"
                                                id="business_place_name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="business_contact_no" class="col-form-label">Business Contact No
                                                :</label>
                                            <input type="text" class="form-control" name="business_contact_no"
                                                id="business_contact_no">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="business_address" class="col-form-label">Business Address :</label>
                                            <input type="text" class="form-control" name="business_address"
                                                id="business_address">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="business_category_id" class="col-form-label">Nature of business
                                                :</label>
                                            <select class="form-control js-select2" id="business_category_id"
                                                name="business_category_id">
                                                <option value="">Choose</option>
                                                @foreach ($business_category as $item)
                                                    <option value="{{ $item->id }}">{{ $item->sector }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="duration_of_business" class="col-form-label">Duration of
                                                business:</label>
                                            <input type="text" class="form-control" name="duration_of_business"
                                                id="duration_of_business" value="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="profit_of_business" class="col-form-label">Profit From
                                                Business:</label>
                                            <input type="text" class="form-control" name="profit_of_business"
                                                id="profit_of_business" value="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="net_salary" class="col-form-label">Net Salary <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="net_salary" id="net_salary">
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
                                                    <label for="reason-text" class="col-form-label">Description :</label>
                                                    <input type="text" class="form-control other_income_description"
                                                        placeholder="Description" name="other_income_description[]">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="amount-text" class="col-form-label">Amount :</label>
                                                    <input type="text" class="form-control other_income_amount"
                                                        placeholder="Amount" name="other_income_amount[]">
                                                </div>
                                            </div>
                                            <div class="col-md-1 plus-btn-container">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-danger minus-btn "><i
                                                            class="bx bx-minus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="other_income_total" class="col-form-label">Total Other Income
                                                <span class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="other_income_total"
                                                id="other_income_total" value="0" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="total_income" class="col-form-label"><strong>Total Income <span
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
                                            <label for="family_expenses" class="col-form-label">Family Expenses<span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="family_expenses"
                                                id="family_expenses">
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
                                                        placeholder="Bank Name" name="bank_name[]">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="card-number" class="col-form-label">Credit Limit :</label>
                                                    <input type="text" class="form-control credit_limit"
                                                        placeholder="Credit Limit" name="credit_limit[]">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="card-number" class="col-form-label">Monthly Commitment
                                                        :</label>
                                                    <input type="text" class="form-control monthly_comitment "
                                                        placeholder="Monthly Commitment" name="monthly_comitment[]"
                                                        value="0">
                                                </div>Monthly Commitment
                                            </div>
                                            <div class="col-md-1 plus-btn-container">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-danger minus-btn"><i
                                                            class="bx bx-minus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="total_credit_card" class="col-form-label">Total Credit Card
                                                Commitment <span class="text-danger">*</span> :</label>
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
                                                    <input type="text" class="form-control company"
                                                        placeholder="Company" name="company[]">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="loan-amount-text" class="col-form-label">Loan Amount (LKR)
                                                        :</label>
                                                    <input type="text" class="form-control loan_amount"
                                                        placeholder="Loan Amount (LKR)" name="loan_amount[]">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="installment-text" class="col-form-label">Installment (LKR)
                                                        :</label>
                                                    <input type="text" class="form-control installment"
                                                        placeholder="Installment (LKR) " name="installment[]"
                                                        value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-1 plus-btn-container">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-danger minus-btn"><i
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
                                                    <label for="reason-text" class="col-form-label">Description :</label>
                                                    <input type="text" class="form-control other_ex_reason"
                                                        placeholder="Description" name="other_ex_reason[]">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="amount-text" class="col-form-label">Amount :</label>
                                                    <input type="text" class="form-control other_ex_amount"
                                                        placeholder="Amount" name="other_ex_amount[]">
                                                </div>
                                            </div>
                                            <div class="col-md-1 plus-btn-container">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary plus-btn"><i
                                                            class="bx bx-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="col-md-1 minus-btn-container d-none">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-danger minus-btn"><i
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
                                                id="total_expenses" value="0" readonly>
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
                                                id="total_monthly_income" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Total Monthly Expenses <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="total_monthly_expenses"
                                                id="total_monthly_expenses" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Net Cash in Hand <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="net_cash_in_hand"
                                                id="net_cash_in_hand" readonly>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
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
                    @can('micro_loan-application-credit_evaluation-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Credit Evaluation
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="text-transform: capitalize">customer name</th>
                                <th scope="col" style="text-transform: capitalize">customer code</th>
                                <th>NIC</th>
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
                                <th scope="col" style="text-transform: capitalize">Created at</th>
                                <th scope="col" style="text-transform: capitalize">Updated at</th>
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
                ajax: "{{ route('group_loan.credit_evaluation.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial',
                        width: '400%'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    }, {

                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    }, {
                        data: 'net_salary',
                        name: 'net_salary',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'profit_of_business',
                        name: 'profit_of_business',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'other_income_total',
                        name: 'other_income_total',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'total_income',
                        name: 'total_income',
                        "render": function(data) {
                            return number_format(data);
                        }
                    },

                    {
                        data: 'family_expenses',
                        name: 'family_expenses',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'total_credit_card',
                        name: 'total_credit_card',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'total_existing_loan',
                        name: 'total_existing_loan',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'total_expenses',
                        name: 'total_expenses',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'total_monthly_expenses',
                        name: 'total_monthly_expenses',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'net_cash_in_hand',
                        name: 'net_cash_in_hand',
                        "render": function(data) {
                            return number_format(data);
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: function(data) {
                            return date_format(data);
                        }
                    },
                    {
                        data: 'updated_at',
                        name: 'updated_at',
                        render: function(data) {
                            return date_format(data);
                        }
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],

            });
        });

        $(document).ready(function() {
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
                $('.monthly_comitment').each(function() {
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

            $('#net_salary, #profit_of_business, #other_income_total, #total_monthly_income, #total_monthly_expenses,#family_expenses, #total_credit_card, #total_existing_loan, #total_expenses')
                .on('input, change', function() {
                    updateNetCashInHand();
                });

            $('#family_expenses, #total_credit_card, #total_existing_loan, #total_expenses').on('input',
                function() {
                    updateTotalMonthlyExpenses();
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
                }
            });

            $('#item-container').on('input', '.other_income_amount', function() {
                updateOtherIncomeTotal();
            });

            $('#net_salary, #profit_of_business').on('input', function() {
                updateTotalIncome();
            });

            $('#credit_card_information').on('click', '.plus-btn', function() {
                var newItem = $('.credit-card-item:first').clone();
                newItem.find('.bank_name').val('');
                newItem.find('.credit_limit').val('');
                newItem.find('.monthly_comitment').val(0);
                newItem.find('.minus-btn-container').removeClass('d-none');
                newItem.find('.plus-btn-container').addClass('d-none');
                $('#credit_card_information').append(newItem);
            });

            $('#credit_card_information').on('click', '.minus-btn', function() {
                if ($('#credit_card_information').children('.credit-card-item').length > 1) {
                    $(this).closest('.credit-card-item').remove();
                    updateCreditCardTotal();
                }
            });

            $('#credit_card_information').on('input', '.monthly_comitment', function() {
                updateCreditCardTotal();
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
                }
            });

            $('#existing_loan_Information').on('input', '.installment', function() {
                updateExistingLoanTotal();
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
            updateTotalMonthlyExpenses();
        });

        $(document).on('change', '#customer_code', function() {
            try {
                var code = $('#customer_code').val();
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/get_customer_details',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#facility_code').val('');
                        $('#facility_code').val(response.code);
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 422 || xhr.status === 500) {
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
                                 $('#facility_code').val('');
                                 $('#customer_code').val('');
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('click', '.add-new', function(e) {
            $('#modalTitle').text('Create Credit Evaluation');
        });
        
        $(document).on('click', '.btn-show', function() {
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
                    url: '/group_loan/credit_evaluation/' + id,
                    dataType: 'json',
                    success: function(response) {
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
                        response.other_incomes.slice(1).forEach(function(income) {
                            var newItem = $('.item:first').clone();
                            newItem.find('.other_income_description').val(income.description);
                            newItem.find('.other_income_amount').val(income.amount);
                            $('#item-container').append(newItem);
                        });
                        $('.bank_name').val(response.credit_cards[0].bank_name);
                        $('.credit_limit').val(response.credit_cards[0].credit_limit);
                        $('.monthly_comitment').val(response.credit_cards[0].monthly_comitment);
                        response.credit_cards.slice(1).forEach(function(credit_cards) {
                            var newItem = $('.credit-card-item:first').clone();
                            newItem.find('.card-bank_name').val(credit_cards.bank_name);
                            newItem.find('.credit_limit').val(credit_cards.credit_limit);
                            newItem.find('.monthly_comitment').val(credit_cards
                                .monthly_comitment);
                            $('#credit_card_information').append(newItem);
                        });

                        $('.company').val(response.laon_details[0].company)
                        $('.loan_amount').val(response.laon_details[0].amount)
                        $('.installment').val(response.laon_details[0].installment)
                        response.laon_details.slice(1).forEach(function(existing_loans) {
                            var newItem = $('.loan-item').clone();
                            newItem.find('.company').val(existing_loans.company);
                            newItem.find('.loan_amount').val(existing_loans.amount);
                            newItem.find('.installment').val(existing_loans.installment);
                            $('#existing_loan_Information').append(newItem);
                        });
                        $('.other_ex_reason').val(response.other_expenses[0].description);
                        $('.other_ex_amount').val(response.other_expenses[0].expenses);
                        response.other_expenses.slice(1).forEach(function(other_expenses) {
                            var newItem = $('.expense-item').clone();
                            newItem.find('.other_ex_reason').val(other_expenses.description);
                            newItem.find('.other_ex_amount').val(other_expenses.expenses);
                            $('#other_expenses').append(newItem);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
        
        $(document).on('click', '.btn-edit', function() {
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
                $('#submitForm').attr('action', '{{ route('group_loan.credit_evaluation.update', '') }}/' + id);
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/credit_evaluation/' + id + '/edit',
                    dataType: 'json',
                    success: function(response) {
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
                        response.other_incomes.slice(1).forEach(function(income) {
                            var newItem = $('.item:first').clone();
                            newItem.find('.other_income_description').val(income.description);
                            newItem.find('.other_income_amount').val(income.amount);
                            newItem.find('.minus-btn-container').removeClass('d-none');
                            newItem.find('.plus-btn-container').addClass('d-none');
                            $('#item-container').append(newItem);
                        });
                        $('.bank_name').val(response.credit_cards[0].bank_name);
                        $('.credit_limit').val(response.credit_cards[0].credit_limit);
                        $('.monthly_comitment').val(response.credit_cards[0].monthly_comitment);
                        response.credit_cards.slice(1).forEach(function(credit_cards) {
                            var newItem = $('.credit-card-item:first').clone();
                            newItem.find('.card-bank_name').val(credit_cards.bank_name);
                            newItem.find('.credit_limit').val(credit_cards.credit_limit);
                            newItem.find('.monthly_comitment').val(credit_cards
                                .monthly_comitment);
                            newItem.find('.minus-btn-container').removeClass('d-none');
                            newItem.find('.plus-btn-container').addClass('d-none');
                            $('#credit_card_information').append(newItem);
                        });

                        $('.company').val(response.laon_details[0].company)
                        $('.loan_amount').val(response.laon_details[0].amount)
                        $('.installment').val(response.laon_details[0].installment)
                        response.laon_details.slice(1).forEach(function(existing_loans) {
                            var newItem = $('.loan-item').clone();
                            newItem.find('.company').val(existing_loans.company);
                            newItem.find('.loan_amount').val(existing_loans.amount);
                            newItem.find('.installment').val(existing_loans.installment);
                            newItem.find('.minus-btn-container').removeClass('d-none');
                            newItem.find('.plus-btn-container').addClass('d-none');
                            $('#existing_loan_Information').append(newItem);
                        });
                        $('.other_ex_reason').val(response.other_expenses[0].description);
                        $('.other_ex_amount').val(response.other_expenses[0].expenses);
                        response.other_expenses.slice(1).forEach(function(other_expenses) {
                            var newItem = $('.expense-item').clone();
                            newItem.find('.other_ex_reason').val(other_expenses.description);
                            newItem.find('.other_ex_amount').val(other_expenses.expenses);
                            newItem.find('.minus-btn-container').removeClass('d-none');
                            newItem.find('.plus-btn-container').addClass('d-none');
                            $('#other_expenses').append(newItem);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
        
        $(document).on('change', '#duration_of_business,#profit_of_business, .monthly_comitment, .installment', function(e) {
            var item = $(this);
            if (item.val() == '') {
                item.val(0);
            }
        });
        $(document).on('click', '#duration_of_business,#profit_of_business, .monthly_comitment, .installment', function(e) {

            var item = $(this);
            if (item.val() == 0) {
                item.val('');
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('customer_code')) {
                const customerCode = urlParams.get('customer_code');
                $('.add-new').click();
                $('#customer_code').val(customerCode).trigger('change');
                urlParams.delete('customer_code');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                window.history.replaceState(null, '', newUrl);
            }
        });
    </script>
@endsection
