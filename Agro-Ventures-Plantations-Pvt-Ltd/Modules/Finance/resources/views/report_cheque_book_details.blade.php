@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.chequebookdetails')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.chequebookdetails')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.chequebookdetails')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">

                                    <select name="from_bank" id="from_bank" class="form-control js-select2">
                                        <option value="">ALL From Bank</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">

                                    <select name="bank_branch" id="bank_branch" class="form-control js-select2">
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
                                        <th scope="col">Bank</th>
                                        <th scope="col">Bank Branch</th>
                                        <th scope="col">Account No.</th>
                                        <th scope="col">Cheque No.</th>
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
                                "{{ route('finance.report_cheque_book_details.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_cheque_book_details.index') }}",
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
                        data: 'bank',
                        name: 'bank'
                    },
                    {
                        data: 'bank_branch',
                        name: 'bank_branch'
                    },
                    {
                        data: 'account_no',
                        name: 'account_no'
                    },
                    {
                        data: 'cheque_no',
                        name: 'cheque_no'
                    },
                ],

            });
            $("#search").on("click", function() {
                table.draw();
            });
        });
    </script>
@endsection
