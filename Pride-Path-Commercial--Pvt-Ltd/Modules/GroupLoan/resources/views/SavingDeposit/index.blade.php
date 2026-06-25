@extends('layouts.master')
@section('title')
Saving Deposit
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('li_2')
Csshier
@endslot
@slot('title')
Savings Deposit
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Deposit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('group_loan.saving_account.saving_deposit.store') }}">
                    @csrf
                    <div class="row">
                        <div class="form-group mb-3 col-md-6">
                            <label for="account_id" class="col-form-label text-md-end">Account Number<span class="text-danger">*</span></label>
                            <select class="form-control js-select2 account_id" id="account_id" name="account_id">
                                <option value="">--Select One--</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nic" class="col-form-label">Customer NIC<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="nic" id="nic" readonly>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="full_name" class="col-form-label">Customer Name<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="full_name" id="full_name" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="current_balance" class="col-form-label">Current Blance<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="current_balance" id="current_balance" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="deposit_amount" class="col-form-label">Deposit Amount<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="deposit_amount" id="deposit_amount">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
                        <div class="spinner-border text-primary" role="status" style="display: none"></div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1"> Saving Deposit</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('cashier-micro_loan-saving_deposit-create')
                <div class="hstack gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Deposit
                    </button>
                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Account No</th>
                            <th style="text-transform: capitalize">Customer Name</th>
                            <th style="text-transform: capitalize">NIC</th>
                            <th style="text-transform: capitalize">Type</th>
                            <th style="text-transform: capitalize">Description</th>
                            <th style="text-transform: capitalize">Date Time</th>
                            <th style="text-transform: capitalize">Created By</th>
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
            , ajax: "{{ route('group_loan.saving_account.saving_deposit.index') }}"
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'account.account_number'
                    , name: 'account.account_number'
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
                },
                {
                    data: 'date'
                    , name: 'date'
                }
                ,
                {
                    data: 'created_by'
                    , name: 'created_by'
                }
                , {
                    data: 'amount'
                    , name: 'amount'
                }
            , ]
        , });
    });

    $(document).ready(function() {
        $.ajax({
            url: '{{ route('group_loan.saving_account.getAccounts') }}'
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                var accounts = $('#account_id');
                accounts.empty();
                accounts.append('<option value="">--Select One--</option>');

                $.each(data, function(index, item) {
                    accounts.append('<option value="' + item.id + '">'+item.account_number+ ' (' + item.customer.nic + ')'+'</option>');
                });
                accounts.trigger('change');
            }
            , error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });

    });
    $(document).on('change', '.account_id', function() {
        const account_id = $(this).val();
        $.ajax({
            url: '/group_loan/saving_account/getAccountById/' + account_id
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                $('#nic').val(data.customer.nic);
                $('#full_name').val(data.customer.full_name);
                $('#current_balance').val(parseFloat(data.current_balance).toFixed(2));
            }
            , error: function(xhr, status, error) {
                console.log(error);
            }
        });

    });

</script>
@endsection
