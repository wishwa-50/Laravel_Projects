@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.supplierpayments')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.supplierpayments')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Supplier Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.supplier_payment.store') }}">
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
                                    <label for="-name" class="col-form-label">Voucher No<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="voucher_no" name="voucher_no"
                                        value="{{ $voucher_no }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Supplier <span
                                            class="text-danger">*</span></label>
                                    <select name="supplier_id" id="supplier_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($suppliers as $key => $supplier)
                                            <option value="{{ $supplier->id }}" data-name="{{ $supplier->name }}">
                                                {{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Payment method <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_method" id="payment_method" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="1">Cash</option>
                                        <option value="2">Fund Transfer</option>
                                        <option value="3">Cheque</option>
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
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="amount_text" readonly>
                                    <input type="hidden" class="form-control" id="amount" name="amount">
                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Credit GL Account <span
                                            class="text-danger">*</span></label>
                                    <select name="gl_id" id="gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description <span
                                        class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="description" name="description">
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
                        <hr>
                        <div class="row mt-3">
                            <table class="table table-striped table-bordered data-table1 w-100 small">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th scope="col">Id</th>
                                        <th scope="col">Supplier</th>
                                        <th scope="col">GRN No</th>
                                        <th scope="col">Bill No</th>
                                        <th scope="col">Due Amount</th>
                                        <th scope="col">Paid Amount</th>
                                        <th scope="col">Balance Amount</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <hr>
                        <div class="row form-row mb-3">
                            <div class="col-md-4 d-none">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_advance_amount_span">Advance
                                            Amount</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Adavnce Amount"
                                        aria-describedby="total_advance_amount_span" name="total_advance_amount"
                                        id="total_advance_amount" readonly>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="balance_advance_amount_span">Advance Amount
                                            Balance</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Adavnce Amount"
                                        aria-describedby="balance_advance_amount_span" name="balance_advance_amount"
                                        id="balance_advance_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_due_amount_span">Total Due Amount</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Due Amount"
                                        aria-describedby="total_due_amount_span" name="total_due_amount"
                                        id="total_due_amount" readonly>
                                </div>
                            </div>
                            {{-- <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_grn_paid_span">Total Paid <span
                                                class="text-danger">*</span></span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Paid"
                                        aria-describedby="total_grn_paid_span" name="total_grn_paid" id="total_grn_paid"
                                        value="0" readonly>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_other_charges_span">Other Charges</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Other Charges"
                                        aria-describedby="total_other_charges_span" name="total_other_charges"
                                        id="total_other_charges" readonly>
                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_paid_span">Total Paid <span
                                                class="text-danger">*</span></span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Paid"
                                        aria-describedby="total_paid_span" name="total_paid" id="total_paid"
                                        value="0" readonly>
                                    <input type="hidden" name="sum_of_paid_amount" id="sum_of_paid_amount"
                                        value="0">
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.supplierpayments')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-supplier_payment-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Supplier Payment
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Branch</th>
                                <th scope="col">payment Method</th>
                                <th scope="col">Bank</th>
                                <th scope="col">Bank Account</th>
                                <th scope="col">Supplier</th>
                                <th scope="col">Reference</th>
                                <th scope="col">Description </th>
                                <th scope="col">Amount </th>
                                <th scope="col">Approved/ Reject/ Return By</th>
                                <th scope="col">Approved/ Reject/ Return At</th>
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
        $('.cheque').hide();
        $('.fund_transfer').hide();
        $('.data-table1').hide();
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
            $.ajax({
                type: 'GET',
                url: "/admin/bank_accounts/getBankAccountsByBank/" + id,
                success: function(response) {
                    var bankAccount = $('#bank_account_id');
                    bankAccount.empty();
                    bankAccount.append('<option value="">Select Bank Account</option>');
                    $.each(response, function(index, option) {
                        bankAccount.append('<option value="' + option.id + '">' +
                            option.account_name + '-' + option.account_no + '</option>');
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
                    var glAccount = $('#gl_id');
                    glAccount.empty();
                    glAccount.append('<option selected value="' + response.id + '">' + response.name +
                        '</option>');
                    getCheques(id);
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                },
            });
        });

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
            if ($(this).val() == 1) {
                $('.bank').hide();
                $('.cheque').hide();
                $('.fund_transfer').hide();
                glAccountForCash();
            } else if ($(this).val() == 3) {
                $('.bank').show();
                $('.cheque').show();
                $('.fund_transfer').hide();
            } else if ($(this).val() == 2) {
                $('.bank').show();
                $('.fund_transfer').show();
                $('.cheque').hide();
            } else {
                $('.bank').hide();
                $('.fund_transfer').hide();
                $('.cheque').hide();
            }
            $('#bank_id').val('').trigger('change');
            $('#bank_account_id').val('').trigger('change');
            $('#gl_id').val('').trigger('change');
        })

        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.supplier_payment.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'payment_method',
                        name: 'payment_method'
                    },
                    {
                        data: 'bank',
                        name: 'bank'
                    },
                    {
                        data: 'bank_account',
                        name: 'bank_account'
                    },
                    {
                        data: 'supplier',
                        name: 'supplier'
                    },
                    {
                        data: 'ref_no',
                        name: 'ref_no'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount',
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
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.supplier_payment.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
            $('.data-table1').hide();
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#bank_id').val(data.bank_id).select2();
                $('#branch_id').val(data.branch_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#gl_id').val(data.gl_id).select2();
                $('#supplier_id').val(data.supplier_id).select2();
                $('#payment_method').val(data.payment_method).select2();
                $('#cheque_id').val(data.cheque_id).trigger('change');
                $('#cheque_print_name').val(data.cheque_print_name);
                $('#fund_transfer_to').val(data.fund_transfer_to);
                $('#total_due_amount').val(data.due_amount);
                $('#total_paid').val(data.paid_amount);
                $('#total_balance').val(data.balance_amount);
                $('#description').val(data.description);
                $('#is_cash_cheque').val(data.is_cash_cheque);
                $('#is_print_ac_payee').val(data.is_print_ac_payee);
                if (data.is_cash_cheque) {
                    $('#is_cash_cheque').prop('checked', true);
                }
                if (data.is_print_ac_payee) {
                    $('#is_print_ac_payee').prop('checked', true);
                }
                if (data.payment_method == 1) {
                    $('.bank').hide();
                    $('.cheque').hide();
                    $('.fund_transfer').hide();
                    glAccountForCash();
                } else if (data.payment_method == 3) {
                    $('.bank').show();
                    $('.cheque').show();
                    $('.fund_transfer').hide();
                } else if (data.payment_method == 2) {
                    $('.bank').show();
                    $('.fund_transfer').show();
                    $('.cheque').hide();
                } else {
                    $('.bank').hide();
                    $('.fund_transfer').hide();
                    $('.cheque').hide();
                }
                glAccountForCash(data.gl_id);
                var url = '/finance/supplier_payment/getSupplierPaymentDetails';
                supplierOutstandingInvoices(data.supplier_id, data.branch_id, url, data.id);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.supplier_payment.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#bank_id').select2('destroy');
                $('#bank_id').val(data.bank_id).select2();
                $('#branch_id').val(data.branch_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#gl_id').val(data.gl_id).select2();
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#payment_method').val(data.payment_method).select2();
                $('#cheque_id').val(data.cheque_id).trigger('change');
                $('#cheque_print_name').val(data.cheque_print_name);
                $('#fund_transfer_to').val(data.fund_transfer_to);
                $('#total_due_amount').val(data.due_amount);
                $('#total_paid').val(data.paid_amount);
                $('#total_balance').val(data.balance_amount);
                $('#description').val(data.description);
                $('#is_cash_cheque').val(data.is_cash_cheque);
                $('#is_print_ac_payee').val(data.is_print_ac_payee);
                if (data.is_cash_cheque) {
                    $('#is_cash_cheque').prop('checked', true);
                }
                if (data.is_print_ac_payee) {
                    $('#is_print_ac_payee').prop('checked', true);
                }
                if (data.payment_method == 1) {
                    $('.bank').hide();
                    $('.cheque').hide();
                    $('.fund_transfer').hide();
                    glAccountForCash();
                } else if (data.payment_method == 3) {
                    $('.bank').show();
                    $('.cheque').show();
                    $('.fund_transfer').hide();
                } else if (data.payment_method == 2) {
                    $('.bank').show();
                    $('.fund_transfer').show();
                    $('.cheque').hide();
                } else {
                    $('.bank').hide();
                    $('.fund_transfer').hide();
                    $('.cheque').hide();
                }
                glAccountForCash(data.gl_id);
                var url = '/finance/supplier_payment/getSupplierOutstandingInvoices';
                supplierOutstandingInvoices(data.supplier_id, data.branch_id, url, null, 'edit', data);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $('#branch_id').change(function(e) {
            $('#supplier_id').select2('destroy');
            $('#supplier_id').val('').select2();
            $('#amount_text').val('');
            $('#amount').val('');
        });

        $('#supplier_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            var branch_id = $('#branch_id').val();

            $.ajax({
                url: '/finance/supplier_payment/getSupplierOutstanding',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    supplier_id: id,
                    branch_id: branch_id,
                },
                dataType: 'json',
                success: function(result) {
                    $('#total_advance_amount').val(result.advance_payment);
                    $('#balance_advance_amount').val(result.advance_payment);
                    var url = '/finance/supplier_payment/getSupplierOutstandingInvoices';
                    supplierOutstandingInvoices(id, branch_id, url);
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
            $('#cheque_print_name').val($(this).find('option:selected').data('name'));
        });

        function supplierOutstandingInvoices(id, branch_id, url, payment_id = null, type = null, data = null) {
            var table1 = $('.data-table1').DataTable({
                dom: '<"top"r>t<"bottom"><"clear">',
                destroy: true,
                processing: true,
                serverSide: true,
                orderable: false,
                searchable: false,
                pageLength: -1,
                lengthChange: false,
                ajax: {
                    url: url,
                    data: {
                        supplier_id: id,
                        payment_id: payment_id,
                        branch_id: branch_id,
                    },
                },
                columns: [{
                        data: 'check_box',
                        name: 'check_box',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'supplier',
                        name: 'supplier'
                    },
                    {
                        data: 'grn_no',
                        name: 'grn_no'
                    },
                    {
                        data: 'bill_no',
                        name: 'bill_no'
                    },
                    {
                        data: 'due_amount',
                        name: 'due_amount'
                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount'
                    },
                    {
                        data: 'balance_amount',
                        name: 'balance_amount'
                    },
                ],

            });
            $('.data-table1').show();
            if (type == 'edit') {
                createDataTable(data);
            }
        }

        function createDataTable(data) {
            console.log(data);

            $('.checkAll').each(function() {
                var id = $(this).val();
                console.log('.checkAll id', id);
                console.log('.checkAll data', data);

                if (data.details.some(item => item.grn_id === id)) {
                    $(this).prop('checked', true);
                    $(this).closest('tr').find('.paid_amount').val(data.details.find(item => item.grn_id === id)
                        .paid_amount);
                    $(this).closest('tr').find('.balance_amount').val(data.details.find(item => item.grn_id === id)
                        .balance_amount);
                }
            });
        }

        $(document).on("change", ".paid_amount", function() {
            let paidAmount = parseFloat($(this).val()) || 0;
            let row = $(this).closest("tr");
            let dueAmount = parseFloat(row.find(".balance_amount").data("due"));

            let balanceAmount = dueAmount - paidAmount;
            if (balanceAmount < 0) {
                alert("Paid amount cannot be greater than due amount");
                $(this).val(dueAmount);
                balanceAmount = 0;
            }
            row.find(".balance_amount").val(balanceAmount.toFixed(2));
            calculateTotal();
        });

        $(document).ready(function() {
            let totalAmount = 0;

            $(document).on('change', '.checkAll', function() {
                let row = $(this).closest("tr");
                let paid_amount_row = row.find(".paid_amount");
                let balance_amount_row = row.find(".balance_amount");
                let dueAmount = parseFloat(row.find(".balance_amount").data("due"));
                if ($(this).is(':checked')) {
                    paid_amount_row.attr('disabled', false);
                    balance_amount_row.attr('disabled', false);
                } else {
                    paid_amount_row.attr('disabled', true);
                    paid_amount_row.val('');
                    balance_amount_row.attr('disabled', true);
                    balance_amount_row.val(dueAmount);
                }
                calculateTotal();
            });

        });

        function calculateTotal() {
            totalDueAmount = 0;
            totalBalanceAmount = 0;
            totalPaidAmount = 0;
            balanceAdvanceAmount = 0;
            $('.checkAll').each(function() {
                totalDueAmount += (parseFloat($(this).data('amount')) - parseFloat($(this).data(
                    'return_amount'))) || 0;
            });
            // $('.balance_amount').each(function() {
            //     totalBalanceAmount += parseFloat($(this).val()) || 0;
            // });
            $('.paid_amount').each(function() {
                totalPaidAmount += parseFloat($(this).val()) || 0;
            });

            var advanceAmount = $('#total_advance_amount').val() || 0;
            balanceAdvanceAmount = advanceAmount - totalPaidAmount;
            if (balanceAdvanceAmount < 0) {
                $('#balance_advance_amount').val(0);
            } else {
                $('#balance_advance_amount').val(balanceAdvanceAmount.toFixed(2));
            }

            $('#sum_of_paid_amount').val(totalPaidAmount);

            totalPaidAmount -= advanceAmount;
            if (totalPaidAmount < 0) {
                totalPaidAmount = 0;
            }

            totalBalanceAmount = totalDueAmount - advanceAmount - totalPaidAmount;
            $('#total_due_amount').val(totalDueAmount.toFixed(2));
            $('#total_balance').val(totalBalanceAmount.toFixed(2));
            $('#total_paid').val(totalPaidAmount.toFixed(2));
        }


        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/supplier_payment/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/supplier_payment/reject', id, 'reject');
        });
    </script>
@endsection
