@extends('layouts.master')
@section('title')
    @lang('translation.pawning')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Group Loan
        @endslot
        @slot('title')
            Voucher Print
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Voucher Print</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST" action="">
                        @csrf
                        <div class="row">
                            <div class="form-group col-4">
                                <label for="name" class=" col-form-label text-end text-start">Branch</label>
                                <select name="" id="" class="form-select ">
                                    <option value="">--- &nbsp;&nbsp;Choose Branch &nbsp;&nbsp; ---</option>
                                    <option value="">Kandy</option>
                                    <option value="">Colombo</option>
                                    <option value="">Gampaha</option>
                                </select>
                            </div>
                            <div class="form-group col-6">
                                <label for="name" class=" col-form-label text-end text-start">Root
                                    Name</label>
                                <select name="" id="" class="form-select ">
                                    <option value="">--- &nbsp;&nbsp;Choose Root &nbsp;&nbsp; ---</option>
                                    <option value="">Route 1</option>
                                    <option value="">Route 2</option>
                                    <option value="">Route 3</option>
                                </select>
                            </div>
                            <div class="col-2 mt-4" style="margin-top: 2.4rem!important;">
                                <button type="button" class="btn btn-primary" onclick="submitForm()"><i class="ri ri-search-eye-line"></i></button>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="form-group col-4">
                                <label for="name" class=" col-form-label text-end text-start">Contract Code</label>
                                <input type="text" class="form-control col-md-4" id="loan_id" name=""/>
                            </div>
                            <div class="col-2 mt-4" style="margin-top: 2.4rem!important;">
                                <button type="button" class="btn btn-primary" onclick="submitForm()"  title="Search"><i class="ri ri-search-eye-line"></i></button>
                                <button type="button" class="btn btn-secondary" onclick="submitForm()"  title="Print"><i class="ri ri-printer-fill"></i></button>
                            </div>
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
        $(document).ready(function () {
            var debounceTimer;
            $("#loanCode").keyup(function () {
                var loanCode = $(this).val();
                // Clear the previous timeout if exists
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    $.ajax({
                        url: '/partpayments/get_payment_details',
                        type: 'get',
                        data: {
                            code: loanCode
                        },
                        dataType: 'json',
                        success: function (response) {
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
                            $('#period').val(response.loan_dtl.period.month)
                            $('#loanType').val(response.loan_dtl.type.name);
                            let interest_rate = 0;
                            let over_due_rate = 0;
                            $.each(response.loan_dtl.product.periods, function (index, rates) {
                                if (rates.period_id == response.loan_dtl.period.id) {
                                    interest_rate = rates.interest_rate;
                                    over_due_rate = rates.over_due_rate;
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
                        error: function (xhr, status, error) {
                            $('#submitForm')[0].reset();
                        }
                    });
                }, 700);
            });
        });
    </script>

@endsection
