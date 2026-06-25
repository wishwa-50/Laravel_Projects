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
</style>
{{-- yajra dataTables --}}
@section('title')
    Skip Due Date
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Personal Loan
        @endslot
        @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Skip Due Date
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Skip Due Date</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('personal_loan.pl_skip_due_date.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_code" id="customer_code"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_name" id="customer_name"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_amount" id="facility_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Current Due Date <span
                                            class="text-danger">*</span> :</label>
                                    <input type="date" class="form-control" name="current_due_date"
                                           id="current_due_date"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Next Due Date <span
                                            class="text-danger">*</span> :</label>
                                    <input type="date" class="form-control" name="next_due_date" id="next_due_date"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Reason <span
                                            class="text-danger">*</span> :</label>
                                    <textarea name="reason" id="reason" class="form-control" cols="30"
                                              rows="10"></textarea>
                                </div>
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
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Skip Due Date</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-operation-skip_due_date-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                    data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Skip Due Date
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Facility Code</th>
                            <th style="text-transform: capitalize">Customer Code</th>
                            <th style="text-transform: capitalize">Facility Amount</th>
                            <th style="text-transform: capitalize">Current Due Date</th>
                            <th style="text-transform: capitalize">Next Due Date</th>
                            <th style="text-transform: capitalize">reason</th>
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
        $(function () {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: "{{ route('personal_loan.pl_skip_due_date.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code'
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount', "render": function (data) {
                            return number_format(data);
                        }
                    },
                    {
                        data: 'current_due_date',
                        name: 'current_due_date'
                    },
                    {
                        data: 'next_due_date',
                        name: 'next_due_date'
                    },
                    {
                        data: 'reason',
                        name: 'reason'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
            });
        });

        $(document).on('change', '#facility_code', function () {
            try {
                var code = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: "{{ route('personalLoan.getFacilityDetailsByFacilityCode') }}",
                    type: 'get',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function (response) {
                        $('#customer_code').val(response.customer.code);
                        $('#customer_name').val(response.customer.name_with_initial);
                        $('#facility_amount').val(response.facility_amount);
                        $('#current_due_date').val(response.due_date);
                        if (response.repayment_type === "weekly") {
                            var originalDate = new Date($('#current_due_date').val());
                            var newDateWeek = new Date(originalDate);
                            newDateWeek.setDate(originalDate.getDate() + 7);
                            var formattedDate = newDateWeek.toISOString().split('T')[0];
                            console.log(formattedDate);
                            $('#next_due_date').val(formattedDate);
                        } else if (response.repayment_type === "monthly") {
                            var originalDate = new Date($('#current_due_date').val());
                            var newDateMonth = new Date(originalDate);
                            newDateMonth.setMonth(originalDate.getMonth() + 1);
                            var formattedDate = newDateMonth.toISOString().split('T')[0];
                            $('#next_due_date').val(formattedDate);
                        }
                    },
                    error: function (xhr, status, error) {
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON.message;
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
                                $('#facility_code').val("");
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('click', '.btnView', function () {
            var data = $(this).data('data');
            $('.modal-title').text('Show Skip Due Date');
            $('.modal-footer').hide();
            $('#customer_code').val(data.facility.customer.code);
            $('#customer_name').val(data.facility.customer.name_with_initial);
            $('#facility_amount').val(data.facility_amount);
            $('#current_due_date').val(data.current_due_date);
            $('#facility_code').val(data.facility_code);
            $('#next_due_date').val(data.next_due_date);
            $('#reason').val(data.reason);
        });

        $(document).on('click', '.btnEdit', function () {
            var data = $(this).data('data');
            var id = data.id;
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Edit Skip Due Date');
            $('.save-button').addClass('btn-success').text('Update');
            $('.modal-footer').show();
            $('#submitForm').attr('method', 'POST'); // Set it to POST initially
            $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
            $('#submitForm').attr('action', '{{ route('personal_loan.pl_skip_due_date.update', '') }}/' + id);
            $('#customer_code').val(data.facility.customer.code);
            $('#customer_name').val(data.facility.customer.name_with_initial);
            $('#facility_amount').val(data.facility_amount);
            $('#current_due_date').val(data.current_due_date);
            $('#facility_code').val(data.facility_code);
            $('#next_due_date').val(data.next_due_date);
            $('#reason').val(data.reason);
        });
    </script>
@endsection
