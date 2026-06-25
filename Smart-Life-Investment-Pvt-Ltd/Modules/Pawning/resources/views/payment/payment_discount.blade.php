@extends('layouts.master')
@section('title')
    @lang('translation.pawning')
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('li_1')
    Payment
    @endslot
    @slot('title')
    Create Payment Discount
    @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Create Payment Discount</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST" action="">
                        @csrf


                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan
                                    Code</label>

                                <input type="text" class="form-control col-md-4" id="loanCode" name="loanCode"/>


                            </div>
                        </div>


                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer
                                    Name</label>

                                <input type="text" readonly class="form-control col-md-4" id="custName"
                                       name="custName"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer NIC
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="custNic" name="custNic"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan Code
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="code" name="code"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Active Date
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="activeDate"
                                       name="activeDate"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Maturity Date
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="maturityDate"
                                       name="maturityDate"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan Amount LKR
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="loanAmount"
                                       name="loanAmount"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Period (Months)
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="period" name="period"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Interest Rate (%)
                                </label>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <input type="text" readonly class="form-control col-md-1" id="rate1"
                                               name="rate1"/>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="text" readonly class="form-control col-md-1" id="rate2"
                                               name="rate2"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">Interest
                                    Amount LKR
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="interestAmount"
                                       name="interestAmount"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">Status
                                </label>

                                <input type="text" class="form-control col-md-4" id="loanStatus" name="loanStatus"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">No of Due
                                    Installment
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="dueInstallments"
                                       name="dueInstallments"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan Type
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="loanType"
                                       name="loanType"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Current Amount
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="currentAmount"
                                       name="currentAmount"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Interest Balance
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="interestBalance"
                                       name="interestBalance"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Capital Balance
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="capitalBalance"
                                       name="capitalBalance"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Day Count
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="dayCount"
                                       name="dayCount"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">OD Amount
                                </label>

                                <input type="text" readonly class="form-control col-md-4" id="odAmount"
                                       name="odAmount"/>

                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" readonly class=" col-form-label text-md-end text-start">Early
                                    Settlement Fee
                                </label>

                                <input type="text" class="form-control col-md-4" id="earlySetFee" name="earlySetFee"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">Interest Discount Amount
                                </label>

                                <input type="text" class="form-control col-md-4" id="interest_discount_amount" onblur="checkintAmount();" onkeypress="return isNumberKey(event)"
                                       name="interest_discount_amount"/>
                                <input type="hidden" class="form-control col-md-4" id="loan_id" readonly
                                       name="loan_id"/>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="name" class=" col-form-label text-md-end text-start">OD Discount Amount
                                </label>

                                <input type="text" class="form-control col-md-4" id="od_discount_amount" onblur="checkOdAmount();" onkeypress="return isNumberKey(event)"
                                       name="od_discount_amount"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group ">
                                <label for="name" class=" col-form-label text-md-end text-start"> Remarks
                                </label>

                                <input type="text" class="form-control col-md-10" id="remark" name="remark"/>

                            </div>
                        </div>
                        <br/>
                        <div class="row">
                            <button type="button" class="btn btn-primary" onclick="submitForm()">Save</button>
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
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

    <script>
        function checkintAmount()
        {
            var disInterest = $('#interest_discount_amount').val();
            var avaInterest = $('#interestBalance').val();
            if(disInterest != "")
            {
                if(parseFloat(disInterest) > parseFloat(avaInterest))
                {
                    $('#interest_discount_amount').val(avaInterest);
                }
            }
        }
        function checkOdAmount()
        {
            var disOD = $('#od_discount_amount').val();
            var avaOD = $('#odAmount').val();
            if(disOD != "")
            {
                if(parseFloat(disOD) > parseFloat(avaOD))
                {
                    $('#od_discount_amount').val(avaOD);
                }
            }
        }
        $(document).ready(function () {
            var debounceTimer;
            $("#loanCode").keyup(function() {
                var loanCode = $(this).val();
                // Clear the previous timeout if exists
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    $.ajax({
                        url: '/partpayments/get_payment_details',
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
                                loan_status = 'Approved';
                            }
                            if (response.loan_dtl.loan_status == 2) {
                                loan_status = 'Cancelled';
                            }
                            if (response.loan_dtl.loan_status == 3) {
                                loan_status = 'Matured';
                            }
                            $('#custName').val(response.loan_dtl.customer.name);
                            $('#custNic').val(response.loan_dtl.customer.nic);
                            $('#code').val(response.loan_dtl.code);
                            $('#activeDate').val(response.loan_dtl.cash_issue_date);
                            $('#maturityDate').val(response.loan_dtl.maturity_date);
                            $('#loanAmount').val(parseFloat(response.loan_dtl.loan_amount).toFixed(2));
                            $('#period').val(response.loan_dtl.period.month);
                            $('#loanType').val(response.loan_dtl.type.name);
                            let interest_rate=0;
                            let over_due_rate=0;
                            $.each(response.loan_dtl.product.periods, function(index, rates) {
                                if(rates.period_id ==response.loan_dtl.period.id){
                                    interest_rate=rates.interest_rate;
                                    over_due_rate=rates.over_due_rate;
                                }
                            })
                            $('#rate1').val(interest_rate);
                            $('#rate2').val(over_due_rate);
                            $('#interestAmount').val(parseFloat(response.interest_amount).toFixed(2));
                            $('#loanStatus').val(loan_status);
                            $('#dueInstallments').val(response.loan_dtl.due_installment);
                            $('#currentAmount').val(parseFloat(response.current_amount).toFixed(2));
                            $('#interestBalance').val(parseFloat(response.interest_amount).toFixed(2));
                            $('#capitalBalance').val(parseFloat(response.loan_dtl.capital_balance_amount).toFixed(2));
                            $('#dayCount').val(response.loan_dtl.day_count);
                            $('#odAmount').val(parseFloat(response.over_due_amount).toFixed(2));
                            $('#earlySetFee').val(parseFloat(response.early_settlement_fee).toFixed(2));
                            $('#loan_id').val(response.loan_dtl.id);
                        },
                        error: function(xhr, status, error) {
                            $('#submitForm')[0].reset();
                        }
                    });
                }, 700);
            });
