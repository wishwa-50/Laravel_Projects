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
Collection Data Rejection Approval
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
Collection Data Rejection approval
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade" data-bs-backdrop="static" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentCancelLabel">Request Approval</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('group_loan.collection_data_rejection_request_approve') }}">
                    @csrf
                    <input type="hidden" name="record_id" id="approved_record_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                <textarea class="form-control" id="approved_comment" name="comment"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-cancel" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" data-bs-backdrop="static" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentRejectModal">Request Approval Reject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormReject" method="POST" action="{{ route('group_loan.collection_data_rejection_request_reject') }}">
                    @csrf
                    <input type="hidden" name="record_id" id="rejected_record_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                <textarea class="form-control" id="reject_comment" name="comment"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-cancel" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Collection Data Rejection approval</h4>

            </div><!-- end card header -->
            <div class="card-body">
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Facility Code</th>
                            <th style="text-transform: capitalize">Customer Code</th>
                            <th style="text-transform: capitalize">Customer Name</th>
                            <th style="text-transform: capitalize">Customer NIC</th>
                            <th style="text-transform: capitalize">FDO</th>
                            <th style="text-transform: capitalize">Created Date</th>
                            <th style="text-transform: capitalize">Request User</th>
                            <th style="text-transform: capitalize">Request Date</th>
                            <th style="text-transform: capitalize">Request Reason</th>
                            <th style="text-transform: capitalize">Amount</th>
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
    var table = $('.data-table').DataTable({
        dom: '<"top"lBf>rt<"bottom"ip><"clear">'
        , buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
        , processing: true
        , serverSide: true
        , ajax: "{{ route('group_loan.collection_data_rejection_request_list') }}"
        , columns: [{
                data: 'id'
                , name: 'id'
            }, {
                data: 'facility.facility_code'
                , name: 'facility.facility_code'

            }, {
                data: 'facility.customer.code'
                , name: 'facility.customer.code'
            }, {
                data: 'facility.customer.name_with_initial'
                , name: 'facility.customer.name_with_initial'
            }
            , {
                data: 'facility.customer.nic'
                , name: 'facility.customer.nic'
            }, {

                data: 'user.name'
                , name: 'user.name'
            }
            , {

                data: 'created_at'
                , name: 'created_at'
            }
            , {
                data: 'reject_request.name'
                , name: 'reject_request.name'
            }
            , {
                data: 'request_date'
                , name: 'request_date'
            }
            , {
                data: 'reject_request_reason'
                , name: 'reject_request_reason'
            },

            {
                data: 'amount'
                , name: 'amount'
            }

            , {

                data: 'action'
                , name: 'action'
            }

        ]
    , });

    $(document).on('click', '.btn-approve', function() {
        try {
            var data = $(this).data('id');
            $('#approved_record_id').val(data);
        } catch (error) {
            console.error('Error parsing JSON:', error);
        }
    });
    $(document).on('click', '.btn-reject', function() {
        try {
            var data = $(this).data('id');
            $('#rejected_record_id').val(data);
        } catch (error) {
            console.error('Error parsing JSON:', error);
        }
    });

</script>
@endsection
