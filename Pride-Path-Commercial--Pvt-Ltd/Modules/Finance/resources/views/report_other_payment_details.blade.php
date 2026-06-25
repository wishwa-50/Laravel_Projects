@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.otherpaymentdetails')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.otherpaymentdetails')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.otherpaymentdetails')</h4>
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
                                    <label for="-name">Banks</label>
                                    <select name="bank_id" id="bank_id" class="form-control js-select2">
                                        <option value="">ALL Bank</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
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
                                        <th scope="col">Voucher No</th>
                                        <th scope="col">Bank</th>
                                        <th scope="col">GL Account</th>
                                        <th scope="col">Reference</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Approved/Reject By</th>
                                        <th scope="col">Approved/Reject At</th>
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
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location =
                                "{{ route('finance.report_other_payment_details.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_other_payment_details.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.bank_id = $('#bank_id').val();
                        d.gl_id = $('#gl_id').val();
                    }
                },
                columns: [
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'voucher_no',
                        name: 'voucher_no'
                    },
                    {
                        data: 'bank',
                        name: 'bank'
                    },
                    {
                        data: 'gl_account',
                        name: 'gl_account'
                    },
                    {
                        data: 'ref_no',
                        name: 'ref_no'
                    },
                    {
                        data: 'reference',
                        name: 'reference'
                    },
                    {
                        data: 'amount',
                        name: 'amount',
                        class: 'text-right'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by'
                    },
                    {
                        data: 'approved_date',
                        name: 'approved_date'
                    },
                ],

            });
            $("#search").on("click", function() {
                table.draw();
            });
        });
    </script>
@endsection
