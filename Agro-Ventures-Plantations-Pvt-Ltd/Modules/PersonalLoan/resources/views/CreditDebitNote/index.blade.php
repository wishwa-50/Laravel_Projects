@extends('layouts.master')
@section('title')
    Credit/Debit Note
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('li_2')
            Personal Loan
        @endslot
        @slot('title')
            Credit/Debit Note
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add Credit/Debit Note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST"
                          action="{{ route('personal_loan.pl_credit_debit_note.store') }}">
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
                                    <label for="message-text" class="col-form-label">NIC <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="name" id="name" readonly>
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
                                    <label for="message-text" class="col-form-label">Facility Status <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_status" id="facility_status"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type<span
                                            class="text-danger">*</span> :</label>
                                    <select name="transaction_category" id="transaction_category" class="form-control">
                                        <option value="">Choose Type</option>
                                        <option value="credit_note">Credit Note</option>
                                        <option value="debit_note">Debit Note</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label"> Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="amount" id="amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark <span
                                            class="text-danger">*</span> :</label>
                                    <textarea type="text" class="form-control" name="remark" id="remark" cols="10"
                                              rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Credit/Debit Note</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('cashier-micro_loan-credit_debit_note-create')
                        <div class="hstack gap-2 mb-2 flex-wrap m-2">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Credit/Debit Note
                            </button>
                        </div>
                    @endcan
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="branch_id" id="branch_id" class="form-control js-select2"
                                        data-live-search="true">
                                    <option value="">Choose Branch</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="facility_code" name="facility_code"
                                       placeholder="Facility Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="customer_code" name="customer_code"
                                       placeholder="Customer Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                       data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                       name="dateFrom" id="from" placeholder="Date From" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                       data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                       name="dateTo" id="to" placeholder="Date To" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card table-responsive">
                    <div class="card-body">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Receipt No</th>
                                <th scope="col">Date Time</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">Transaction Category</th>
                                <th scope="col">Payment Type</th>
                                <th scope="col">Status</th>
                                <th scope="col">Debit</th>
                                <th scope="col">Credit</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                            <th colspan="7" style="text-align:right">Total:</th>
                            <th></th>
                            <th></th>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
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
                    url: "{{ route('personal_loan.pl_credit_debit_note.index') }}",
                    data: function (d) {
                        d.branch_id = $('#branch_id').val();
                        d.facility_code = $('#facility_code').val();
                        d.customer_code = $('#customer_code').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                    }
                },
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'receipt_no',
                    name: 'receipt_no'
                },
                    {
                        data: 'date_time',
                        name: 'date_time'
                    }, {
                        data: 'facility_code',
                        name: 'facility_code',
                    },
                    {
                        data: 'transaction_category',
                        name: 'transaction_category',
                    },
                    {
                        data: 'payment_type',
                        name: 'payment_type',
                    },
                    {
                        data: 'status',
                        name: 'status',
                    },
                    {
                        data: 'debit',
                        name: 'debit',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'credit',
                        name: 'credit',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                ],
                footerCallback: function (row, data, start, end, display) {
                    var api = this.api();
                    var totalCreditAmount = api
                        .column(8, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function (acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var totalDebitAmount = api
                        .column(7, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function (acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    $(api.column(7).footer()).html(totalDebitAmount.toFixed(2));
                    $(api.column(8).footer()).html(totalCreditAmount.toFixed(2));
                }
            });
            $("#search").on("click", function () {
                table.draw();
            });
        });

        $('#facility_code').blur(function (e) {
            var code = $(this).val();
            $.ajax({
                url: '/personal_loan/get_customer_by_facility_code/'
                , method: 'get'
                , dataType: 'json'
                , data: {
                    code: code
                }
                , success: function (ressponse) {
                    if (ressponse.data != null) {
                        $('#name').val(ressponse.data.customer.name_with_initial);
                        $('#nic').val(ressponse.data.customer.nic);
                        $('#facility_amount').val((ressponse.data.facility_amount).toFixed(2));
                        $('#facility_status').val(ressponse.data.facility_status);
                    } else {
                        $('#submitForm')[0].reset();
                    }
                }
                , error: function (xhr, status, error) {
                    $('#submitForm')[0].reset();
                    console.log('AJAX Error:', error);
                    if (xhr.status === 500) {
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
                            location.reload();
                        });
                    }
                }
            });
        });
    </script>
@endsection
