@extends('layouts.master')
@section('title')
    Saving Account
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
            Savings Account
        @endslot
    @endcomponent
    <!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Saving Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.saving_account.store') }}">
                        @csrf
                        <fieldset>
                            <legend>
                                <h6>Customer Details</h6>
                            </legend>
                            <div class="row">
                                <div class="form-group mt-2 col-md-6">
                                    <x-customer-search />
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="NIC" class="col-form-label">Customer NIC<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" placeholder="NIC" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Full Name" class="col-form-label">Full Name<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Full Name" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Date of Birth" class="col-form-label">Date of Birth<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="dob" id="dob" placeholder="Date of Birth" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Phone number" class="col-form-label">Phone No<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="phone_number" id="phone_number" placeholder="Phone number" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Gender" class="col-form-label">Gender<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="gender" id="gender" placeholder="Gender" readonly>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                    <label for="Address" class="col-form-label">Address<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="adress" id="adress" placeholder="Address" readonly>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>
                                <h6>Account Information</h6>
                            </legend>
                            <div class="row">
                                <div class="form-group mb-3 col-md-6">
                                <label for="product_id" class="col-form-label text-md-end">Saving Product <span class="text-danger">*</span></label>
                                    <select class="form-control js-select2 product_id" id="product_id" name="product_id">
                                        <option value="">--Select One--</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Account Type" class="col-form-label">Account Type<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="account_type" id="account_type" value="" placeholder="Account Type" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Initial Deposit Amount" class="col-form-label">Initial Deposit Amount<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="initial_deposit_amount" id="initial_deposit_amount" value="" placeholder="Initial Deposit Amount" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Minimum Balance" class="col-form-label">Minimum Balance<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="minimum_balance" id="minimum_balance" value="" placeholder="Minimum Balance" readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="Opening Date" class="col-form-label">Opening Date<span class="text-danger">*</span> :</label>
                                    <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="opening_date" id="opening_date" placeholder="Opening Date" required data-min-date="" data-max-date="">
                                    </div>
                                </div>
                            </div>
                        </fieldset>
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
                    <h5 class="" id="productApprovalModalLabel">Saving Account Approve</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form id="submitFormApproved" method="POST" action="{{ route('group_loan.saving_account.approve') }}">
                        @csrf
                        <input type="hidden" name="approved_account_id" id="approved_account_id">
                    <input type="hidden" name="auth_branch_id" id="auth_branch_id" value="{{ Auth::user()->branch_id }}">
                        <div class="col-md-12 form-group mt-2">
                            <label for="inputState" class="form-label">Cashier<span class="text-danger"> *</span></label>
                            <select class="form-control js-select2" name="cashier_id" id="cashier_id">
                            </select>
                        </div>
                        <div class="col-md-12 form-group mt-2">
                            <label for="inputState" class="form-label">User<span class="text-danger"> *</span></label>
                            <select class="form-control js-select2" name="user_id" id="user_id">
                            </select>
                        </div>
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
                    <h5 class="" id="productCancelModalLabel">Saving Account Reject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitFormReject" method="POST" action="{{ route('group_loan.saving_account.reject') }}">
                        @csrf
                        <input type="hidden" name="reject_account_id" id="reject_account_id">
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

