@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.nottobalancesheet')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.nottobalancesheet')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.nottobalancesheet')</h4>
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
                            <table id="financialTable" class="table table-bordered">
                                <thead>
                                    <tr class="grey-row text-center">
                                        <th width="10%" rowspan="2">Code</th>
                                        <th width="40%" rowspan="2">GL Account</th>
                                        <th width="10%" rowspan="2">Note</th>
                                        <th width="20%" id="from_date" colspan="2"></th>
                                        <th width="20%" id="to_date" colspan="2"></th>
                                    </tr>
                                    <tr class="grey-row text-center">
                                        <th>Debit Amount (Rs.)</th>
                                        <th>Credit Amount (Rs.)</th>
                                        <th>Debit Amount (Rs.)</th>
                                        <th>Credit Amount (Rs.)</th>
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
            $('.spinner-border').show();
            $('#search').hide();
            drawTable();
            $('#financialTable').show();
            $('#downloadCsvBtn').show();
        });

        function drawTable() {
            var formFilters = $('#filterForm').serialize();
            $.ajax({
                url: "{{ route('finance.report_note_to_bs.index') }}",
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

                    $.each(data.notes, function(index, note) {
                        console.log(index);

                        if (note.length > 0) {

                            let fromTotal = 0;
                            let toTotal = 0;

                            $.each(note, function(innerIndex, item) {
                                fromTotal += parseFloat(item.from_debit_amount) - parseFloat(
                                    item.from_credit_amount);
                                toTotal += parseFloat(item.to_debit_amount) - parseFloat(item
                                    .to_credit_amount);

                                $('#financialTable tbody').append(
                                    `<tr>
                                        <td class="text-center">${item.gl_code}</td>
                                        <td>${item.gl_account}</td>
                                        <td class="text-center">${index}</td>
                                        <td class="text-right">${formatNumber(item.from_debit_amount)}</td>
                                        <td class="text-right">${formatNumber(item.from_credit_amount)}</td>
                                        <td class="text-right">${formatNumber(item.to_debit_amount)}</td>
                                        <td class="text-right">${formatNumber(item.to_credit_amount)}</td>
                                    </tr>`
                                );
                            });

                            $('#financialTable tbody').append(`
                                <tr class="grey-row">
                                    <th class="text-right" colspan="3">Note ${index} Total</th>
                                    <th class="text-right" colspan="2">${formatNumber(fromTotal)}</th>
                                    <th class="text-right" colspan="2">${formatNumber(toTotal)}</th>
                                </tr>
                            `);
                        }
                    });
                    $('.spinner-border').hide();
                    $('#search').show();

                },
                error: function(xhr, textStatus, errorThrown) {
                    $('.spinner-border').hide();
                    $('#search').show();
                    console.log('Error:', errorThrown);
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
                downloadTableAsCSV('financialTable', 'note_to_bs_report.csv');
            });
        });
    </script>
@endsection
