@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.scheduledpaymentlists')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.scheduledpaymentlists')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Scheduled Payment List</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.scheduled_payment_list.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Supplier</label>
                                    <select name="supplier_id" id="supplier_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($suppliers as $key => $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description</label>
                                    <input type="text" class="form-control" id="description" name="description">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Frequency<span
                                            class="text-danger">*</span></label>
                                    <select name="frequency" id="frequency" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="daily">Daily</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="yearly">Yearly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Start Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="start_date" name="start_date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Expire Date</label>
                                    <input type="text" class="form-control" id="expiry_date" name="expiry_date">
                                </div>
                            </div>
                            <div class="col-md-4 my-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_variable" id="is_variable"
                                        value="1" checked disabled>
                                    <label class="form-check-label" for="is_variable" id="is_variable_label"></label>
                                </div>
                            </div>
                            <hr class="mt-3">
                            <div id="rows-container">
                                <div class="row form-row mb-3 mt-3">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">Branch <span
                                                    class="text-danger">*</span></label>
                                            <select id="to_branch_0" class="form-control">
                                                <option value="">Choose</option>
                                                @foreach ($branches as $key => $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="to_branch_id[]" id="to_branch_id_0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">GL Account <span
                                                    class="text-danger">*</span></label>
                                            <select id="debit_gl_0" class="form-control">
                                                <option value="">Choose</option>
                                                @foreach ($gls as $key => $gl)
                                                    <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="debit_gl_id[]" id="debit_gl_id_0">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">Amount <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control amount" id="amount_0"
                                                name="amount[]">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">Reference</label>
                                            <input type="text" class="form-control" id="reference_0"
                                                name="reference[]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Total Payment</label>
                                    <input type="text" class="form-control" name="payment_amount" id="payment_amount"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <hr class="mt-3">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Payment method <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_method" id="payment_method" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="cash">Cash</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="fund_transfer">Fund Transfer</option>
                                        <option value="card">Card</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 bank">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank <span
                                            class="text-danger">*</span></label>
                                    <select name="bank_id" id="bank_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 bank">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Account<span
                                            class="text-danger">*</span></label>
                                    <select name="bank_account_id" id="bank_account_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($bank_accounts as $key => $bank_account)
                                            <option value="{{ $bank_account->id }}">
                                                {{ $bank_account->account_name . ' - ' . $bank_account->account_no }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 cheque">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cheque No <span
                                            class="text-danger">*</span></label>
                                    <select name="cheque_id" id="cheque_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($cheques as $key => $cheque)
                                            <option value="{{ $cheque->id }}">{{ $cheque->cheque_no }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 cheque">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cheque Print Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cheque_print_name"
                                        name="cheque_print_name">
                                </div>
                            </div>

                            <div class="col-md-4 fund_transfer">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Fund Transfer To <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="fund_transfer_to"
                                        name="fund_transfer_to">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Credit GL Account <span
                                            class="text-danger">*</span></label>
                                    <select name="gl_id" id="gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row cheque">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cheque Print</label>

                                    <input type="checkbox" id="is_cash_cheque" name="is_cash_cheque">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Print A/C Payee</label>
                                    <input type="checkbox" id="is_print_ac_payee" name="is_print_ac_payee">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
                        </div>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.scheduledpaymentlists')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Due Date</th>
                                <th scope="col">Description </th>
                                <th scope="col">Amount </th>
                                <th scope="col">Approved/ Reject By</th>
                                <th scope="col">Approved/ Reject At</th>
                                <th scope="col">Payment Status</th>
                                <th scope="col">Payment Date </th>
                                <th scope="col">Status </th>
                                <th scope="col" style="width: 150px;">Action</th>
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
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">

        $('.cheque').hide();
        $('.fund_transfer').hide();
        $('#is_cash_cheque').change(function(e) {
            if ($(this).is(':checked')) {
                $(this).val(1);
            } else
                $(this).val(0);
        });

        $('#is_print_ac_payee').change(function(e) {
            if ($(this).is(':checked')) {
                $(this).val(1);
            } else
                $(this).val(0);
        });

        $('#bank_id').on("change", function(e) {
            e.preventDefault();
            var id = $(this).val();
            getBankAccountsByBank(id);
        });

        function getBankAccountsByBank(bank_id, bank_account_id = null) {
            $.ajax({
                type: 'GET',
                url: "/admin/bank_accounts/getBankAccountsByBank/" + bank_id,
                success: function(response) {
                    var bankAccount = $('#bank_account_id');
                    bankAccount.empty();
                    bankAccount.append('<option value="">Select Bank Account</option>');
                    $.each(response, function(index, option) {
                        if (option.id == bank_account_id) {
                            bankAccount.append('<option value="' + option.id +
                                '" selected>' + option.account_name + '-' + option.account_no +
                                '</option>');
                        } else {
                            bankAccount.append('<option value="' + option.id + '">' +
                                option.account_name + '-' + option.account_no + '</option>');
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        }

        $('#bank_account_id').on("change", function(e) {
            e.preventDefault();
            var id = $(this).val();
            getGlAccountForBankAccount(id);
            getCheques(id);
        });

        function getGlAccountForBankAccount(bank_account_id) {
            $.ajax({
                type: 'GET',
                url: "/admin/bank_accounts/getGlAccount/" + bank_account_id,
                success: function(response) {
                    var glAccount = $('#gl_id');
                    glAccount.empty();
                    glAccount.append('<option selected value="' + response.id + '">' + response.name +
                        '</option>');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        }

        function getCheques(bank_account_id) {
            $.ajax({
                url: '/admin/get_cheque_no/' + bank_account_id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    var cheques = $('#cheque_id');
                    cheques.empty();
                    cheques.append('<option value="">Select Cheque</option>');
                    $.each(result, function(index, option) {
                        cheques.append('<option value="' + option.id + '">' + option.cheque_no +
                            '</option>');
                    });
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        }

        function glAccountForCash(gl_id) {
            $.ajax({
                type: 'GET',
                url: "/finance/chart_of_account/getCashBankGlAccounts",
                success: function(response) {
                    var glAccount = $('#gl_id');
                    glAccount.empty();
                    glAccount.append('<option value="">Select GL Account</option>');
                    $.each(response, function(index, option) {
                        glAccount.append('<option value="' + option.id + '">' + option.name +
                            '</option>');
                    });

                    if (gl_id) {
                        glAccount.val(gl_id).select2();
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        }

        $('#payment_method').on('change', function(e) {
            if ($(this).val() == 'cash') {
                $('.bank').hide();
                $('.cheque').hide();
                $('.fund_transfer').hide();
                glAccountForCash();
            } else if ($(this).val() == 'cheque') {
                $('.bank').show();
                $('.cheque').show();
                $('.fund_transfer').hide();
            } else if ($(this).val() == 'fund_transfer') {
                $('.bank').show();
                $('.fund_transfer').show();
                $('.cheque').hide();
            } else if ($(this).val() == 'card') {
                $('.bank').show();
                $('.fund_transfer').hide();
                $('.cheque').hide();
            } else {
                $('.bank').hide();
                $('.fund_transfer').hide();
                $('.cheque').hide();
            }
            $('#bank_id').val('').trigger('change');
            $('#bank_account_id').val('').trigger('change');
            $('#gl_id').val('').trigger('change');
        });

        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.scheduled_payment_list.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'scheduled_date',
                        name: 'scheduled_date'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'payment_amount',
                        name: 'payment_amount'
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by'
                    },
                    {
                        data: 'approved_date',
                        name: 'approved_date'
                    },
                    {
                        data: 'payment_status',
                        name: 'payment_status'
                    },
                    {
                        data: 'payment_date',
                        name: 'payment_date'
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
                    },
                ],

            });
        });

        $(document).on('click', '.add-new', function(e) {
            $('.plus-btn-div').show();
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.scheduled_payment_list.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-pay', function() {
            try {
                $('.modal-footer').show();
                $('.plus-btn-div').show();
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                $('#submitFormBtn').text('Pay');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.scheduled_payment_list.update', '') }}/' + data.id);

                $('#supplier_id').val(data.scheduled_payment.supplier_id).select2().prop('disabled', true);
                $('#description').val(data.description).prop('disabled', true);
                $('#frequency').val(data.scheduled_payment.frequency).select2().prop('disabled', true);
                $('#start_date').val(data.scheduled_payment.start_date).prop('disabled', true);
                $('#expiry_date').val(data.scheduled_payment.expiry_date).prop('disabled', true);
                if (data.scheduled_payment.is_variable == 1) {
                    $('#is_variable_label').text('Variable Amount');
                    $amountDisabled = false;
                } else {
                    $('#is_variable_label').text('Fixed Amount');
                    $amountDisabled = true;
                }
                $('#payment_amount').val(data.payment_amount).prop('disabled', false);

                $('#payment_method').prop('disabled', false);
                $('#bank_id').prop('disabled', false);
                $('#bank_account_id').prop('disabled', false);
                $('#cheque_id').prop('disabled', false);
                $('#cheque_print_name').prop('disabled', false);
                $('#fund_transfer_to').prop('disabled', false);
                $('#gl_id').prop('disabled', false);
                $('#is_cash_cheque').prop('disabled', false);
                $('#is_print_ac_payee').prop('disabled', false);


                var entryCount = data.scheduled_payment.details.length;
                cloneRow(entryCount);

                $.each(data.scheduled_payment.details, function(index, entry) {
                    $('#to_branch_' + index).val(entry.to_branch_id).prop('disabled', true);
                    $('#to_branch_id_' + index).val(entry.to_branch_id).prop('disabled', false);
                    $('#debit_gl_' + index).val(entry.debit_gl_id).prop('disabled', true);
                    $('#debit_gl_id_' + index).val(entry.debit_gl_id).prop('disabled', false);
                    $('#amount_' + index).val(entry.amount).prop('readonly', $amountDisabled);
                    $('#reference_' + index).val(entry.reference).prop('disabled', false);
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.plus-btn-div').hide();
                $('#submitForm')[0].reset();
                $('.modal-footer').hide();

                $('#supplier_id').val(data.scheduled_payment.supplier_id).select2().prop('disabled', true);
                $('#description').val(data.description).prop('disabled', true);
                $('#frequency').val(data.scheduled_payment.frequency).select2().prop('disabled', true);
                $('#start_date').val(data.scheduled_payment.start_date).prop('disabled', true);
                $('#expiry_date').val(data.scheduled_payment.expiry_date).prop('disabled', true);
                if (data.scheduled_payment.is_variable == 1) {
                    $('#is_variable_label').text('Variable Amount');
                    $amountDisabled = true;
                } else {
                    $('#is_variable_label').text('Fixed Amount');
                    $amountDisabled = true;
                }
                $('#payment_amount').val(data.payment_amount).prop('disabled', true);

                $('#payment_method').val(data.payment_method).select2().prop('disabled', true);
                $('#bank_id').val(data.bank_id).select2().prop('disabled', true);
                $('#bank_account_id').val(data.bank_account_id).select2().prop('disabled', true);
                $('#cheque_id').val(data.cheque_id).select2().prop('disabled', true);
                $('#cheque_print_name').val(data.cheque_print_name).prop('disabled', true);
                $('#fund_transfer_to').val(data.fund_transfer_to).prop('disabled', true);
                if (data.payment_method == 'cash') {
                    glAccountForCash(data.credit_gl_id);
                } else {
                    getGlAccountForBankAccount(data.bank_account_id);
                }
                $('#gl_id').prop('disabled', true);
                $('#is_cash_cheque').val(data.is_cash_cheque).prop('disabled', true);
                $('#is_print_ac_payee').val(data.is_print_ac_payee).prop('disabled', true);

                var entryCount = data.details.length;
                cloneRow(entryCount);

                $.each(data.details, function(index, entry) {
                    $('#to_branch_' + index).val(entry.to_branch_id).prop('disabled', true);
                    $('#debit_gl_' + index).val(entry.debit_gl_id).prop('disabled', true);
                    $('#amount_' + index).val(entry.amount).prop('disabled', $amountDisabled);
                    $('#reference_' + index).val(entry.reference).prop('disabled', true);
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                $('.plus-btn-div').show();
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.scheduled_payment_list.update', '') }}/' + data.id);

                $('#supplier_id').val(data.scheduled_payment.supplier_id).select2().prop('disabled', true);
                $('#description').val(data.description).prop('disabled', true);
                $('#frequency').val(data.scheduled_payment.frequency).select2().prop('disabled', true);
                $('#start_date').val(data.scheduled_payment.start_date).prop('disabled', true);
                $('#expiry_date').val(data.scheduled_payment.expiry_date).prop('disabled', true);
                if (data.scheduled_payment.is_variable == 1) {
                    $('#is_variable_label').text('Variable Amount');
                    $amountDisabled = false;
                } else {
                    $('#is_variable_label').text('Fixed Amount');
                    $amountDisabled = true;
                }
                $('#payment_amount').val(data.payment_amount).prop('disabled', false);

                $('#payment_method').val(data.payment_method).trigger('change').prop('disabled', false);
                $('#bank_id').val(data.bank_id).select2().prop('disabled', false);
                $('#bank_account_id').val(data.bank_account_id).select2().prop('disabled', false);
                $('#cheque_id').val(data.cheque_id).select2().prop('disabled', false);
                $('#cheque_print_name').val(data.cheque_print_name).prop('disabled', false);
                $('#fund_transfer_to').val(data.fund_transfer_to).prop('disabled', false);
                if (data.payment_method == 'cash') {
                    glAccountForCash(data.credit_gl_id);
                } else {
                    getGlAccountForBankAccount(data.bank_account_id);
                }
                $('#is_cash_cheque').val(data.is_cash_cheque).prop('disabled', false);
                $('#is_print_ac_payee').val(data.is_print_ac_payee).prop('disabled', false);


                var entryCount = data.details.length;
                cloneRow(entryCount);

                $.each(data.details, function(index, entry) {
                    $('#to_branch_' + index).val(entry.to_branch_id).prop('disabled', true);
                    $('#to_branch_id_' + index).val(entry.to_branch_id).prop('disabled', false);
                    $('#debit_gl_' + index).val(entry.debit_gl_id).prop('disabled', true);
                    $('#debit_gl_id_' + index).val(entry.debit_gl_id).prop('disabled', false);
                    $('#amount_' + index).val(entry.amount).prop('readonly', $amountDisabled);
                    $('#reference_' + index).val(entry.reference).prop('disabled', false);
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/scheduled_payment_list/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/scheduled_payment_list/reject', id, 'reject');
        });

        $(document).on('keyup', '.amount', function(e) {
            e.preventDefault();
            console.log($(this).val());
            var totalAmount = 0;
            $('.amount').each(function() {
                var amount = parseFloat($(this).val()) || 0;
                totalAmount += amount;
            });
            console.log(totalAmount);
            totalAmount = isNaN(totalAmount) ? 0 : totalAmount;
            $('#payment_amount').val(totalAmount.toFixed(2));
        });
    </script>
@endsection
