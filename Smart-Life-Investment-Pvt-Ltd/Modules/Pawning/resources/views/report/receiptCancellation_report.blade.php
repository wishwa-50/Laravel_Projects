@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
@lang('translation.pawning')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Payments
        @endslot
        @slot('title')
        Receipt cancellation 
        @endslot
    @endcomponent

 </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Receipt Cancellation</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="cus_nic" name="nic"
                                    placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="cus_loan_code" name="loan_code"
                                    placeholder="Loan Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="cus_code" name="customer_code"
                                    placeholder="Customer Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                    data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                    name="dateFrom" id="from" placeholder="Date From" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                    data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                    name="dateTo" id="to" placeholder="Date To" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <th scope="col">Receipt No</th>
                            <th scope="col">Ticket Number</th>
                            <th scope="col">Customer Code</th>
                            <th scope="col">NIC</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Transection Date</th>
                            <th scope="col">Receipt Amount</th>
                            <th scope="col">Reason</th>
                            <th scope="col">Requested User</th>
                            <th scope="col">Approved User</th>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    @endsection
    @section('script')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        {{-- yajra dataTables --}}
        <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
        <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
        {{-- yajra dataTables --}}
        <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
        <script src="{{ URL::asset('build/js/app.js') }}"></script>
        <script type="text/javascript">
            $(function() {
                var table = $('.data-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('pawning.reports.receiptCancellation') }}",
                        data: function (d) {
                            // Include custom filters in the AJAX request
                            d.nic = $('#cus_nic').val();
                            d.loan_code = $('#cus_loan_code').val();
                            d.customer_code = $('#cus_code').val();
                            d.from = $('#from').val();
                            d.to = $('#to').val();
                        }
                    },
                    columns: [ {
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
                            data: 'nic',
                            name: 'nic'
                        },

                        {
                            data: 'cus_name',
                            name: 'cus_name'
                        },

                        {
                            data: 'date',
                            name: 'date'
                        },
                        {
                            data: 'payment_amount',
                            name: 'payment_amount'
                        },

                        {
                            data: 'cancel_reason',
                            name: 'cancel_reason'
                        },
                        {
                            data: 'request_user',
                            name: 'request_user'
                        },
                        {
                            data: 'approved_user',
                            name: 'approved_user'
                        },

                    ],

                });
                $("#search").on("click", function() {
                table.draw(); // Trigger DataTables redraw to apply the custom filters
            });
            });
        </script>
    @endsection
