@extends('layouts.master')
@section('title')
    Pawning - Payment
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Payments
        @endslot
        @slot('title')
            Payment
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Payment</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST" action="{{ route('pawning.loan_payment.store') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan
                                    Code</label>
                                <input type="text" class="form-control col-md-4" id="loanCode" name="" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer
                                    Name</label>
                                <input type="text" readonly class="form-control col-md-4" id="custName"
                                    name="custName" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer NIC
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="custNic"
                                    name="custNic" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer Code
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="customer_code"
                                    name="customer_code" />
                                <input type="hidden" readonly class="form-control col-md-4" id="code"
                                    name="loanCode" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Active Date
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="activeDate"
                                    name="activeDate" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Maturity Date
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="maturityDate"
                                    name="maturityDate" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan Amount LKR
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="loanAmount"
                                    name="loanAmount" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Period (Months)
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="period"
                                    name="period" />
                            </div>
                            <div class="form-group col-md-2">
                                <label for="name" class=" col-form-label text-md-end text-start">Interest Rate (%)
                                </label>
                                <input type="text" readonly class="form-control col-md-1" id="rate1"
                                    name="rate1" />
                            </div>
                            <div class="form-group col-md-2">
                                <label for="name" class=" col-form-label text-md-end text-start">OD Rate (%)
                                </label>
                                <input type="text" readonly class="form-control col-md-1" id="rate2"
                                    name="rate2" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">Interest
                                    Amount LKR
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="interestAmount"
                                    name="interestAmount" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">Status
                                </label>
                                <input type="text" class="form-control col-md-4" id="loanStatus" name="loanStatus" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">No of Due
                                    Installment
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="dueInstallments"
                                    name="dueInstallments" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan Type
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="loanType"
                                    name="loanType" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Settlement Amount
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="currentAmount"
                                    name="currentAmount" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Interest Balance
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="interestBalance"
                                    name="interestBalance" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Capital Balance
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="capitalBalance"
                                    name="capitalBalance" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Day Count
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="dayCount"
                                    name="dayCount" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">OD Amount
                                </label>
                                <input type="text" readonly class="form-control col-md-4" id="odAmount"
                                    name="odAmount" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">Early
                                    Settlement Fee
                                </label>
                                <input type="text" class="form-control col-md-4" id="earlySetFee"
                                    name="earlySetFee" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Paid Amount
                                </label>
                                <input type="text" class="form-control col-md-4" id="payment_amount"
                                    onkeypress="return isNumberKey(event)" name="payment_amount" />
                                <input type="hidden" class="form-control col-md-4" id="loan_id" readonly
                                    name="loan_id" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Latter Charge
                                </label>
                                <input type="text" class="form-control col-md-4" id="latter_charge"
                                    name="latter_charge" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Other Charge</label>
                                <input type="text" class="form-control col-md-4" id="other_charge"
                                    name="other_charge" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group ">
                                <label for="name" class=" col-form-label text-md-end text-start"> Remarks
                                </label>
                                <input type="text" class="form-control col-md-10" id="remark" name="remark" />
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $(document).ready(function() {
            var debounceTimer;
            $("#loanCode").change(function() {
                var loanCode = $(this).val();
                // Clear the previous timeout if exists
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    $.ajax({
                        url: '/pawning/payments/get_payment_details',
                        type: 'get',
                        data: {
                            code: loanCode
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log("sdsdsdsdsdsd");
                            console.log(response);
                            var loan_status = 'Pending';
                            if (response.loan_dtl.loan_status == 1) {
                                loan_status = 'Running';
                            }
                            if (response.loan_dtl.loan_status == 2) {
                                loan_status = 'Cancelled';
                            }
                            if (response.loan_dtl.loan_status == 3) {
                                loan_status = 'Matured';
                            }
                            $('#custName').val(response.loan_dtl.customer
                                .name_with_initial);
                            $('#custNic').val(response.loan_dtl.customer.nic);
                            $('#code').val(response.loan_dtl.code);
                            $('#customer_code').val(response.loan_dtl.customer.code);
                            let date = new Date(response.loan_dtl.cash_issue_date);
                            let formattedDate = date.getFullYear() + '-' +
                                String(date.getMonth() + 1).padStart(2, '0') + '-' +
                                String(date.getDate()).padStart(2, '0');
                            $('#activeDate').val(formattedDate);
                            $('#maturityDate').val(response.loan_dtl.maturity_date);
                            $('#loanAmount').val(parseFloat(response.loan_dtl
                                .loan_amount).toFixed(2));
                            $('#period').val(response.loan_dtl.period_value);
                            $('#loanType').val(response.loan_dtl.type.pawning_type);
                            let interest_rate = response.loan_dtl.interest_amount;
                            let over_due_rate = response.loan_dtl.od_rate;
                            // $.each(response.loan_dtl.product.periods, function(index, rates) {
                            //     if (rates.period_id == response.loan_dtl.period.id) {
                            //         interest_rate = rates.interest_rate;
                            //         over_due_rate = rates.over_due_rate;
                            //     }
                            // })
                            $('#rate1').val(parseFloat(interest_rate).toFixed(2));
                            $('#rate2').val(parseFloat(over_due_rate).toFixed(2));
                            $('#interestAmount').val(parseFloat(response
                                .interest_amount).toFixed(2));
                            $('#loanStatus').val(loan_status);
                            $('#dueInstallments').val(response.due_installment);
                            $('#currentAmount').val(parseFloat(response.current_amount)
                                .toFixed(2));
                            $('#interestBalance').val(parseFloat(response
                                .interest_amount).toFixed(2));
                            $('#capitalBalance').val(parseFloat(response.loan_dtl
                                .capital_balance_amount).toFixed(2));
                            $('#dayCount').val(response.loan_dtl.day_count);
                            $('#odAmount').val(parseFloat(response.over_due_amount)
                                .toFixed(2));
                            $('#earlySetFee').val(parseFloat(response
                                .early_settlement_fee).toFixed(2));
                            $('#loan_id').val(response.loan_dtl.id);
                            $('#latter_charge').val(parseFloat(response.pawningCharges
                                .latter_charges).toFixed(2));
                            $('#other_charge').val(parseFloat(response.pawningCharges
                                .other_charges).toFixed(2));
                        },
                        error: function(xhr, status, error) {
                            $('#submitForm')[0].reset();
                            if (xhr.status == 500) {
                                var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                                Swal.fire({
                                    html: '<div class="mt-3">' +
                                        '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                        'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                        '</lord-icon>' +
                                        '<div class="mt-4 pt-2 fs-15">' +
                                        '<h4>' +
                                        errorMessage + ' !</h4>' + '</div>' +
                                        '</div>',
                                    showCancelButton: true,
                                    showConfirmButton: false,
                                    cancelButtonClass: 'btn btn-primary',
                                    cancelButtonText: 'Dismiss',
                                    buttonsStyling: false,
                                    showCloseButton: true
                                }).then(() => {
                                    // location.reload();
                                });
                            }
                        }
                    });
                }, 700);
            });
        });
    </script>
@endsection
