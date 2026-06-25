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
    Redemption report 
    @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Redemption Report</h4>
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
                            <button type="button" onclick="searchReport();" class="btn btn-info" id="new_loan">Search
                            </button>

                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table" id='table_data'>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Loan code</th>
                            <th scope="col">Customer NIC</th>
                            <th scope="col">Customer code</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Date Time</th>
                            <th scope="col">Capital</th>
                            <th scope="col">Interest</th>
                            <th scope="col">OD</th>
                            <th scope="col">Early Settlement Fee</th>
                            <th scope="col">Total</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tbody><tr><td>L/PW/UH/000002</td><td>922554203V</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-01-26 15:50:08</td><td align="right">125000.00</td><td align="right">395.83</td><td align="right">0.00</td><td align="right">250.00</td><td align="right">125645.83</td></tr><tr><td>L/PW/UH/000007</td><td>922554203V</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-01-30 16:26:16</td><td align="right">250000.00</td><td align="right">791.67</td><td align="right">0.00</td><td align="right">250.00</td><td align="right">251041.67</td></tr><tr><td>L/PW/UH/000009</td><td>922554203V</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-01-31 10:45:56</td><td align="right">250000.00</td><td align="right">791.67</td><td align="right">0.00</td><td align="right">250.00</td><td align="right">251041.67</td></tr><tr><td>L/PW/UH/000012</td><td>922554203V</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 15:37:34</td><td align="right">200000.00</td><td align="right">633.33</td><td align="right">0.00</td><td align="right">250.00</td><td align="right">200883.33</td></tr><tr><td colspan="5" align="right"><b>Total</b></td><td align="right"><b>825000.00</b></td><td align="right"><b>2612.50</b></td><td align="right"><b>0.00</b></td><td align="right"><b>1000.00</b></td><td align="right"><b>828612.50</b></td><td></td></tr></tbody>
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
            const url = '/reports/search_redemption_report';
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
            var totalTransaction=0;
            var totalEarlySettements = 0;
            $.each(data.loans, function (key, receiptDetails) {

                totalCapital +=receiptDetails.total_capital_amount;
                totalInterest +=receiptDetails.total_interest_amount;
                totalOD +=receiptDetails.total_od_amount;
                totalTransaction +=receiptDetails.total_transaction_amount;
                totalEarlySettements +=receiptDetails.total_early_amount;
                var trans_type = "";
                resulttag += "<tr>";
                resulttag += "<td>" + receiptDetails.code + "</td>";
                resulttag += "<td>" + receiptDetails.customer.nic + "</td>";
                resulttag += "<td>" + receiptDetails.customer.code + "</td>";
                resulttag += "<td>" + receiptDetails.customer.name_with_initial + "</td>";
                resulttag += "<td>" + receiptDetails.created_date + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.total_capital_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.total_interest_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.total_od_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.total_early_amount).toFixed(2) + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.total_transaction_amount).toFixed(2) + "</td>";
                resulttag += "</tr>";
            });
            resulttag += "<tr>";
            resulttag += "<td colspan='5' align='right'><b>Total</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalCapital).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalInterest).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalOD).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalEarlySettements).toFixed(2) + "</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalTransaction).toFixed(2) + "</b></td>";
            resulttag += "<td></td>";
            resulttag += "</tr>";
            return resulttag;
        }
    </script>
@endsection
