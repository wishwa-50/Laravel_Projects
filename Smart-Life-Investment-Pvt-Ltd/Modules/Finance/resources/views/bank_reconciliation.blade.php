@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.bankreconcilation')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.bankreconcilation')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Bank Reconciliation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.bank_reconciliation.store') }}">
                        @csrf
                        <div class="row">

                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">From Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-altFormat="Y-m-d" data-provider="flatpickr" data-alt-input="true"
                                        name="from_date" id="from_date" placeholder="From Date">
                                </div>
                            </div> --}}

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">To Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-altFormat="Y-m-d" data-provider="flatpickr" data-alt-input="true"
                                        name="to_date" id="to_date" placeholder="To Date">
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-6">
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

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Account <span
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
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Ledger Balance</label>
                                    <input type="text" class="form-control" id="ledger_balance"
                                        name="ledger_balance" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">System Bank Balance</label>
                                    <input type="text" class="form-control" id="system_bank_balance"
                                        name="system_bank_balance" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Statement Balance<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="statement_balance"
                                        name="statement_balance">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Differnece</label>
                                    <input type="text" class="form-control" id="difference" name="difference" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Reconciled Amount</label>
                                    <input type="text" class="form-control" id="reconciled_amount" name="reconciled_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Balance</label>
                                    <input type="text" class="form-control" id="balance" name="balance" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <div class="card table-responsive">
                                    <div class="card-body">
                                        <table class="table table-striped table-bordered data-table1 w-100">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Description</th>
                                                    <th scope="col">Reference No.</th>
                                                    <th scope="col">Debit</th>
                                                    <th scope="col">Credit</th>
                                                    <th scope="col">Cheque No</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <div class="card table-responsive">
                                    <div class="card-body">
                                        <table class="table table-striped table-bordered data-table2 w-100">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Description</th>
                                                    <th scope="col">Reference No.</th>
                                                    <th scope="col">Debit</th>
                                                    <th scope="col">Credit</th>
                                                    <th scope="col">Cheque No</th>
                                                    <th scope="col">Reconciled</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.bankreconcilation')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-bank_reconciliation-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Bank Reconciliation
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
                                {{-- <th scope="col">From Date</th> --}}
                                <th scope="col">To Date</th>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.bank_reconciliation.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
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
                    // {
                    //     data: 'from_date',
                    //     name: 'from_date'
                    // },
                    {
                        data: 'to_date',
                        name: 'to_date'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });

            $('#bank_account_id').on('change', function($q) {
                var id = $(this).val();
                drawTransactionsTable(id);

                var to_date = $('#to_date').val();
                if (to_date) {
                    getBankBalanceToDate(id, to_date);
                }
            });
            
            $('#to_date').on('change', function($q) {  
                var to_date = $(this).val();
              
                var bank_account_id = $('#bank_account_id').val();
                if (bank_account_id) {
                    drawTransactionsTable(bank_account_id);
                    getBankBalanceToDate(bank_account_id, to_date);
                }
            });
        });



        function drawTransactionsTable(id) {
            $('.data-table2').hide();
            var table1 = $('.data-table1').DataTable({
                paging: false,
                searching: false,
                info: false,
                ordering: false,
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.bank_reconciliation.transactions') }}",
                    data: function(d) {
                        d.id = id;
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                    }
                },
                columns: [{
                        data: 'check_box',
                        name: 'check_box',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'reference_no',
                        name: 'reference_no'
                    },
                    {
                        data: 'debit',
                        name: 'debit'
                    },
                    {
                        data: 'credit',
                        name: 'credit'
                    },
                    {
                        data: 'cheque_no',
                        name: 'cheque_no'
                    }
                ],
                drawCallback: function(settings) {
                    calculateTotals();
                    $('.checkAll').on('change', function() {
                        calculateTotals();
                    });
                }
            });
            $('.data-table1').show();

        }

        function drawReconciliedTransactionsTable(id) {
            $('.data-table1').hide();
            var table1 = $('.data-table2').DataTable({
                paging: false,
                searching: false,
                info: false,
                ordering: false,
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.bank_reconciliation.reconcilied_transactions') }}",
                    data: function(d) {
                        d.id = id;
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'reference_no',
                        name: 'reference_no'
                    },
                    {
                        data: 'debit',
                        name: 'debit'
                    },
                    {
                        data: 'credit',
                        name: 'credit'
                    },
                    {
                        data: 'cheque_no',
                        name: 'cheque_no'
                    },
                    {
                        data: 'reconciled_status',
                        name: 'reconciled_status'
                    }
                ],
            });
            $('.data-table2').show();
        }

        function calculateTotals() {
            var totalDebit = 0;
            var totalCredit = 0;

            $('.checkAll:checked').each(function() {
                var row = $(this).closest('tr');

                var debit = parseFloat(row.find('td:eq(3)').text()) || 0;
                var credit = parseFloat(row.find('td:eq(4)').text()) || 0;

                totalDebit += debit;
                totalCredit += credit;
            });

            var systemAmount = totalDebit - totalCredit

            if (systemAmount != 0) {
                var totalSyteBalance = systemAmount;
                console.log(totalSyteBalance);
                $('#system_bank_balance').val(totalSyteBalance.toFixed(2));
                $('#statement_balance').trigger('keyup');
            }

            
        }

        $(document).on('click', '.add-new', function(e) {
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.bank_reconciliation.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
            $('.data-table1 tbody').empty();
            $('.data-table2').hide();
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#from_date').flatpickr({
                    defaultDate: data.from_date,
                });
                $('#to_date').flatpickr({
                    defaultDate: data.to_date,
                });
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).select2();
                $('#ledger_balance').val(data.ledger_balance);
                $('#system_bank_balance').val(data.system_bank_balance);
                $('#statement_balance').val(data.statement_balance);
                $('#difference').val(data.difference);
                var balance = parseFloat(data.system_bank_balance) - parseFloat(data.difference) - parseFloat(data.ledger_balance);
                $('#balance').val(balance.toFixed(2));
                $('#reconciled_amount').val(data.previous_reconcilied);
                drawReconciliedTransactionsTable(data.id);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.bank_reconciliation.update', '') }}/' + data
                .id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#from_date').flatpickr({
                    defaultDate: data.from_date,
                });
                $('#to_date').flatpickr({
                    defaultDate: data.to_date,
                });
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).select2();
                $('#ledger_balance').val(data.ledger_balance);
                $('#system_bank_balance').val(data.system_bank_balance);
                $('#statement_balance').val(data.statement_balance);
                $('#difference').val(data.difference);
                var balance = parseFloat(data.system_bank_balance) - parseFloat(data.difference) - parseFloat(data.ledger_balance);
                $('#balance').val(balance.toFixed(2));
                $('#reconciled_amount').val(data.previous_reconcilied);
                drawReconciliedTransactionsTable(data.id);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $('#bank_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/bank_accounts/getBankAccountsByBank/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#bank_account_id').empty();
                    $("#bank_account_id ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#bank_account_id").append($("<option />").val(val.id).text(val
                            .account_name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        function getBankBalanceToDate(id, to_date) {
            $.ajax({
                url: "{{ route('admin.bank_accounts.getBankBalanceToDate') }}",
                data: {
                    id: id,
                    to_date: to_date,
                },
                method: 'POST',
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    $('#ledger_balance').empty();
                    $("#ledger_balance").val(response.gl_amount.toFixed(2));
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
            getReconciledBalance(id, to_date);
        }

        function getReconciledBalance(id, to_date) {
            $.ajax({
                url: "{{ route('finance.bank_reconciliation.getReconciledBalance') }}",
                data: {
                    id: id,
                    to_date: to_date,
                },
                method: 'POST',
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    $('#reconciled_amount').empty();
                    $("#reconciled_amount").val(response.reconciled_amount.toFixed(2));
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        }

        $('#statement_balance').on('keyup', function(e) {
            e.preventDefault();
            var statement_balance = $(this).val();
            var system_bank_balance = $('#system_bank_balance').val();

            var difference = system_bank_balance - statement_balance;
            $("#difference").val(difference.toFixed(2));

            var balance = parseFloat(system_bank_balance) - parseFloat(difference) - parseFloat($('#ledger_balance').val());
            $('#balance').val(balance.toFixed(2));
        });
    </script>
@endsection
