@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.customerreceipts')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.customerreceipts')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Customer Receipt</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.customer_receipt.store') }}">
                        @csrf
                        <div class="row">
                            @if (auth()->user()->hasRole('super_admin'))
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Branch <span
                                                class="text-danger">*</span></label>
                                        <select name="branch_id" id="branch_id" class="form-control js-select2">
                                            <option value="">Choose</option>
                                            @foreach ($branches as $key => $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Receipt No. <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="receipt_no" name="receipt_no"
                                        value="{{ $receipt_no }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Date. <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="false" name="date" id="date" placeholder="Date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Customer <span
                                            class="text-danger">*</span></label>
                                    <select name="customer_id" id="customer_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($customers as $key => $customer)
                                            <option value="{{ $customer->id }}" data-contact="{{ $customer->contact_no }}"
                                                data-address="{{ $customer->address }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Customer GL Account <span
                                            class="text-danger">*</span></label>
                                    <input type="hidden" class="form-control" id="credit_gl_id" name="credit_gl_id">
                                    <input type="text" class="form-control" id="gl_name" name="gl_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Payment method <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_method" id="payment_method" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="cash">Cash</option>
                                        <option value="fund_transfer">Fund Transfer</option>
                                        <option value="cheque">Cheque</option>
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
                                            <option value="{{ $bank_account->id }}">{{ $bank_account->account_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Debit GL Account <span
                                            class="text-danger">*</span></label>
                                    <select name="gl_id" id="gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($gls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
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

                        </div>
                        <hr>
                        <div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group text-center">
                                        <label for="type" class="col-form-label">Invoice No<span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="type" class="col-form-label">Invoice Date<span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="qty" class="col-form-label">Due Amount <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="amount" class="col-form-label">Paid Amount <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="amount" class="col-form-label">Balance Amount </label>
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                </div>

                            </div>
                        </div>
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <select name="invoice_id[]" id="invoice_id_0" class="form-control">
                                            <option value="">Choose</option>
                                        </select>
                                        <input type="hidden" class="form-control" name="invoice_no[]"
                                            id="invoice_no_0">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="invoice_date_0"
                                            name="invoice_date[]">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-right" id="due_amount_0"
                                            name="due_amount[]" readonly>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-right" id="paid_amount_0"
                                            name="paid_amount[]">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-right" id="balance_amount_0"
                                            name="balance_amount[]" readonly>
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-success btn-sm add-row">+</button>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">-</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_outstanding_span">Total Oustanding</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Oustanding"
                                        aria-describedby="total_outstanding_span" name="total_outstanding"
                                        id="total_outstanding" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_invoice_paid_span">Total Paid for Invoice
                                            <span class="text-danger">*</span></span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Paid for Invoice"
                                        aria-describedby="total_invoice_paid_span" name="total_invoice_paid"
                                        id="total_invoice_paid" value="0" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_balance_span">Total Balance</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Balance"
                                        aria-describedby="total_balance_span" name="total_balance" id="total_balance"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_other_charges_span">Other Charges</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Other Charges"
                                        aria-describedby="total_other_charges_span" name="total_other_charges"
                                        id="total_other_charges" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_paid_span">Total Paid <span
                                                class="text-danger">*</span></span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Paid"
                                        aria-describedby="total_paid_span" name="total_paid" id="total_paid"
                                        value="0" readonly>
                                </div>
                            </div>
                        </div>
                        <div id="rows-container2">
                            <div class="row form-row2 mb-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <select name="other_charges[]" id="other_charges_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($otherCharges as $key => $charge)
                                                <option value="{{ $charge->id }}">{{ $charge->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="charges_amount_0"
                                            name="charges_amount[]">
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-success btn-sm add-row2">+</button>
                                        <button type="button" class="btn btn-danger btn-sm remove-row2">-</button>
                                    </div>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.customerreceipts')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-customer_receipt-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Customer Receipt
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                {{-- <th scope="col">Branch</th> --}}
                                <th scope="col">Date</th>
                                <th scope="col">Receipt No</th>
                                <th scope="col">Payment Method</th>
                                <th scope="col">Bank Account</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Amount </th>
                                <th scope="col">Description </th>
                                <th scope="col">Approved/ Reject By</th>
                                <th scope="col">Approved/ Reject At</th>
                                <th scope="col">Status </th>
                                <th scope="col" style="width: 250px;">Action</th>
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
        $(function() {
            $('.bank').hide();

            flatpickr("#date", {
                altInput: false,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                defaultDate: "{{ date('Y-m-d') }}",
                minDate: "today",
                maxDate: "today",
            });

            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.customer_receipt.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    // {
                    //     data: 'branch',
                    //     name: 'branch'
                    // },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'receipt_no',
                        name: 'receipt_no'
                    },
                    {
                        data: 'payment_method',
                        name: 'payment_method'
                    },
                    {
                        data: 'bank_account',
                        name: 'bank_account'
                    },
                    {
                        data: 'gl_account',
                        name: 'gl_account'
                    },
                    {
                        data: 'customer',
                        name: 'customer'
                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount'
                    },
                    {
                        data: 'description',
                        name: 'description'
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
            $('[id^="invoice_no_"]').attr('type', 'hidden');
            $('[id^="invoice_id_"]').show();
            $('.bank').hide();
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.customer_receipt.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                $('.modal-footer').hide();
                $('.plus-btn-div').hide();
                $('[id^="invoice_no_"]').attr('type', 'text');
                $('[id^="invoice_id_"]').hide();

                $('#branch_id').val(data.branch_id).select2();
                $('#receipt_no').val(data.receipt_no);
                $('#date').val(data.date);
                $('#customer_id').val(data.customer_id).select2();
                $('#gl_name').val(data.customer.gl_account.name);
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#description').val(data.description);
                $('#total_outstanding').val(data.outstanding_amount);
                $('#total_invoice_paid').val(data.invoice_paid_amount);
                $('#total_paid').val(data.paid_amount);
                $('#total_balance').val(data.balance_amount);
                $('#total_other_charges').val(data.other_charges_amount);

                if (data.payment_method == 'cash') {
                    glAccountForCash(data.gl_id);
                }
                getOutstandingInvoices(data.customer_id, data.branch_id, data.details);

                $('#rows-container .form-row').not(':first').remove();

                if (data.details.length > 0) {
                    $('#invoice_id_0').val(data.details[0].invoice_id);
                    $('#invoice_date_0').val(data.details[0].invoice.invoice_date);
                    $('#due_amount_0').val(data.details[0].due_amount);
                    $('#paid_amount_0').val(data.details[0].paid_amount);
                    $('#balance_amount_0').val(data.details[0].balance_amount);
                }

                $.each(data.details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#invoice_id_' + index).val(entry.invoice_id);
                        $('#invoice_date_' + index).val(entry.invoice.invoice_date);
                        $('#due_amount_' + index).val(entry.due_amount);
                        $('#paid_amount_' + index).val(entry.paid_amount);
                        $('#balance_amount_' + index).val(entry.balance_amount);
                    }
                });

                $('#rows-container .form-row').find('.js-select2').select2();

                $('#rows-container2 .form-row2').not(':first').remove();

                if (data.other_charges.length > 0) {
                    $('#other_charges_0').val(data.other_charges[0].other_charge_id);
                    $('#charges_amount_0').val(data.other_charges[0].amount);
                }

                $.each(data.other_charges, function(index, entry) {
                    if (index > 0) {
                        cloneARow2(index);
                        $('#other_charges_' + index).val(entry.other_charge_id);
                        $('#charges_amount_' + index).val(entry.amount);
                    }
                });

                $('#rows-container2 .form-row2').find('.js-select2').select2();

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                $('.plus-btn-div').show();
                $('[id^="invoice_no_"]').attr('type', 'hidden');
                $('[id^="invoice_id_"]').show();
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.customer_receipt.update', '') }}/' + data.id);

                $('#branch_id').val(data.branch_id).select2();
                $('#receipt_no').val(data.receipt_no);
                $('#date').val(data.date);
                $('#customer_id').val(data.customer_id).select2();
                $('#gl_name').val(data.customer.gl_account.name);
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#description').val(data.description);
                $('#total_outstanding').val(data.outstanding_amount);
                $('#total_invoice_paid').val(data.invoice_paid_amount);
                $('#total_paid').val(data.paid_amount);
                $('#total_balance').val(data.balance_amount);
                $('#total_other_charges').val(data.other_charges_amount);

                if (data.payment_method == 'cash') {
                    glAccountForCash(data.gl_id);
                }
                getOutstandingInvoices(data.customer_id, data.branch_id, data.details);

                $('#rows-container .form-row').not(':first').remove();

                if (data.details.length > 0) {
                    $('#invoice_id_0').val(data.details[0].invoice_id);
                    $('#invoice_date_0').val(data.details[0].invoice.invoice_date);
                    $('#due_amount_0').val(data.details[0].due_amount);
                    $('#paid_amount_0').val(data.details[0].paid_amount);
                    $('#balance_amount_0').val(data.details[0].balance_amount);
                }

                $.each(data.details, function(index, entry) {
                    if (index > 0) {
                        cloneARow2(index);
                        $('#invoice_id_' + index).val(entry.invoice_id);
                        $('#invoice_date_' + index).val(entry.invoice.invoice_date);
                        $('#due_amount_' + index).val(entry.due_amount);
                        $('#paid_amount_' + index).val(entry.paid_amount);
                        $('#balance_amount_' + index).val(entry.balance_amount);
                    }
                });

                $('#rows-container .form-row').find('.js-select2').select2();

                $('#rows-container2 .form-row2').not(':first').remove();

                if (data.other_charges.length > 0) {
                    $('#other_charges_0').val(data.other_charges[0].other_charge_id);
                    $('#charges_amount_0').val(data.other_charges[0].amount);
                }

                $.each(data.other_charges, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#other_charges_' + index).val(entry.other_charge_id);
                        $('#charges_amount_' + index).val(entry.amount);
                    }
                });

                $('#rows-container2 .form-row2').find('.js-select2').select2();

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $('#payment_method').on("change", function(e) {
            e.preventDefault();
            var payment_method = $(this).val();
            if (payment_method == 'fund_transfer' || payment_method == 'cheque' || payment_method == 'card') {
                $('.bank').show();
            } else if (payment_method == 'cash') {
                $('.bank').hide();
                glAccountForCash();
            }
        });

        $('#bank_id').on("change", function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                type: 'GET',
                url: "/admin/bank_accounts/getBankAccountsByBank/" + id,
                success: function(response) {
                    var bankAccount = $('#bank_account_id');
                    bankAccount.empty();
                    bankAccount.append('<option value="">Select Bank Account</option>');
                    $.each(response, function(index, option) {
                        bankAccount.append('<option value="' + option.id + '">' +
                            option.account_name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

        $('#bank_account_id').on("change", function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                type: 'GET',
                url: "/admin/bank_accounts/getGlAccount/" + id,
                success: function(response) {
                    console.log(response);
                    var glAccount = $('#gl_id');
                    glAccount.empty();
                    glAccount.append('<option selected value="' + response.id + '">' + response.name +
                        '</option>');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

        $('#customer_id').on("change", function(e) {
            var branch_id = $('#branch_id').val();
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                type: 'GET',
                url: "/finance/customer/getGlAccount/" + id,
                success: function(response) {
                    console.log(response);
                    var glAccount = $('#gl_name');
                    glAccount.empty();
                    glAccount.val(response.name);

                    getOutstandingInvoices(id, branch_id, null);
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

        function getOutstandingInvoices(customer_id, branch_id, invoiceData) {
            $.ajax({
                type: 'GET',
                url: "/finance/customer/getOutstandingInvoices",
                data: {
                    customer_id: customer_id,
                    branch_id: branch_id,
                },
                success: function(response) {
                    console.log(response);
                    var invoice = $('[id^="invoice_id_"]');
                    invoice.empty();
                    invoice.append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(response, function(key, val) {
                        invoice.append($("<option>", {
                            value: val.id,
                            text: val.invoice_no,
                            "data-invoice_date": val.invoice_date,
                            "data-due_amount": parseFloat(val.total_amount) - parseFloat(val
                                .paid_amount)
                        }));
                    });

                    if (invoiceData) {

                        $.each(invoiceData, function(index, entry) {
                            console.log('index', index);
                            if (entry.invoice_id) {
                                $('#invoice_id_' + index).val(entry.invoice_id);
                                $('#invoice_no_' + index).val(entry.invoice.invoice_no);
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        }

        function calculateBalanceAmount() {
            var index = $(this).attr('id').split('_amount_')[1];

            console.log('index', index);

            var due_amount = parseFloat($('#due_amount_' + index).val()) || 0;
            var paid_amount = parseFloat($('#paid_amount_' + index).val()) || 0;

            if (due_amount < paid_amount) {
                $('#paid_amount_' + index).val(due_amount);
                paid_amount = due_amount;
            }

            var balance_amount = due_amount - paid_amount;
            $('#balance_amount_' + index).val(balance_amount);

            calculateTotalGrossAmount();

        }

        function setInvoiceData() {
            var index = $(this).attr('id').split('_id_')[1];

            var invoice_date = $('#invoice_id_' + index + ' option:selected').data('invoice_date');
            var due_amount = $('#invoice_id_' + index + ' option:selected').data('due_amount');

            $('#invoice_date_' + index).val(invoice_date);
            $('#due_amount_' + index).val(due_amount.toFixed(2));

        }

        function calculateTotalGrossAmount() {
            var totalDueAmount = 0;
            var totalInvoicePaidAmount = 0;
            var totalBalanceAmount = 0;
            var totalOtherChargeAmount = 0;

            $('[id^="due_amount_"]').each(function() {
                var dueAmount = parseFloat($(this).val()) || 0;
                totalDueAmount += dueAmount;
            });

            $('[id^="paid_amount_"]').each(function() {
                var paidAmount = parseFloat($(this).val()) || 0;
                totalInvoicePaidAmount += paidAmount;
            });

            $('[id^="balance_amount_"]').each(function() {
                var balanceAmount = parseFloat($(this).val()) || 0;
                totalBalanceAmount += balanceAmount;
            });

            $('[id^="charges_amount_"]').each(function() {
                var otherChargeAmount = parseFloat($(this).val()) || 0;
                totalOtherChargeAmount += otherChargeAmount;
            });

            totalPaidAmount = totalInvoicePaidAmount + totalOtherChargeAmount;

            $('#total_outstanding').val(totalDueAmount.toFixed(2));
            $('#total_invoice_paid').val(totalInvoicePaidAmount.toFixed(2));
            $('#total_balance').val(totalBalanceAmount.toFixed(2));
            $('#total_other_charges').val(totalOtherChargeAmount.toFixed(2));
            $('#total_paid').val(totalPaidAmount.toFixed(2));
        }

        $(document).on('change', '[id^="paid_amount_"]', calculateBalanceAmount);
        $(document).on('change', '[id^="invoice_id_"]', setInvoiceData);
        $(document).on('change', '[id^="charges_amount_"]', calculateTotalGrossAmount);


        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/customer_receipt/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/customer_receipt/reject', id, 'reject');
        });

        function glAccountForCash(gl_id) {
            $.ajax({
                type: 'GET',
                url: "/finance/chart_of_account/getCashBankGlAccounts",
                success: function(response) {
                    console.log(response);
                    var glAccount = $('#gl_id');
                    glAccount.empty();
                    glAccount.append('<option value="">Select GL Account</option>');
                    $.each(response, function(index, option) {
                        glAccount.append('<option value="' + option.id + '">' + option.name +
                            '</option>');
                    });

                    console.log('gl_id', gl_id);
                    if (gl_id) {

                        glAccount.val(gl_id).select2();
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        }

        let rowCount2 = 1;

        function addRow2() {

            let newRow2 = $('.form-row2:first').clone();
            newRow2.find('label').remove();
            newRow2.find('select, input, span').each(function() {
                let id = $(this).attr('id');
                let name = $(this).attr('name');

                if (id) {
                    let newId = id.replace('_0', `_${rowCount2}`);
                    $(this).attr('id', newId);
                }

                if (name) {
                    $(this).attr('name', name);
                }

                $(this).val('');
                $(this).prop('checked', false);
            });

            $('#rows-container2').append(newRow2);

            newRow2.find('.js-select2').select2({
                placeholder: "Choose",
                allowClear: true
            });
            rowCount2++;
        }

        function removeRow2(row2) {
            if ($('.form-row2').length > 1) {
                row2.remove();
            }
        }

        $(document).on('click', '.add-row2', function() {
            addRow2();
        });

        $(document).on('click', '.remove-row2', function() {
            removeRow2($(this).closest('.form-row2'));
            $('.amount').trigger('keyup');
        });

        function cloneARow2(index) {
            let newRow2 = $('.form-row2:first').clone();
            // newRow.find('span').remove();
            newRow2.find('label').remove();
            newRow2.find('select, input').each(function() {
                let id = $(this).attr('id');
                if (id) {
                    let newId = id.replace('_0', `_${index}`);
                    $(this).attr('id', newId);
                }
                $(this).val('');
            });
            $('#rows-container2').append(newRow2);
            newRow2.find('.js-select2').select2({
                placeholder: "Choose",
                allowClear: true
            });
        }
    </script>
@endsection