//             $("#loanCode").keyup(function () {
//                 var loanCode = $(this).val();
//                 $('#code').val('');
//                 $('#activeDate').val('');
//                 $('#maturityDate').val('');
//                 $('#loanAmount').val('');
//                 $('#currentAmount').val('');
//                 $('#interestAmount').val('');
//                 $('#dueInstallments').val('');
//                 $('#interestBalance').val('');
//                 $('#capitalBalance').val('');
//                 $('#dayCount').val('');
//                 $('#earlySetFee').val('');
//                 $('#custNic').val('');
//                 $('#custName').val('');
//                 $('#rate1').val('');
//                 $('#rate2').val('');
//                 $('#loanType').val('');
//                 $('#period').val('');
//                 $('#odAmount').val('');
//
//                 // Clear the previous timeout if exists
//                 clearTimeout(debounceTimer);
//                 debounceTimer = setTimeout(function () {
//                     $.ajax({
//                         url: '/loans/get_Loan',
//                         type: 'get',
//                         data: {
//                             loanCode: loanCode
//                         },
//                         dataType: 'json',
//                         success: function (response) {
//                             if (response.loan.loan_status == 1 || response.loan.loan_status == 3) {
//                                 $('#loan_id').val(response.loan.id);
//                                 $('#code').val(response.loan.code);
//                                 $('#activeDate').val(response.loan.cash_issue_date);
//                                 $('#maturityDate').val(response.loan.maturity_date);
//                                 $('#loanAmount').val(parseFloat(response.loan.loan_amount).toFixed(2));
//                                 $('#period').val(response.loan.code);
//                                 $('#interestAmount').val(parseFloat(response.loan.interest_amount).toFixed(2));
//                                 var loan_status = 'Pending';
//                                 if (response.loan.loan_status == 1) {
//                                     loan_status = 'Approved';
//                                 }
//                                 if (response.loan.loan_status == 2) {
//                                     loan_status = 'Cancelled';
//                                 }
//                                 if (response.loan.loan_status == 3) {
//                                     loan_status = 'Matured';
//                                 }
//                                 $('#loanStatus').val(loan_status);
//                                 $('#dueInstallments').val(response.loan.due_installment);
// //                                $('#currentAmount').val(parseFloat(response.loan.current_loan_amount).toFixed(2));
//                                 $('#interestBalance').val(parseFloat(response.loan.interest_balance_amount).toFixed(2));
//                                 $('#capitalBalance').val(parseFloat(response.loan.capital_balance_amount).toFixed(2));
//                                 $('#dayCount').val(getNumberOfDays(response.loan.cash_issue_date, Date.now()));
//                                 $('#odAmount').val('0');
//                                 $('#earlySetFee').val('0');
//                                 getCustomer(response.loan.customer_id);
//                                 getProduct(response.loan.product_id, response.loan.loan_status);
//                                 getLastPayment(response.loan.id, response.loan.product_id);
//
//
//                             } else {
//                                 $('#code').val('');
//                                 $('#activeDate').val('');
//                                 $('#maturityDate').val('');
//                                 $('#loanAmount').val('');
//                                 $('#currentAmount').val('');
//                                 $('#interestAmount').val('');
//                                 $('#dueInstallments').val('');
//                                 $('#interestBalance').val('');
//                                 $('#capitalBalance').val('');
//                                 $('#dayCount').val('');
//                                 $('#earlySetFee').val('');
//                                 $('#custNic').val('');
//                                 $('#custName').val('');
//                                 $('#rate1').val('');
//                                 $('#rate2').val('');
//                                 $('#loanType').val('');
//                                 $('#period').val('');
//                                 $('#odAmount').val('');
//                             }
//                         },
//                         error: function (error) {
//                             $('#code').val('');
//                             $('#activeDate').val('');
//                             $('#maturityDate').val('');
//                             $('#loanAmount').val('');
//                             $('#currentAmount').val('');
//                             $('#interestAmount').val('');
//                             $('#dueInstallments').val('');
//                             $('#interestBalance').val('');
//                             $('#capitalBalance').val('');
//                             $('#dayCount').val('');
//                             $('#earlySetFee').val('');
//                             $('#custNic').val('');
//                             $('#custName').val('');
//                             $('#rate1').val('');
//                             $('#rate2').val('');
//                             $('#loanType').val('');
//                             $('#period').val('');
//                             $('#odAmount').val('');
//                         }
//                     });
//                 }, 700);
//             });

        });
        function getLastPayment(loan_id, product_id) {

            var is_paid = 0;
            var currentamount = 0;
            var dayCount = parseFloat($('#dayCount').val());
            var last_apy_date = "";

            $.ajax({
                url: '/payments/get_last_payment',
                type: 'get',
                data: {
                    loan_id: loan_id
                },
                dataType: 'json',
                success: function (response) {

                    if (response != "") {
                        if (response.lastPayment.transaction_amount != "") {
                            is_paid = 1;
                            dayCount = getNumberOfDays(response.lastPayment.created_date, Date.now());
                            last_apy_date = response.lastPayment.created_date;
                        }
                    }

                },
                error: function (error) {

                }
            });


            var part_interest = 0;
            var part_od = 0;

            $.ajax({
                url: '/partpayments/get_part_payment',
                type: 'get',
                data: {
                    loan_id: loan_id,
                    payment_date: last_apy_date
                },
                dataType: 'json',
                success: function (response) {

                    part_interest = parseFloat(response.interest_amount);
                    part_od = parseFloat(response.default_amount);

                },
                error: function (error) {

                }
            });
            var interest = 0;
            $.ajax({
                url: '/products/get_product_rates',
                type: 'get',
                data: {
                    product_id: product_id,
                    dayCount: dayCount
                },
                dataType: 'json',
                success: function (response) {

                    if (response != "") {
                        var rate = parseFloat(response.productRate.rate);

                        var capitalBalance = parseFloat($('#capitalBalance').val());


                        if (response.productRate.is_bulk == 1) {
                            if (is_paid == 0) {
                                interest = (((capitalBalance * rate) / 100) / 30) * (parseInt(response.productRate.days_to) - parseInt(response.productRate.days_from));
                            } else {
                                interest = 0;
                            }
                        }
                        else {
                            interest = (((capitalBalance * rate) / 100) / 30) * (dayCount);
                        }


                    } else {

                        interest = (((capitalBalance * parseFloat($('#rate1').val())) / 100) / 30) * (dayCount);
                    }
                    interest = interest - part_interest;

                    $('#interestBalance').val(interest.toFixed(2));
                    $('#interestAmount').val(interest.toFixed(2));
                    $('#odAmount').val((parseFloat($('#odAmount').val()) - part_od).toFixed(2));

                    currentamount = parseFloat($('#capitalBalance').val()) + parseFloat($('#interestBalance').val()) + parseFloat($('#odAmount').val()) + parseFloat($('#earlySetFee').val());
                    $('#currentAmount').val(parseFloat(currentamount).toFixed(2));

                },
                error: function (error) {

                }
            });
            currentamount = 0;
            currentamount = parseFloat($('#capitalBalance').val()) + parseFloat($('#interestBalance').val()) + parseFloat($('#odAmount').val()) + parseFloat($('#earlySetFee').val());
            $('#currentAmount').val(parseFloat(currentamount).toFixed(2));


        }

        function getCustomer(id) {
            $('#custNic').val('');
            $('#custName').val('');
            $.ajax({
                url: '/customers/get_customer_by_id',
                type: 'get',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function (response) {
                    $('#custNic').val(response.customer.nic);
                    $('#custName').val(response.customer.name_with_initial);
                },
                error: function (error) {
                    $('#custNic').val('');
                    $('#custName').val('');
                }
            });
        }
        function getProduct(id, loan_status) {
            $('#rate1').val('');
            $('#rate2').val('');
            $('#loanType').val('');
            $('#period').val('');
            $.ajax({
                url: '/products/get_interet_rate',
                type: 'get',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function (response) {
                    $('#rate1').val(response.product_dtl.interest_rate);
                    $('#rate2').val(response.product_dtl.over_due_rate);
                    if (loan_status == 1) {
                        $('#earlySetFee').val(parseFloat(response.product_dtl.service_charge_rate).toFixed(2));
                    }
                    if (loan_status == 3) {

                        var dayCount = 0;
                        dayCount = getNumberOfDays($('#maturityDate').val(), Date.now());
                        var odAmount = (((parseFloat($('#capitalBalance').val()) * parseFloat(response.product_dtl.over_due_rate)) / 100) * parseFloat(dayCount)) / 30;
                        $('#odAmount').val(parseFloat(odAmount).toFixed(2));
                    }
                    $('#loanType').val(response.product_dtl.period.month + 'M');
                    $('#period').val(response.product_dtl.period.month);


                },
                error: function (error) {
                    $('#rate1').val('');
                    $('#rate2').val('');
                    $('#loanType').val('');
                    $('#period').val('');
                }
            });
        }
        function getNumberOfDays(start, end) {
            const date1 = new Date(start);
            const date2 = new Date(end);

            // One day in milliseconds
            const oneDay = 1000 * 60 * 60 * 24;

            // Calculating the time difference between two dates
            const diffInTime = date2.getTime() - date1.getTime();

            // Calculating the no. of days between two dates
            const diffInDays = Math.round(diffInTime / oneDay);

            return diffInDays;
        }

        function isNumberKey(evt)
        {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode != 46 && charCode > 31
                    && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }
    </script>
@endsection
