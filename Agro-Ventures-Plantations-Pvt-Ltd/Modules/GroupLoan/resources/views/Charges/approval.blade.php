@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Facility Charges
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
            Facility Charges approvals
        @endslot
    @endcomponent


    <div class="modal fade" data-bs-backdrop="static" id="rejectModel" tabindex="-1" aria-labelledby="exampleModalgridLabel"
        aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Charges Cancel Reject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormReject" action="{{ route('group_loan.facility_charges_cancel_reject') }}">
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
                    <h5 class="modal-title" id="approvedModel">Charges Cancel Approved</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormApproved"
                        action="{{ route('group_loan.facility_charges_cancel_approved') }}">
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
                    <h4 class="card-title mb-0 flex-grow-1">Facility Charges Cancel Approvals</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">Charge Type</th>
                                    <th scope="col" style="text-transform: capitalize">Created date</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                    <th scope="col">NIC</th>
                                    <th scope="col" style="text-transform: capitalize">Payment Type</th>
                                    <th scope="col" style="text-transform: capitalize">Receipt No</th>
                                    <th scope="col" style="text-transform: capitalize">Status</th>
                                    <th scope="col" style="text-transform: capitalize">Request User</th>
                                    <th scope="col" style="text-transform: capitalize">Request Remark</th>
                                    <th scope="col" style="text-transform: capitalize">Approved/Reject User</th>
                                    <th scope="col" style="text-transform: capitalize">Approved /Reject Remark</th>
                                    <th scope="col" style="text-transform: capitalize">Amount</th>
                                    <th scope="col" style="text-transform: capitalize">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <th colspan="14" style="text-align:right">Total: </th>
                                <th></th>
                            </tfoot>
                        </table>
                    </div>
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
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: {
                    url: "{{ route('group_loan.group_loan_facility_charges_cancel_list') }}",
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    },
                    {
                        data: 'charges.charges_type',
                        name: 'charges.charges_type'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code'
                    },

                    {
                        data: 'facility.customer.name_with_initial',
                        name: 'facility.customer.name_with_initial'
                    },
                    {
                        data: 'facility.customer.nic',
                        name: 'facility.customer.nic'
                    },
                    {
                        data: 'charges.payment_type',
                        name: 'charges.payment_type'

                    },
                    {
                        data: 'charges.receipt_no',
                        name: 'charges.receipt_no'
                    },
                    {
                        data: 'status',
                        name: 'status'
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
                        data: 'charges.payment_amount',
                        name: 'charges.payment_amount'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },

                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();
                    var totalAmount = api
                        .column(14, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);

                    $(api.column(14).footer()).html(totalAmount.toFixed(2));
                }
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
