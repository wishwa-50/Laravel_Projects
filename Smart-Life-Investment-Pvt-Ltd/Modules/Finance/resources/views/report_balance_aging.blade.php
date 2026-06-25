@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.balanceaging')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.balanceaging')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.balanceaging')</h4>
                </div><!-- end card header -->
                <div class="card-body">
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
                                <label for="-name">Suppliers</label>
                                <select name="supplier_id" id="supplier_id" class="form-control js-select2">
                                    <option value="">ALL Supplier</option>
                                    @foreach ($suppliers as $key => $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-md-2">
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
                        </div> --}}
                        <div class="col-md-2 align-content-end">
                            <div class="form-group">

                                <button type="button" class="btn btn-primary add-new">Search
                                </button>
                            </div>
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Supplier</th>
                                        <th scope="col">GL Code</th>
                                        <th scope="col">GL Account</th>
                                        <th scope="col">0-30 Days</th>
                                        <th scope="col">31-60 Days</th>
                                        <th scope="col">61-90 Days</th>
                                        <th scope="col">More than 90 Days</th>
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
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location =
                                "{{ route('finance.report_balance_aging.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_balance_aging.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.supplier_id = $('#supplier_id').val();
                        // d.date_from = $('#date_from').val();
                        // d.date_to = $('#date_to').val();
                    },
                    dataSrc: function(json) {
                        $('#grand_debit_total').html(formatNumber(parseFloat(json.debitGrandTotal)));
                        $('#grand_credit_total').html(formatNumber(parseFloat(json.creditGrandTotal)));

                        return json.data;
                    }
                },
                columns: [{
                        data: 'supplier_name',
                        name: 'supplier_name'
                    },
                    {
                        data: 'gl_code',
                        name: 'gl_code'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: '0-30 Days Net',
                        name: '0-30 Days Net',
                        className: 'text-right'
                    },
                    {
                        data: '31-60 Days Net',
                        name: '31-60 Days Net',
                        className: 'text-right'
                    },
                    {
                        data: '61-90 Days Net',
                        name: '61-90 Days Net',
                        className: 'text-right'
                    },
                    {
                        data: 'More than 90 Days Net',
                        name: 'More than 90 Days Net',
                        className: 'text-right'
                    },
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var debitPageTotal = api.column(2, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var creditPageTotal = api.column(3, {
                        page: 'current'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);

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
                    table.draw();
                }
            });
        });
    </script>
@endsection
