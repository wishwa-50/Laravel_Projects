@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.journalentrydetails')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.journalentrydetails')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.journalentrydetails')</h4>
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
                                        <th scope="col">Branch</th>
                                        <th scope="col">GL Account</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Debit Amount</th>
                                        <th scope="col">Credit Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-right">Total:</th>
                                        <th></th>
                                        <th></th>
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
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location =
                                "{{ route('finance.report_journal_entry_details.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: false,
                ajax: {
                    url: "{{ route('finance.report_journal_entry_details.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.gl_id = $('#gl_id').val();
                    }
                },
                columns: [{
                        data: 'branch',
                        name: 'branch',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'gl_account.name',
                        name: 'gl_account.name'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'debit_amount',
                        name: 'debit_amount',
                        class: 'text-right'
                    },
                    {
                        data: 'credit_amount',
                        name: 'credit_amount',
                        class: 'text-right'
                    },
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var intVal = function(i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                    };

                    var debitTotal = api.column(3).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var creditTotal = api.column(4).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    var pageDebitTotal = api.column(3, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    var pageCreditTotal = api.column(4, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    $(api.column(3).footer()).html(
                        `Page Total: ${pageDebitTotal.toFixed(3)}<br>Grand Total: ${debitTotal.toFixed(2)}`
                    );

                    $(api.column(4).footer()).html(
                        `Page Total: ${pageCreditTotal.toFixed(4)}<br>Grand Total: ${creditTotal.toFixed(2)}`
                    );

                    console.log('Grand Total Debit:', debitTotal);
                    console.log('Grand Total Credit:', creditTotal);
                    console.log('Page Total Debit:', pageDebitTotal);
                    console.log('Page Total Credit:', pageCreditTotal);
                }

            });
            $("#search").on("click", function() {
                table.draw();
            });
        });
    </script>
@endsection
