@extends('layouts.master')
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
    Re Payment
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Cashier
        @endslot
        @slot('li_2')
           Business Loan
        @endslot
        @slot('title')
            Re Payment
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.bl_re_payment.store') }}">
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
                                    <label for="message-text" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="name" id="name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly>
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
                                    <label for="message-text" class="col-form-label">Current Balance <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="current_balance" id="current_balance"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Installment Amount<span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="installment" id="installment" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Deafult :</label>
                                    <input type="text" class="form-control" name="default" id="default" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check form-switch form-check-right mt-4">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="flexSwitchCheckRightDisabled">
                                    <label class="form-check-label" for="flexSwitchCheckRightDisabled"
                                        name="default_including" id="default_including">Including :</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Paid Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="paid_amount" id="paid_amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Payment Type :</label>
                                    <select name="payment_type" id="payment_type" class="form-control js-select2">
                                        <option value="">Search Or Choose</option>
                                        <option value="cash">Cash</option>
                                        <option value="cheque">Cheque</option>
{{--                                        <option value="fund_transfers">Fund Transfers</option>--}}
                                        <option value="transfer">Fund Transfers</option>
                                    </select>
                                </div>
                            </div>
                            <div class="is_cheque row" style="display: none">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Bank Name <span
                                                class="text-danger">*</span> :</label>
                                        <select name="bank_id" id="bank_id" class="form-control js-select2"
                                            data-live-search="true">
                                            <option value="">-- select --</option>
                                            @foreach ($banks as $bank)
                                                <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Cheque No. <span
                                                class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="cheque_no" id="cheque_no">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Cheque Date <span
                                                class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="cheque_date" id="cheque_date"
                                            data-provider="flatpickr" data-date-format="Y-m-d"
                                            data-deafult-date="Your Default Date">
                                    </div>
                                </div>
                            </div>
                            <div class="is_fund_transfers row" style="display: none">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Deposit Bank <span
                                                class="text-danger">*</span> :</label>
                                        <select name="deposit_bank_id" id="deposit_bank_id"
                                            class="form-control js-select2" data-live-search="true">
                                            <option value="">-- select --</option>
                                            @foreach ($banks as $bank)
                                                <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Deposit Date. <span
                                                class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="deposit_date" id="deposit_date"
                                            data-provider="flatpickr" data-date-format="Y-m-d"
                                            data-deafult-date="Your Default Date">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Reference No. <span
                                                class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="reference_no"
                                            id="reference_no">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark :</label>
                                    <input type="text" class="form-control" name="remark" id="remark">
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
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Re Payment</h4>
                </div><!-- end card header -->
                <div class="card-body">
                     @can('business_loan-cashier-re_payment-create')
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                            data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Payment
                        </button>
                    </div>
                     @endcan
                     <div class="row mt-4 mb-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Branch <span class="text-danger">*</span> :</label>
                                <select name="branch_id" id="branch_id" class="form-control js-select2" data-live-search="true">
                                    <option value="">Choose Branch</option>
                                    <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 mt-4">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                            <div class="spinner-border spinner-border-2 text-primary" role="status" style="display: none"></div>

                        </div>
                    </div>
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th style="text-transform: capitalize">#</th>
                                <th style="text-transform: capitalize">Facility Code</th>
                                <th style="text-transform: capitalize">Customer Code</th>
                                <th style="text-transform: capitalize">Customer Name</th>
                                <th style="text-transform: capitalize">Recipt No</th>
                                <th style="text-transform: capitalize">Status</th>
                                <th style="text-transform: capitalize">Amount</th>
                                <th style="text-transform: capitalize">created at</th>
                                {{-- <th style="text-transform: capitalize">Action</th> --}}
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
            dom: '<"top"lBf>rt<"bottom"ip> <"clear" > '
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , lengthMenu: [
                [10, 25, 50, 1000, -1]
                , [10, 25, 50, 100, "All"]
            ]
            , processing: true
            , serverSide: true
            , ajax: {
                url: "{{ route('business_loan.bl_re_payment.index') }}"
                , data: function(d) {
                    d.branch_id = $('#branch_id').val();
                }
            }
            , drawCallback: function() {
                    // Hide spinner and show search button after successful response
                    $('.spinner-border-2').hide();
                    $('#search').show();
                }

            , columns: [{
                        data: 'id'
                        , name: 'id'
                    }, {
                        data: 'facility.facility_code'
                        , name: 'facility.facility_code'
                    }, {
                        data: 'facility.customer.code'
                        , name: 'facility.customer.code'
                    }, {
                        data: 'facility.customer.name_with_initial'
                        , name: 'facility.customer.name_with_initial'
                    }, {
                        data: 'recipt_no'
                        , name: 'recipt_no'
                    }, {
                        data: 'status'
                        , name: 'status'
                    }, {
                        data: 'paid_amount'
                        , name: 'paid_amount'
                        , "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'created_at'
                        , name: 'created_at'
                    }

                    // , {
                    // data: 'action'
                    // , name: 'reason'
                    // }
                ]

        , });
        $("#search").on("click", function() {
            $('.spinner-border-2').show();
            $('#search').hide();
            table.draw();
        });
    });

        $('#payment_type').change(function(e) {
            e.preventDefault();
            if ($(this).val() == 'cheque') {
                $('.is_cheque').show(1000);
                $('.is_fund_transfers').hide(1000);
            } else if ($(this).val() == 'transfer') {
                $('.is_cheque').hide(1000);
                $('.is_fund_transfers').show(1000);
            } else {
                $('.is_cheque').hide(1000);
                $('.is_fund_transfers').hide(1000);
            }
        });

        $('#facility_code').blur(function(e) {
            var code = $(this).val();
            $.ajax({
                url: '/business_loan/get_customer_by_facility_code/',
                method: 'get',
                dataType: 'json',
                data: {
                    code: code
                },
                success: function(ressponse) {
                    if (ressponse.data != null) {
                        $('#name').val(ressponse.data.customer.name_with_initial);
                        $('#nic').val(ressponse.data.customer.nic);
                        $('#facility_amount').val((ressponse.data.facility_amount).toFixed(2));
                        $('#current_balance').val((ressponse.data.current_balance).toFixed(2));
                        $('#installment').val((ressponse.data.installment).toFixed(2));
                        $('#default').val(0);
                        if (ressponse.default > 0) {
                            $('#flexSwitchCheckRightDisabled').prop('checked', true);
                        }
                    } else {
                        $('#submitForm')[0].reset();
                    }
                },
                error: function(xhr, status, error) {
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
