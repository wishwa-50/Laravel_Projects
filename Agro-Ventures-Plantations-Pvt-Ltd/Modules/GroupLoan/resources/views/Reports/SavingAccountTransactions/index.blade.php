@extends('layouts.master')
@section('title')
    Saving Account Transactions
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
            Account Transactions
        @endslot
    @endcomponent

    <div class="modal fade" data-bs-backdrop="static" id="approveModel" tabindex="-1"
         aria-labelledby="exampleModalgridLabel" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Confirm Pass-Book Update</h5>

                </div>
                <div class="modal-body">
                    <form method="POST" id="submitForm" action="{{route('passbook.set_lastupdate_date')}}">
                        @csrf
                        <input type="hidden" name="facility_id" id="facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">

                                @php
                                    $today = \Carbon\Carbon::today()->format('Y-m-d');
                                @endphp

                                <div class="form-group">
                                    <label for="date" class="form-label">Date</label>
                                    <input
                                        type="date"
                                        class="form-control flatpickr-input active"
                                        data-provider="flatpickr"
                                        data-date-format="Y-m-d"
                                        name="date"
                                        id="date"
                                        value="{{ $today }}"
                                        disabled
                                        required
                                    >
                                </div>
                                 <div class="form-group">
                                    <label for="account" class="form-label">Account Number</label>
                                    <input
                                        type="text"
                                        class="form-control flatpickr-input active"
                                        name="account"
                                        id="account"
                                        value=""
                                        readonly
                                        required
                                    >
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Not Printed</button>
                                    <button type="submit" id='submitFormBtn'class="btn btn-success">Printed</button>
                                    <div class="spinner-border text-primary" role="status" style="display: none"></div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Varying modal content -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Saving Accounts Transactions</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search_branch_id">Branch</label>
                                    <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                        <option value="">Choose Branch</option>
                                        <option value="all">All</option>
                                        @foreach ($branchs as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="Account No">Account No</label>
                                    <input type="text" class="form-control" id="account_number_search"
                                        placeholder="Account No">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nic_code_search">Customer NIC</label>
                                    <input type="text" class="form-control" id="nic_code_search" name="nic"
                                        placeholder="Customer NIC">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="to">Date Range</label>
                                    <input type="date" class="form-control flatpickr-input active"
                                        data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true"
                                        readonly="readonly" name="dateTo" id="to" placeholder="Date Range" required>
                                </div>
                            </div>
                            <div class="col-md-3 mt-4 mb-3">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                                <div class="spinner-border text-primary" role="status" style="display: none"></div>
                            </div>

                            <div class="col-md-3 mt-4 mb-3">

                                <button type="button" class="btn btn-info bg-black" id="update_passbook" disabled>Update
                                    Passbook
                                </button>
                                <div class="spinner-border text-primary" role="status" style="display: none"></div>
                            </div>

                            <div class="col-md-3 mt-4 mb-3">

                                <button type="button" class="btn btn-info bg-success" id="print_statement" disabled>Print Statement
                                </button>
                                <div class="spinner-border text-primary" role="status" style="display: none"></div>
                            </div>

                        </div>
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th style="text-transform: capitalize">#</th>
                                    <th style="text-transform: capitalize">Account No</th>
                                    <th style="text-transform: capitalize">Transaction No</th>
                                    <th style="text-transform: capitalize">Customer Name</th>
                                    <th style="text-transform: capitalize">NIC</th>
                                    <th style="text-transform: capitalize">Type</th>
                                    <th style="text-transform: capitalize">Description</th>
                                    <th style="text-transform: capitalize">Date Time</th>
                                    <th style="text-transform: capitalize">Amount</th>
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
                // Function to check inputs and enable/disable the button
                function checkEnableUpdateButton() {
                    var branch = $('#search_branch_id').val();
                    var account_number = $('#account_number_search').val();
                    var nic = $('#nic_code_search').val();
                    var date_range = $('#to').val();

                    if (branch && (account_number)) {
                        $('#update_passbook').prop('disabled', false);

                    } else {
                        $('#update_passbook').prop('disabled', true);

                    }

                    if (branch && (account_number) && (date_range)) {
                         $('#print_statement').prop('disabled', false);
                    } else {
                        $('#print_statement').prop('disabled', true);
                    }
                }

                // Run check on input and select changes
                $('#search_branch_id, #account_number_search, #nic_code_search,#to').on('input change',
                    checkEnableUpdateButton);

                // Also run it once on page load
                checkEnableUpdateButton();

                var table = $('.data-table').DataTable({
                    processing: true,
                    serverSide: true,
                    dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    autoWidth: false,
                    ajax: {
                        url: "{{ route('group_loan.saving_account_transactions_report') }}",
                        data: function(d) {
                            d.branch_id = $('#search_branch_id').val();
                            d.account_number = $('#account_number_search').val();
                            d.nic = $('#nic_code_search').val();
                            d.to = $('#to').val();
                        }
                    },
                    drawCallback: function() {
                        $('.spinner-border').hide();
                        $('#search').show();
                    },
                    columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'account.account_number',
                        name: 'account.account_number'
                    }, {
                        data: 'transaction_code',
                        name: 'transaction_code'
                    }, {
                        data: 'account.customer.full_name',
                        name: 'account.customer.full_name'
                    }, {
                        data: 'account.customer.nic',
                        name: 'account.customer.nic'
                    }, {
                        data: 'type',
                        name: 'type'
                    }, {
                        data: 'description',
                        name: 'description'
                    }, {
                        data: 'date',
                        name: 'date'
                    }, {
                        data: 'amount',
                        name: 'amount'
                    }, ]
                });
                $("#search").on("click", function() {
                    $('.spinner-border').show();
                    $('#search').hide();
                    table.draw();
                });
            });

            //update passbook
             $("#update_passbook").on("click", function() {
                console.log("update clicked");

                var branch = $('#search_branch_id').val();
                var account_number = $('#account_number_search').val().trim();
                var nic = $('#nic_code_search').val();
                var date_range = $('#to').val();


                // console.log("Branch: " + branch);
                // console.log("Account Number: " + account_number);
                // console.log("NIC: " + nic);
                console.log("Date Range: " + date_range);

                $.ajax({
                    type : 'POST',
                    url : "{{ route('group_loan.print_transactions') }}",
                    data :  {
                        account_number: account_number,
                    },
                    dataType: 'json',

                    success: function(response) {

                        if (response.status) {
                           console.log("Success Response:", response.message);
                        }

                   // Build URL params from the response data
                    const accountNumber = account_number;
                    const dateRange = date_range;
                    let passbook_update = true;


                    // Open new window
                    const newWindow = window.open(
                        `savings_pass_book_transaction_update?account_number=${encodeURIComponent(accountNumber)}&date_range=${encodeURIComponent(dateRange)}&passbook_update=${passbook_update}`,
                        '_blank'
                    );
                    $('#account').val(account_number);
                    $('#approveModel').modal("show");
                    },

                    error: function(xhr, status, error) {

                    //when account not found
                     if (xhr.status === 404){
                            var errorMessage = xhr.responseJSON.message;
                             Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });

                     }

                     //db error
                     if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON.message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });
                    }
                    },

                })

            });

            //statement click
             $("#print_statement").on("click", function() {
                console.log("statement clicked");

                var branch = $('#search_branch_id').val();
                var account_number = $('#account_number_search').val().trim();
                var nic = $('#nic_code_search').val();
                var date_range = $('#to').val();

                // console.log("Branch: " + branch);
                // console.log("Account Number: " + account_number);
                // console.log("NIC: " + nic);
                console.log("Date Range: " + date_range);

                $.ajax({
                    type : 'POST',
                    url : "{{ route('group_loan.print_transactions_statement') }}",
                    data :  {
                        account_number: account_number,
                        date_range: date_range,
                    },
                    dataType: 'json',

                    success: function(response) {

                        if (response.status) {
                           console.log("Success Response:", response.message);
                        }

                   // Build URL params from the response data
                    const accountNumber = account_number;
                    const dateRange = date_range;
                    let statement = true;

                    // Open new window
                    const newWindow = window.open(
                        `savings_pass_book_transaction_update?account_number=${encodeURIComponent(accountNumber)}&date_range=${encodeURIComponent(dateRange)}&statement=${statement}`,
                        '_blank'
                    );
                    $('#account').val(account_number);

                    },

                    error: function(xhr, status, error) {

                    //when account not found
                     if (xhr.status === 404){
                            var errorMessage = xhr.responseJSON.message;
                             Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });

                     }

                     //db error
                     if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON.message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });
                    }
                    },

                })

            });



        </script>
    @endsection
