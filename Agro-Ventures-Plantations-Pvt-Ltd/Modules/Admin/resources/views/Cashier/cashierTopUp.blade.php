@extends('layouts.master')
@section('title')
Cashier Top Up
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
Cashier Top Up
@endslot
@endcomponent
<style>
    .custom-table td {
        /* padding: 4px; */
        /* Decrease padding between cells */
    }

    .custom-row {
        /* height: 40px; */
        /* Adjust the height as needed */
    }

    .custom-table input {
        text-align: right;
    }

    .custom-table td.amount {
        text-align: right;
    }

</style>

<!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModal" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyingcontentModal">Cashier Top Up</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="submitForm" method="POST" action="{{ route('admin.cashier.transaction_store') }}">
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="-name" class="col-form-label">Branch Name :<span class="text-danger">*</span></label>
                                <select class="form-control js-select2" name="branch_id" id="branch_id" readonly="true">
                                    <option value=""></option>
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 form-group mt-2">
                            <label for="inputState" class="form-label">Cashier<span class="text-danger"> *</span></label>
                            <select class="form-control js-select2" name="cashier_id" id="cashier_id">
                            </select>
                        </div>
                        <div class="col-md-6 form-group mt-2">
                            <label for="inputState" class="form-label">User<span class="text-danger"> *</span></label>
                            <select class="form-control js-select2" name="user_id" id="user_id">
                            </select>
                        </div>
                        <div class="col-md-6 form-group mt-2">
                            <label for="inputState" class="form-label">Account :<span class="text-danger"> *</span></label>
                            <select class="form-control js-select2" name="account_id" id="account_id">
                                <option value=" "></option>
                                @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->account_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Amount : <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="amount" name="amount" placeholder="Amount" >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Date <span class="text-danger">*</span>
                                    :</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="date" id="date" placeholder="Date" required data-min-date="{{ now() }}" data-max-date="{{ now() }}">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer" style="margin-right: 20px;">

                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                    <div class="spinner-border text-primary" role="status" style="display: none"></div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--end row-->
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Cashier Top Up</h4>
            </div><!-- end card header -->
            <div class="card-body">
                {{-- @can('admin-finance-bank-create') --}}
                <div class="hstack gap-2 mb-4 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" id="addButton" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Cashier Top Up</button>
                </div>
                {{-- @endcan --}}
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Branch Name</th>
                            <th scope="col">Cashier Name</th>
                            <th scope="col">Cashier User</th>
                            <th scope="col">Account Name</th>
                            <th scope="col">Date</th>
                            <th>Description</th>
                            <th scope="col">Amount</th>
                        </tr>
                    </thead>
                </table>

            </div>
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
            , ajax: "{{ route('admin.cashier.top-up') }}"
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }, {
                    data: 'branch.name'
                    , name: 'branch.name'
                }
                , {
                    data: 'cashier'
                    , name: 'cashier'
                }, {
                    data: 'user.name'
                    , name: 'user.name'
                }, {
                    data: 'account.account_name'
                    , name: 'account.account_name'
                }
                , {
                    data: 'date'
                    , name: 'date'
                }, {
                    data: 'description'
                    , name: 'description'
                }, {
                    data: 'amount'
                    , name: 'amount'
                    , defaultContent: '-'
                }
            , ],

        });
    });

    $(document).on('change', '#branch_id', function(e) {
        let id = $(this).val();
        $('#cashier_id').empty();
        $('#user_id').empty();
        $.ajax({
            url: '/admin/common/cashier/getCashierByBranch/' + id
            , method: 'get'
            , dataType: 'json'
            , success: function(result) {
                $("#cashier_id ").append($("<option />").text("@lang('translation.choose')"));
                $.each(result.cashiers, function(key, val) {
                    $("#cashier_id").append($("<option />").val(val.id).text(val.name + ' (' + val.code + ')'));
                });
            }
            , error: function(result) {
                console.log('error', result);
            }
        });
    });
    $(document).on('change', '#cashier_id', function(e) {
        let id = $(this).val();
         $('#user_id').empty();
        $.ajax({
            url: '/admin/common/cashier/getCashierActiveUsers/' + id
            , method: 'get'
            , dataType: 'json'
            , success: function(result) {
                console.log(result.users);
                $("#user_id ").append($("<option />").text("@lang('translation.choose')"));
                $.each(result.users, function(key, val) {
                    $("#user_id").append($("<option />").val(val.user.id).text(val.user.name ));
                });
            }
            , error: function(result) {
                let message =result.responseJSON.message;
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' +
                        '<div class="mt-4 pt-2 fs-15">' +
                        '<p class="text-muted mx-4 mb-0">' + message + '</p>' +
                        '</div>' + '</div>'
                    , showCancelButton: true
                    , showConfirmButton: false
                    , cancelButtonClass: 'btn btn-primary w-xs mb-1'
                    , cancelButtonText: 'Dismiss'
                    , buttonsStyling: false
                    , showCloseButton: true
                }).then(() => {

                });
            }
        });

    });

</script>
@endsection
