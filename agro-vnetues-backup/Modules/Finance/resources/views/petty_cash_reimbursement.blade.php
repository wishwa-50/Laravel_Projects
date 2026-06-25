@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.pettycashreimbursement')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.pettycashreimbursement')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Petty Cash Reimbursement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.petty_cash_reimbursement.store') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Payment Voucher No<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="voucher_no" name="voucher_no" value="{{ $voucher_no }}">
                                </div>
                            </div>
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Print Only Voucher</label>
                                    <input type="checkbox" id="is_print_only_voucher" name="is_print_only_voucher">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <table class="table table-striped table-bordered data-table1 w-100">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">Id</th>
                                        <th scope="col">Petty Cash Account</th>
                                        <th scope="col">Voucher No</th>
                                        <th scope="col">Branch</th>
                                        <th scope="col">Description </th>
                                        <th scope="col">Amount </th>
                                        <th scope="col">Status </th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_amount_span">Grand Total</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Grand Total"
                                        aria-describedby="total_amount_span" name="total_amount" id="total_amount"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Reimburse</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.pettycashreimbursement')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-petty_cash-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Reimburse Petty Cash
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Voucher Nos</th>
                                <th scope="col">Created By</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Status</th>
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

            $('#branch_id').change(function(e) {
                var id = $(this).val();
                var url = "{{ route('finance.petty_cash_reimbursement.petty_cash') }}";
                drawReimburseTable(id, url, null);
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

            $('#bank_account_id').change(function(e) {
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

            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.petty_cash_reimbursement.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'voucher_no',
                        name: 'voucher_no'
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                    {
                        data: 'created_date',
                        name: 'created_date'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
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

        function drawReimburseTable(id, url, reimburse_header_id) {
            var id = $('#branch_id').val();
            var table1 = $('.data-table1').DataTable({
                dom: '<"top">rt<"bottom"><"clear">',
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: url,
                    data: function(d) {
                        d.branch_id = id;
                        d.reimburse_header_id = reimburse_header_id;
                    }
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
                        data: 'petty_cash_account',
                        name: 'petty_cash_account'
                    },
                    {
                        data: 'voucher_no',
                        name: 'voucher_no'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                ],
                drawCallback: function(settings) {
                    calculateCheckedTotal();
                }

            });

            $(document).on('change', '.checkAll', function() {
                calculateCheckedTotal();
            });
        }

        function calculateCheckedTotal() {
            var total = 0;

            $('.checkAll:checked').each(function() {
                total += parseFloat($(this).data('amount')) || 0;
            });

            console.log('total', total);


            $('#total_amount').val(total.toFixed(2));
        }

        $(document).on('click', '.add-new', function(e) {
            $('#submitForm')[0].reset();
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.petty_cash_reimbursement.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#voucher_no').val(data.voucher_no);
                $('#branch_id').val(data.to_branch_id).select2();
                $('#bank_id').val(data.payment.bank_id).select2();
                $('#bank_account_id').val(data.payment.bank_account_id).select2();
                $('#payment_method').val(data.payment.payment_method).trigger('change');
                $('#cheque_id').val(data.payment.cheque_id).select2();
                $('#cheque_print_name').val(data.payment.cheque_print_name);
                $('#fund_transfer_to').val(data.payment.fund_transfer_to);
                $('#description').val(data.description);
                $('#total_amount').val(data.total_amount);
                var id = data.to_branch_id;
                var url = '{{ route('finance.petty_cash_reimbursement.petty_cash_edit') }}';
                drawReimburseTable(id, url, data.id);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').show();
                var data = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.petty_cash_reimbursement.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#voucher_no').val(data.voucher_no);
                $('#branch_id').val(data.to_branch_id).select2();
                $('#bank_id').val(data.payment.bank_id).select2();
                $('#bank_account_id').val(data.payment.bank_account_id).select2();
                $('#payment_method').val(data.payment.payment_method).trigger('change');
                $('#cheque_id').val(data.payment.cheque_id).select2();
                $('#cheque_print_name').val(data.payment.cheque_print_name);
                $('#fund_transfer_to').val(data.payment.fund_transfer_to);
                $('#description').val(data.description);
                $('#total_amount').val(data.total_amount);
                var id = data.to_branch_id;
                var url = '{{ route('finance.petty_cash_reimbursement.petty_cash_edit') }}';
                drawReimburseTable(id, url, data.id);

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });


        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/petty_cash_reimbursement/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/petty_cash_reimbursement/reject', id);
        });
    </script>
@endsection
