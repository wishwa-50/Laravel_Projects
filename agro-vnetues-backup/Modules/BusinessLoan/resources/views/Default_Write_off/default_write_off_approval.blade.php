@extends('layouts.master')
@section('title')
    Default Write-off
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot
        @slot('li_2')
            Approvals
        @endslot
        @slot('title')
            Default Write-off
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="approveModel" tabindex="-1" aria-labelledby="exampleModalgridLabel"
        aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel"> Default Write-off Approval</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormApproved"
                        action="{{ route('business_loan.bl_default_write_off_approved') }}">
                        @csrf
                        <input type="hidden" name="data_id" id="data_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="approved_remark" name="approved_remark" placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary save-button"
                                        id="submitFormBtnApproved">Save</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Default Write-off</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Facility Amount</th>
                                <th scope="col">Total Areas Amount</th>
                                <th scope="col">Current Default Amount</th>
                                <th scope="col">Write-off Amount</th>
                                <th scope="col">Remark</th>
                                <th scope="col">Request User</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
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
                    ajax: "{{ route('business_loan.bl_default_write_off_approval') }}",
                    columns: [{
                            data: 'id',
                            name: 'id'
                        }, {
                            data: 'facility.facility_code',
                            name: 'facility.facility_code'
                        }, {
                            data: 'facility.customer.nic',
                            name: 'facility.customer.nic'
                        }, {
                            data: 'facility.customer.name_with_initial',
                            name: 'facility.customer.name_with_initial'
                        }, {
                            data: 'facility.facility_amount',
                            name: 'facility.facility_amount'
                        },
                        {
                            data: 'total_areas_amount',
                            name: 'total_areas_amount'
                        }, {
                            data: 'total_default',
                            name: 'total_default'
                        }, {
                            data: 'write_off_amount',
                            name: 'write_off_amount'
                        }, {
                            data: 'request_remark',
                            name: 'request_remark'
                        }, {
                            data: 'request_user.name',
                            name: 'request_user.name'
                        }, {
                            data: 'status',
                            name: 'status'
                        },
                        {
                            data: 'action',
                            name: 'action'
                        },

                    ],

                });
            });

            $(document).on('click', '.btn-approve', function() {
                var data = $(this).data('data');
                $('#data_id').val(data);
                $('#exampleModalgridLabel').text('Default Write-off Approval ');
                $('#approveModel #submitFormApproved').attr('action',
                    "{{ route('business_loan.bl_default_write_off_approved') }}");
                $('#submitFormBtnApproved').text('Approve').removeClass('btn-danger');
                $('#approveModel').modal("show");
            });

            $(document).on('click', '.btn-reject', function() {
                var data = $(this).data('data');
                $('#data_id').val(data);
                $('#exampleModalgridLabel').text('Default Write-off  Reject');
                $('#approveModel #submitFormApproved').attr('action',
                    "{{ route('business_loan.bl_default_write_off_reject') }}");
                $('#submitFormBtnApproved').text('Reject').addClass('btn-danger');
                $('#approveModel').modal("show");
            });

        </script>
    @endsection
