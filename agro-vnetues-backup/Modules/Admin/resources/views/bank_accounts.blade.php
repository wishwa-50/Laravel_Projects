@extends('layouts.master')
@section('title')
    Bank Accounts
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Finance
        @endslot
        @slot('title')
            Bank Accounts
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade createModel" data-bs-backdrop="static" id="bankAccountModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Bank Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.bank_accounts.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank : <span class="text-danger">
                                            *</span></label>
                                    <select name="bank" id="bank" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_code }}
                                                - {{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Code : <span class="text-danger">
                                            *</span></label>
                                    <input type="text" class="form-control" id="bank_code" name="bank_code"
                                        placeholder="Bank Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Branch : <span class="text-danger">
                                            *</span></label>
                                    <select name="bank_branch" id="bank_branch" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        {{--                                        @foreach ($bank_branches as $item) --}}
                                        {{--                                            <option value="{{ $item->id }}">{{ $item->bank_branch_name }}</option> --}}
                                        {{--                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Branch Code : <span
                                            class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" id="bank_branch_code" name="bank_branch_code"
                                        placeholder="Bank Branch Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Account Type : <span class="text-danger">
                                            *</span></label>
                                    <select name="account_type" id="account_type" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="saving">Saving</option>
                                        <option value="current">Current</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Minimum Balance : <span
                                            class="text-danger"> *</span></label>
                                    <input type="number" class="form-control" id="withdraw_limit" name="withdraw_limit"
                                        placeholder="Minimum Balance">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Account Name : <span class="text-danger">
                                            *</span></label>
                                    <input type="text" class="form-control" id="account_name" name="account_name"
                                        placeholder="Bank Account Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Account No. : <span class="text-danger">
                                            *</span></label>
                                    <input type="text" class="form-control" id="account_no" name="account_no"
                                        placeholder="Account No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Visible Product <span
                                            class="text-danger"> *</span></label>
                                    <select class="form-control js-select2" name="visible_product[]" id="visible_product"
                                        multiple>
                                        @foreach ($products as $key => $product)
                                            <option value="{{ $product->id }}">{{ $product->main_product }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Gl Account</label>
                                    <select class="form-control" name="gl_id" id="gl_id">
                                        <option value="">Choose</option>
                                        @foreach($gls as $key=>$gl)
                                            <option value="{{$gl->id}}">{{$gl->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Branch</label>
                                    <select class="form-control" name="branch_id" id="branch_id">
                                        <option value="">Choose</option>
                                        @foreach($branches as $key=>$branch)
                                            <option value="{{$branch->id}}">{{$branch->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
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
                    <h4 class="card-title mb-0 flex-grow-1">Bank Accounts</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-finance-bank_account-create')
                        <div class="hstack gap-2 mb-4 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" id="addButton">Add New Bank Account
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Bank Name</th>
                                <th scope="col">Branch Name</th>
                                <th scope="col">Account Type</th>
                                <th scope="col">Withdraw Limit</th>
                                <th scope="col">Account Name</th>
                                <th scope="col">Account No</th>
                                <th scope="col">Visible Product</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Updated At</th>
                                <th scope="col" style="width: 250px;">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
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
                ajax: "{{ route('admin.bank_accounts.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'bank.bank_name',
                        name: 'bank.bank_name'
                    },
                    {
                        data: 'bank_branch.bank_branch_name',
                        name: 'bank_branch.bank_branch_name'
                    },
                    {
                        data: 'account_type',
                        name: 'account_type'
                    },
                    {
                        data: 'withdraw_limit',
                        name: 'withdraw_limit',
                        "render": function(data) {
                            return number_format(data);
                        }
                    },
                    {
                        data: 'account_name',
                        name: 'account_name'
                    },
                    {
                        data: 'account_no',
                        name: 'account_no'
                    },
                    {
                        data: 'visible_product',
                        name: 'visible_product'
                    },
                    {
                        data: 'gl_account',
                        name: 'gl_account'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: function(data) {
                            return date_format(data);
                        }
                    },
                    {
                        data: 'updated_at',
                        name: 'updated_at',
                        render: function(data) {
                            return date_format(data);
                        }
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

        $('#bank').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/admin/bank_accounts/getBankBranchesByBank/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    $('#bank_code').val(result.bank_code).prop('readonly', true);
                    $('#bank_branch').empty();
                    $("#bank_branch ").append($("<option />").text("@lang('translation.choose')"));
                    console.log(result);
                    $.each(result.bank_branches, function(key, bank_branch) {
                        $("#bank_branch").append($("<option />")
                            .val(bank_branch.id)
                            .text(bank_branch.bank_branch_code + " - " + bank_branch
                                .bank_branch_name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $('#bank_branch').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/admin/bank_accounts/getBankBranchCodeByBankBranch/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    $('#bank_branch_code').val(result.bank_branch_code).prop('readonly', true);
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $(document).on('click', '#addButton', function() {
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modalTitle').text('Create New Bank Account');
            $('#bankAccountModal').modal('show');
            $('#bankAccountModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#bankAccountModal').modal('show');
                $('#modalTitle').text('Show Bank Account');
                $('.modal-footer').hide();
                $("#bank").val(data.bank.id).trigger('change');
                $("#bank_code").val(data.bank.bank_code);
                setTimeout(function() {
                    $("#bank_branch").val(data.bank_branch.id).trigger('change');
                }, 500);
                $("#bank_branch_code").val(data.bank_branch.bank_branch_code);
                $("#account_type").val(data.account_type).trigger('change');
                $("#withdraw_limit").val(data.withdraw_limit);
                $("#account_name").val(data.account_name);
                $("#account_no").val(data.account_no);
                var products = new Array();
                $.each(data.products, function(key, product) {
                    products[key] = product.main_product_id;
                });
                $("#visible_product").val(products).trigger('change');
                $("#gl_id").val(data.gl_id);
                $("#branch_id").val(data.branch_id);
                $('#bankAccountModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.save-button').addClass('btn-success').text('Update');
                $('#modalTitle').text('Edit Bank Account');
                $('#bankAccountModal').modal('show');
                $('.modal-footer').show();

                var data = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.bank_accounts.update', '') }}/' + data.id);
                $("#bank").val(data.bank.id).trigger('change');
                $("#bank_code").val(data.bank.bank_code);
                setTimeout(function() {
                    $("#bank_branch").val(data.bank_branch.id).trigger('change');
                }, 500);
                $("#bank_branch_code").val(data.bank_branch.bank_branch_code);
                $("#account_type").val(data.account_type).trigger('change');
                $("#withdraw_limit").val(data.withdraw_limit);
                $("#account_name").val(data.account_name);
                $("#account_no").val(data.account_no);
                var products = new Array();
                $.each(data.products, function(key, product) {
                    products[key] = product.main_product_id;
                });
                $("#visible_product").val(products).trigger('change');
                $("#gl_id").val(data.gl_id);
                $("#branch_id").val(data.branch_id);
                $('#bankAccountModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
