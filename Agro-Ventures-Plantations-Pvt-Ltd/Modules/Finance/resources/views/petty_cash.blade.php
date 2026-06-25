@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.pettycash')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.pettycash')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Petty Cash</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.petty_cash.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Voucher No. <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="voucher_no" name="voucher_no"
                                        value="{{ $voucher_no }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Petty Cash Account <span
                                            class="text-danger">*</span></label>
                                    <select name="petty_cash_gl_id" id="petty_cash_gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($petty_cash_accounts as $key => $account)
                                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="description" name="description">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Payee <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="payee" name="payee">
                                </div>
                            </div>
                            <hr class="mt-3">
                            <div id="rows-container">
                                <div class="row form-row mb-3">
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
                                                @foreach ($pettyCashExpenseGls as $key => $gl)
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
                            <hr>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Balance</label>
                                    <input type="hidden" class="form-control" id="balance" name="balance">
                                    <input type="hidden" class="form-control" id="ini_balance">
                                    <input type="text" class="form-control" id="balance_text" readonly>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.pettycash')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-petty_cash-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Petty Cash
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">From Branch</th>
                                <th scope="col">Voucher No</th>
                                <th scope="col">Petty Cash Account</th>
                                <th scope="col">Description </th>
                                <th scope="col">Total Amount </th>
                                <th scope="col">Approved/Reject By</th>
                                <th scope="col">Approved/Reject At</th>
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
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.petty_cash.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'from_branch',
                        name: 'from_branch'
                    },
                    {
                        data: 'voucher_no',
                        name: 'voucher_no'
                    },
                    {
                        data: 'petty_cash_gl',
                        name: 'petty_cash_gl'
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

        $(document).on('click', '.add-new', function(e) {
            $('.plus-btn-div').show();
            $('#submitForm')[0].reset();
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.petty_cash.store') }}');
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
                $('.plus-btn-div').hide();
                $('#voucher_no').val(data.voucher_no);
                $('#petty_cash_gl_id').select2('destroy');
                $('#petty_cash_gl_id').val(data.petty_cash_gl_id).select2();
                $('#description').val(data.description);
                $('#payee').val(data.payee);
                $('#balance_text').val(data.balance);

                var entryCount = data.petty_cash_details.length;
                cloneRow(entryCount);

                $.each(data.petty_cash_details, function(index, entry) {
                    $('#to_branch_id_' + index).val(entry.to_branch_id);
                    $('#gl_id_' + index).val(entry.gl_id);
                    $('#amount_' + index).val(entry.amount);
                    $('#reference_' + index).val(entry.reference);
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
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.petty_cash.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#voucher_no').val(data.voucher_no);
                $('#petty_cash_gl_id').select2('destroy');
                $('#petty_cash_gl_id').val(data.petty_cash_gl_id).select2();
                $('#description').val(data.description);
                $('#payee').val(data.payee);
                $('#balance_text').val(data.balance);
                $('#balance').val(data.balance);
                $('#ini_balance').val(parseFloat(data.total_amount) + parseFloat(data.balance));

                var entryCount = data.petty_cash_details.length;
                cloneRow(entryCount);

                $.each(data.petty_cash_details, function(index, entry) {
                    $('#to_branch_id_' + index).val(entry.to_branch_id);
                    $('#gl_id_' + index).val(entry.gl_id);
                    $('#amount_' + index).val(entry.amount);
                    $('#reference_' + index).val(entry.reference);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/petty_cash/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/petty_cash/reject', id);
        });

        // $('#branch_id').change(function(e) {
        //     e.preventDefault();
        //     var branch_id = $(this).val();

        //     $.ajax({
        //         url: '/finance/petty_cash/getVoucherNo/' + branch_id,
        //         method: 'GET',
        //         dataType: 'json',
        //         success: function(result) {
        //             console.log(result);
        //             $('#voucher_no').val(result);
        //         }, 
        //         error: function(err) {
        //             console.log('error', err);
        //         }
        //     });

        //     getPettyCashAccount(branch_id);
        // });

        function getPettyCashAccount(branch_id) {
            $.ajax({
                url: '/finance/chart_of_account/getPettyCashAccount/' + branch_id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#petty_cash_gl_id').empty();
                    $("#petty_cash_gl_id").append($("<option />").val(result.id).text(result.name));
                    getGlAmount(result.id);
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        }

        $('#petty_cash_gl_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            getGlAmount(id);
        });

        function getGlAmount(gl_id) {
            $.ajax({
                url: '/finance/chart_of_account/getGlAmount/' + gl_id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    var amount = parseFloat($('#amount').val());
                    amount = isNaN(amount) ? 0 : amount;
                    var balance = result.amount - amount;
                    $('#balance').val(balance);
                    $('#balance_text').val(formatNumber(balance));
                    $('#ini_balance').val(result.amount);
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
            } else {
                balance = initialBalance - totalAmount;
                $('#balance').val(balance.toFixed(2));
                $('#balance_text').val(formatNumber(balance));
            }
        });
    </script>
@endsection
