@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">

{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.grnlist')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.grnlist')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.grnlist')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Branch</label>
                                    <select name="branch" id="branch" class="form-control">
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
                                    <select name="supplier" id="supplier" class="form-control">
                                        <option value="">ALL Supplier</option>
                                        @foreach ($suppliers as $key => $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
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
                            <div class="col-md-2 align-content-end">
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
                                        <th scope="col">Id</th>
                                        <th scope="col">Supplier</th>
                                        <th scope="col">GL Account</th>
                                        <th scope="col">Bill No</th>
                                        <th scope="col">Reference</th>
                                        <th scope="col">Total Qty</th>
                                        <th scope="col">Gross Amount </th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right">Total:</th>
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
                                "{{ route('finance.report_grn_list.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_grn_list.index') }}",
                    data: function(d) {
                        d.branch = $('#branch').val();
                        d.supplier = $('#supplier').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'supplier.name',
                        name: 'supplier_id'
                    },
                    {
                        data: 'gl_account.name',
                        name: 'gl_id'
                    },
                    {
                        data: 'bill_no',
                        name: 'bill_no'
                    },
                    {
                        data: 'reference',
                        name: 'reference'
                    },
                    {
                        data: 'total_qty',
                        name: 'total_qty'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount',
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

                    var total = api
                        .column(6)
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    var pageTotal = api
                        .column(6, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $(api.column(6).footer()).html(
                        `Page Total: ${pageTotal.toFixed(2)}<br>Total: ${total.toFixed(2)}`
                    );
                }
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });
    </script>
@endsection
