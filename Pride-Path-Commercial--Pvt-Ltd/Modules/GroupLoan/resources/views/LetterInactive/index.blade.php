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
    Letter Inactive
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Approvals
        @endslot
        @slot('title')
            Letter Inactive
        @endslot
    @endcomponent
    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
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
                                <input type="text" class="form-control" name="customer_code" id="customer_code" disabled>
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
                                <label for="message-text" class="col-form-label">Inspection Date <span
                                        class="req_star">*</span>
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
                                <label for="message-text" class="col-form-label">Facility Amount <span
                                        class="req_star">*</span>
                                    :</label>
                                <input type="number" class="form-control" name="facility_amount" id="facility_amount"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Interest Rate (%) <span
                                        class="req_star">*</span> :</label>
                                <input type="text" class="form-control" name="interest_rate" id="interest_rate" disabled>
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
                    <h5 class="modal-title" id="exampleModalgridLabel">Inactive</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitForm" action="{{ route('group_loan.letter_inactive') }}">
                        @csrf
                        <input type="hidden" name="facility_id" id="facility_id">
                        <input type="hidden" name="letter" class="letter">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment" placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close
                                    </button>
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
                    <h4 class="card-title mb-0 flex-grow-1"> Letter Inactive</h4>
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
                                        <option value=""> Choose</option>
                                        <option value="all"selected> All</option>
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
                                        <option value="reminder_3"> Notice to Termination</option>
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
                </div>
                <div class="card-body">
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
                                <th style="text-transform: capitalize">Last Payment Amount</th>
                                <th style="text-transform: capitalize">Last Payment Date</th>
                                <th style="text-transform: capitalize">status</th>
                                <th style="text-transform: capitalize">comment</th>
                                <th style="text-transform: capitalize">action</th>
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
                autoWidth: false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('group_loan.letter_inactive_view') }}",
                    data: function(d) {
                        d.facility_code = $('#facility_code').val();
                        d.letter_type = $('#reminder_type').val();
                        d.branch_id = $('#branch').val();
                        d.nic = $('#nic').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                    },
                    {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code'
                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility,facility_code',
                    },
                    {
                        data: 'facility.customer.name_with_initial',
                        name: 'facility.customer.name_with_initial',
                        width: '50%',
                    },
                    {
                        data: 'facility.customer.mobile_no',
                        name: 'facility.customer.mobile_no'
                    },
                    {
                        data: 'facility.facility_amount',
                        name: 'facility.facility_amount',
                        render: function(data, type, row) {
                            return parseFloat(data).toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    },
                    {
                        data: 'reminder_type',
                        name: 'reminder_type',
                        width: '100px',
                        defaultContent: '-',
                        render: function(data, type, row) {
                            var reminderType = '-';
                            switch (data) {
                                 case 'reminder_1':
                                    reminderType = '1st Reminder';
                                    break;
                                case 'reminder_2':
                                    reminderType = '2nd Reminder';
                                    break;
                                case 'reminder_3':
                                    reminderType = 'Termination';
                                    break;
                                case 'termination':
                                    reminderType = 'Termination';
                                    break;
                            }
                            return reminderType;
                        }
                    },
                    {
                        data: 'issue_date',
                        name: 'issue_date'
                    },
                    {
                        data: 'last_paid.amount',
                        name: 'last_paid',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'last_paid.date',
                        name: 'last_paid',
                        width: '200%',
                    },
                    {
                        data: 'status',
                        name: 'status',
                        defaultContent: '-'
                    },
                    {
                        data: 'comment',
                        name: 'comment',
                        defaultContent: '-'
                    },
                    {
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

        $(document).on('click', '#btnApprove', function() {
            var id = $(this).data('id');
            var letter = $(this).data('letter');
            console.log(letter);
            
            $('.letter').val(letter);
            $('#facility_id').val(id);
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnView', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/group_loan/facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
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
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $(document).on('click', '#btnPrint', function() {
            let id = $(this).data('id');
            var newWindow = window.open('', '_blank');
            newWindow.location.href = '/group_loan/generate-pdf/' +  id;
        });
    </script>
@endsection
