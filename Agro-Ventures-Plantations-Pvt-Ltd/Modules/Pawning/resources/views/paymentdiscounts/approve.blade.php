@extends('layouts.master')
@section('title')
    Pawning - Approvel
@endsection
@section('css')
    <link href="{{ URL::asset('build/libs/aos/aos.css') }}" rel="stylesheet">
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Approvel
        @endslot
        @slot('li_2')
            Pawning
        @endslot
        @slot('title')
            Payments Wave Off Approvel
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" id="loanApproveModal" tabindex="-1" aria-labelledby="loanApproveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loanApproveModalLabel">Wave Off Approval</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('pawning.wave_off_approved') }}">
                        @csrf
                        <input type="hidden" name="id" id="transaction_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Comment:</label>
                                    <textarea class="form-control" id="comment" name="comment"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Payment Wave Off Approvel</h4>
                </div><!-- end card header -->
                <div class="card-body">

                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Loan code</th>
                                <th scope="col">Customer code</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Type</th>
                                <th scope="col">Interest</th>
                                <th scope="col">OD</th>
                                <th scope="col">Total</th>
                                <th scope="col">Request Time</th>
                                <th scope="col">Request By</th>
                                <th scope="col">Approved By</th>
                                <th scope="col">Reject By</th>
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
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/aos/aos.js') }}"></script>
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/animation-aos.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "",
                    data: function(d) {
                        d.nic = $('#nic').val();
                        d.loan_code = $('#loan_code').val();
                        d.date_from = $('#dateFrom').val();
                        d.date_to = $('#dateTo').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'loan_code',
                        name: 'loan_code'
                    },
                    {
                        data: 'cus_code',
                        name: 'cus_code'
                    },
                    {
                        data: 'cus_name',
                        name: 'cus_name'
                    },
                    {
                        data: 'transaction_type',
                        name: 'transaction_type'
                    },
                    {
                        data: 'interest_discount_amount',
                        name: 'interest_discount_amount'
                    },
                    {
                        data: 'od_discount_amount',
                        name: 'od_discount_amount'
                    },

                    {
                        data: 'discount_amount',
                        name: 'discount_amount'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'request_user',
                        name: 'request_user'
                    },
                    {
                        data: 'approved_user',
                        name: 'approved_user'
                    },
                    {
                        data: 'rejected_by',
                        name: 'rejected_by'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],

            });
            $("#search").on("click", function(settings, json) {
                table.draw();
            });
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#transaction_id').val(id);
        });
    </script>
@endsection
