@extends('layouts.master')
@section('title')
Cash Bank
@endsection
@section('css')
<link href="{{ URL::asset('build/libs/aos/aos.css') }}" rel="stylesheet">
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
@lang('translation.admin')
@endslot
@slot('li_2')
Common
@endslot
@slot('title')
Cash Bank
@endslot
@endcomponent


<!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyingcontentModalLabel">Cash Bank</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="submitForm" method="POST" action="{{ route('cashier.cash_in_bank.store') }}">
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="-name" class="col-form-label">Branch Name :<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="branch" name="branch" value="{{ $branch }}" placeholder="Branch Name" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="-name" class="col-form-label">Cashier :<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="" name="cashier_name" value="{{ $cashier->cashier->name.' | '.$cashier->cashier->code}}" placeholder="Branch Name" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="-name" class="col-form-label">User Name :<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="branch" name="user_name" value="{{ $user_name }}" placeholder="Branch Name" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Date <span class="text-danger">*</span> :</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="date" id="date" placeholder="Date" required data-min-date="{{now()}}" data-max-date="{{ now() }}">

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label"> Cash in Hand : <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cash_in_hand" name="cash_in_hand" placeholder="cash_in_hand" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Cash Banked : <span class="text-danger">*</span></label>

                                <input type="text" class="form-control" id="cash_banked" name="cash_banked" placeholder="cash_in_hand">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Bank : <span class="text-danger">*</span></label>
                                <select class="form-control js-select2" data-live-search="true" name="bank_id" id="bankId">
                                    <option value="">choose</option>
                                    @foreach ($banks as $key => $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Bank Account No : <span class="text-danger">*</span></label>
                                <select class="form-control js-select2" data-live-search="true" name="bank_account_id" id="bank_account_id">
                                    <option value="">choose</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                    <div class="spinner-border text-primary" role="status" style="display: none"></div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Bank</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('admin-cashier-cash_in_bank-create')
                <div class="hstack gap-2 mb-4 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" id="addButton" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Cash Bank
                    </button>
                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Branch Name</th>
                            <th scope="col">Cashier</th>
                            <th scope="col">User Name</th>
                            <th scope="col">Cash In Hand</th>
                            <th scope="col">Cash Banked</th>
                            <th scope="col">Date Time</th>
                            <th scope="col">Bank Name</th>
                            <th scope="col">Account No</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>
    </div>

    @endsection
    @section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip> <"clear" > '
                , buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
                , processing: true
                , serverSide: true
                , ajax: ""
                , columns: [{
                        data: 'id'
                        , name: 'id'
                    }, {
                        data: 'branch.name'
                        , name: 'branch.name'
                    }
                    , {
                        data: 'cashier.name'
                        , name: 'cashier.name'
                    }
                    , {
                        data: 'cashier.name'
                        , name: 'cashier.name'
                    }
                    , {
                        data: 'cash_in_hand'
                        , name: 'cash_in_hand'
                    }, {
                        data: 'cash_banked'
                        , name: 'cash_banked'
                    }
                    , {
                        data: 'date'
                        , name: 'date'
                    }, {
                        data: 'bank.bank_name'
                        , name: 'bank.bank_name'

                    }
                    , {
                        data: 'bank_account.account_no'
                        , name: 'bank_account.account_no'
                    }
                , ],

            });
        });



        $("#date").on("change", function() {
            let data = 'get_cash_in_hand'
            let date = $('#date').val();
            $.ajax({
                url: '/admin/get_all_collection_data'
                , method: 'get'
                , data: {
                    cash_in_hand: data
                    , date: date
                , }
                , dataType: 'json'
                , success: function(res) {
                    $('#cash_in_hand').val(res);
                }
                , error: function(res) {
                    console.log('error');
                    console.log(res);
                }
            });

        });

        $("#cash_banked").on("change", function() {
            let cash_in_hand = parseFloat($('#cash_in_hand').val());
            let cash_banked = parseFloat($('#cash_banked').val());
            if (cash_in_hand < cash_banked) {
                $('#cash_banked').val("");
                if (cash_banked == 0) {
                    $('#cash_banked').val("");
                }
            }
        });

        $('#bankId').on('change', function(e) {
            var id = $(this).val();
            $.ajax({
                type: 'GET'
                , url: "{{ route('businessLoan.bank_details') }}"
                , data: {
                    id: id
                }
                , success: function(data) {
                    var select = $('#bank_account_id');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');

                    $.each(data, function(index, option) {
                        var bankBranchName = option.bank_branch ? option.bank_branch.bank_branch_name : "";
                        select.append('<option value="' + option.id + '">' + option.account_no + ' - ' + bankBranchName + '</option>');
                    });

                    select.selectpicker('refresh');
                }
                , error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

    </script>
    @endsection
