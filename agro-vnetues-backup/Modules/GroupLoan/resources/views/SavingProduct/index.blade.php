@extends('layouts.master')
@section('title')
Saving Product
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('li_2')
Savings
@endslot
@slot('title')
Savings Product
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Saving Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('group_loan.saving_product.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="col-form-label">Product Name<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="name" id="name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="code" class="col-form-label">Product Code<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="code" id="code">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Initial Deposit Amount" class="col-form-label">Initial Deposit Amount<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="initial_deposit_amount" id="initial_deposit_amount">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Minimum Balance" class="col-form-label">Minimum Balance<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="minimum_balance" id="minimum_balance">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Minimum Balance" class="col-form-label">Interest Rate (Annual)<span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="interest" id="interest">
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Entry Posting Category</th>
                                        <th scope="col">GL Category</th>
                                        <th scope="col">GL Account</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        use Modules\Finance\app\Models\FinanceCategory;
                                        $glCategories = FinanceCategory::with('sub_category')->get();
                                    @endphp
                                    @foreach ($items as $index => $item)
                                        @php
                                            $gglCategories = $glCategories->filter(function ($category) use (
                                                $item,
                                            ) {
                                                return (!$item->main_category_id ||
                                                    $category->sub_category->main_category_id ==
                                                        $item->main_category_id) &&
                                                    (!$item->sub_category_id ||
                                                        $category->sub_category_id == $item->sub_category_id) &&
                                                    (!$item->category_id ||
                                                        $category->category_id == $item->category_id);
                                            });
                                        @endphp
                                        <tr data-index="{{ $index }}">
                                            <td>
                                                {{ $item->name }}
                                                <input type="hidden" class="form-control col-md-4"
                                                    id="entry_posting_id" name="entry_posting_id[]"
                                                    value="{{ $item->id }}" />
                                            </td>
                                            <td>
                                                <select class="form-control gl_category"
                                                    id="gl_category_{{ $index }}" name="gl_category[]">
                                                    <option value="">--Select One--</option>
                                                    @foreach ($gglCategories as $item)
                                                        <option value="{{ $item->id }}"> {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control gl_account"
                                                    id="gl_account_{{ $index }}" name="gl_account[]">
                                                    <option value="">--Select One--</option>
                                                    @foreach ($glAccounts as $item)
                                                        <option value="{{ $item->id }}"> {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
                        <div class="spinner-border text-primary" role="status" style="display: none"></div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<!--start row-->
<div class="modal fade" data-bs-backdrop="static" id="productApprovalModal" tabindex="-1" aria-labelledby="productApprovalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productApprovalModalLabel">Product Approve</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormApproved" method="POST" action="{{ route('group_loan.saving_product.approve') }}">
                    @csrf
                    <input type="hidden" name="approved_product_id" id="approved_product_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment :</label>
                                <textarea class="form-control" id="approved_user_remark" name="approved_user_remark"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtnApproved">Save</button>
            </div>
        </div>
    </div>
</div>
<!--end row-->
<!--start row-->
<div class="modal fade" data-bs-backdrop="static" id="productCancelModal" tabindex="-1" aria-labelledby="productCancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productCancelModalLabel">Product Reject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormReject" method="POST" action="{{ route('group_loan.saving_product.reject') }}">
                    @csrf
                    <input type="hidden" name="reject_product_id" id="reject_product_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                <textarea class="form-control" id="rejected_user_remark" name="rejected_user_remark"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
            </div>
        </div>
    </div>
</div>
<!--end row-->
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Saving Product</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('micro_loan-saving-saving_product-create')
                <div class="hstack gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Saving Product
                    </button>
                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Name</th>
                            <th style="text-transform: capitalize">Code</th>
                            <th style="text-transform: capitalize">Minimum Balance</th>
                            <th style="text-transform: capitalize"> Initial Deposit Amount</th>
                            <th style="text-transform: capitalize">Interest Rate (Annual)</th>
                            <th style="text-transform: capitalize">Status</th>
                            <th style="text-transform: capitalize">Created By</th>
                            <th style="text-transform: capitalize">Approved By</th>
                            <th style="text-transform: capitalize">Action</th>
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
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    $(function() {
        var table = $('.data-table').DataTable({
            processing: true
            , serverSide: true
            , dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , ajax: "{{ route('group_loan.saving_product.index') }}"
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'name'
                    , name: 'name'
                }
                , {
                    data: 'code'
                    , name: 'code'
                }
                , {
                    data: 'minimum_balance'
                    , name: 'minimum_balance'
                }
                , {
                    data: 'initial_deposit_amount'
                    , name: 'initial_deposit_amount'
                }
                , {
                    data: 'interest'
                    , name: 'interest'
                }
                , {
                    data: 'status'
                    , name: 'status'
                }
                , {
                    data: 'created_by.name'
                    , name: 'created_by.name'
                }
                , {
                    data: 'approved_by'
                    , name: 'approved_by'
                },

                {
                    data: 'action'
                    , name: 'action'
                }
            , ]
        , });
    });

    $(document).on('click', '.btnView', function() {
        var data = $(this).data('data');
        $('.modal-title').text('Show Saving Product');
        $('.modal-footer').hide();
        $('#name').val(data.name);
        $('#minimum_balance').val(data.minimum_balance);
        $('#interest').val(data.interest);
        $('#initial_deposit_amount').val(data.initial_deposit_amount);
        $('#code').val(data.code);

        data.gl_accounts.forEach(function(glaccount, index) {
            $('#gl_category_' + index).val(glaccount.gl_category_id);
            $('#gl_account_' + index).val(glaccount.gl_id);
        });

    });

    $(document).on('click', '.btnEdit', function() {
        var data = $(this).data('data');
        var id = data.id;
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
        $('.modal-title').text('Edit Saving Product');
        $('.save-button').addClass('btn-success').text('Update');
        $('.modal-footer').show();
        $('#submitForm').attr('method', 'POST'); // Set it to POST initially
        $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
        $('#submitForm').attr('action', '{{ route('group_loan.saving_product.update','') }}/' + id);
        $('#name').val(data.name);
        $('#minimum_balance').val(data.minimum_balance);
        $('#interest').val(data.interest);
        $('#initial_deposit_amount').val(data.initial_deposit_amount);
        $('#code').val(data.code);

        data.gl_accounts.forEach(function(glaccount, index) {
            $('#gl_category_' + index).val(glaccount.gl_category_id);
            $('#gl_account_' + index).val(glaccount.gl_id);
        });
    });
    $(document).on('click', '.btn-approve', function() {
        var id = $(this).data('id');
        $('#approved_product_id').val(id);
    });
    $(document).on('click', '.btn-reject', function() {
        var id = $(this).data('id');
        $('#reject_product_id').val(id);
    });

    $('.gl_category').on('change', function(e) {
        e.preventDefault();
        var id = $(this).val();

        var glAccountDropdown = $(this).closest('tr').find('.gl_account');

        $.ajax({
            type: 'POST',
            url: "{{ route('finance.chart_of_account.get_gl_accounts') }}",
            data: {
                category_id: id,
            },
            success: function(response) {
                glAccountDropdown.empty();
                glAccountDropdown.append('<option value="">Select GL Account</option>');
                $.each(response, function(index, option) {
                    glAccountDropdown.append('<option value="' + option.id + '">' +
                        option.name + '</option>');
                });
            },
            error: function(xhr, status, error) {
                console.log(xhr, status, error);
            }
        });
    });

</script>
@endsection
