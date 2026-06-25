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
    <!-- Varying modal content -->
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch :</label>
                                    <select name="branch" id="branch" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value="" > Choose</option>
                                        <option value="all" selected> All</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}
                                                - {{ $branch->code }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code :</label>
                                    <input type="text" class="form-control" name="facility_code" id="faclity_code"
                                        placeholder="Faclity Code">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC:</label>
                                    <input type="text" class="form-control" name="nic" id="nic"
                                        placeholder="NIC">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type :</label>
                                    <select name="reminder_type" id="reminder_type" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value=""> Choose</option>
                                        <option value="all" selected>All</option>
                                        <option value="reminder_1"> Reminder 1</option>
                                        <option value="reminder_2"> Reminder 2</option>
                                        <option value="reminder_3"> Termination</option>
                                        {{-- <option value="termination"> Termination</option> --}}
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
                    {{--                    @endcan --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th style="text-transform: capitalize">#</th>
                                <th style="text-transform: capitalize">customer code</th>
                                <th style="text-transform: capitalize">Facility code</th>
                                <th style="text-transform: capitalize">name</th>
                                <th style="text-transform: capitalize">contact no.</th>
                                <th style="text-transform: capitalize">Facility amount</th>
                                <th style="text-transform: capitalize">Last Letter Type</th>
                                <th style="text-transform: capitalize">Last Letter Issue Date</th>
                                <th style="text-transform: capitalize">Last Letter Inactive Date</th>
                                <th style="text-transform: capitalize">Last Payment Amount</th>
                                <th style="text-transform: capitalize">Last Payment Date</th>
                                <th style="text-transform: capitalize">Next Letter Type</th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                autoWidth: false,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "",
                    data: function(d) {
                        d.facility_code = $('#facility_code').val();
                        d.letter_type = $('#reminder_type').val();
                        d.branch_id = $('#branch').val();
                        d.nic = $('#nic').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code',
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'customer.mobile_no',
                        name: 'customer.mobile_no'
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        render: function(data, type, row) {
                            return parseFloat(data).toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    },
                    {
                        data: 'last_letter_type',
                        name: 'last_letter_type',
                        width: '100px',
                    }, {
                        data: 'last_issue_date',
                        name: 'last_issue_date',
                        width: '100px',
                    }, {
                        data: 'last_inactive_date',
                        name: 'last_inactive_date',
                        width: '100px',
                    }, {
                        data: 'last_paid.amount',
                        name: 'last_paid',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    }, {
                        data: 'last_paid.date',
                        name: 'last_paid',
                        width: '50px',
                    }, {
                        data: 'next_letter_type',
                        name: 'next_letter_type'
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '150px'
                    },
                ],
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $('#type').change(function(e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });
        $(document).on('click', '#btnView', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/business_loan/facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#customer_code').val(data.facility_details.customer.code);
                    $('#facilityCode').val(data.facility_details.facility_code);
                    $('#inspection_date').val(data.facility_details.inspection_date);
                    $('#default_arrears').val((data.facility_details.default_arrears).toFixed(2));
                    $('#product_id').val(data.facility_details.products.product_name);
                    $('#product_period').val(data.facility_details.period);
                    $('#repayment_type').val(data.facility_details.repayment_type);
                    $('#facility_amount').val(data.facility_details.facility_amount);
                    $('#interest_rate').val(data.facility_details.interest_rate);
                    $('#total_interest_amount').val(data.facility_details.interest_balance);
                    $('#no_of_installment').val(data.facility_details.no_installment);
                    $('#installment_value').val(data.facility_details.installment);
                    $('#arrears_amount').val((data.facility_details.arrears_amount).toFixed(2));
                    $('#bank_id').val(data.facility_details.bank_details.bank.bank_name);
                    $('#branch_id').val(data.facility_details.bank_details.branch.bank_branch_name);
                    $('#bank_account_no').val(data.facility_details.bank_details.bank_account_no);
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        // $(document).on('click', '#btnLetterApprove', function() {
        //     let id = $(this).data('id');
        //     var newWindow = window.open('', '_blank');
        //     newWindow.location.href = '/leasing/print-reminder/' + id;
        // });

        $(document).on('click', '#btnLetterApprove', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var formData = new FormData($('#submitForm')[0]);
            formData.append('id', id);
            $.ajax({
                type: 'POST',
                url: "{{ route('business_loan.business_loan_reminder_letters.store') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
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
                     var newWindow = window.open('', '_blank');
                        newWindow.location.href = '/business_loan/generate-pdf/' + data.facility_id;
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] + '</div>');
                            });
                        }
                    } else if (xhr.status === 500) {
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
        });
    </script>
@endsection
