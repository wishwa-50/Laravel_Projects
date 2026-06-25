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
    Receipt  Summary
    @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Daily Receipt  Summary</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="nic" name="nic" placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="loan_code" name="loan_code"
                                       placeholder="Loan Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="cus_code" name="cus_code"
                                       placeholder="Customer Code">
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
                            <th scope="col">Ticket Number</th>
                            <th scope="col">Customer code</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Date Time</th>
                            <th scope="col">Total</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tbody><tr><td>17</td><td>L/PW/UH/000001</td><td>C/PW/UH/000002</td><td>T Fernando</td><td>2024-02-01 08:45:11</td><td align="right">5000.00</td></tr><tr><td>18</td><td>L/PW/UH/000009</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 09:34:15</td><td align="right">10000.00</td></tr><tr><td>19</td><td>L/PW/UH/000009</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 12:20:36</td><td align="right">241041.67</td></tr><tr><td>20</td><td>L/PW/UH/000007</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 12:56:19</td><td align="right">5000.00</td></tr><tr><td>23</td><td>L/PW/UH/000007</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 12:58:53</td><td align="right">241041.67</td></tr><tr><td>24</td><td>L/PW/UH/000002</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 15:22:38</td><td align="right">100.00</td></tr><tr><td>25</td><td>L/PW/UH/000002</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 15:24:45</td><td align="right">125150.00</td></tr><tr><td>26</td><td>L/PW/UH/000012</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 15:38:14</td><td align="right">20000.00</td></tr><tr><td>27</td><td>L/PW/UH/000012</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 15:42:14</td><td align="right">180883.33</td></tr><tr><td>28</td><td>L/PW/UH/000014</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>2024-02-01 15:52:19</td><td align="right">650.00</td></tr><tr><td colspan="5" align="right"><b>Total</b></td><td align="right"><b>827866.67</b></td><td></td></tr></tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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
            const url = '/reports/search_receipt_details';
            const table = "#table_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    nic: $('#nic').val(),
                    loan_code: $('#loan_code').val(),
                    date_from: $('#dateFrom').val(),
                    date_to: $('#dateTo').val(),
                    cus_code: $('#cus_code').val()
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
                resulttag += "<td>" + receiptDetails.id + "</td>";
                resulttag += "<td>" + receiptDetails.loan.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.name_with_initial + "</td>";
                resulttag += "<td>" + receiptDetails.created_date + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.transaction_amount).toFixed(2) + "</td>";
                resulttag += "</tr>";
            });
            resulttag += "<tr>";
            resulttag += "<td colspan='5' align='right'><b>Total</b></td>";
            resulttag += "<td align='right'><b>" + parseFloat(totalCapital + totalInterest + totalOD).toFixed(2) + "</b></td>";
            resulttag += "<td></td>";
            resulttag += "</tr>";
            return resulttag;
        }
    </script>
@endsection
