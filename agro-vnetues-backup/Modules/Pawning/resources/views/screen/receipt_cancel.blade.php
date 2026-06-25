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
                            <tr class="odd"><td class="sorting_1">29</td><td>L/PW/UH/000014</td><td>C/PW/UH/000001</td><td>922554203V</td><td>V Wickramasinghe</td><td>2024-02-01 15:52:19</td><td>650</td><td>Entry Error</td><td>CIB</td><td>CIB</td></tr>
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

        </script>
    @endsection
