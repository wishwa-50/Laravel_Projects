@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.otherreceipts')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.otherreceipts')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Other Receipt</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.other_receipt.store') }}">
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
                                    <label for="-name" class="col-form-label">Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="false" name="date" id="date" placeholder="Date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Received From <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="received_from" name="received_from">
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
                                    <label for="-name" class="col-form-label">GL Account <span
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
                                <div class="col-md-4">
                                    <div class="form-group text-center">
                                        <label for="type" class="col-form-label">GL Account <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="qty" class="col-form-label">Paid Amount <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                </div>

                            </div>
                        </div>
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <select name="credit_gl_id[]" id="credit_gl_id_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($creditGls as $key => $gl)
                                                <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-right" id="paid_amount_0"
                                            name="paid_amount[]">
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
                        <div class="row form-row mb-3">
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.otherreceipts')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-other_receipt-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Other Receipt
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Bank Account</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Received From</th>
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
                ajax: "{{ route('finance.other_receipt.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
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
                        data: 'received_from',
                        name: 'received_from'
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
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.other_receipt.store') }}');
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
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });

                $('#receipt_no').val(data.receipt_no);
                flatpickr("#date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.date,
                    maxDate: "today",
                });
                $('#received_from').val(data.received_from);
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#description').val(data.description);
                $('#total_paid').val(data.paid_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.details.length > 0) {
                    $('#credit_gl_id_0').val(data.details[0].gl_id);
                    $('#paid_amount_0').val(data.details[0].paid_amount);
                }

                $.each(data.details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#credit_gl_id_' + index).val(entry.gl_id);
                        $('#paid_amount_' + index).val(entry.paid_amount);
                    }
                });

                $('#rows-container .form-row').find('.js-select2').select2();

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
                $('#submitForm').attr('action', '{{ route('finance.other_receipt.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });

                $('#receipt_no').val(data.receipt_no);
                flatpickr("#date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.date,
                    maxDate: "today",
                });
                $('#received_from').val(data.received_from);
                $('#payment_method').val(data.payment_method).trigger('change');
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#description').val(data.description);
                $('#total_paid').val(data.paid_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.details.length > 0) {
                    $('#credit_gl_id_0').val(data.details[0].gl_id);
                    $('#paid_amount_0').val(data.details[0].paid_amount);
                }

                $.each(data.details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#credit_gl_id_' + index).val(entry.gl_id);
                        $('#paid_amount_' + index).val(entry.paid_amount);
                    }
                });

                $('#rows-container .form-row').find('.js-select2').select2();
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $('#payment_method').on("change", function(e) {
            e.preventDefault();
            var payment_method = $(this).val();
            if (payment_method == 'cash') {
                $('.bank').hide();
                glAccountForCash();
            } else if (payment_method == 'fund_transfer' || payment_method == 'cheque' || payment_method ==
                'card') {
                $('.bank').show();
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

        $('#client_id').on("change", function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                type: 'GET',
                url: "/finance/customer/getGlAccount/" + id,
                success: function(response) {
                    console.log(response);
                    var glAccount = $('#credit_gl_id');
                    glAccount.empty();
                    glAccount.append('<option selected value="' + response.id + '">' + response.name +
                        '</option>');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

        function calculateTotalGrossAmount() {
            var totalPaidAmount = 0;

            $('[id^="paid_amount_"]').each(function() {
                var paidAmount = parseFloat($(this).val()) || 0;
                totalPaidAmount += paidAmount;
            });

            $('#total_paid').val(totalPaidAmount.toFixed(2));
        }

        $(document).on('change', '[id^="paid_amount_"]', calculateTotalGrossAmount);

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/other_receipt/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/other_receipt/reject', id);
        });

        function glAccountForCash() {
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
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        }
    </script>
@endsection
