@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.bankaccountlist')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.bankaccountlist')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.bankaccountlist')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="bank" id="bank" class="form-control">
                                        <option value="">ALL Bank</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="bank_branch" id="bank_branch" class="form-control">
                                        <option value="">ALL Bank Branch</option>
                                        @foreach ($bank_branches as $key => $bank_branch)
                                            <option value="{{ $bank_branch->id }}">{{ $bank_branch->bank_branch_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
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
                                        <th scope="col">Bank Name</th>
                                        <th scope="col">Bank Branch Name</th>
                                        <th scope="col">Account Type</th>
                                        <th scope="col">Withdraw Limit</th>
                                        <th scope="col">Account Name</th>
                                        <th scope="col">Account No</th>
                                        {{-- <th scope="col">Visible Product</th> --}}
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
                                "{{ route('finance.report_bank_account_list.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_bank_account_list.index') }}",
                    data: function(d) {
                        d.bank = $('#bank').val();
                        d.bank_branch = $('#bank_branch').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'bank.bank_name',
                        name: 'bank'
                    },
                    {
                        data: 'bankBranch',
                        name: 'bankBranch'
                    },
                    {
                        data: 'account_type',
                        name: 'account_type'
                    },
                    {
                        data: 'withdraw_limit',
                        name: 'withdraw_limit'
                    },
                    {
                        data: 'account_name',
                        name: 'account_name'
                    },
                    {
                        data: 'account_no',
                        name: 'account_no'
                    },
                    // {
                    //     data: 'visible_product',
                    //     name: 'visible_product'
                    // },
                ],

            });
            $("#search").on("click", function() {
                table.draw();
            });
        });
    </script>
@endsection
