@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.fixedassetdisposal')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.fixedassetdisposal')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Fixed Asset Disposal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.fixed_asset_disposal.store') }}">
                        @csrf
                        <div class="row">
                            @if (auth()->user()->hasRole('super_admin'))
                                <div class="col-md-6">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Fixed Asset <span
                                            class="text-danger">*</span></label>
                                    <select name="fixed_asset_id" id="fixed_asset_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($fixedAssets as $key => $fixedAsset)
                                            <option value="{{ $fixedAsset->id }}">{{ $fixedAsset->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Disposal Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="disposal_date"
                                        id="disposal_date" placeholder="Disposal Date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Disposal Method <span
                                            class="text-danger">*</span></label>
                                    <select name="disposal_type" id="disposal_type" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="sold">Sold</option>
                                        <option value="donated">Donated</option>
                                        <option value="write_off">Write Off</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 sold" style="display: none;">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Sold Method <span
                                            class="text-danger">*</span></label>
                                    <select name="sold_method" id="sold_method" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="cash">Cash</option>
                                        <option value="bank">Bank</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 bank" style="display: none;">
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
                            <div class="col-md-6 bank" style="display: none;">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Account<span
                                            class="text-danger">*</span></label>
                                    <select name="bank_account_id" id="bank_account_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($bankAccounts as $key => $bankAccount)
                                            <option value="{{ $bankAccount->id }}">{{ $bankAccount->account_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 sold" style="display: none;">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Sold Gl Account<span
                                            class="text-danger">*</span></label>
                                    <select name="sold_gl_id" id="sold_gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 donated" style="display: none;">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Donation Gl Account<span
                                            class="text-danger">*</span></label>
                                    <select name="donation_expense_gl_id" id="donation_expense_gl_id"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($donationGls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 write_off" style="display: none;">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Loss on Disposal Gl Account<span
                                            class="text-danger">*</span></label>
                                    <select name="loss_on_disposal_gl_id" id="loss_on_disposal_gl_id"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($lossOnDisposalGls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Disposal Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="disposal_amount"
                                        name="disposal_amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Disposal Reason <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="disposal_reason"
                                        name="disposal_reason">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn"
                                id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.fixedassetdisposal')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-fixed_asset_disposal-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Fixed Asset Disposal
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table w-100">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                {{-- <th scope="col">Branch</th> --}}
                                <th scope="col">Fixed Asset</th>
                                <th scope="col">Disposal Date </th>
                                <th scope="col">Disposal Amount</th>
                                <th scope="col">Disposal Type</th>
                                <th scope="col">Reason</th>
                                <th scope="col">Approved/Reject By</th>
                                <th scope="col">Approved/Reject At</th>
                                <th scope="col">Status</th>
                                <th scope="col" style="width: 200px;">Action</th>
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
            flatpickr("#disposal_date", {
                altInput: false,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                defaultDate: "{{ date('Y-m-d') }}",
                maxDate: "today",
            });

            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.fixed_asset_disposal.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    // {
                    //     data: 'branch',
                    //     name: 'branch'
                    // },
                    {
                        data: 'fixed_asset',
                        name: 'fixedAsset.name'
                    },
                    {
                        data: 'disposal_date',
                        name: 'disposal_date'
                    },
                    {
                        data: 'disposal_amount',
                        name: 'disposal_amount'
                    },
                    {
                        data: 'disposal_type',
                        name: 'disposal_type'
                    },
                    {
                        data: 'disposal_reason',
                        name: 'disposal_reason'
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
            $('#submitForm').attr('action', '{{ route('finance.fixed_asset_disposal.store') }}');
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
                $('#fixed_asset_id').val(data.fixed_asset_id).select2();
                $('#disposal_date').flatpickr({
                    defaultDate: data.disposal_date,
                });
                $('#disposal_type').val(data.disposal_type).trigger('change');
                $('#sold_method').val(data.sold_method).trigger('change');
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).select2();
                $('#sold_gl_id').val(data.sold_gl_id).select2();
                $('#donation_expense_gl_id').val(data.donation_expense_gl_id).select2();
                $('#loss_on_disposal_gl_id').val(data.loss_on_disposal_gl_id).select2();
                $('#disposal_amount').val(data.disposal_amount);
                $('#disposal_reason').val(data.disposal_reason);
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
                $('#submitForm').attr('action', '{{ route('finance.fixed_asset_disposal.update', '') }}/' + data
                    .id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#fixed_asset_id').val(data.fixed_asset_id).select2();
                $('#disposal_date').flatpickr({
                    defaultDate: data.disposal_date,
                });
                $('#disposal_type').val(data.disposal_type).trigger('change');
                $('#sold_method').val(data.sold_method).trigger('change');
                $('#bank_id').val(data.bank_id).select2();
                $('#bank_account_id').val(data.bank_account_id).select2();
                $('#sold_gl_id').val(data.sold_gl_id).select2();
                $('#donation_expense_gl_id').val(data.donation_expense_gl_id).select2();
                $('#loss_on_disposal_gl_id').val(data.loss_on_disposal_gl_id).select2();
                $('#disposal_amount').val(data.disposal_amount);
                $('#disposal_reason').val(data.disposal_reason);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/fixed_asset_disposal/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/fixed_asset_disposal/reject', id);
        });

        $(document).on('change', '#disposal_type', function() {
            var selectedValue = $(this).val();
            if (selectedValue === 'sold') {
                $('.sold').show();
                $('.donated').hide();
                $('.write_off').hide();
                $('#donation_expense_gl_id').val('').select2();
                $('#loss_on_disposal_gl_id').val('').select2();
            } else if (selectedValue === 'donated') {
                $('.donated').show();
                $('.sold').hide();
                $('.write_off').hide();
                $('.bank').hide();
                $('#loss_on_disposal_gl_id').val('').select2();
                $('#sold_gl_id').val('').select2();
            } else if (selectedValue === 'write_off') {
                $('.write_off').show();
                $('.sold').hide();
                $('.donated').hide();
                $('.bank').hide();
                $('#donation_expense_gl_id').val('').select2();
                $('#sold_gl_id').val('').select2();
            } else {
                $('.sold, .donated, .write_off').hide();
                $('#donation_expense_gl_id').val('').select2();
                $('#loss_on_disposal_gl_id').val('').select2();
                $('#sold_gl_id').val('').select2();
            }
        });

        $(document).on('change', '#sold_method', function() {
            var selectedValue = $(this).val();
            if (selectedValue === 'cash') {
                $('.bank').hide();
                glAccountForCash();
            } else if (selectedValue === 'bank') {
                $('.bank').show();
            } else {
                $('.bank').hide();
            }
        });

        function glAccountForCash() {
            $.ajax({
                type: 'GET',
                url: "/finance/chart_of_account/getCashBankGlAccounts",
                success: function(response) {
                    console.log(response);
                    var glAccount = $('#sold_gl_id');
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
                    var glAccount = $('#sold_gl_id');
                    glAccount.empty();
                    glAccount.append('<option selected value="' + response.id + '">' + response.name +
                        '</option>');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });
    </script>
@endsection
