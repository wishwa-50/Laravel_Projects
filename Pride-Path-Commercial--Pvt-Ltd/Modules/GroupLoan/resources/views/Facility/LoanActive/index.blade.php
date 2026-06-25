@extends('layouts.master')
@section('title')
    Active Facility
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Finance
        @endslot
        @slot('title')
            Loan Active
        @endslot
    @endcomponent
    <div class="modal fade  createModel" data-bs-backdrop="static" id="cashModel" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Cash Or Transfer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.single_facility_active.store') }}">
                        @csrf
                        <input type="hidden" name="facility_id" class="facility_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type <span
                                            class="text-danger"> *</span>:</label>
                                    <select name="payment_type" id="type" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        <option value="cash">Cash</option>
                                        <option value="banked">Banked</option>
                                        <option value="fund_transfer">Fund Transfer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 is_cash_selected" style="display: none">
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

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label"> Cash in Hand : <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cash_in_hand" name="cash_in_hand" placeholder="cash_in_hand" readonly>
                                </div>
                            </div>
                            </div>
                            <div class="col-md-12 is_cheque" style="display: none">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Bank <span
                                                    class="text-danger"> *</span> :</label>
                                            <select name="bank_id" id="bankId" class="form-control js-select2 bank">
                                                <option value=""> Choose</option>
                                                @foreach($banks as $key=>$bank)
                                                    <option value="{{$bank->id}}">{{$bank->bank_name}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 mb-2 flex-wrap mb-3 mt-2 form-group">
                                            <label>Bank Account No <span class="text-danger">*</span></label>
                                            <select class="form-control js-select2" data-live-search="true" name="detail_id"
                                                    id="bank_detail_id">
                                                <option value="">choose</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-12 mt-2">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Reference <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="reference" name="reference"
                                              placeholder="Enter Reference"></textarea>
                                </div>
                            </div><!--end col-->
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Activate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Show Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer Code <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="customer_code" id="customer_code"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Code <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="facility_code" id="facilityCode" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Inspection Date <span class="req_star">*</span>
                                    :</label>
                                <input type="text" class="form-control" data-provider="flatpickr "
                                       data-date-format="Y-m-d" name="inspection_date" id="inspection_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Product <span class="req_star">*</span>
                                    :</label>
                                <input type="text" name="product_id" id="product_id" class="form-control"
                                       data-live-search="true" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Period <span class="req_star">*</span>
                                    :</label>
                                <input type="text" name="period" id="product_period" class="form-control custom-select"
                                       data-live-search="true" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Repayment Type <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="repayment_type" id="repayment_type"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Amount <span class="req_star">*</span>
                                    :</label>
                                <input type="number" class="form-control" name="facility_amount" id="facility_amount"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Interest Rate (%) <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="interest_rate" id="interest_rate"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Total Interest Amount <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="total_interest_amount "
                                       id="total_interest_amount" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">No of Installment <span
                                        class="req_star">*</span> :</label>
                                <input type="number" class="form-control" name="no_installment" id="no_of_installment"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Installment Amount <span
                                        class="req_star">*</span> :</label>
                                <input type="number" class="form-control" name="installment" id="installment_value"
                                       disabled>
                            </div>
                        </div>
                        <hr class="mt-2 mb-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Bank Name</label>
                                <input type="text" name="bank_id" id="bank_id" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Branch Name <span
                                        class="req_star">*</span> :</label>
                                <input type="text" name="branch_id" id="branch_id" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Account Number <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="bank_account_no" id="bank_account_no"
                                       disabled>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--end row-->

    <div class="modal fade" data-bs-backdrop="static" id="approveModel" tabindex="-1"
         aria-labelledby="exampleModalgridLabel" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Approve</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitForm" action="{{route('group_loan.approve_hoo')}}">
                        @csrf
                        <input type="hidden" name="facility_id" id="facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment"
                                              placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success">Approve</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Loan Active</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-4 mb-2 flex-wrap mb-3">
                            <label>Badge No <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" data-live-search="true" name="badge_id"
                                    id="badge_id">
                                <option value=''>Search Or Choose</option>
                                @foreach($badge_nos as $key => $badge_no)
                                    <option value="{{$badge_no}}">{{$badge_no}}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- <div class="col-2 mt-4" style="margin-top: 28px !important;">
                            <button class="btn btn-primary activeLoan" id="activeLoan">Active</button>
                        </div> --}}
                    </div>
                    <table class="table table-striped table-bordered data-table mt-5">
                        <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 10px;">
                                <div class="form-check">
                                    <input class="form-check-input fs-15" type="checkbox" id="checkAll" value="option">
                                </div>
                            </th>
                            <th style="text-transform: capitalize">ID</th>
                            <th style="text-transform: capitalize">Branch</th>
                            <th style="text-transform: capitalize">customer code</th>
                            <th style="text-transform: capitalize">Facility code</th>
                            <th style="text-transform: capitalize">name</th>
                            <th style="text-transform: capitalize">contact no.</th>
                            <th style="text-transform: capitalize">Fac amount</th>
                            <th style="text-transform: capitalize">interest amount</th>
                            <th style="text-transform: capitalize">interest rate (%)</th>
                            <th style="text-transform: capitalize">Installment</th>
                            <th style="text-transform: capitalize">inspection date</th>
                            <th style="text-transform: capitalize">action</th>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true,
                ajax: {
                    url: "{{ route('group_loan.view_loan_active')}}"
                    , data: function (d) {
                        // Include custom filters in the AJAX request
                        d.badge_no = $('#badge_id').val();
                    }
                },
                columns: [
                    {data: 'check_box', name: 'check_box', orderable: false, searchable: false},
                    {data: 'id', name: 'id'},
                    {data: 'facility.customer.branch.name', name: 'facility.customer.branch.name'},
                    {data: 'facility.customer.code', name: 'facility.customer.code'},
                    {data: 'facility.facility_code', name: 'facility.facility_code'},
                    {data: 'facility.customer.name_with_initial', name: 'facility.customer.name_with_initial'},
                    {data: 'facility.customer.mobile_no', name: 'facility.customer.mobile_no'},
                    {data: 'facility.facility_amount', name: 'facility.facility_amount',"render": function(data) {return number_format(data);}},
                    {data: 'facility.interest_balance', name: 'facility.interest_balance',"render": function(data) {return number_format(data);}},
                    {data: 'facility.interest_rate', name: 'facility.interest_rate'},
                    {data: 'facility.installment', name: 'facility.installment',"render": function(data) {return number_format(data);}},
                    {data: 'facility.inspection_date', name: 'facility.inspection_date'},
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '150px'
                    },
                ],

            });
            $("#badge_id").on("change", function () {
                console.log('ok', $('#badge_id').val())
                table.draw(); // Trigger DataTables redraw to apply the custom filters
            });
        });

        function chooseType(type) {
            switch (type) {
                case 'banked': {
                    $('.is_cash_selected').hide(1000);
                    $('.is_cheque').show(1000);
                    $('.book_date').hide(1000);
                    $('#book_date').val('');
                    break;
                }
                case 'fund_transfer': {
                    $('.is_cash_selected').hide(1000);
                    $('.is_cheque').show(1000);
                    $('.book_date').show(1000);
                    $('#bankId').val('').trigger('change');
                    $('#bank_detail_id').val('').trigger('change');
                    break;
                }
                case 'cash': {
                    $('.is_cash_selected').show(1000);
                    $('.is_cheque').hide(1000);
                    $('.book_date').hide(1000);
                    $('#bankId').val('').trigger('change');
                    $('#bank_detail_id').val('').trigger('change');
                    break;
                }
            }
        }

        $('#type').change(function (e) {
            e.preventDefault();
            chooseType($(this).val());
        });

        $('#bankId').on('change', function(e) {
            var id = $(this).val();
            $.ajax({
                type: 'GET',
                url: "{{ route('group_loan.bank_account') }}",
                data: {
                    'id': id
                },
                success: function(data) {
                    var select = $('#bank_detail_id');
                    select.empty();
                    select.append('<option value="">Choose</option>');
                    $.each(data, function(index, option) {
                        select.append('<option value="' + option.id + '">' + option.account_no +
                            ' - ' + option?.bank_branch?.bank_branch_name ?? "" +
                            '</option>');
                    });
                    select.selectpicker('refresh');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

        $(document).on('click', '#btnApprove', function () {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnView', function () {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/group_loan/facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function (data) {
                    $('#customer_code').val(data.facility_details.customer.code);
                    $('#facilityCode').val(data.facility_details.facility_code);
                    $('#inspection_date').val(data.facility_details.inspection_date);
                    $('#product_id').val(data.facility_details.products.product_name);
                    $('#product_period').val(data.facility_details.period);
                    $('#repayment_type').val(data.facility_details.repayment_type);
                    $('#facility_amount').val(data.facility_details.facility_amount);
                    $('#interest_rate').val(data.facility_details.interest_rate);
                    $('#total_interest_amount').val(data.facility_details.interest_balance);
                    $('#no_of_installment').val(data.facility_details.no_installment);
                    $('#installment_value').val(data.facility_details.installment);
                    $('#bank_id').val(data.facility_details.bank_details.bank.bank_name);
                    $('#branch_id').val(data.facility_details.bank_details.branch.bank_branch_name);
                    $('#bank_account_no').val(data.facility_details.bank_details.bank_account_no);
                },
                error: function (xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $('#checkAll').on('click', function () {
            if ($(this).prop('checked'))
                $('.checkAll').prop('checked', true);
            else
                $('.checkAll').prop('checked', false);
        });

        $(document).ready(function () {
            $(document).on('click', '#btnCash', function () {
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.facility_id').val($(this).data('id'));
                $('#cashModel').modal('show');
            });
            var selectedValues = [];

            function updateSelectedValues() {
                selectedValues = []; // Reset selectedValues array
                $('.checkAll:checked').each(function () {
                    selectedValues.push($(this).val());
                });
            }

            $('#checkAll').on('click', function () {
                $('.checkAll').prop('checked', $(this).prop('checked'));
                updateSelectedValues();
            });

            $(document).on('click', '.checkAll', function () {
                var allCheckboxes = $('.checkAll');
                var allChecked = allCheckboxes.length === allCheckboxes.filter(':checked').length;

                if (allChecked) {
                    $('#checkAll').prop('checked', true);
                } else {
                    $('#checkAll').prop('checked', false);
                }
                updateSelectedValues();
            });

            $('.activeLoan').on('click', function () {
                $.ajax({
                    url: "{{ route('group_loan.loan_active') }}",
                    type: "POST",
                    data: {
                        selectedValues: selectedValues,
                        bank_id: $('#bankId').val(),
                        detail_id: $('#bank_detail_id').val(),
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (response) {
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
                    error: function (xhr, status, error) {
                        if (xhr.status === 422) {
                            // Handle validation errors
                            var errors = xhr.responseJSON.errors;
                            if (errors) {
                                $.each(errors, function (key, value) {
                                    if (key === 'visible_product') {
                                        $.each(value, function (index, errorMessage) {
                                            var inputField = $('[name="visible_product[]"]:eq(' + index + ')');
                                            inputField.addClass('is-invalid');
                                            inputField.closest('.form-group').append(
                                                '<div class="invalid-feedback">' + errorMessage + '</div>'
                                            );
                                        });
                                    } else {
                                        // For non-array fields
                                        var inputField = $('[name="' + key + '"]');
                                        inputField.addClass('is-invalid');
                                        inputField.closest('.form-group').append(
                                            '<div class="invalid-feedback">' + value[0] + '</div>'
                                        );
                                    }
                                });
                            }
                        } else if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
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
                    },
                });
            });


        });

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
                let message =result.responseJSON.message;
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

    $("#user_id").on("change", function() {
            let data = 'get_cash_in_hand'
            const today = new Date().toISOString().split('T')[0];
            $.ajax({
                url: '/admin/get_all_collection_data'
                , method: 'get'
                , data: {
                    cash_in_hand: data
                    , date: today
                    , user_id: $(this).val()
                , }
                , dataType: 'json'
                , success: function(res) {
                    $('#cash_in_hand').val(res);
                }
                , error: function(res) {
                    console.log('error');
                    console.log(res);
                }
            });

        });
    </script>
@endsection
