@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.basic-elements')
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('li_1')
    Reports
    @endslot
    @slot('title')
    Receipt Print
    @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Receipt Print</h4>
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
                            <th scope="col">Total</th>
                            <th scope="col">Date Time</th>
                            <th scope="col">Option</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr><td>2</td><td>L/PW/UH/000002</td><td>C/PW/UH/000001</td><td>Vipula</td><td>Payment</td><td align="right">0.00</td><td align="right">395.83</td><td align="right">0.00</td><td align="right">395.83</td><td>2024-01-26 15:54:49</td><td><a href="/receiptReprint/create/2" target="_blank"> <button class="btn btn-success btn-sm">Reprint</button></a></td></tr>
                            <tr><td>3</td><td>L/PW/UH/000003</td><td>C/PW/UH/000001</td><td>Vipula</td><td>Part Payment</td><td align="right">0.00</td><td align="right">100.00</td><td align="right">0.00</td><td align="right">100.00</td><td>2024-01-26 17:08:51</td><td><a href="/receiptReprint/create/3" target="_blank"> <button class="btn btn-success btn-sm">Reprint</button></a></td></tr>
                            <tr><td>5</td><td>L/PW/UH/000003</td><td>C/PW/UH/000001</td><td>Vipula</td><td>Part Payment</td><td align="right">0.00</td><td align="right">50.00</td><td align="right">0.00</td><td align="right">50.00</td><td>2024-01-26 17:12:33</td><td><a href="/receiptReprint/create/5" target="_blank"> <button class="btn btn-success btn-sm">Reprint</button></a></td></tr>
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
            const url = '/receiptReprint/search_receipt_details';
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
            $.each(data.receiptDetails, function (key, receiptDetails) {

                totalCapital += receiptDetails.capital_amount;
                totalInterest += receiptDetails.interest_amount;
                totalOD += receiptDetails.od_amount;
                var trans_type = "";
                if (receiptDetails.transaction_type == "PP") {
                    trans_type = "Part Payment";
                } else if (receiptDetails.transaction_type == "MI") {
                    trans_type = "Payment";
                }
                resulttag += "<tr>";
                resulttag += "<td>" + receiptDetails.receipt_no + "</td>";
                resulttag += "<td>" + receiptDetails.loan.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.name + "</td>";
                resulttag += "<td>" + trans_type + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.capital_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.interest_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.default_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.transaction_amount).toFixed(2) + "</td>";
                resulttag += "<td>" + receiptDetails.created_date + "</td>";
                resulttag += "<td><a href='/receiptReprint/create/" + receiptDetails.receipt_no + "' target='_blank'> <button class='btn btn-success btn-sm'>Reprint</button></a></td>";
                resulttag += "</tr>";
            });

            return resulttag;
        }
    </script>
@endsection
