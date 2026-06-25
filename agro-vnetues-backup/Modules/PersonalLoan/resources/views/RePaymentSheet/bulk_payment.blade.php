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
    Re Payments
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Re Payments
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
                    <form id="submitForm" method="POST" action="{{ route('group_loan.re_payment.store') }}">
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
                                    <label for="message-text" class="col-form-label">NIC <span
                                            class="text-danger">*</span>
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
                                    <input type="text" class="form-control" name="installment" id="installment"
                                           readonly>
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
                                    <select name="payment_type" id="payment_type" class="form-control">
                                        <option value="cash">Cash</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="fund_transfers">Fund Transfers</option>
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
                                            {{--                                            @foreach ($banks as $bank)--}}
                                            {{--                                                <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>--}}
                                            {{--                                            @endforeach--}}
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
                                        <label for="message-text" class="col-form-label">Deposi Bank <span
                                                class="text-danger">*</span> :</label>
                                        <select name="deposit_bank_id" id="deposit_bank_id"
                                                class="form-control js-select2" data-live-search="true">
                                            <option value="">-- select --</option>
                                            {{--                                            @foreach ($banks as $bank)--}}
                                            {{--                                                <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>--}}
                                            {{--                                            @endforeach--}}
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
                    <h4 class="card-title mb-0 flex-grow-1">Re Payments</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="text-capitalize text-muted">Deposit Bank Account<span
                                            class="text-danger"> *</span></label>
                                    <select name="bank" id="bank" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach($banks as $item)
                                            <option value="{{ $item->id }}">[ {{ $item->account_no }} ]
                                                - {{ $item->acc_bank->bank_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="text-capitalize text-muted">Branch <span class="text-danger"> *</span></label>
                                    <select name="branch_id" id="branch_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($branches as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }} - [ {{$item->code}}]
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="text-capitalize text-muted">Center <span class="text-danger"> *</span></label>
                                    <select name="center_id" id="center_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($centers as $item)
                                            <option value="{{ $item->id }}">[ {{$item->center_code}} ]
                                                - {{ $item->center_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 mt-4">
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                                <button type="button" class="btn btn-primary" id="pay">Pay
                                </button>
                            </div>
                        </div>
                    </div>
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col" style="text-transform: capitalize">customer code</th>
                            <th scope="col" style="text-transform: capitalize">Facility Code</th>
                            <th scope="col" style="text-transform: capitalize">Nic</th>
                            <th scope="col" style="text-transform: capitalize">Customer Name</th>
                            <th scope="col" style="text-transform: capitalize">installment</th>
                            <th scope="col" style="text-transform: capitalize">Paid Amount</th>
                            <th scope="col" style="text-transform: capitalize">Balance</th>
                            <th scope="col" style="text-transform: capitalize">Remark</th>
                            <th scope="col" style="text-transform: capitalize">Default</th>
                            {{-- <th style="text-transform: capitalize">Action</th> --}}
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
        $(document).ready(function () {
            $('.js-select2').select2({
                width: '100%', // Ensure the dropdown takes the full width
                placeholder: "Choose Bank Account", // Set a placeholder if needed
                allowClear: true // Allow clearing the selection
            });
            $('#branch_id').select2({
                width: '100%', // Ensure the dropdown takes the full width
                placeholder: "Choose Branch", // Set a placeholder if needed
                allowClear: true // Allow clearing the selection
            });
            $('#center_id').select2({
                width: '100%', // Ensure the dropdown takes the full width
                placeholder: "Choose Center", // Set a placeholder if needed
                allowClear: true // Allow clearing the selection
            });
        });
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('group_loan.bulk_index') }}",
                    data: function (d) {
                        d.branch_id = $('#branch_id').val();
                        d.center_id = $('#center_id').val();
                    }
                },
                columns: [
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'installment',
                        name: 'installment',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'text_box',
                        name: 'text_box'
                    },

                    {
                        data: 'current_balance',
                        name: 'current_balance',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'remark',
                        name: 'remark'
                    },
                    {
                        data: 'default_arrears',
                        name: 'default_arrears',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                ],
            });
            $("#search").on("click", function () {
                table.draw();
            });
        });

        $('#payment_type').change(function (e) {
            e.preventDefault();
            if ($(this).val() == 'cheque') {
                $('.is_cheque').show(1000);
                $('.is_fund_transfers').hide(1000);
            } else if ($(this).val() == 'fund_transfers') {
                $('.is_cheque').hide(1000);
                $('.is_fund_transfers').show(1000);
            } else {
                $('.is_cheque').hide(1000);
                $('.is_fund_transfers').hide(1000);
            }
        });

        $('#facility_code').blur(function (e) {
            var code = $(this).val();
            $.ajax({
                url: '/group_loan/get_customer_by_facility_code/',
                method: 'get',
                dataType: 'json',
                data: {
                    code: code
                },
                success: function (ressponse) {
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
                error: function (ressponse) {
                    $('#submitForm')[0].reset();
                }
            });
        });
    </script>
@endsection
