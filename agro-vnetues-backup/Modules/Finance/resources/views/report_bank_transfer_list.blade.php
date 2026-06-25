@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.banktransferlist')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.banktransferlist')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.banktransferlist')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">From Bank</label>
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
                                    <label for="-name">To Bank</label>
                                    <select name="to_bank" id="to_bank" class="form-control js-select2">
                                        <option value="">ALL To Bank</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Bank Branch</label>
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
                                        <th scope="col">Id</th>
                                        <th scope="col">From Bank</th>
                                        <th scope="col">To Bank</th>
                                        <th scope="col">Bank Branch</th>
                                        <th scope="col">Amount </th>
                                        <th scope="col">Description </th>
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
            drawTable();
        });

        $("#search").on("click", function() {
            drawTable();
        });

        function drawTable() {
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
                var table = $('.data-table').DataTable({
                    dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print',
                        {
                            text: 'All CSV',
                            action: function(e, dt, node, config) {
                                var formFilters = $('#filterForm').serialize();

                                window.location =
                                    "{{ route('finance.report_bank_transfer_list.exportCsvAll') }}?" +
                                    formFilters;
                            }
                        }
                    ],
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('finance.report_bank_transfer_list.index') }}",
                        data: function(d) {
                            d.from_bank = $('#from_bank').val();
                            d.to_bank = $('#to_bank').val();
                            d.bank_branch = $('#bank_branch').val();
                            d.date_from = $('#date_from').val();
                            d.date_to = $('#date_to').val();
                        }
                    },
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'from_bank.bank_name',
                            name: 'from_bank_id'
                        },
                        {
                            data: 'to_bank.bank_name',
                            name: 'to_bank_id'
                        },
                        {
                            data: 'bank_branch.bank_branch_name',
                            name: 'bank_branch_id'
                        },
                        {
                            data: 'amount',
                            name: 'amount',
                            class: 'text-right'
                        },
                        {
                            data: 'description',
                            name: 'description'
                        },
                    ],

                });
            }
        }
    </script>
@endsection