<div class="modal fade" data-bs-backdrop="static" id="closeModel" tabindex="-1" aria-labelledby="closeModelLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="" id="closeModelLabel">Saving Account Close</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitFormClose" method="POST" action="{{ route('group_loan.saving_account.close') }}">
                        @csrf
                        <input type="hidden" name="close_account_id" id="close_account_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                    <textarea class="form-control" id="closed_remark" name="closed_remark"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtnClose">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Saving Account</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-saving-saving_account-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Saving Account
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th style="text-transform: capitalize">#</th>
                                <th style="text-transform: capitalize">Product Name</th>
                                <th style="text-transform: capitalize">Account Number</th>
                                <th style="text-transform: capitalize">Branch Name</th>
                                <th style="text-transform: capitalize">Customer Name</th>
                                <th style="text-transform: capitalize">Customer NIC</th>
                                <th style="text-transform: capitalize">Phone Number</th>
                                <th style="text-transform: capitalize">Address</th>
                                <th style="text-transform: capitalize">Status</th>
                                <th style="text-transform: capitalize">Current Balance</th>
                                <th style="text-transform: capitalize">Opening Date</th>
                                <th style="text-transform: capitalize">Created By</th>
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
            , ajax: "{{ route('group_loan.saving_account.index') }}"
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'product.name'
                    , name: 'product.name'
                }
                , {
                    data: 'account_number'
                    , name: 'account_number'
                }
                , {
                    data: 'branch.name'
                    , name: 'branch.name'
                }
                , {
                    data: 'customer.name_with_initial'
                    , name: 'customer.name_with_initial'
                }
                , {
                    data: 'customer.nic'
                    , name: 'customer.nic'
                }
                , {
                    data: 'customer.mobile_no'
                    , name: 'customer.mobile_no'
                }
                , {
                    data: 'customer.permanent_address'
                    , name: 'customer.permanent_address'
                }
                , {
                    data: 'status'
                    , name: 'status'
                }
                , {
                    data: 'current_balance'
                    , name: 'current_balance'
                }
                , {
                    data: 'opening_date'
                    , name: 'opening_date'
                }
                , {
                    data: 'created_by.name'
                    , name: 'created_by.name'
                    },

                    {
                    data: 'action'
                    , name: 'action'
                }
            , ]
        , });
        });

        $(document).ready(function() {
            $.ajax({
            url: '{{ route('group_loan.saving_product.savig_data') }}'
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                    var products = $('#product_id');
                    products.empty();
                    products.append('<option value="">--Select One--</option>');

                    $.each(data.products, function(index, item) {
                    products.append('<option value="' + item.id + '">' + item.name + '</option>');
                    });
                    products.trigger('change');
            }
            , error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });

        });


        $(document).on('click', '.btnView', function() {
            var data = $(this).data('data');
            $('.modal-title').text('Show  Saving Account');
            $('.modal-footer').hide();
            $('#customer_id').val(data.customer_id);
            fetchCustomerDetails(data.customer_id);
            setTimeout(function() {
                $('#product_id').val(data.product_id).trigger('change');
            }, 250);
            $('#opening_date').val(data.opening_date);
            $('#gl_id').val(data.gl_id).select2();
            $('#interest_gl_id').val(data.interest_gl_id).select2();
        });
        
        $(document).on('click', '.btnEdit', function() {
            var data = $(this).data('data');
            var id = data.id;
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Edit  Saving Account');
            $('.save-button').addClass('btn-success').text('Update');
            $('.modal-footer').show();
            $('#submitForm').attr('method', 'POST'); // Set it to POST initially
            $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
            $('#submitForm').attr('action', '{{ route('group_loan.saving_account.update', '') }}/' + id);
            $('#customer_id').val(data.customer_id);
            fetchCustomerDetails(data.customer_id);
            setTimeout(function() {
                $('#product_id').val(data.product_id).trigger('change');
            }, 250);
            $('#opening_date').val(data.opening_date);
            $('#gl_id').val(data.gl_id).select2();
            $('#interest_gl_id').val(data.interest_gl_id).select2();
        });
        $(document).on('click', '.btn-approve', function() {
            $('.modal-footer').show();
            var id = $(this).data('id');
            $('#approved_account_id').val(id);
        });
        $(document).on('click', '.btn-reject', function() {
            $('.modal-footer').show();
            var id = $(this).data('id');
            $('#reject_account_id').val(id);
        });
        $(document).on('click', '.btnClose', function() {
            $('.modal-footer').show();
            var id = $(this).data('id');
            $('#close_account_id').val(id);
        });


        $(document).on('click', '#dropdown_results .dropdown-item', function() {
            const customerId = $(this).data('id');
            fetchCustomerDetails(customerId);

        });

        $(document).on('change', '.product_id', function() {
            const product_id = $(this).val();
            $.ajax({
            url: '/group_loan/saving_product/getProduct/' + product_id
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                    $('#account_type').val('Regular Savings');
                    $('#initial_deposit_amount').val(data.initial_deposit_amount);
                    $('#minimum_balance').val(data.minimum_balance);
            }
            , error: function(xhr, status, error) {
                    console.log(error);
                }
            });

        });

        function fetchCustomerDetails(customerId) {
            return new Promise((resolve, reject) => {
                $.ajax({
                url: '/group_loan/saving_product/getCustomer/' + customerId
                , type: 'get'
                , dataType: 'json'
                , success: function(data) {
                        $('#nic').val(data.nic);
                        $('#dob').val(data.dob);
                        $('#phone_number').val(data.mobile_no);
                        $('#full_name').val(data.full_name);
                        $('#gender').val(data.gender);
                        $('#adress').val(data.permanent_address);
                }
                , error: function(xhr, status, error) {

                    }
                });
            });
        }
        $(document).ready(function() {
            // Initialize the select2 plugin if needed
            $('.js-select2').select2();
            let id = $("#auth_branch_id").val();
            $('#cashier_id').empty();
            $('#user_id').empty();
            $.ajax({
                url: '/admin/common/cashier/getCashierByBranch/' + id
                , method: 'get'
                , dataType: 'json'
                , success: function(result) {
                    $("#cashier_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result.cashiers, function(key, val) {
                        $("#cashier_id").append($("<option />").val(val.id).text(val.name + ' (' + val.code + ')'));
                    });
                }
                , error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $(document).on('change', '#cashier_id', function(e) {
            let id = $(this).val();
            $('#user_id').empty();
            $.ajax({
            url: '/admin/common/cashier/getCashierActiveUsers/' + id
            , method: 'get'
            , dataType: 'json'
            , success: function(result) {
                    console.log(result.users);
                    $("#user_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result.users, function(key, val) {
                    $("#user_id").append($("<option />").val(val.user.id).text(val.user.name ));
                    });
            }
            , error: function(result) {
                    let message = result.responseJSON.message;
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' +
                            '<div class="mt-4 pt-2 fs-15">' +
                            '<p class="text-muted mx-4 mb-0">' + message + '</p>' +
                        '</div>' + '</div>'
                    , showCancelButton: true
                    , showConfirmButton: false
                    , cancelButtonClass: 'btn btn-primary w-xs mb-1'
                    , cancelButtonText: 'Dismiss'
                    , buttonsStyling: false
                    , showCloseButton: true
                    }).then(() => {

                    });
                }
            });

        });
    </script>

@endsection
