@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.supplieradvancepayments')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.supplieradvancepayments')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Supplier Advance Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.supplier_advance_payment.store') }}">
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
                                    <label for="-name" class="col-form-label">Voucher No.<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="voucher_no" name="voucher_no"
                                        value="{{ $voucher_no }}">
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
                                        {{-- <option value="1">Cash</option> --}}
                                        <option value="2">Fund Transfer</option>
                                        <option value="3">Cheque</option>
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
                                    <label for="-name" class="col-form-label">Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="amount" name="amount">
                                    <input type="hidden" class="form-control" id="outstanding" name="outstanding">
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.supplieradvancepayments')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-supplier_advance_payment-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Supplier Advance Payment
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
        $('#is_cash_cheque_print').change(function(e) {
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
            getCheques(id);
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
                ajax: "{{ route('finance.supplier_advance_payment.index') }}",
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
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.supplier_advance_payment.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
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
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#cheque_id').val(data.cheque_id).trigger('change');
                $('#cheque_print_name').val(data.cheque_print_name);
                $('#fund_transfer_to').val(data.fund_transfer_to);
                $('#amount').val(data.amount);
                $('#description').val(data.description);
                if (data.is_cash_cheque_print) {
                    $('#is_cash_cheque_print').prop('checked', true);
                }
                if (data.is_print_ac_payee) {
                    $('#is_print_ac_payee').prop('checked', true);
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
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.supplier_advance_payment.update', '') }}/' +
                    data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#bank_id').select2('destroy');
                $('#bank_id').val(data.bank_id).select2();
                $('#branch_id').select2('destroy');
                $('#branch_id').val(data.branch_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#cheque_id').val(data.cheque_id).trigger('change');
                $('#cheque_print_name').val(data.cheque_print_name);
                $('#fund_transfer_to').val(data.fund_transfer_to);
                $('#amount').val(data.amount);
                $('#description').val(data.description);
                $('#is_cash_cheque_print').val(data.is_cash_cheque_print);
                $('#is_print_ac_payee').val(data.is_print_ac_payee);
                if (data.is_cash_cheque_print) {
                    $('#is_cash_cheque_print').prop('checked', true);
                }
                if (data.is_print_ac_payee) {
                    $('#is_print_ac_payee').prop('checked', true);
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

        $('#branch_id').change(function(e) {
            $('#supplier_id').val('').change();
        });

        $('#supplier_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            var branch_id = $('#branch_id').val();

            $.ajax({
                url: '/finance/supplier_payment/getSupplierOutstanding',
                method: 'POST',
                data: {
                    supplier_id: id,
                    branch_id: branch_id,
                },
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#outstanding').val(result.amount);
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
            $('#cheque_print_name').val($(this).find('option:selected').data('name'));
        });

        $('#amount').on('keyup', function(e) {
            e.preventDefault();
            var amount = parseFloat($(this).val());
            var outstanding = parseFloat($('#outstanding').val());

            // if (amount >= outstanding) {
            //     Swal.fire({
            //         icon: 'warning',
            //         title: 'Wrong Amount',
            //         text: "Amount should be less than to Suppier Outstanding." + " Rs." + formatNumber(outstanding),
            //     });
            //     $(this).val('');
            // }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/supplier_advance_payment/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/supplier_advance_payment/reject', id);
        });
    </script>
@endsection
