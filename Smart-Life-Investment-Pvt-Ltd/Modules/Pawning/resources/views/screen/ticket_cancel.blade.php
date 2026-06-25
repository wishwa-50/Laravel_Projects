@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
@lang('translation.basic-elements')
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Loans
@endslot
@slot('title')
Tcket Cancellation
@endslot
@endcomponent
<style>
    fieldset {
        border: 3px solid #ccc;
        margin: 10px 0;
        padding: 15px;
        border-radius: 5px;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Tcket Cancellation List</h4>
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
            <div class="card table-responsive">
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Ticket Number</th>
                                <th scope="col">Transection Date</th>
                                <th scope="col">Customer Code</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Address</th>
                                <th scope="col">Advance Amount</th>
                                <th scope="col" style="width: 10px;">Reason</th>
                                <th scope="col">Requested User</th>
                                <th scope="col">Approved User</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tbody>

                                <tr class="odd"><td class="sorting_1">14</td><td>L/PW/UH/000014</td><td>2024-02-01 15:51:38</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>922554203V</td><td>10, Dham Mawatha Ampara</td><td>200000</td><td>Approved</td><td>CIB</td><td>CIB</td><td><span class="badge bg-danger">Canceled</span></td></tr><tr class="even"><td class="sorting_1">13</td><td>L/PW/UH/000013</td><td>2024-02-01 15:42:14</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>922554203V</td><td>10, Dham Mawatha Ampara</td><td>80883.33</td><td>Approved</td><td>CIB</td><td>CIB</td><td><span class="badge bg-danger">Canceled</span></td></tr></tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end row-->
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

              var table = $('.data-table').DataTable({dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
            processing: true
            , serverSide: true
                ajax: {

                    data: function (d) {
                        // Include custom filters in the AJAX request
                        d.nic = $('#cus_nic').val();
                        d.loan_code = $('#cus_loan_code').val();
                        d.customer_code = $('#cus_code').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'cus_code',
                        name: 'cus_code'
                    },
                    {
                        data: 'name_with_initial',
                        name: 'name_with_initial'
                    },
                    {
                        data: 'nic',
                        name: 'nic'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'loan_amount',
                        name: 'loan_amount'
                    },
                    {
                        data: 'cancel_reason',
                        name: 'cancel_reason'
                    },
                    {
                        data: 'cancel_request_user_name',
                        name: 'cancel_request_user_name'
                    },
                    {
                        data: 'canceled_user_name',
                        name: 'canceled_user_name'
                    },
                    {
                        data: 'loan_status',
                        name: 'loan_status'
                    },
                ],

            });
            $("#search").on("click", function() {
                table.draw(); // Trigger DataTables redraw to apply the custom filters
            });
        });
</script>
@endsection
