@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.journalentrieslisting')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.journalentrieslisting')
        @endslot
    @endcomponent
    <!-- Varying modal content -->

    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.journalentrieslisting')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role') --}}

                    {{--                    @endcan --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Account Code</th>
                                <th scope="col">Account Name</th>
                                <th scope="col">Credit Amount</th>
                                <th scope="col">Debit Amount</th>
                                <th scope="col">Remarks</th>
                                <th scope="col">Approved By</th>
                                <th scope="col">Approved At</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.journal_entries_listing.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'gl_account.gl_code',
                        name: 'gl_id'
                    },
                    {
                        data: 'gl_account.name',
                        name: 'gl_id'
                    },
                    {
                        data: 'credit_amount',
                        name: 'credit_amount'
                    },
                    {
                        data: 'debit_amount',
                        name: 'debit_amount'
                    },
                    {
                        data: 'remarks',
                        name: 'remarks'
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by'
                    },
                    {
                        data: 'approved_at',
                        name: 'approved_at'
                    },
                ],

            });
        });
    </script>
@endsection
