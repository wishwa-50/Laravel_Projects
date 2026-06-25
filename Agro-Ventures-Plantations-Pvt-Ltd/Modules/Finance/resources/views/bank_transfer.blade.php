@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.banktransfers')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.banktransfers')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal custom-modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
        aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Bank Transfer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.bank_transfer.store') }}">
                        @csrf
                        <div class="row">

                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">From Bank <span
                                            class="text-danger">*</span></label>
                                    <select name="from_bank_id" id="from_bank_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">From Bank Account<span
                                            class="text-danger">*</span></label>
                                    <select name="from_bank_account_id" id="from_bank_account_id"
                                        class="form-control js-select2">
                                        {{-- <option value="">Choose</option> --}}
                                        @foreach ($from_bank_account as $key => $bank_account)
                                            <option value="{{ $bank_account->id }}">
                                                {{ $bank_account->account_name . ' - ' . $bank_account->account_no }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">To Bank <span
                                            class="text-danger">*</span></label>
                                    <select name="to_bank_id" id="to_bank_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="-name" class="col-form-label">To Bank Branch<span
                                        class="text-danger">*</span></label>
                                <select name="bank_branch_id" id="bank_branch_id" class="form-control js-select2">
                                    <option value="">Choose</option>
                                    @foreach ($bank_branches as $key => $bank_branch)
                                        <option value="{{ $bank_branch->id }}">{{ $bank_branch->bank_branch_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">To Bank Account<span
                                            class="text-danger">*</span></label>
                                    <select name="to_bank_account_id" id="to_bank_account_id"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($bank_accounts as $key => $bank_account)
                                            <option value="{{ $bank_account->id }}">
                                                {{ $bank_account->account_name . ' - ' . $bank_account->account_no }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="amount" name="amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Reference <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="reference" name="reference">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="description" name="description">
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.banktransfers')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-bank_transfer-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Bank Transfer
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">From Bank Account</th>
                                <th scope="col">To Bank Account</th>
                                <th scope="col">Bank Branch</th>
                                <th scope="col">Amount </th>
                                <th scope="col">Description </th>
                                <th scope="col">Approved By</th>
                                <th scope="col">Approved At</th>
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
                ajax: "{{ route('finance.bank_transfer.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'from_bank_account.account_name',
                        name: 'from_bank_id'
                    },
                    {
                        data: 'to_bank_account.account_name',
                        name: 'to_bank_id'
                    },
                    {
                        data: 'bank_branch.bank_branch_name',
                        name: 'bank_branch_id'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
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
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.bank_transfer.store') }}');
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
                console.log(data);
                $('#from_bank_account_id').val(data.from_bank_account_id).select2();
                $('#to_bank_id').val(data.to_bank_id).select2();
                $('#bank_branch_id').val(data.bank_branch_id).select2();
                $('#to_bank_account_id').val(data.to_bank_account_id).select2();
                $('#amount').val(data.amount);
                $('#reference').val(data.reference);
                $('#description').val(data.description);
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
                $('#submitForm').attr('action', '{{ route('finance.bank_transfer.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#from_bank_id').select2('destroy');
                $('#from_bank_id').val(data.from_bank_id).select2();
                $('#to_bank_id').select2('destroy');
                $('#to_bank_id').val(data.to_bank_id).select2();
                $('#from_bank_account_id').val(data.from_bank_account_id).trigger('change');
                $('#to_bank_account_id').val(data.to_bank_account_id).trigger('change');
                $('#bank_branch_id').val(data.bank_branch_id).trigger('change');
                $('#amount').val(data.amount);
                $('#description').val(data.description);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/bank_transfer/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/bank_transfer/reject', id);
        });

        $('#from_bank_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            getBankAccountsByBank(id, 'from_bank_account_id');

        });

        $('#to_bank_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            getActiveBankBranchesByBank(id, 'bank_branch_id');
            getBankAccountsByBank(id, 'to_bank_account_id');

        });

        $('#bank_branch_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            getBankAccountsByBankBranch(id, 'to_bank_account_id');

        });

        function getActiveBankBranchesByBank(id, field) {
            $.ajax({
                url: '/admin/bank_accounts/getActiveBankBranchesByBank/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#' + field + '').empty();
                    $("#" + field + " ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result.bank_branches, function(key, val) {
                        $("#" + field + "").append($("<option />").val(val.id).text(val.bank_branch_code +
                            ' - ' + val.bank_branch_name));
                    });
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        }

        function getBankAccountsByBank(id, field) {
            $.ajax({
                url: '/admin/bank_accounts/getBankAccountsByBank/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#' + field + '').empty();
                    $("#" + field + " ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#" + field + "").append($("<option />").val(val.id).text(val.account_name +
                            ' - ' + val.account_no));
                    });
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        }

        function getBankAccountsByBankBranch(id, field) {
            $.ajax({
                url: '/admin/bank_accounts/getBankAccountsByBankBranch/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#' + field + '').empty();
                    $("#" + field + " ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#" + field + "").append($("<option />").val(val.id).text(val.account_name +
                            ' - ' + val.account_no));
                    });
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        }
    </script>
@endsection
