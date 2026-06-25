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
Compulsory Saving Recovery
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
Compulsory Saving Recovery
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyingcontentModalLabel">Add New Recovery Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('group_loan.facility_recovery_transaction_store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">NIC <span class="text-danger">*</span>:</label>
                                <input type="text" class="form-control" name="nic" id="nic">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility<span class="text-danger">*</span> :</label>
                                <select name="facility_code" id="facility_code" class="form-control js-select2">
                                    <option value="">Search Or Choose</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer Name <span class="text-danger">*</span> :</label>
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
                                <label for="message-text" class="col-form-label">Recovery Amount <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="paid_amount" id="paid_amount">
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
                <h4 class="card-title mb-0 flex-grow-1">Compulsory Saving Recovery</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('cashier-micro_loan-compulsory_saving_recovery-create')

                <div class="hstack gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Recovery Request</button>
                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Facility Code</th>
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
        , ajax: "{{ route('group_loan.facility_recovery_transactions') }}"
        , columns: [{
                data: 'id'
                , name: 'id'
            }, {
                data: 'facility.facility_code'
                , name: 'facility.facility_code'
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
                data: 'amount_recovered'
                , name: 'amount_recovered'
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
        $('#facility_code').val();
        $.ajax({
            url: '/group_loan/reports/get_facility_codes'
            , type: 'get'
            , data: {
                nic: nic
            }
            , dataType: 'json'
            , success: function(response) {
                var facility_codes = $('#facility_code');
                facility_codes.empty();
                facility_codes.append(
                    '<option value="">--Select One--</option>');
                $.each(response, function(index, option) {
                    facility_codes.append('<option value="' + option + '">' + option +
                        '</option>');
                });
            }
            , error: function(xhr, status, error) {
                console.log(error);
            }

        });
    });

    $('#facility_code').change(function(e) {
        let facility_code = $(this).val();
        $.ajax({
            url: '/group_loan/reports/cus_details'
            , type: 'get'
            , data: {
                facility_code: facility_code
            }
            , dataType: 'json'
            , success: function(response) {
                $('#saving_balance').val(response.saving_balance);
                $('#name').val(response.customer_name);



            }
            , error: function(xhr, status, error) {
                console.log(error);
            }

        });
    });
    $('#paid_amount').keyup(function(e) {
        let paid_amount = $(this).val();
        let saving_balance = $('#saving_balance').val();
        if (paid_amount > saving_balance) {
            $('#paid_amount').val('');
        }

    });

</script>
@endsection
