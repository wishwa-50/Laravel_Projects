@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.statementoffinancialperformance')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.statementoffinancialperformance')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.statementoffinancialperformance')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <form id="filterForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="branch_id" id="branch_id" class="form-control js-select2">
                                                <option value="">ALL Branches</option>
                                                @foreach ($branches as $key => $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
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
                            <table id="financialTable" class="table table-bordered">
                                <thead>
                                    <tr class="grey-row text-center">
                                        <th width="50%" rowspan="2">GL Account</th>
                                        <th width="20%" rowspan="2">Code</th>
                                        <th width="15%" id="from_date"></th>
                                        <th width="15%" id="to_date"></th>
                                    </tr>
                                    <tr class="grey-row text-center">
                                        <th>Amount (Rs.)</th>
                                        <th>Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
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
            drawTable();
            $('#financialTable').show();
            $('#downloadCsvBtn').show();
        });

        function drawTable() {
            var formFilters = $('#filterForm').serialize();
            $.ajax({
                url: "{{ route('finance.report_finance_performance.index') }}",
                data: {
                    filters: formFilters,
                },
                type: 'GET',
                success: function(data) {
                    $('#from_date').text('Before ' + data.fromDate);
                    $('#to_date').text('From ' + data.fromDate + ' To ' + data.toDate);
                    $('#financialTable tbody').empty();
                    const indent1 = ' '.repeat(1);
                    const indent2 = ' '.repeat(2);

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="6">Revenue (Income)</th></tr>');
                    $.each(data.revenues, function(index, revenue) {
                        $('#financialTable tbody').append(
                            `<tr>
                                <td>${indent1}${revenue.gl_account}</td>
                                <td class="text-center">${revenue.gl_code}</td>
                                <td class="text-right">${formatNumber(revenue.from_credit_amount - revenue.from_debit_amount)}</td>
                                <td class="text-right">${formatNumber(revenue.to_credit_amount - revenue.to_debit_amount)}</td>
                            </tr>`
                        );
                    });
                    $('#financialTable tbody').append(`
                        <tr class="grey-row">
                            <th>Total Revenue</th>
                            <th></th>
                            <th class="text-right">${formatNumber(data.fromTotalRevenue)}</th>
                            <th class="text-right">${formatNumber(data.toTotalRevenue)}</th>
                        </tr>
                    `);

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="6">Cost of Goods Sold (COGS)</th></tr>');
                    $.each(data.costOfGoodsSold, function(index, cogs) {
                        $('#financialTable tbody').append(
                            `<tr>
                                <td>${indent1}${cogs.gl_account}</td>
                                <td class="text-center">${cogs.gl_code}</td>
                                <td class="text-right">${formatNumber(cogs.from_debit_amount - cogs.from_credit_amount)}</td>
                                <td class="text-right">${formatNumber(cogs.to_debit_amount - cogs.to_credit_amount)}</td>
                            </tr>`
                        );
                    });
                    $('#financialTable tbody').append(`
                        <tr class="grey-row">
                            <th>Total Cost of Goods Sold (COGS)</th>
                            <th></th>
                            <th class="text-right">${formatNumber(data.fromTotalCOGS)}</th>
                            <th class="text-right">${formatNumber(data.toTotalCOGS)}</th>
                        </tr>
                    `);

                    $('#financialTable tbody').append(`
                        <tr class="light-grey-row">
                            <th>Gross Profit</th>
                            <th></th>
                            <th class="text-right">${formatNumber(data.fromGrossProfit)}</th>
                            <th class="text-right">${formatNumber(data.toGrossProfit)}</th>
                        </tr>
                    `);

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="6">Operating Expenses</th></tr>');
                    $.each(data.operatingExpenses, function(index, expense) {
                        $('#financialTable tbody').append(
                            `<tr>
                                <td>${indent1}${expense.gl_account}</td>
                                <td class="text-center">${expense.gl_code}</td>
                                <td class="text-right">${formatNumber(expense.from_debit_amount - expense.from_credit_amount)}</td>
                                <td class="text-right">${formatNumber(expense.to_debit_amount - expense.to_credit_amount)}</td>
                            </tr>`
                        );
                    });
                    $('#financialTable tbody').append(`
                        <tr class="grey-row">
                            <th>Total Operating Expenses</th>
                            <th></th>
                            <th class="text-right">${formatNumber(data.fromTotalOperatingExpenses)}</th>
                            <th class="text-right">${formatNumber(data.toTotalOperatingExpenses)}</th>
                        </tr>
                    `);

                    $('#financialTable tbody').append(`
                        <tr class="light-grey-row">
                            <th>Operating Profit</th>
                            <th></th>
                            <th class="text-right">${formatNumber(data.fromOperatingProfit)}</th>
                            <th class="text-right">${formatNumber(data.toOperatingProfit)}</th>
                        </tr>
                    `);

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="6">Non Operating Expenses</th></tr>');
                    $.each(data.nonOperatingExpenses, function(index, nonOperating) {
                        $('#financialTable tbody').append(
                            `<tr>
                                <td>${indent1}${nonOperating.gl_account}</td>
                                <td class="text-center">${nonOperating.gl_code}</td>
                                <td class="text-right">${formatNumber(nonOperating.from_debit_amount - nonOperating.from_credit_amount)}</td>
                                <td class="text-right">${formatNumber(nonOperating.to_debit_amount - nonOperating.to_credit_amount)}</td>
                            </tr>`
                        );
                    });
                    $('#financialTable tbody').append(`
                        <tr class="grey-row">
                            <th>Total Non Operating Expenses</th>
                            <th></th>
                            <th class="text-right">${formatNumber(data.fromTotalNonOperatingExpenses)}</th>
                            <th class="text-right">${formatNumber(data.toTotalNonOperatingExpenses)}</th>
                        </tr>
                    `);

                    // $('#financialTable tbody').append('<tr class="light-grey-row"><th colspan="6">Tax Expenses</th></tr>');
                    // $.each(data.taxExpense, function(index, tax) {
                    //     $('#financialTable tbody').append(
                    //         `<tr>
                //             <td>${indent1}${tax.gl_account}</td>
                //             <td class="text-center">${tax.gl_code}</td>
                //             <td class="text-right">${formatNumber(tax.from_debit_amount - tax.from_credit_amount)}</td>
                //             <td class="text-right">${formatNumber(tax.to_debit_amount - tax.to_credit_amount)}</td>
                //         </tr>`
                    //     );
                    // });
                    $('#financialTable tbody').append(`
                        <tr>
                            <td>${indent1}Tax Expenses</th>
                                <th></th>
                            <td class="text-right">${formatNumber(data.fromTotalTaxExpense)}</th>
                            <td class="text-right">${formatNumber(data.toTotalTaxExpense)}</th>
                        </tr>
                    `);

                    $('#financialTable tbody').append(`
                        <tr class="light-grey-row">
                            <th>Net Profit</th>
                            <th></th>
                            <th class="text-right">${formatNumber(data.fromNetProfit)}</th>
                            <th class="text-right">${formatNumber(data.toNetProfit)}</th>
                        </tr>
                    `);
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
                downloadTableAsCSV('financialTable', 'balance_sheet_report.csv');
            });
        });
    </script>
@endsection
