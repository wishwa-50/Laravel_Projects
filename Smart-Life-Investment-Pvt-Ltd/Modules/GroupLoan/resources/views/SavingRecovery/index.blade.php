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
Saving Recovery
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Cashier
@endslot
@slot('li_2')
Micro Loan
@endslot
@slot('title')
Saving Recovery
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyingcontentModalLabel">Add New Recovery</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('group_loan.saving_account.saving_recovery.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">NIC <span class="text-danger">*</span>:</label>
                                <input type="text" class="form-control" name="nic" id="nic">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer Name <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="customer_name" id="customer_name" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Account No<span class="text-danger">*</span> :</label>
                                <select name="account_id" id="account_id" class="form-control js-select2 account_id">
                                    <option value="">Search Or Choose</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Account No" class="col-form-label">Facility<span class="text-danger">*</span> :</label>
                                <select name="facility_code" id="facility_code" class="form-control js-select2">
                                    <option value="">Search Or Choose</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Saving Balance<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="current_balance" id="current_balance" readonly>
                                <input type="hidden" name="minimum_balance" id="minimum_balance">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Recovery Amount <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="debit_amount" id="debit_amount">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Saving Recovery</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('cashier-micro_loan-compulsory_saving_recovery-create')

                <div class="hstack gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Recovery Request</button>
                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Account Number</th>
                            <th style="text-transform: capitalize">Facility Code</th>
                            <th style="text-transform: capitalize">Customer Code</th>
                            <th style="text-transform: capitalize">Customer Name</th>
                            <th style="text-transform: capitalize">NIC</th>
                            <th style="text-transform: capitalize">Date</th>
                            <th style="text-transform: capitalize">Receipt No</th>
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
    var table = $('.data-table').DataTable({
        dom: '<"top"lBf>rt<"bottom"ip><"clear">'
        , buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
        , processing: true
        , serverSide: true
        , ajax: "{{ route('group_loan.saving_account.saving_recovery.index') }}"
        , columns: [{
                data: 'id'
                , name: 'id'
            },
            {
                data: 'account.account_number'
                , name: 'account.account_number'
            },
            {
                data: 'facility.facility_code'
                , name: 'facility.facility_code'
            },
            {
                data: 'customer.code'
                , name: 'customer.code'
            },
            {
                data: 'customer.name_with_initial'
                , name: 'customer.name_with_initial'
            },
            {
                data: 'customer.nic'
                , name: 'customer.nic'
            },
            {
                data: 'recovery_date'
                , name: 'recovery_date'
            },
            {
                data: 'receipt.recipt_no'
                , name: 'receipt.recipt_no'
            },
            {
                data: 'amount_recovered'
                , name: 'amount_recovered'
            },
        ]
    , });

    $('#nic').change(function(e) {
        let nic = $(this).val();
        getAccountDetails(nic);
        $('#facility_code').val();
        $.ajax({
            url: '/group_loan/reports/get_facility_codes'
            , type: 'get'
            , data: {
                nic: nic
            }
            , dataType: 'json'
            , success: function(response) {
                var facility_codes = $('#facility_code');
                facility_codes.empty();
                facility_codes.append(
                    '<option value="">--Select One--</option>');
                $.each(response, function(index, option) {
                    facility_codes.append('<option value="' + option + '">' + option +
                        '</option>');
                });
            }
            , error: function(xhr, status, error) {
                console.log(error);
            }

        });
    });

    $('#facility_code').change(function(e) {
        let facility_code = $(this).val();
        $.ajax({
            url: '/group_loan/reports/cus_details'
            , type: 'get'
            , data: {
                facility_code: facility_code
            }
            , dataType: 'json'
            , success: function(response) {
                $('#saving_balance').val(response.saving_balance);
                $('#name').val(response.customer_name);



            }
            , error: function(xhr, status, error) {
                console.log(error);
            }

        });
    });
    $('#paid_amount').keyup(function(e) {
        let paid_amount = $(this).val();
        let saving_balance = $('#saving_balance').val();
        if (paid_amount > saving_balance) {
            $('#paid_amount').val('');
        }

    });

    const getAccountDetails = async (nic) => {
        try {
            const response = await $.ajax({
                url: '/group_loan/get_aving_accounts_by_nic'
                , type: 'GET'
                , data: {
                    nic
                }
                , dataType: 'json'
            , });
            $('#customer_name').val(response[0].customer.name_with_initial);
            const accountIdDropdown = $('#account_id');
            accountIdDropdown.empty(); // Clear existing options
            accountIdDropdown.append('<option value="">--Select One--</option>');

            // Populate dropdown with response data
            response.forEach(account => {
                accountIdDropdown.append(`<option value="${account.id}">${account.account_number}</option>`);
            });
        } catch (error) {
            console.error('Error fetching account details:', error);
            // alert('Failed to fetch account details. Please try again.'); // User-friendly error message
        }

        $(document).on('change', '.account_id', function() {
            const account_id = $(this).val();
            $.ajax({
                url: '/group_loan/saving_account/getAccountById/' + account_id
                , type: 'get'
                , dataType: 'json'
                , success: function(data) {
                    $('#current_balance').val(parseFloat(data.current_balance).toFixed(2));
                    $('#minimum_balance').val(data.minimum_balance);
                    $('#debit_amount').val('');
                }
                , error: function(xhr, status, error) {
                    console.log(error);
                }
            });

        });

        let debounceTimer;
        $(document).on('input', '#debit_amount', function() {
            clearTimeout(debounceTimer); // Clear previous timer
            const inputField = parseFloat($(this).val().replace(/,/g, '')); // Get and convert input value to float
            debounceTimer = setTimeout(() => {
                const minimum_balance = parseFloat($('#minimum_balance').val().replace(/,/g, '')); // Convert to float and remove commas
                const current_balance = parseFloat($('#current_balance').val().replace(/,/g, ''));
                const min_bal = current_balance - minimum_balance;
                if (min_bal < inputField) {
                    $('#debit_amount').val('');
                    let errorMessage = "Your account's minimum balance cannot be exceeded.";
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                            'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                            '</lord-icon>' +
                            '<div class="mt-4 pt-2 fs-15"><h4>' + errorMessage + ' !</h4></div>' +
                            '</div>'
                        , showCancelButton: true
                        , showConfirmButton: false
                        , cancelButtonClass: 'btn btn-primary'
                        , cancelButtonText: 'Dismiss'
                        , buttonsStyling: false
                        , showCloseButton: true
                    });
                }
            }, 300);
        });
    };

</script>
@endsection
