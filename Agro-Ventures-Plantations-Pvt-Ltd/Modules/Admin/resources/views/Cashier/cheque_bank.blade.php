@extends('layouts.master')
@section('title')
Cheques Bank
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
Cheques Bank
@endslot
@endcomponent
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Cheques</h4>

            </div>
            <div class="card-body">
                <form id="submitForm" method="POST" action="{{ route('cashier.Cheques_bank.store') }}">
                    @csrf
                    <div class="row mb-4">
                        <div class="col-md-4">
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Bank Account No : <span class="text-danger">*</span></label>
                                <select class="form-control js-select2" data-live-search="true" name="bank_account_id" id="bank_account_id">
                                    <option value="">choose</option>
                                </select>
                            </div>
                        </div>

                    </div>
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col"></th>
                                <th scope="col">Branch</th>
                                <th scope="col">Module</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">Receipt No</th>
                                <th scope="col">Bank</th>
                                <th scope="col">Cheque No</th>
                                <th scope="col">Cheque Date</th>
                                <th scope="col">Amount</th>
                            </tr>
                        </thead>
                    </table>
                    <div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque In Hand <span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="cheque_in_hand" id="cheque_in_hand" value="{{ $todayTotal }}" readonly>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque Banked <span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="cheque_bank" id="cheque_bank" value="0.00" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Banked Time<span class="text-danger">*</span> :</label>
                                    <input type="datetime-local" class="form-control" name="banked_time" id="banked_time">
                                </div>
                            </div>
                            <!-- Add a textbox to display the total -->
                            @can('admin-cashier-cheques_bank-create')
                            <div class="col-md-3">
                                <div class="form-group" style="margin-top:40px;">
                                    <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                                    <div class="spinner-border text-primary" role="status" style="display: none"></div>
                                </div>
                            </div>
                            @endcan
                        </div>
                    </div>

                </form>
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
                    }
                    , {
                        data: 'check_box'
                        , name: 'check_box'
                    }, {

                        data: 'branch.name'
                        , name: 'branch.name'

                    }
                    , {

                        data: 'module'
                        , name: 'module'
                    }
                    , {
                        data: 'facility_code'
                        , name: 'facility_code'
                    }
                    , {
                        data: 'receipt_no'
                        , name: 'receipt_no'
                    }
                    , {
                        data: 'bank.bank_name'
                        , name: 'bank.bank_name'
                    }
                    , {
                        data: 'cheque_no'
                        , name: 'cheque_no'
                    }
                    , {
                        data: 'cheque_date'
                        , name: 'cheque_date'
                    }, {
                        data: 'amount'
                        , name: 'amount'

                    }
                , ],

            });
        });

        $(document).ready(function() {
            function updateChequeTotal() {
                let total = 0;
                $('input[name="selected_cheque[]"]:checked').each(function() {
                    let chequeAmount = parseFloat($('#cheque_amount' + $(this).val()).val());
                    total += chequeAmount; // Add the amount to the total
                });
                $('#cheque_bank').val(total.toFixed(2));
            }
            $(document).on('change', '.checkAll', function() {
                updateChequeTotal();
            });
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
