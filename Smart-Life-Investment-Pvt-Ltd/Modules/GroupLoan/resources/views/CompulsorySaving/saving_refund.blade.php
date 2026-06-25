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
Compulsory Saving Refund
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Cashier
@endslot
@slot('li_2')
Micro Loan
@endslot
@slot('title')
Compulsory Saving Refund
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyingcontentModalLabel">Add New Refund Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('group_loan.facility_refund_transaction_store') }}">

                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer<span class="text-danger">*</span> :</label>
                                <select name="nic" id="nic" class="form-control js-select2">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer Full Name <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="name" id="name" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Saving Balance<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="saving_balance" id="saving_balance" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Refund Amount <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="refund_amount" id="refund_amount">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Payment Type<span class="text-danger">*</span> :</label>
                                <select name="payment_type" id="payment_type" class="form-control js-select2">
                                    <option value=""></option>
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="cheque">Cheque</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                <textarea class="form-control" id="request_comment" name="request_comment"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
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
                <h4 class="card-title mb-0 flex-grow-1">Compulsory Saving Refund</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('cashier-micro_loan-compulsory_saving_recovery-create')

                <div class="hstack gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Refund Request</button>

                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Customer NIC</th>
                            <th style="text-transform: capitalize">Customer Code</th>
                            <th style="text-transform: capitalize">Customer Name</th>
                            <th style="text-transform: capitalize">Status</th>
                            <th style="text-transform: capitalize">Amount</th>
                            <th style="text-transform: capitalize">Request User</th>
                            <th style="text-transform: capitalize">Request Date</th>
                            <th style="text-transform: capitalize">Approved User</th>
                            <th style="text-transform: capitalize">Approved Date</th>
                            <th style="text-transform: capitalize">Approved Comment</th>
                            <th style="text-transform: capitalize">Reject User</th>
                            <th style="text-transform: capitalize">Reject Date</th>
                            <th style="text-transform: capitalize">Reject Comment</th>
                            {{-- <th style="text-transform: capitalize">Action</th> --}}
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
    var table = $('.data-table').DataTable({
        dom: '<"top"lBf>rt<"bottom"ip><"clear">'
        , buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
        , processing: true
        , serverSide: true
        , ajax: "{{ route('group_loan.facility_refund_transactions') }}"
        , columns: [{
                data: 'id'
                , name: 'id'
            }, {
                data: 'customer.nic'
                , name: 'customer.nic'
            }, {
                data: 'customer.code'
                , name: 'customer.code'
            }, {
                data: 'customer.name_with_initial'
                , name: 'customer.name_with_initial'
            }, {
                data: 'status'
                , name: 'status'
            }
            , {
                data: 'refund_amount'
                , name: 'refund_amount'
            }
            , {
                data: 'created_by.name'
                , name: 'created_by.name'
            }
            , {
                data: 'request_date'
                , name: 'request_date'
            }, {

                data: 'approved_user_name'
                , name: 'approved_user_name'
            }, {
                data: 'approved_date'
                , name: 'approved_date'
            }
            , {
                data: 'approved_comment'
                , name: 'approved_comment'
            }
            , {
                data: 'reject_user_name'
                , name: 'reject_user_name'
            }, {
                data: 'reject_date'
                , name: 'reject_date'
            }

            , {
                data: 'reject_comment'
                , name: 'reject_comment'
            }

        ]
    , });

    $('#nic').change(function(e) {
        let nic = $(this).val();
        $.ajax({
            url: '/group_loan/reports/cus_details_by_nic'
            , type: 'get'
            , data: {
                nic: nic
            }
            , dataType: 'json'
            , success: function(response) {
                $('#saving_balance').val(response.saving_balance);
                $('#name').val(response.customer_name);
            }
            , error: function(xhr, status, error) {
               if(xhr.status === 500){
                var errorMessage = xhr.responseJSON
               .message; // Assuming the server sends an error message in the response
               Swal.fire({
               html: '<div class="mt-3">' +
                   '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                            ' trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                       '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                           errorMessage + ' !</h4>' + '</div>' + '</div>',
               showCancelButton: true,
               showConfirmButton: false,
               cancelButtonClass: 'btn btn-primary',
               cancelButtonText: 'Dismiss',
               buttonsStyling: false,
               showCloseButton: true
               }).then(() => {

               });

               }

            }

        });
    });
    $('#refund_amount').keyup(function(e) {
        let refund_amount = parseFloat($(this).val()) || 0;
        let saving_balance = parseFloat($('#saving_balance').val()) || 0;
        if (refund_amount > saving_balance) {
            $('#refund_amount').val('');
        }
    });

    $(document).ready(function() {
        $.ajax({
            url: '/group_loan/facility_saving_refund/customers'
            , type: 'get'
            , dataType: 'json'
            , success: function(response) {
                console.log(response.status);
                var nic = $('#nic');
                nic.empty();
                nic.append('<option value="">--Select One--</option>');
                $.each(response, function(index, option) {
                    nic.append('<option value="' + option.nic + '">' + option.name_with_initial + ' - ' + option.nic +
                        '</option>');
                });
            }
            , error: function(xhr, status, error) {

            }

        });

    });

</script>
@endsection
