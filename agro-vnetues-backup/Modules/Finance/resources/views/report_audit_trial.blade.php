@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.audittrail')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.audittrail')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.audittrail')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Branch</label>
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
                                    <label for="-name">GL Account</label>
                                    <select name="gl_id" id="gl_id" class="form-control js-select2">
                                        <option value="">ALL GL Account</option>
                                        @foreach ($gls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Date From</label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="date_from" id="date_from"
                                        placeholder="Date From">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Date To</label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="date_to" id="date_to"
                                        placeholder="Date To">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Description</label>
                                    <input type="text" class="form-control"
                                        name="description" id="description" placeholder="Description">
                                </div>
                            </div>
                            <div class="col-md-2 align-self-end">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary" id="search">Search
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th width="10%" scope="col">Ledger Code</th>
                                        <th width="5%" scope="col">Ref No</th>
                                        <th width="10%" scope="col">Branch</th>
                                        <th width="15%" scope="col">GL Account</th>
                                        <th width="10%" scope="col">Date</th>
                                        <th width="20%" scope="col">Description</th>
                                        <th width="10%" scope="col">Debit Amount</th>
                                        <th width="10%" scope="col">Credit Amount</th>
                                        {{-- <th width="10%" scope="col">Amount</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" style="text-align:right;" class="text-right">Page Total:</th>
                                        <th id="page_debit_total" style="text-align:right;"></th>
                                        <th id="page_credit_total" style="text-align:right";></th>
                                    </tr>
                                    {{-- <tr>
                                        <th colspan="6" style="text-align:right;">Grand Total:</th>
                                        <th id="grand_debit_total" style="text-align:right;"></th>
                                        <th id="grand_credit_total" style="text-align:right;"></th>
                                    </tr> --}}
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
            drawTable();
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
                    drawTable();
                }
            });
        });

        function drawTable() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location = "{{ route('finance.report_audit_trial.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                lengthMenu: [[10, 25, 50, 100, 1000], [10, 25, 50, 100, 1000]],
                destroy: true,
                processing: true,
                serverSide: true,
                searching: true,
                ajax: {
                    url: "{{ route('finance.report_audit_trial.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.gl_id = $('#gl_id').val();
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                        d.description = $('#description').val();
                    }
                },
                columns: [
                    {
                        data: 'gl_code',
                        name: 'gl_code'
                    },
                    {
                        data: 'reference_no',
                        name: 'reference_no',
                        className: 'text-center'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'gl_account',
                        name: 'gl_account'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'description',
                        name: 'description', 
                        searchable: true
                    },
                    {
                        data: 'debit_amount',
                        name: 'debit_amount',
                        className: 'text-right'
                    },
                    {
                        data: 'credit_amount',
                        name: 'credit_amount',
                        className: 'text-right'
                    },
                    // {
                    //     data: 'amount',
                    //     name: 'amount',
                    //     className: 'text-right'
                    // },
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var debitGrandTotal = api.column(6).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var creditGrandTotal = api.column(7).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);

                    var debitPageTotal = api.column(6, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var creditPageTotal = api.column(7, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);

                    $('#page_debit_total').html(debitPageTotal.toFixed(2));
                    $('#page_credit_total').html(creditPageTotal.toFixed(2));
                    // $('#grand_debit_total').html(debitGrandTotal.toFixed(2));
                    // $('#grand_credit_total').html(creditGrandTotal.toFixed(2));
                }

            });
        }
    </script>
@endsection
