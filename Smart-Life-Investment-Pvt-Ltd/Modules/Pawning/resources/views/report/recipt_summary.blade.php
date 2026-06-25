@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
@lang('translation.pawning')
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('li_1')
    Reports
    @endslot
    @slot('title')
    Receipt Details
    @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Receipt Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">

                                <input type="text" class="form-control" id="nic" name="nic" placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">

                                <input type="text" class="form-control" id="loan_code" name="loan_code"
                                       placeholder="Loan Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">


                                <input type="date"
                                       class="form-control flatpickr-input active"
                                       data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                       name="dateFrom"

                                       id="dateFrom"
                                       placeholder="Date From" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">


                                <input type="date"
                                       class="form-control flatpickr-input active"
                                       data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                       name="dateTo"

                                       id="dateTo"
                                       placeholder="Date To" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" onclick="searchReport();" class="btn btn-info" id="new_loan">Search
                            </button>

                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table" id='table_data'>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Receipt No</th>
                            <th scope="col">Loan code</th>
                            <th scope="col">Customer code</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Type</th>
                            <th scope="col">Capital</th>
                            <th scope="col">Interest</th>
                            <th scope="col">OD</th>
                            <th scope="col">Other Charge</th>
                            <th scope="col">Latter Charge</th>
                            <th scope="col">Early settlement</th>
                            <th scope="col">Total</th>
                            <th scope="col">Date Time</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    {{-- yajra dataTables --}}
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    {{-- yajra dataTables --}}
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        function searchReport() {
            $("#table_data tbody").empty();
            const url = '/reports/receipt/summary';
            const table = "#table_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    nic: $('#nic').val(),
                    loan_code: $('#loan_code').val(),
                    date_from: $('#dateFrom').val(),
                    date_to: $('#dateTo').val()
                },
                success: function (data) {
                    const resultRows = buildResultRows(data);
                    $(table + " tbody").empty().append(resultRows);
                },
                error: function (xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });

        }
        function buildResultRows(data) {
            let resulttag = "";
            var totalCapital = 0;
            var totalInterest = 0;
            var totalOD = 0;
            let other_charge=0;
            let latter_charge=0;
            let no=1;
            let early_settlement_fee=0;
            let total_transaction_amount=0;
            $.each(data.receiptDetails, function (key, receiptDetails) {

                totalCapital += receiptDetails.capital_amount;
                totalInterest += receiptDetails.interest_amount;
                totalOD += receiptDetails.od_amount;
                other_charge +=receiptDetails.other_charge??0;
                latter_charge +=receiptDetails.latter_charge??0;
                early_settlement_fee +=receiptDetails.early_settlement_fee;
                total_transaction_amount +=receiptDetails.transaction_amount;
                var trans_type = "";
                resulttag += "<tr>";
                resulttag += "<td>" + receiptDetails.payment.id + "</td>";
                resulttag += "<td>" + receiptDetails.loan.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.name_with_initial + "</td>";
                resulttag += "<td>" + receiptDetails.receipt_status + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.capital_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.interest_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.od_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.other_charge??0).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.latter_charge??0).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.early_settlement_fee??0).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.transaction_amount).toFixed(2) + "</td>";
                resulttag += "<td>" + receiptDetails.created_date + "</td>";
                resulttag += "</tr>";
            });
            resulttag += "<tr>";
            resulttag += "<td colspan='5' align='right'><b>Total</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalCapital).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalInterest).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalOD).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(other_charge??0).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(latter_charge??0).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(early_settlement_fee).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(total_transaction_amount ).toFixed(2) + "</b></td>";
            resulttag += "<td></td>";
            resulttag += "</tr>";
            return resulttag;
        }
    </script>
@endsection
