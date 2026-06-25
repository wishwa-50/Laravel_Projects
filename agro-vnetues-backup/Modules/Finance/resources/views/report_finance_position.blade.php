@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.statementoffinancialposition')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.statementoffinancialposition')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.statementoffinancialposition')</h4>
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
                            <table class="table table-bordered" id="financialTable" style="display: none">
                                <thead>
                                    <tr class="grey-row text-center">
                                        <th width="40%">GL Account</th>
                                        <th width="15%">Code</th>
                                        <th width="15%">Debit Amount (Rs.)</th>
                                        <th width="15%">Credit Amount (Rs.)</th>
                                        <th width="15%">Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td><strong>Total Assets</strong></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right" id="totalAssets"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Liabilities</strong></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right" id="totalLiabilities"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Equity</strong></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right" id="totalEquity"></td>
                                    </tr>
                                    <tr class="light-grey-row">
                                        <td><strong>Balance</strong></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right" id="balance"></td>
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
            drawTable();
            $('#financialTable').show();
            $('#downloadCsvBtn').show();
        });

        function drawTable() {
            var formFilters = $('#filterForm').serialize();
            $.ajax({
                url: "{{ route('finance.report_finance_position.index') }}",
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
                        '<tr class="light-grey-row"><th colspan="5">Assets</th></tr>');
                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="5">${indent1}Non-Current Assets</th></tr>`);
                    var assetTotal = 0;
                    $.each(data.nonCurrentAssets, function(index, nonCurrentAsset) {
                        var key = Object.keys(nonCurrentAsset)[0];
                        $('#financialTable tbody').append(
                            `<tr class="light-grey-row"><th colspan="5">${indent2}${nonCurrentAsset[key].category_name}</th></tr>`
                            );
                        $.each(nonCurrentAsset, function(index, asset) {
                            assetTotal += (asset.debit_amount - asset.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${asset.gl_account}</td>
                                <td class="text-center">${asset.gl_code}</td>
                                <td class="text-right">${formatNumber(asset.debit_amount)}</td>
                                <td class="text-right">${formatNumber(asset.credit_amount)}</td>
                                <td class="text-right">${formatNumber(asset.debit_amount - asset.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="5">${indent1}Current Assets</th></tr>`);
                    $.each(data.currentAssets, function(index, currentAsset) {
                        var key = Object.keys(currentAsset)[0];
                        $('#financialTable tbody').append(
                            `<tr class="light-grey-row"><th colspan="5">${indent2}${currentAsset[key].category_name}</th></tr>`
                            );
                        $.each(currentAsset, function(index, asset) {
                            assetTotal += (asset.debit_amount - asset.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${asset.gl_account}</td>
                                <td class="text-center">${asset.gl_code}</td>
                                <td class="text-right">${formatNumber(asset.debit_amount)}</td>
                                <td class="text-right">${formatNumber(asset.credit_amount)}</td>
                                <td class="text-right">${formatNumber(asset.debit_amount - asset.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row">
                            <th>Total Asset</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="text-right">${formatNumber(assetTotal)}</th>
                        </tr>`
                    );

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="5">Equity</th></tr>');
                    var equityTotal = 0;
                    $.each(data.equity, function(index, equit) {
                        var key = Object.keys(equit)[0];
                        $('#financialTable tbody').append(
                            `<tr class="light-grey-row"><th colspan="5">${indent2}${equit[key].category_name}</th></tr>`
                            );
                        $.each(equit, function(index, eq) {
                            equityTotal += (eq.debit_amount - eq.credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${eq.gl_account}</td>
                                <td class="text-center">${eq.gl_code}</td>
                                <td class="text-right">${formatNumber(eq.debit_amount)}</td>
                                <td class="text-right">${formatNumber(eq.credit_amount)}</td>
                                <td class="text-right">${formatNumber(eq.debit_amount - eq.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row">
                            <th>Total Equity</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="text-right">
                                ${equityTotal < 0 ? '(' + formatNumber(Math.abs(equityTotal)) + ')' : formatNumber(equityTotal)}
                            </th>
                        </tr>`
                    );

                    $('#financialTable tbody').append(
                        '<tr class="light-grey-row"><th colspan="5">Liabilities</th></tr>');

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="5">${indent1}Non-Current Liabilities</th></tr>`
                        );

                    var liabilityTotal = 0;
                    $.each(data.nonCurrentLiabilities, function(index, nonCurrentLiability) {
                        var key = Object.keys(nonCurrentLiability)[0];
                        $('#financialTable tbody').append(
                            `<tr class="light-grey-row"><th colspan="5">${indent2}${nonCurrentLiability[key].category_name}</th></tr>`
                            );
                        $.each(nonCurrentLiability, function(index, liability) {
                            liabilityTotal += (liability.debit_amount - liability
                            .credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${liability.gl_account}</td>
                                <td class="text-center">${liability.gl_code}</td>
                                <td class="text-right">${formatNumber(liability.debit_amount)}</td>
                                <td class="text-right">${formatNumber(liability.credit_amount)}</td>
                                <td class="text-right">${formatNumber(liability.debit_amount - liability.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row"><th colspan="5">${indent1}Current Liabilities</th></tr>`
                        );
                    var liabilityTotal = 0;
                    $.each(data.currentLiabilities, function(index, currentLiability) {
                        var key = Object.keys(currentLiability)[0];
                        $('#financialTable tbody').append(
                            `<tr class="light-grey-row"><th colspan="5">${indent2}${currentLiability[key].category_name}</th></tr>`
                            );
                        $.each(currentLiability, function(index, liability) {
                            liabilityTotal += (liability.debit_amount - liability
                            .credit_amount);
                            $('#financialTable tbody').append(
                                `<tr>
                                <td>${indent3}${liability.gl_account}</td>
                                <td class="text-center">${liability.gl_code}</td>
                                <td class="text-right">${formatNumber(liability.debit_amount)}</td>
                                <td class="text-right">${formatNumber(liability.credit_amount)}</td>
                                <td class="text-right">${formatNumber(liability.debit_amount - liability.credit_amount)}</td>
                            </tr>`
                            );
                        });
                    });

                    $('#financialTable tbody').append(
                        `<tr class="light-grey-row">
                            <th>Total Liabilities</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="text-right">
                                ${liabilityTotal < 0 ? '(' + formatNumber(Math.abs(liabilityTotal)) + ')' : formatNumber(liabilityTotal)}
                            </th>
                        </tr>`
                    );

                    $('#totalAssets').text(formatNumber(data.totalAssets));
                    $('#totalLiabilities').text(
                        data.totalLiabilities < 0 
                            ? '(' + formatNumber(Math.abs(data.totalLiabilities)) + ')' 
                            : formatNumber(data.totalLiabilities)
                    );

                    $('#totalEquity').text(
                        data.totalEquity < 0 
                            ? '(' + formatNumber(Math.abs(data.totalEquity)) + ')' 
                            : formatNumber(data.totalEquity)
                    );
                    $('#balance').text(formatNumber(data.balance));
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching financial data: " + error);
                }
            });
        }

        function downloadTableAsCSV(tableId, filename) {
            const table = document.getElementById(tableId);
            let csvContent = '';

            for (let row of table.rows) {
                let rowData = [];
                for (let cell of row.cells) {
                    rowData.push(cell.textContent.replace(/,/g, '').replace(/\(/g, '-').replace(/\)/g, ''));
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
