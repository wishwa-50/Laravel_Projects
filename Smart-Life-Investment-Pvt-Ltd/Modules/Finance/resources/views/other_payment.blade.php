@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.otherpayments')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.otherpayments')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Other Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.other_payment.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Voucher No<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="voucher_no" name="voucher_no" value="{{ $voucher_no }}">
                                </div>
                            </div>
                            <div class="col-md-4">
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
                            <div class="col-md-4">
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
                            <hr class="mt-3">
                            <div id="rows-container">
                                <div class="row form-row mb-3 mt-3">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">Branch <span
                                                    class="text-danger">*</span></label>
                                            <select name="to_branch_id[]" id="to_branch_id_0" class="form-control">
                                                <option value="">Choose</option>
                                                @foreach ($branches as $key => $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">GL Account <span
                                                    class="text-danger">*</span></label>
                                            <select name="gl_id[]" id="gl_id_0" class="form-control">
                                                <option value="">Choose</option>
                                                @foreach ($gls as $key => $gl)
                                                    <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                                @endforeach
                                            </select>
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
                                            <label for="-name" class="col-form-label">Description</label>
                                            <input type="text" class="form-control" id="reference_0" name="reference[]">
                                        </div>
                                    </div>
                                    <div class="col-md-1 plus-btn-div my-2">
                                        <div class="form-group">
                                            <label for="" class="col-form-label"> </label>
                                            <button type="button" class="btn btn-success btn-sm add-row">+</button>
                                            <button type="button" class="btn btn-danger btn-sm remove-row">-</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Payment method <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_method" id="payment_method" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        {{-- <option value="1">Cash</option> --}}
                                        <option value="2">Fund Transfer</option>
                                        <option value="3">Cheque</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 cheque">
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
                            <div class="col-md-6 cheque">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cheque Print Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cheque_print_name"
                                        name="cheque_print_name">
                                </div>
                            </div>
                            <div class="col-md-6 fund_transfer">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Fund Transfer To <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="fund_transfer_to"
                                        name="fund_transfer_to">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Narration</label>
                                    <input type="text" class="form-control" id="description" name="description">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Total Payment</label>
                                    <input type="text" class="form-control" id="total_payment" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 balance">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Balance</label>
                                    <input type="hidden" class="form-control" id="balance" name="balance">
                                    <input type="hidden" class="form-control" id="ini_balance">
                                    <input type="text" class="form-control" id="balance_text" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row cheque">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cheque Print </label>
                                    <input type="checkbox" id="is_cash_cheque_print" name="is_cash_cheque_print">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Print A/C Payee</label>
                                    <input type="checkbox" id="is_print_ac_payee" name="is_print_ac_payee">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Print Only Voucher</label>
                                    <input type="checkbox" id="is_print_only_voucher" name="is_print_only_voucher">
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.otherpayments')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-other_payment-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Other Payment
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Bank</th>
                                <th scope="col">Bank Account</th>
                                <th scope="col">Reference</th>
                                <th scope="col">Description </th>
                                <th scope="col">Payment Method </th>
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
        $('#is_cash_cheque_print').change(function(e) {
            if ($(this).is(':checked')) {
                $(this).val(1);
                $('#is_print_only_voucher').prop('checked', false);
            } else
                $(this).val(0);
        });

        $('#is_print_ac_payee').change(function(e) {
            if ($(this).is(':checked')) {
                $(this).val(1);
            } else
                $(this).val(0);
        });

        $('#is_print_only_voucher').change(function(e) {
            if ($(this).is(':checked')) {
                $(this).val(1);
                $('#is_cash_cheque_print').prop('checked', false);
                $('#is_print_ac_payee').prop('checked', false);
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

        $('#payment_method').on('change', function(e) {
            if ($(this).val() == 3) {
                $('.cheque').show();
                $('.fund_transfer').hide();
            } else if ($(this).val() == 2) {
                $('.fund_transfer').show();
                $('.cheque').hide();
            } else {
                $('.fund_transfer').hide();
                $('.cheque').hide();
            }
        })

        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.other_payment.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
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
                        data: 'ref_no',
                        name: 'ref_no'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'payment_method',
                        name: 'payment_method'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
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
            $('.balance').show();
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.other_payment.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                $('.plus-btn-div').hide();
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#bank_id').select2('destroy');
                $('#bank_id').val(data.bank_id).select2();
                $('#branch_id').select2('destroy');
                $('#branch_id').val(data.branch_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#cheque_id').val(data.cheque_id).trigger('change');
                $('#cheque_print_name').val(data.cheque_print_name);
                $('#fund_transfer_to').val(data.fund_transfer_to);
                $('#description').val(data.description);

                var entryCount = data.other_payment_details.length;
                cloneRow(entryCount);

                $.each(data.other_payment_details, function(index, entry) {
                    $('#to_branch_id_' + index).val(entry.to_branch_id);
                    $('#gl_id_' + index).val(entry.gl_id);
                    $('#amount_' + index).val(entry.amount);
                    $('#reference_' + index).val(entry.reference);
                });

                $('#total_payment').val(parseFloat(data.amount).toFixed(2));
                $('.balance').hide();

                if (data.is_cash_cheque_print) {
                    $('#is_cash_cheque_print').prop('checked', true);
                }
                if (data.is_print_ac_payee) {
                    $('#is_print_ac_payee').prop('checked', true);
                }
                if (data.is_print_only_voucher) {
                    $('#is_print_only_voucher').prop('checked', true);
                }
                if (data.payment_method == 3) {
                    $('.cheque').show();
                } else {
                    $('.cheque').hide();
                }
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.plus-btn-div').show();
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.other_payment.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#bank_id').select2('destroy');
                $('#bank_id').val(data.bank_id).select2();
                $('#branch_id').select2('destroy');
                $('#branch_id').val(data.branch_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#cheque_id').val(data.cheque_id).trigger('change');
                $('#cheque_print_name').val(data.cheque_print_name);
                $('#fund_transfer_to').val(data.fund_transfer_to);
                $('#description').val(data.description);

                var entryCount = data.other_payment_details.length;
                cloneRow(entryCount);

                $.each(data.other_payment_details, function(index, entry) {
                    $('#to_branch_id_' + index).val(entry.to_branch_id);
                    $('#gl_id_' + index).val(entry.gl_id);
                    $('#amount_' + index).val(entry.amount);
                    $('#reference_' + index).val(entry.reference);
                });

                $('#total_payment').val(parseFloat(data.amount).toFixed(2));
                $('.balance').show();

                if (data.is_cash_cheque_print) {
                    $('#is_cash_cheque_print').prop('checked', true);
                }
                if (data.is_print_ac_payee) {
                    $('#is_print_ac_payee').prop('checked', true);
                }
                if (data.is_print_only_voucher) {
                    $('#is_print_only_voucher').prop('checked', true);
                }
                if (data.payment_method == 3) {
                    $('.cheque').show();
                } else {
                    $('.cheque').hide();
                }
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/other_payment/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/other_payment/reject', id, 'reject');
        });

        $('#bank_account_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            getBankAmount(id);
            getCheques(id);
        });

        function getBankAmount(bank_account_id) {
            $.ajax({
                url: '/admin/bank_accounts/getBankBalance/' + bank_account_id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    var balance = result;
                    $('#balance').val(balance);
                    $('#balance_text').val(formatNumber(balance));
                    $('#ini_balance').val(result);
                },
                error: function(err) {
                    console.log('error', err);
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


        $(document).on('keyup', '.amount', function(e) {
            e.preventDefault();
            console.log($(this).val());
            var initialBalance = parseFloat($('#ini_balance').val());
            var totalAmount = 0;
            console.log(initialBalance);
            $('.amount').each(function() {
                var amount = parseFloat($(this).val()) || 0;
                totalAmount += amount;
            });
            console.log(totalAmount);
            initialBalance = isNaN(initialBalance) ? 0 : initialBalance;
            totalAmount = isNaN(totalAmount) ? 0 : totalAmount;
            var balance = initialBalance;
            if (totalAmount > balance) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Amount',
                    text: "The amount should be less than or equal to the balance.",
                });

                $(this).val('');
                totalAmount = 0;
                $('.amount').each(function() {
                    var amount = parseFloat($(this).val()) || 0;
                    totalAmount += amount;
                });
                balance = initialBalance - totalAmount;
                $('#balance').val(balance.toFixed(2));
                $('#balance_text').val(formatNumber(balance));
                $('#total_payment').val(totalAmount.toFixed(2));
            } else {
                balance = initialBalance - totalAmount;
                $('#balance').val(balance.toFixed(2));
                $('#balance_text').val(formatNumber(balance));
                $('#total_payment').val(totalAmount.toFixed(2));
            }
        });
    </script>
@endsection
