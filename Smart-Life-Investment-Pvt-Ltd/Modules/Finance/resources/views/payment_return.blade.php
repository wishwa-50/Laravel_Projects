@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.paymentreturn')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.paymentreturn')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Payment Return</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.payment_return.store') }}">
                        @csrf
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">From Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="from_date" id="from_date"
                                        placeholder="Date From">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">To Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="to_date" id="to_date"
                                        placeholder="Date From">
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.paymentreturn')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{-- @can('finance-finance-payment_return-create') --}}
                    {{-- <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                            data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Payment Return
                        </button>
                    </div> --}}
                    {{-- @endcan --}}
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="bank" class="form-label">Branch</label>
                                <select name="branch_id" id="branch_id" class="form-control js-select2">
                                    <option value="">ALL Branch</option>
                                    @foreach ($branches as $key => $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="bank" class="form-label">Banks</label>
                                <select name="bank" id="bank" class="form-control js-select2">
                                    <option value="">ALL Bank</option>
                                    @foreach ($banks as $key => $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="bank" class="form-label">Payment Types</label>
                                <select name="payment_type" id="payment_type" class="form-control js-select2">
                                    <option value="">ALL Payment Type</option>
                                    <option value="1">Other Payment</option>
                                    <option value="2">Supplier Payment</option>
                                    <option value="3">Supplier Advance Payment</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 align-self-end">
                            <div class="form-group">
                                <button type="button" class="btn btn-primary" id="search">Search
                                </button>
                            </div>
                        </div>

                    </div>
                    <br>
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Branch</th>
                                <th scope="col">Bank</th>
                                <th scope="col">Type</th>
                                <th scope="col">Voucher No</th>
                                <th scope="col">Description</th>
                                <th scope="col">Amount</th>
                                <th scope="col" style="width: 70px;">Action</th>
                                <th scope="col" style="width: 350px;">Reason<span class="text-danger"> *</span></th>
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
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: {
                    url: "{{ route('finance.payment_return.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.payment_type = $('#payment_type').val();
                        d.bank_id = $('#bank').val();
                        d.gl_id = $('#gl_id').val();
                    }
                },
                columns: [{
                        data: 'branch.name',
                        name: 'branch_id'
                    },
                    {
                        data: 'bank.bank_name',
                        name: 'bank_id'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'voucher_no',
                        name: 'voucher_no'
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
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'reason',
                        name: 'reason',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $(document).on('click', '.add-new', function(e) {
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.payment_return.store') }}');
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
                $('#from_date').val(data.from_date);
                $('#to_date').val(data.to_date);
                $('#bank_id').val(data.bank_id);
                $('#bank_account_id').val(data.bank_account_id);
                $('#system_bank_balance').val(data.system_bank_balance);
                $('#statement_balance').val(data.statement_balance);
                $('#difference').val(data.difference);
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
                $('#submitForm').attr('action', '{{ route('finance.payment_return.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#from_date').val(data.from_date);
                $('#to_date').val(data.to_date);
                $('#bank_id').val(data.bank_id);
                $('#bank_account_id').val(data.bank_account_id);
                $('#system_bank_balance').val(data.system_bank_balance);
                $('#statement_balance').val(data.statement_balance);
                $('#difference').val(data.difference);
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

        $('#bank_account_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/bank_accounts/getBankBalance/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#system_bank_balance').empty();
                    $("#system_bank_balance").val(result);
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $('#statement_balance').on('keyup', function(e) {
            e.preventDefault();
            var statement_balance = $(this).val();
            var system_bank_balance = $('#system_bank_balance').val();

            var difference = system_bank_balance - statement_balance;
            $("#difference").val(difference);
        });

        $(document).on('click', '.btn-return', function(e) {
            e.preventDefault();
            var ref_no = $(this).data('ref_no');
            var row = $(this).closest('tr');

            var table = $('.data-table').DataTable();
            var rowData = table.row(row).data();

            var branch_id = rowData['branch_id'];
            var bank_id = rowData['bank_id'];
            var gl_id = rowData['bank_id'];
            var amount = rowData['amount'];

            var reasonInput = row.find('.input-reason');
            var reason = reasonInput.val();

            if (!reason) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Reason',
                    text: "Please enter the reason to payment return.",
                });
            } else {
                $.ajax({
                    url: '{{ route('finance.payment_return.store') }}',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ref_no: ref_no,
                        reason: reason,
                        branch_id: branch_id,
                        bank_id: bank_id,
                        gl_id: gl_id,
                        amount: amount,
                    },
                    success: function(response) {
                        console.log(response);
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' +
                                '<p class="text-muted mx-4 mb-0">' + response.message + '</p>' +
                                '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary w-xs mb-1',
                            cancelButtonText: 'OK',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message;
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });
                        }
                    }
                });
            }
        });
    </script>
@endsection
