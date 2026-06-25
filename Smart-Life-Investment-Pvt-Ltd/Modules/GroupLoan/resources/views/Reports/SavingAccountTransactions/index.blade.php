@extends('layouts.master')
@section('title')
Saving Account Transactions
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('li_2')
Reports
@endslot
@slot('title')
Account Transactions
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1"> Saving Accounts Transactions</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search_branch_id">Branch</label>
                                <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                    <option value="">Choose Branch</option>
                                    <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="Account No">Account No</label>
                                <input type="text" class="form-control" id="account_number_search" placeholder="Account No">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="nic_code_search">Customer NIC</label>
                                <input type="text" class="form-control" id="nic_code_search" name="nic" placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="to">Date Range</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo" id="to" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="col-md-1 mt-4 mb-3">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
                    </div>
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th style="text-transform: capitalize">#</th>
                                <th style="text-transform: capitalize">Account No</th>
                                <th style="text-transform: capitalize">Transaction No</th>
                                <th style="text-transform: capitalize">Customer Name</th>
                                <th style="text-transform: capitalize">NIC</th>
                                <th style="text-transform: capitalize">Type</th>
                                <th style="text-transform: capitalize">Description</th>
                                <th style="text-transform: capitalize">Date Time</th>
                                <th style="text-transform: capitalize">Amount</th>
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
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true
                , serverSide: true
                , dom: '<"top"lBf>rt<"bottom"ip><"clear">'
                , buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
                , autoWidth: false
                , ajax: {
                    url: "{{ route('group_loan.saving_account_transactions_report') }}"
                    , data: function(d) {
                        d.branch_id = $('#search_branch_id').val();
                        d.account_number = $('#account_number_search').val();
                        d.nic = $('#nic_code_search').val();
                        d.to = $('#to').val();
                    }
                }
                , drawCallback: function() {
                    $('.spinner-border').hide();
                    $('#search').show();
                }
                , columns: [{
                        data: 'id'
                        , name: 'id'
                    }
                    , {
                        data: 'account.account_number'
                        , name: 'account.account_number'
                    }
                    , {
                        data: 'transaction_code'
                        , name: 'transaction_code'
                    }
                    , {
                        data: 'account.customer.full_name'
                        , name: 'account.customer.full_name'
                    }
                    , {
                        data: 'account.customer.nic'
                        , name: 'account.customer.nic'
                    }
                    , {
                        data: 'type'
                        , name: 'type'
                    }
                    , {
                        data: 'description'
                        , name: 'description'
                    }
                    , {
                        data: 'date'
                        , name: 'date'
                    }
                    , {
                        data: 'amount'
                        , name: 'amount'
                    }
                , ]
            });
            $("#search").on("click", function() {
                $('.spinner-border').show();
                $('#search').hide();
                table.draw();
            });
        });

    </script>

    @endsection
