@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.cashflowstatement')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.cashflowstatement')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.cashflowstatement')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <form id="filterForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control flatpickr-input joiningDate"
                                                data-provider="flatpickr" data-alt-input="true" name="date_from"
                                                id="date_from" placeholder="Date From">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control flatpickr-input joiningDate"
                                                data-provider="flatpickr" data-alt-input="true" name="date_to"
                                                id="date_to" placeholder="Date To">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-primary" id="search">Search</button>
                                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4 text-right">
                            <button class="btn btn-secondary text-right mb-3" id="downloadCsvBtn" style="display: none">CSV
                                Export</button>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered" id="financialTable" style="display: none">
                                <thead>
                                    <tr class="grey-row text-center">
                                        <th width="40%">GL Account</th>
                                        <th width="15%">Code</th>
                                        <th width="15%">Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr class="light-grey-row">
                                        <td id="totalPrevCashFlowName"></td>
                                        <td></td>
                                        <td class="text-right" id="totalPrevCashFlow"></td>
                                    </tr>
                                    <tr class="light-grey-row">
                                        <td id="totalCashFlowName"></td>
                                        <td></td>
                                        <td class="text-right" id="totalCashFlow"></td>
                                    </tr>
                                </tfoot>
                            </table>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('#financialTable').hide();
            $('#downloadCsvBtn').hide();
            // drawTable();
        });

        $('#search').on('click', function() {
            $('.spinner-border').show();
            $('#search').hide();
            drawTable();
        });

        function drawTable() {
            var date_from = $('#date_from').val();
            var date_to = $('#date_to').val();
            if (date_from == '' || date_to == '') {
                Swal.fire({
                    title: 'Error!',
                    text: 'Please select both Date From and Date To.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            if (date_from > date_to) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Date From cannot be greater than Date To.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            var formFilters = $('#filterForm').serialize();
            $.ajax({
                url: "{{ route('finance.report_cash_flow_statement.index') }}",
                data: {
                    filters: formFilters,
                },
                type: 'GET',
                success: function(data) {
                    $('#financialTable tbody').empty();
                    const indent1 = ' '.repeat(1);
                    const indent2 = ' '.repeat(2);
                    const indent3 = ' '.repeat(3);
                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="3">Cash Flow from Operation Activities</th></tr>');
                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="3">${indent1}Cash In</th></tr>`);
                    var OperationActivityTotal = 0;
                    $.each(data.OperationActivitiesCashIn, function(index, OperationActivityCashIn) {
                        var key = Object.keys(OperationActivityCashIn)[0];
                        $.each(OperationActivityCashIn, function(index, operation) {
                            OperationActivityTotal += (operation.debit_amount - operation.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${operation.gl_account}</td>
                                <td class="text-center">${operation.gl_code}</td>
                                <td class="text-right">${formatNumber(operation.debit_amount - operation.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="3">${indent1}Cash Out</th></tr>`);
                    $.each(data.OperationActivitiesCashOut, function(index, OperationActivityCashOut) {
                        var key = Object.keys(OperationActivityCashOut)[0];
                        $.each(OperationActivityCashOut, function(index, operation) {
                            OperationActivityTotal += (operation.debit_amount - operation.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${operation.gl_account}</td>
                                <td class="text-center">${operation.gl_code}</td>
                                <td class="text-right">${formatNumber(operation.debit_amount - operation.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row">
                            <th>Total Operation Activities</th>
                            <th></th>
                            <th class="text-right">${formatNumber(OperationActivityTotal)}</th>
                        </tr>`
                    );

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="3">Cash Flow from Investment Activities</th></tr>');

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="3">${indent1}Cash In</th></tr>`
                        );

                    var InvestmentActivitiesTotal = 0;
                    $.each(data.InvestmentActivitiesCashIn, function(index, InvestmentActivityCashIn) {
                        var key = Object.keys(InvestmentActivityCashIn)[0];
                        $.each(InvestmentActivityCashIn, function(index, investment) {
                            InvestmentActivitiesTotal += (investment.debit_amount - investment.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${investment.gl_account}</td>
                                <td class="text-center">${investment.gl_code}</td>
                                <td class="text-right">${formatNumber(investment.debit_amount - investment.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="3">${indent1}Cash Out</th></tr>`
                        );
                    $.each(data.InvestmentActivitiesCashOut, function(index, InvestmentActivityCashOut) {
                        var key = Object.keys(InvestmentActivityCashOut)[0];
                        $.each(InvestmentActivityCashOut, function(index, investment) {
                            InvestmentActivitiesTotal += (investment.debit_amount - investment.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${investment.gl_account}</td>
                                <td class="text-center">${investment.gl_code}</td>
                                <td class="text-right">${formatNumber(investment.debit_amount - investment.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row">
                            <th>Total Investment Activities</th>
                            <th></th>
                            <th class="text-right">(${formatNumber(InvestmentActivitiesTotal*(-1))})</th>
                        </tr>`
                    );

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="3">Cash Flow from Financing Activities</th></tr>');

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="3">${indent1}Cash In</th></tr>`
                        );

                    var FinancingActivitiesTotal = 0;
                    $.each(data.FinancingActivitiesCashIn, function(index, FinancingActivityCashIn) {
                        var key = Object.keys(FinancingActivityCashIn)[0];
                        $.each(FinancingActivityCashIn, function(index, financing) {
                            FinancingActivitiesTotal += (financing.debit_amount - financing.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${financing.gl_account}</td>
                                <td class="text-center">${financing.gl_code}</td>
                                <td class="text-right">${formatNumber(financing.debit_amount - financing.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="3">${indent1}Cash Out</th></tr>`
                        );
                    $.each(data.FinancingActivitiesCashOut, function(index, FinancingActivityCashOut) {
                        var key = Object.keys(FinancingActivityCashOut)[0];
                        $.each(FinancingActivityCashOut, function(index, financing) {
                            FinancingActivitiesTotal += (financing.debit_amount - financing.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${financing.gl_account}</td>
                                <td class="text-center">${financing.gl_code}</td>
                                <td class="text-right">${formatNumber(financing.debit_amount - financing.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row">
                            <th>Total Financing Activities</th>
                            <th></th>
                            <th class="text-right">(${formatNumber(FinancingActivitiesTotal*(-1))})</th>
                        </tr>`
                    );

                    $('#totalPrevCashFlowName').html(`<strong>Total Cash Flow before ${data.fromDate}</strong>`);
                    $('#totalPrevCashFlow').text(formatNumber(data.totalPrevCashFlow));

                    $('#totalCashFlowName').html(`<strong>Total Cash Flow from ${data.fromDate} to ${data.toDate}</strong>`);
                    $('#totalCashFlow').text(formatNumber(data.totalCashFlow));

                    $('#financialTable').show();
                    $('#downloadCsvBtn').show();

                    $('.spinner-border').hide();
                    $('#search').show();
                },
                error: function(xhr, status, error) {
                    $('.spinner-border').hide();
                    $('#search').show();
                    console.error(xhr.responseText);
                }
            });

        }

        function downloadTableAsCSV(tableId, filename) {
            const table = document.getElementById(tableId);
            let csvContent = '';

            for (let row of table.rows) {
                let rowData = [];
                for (let cell of row.cells) {
                    rowData.push(cell.textContent.replace(/,/g, ''));
                }
                csvContent += rowData.join(',') + '\n';
            }

            const blob = new Blob([csvContent], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }

        $(document).ready(function() {
            $('#downloadCsvBtn').click(function() {
                downloadTableAsCSV('financialTable', 'cash_flow_statement.csv');
            });
        });
    </script>
@endsection
