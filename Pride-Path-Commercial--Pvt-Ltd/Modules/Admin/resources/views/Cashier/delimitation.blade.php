@extends('layouts.master')
@section('title')
    Cashier Delimitation
@endsection
@section('css')
    <link href="{{ URL::asset('build/libs/aos/aos.css') }}" rel="stylesheet">
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.admin')
        @endslot
        @slot('li_2')
            Common
        @endslot
        @slot('title')
            Cashier Delimitation
        @endslot
    @endcomponent
    <style>
        .custom-table td {
            /* padding: 4px; */
            /* Decrease padding between cells */
        }

        .custom-row {
            /* height: 40px; */
            /* Adjust the height as needed */
        }

        .custom-table input {
            text-align: right;
        }

        .custom-table td.amount {
            text-align: right;
        }
    </style>


    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Collection & Payment Details</h4>
                </div>
                <div class="card-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="date" class="form-control flatpickr-input active"
                                        data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                        name="date" id="select_date" placeholder="Date"
                                        data-min-date="{{ $date }}" data-max-date="{{ $date }}" required>

                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-info" id="search">Search </button>
                                <div class="spinner-border text-primary" role="status" style="display: none"
                                    id="spinner-border_1"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 table-responsive">
                            <div class="">
                                <form id="submitForm" method="POST"
                                    action="{{ route('cashier.cashier_delimitations.store') }}">
                                    @csrf
                                    <table class="table table-striped table-bordered data-table custom-table">
                                        <thead class="table-light">
                                            <tr>
                                                {{-- <th scope="col" style="width: 100px;">Note Value</th>
                                            <th scope="col" style="width: 80px;">No of Notes</th>
                                            <th scope="col" style="width: 80px;">Cash Hand Balance</th> --}}
                                                <th scope="col">Note Value</th>
                                                <th scope="col">No of Notes</th>
                                                <th scope="col">Cash Hand Balance</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="text-right">
                                                <td>5,000.00 <input type="text" hidden name="value[]" value="5000">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type=" text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>2,000.00 <input type="text" hidden name="value[]" value="2000">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>1,000.00 <input type="text" hidden name="value[]" value="1000">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>500.00 <input type="text" hidden name="value[]" value="500"></td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>100.00 <input type="text" hidden name="value[]" value="100">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>50.00 <input type="text" hidden name="value[]" value="50">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>20.00 <input type="text" hidden name="value[]" value="20">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>10.00 <input type="text" hidden name="value[]" value="10">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="note"></div>
                                                </td>
                                            </tr>
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">Coins Value</th>
                                                    <th scope="col">No of Coins</th>
                                                    <th scope="col">Cash Hand Balance</th>
                                                </tr>
                                            </thead>
                                            <tr class="text-right">
                                                <td>10.00 <input type="text" hidden name="value[]" value="10">
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="coin">
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>5.00 <input type="text" hidden name="value[]" value="5"></td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="coin">
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>2.00 <input type="text" hidden name="value[]" value="2"></td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="coin">
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>1.00 <input type="text" hidden name="value[]" value="1"></td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="coin">
                                                </td>
                                            </tr>
                                            <tr class="text-right">
                                                <td>0.50 <input type="text" hidden name="value[]" value="0.50"></td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0"
                                                            name="count[]"></div>
                                                </td>
                                                <td>
                                                    <div class="form-group"><input type="text" value="0.00"
                                                            name="cash_blance[]" readonly> <input type="text" hidden
                                                            name="type[]" value="coin">
                                                </td>
                                            </tr>
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col" colspan="2">Total</th>
                                                    <th scope="col">
                                                        <div class="form-group"> <input type="text" value="0.00"
                                                                name="total_cash_in_hand"></div>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col" colspan="2">Excess Cash</th>
                                                    <th scope="col">
                                                        <div class="form-group"> <input type="text" value="0.00"
                                                                name="excess_cash"></div>
                                                        <input type="text" hidden name="total_payments"
                                                            id="total_payment_amount">
                                                    </th>
                                                </tr>
                                            </thead>
                                            <input type="hidden" name="total_cheque_in_hand" id="total_cheque_in_hand">
                                        </tbody>
                                    </table>
                                    <hr>
                                    <div class="modal-footer" style="margin-right: 20px;">
                                        <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                                        <div class="spinner-border text-primary" role="status" style="display: none">
                                        </div>
                                    </div>
                                    <input type="text" hidden name="micro_collections" id="micro_collections_amounts"
                                        value="0.00">
                                    <input type="text" hidden name="bl_collections" id="bl_collections_amounts"
                                        value="0.00">
                                    <input type="text" hidden name="pl_collections" id="pl_collections_amounts"
                                        value="0.00">
                                    <input type="text" hidden name="hp_collections" id="hp_collections_amounts"
                                        value="0.00">
                                    <input type="text" hidden name="pawning_collections"
                                        id="pawning_collections_amounts" value="0.00">
                                </form>
                            </div>
                        </div>
                        <div class="col-md-4 table-responsive">
                            <table class="table table-striped table-bordered custom-table" id="">
                                <thead class="table-light">
                                    <tr>
                                        <th>Type</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Opening Cash Balance</td>
                                        <td id='opening_balance' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Opening Cheque Balance</td>
                                        <td id='opening_cheque_balance' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Cashier Top Up</td>
                                        <td id='cashier_topup' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Saving Deposit</td>
                                        <td id='saving_deposit' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Cash Collection </td>
                                        <td id="total_cash_collections" class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Cheques Collection </td>
                                        <td class="amount" id="toatl_cheque_collection">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Bank Transfered </td>
                                        <td id="toatl_transfer_collection" class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Member Fess</td>
                                        <td id="member_fees" class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Other Income</td>
                                        <td id="other_income" class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>TOTAL COLLECTION </td>
                                        <td id="totaltotal_collection_payments" class="amount">0.00</td>
                                    </tr>

                                    {{-- <tr>
                                    <td>Total Pawnig Cash Issued </td>
                                    <td id='pawning_cash_Issued' class="amount">0.00</td>

                                </tr> --}}
                                    <tr>
                                        <td>Canceled payment </td>
                                        <td id='canceled_payment' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Cancelled Charges </td>
                                        <td id='cancelled_charges' class="amount">0.00</td>
                                    </tr>


                                    <tr>
                                        <td>Saving Withdrawal</td>
                                        <td id='saving_withdraw' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Cash Banked </td>
                                        <td id='total_cash_banked' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Cheques Banked </td>
                                        <td id='total_cheques_banked' class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Facility Cash Outs</td>
                                        <td id="facility_cash_out" class="amount">0.00</td>
                                    </tr>
                                    <tr>
                                        <td>CASH IN HAND (With Opening Balance)</td>
                                        <td id="total_cash_in_hand_with_open_balance" class="amount">0.00</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-4 table-responsive">
                            <table class="table table-striped table-bordered custom-table" id="loan_data">
                                <thead class="table-light">
                                    <tr>
                                        <th>Type (Charges)</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2"> <strong>No data available</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Collection Summary</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped table-bordered data-table custom-table">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        {{-- <th>Micro Loan</th> --}}
                                        <th>Business Loan</th>
                                        <th>Higher Purchase (HP)</th>
                                        {{-- <th>Personal Loan</th> --}}
                                        {{-- <th>Pawning</th> --}}
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-right">
                                        {{-- <td id="micro_payments"></td> --}}
                                        <td id="bl_payments"></td>
                                        <td id="hp_payments"></td>
                                        {{-- <td id="pl_payments"></td> --}}
                                        {{-- <td id="pawning_payments"></td> --}}
                                        <td id="total_payments"></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $("#search").on("click", function() {
            $('#search').hide();
            $('#spinner-border_1').show();
            var date = $('#select_date').val();
            $('#submitForm')[0].reset();
            get_all_collection_data(date);
        });

        function get_all_collection_data(date) {
            $.ajax({
                url: '/admin/get_all_collection_data',
                method: 'get',
                data: {
                    date: date
                },
                dataType: 'json',
                success: function(res) {
                    var table1 = "#loan_data";
                    $(table1 + " tbody").empty();
                    const resultRows = buildResultRows(res);
                    $(table1 + " tbody").append(resultRows);
                    $('#search').show();
                    $('#spinner-border_1').hide();
                    $('#micro_payments').text(res.micro_payments);
                    $('#bl_payments').text(res.bl_payments);
                    $('#hp_payments').text(res.hp_payments);
                    $('#pl_payments').text(res.pl_payments);
                    $('#pawning_payments').text(res.pawning_payments);
                    $('#total_payments').text(res.totaltotal_collection_payments);
                    $('#total_payment_amount').val(res.total_cash_in_hand_with_open_balance_amount);
                    $('#totaltotal_collection_payments').text(res.totaltotal_collection_payments);
                    $('#total_cash_collections').text(res.total_cash_collections);
                    $('#toatl_cheque_collection').text(res.toatl_cheque_collection);
                    $('#toatl_transfer_collection').text(res.toatl_transfer_collection);
                    $('#member_fees').text(res.member_fees);
                    $('#other_income').text(res.other_income);
                    $('#pawning_cash_Issued').text(res.pawning_cash_Issued);
                    $('#total_cash_banked').text(res.total_cash_banked);
                    $('#total_cheques_banked').text(res.total_cheques_banked);
                    $('#total_cash_in_hand').text(res.total_cash_in_hand);
                    $('#opening_balance').text(res.opening_balance);
                    $('#opening_cheque_balance').text(res.opening_cheque_balance);
                    $('#cashier_topup').text(res.total_cashier_top_up);
                    $('#saving_deposit').text(res.saving_deposit);
                    $('#saving_withdraw').text(res.saving_withdraw);
                    $('#canceled_payment').text(res.canceled_payment);
                    $('#cancelled_charges').text(res.cancelled_charges);
                    $('#facility_cash_out').text(res.facility_cash_out);
                    $('#total_cheque_in_hand').val(res.total_cheque_in_hand ?? 0)
                    $('#total_cash_in_hand_with_open_balance').text(res.total_cash_in_hand_with_open_balance);
                    $('#micro_collections_amounts').val(parseFloat(res.micro_payments.replace(/,/g, '')));
                    $('#bl_collections_amounts').val(parseFloat(res.bl_payments.replace(/,/g, '')));
                    $('#pl_collections_amounts').val(parseFloat(res.hp_payments.replace(/,/g, '')));
                    $('#hp_collections_amounts').val(parseFloat(res.pl_payments.replace(/,/g, '')));
                    $('#pawning_collections_amounts').val(parseFloat(res.pawning_payments.replace(/,/g, '')));

                },
                error: function(res) {
                    console.log('error');
                    console.log(res);
                }
            });
        }

        function calculateTotals() {
            let totalCashInHand = 0;
            let totalPayments = parseFloat($('input[name="total_payments"]').val()) || 0;
            $('tr').each(function() {
                let value = parseFloat($(this).find('input[name="value[]"]').val()) || 0;
                let count = parseFloat($(this).find('input[name="count[]"]').val()) || 0;
                let cashBalance = value * count;
                $(this).find('input[name="cash_blance[]"]').val(cashBalance.toFixed(2));
                totalCashInHand += cashBalance;
            });
            $('input[name="total_cash_in_hand"]').val(totalCashInHand.toFixed(2));
            let excessCash = totalPayments - totalCashInHand;
            $('input[name="excess_cash"]').val(excessCash.toFixed(2));
        }
        $('input[name="count[]"]').on('input', function() {
            calculateTotals();
        });
        calculateTotals();

        function buildResultRows(data) {
            let resulttag = "";
            $.each(data.micro_charges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + convertToTitleCase(dataItem.charges_type) + " - Micro" + "</td>";
                resulttag += "<td class='amount'>" + parseFloat(dataItem.total_amount).toFixed(2) + "</td>";
                resulttag += "</tr>";
            });
            $.each(data.bl_cahrges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + convertToTitleCase(dataItem.charges_type) + " - BL" + "</td>";
                resulttag += "<td class='amount'>" + parseFloat(dataItem.total_amount).toFixed(2) + "</td>";
                resulttag += "</tr>";
            });
            $.each(data.pl_cahrges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + convertToTitleCase(dataItem.charges_type) + " - PL" + "</td>";
                resulttag += "<td class='amount'>" + parseFloat(dataItem.total_amount).toFixed(2) + "</td>";
                resulttag += "</tr>";
            });
            $.each(data.hp_cahrges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + convertToTitleCase(dataItem.charges_type) + " - HP" + "</td>";
                resulttag += "<td class='amount'>" + parseFloat(dataItem.total_amount).toFixed(2) + "</td>";
                resulttag += "</tr>";
            });
            $.each(data.pawning_charges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + convertToTitleCase(dataItem.charges_type) + " - Pawning" + "</td>";
                resulttag += "<td class='amount'>" + parseFloat(dataItem.total_amount).toFixed(2) + "</td>";
                resulttag += "</tr>";
            });
            resulttag += "<tr>";
            resulttag += "<td>" + 'TOTAL' + "</td>";
            resulttag += "<td class='amount'>" + data.total_cahrges + "</td>";
            resulttag += "</tr>";
            return resulttag;
        }

        function convertToTitleCase(str) {
            let result = str.replace(/_/g, ' ');
            result = result.split(' ').map(function(word) {
                return word.charAt(0).toUpperCase() + word.slice(1);
            }).join(' ');
            return result;
        }
    </script>
@endsection
