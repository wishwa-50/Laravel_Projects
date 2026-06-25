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
            Loans
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Loan Charges Report</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="nic" name="nic"
                                    placeholder="Customer NIC">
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
                                <input type="text" class="form-control" id="customer_code" name="customer_code"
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
                                <th scope="col">Loan Code</th>
                                <th scope="col">Customer Code</th>
                                <th scope="col">Customer NIC</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Loan Amount</th>
                                <th scope="col">Cash Out Date</th>
                                <th scope="col">Charges Types</th>
                                <th scope="col">Charges Amount</th>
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
                const url = '/reports/search/charges';
                const table = "#table_data";
                $.ajax({
                    url: url,
                    method: 'GET',
                    dataType: 'json',
                    data: {
                        nic: $('#nic').val(),
                        loan_code: $('#loan_code').val(),
                        customer_code: $('#customer_code').val(),
                        from: $('#dateFrom').val(),
                        to: $('#dateTo').val(),
                    },
                    success: function(data) {
                        const resultRows = buildResultRows(data);
                        $(table + " tbody").empty().append(resultRows);
                    },
                    error: function(xhr, status, error) {
                        showErrorModal(JSON.parse(xhr.responseText).message);
                    }
                });

            }

        function buildResultRows(data) {
            let resulttag = "";
            var loanCount = 0;
            var loanAmount = 0;
            let charge_status = "";
            let charge_rate = "";
            let rate_amount =0;
            $.each(data.loanDetails, function(key, loanDetails) {
                if(loanDetails.product.charge_status==1){
                charge_status="Percentage";
                charge_rate=loanDetails.product.rate;
                rate_amount=loanDetails.loan_amount *  charge_rate /100 ;
                  }
                ++loanCount;
                loanAmount = loanAmount + parseFloat(loanDetails.loan_amount);
                var trans_type = "";
                if (loanDetails.transaction_type == "PP") {
                    trans_type = "Part Payment";
                } else if (loanDetails.transaction_type == "MI") {
                    trans_type = "Payment";
                }
                resulttag += "<tr>";
                resulttag += "<td>" + loanDetails.code + "</td>";
                resulttag += "<td>" + loanDetails.customer.code + "</td>";
                resulttag += "<td>" + loanDetails.customer.nic + "</td>";
                resulttag += "<td>" + loanDetails.customer.name_with_initial + "</td>";
                resulttag += "<td align='right'>" + parseFloat(loanDetails.loan_amount).toFixed(2) + "</td>";
                resulttag += "<td>" + loanDetails.cash_issue_date + "</td>";

                if(loanDetails.product.charges!=""){
                    resulttag += "<td>";
                    $.each(loanDetails.product.charges, function(index, charge) {
                    resulttag += charge.charge.name + "<br>";
                });
                resulttag += "</td>";
                resulttag += "<td align='right'>";
                $.each(loanDetails.product.charges, function(index, charge) {
                    resulttag += charge.amount + "<br>";
                });
                resulttag += "</td>";

                }else{
                    resulttag += "<td>" + charge_status +" ("+charge_rate +" %)" + "</td>";
                    resulttag += "<td align='right'>" +  parseFloat(rate_amount).toFixed(2) + "</td>";
                }
                resulttag += "</tr>";
            });
            resulttag += "<tr>";
            resulttag += "<th colspan='6'></th>";
            resulttag += "<th colspan=''>Total Amount</th>";
            resulttag += "<td align='right'><b>" + data.totalChargeAmount.toLocaleString('en-US', {minimumFractionDigits: 2,maximumFractionDigits: 2}) + "</b></td>";
            resulttag += "</tr>";
            return resulttag;
        }
    </script>
@endsection
