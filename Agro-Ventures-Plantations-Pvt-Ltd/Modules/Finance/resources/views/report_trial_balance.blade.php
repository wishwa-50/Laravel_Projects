@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.trialbalance')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.trialbalance')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.trialbalance')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">

                                <select name="branch_id" id="branch_id" class="form-control js-select2">
                                    <option value="">ALL Branch</option>
                                    @foreach ($branches as $key => $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">

                                <input type="text" class="form-control flatpickr-input joiningDate"
                                    data-provider="flatpickr" data-alt-input="true" name="date_from" id="date_from"
                                    placeholder="Date From">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">

                                <input type="text" class="form-control flatpickr-input joiningDate"
                                    data-provider="flatpickr" data-alt-input="true" name="date_to" id="date_to"
                                    placeholder="Date To">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">

                                <button type="button" class="btn btn-primary" id="search">Search
                                </button>
                                <div class="spinner-border text-primary" role="status" style="display: none"></div>
                            </div>
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th class="text-center" scope="col" rowspan="2">Ledger Code</th>
                                        <th class="text-center" scope="col" rowspan="2">GL Account</th>
                                        <th class="text-center" scope="col" colspan="2">Current Month</th>
                                        <th class="text-center" scope="col" colspan="2">Balance Including Opening</th>
                                        <th class="text-center" scope="col" rowspan="2">Balance</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" scope="col">Debit</th>
                                        <th class="text-center" scope="col">Credit</th>
                                        <th class="text-center" scope="col">Debit</th>
                                        <th class="text-center" scope="col">Credit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    {{-- <tr>
                                        <th colspan="2" style="text-align:right">Page Total:</th>
                                        <th id="cur_month_page_debit_total"></th>
                                        <th id="cur_month_page_credit_total"></th>
                                        <th id="page_debit_total"></th>
                                        <th id="page_credit_total"></th>
                                    </tr> --}}
                                    <tr>
                                        <th colspan="2" style="text-align:right">Grand Total:</th>
                                        <th id="curn_month_grand_debit_total" style="text-align:right"></th>
                                        <th id="curn_month_grand_credit_total" style="text-align:right"></th>
                                        <th id="grand_debit_total" style="text-align:right"></th>
                                        <th id="grand_credit_total" style="text-align:right"></th>
                                        <th id="grand_total" style="text-align:right"></th>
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
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $.fn.dataTable.ext.order['sum'] = function(settings, data, dataIndex) {
                var api = this.api();
                return api
                    .column(dataIndex, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
            };
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"i><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location =
                                "{{ route('finance.report_trial_balance.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                pageLength: -1,
                lengthChange: false,
                ajax: {
                    url: "{{ route('finance.report_trial_balance.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                    },
                    dataSrc: function(json) {
                        $('#curn_month_grand_debit_total').html(formatNumber(parseFloat(json
                            .curMonthDebitGrandTotal)));
                        $('#curn_month_grand_credit_total').html(formatNumber(parseFloat(json
                            .curMonthCreditGrandTotal)));
                        $('#grand_debit_total').html(formatNumber(parseFloat(json.debitGrandTotal)));
                        $('#grand_credit_total').html(formatNumber(parseFloat(json.creditGrandTotal)));
                        $('#grand_total').html(formatNumber(parseFloat(json.grandTotal)));

                        return json.data;
                    }
                },
                columns: [{
                        data: 'gl_code',
                        name: 'gl_code'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'cur_month_debit',
                        name: 'cur_month_debit',
                        className: 'text-right'
                    },
                    {
                        data: 'cur_month_credit',
                        name: 'cur_month_credit',
                        className: 'text-right'
                    },
                    {
                        data: 'debit',
                        name: 'debit',
                        className: 'text-right'
                    },
                    {
                        data: 'credit',
                        name: 'credit',
                        className: 'text-right'
                    },
                    {
                        data: null,
                        name: 'debit - credit',
                        className: 'text-right',
                        render: function(data, type, row) {
                            return (row.debit - row.credit).toFixed(2);
                        }
                    }
                ],
                drawCallback: function() {
                    // Hide spinner and show search button after successful response
                    $('.spinner-border').hide();
                    $('#search').show();
                },
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var curMonthDebitPageTotal = api.column(2, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var curMonthCreditPageTotal = api.column(3, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var debitPageTotal = api.column(4, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var creditPageTotal = api.column(5, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);

                    $('#cur_month_page_debit_total').html(curMonthDebitPageTotal.toFixed(2));
                    $('#cur_month_page_credit_total').html(curMonthCreditPageTotal.toFixed(2));
                    $('#page_debit_total').html(debitPageTotal.toFixed(2));
                    $('#page_credit_total').html(creditPageTotal.toFixed(2));
                }
            });
            $("#search").on("click", function() {
                var date_from = $('#date_from').val();
                var date_to = $('#date_to').val();
                if (date_from && !date_to) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Date',
                        text: "Please select date to.",
                    });
                } else if (date_from && date_to && date_from > date_to) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Date Range',
                        text: "Please select a valid date range.",
                    });
                } else {
                    $('.spinner-border').show();
                    $('#search').hide();
                    table.draw();
                }
            });
        });
    </script>
@endsection
