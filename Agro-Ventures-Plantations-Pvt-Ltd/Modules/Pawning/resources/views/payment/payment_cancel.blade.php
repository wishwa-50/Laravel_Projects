@extends('layouts.master')
@section('title')
    Pawning - Payments
@endsection
@section('css')
    <link href="{{ URL::asset('build/libs/aos/aos.css') }}" rel="stylesheet">
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Cashier
        @endslot
        @slot('li_2')
            Pawning
        @endslot
        @slot('title')
        Payment Cancel
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" id="paymentCancelModel" tabindex="-1" aria-labelledby="paymentCancelModelLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentCancelModelLabel">Payment Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('pawning.pawning_payment_cancel.store') }}">
                        @csrf
                        <input type="hidden" name="id" id="payment_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Reason:</label>
                                    <textarea class="form-control" id="comment" name="reason"></textarea>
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
                    <h4 class="card-title mb-0 flex-grow-1">Payments Cancel</h4>
                </div><!-- end card header -->
                <div class="card-body">

                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Date</th>
                                <th scope="col">Receipt No</th>
                                <th scope="col">Loan code</th>
                                <th scope="col">Customer code</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Type</th>
                                <th scope="col">Capital</th>
                                <th scope="col">Interest</th>
                                <th scope="col">OD</th>
                                <th scope="col">Other Charge</th>
                                <th scope="col">Latter Charge</th>
                                <th scope="col">Early settlement</th>
                                <th scope="col">Over Payment</th>
                                <th scope="col">Total</th>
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
                        data: 'created_date',
                        name: 'created_date'
                    },
                    {
                        data: 'payment.receipt_no',
                        name: 'payment.receipt_no'
                    },
                    {
                        data: 'loan.code',
                        name: 'loan.code'
                    }, {
                        data: 'loan.customer.code',
                        name: 'loan.customer.code'
                    },
                    {
                        data: 'loan.customer.name_with_initial',
                        name: 'loan.customer.name_with_initial'
                    },
                    {
                        data: 'loan.customer.nic',
                        name: 'loan.customer.nic'
                    }, {
                        data: 'receipt_status',
                        name: 'receipt_status'
                    }, {
                        data: 'capital_amount',
                        name: 'capital_amount'
                    }, {
                        data: 'interest_amount',
                        name: 'interest_amount'
                    }, {
                        data: 'od_amount',
                        name: 'od_amount'
                    }, {
                        data: 'other_charge',
                        name: 'other_charge'
                    }, {
                        data: 'latter_charge',
                        name: 'latter_charge'
                    }, {
                        data: 'early_settlement_fee',
                        name: 'early_settlement_fee'
                    }, {
                        data: 'over_payments',
                        name: 'over_payments'
                    },

                    {
                        data: 'transaction_amount',
                        name: 'transaction_amount'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
            $("#search").on("click", function(settings, json) {
                table.draw();
            });
        });

        $(document).on('click', '.btn-cancel', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#payment_id').val(id);
        });
    </script>
@endsection
