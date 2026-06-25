@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Facility Cancellation
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Facility
        @endslot
        @slot('li_2')
            Approvals
        @endslot
        @slot('title')
            Facility Cancellation
        @endslot
    @endcomponent

    <div class="modal fade" data-bs-backdrop="static" id="rejectModel" tabindex="-1" aria-labelledby="exampleModalgridLabel"
        aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Facility Cancel Reject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormReject" action="{{ route('group_loan.facility_cancel_reject') }}">
                        @csrf
                        <input type="hidden" name="record_id" id="reject_record_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="request_user_remark" placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="approvedModel" tabindex="-1"
        aria-labelledby="exampleModalgridLabel" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approvedModel">Facility Cancel Approved</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormApproved" action="{{ route('group_loan.facility_cancel_approved') }}">
                        @csrf
                        <input type="hidden" name="record_id" id="approved_record_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="request_user_remark" name="request_user_remark" placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="submitFormBtnApproved">Save</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Loan Cancellation</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="text-transform: capitalize">customer code</th>
                                <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                <th scope="col" style="text-transform: capitalize">FDO</th>
                                <th scope="col" style="text-transform: capitalize">inspection date</th>
                                <th scope="col" style="text-transform: capitalize">facility amount</th>
                                <th scope="col" style="text-transform: capitalize">interest rate (%)</th>
                                <th scope="col" style="text-transform: capitalize">repayment type</th>
                                <th scope="col" style="text-transform: capitalize">period</th>
                                <th scope="col" style="text-transform: capitalize">installment</th>
                                <th scope="col" style="text-transform: capitalize">Request User</th>
                                <th scope="col" style="text-transform: capitalize">Request Remark</th>
                                <th scope="col" style="text-transform: capitalize">Approved/Reject User</th>
                                <th scope="col" style="text-transform: capitalize">Approved /Reject Remark</th>
                                <th scope="col" style="text-transform: capitalize">Status</th>
                                <th scope="col" style="text-transform: capitalize">Attachment</th>
                                <th scope="col">Action</th>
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
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('group_loan.facility_cancel.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code'
                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    },
                    {
                        data: 'fdo',
                        name: 'fdo'
                    },
                    {
                        data: 'facility.inspection_date',
                        name: 'facility.inspection_date'
                    },
                    {
                        data: 'facility.facility_amount',
                        name: 'facility.facility_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'facility.interest_rate',
                        name: 'facility.interest_rate'
                    },
                    {
                        data: 'facility.repayment_type',
                        name: 'facility.repayment_type'
                    },
                    {
                        data: 'facility.period',
                        name: 'facility.period'
                    },
                    {
                        data: 'facility.installment',
                        name: 'facility.installment',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'request_user.name',
                        name: 'request_user.name'
                    },
                    {
                        data: 'request_user_remark',
                        name: 'request_user_remark'
                    },
                    {
                        data: 'approved_user',
                        name: 'approved_user'
                    },
                    {
                        data: 'approved_user_remark',
                        name: 'approved_user_remark'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'attachment',
                        name: 'attachment'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],

            });
        });

        $(document).on('click', '.btnReject', function() {
            try {
                var id = $(this).data('id');
                $('#reject_record_id').val(id);
                $('#rejectModel').modal('show');
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('click', '.btnApprove', function() {
            try {
                var id = $(this).data('id');
                $('#approved_record_id').val(id);
                $('#approvedModel').modal('show');
            } catch (error) {
                console.error('Error:', error);
            }
        });

    </script>
@endsection
