@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }

    .search {
        position: relative;
        top: 38px !important;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Reminder Letters
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Reminder Letters
        @endslot
    @endcomponent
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Arrears Amount <span
                                        class="req_star">*</span> :</label>
                                <input type="number" class="form-control" name="installment" id="arrears_amount"
                                       disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Default Arrears Amount <span
                                        class="req_star">*</span> :</label>
                                <input type="number" class="form-control" name="installment" id="default_arrears"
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

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Reminder Letters</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code :</label>
                                    <select name="facility_code" id="facility_code" class="form-control select2"
                                            data-live-search="true">
                                        <option value=""> Choose</option>
                                        @foreach($facilities as $key => $facility)
                                            <option value="{{$facility}}">{{$facility}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch :</label>
                                    <select name="branch" id="branch" class="form-control select2"
                                            data-live-search="true">
                                        <option value=""> Choose</option>
                                        @foreach($branches as $key=>$branch)
                                            <option value="{{$branch->id}}">{{$branch->name}}
                                                - {{$branch->code}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type :</label>
                                    <select name="reminder_type" id="reminder_type" class="form-control select2"
                                            data-live-search="true">
                                        <option value=""> Choose</option>
                                        <option value="reminder_1"> Reminder 1</option>
                                        <option value="reminder_2"> Reminder 2</option>
                                        <option value="reminder_3"> Reminder 3</option>
                                        <option value="termination"> Termination</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="hstack gap-2 mb-2 flex-wrap">
                                    <button type="button" class="btn btn-primary search" data-bs-toggle="modal"
                                            data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo" id="search">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    {{--                    @endcan--}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">customer code</th>
                            <th style="text-transform: capitalize">loan code</th>
                            <th style="text-transform: capitalize">name</th>
                            <th style="text-transform: capitalize">contact no.</th>
                            <th style="text-transform: capitalize">loan amount</th>
                            <th style="text-transform: capitalize">interest amount</th>
                            <th style="text-transform: capitalize">interest rate</th>
                            <th style="text-transform: capitalize">Installment</th>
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
                , serverSide: true
                ajax: {
                    url: "{{ route('group_loan.reminder_letters.index') }}",
                    data: function (d) {
                        d.facility_code = $('#facility_code').val();
                    }
                },
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'customer.code', name: 'code'},
                    {data: 'facility_code', name: 'facility_code'},
                    {data: 'customer.name_with_initial', name: 'name_with_initial'},
                    {data: 'customer.mobile_no', name: 'mobile_no'},
                    {data: 'facility_amount', name: 'facility_amount'},
                    {data: 'interest_balance', name: 'interest_balance'},
                    {data: 'interest_rate', name: 'interest_rate'},
                    {data: 'installment', name: 'installment'},
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '150px'
                    },
                ],
            });
            $("#search").on("click", function () {
                table.draw();
            });
        });

        $('#type').change(function (e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });
        $(document).on('click', '#btnView', function () {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/group_loan/facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function (data) {
                    $('#customer_code').val(data.customer.code);
                    $('#facilityCode').val(data.facility_code);
                    $('#inspection_date').val(data.inspection_date);
                    $('#default_arrears').val((data.default_arrears).toFixed(2));
                    $('#product_id').val(data.products.product_name);
                    $('#product_period').val(data.period);
                    $('#repayment_type').val(data.repayment_type);
                    $('#facility_amount').val(data.facility_amount);
                    $('#interest_rate').val(data.interest_rate);
                    $('#total_interest_amount').val(data.interest_balance);
                    $('#no_of_installment').val(data.no_installment);
                    $('#installment_value').val(data.installment);
                    $('#arrears_amount').val((data.arrears_amount).toFixed(2));
                    $('#bank_id').val(data.bank_details.bank.bank_name);
                    $('#branch_id').val(data.bank_details.branch.bank_branch_name);
                    $('#bank_account_no').val(data.bank_details.bank_account_no);
                },
                error: function (xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $(document).on('click', '#btnLetterApprove', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var formData = new FormData($('#submitForm')[0]);
            $.ajax({
                type: 'POST',
                url: "{{ route('group_loan.reminder_letters.store') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + data.message + '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(() => {
                        window.open(data.url);
                        location.reload();
                    });
                },
                error: function (xhr, status, error) {
                    if (xhr.status === 422) {
                        // Handle validation errors
                        var errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function (key, value) {
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] + '</div>');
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
                }
            });
        });

    </script>
@endsection
