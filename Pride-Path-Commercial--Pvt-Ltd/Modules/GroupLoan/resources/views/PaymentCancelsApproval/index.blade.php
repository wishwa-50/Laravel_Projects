@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }

    .search {
        position: relative;
        top: 38px !important;
    }

</style>
{{-- yajra dataTables --}}
@section('title')
Payment Cancel
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('li_2')
Approvals
@endslot
@slot('title')
Payment Cancel
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade" data-bs-backdrop="static" id="paymentCancelModal" tabindex="-1" aria-labelledby="paymentCancelLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentCancelLabel">Payment Cancel Approval</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('group_loan.loan_payment_cancel_approved') }}">
                    @csrf
                    <input type="hidden" name="payment_cancel_id" id="payment_cancel_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-12 form-group mt-2">
                                <label for="inputState" class="form-label">Cashier<span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" name="cashier_id" id="cashier_id">
                                </select>
                            </div>
                            <div class="col-md-12 form-group mt-2">
                                <label for="inputState" class="form-label">User<span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" name="user_id" id="user_id">
                                </select>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label"> Cash in Hand : <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cash_in_hand" name="cash_in_hand" placeholder="cash_in_hand" readonly>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                <textarea class="form-control" id="approved_user_remark" name="approved_user_remark"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-cancel" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                <div class="spinner-border text-primary" role="status" style="display: none"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" data-bs-backdrop="static" id="paymentRejectModal" tabindex="-1" aria-labelledby="paymentRejectModal" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentRejectModal">Payment Cancel Approval Reject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormReject" method="POST" action="{{ route('group_loan.loan_payment_cancel_reject') }}">
                    @csrf
                    <input type="hidden" name="payment_cancel_reject_id" id="payment_cancel_reject_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                <textarea class="form-control" id="reject_user_remark" name="reject_user_remark"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-cancel" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
                <div class="spinner-border text-primary" role="status" style="display: none"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Payment Cancel</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">Id</th>
                            <th style="text-transform: capitalize">Facility Code</th>
                            <th style="text-transform: capitalize">Customer Code</th>
                            <th style="text-transform: capitalize">Customer Name</th>
                            <th style="text-transform: capitalize">Recipt No</th>
                            <th style="text-transform: capitalize">Status</th>
                            <th style="text-transform: capitalize">Amount</th>
                            <th style="text-transform: capitalize">Request User</th>
                            <th style="text-transform: capitalize">Request User Remark</th>
                            <th style="text-transform: capitalize">Action</th>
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
            dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , processing: true
            , serverSide: true
            , ajax: "{{ route('group_loan.loan_payment_cancel_approval') }}"
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'facility.facility_code'
                    , name: 'facility.facility_code'
                }
                , {
                    data: 'facility.customer.code'
                    , name: 'facility.customer.code'
                }
                , {
                    data: 'facility.customer.name_with_initial'
                    , name: 'facility.customer.name_with_initial'
                }
                , {
                    data: 'payment.recipt_no'
                    , name: 'payment.recipt_no'
                }
                , {
                    data: 'status'
                    , name: 'status'
                }
                , {
                    data: 'payment.paid_amount'
                    , name: 'payment.paid_amount'
                }
                , {
                    data: 'request_user.name'
                    , name: 'request_user.name'
                }
                , {
                    data: 'request_user_remark'
                    , name: 'request_user_remark'

                }
                , {
                    data: 'action'
                    , name: 'reason'
                }
            ],

        });
    });
    $(document).on('click', '.btn-approve', function() {
        try {
            var data = $(this).data('id');
            $('#payment_cancel_id').val(data.id);
            $('.js-select2').select2();
            let id = data.branch_id;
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
        } catch (error) {
            console.error('Error parsing JSON:', error);
        }
    });
    $(document).on('click', '.btn-reject', function() {
        try {
            var data = $(this).data('id');
            $('#payment_cancel_reject_id').val(data);
        } catch (error) {
            console.error('Error parsing JSON:', error);
        }
    });

    $(document).on('change', '#cashier_id', function(e) {

        let id = $(this).val();
        $('#user_id').empty();
        $('#cash_in_hand').empty();
        $.ajax({
            url: '/admin/common/cashier/getCashierActiveUsers/' + id
            , method: 'get'
            , dataType: 'json'
            , success: function(result) {
                console.log(result.users);
                $("#user_id ").append($("<option />").text("@lang('translation.choose')"));
                $.each(result.users, function(key, val) {
                    $("#user_id").append($("<option />").val(val.user.id).text(val.user.name));
                });
            }
            , error: function(result) {
                let message = result.responseJSON.message;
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

    $("#user_id").on("change", function() {
        let data = 'get_cash_in_hand'
        const today = new Date().toISOString().split('T')[0];
        $.ajax({
            url: '/admin/get_all_collection_data'
            , method: 'get'
            , data: {
                cash_in_hand: data
                , date: today
                , user_id: $(this).val()
            , }
            , dataType: 'json'
            , success: function(res) {
                $('#cash_in_hand').val(res);
            }
            , error: function(result) {
                let message = result.responseJSON.message;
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
                    location.reload();
                });
            }
        });

    });

</script>
@endsection
