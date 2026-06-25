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
Reports
@endslot
@slot('title')
Savings Accounts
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
                <form id="submitForm" method="POST" action="">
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

<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1"> Saving Accounts</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search_branch_id">Branch</label>
                                <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                    <option value="">Choose Branch</option>
                                    <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="Account No">Account No</label>
                                <input type="text" class="form-control" id="account_number_search" placeholder="Account No">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="nic_code_search">Customer NIC</label>
                                <input type="text" class="form-control" id="nic_code_search" name="nic" placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="to">Date Range</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo" id="to" placeholder="Date Range" required>
                            </div>
                        </div>

                        <div class="col-md-1 mt-4 mb-3">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>


                    </div>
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
                , autoWidth: false
                , ajax: {
                    url: "{{ route('group_loan.saving_accounts_report') }}"
                    , data: function(d) {
                        d.branch_id = $('#search_branch_id').val();
                        d.account_number = $('#account_number_search').val();
                        d.nic = $('#nic_code_search').val();
                        d.to = $('#to').val();
                    }
                }
                , drawCallback: function() {
                    $('.spinner-border').hide();
                    $('#search').show();
                }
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
            });
            $("#search").on("click", function() {
                $('.spinner-border').show();
                $('#search').hide();
                table.draw();
            });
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
        });

        //passbook cover later print
        $(document).on('click', '.btnPrint', function() {
            var data = $(this).data('data');
            console.log(data);

            const params = new URLSearchParams({
                        account_number: data.account_number,
                        account_opening_date: data.created_at,
                        account_type: data.account_type,
                        account_product: data.product.name,
                        customer_full_name: data.customer.full_name,
                        customer_name_with_initial: data.customer.name_with_initial,
                        customer_nic: data.customer.nic,
                        customer_dob: data.customer.dob,
                        customer_mobile_no: data.customer.mobile_no,
                        customer_address: data.customer.permanent_address
                    });


                    const newWindow = window.open(
                        `savings_pass_book_update?${params.toString()}`, '_blank');


                    const timer = setInterval(() => {
                        if (newWindow.closed) {
                            clearInterval(timer);
                            location.reload();
                        }
                    }, 500);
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

    </script>

    @endsection
